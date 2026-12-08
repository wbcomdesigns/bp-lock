<?php
/**
 * Plugin bootstrap.
 *
 * @link              https://wbcomdesigns.com
 * @since             1.0.0
 * @package           Bp_Lock
 *
 * @wordpress-plugin
 * Plugin Name:       Wbcom Designs - Private Community for BuddyPress
 * Plugin URI:        https://wbcomdesigns.com
 * Description:       BuddyPress Private Community allows the site owner to lock the different BuddyPress components on the site for non-logged-in users. It also gives options to lockdown pages.
 * Version:           2.4.1
 * Author:            Wbcom Designs
 * Author URI:        https://wbcomdesigns.com
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       bp-lock
 * Domain Path:       /languages
 * Requires at least: 5.9
 * Requires PHP:      8.1
 * Requires Plugins:  buddypress
 */

if ( ! defined( 'WPINC' ) ) {
	die;
}

// One copy only: stop if this plugin is already loaded from another folder.
if ( defined( 'LOCK_MY_BP_LOADED' ) ) {
	return;
}
define( 'LOCK_MY_BP_LOADED', __FILE__ );

define( 'BPLOCK_PLUGIN_VERSION', '2.4.1' );

if ( ! defined( 'BPLOCK_PLUGIN_PATH' ) ) {
	define( 'BPLOCK_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'BPLOCK_PLUGIN_URL' ) ) {
	define( 'BPLOCK_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
}

/*
 * BP_ENABLE_MULTIBLOG and BP_ROOT_BLOG are BuddyPress's own configuration
 * constants and were defined here until 2.4.0, silently pinning every
 * multisite install to root blog 1. BuddyPress applies its own defaults.
 */

if ( ! function_exists( 'bplock_plugin_init' ) ) {
	/**
	 * Boot the plugin once BuddyPress is loaded.
	 *
	 * @since 1.0.0
	 */
	function bplock_plugin_init() {
		if ( ! class_exists( 'BuddyPress' ) ) {
			return;
		}

		/*
		 * The text domain (bp-lock) differs from the WordPress.org slug
		 * (lock-my-bp), so core will not auto-load language packs for it. Load
		 * the bundled files explicitly.
		 */
		load_plugin_textdomain( 'bp-lock', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );

		require_once BPLOCK_PLUGIN_PATH . 'includes/class-bp-lock-url-matcher.php';
		require_once BPLOCK_PLUGIN_PATH . 'public/class-bp-lock-public.php';
		require_once BPLOCK_PLUGIN_PATH . 'includes/admin/class-bp-lock-admin-panel.php';

		if ( get_option( 'bplock_db_version' ) !== BPLOCK_PLUGIN_VERSION ) {
			// On init, not here: the page-ID migration calls get_permalink(), which needs $wp_rewrite.
			add_action( 'init', 'bplock_upgrade', 1 );
		}

		$public = new Bp_Lock_Public();
		add_filter( 'template_include', array( $public, 'bplock_lock_pages' ), 999 );
		add_filter( 'bp_located_template', array( $public, 'bplock_lock_bp_components' ), 999 );
		add_shortcode( 'bplock_login_form', array( $public, 'bplock_login_form_template' ) );
		add_action( 'wp_ajax_nopriv_bplock_login', array( $public, 'bplock_login' ) );
		add_filter( 'the_posts', array( $public, 'bplock_filter_search_results' ), 10, 2 );
		add_filter( 'rest_authentication_errors', array( $public, 'bplock_restrict_rest_api' ), 999 );
		add_filter( 'rest_request_before_callbacks', array( $public, 'bplock_restrict_rest_item' ), 10, 3 );
		add_action( 'template_redirect', array( $public, 'bplock_restrict_feeds_and_sitemaps' ), 0 );
		add_action( 'bp_activity_feed_prefetch', array( $public, 'bplock_restrict_bp_feed' ) );
		add_filter( 'bp_has_activities', array( $public, 'bplock_hide_locked_activity' ) );

		( new Bp_Lock_Admin_Panel() )->register();

		add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'bplock_plugin_links' );
	}
}
add_action( 'plugins_loaded', 'bplock_plugin_init' );

if ( ! function_exists( 'bplock_upgrade' ) ) {
	/**
	 * One-shot data migrations, run once per plugin version.
	 *
	 * Replaces the per-request checks that lived in Bp_Lock_Globals until 2.4.0.
	 * Every step is idempotent, so running it again is harmless.
	 *
	 * @since 2.4.0
	 */
	function bplock_upgrade() {
		$settings = get_option( 'bplock_general_settings', array() );
		$settings = is_array( $settings ) ? $settings : array();

		// Pre-2.4.0 migrations wrote locked page IDs to the wrong option.
		$misplaced = get_option( 'custom-post-types', array() );
		if ( is_array( $misplaced ) && ! empty( $misplaced ) && empty( get_option( 'bplock-pages' ) ) ) {
			update_option( 'bplock-pages', $misplaced );
		}
		delete_option( 'custom-post-types' );

		// Fresh install: lock members, groups and activity, as the plugin always has.
		if ( ! get_option( 'bplock-default-set' ) ) {
			if ( ! isset( $settings['bp-components'] ) ) {
				$settings['bp-components'] = array( 'members', 'groups', 'activity' );
			}
			update_option( 'bplock-default-set', 'bplock-default' );
		}

		// Lift the pre-2.4.0 standalone component list into the settings, once.
		if ( ! get_option( 'bplock_components_migrated' ) ) {
			$standalone = get_option( 'bp-components', array() );
			if ( empty( $settings['bp-components'] ) && is_array( $standalone ) && ! empty( $standalone ) ) {
				$settings['bp-components'] = array_values( $standalone );
			}
			update_option( 'bplock_components_migrated', 1 );
		}

		// Turn the legacy locked page-ID list into Protected URL rules, then drop it.
		$legacy_pages = get_option( 'bplock-pages', array() );
		if ( is_array( $legacy_pages ) && ! empty( $legacy_pages ) ) {
			$rules = array();
			foreach ( $legacy_pages as $page_id ) {
				$permalink = get_permalink( (int) $page_id );
				if ( $permalink ) {
					$rules[] = (string) wp_parse_url( $permalink, PHP_URL_PATH );
				}
			}
			if ( $rules ) {
				$existing                = isset( $settings['locked-urls'] ) ? trim( (string) $settings['locked-urls'] ) : '';
				$settings['locked-urls'] = trim( $existing . "\n# Migrated from old page settings\n" . implode( "\n", $rules ) );
			}
		}
		delete_option( 'bplock-pages' );

		update_option( 'bplock_general_settings', $settings );
		update_option( 'bplock_db_version', BPLOCK_PLUGIN_VERSION );
	}
}

if ( ! function_exists( 'bplock_plugin_links' ) ) {
	/**
	 * Settings and Support links on the Plugins screen.
	 *
	 * @param array $links Action links.
	 * @return array
	 */
	function bplock_plugin_links( $links ) {
		$links[] = '<a href="' . esc_url( admin_url( 'admin.php?page=bp-lock' ) ) . '">' . esc_html__( 'Settings', 'bp-lock' ) . '</a>';
		$links[] = '<a href="https://wbcomdesigns.com/contact/" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Support', 'bp-lock' ) . '</a>';
		return $links;
	}
}

if ( ! function_exists( 'bplock_requires_buddypress' ) ) {
	/**
	 * Deactivate when BuddyPress is missing (older WordPress ignores Requires Plugins).
	 */
	function bplock_requires_buddypress() {
		if ( ! class_exists( 'BuddyPress' ) ) {
			deactivate_plugins( plugin_basename( __FILE__ ) );
			add_action( 'admin_notices', 'bplock_required_plugin_admin_notice' );
		}
	}
}
add_action( 'admin_init', 'bplock_requires_buddypress' );

if ( ! function_exists( 'bplock_required_plugin_admin_notice' ) ) {
	/**
	 * Tell the admin why the plugin switched itself off.
	 *
	 * @since 1.3.0
	 */
	function bplock_required_plugin_admin_notice() {
		echo '<div class="notice notice-error"><p>';
		printf(
			/* translators: %1$s: this plugin's name, %2$s: BuddyPress */
			esc_html__( '%1$s is ineffective now as it requires %2$s to be installed and active.', 'bp-lock' ),
			'<strong>Private Community for BuddyPress</strong>',
			'<strong>BuddyPress</strong>'
		);
		echo '</p></div>';
	}
}

if ( ! function_exists( 'bplock_activation_redirect_settings' ) ) {
	/**
	 * Open the settings screen after a single-plugin activation.
	 *
	 * @param string $plugin Plugin basename.
	 */
	function bplock_activation_redirect_settings( $plugin ) {
		if ( plugin_basename( __FILE__ ) !== $plugin || ! class_exists( 'BuddyPress' ) ) {
			return;
		}

		// Core verified the nonce before `activated_plugin`; values are only compared.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : '';
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$requested_plugin = isset( $_REQUEST['plugin'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['plugin'] ) ) : '';

		if ( 'activate' === $action && $requested_plugin === $plugin ) {
			wp_safe_redirect( admin_url( 'admin.php?page=bp-lock' ) );
			exit;
		}

		if ( 'activate-plugin' === $action && $requested_plugin === $plugin ) {
			set_transient( '_bplock_is_new_install', true, 30 );
		}
	}
}
add_action( 'activated_plugin', 'bplock_activation_redirect_settings' );

if ( ! function_exists( 'bplock_do_activation_redirect' ) ) {
	/**
	 * Finish the deferred activation redirect.
	 */
	function bplock_do_activation_redirect() {
		if ( get_transient( '_bplock_is_new_install' ) ) {
			delete_transient( '_bplock_is_new_install' );
			wp_safe_redirect( admin_url( 'admin.php?page=bp-lock' ) );
			exit;
		}
	}
}
add_action( 'admin_init', 'bplock_do_activation_redirect' );
