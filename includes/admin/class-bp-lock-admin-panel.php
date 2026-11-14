<?php
/**
 * Bp_Lock card-panel admin: menu, enqueue, settings, page rendering.
 *
 * Replaces the legacy Wbcom wrapper chrome (admin/wbcom/) and the
 * nav-tab settings page. Follows the wp-plugin-development skill
 * Part 6 card-panel pattern and references/wbcom-wrapper-migration.md
 * (Parts 5, 6, 7.1, 15).
 *
 * Data contract is UNCHANGED: the single option `bplock_general_settings`
 * is registered against the same group, sanitized by the same legacy
 * callback (Bp_Lock_Admin::bplock_sanitize_settings), and the menu slug
 * stays `bp-lock` so bookmarks keep working.
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/includes/admin
 * @since      2.3.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class Bp_Lock_Admin_Panel
 *
 * @since 2.3.0
 */
class Bp_Lock_Admin_Panel {

	/**
	 * Menu slug (kept identical to legacy so bookmarks still work).
	 */
	const MENU_SLUG = 'bp-lock';

	/**
	 * Option group + option name used by register_setting (unchanged).
	 */
	const OPTION_GROUP = 'bplock_general_settings';
	const OPTION_NAME  = 'bplock_general_settings';

	/**
	 * All sidebar tabs rendered inside the one admin page. Grouped into
	 * main + settings + account.
	 *
	 * @return array<string, array{label:string, icon:string, group:string}>
	 */
	public static function get_tabs() {
		$tabs = array(
			'welcome'            => array(
				'label' => __( 'Welcome', 'bp-lock' ),
				'icon'  => 'dashicons-admin-home',
				'group' => 'main',
			),
			'partial-protection' => array(
				'label' => __( 'Partial Protection', 'bp-lock' ),
				'icon'  => 'dashicons-unlock',
				'group' => 'settings',
			),
			'full-protection'    => array(
				'label' => __( 'Full Protection', 'bp-lock' ),
				'icon'  => 'dashicons-lock',
				'group' => 'settings',
			),
			'protection-rules'   => array(
				'label' => __( 'Protection Rules', 'bp-lock' ),
				'icon'  => 'dashicons-admin-settings',
				'group' => 'settings',
			),
			'support'            => array(
				'label' => __( 'Support', 'bp-lock' ),
				'icon'  => 'dashicons-sos',
				'group' => 'account',
			),
			'discover'           => array(
				'label' => __( 'Discover', 'bp-lock' ),
				'icon'  => 'dashicons-lightbulb',
				'group' => 'account',
			),
		);
		return apply_filters( 'bplock_admin_tabs', $tabs );
	}

	/**
	 * Settings tabs (the ones whose form posts to options.php). Welcome
	 * and Support are read-only and are NOT wrapped in the settings form.
	 *
	 * @return string[]
	 */
	public static function get_settings_tabs() {
		return array( 'partial-protection', 'full-protection', 'protection-rules' );
	}

	/**
	 * Bootstrap hooks.
	 */
	public function register(): void {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		// Priority 999 runs after every other plugin has registered its
		// admin_menu entries. Reclaims the hub landing render when a legacy
		// wbcom-wrapper plugin registered the wbcomplugins top-level first.
		add_action( 'admin_menu', array( $this, 'takeover_hub_landing' ), 999 );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'in_admin_header', array( $this, 'suppress_foreign_notices' ), 1 );
	}

	/**
	 * Attach as a single submenu under the shared WB Plugins hub.
	 */
	public function add_menu(): void {
		$cap = apply_filters( 'bplock_admin_menu_capability', 'manage_options' );

		// First Wbcom plugin to load creates the shared WB Plugins hub.
		// Peer plugins are auto-discovered via $GLOBALS['submenu']['wbcomplugins'].
		if ( empty( $GLOBALS['admin_page_hooks']['wbcomplugins'] ) ) {
			add_menu_page(
				esc_html__( 'WB Plugins', 'bp-lock' ),
				esc_html__( 'WB Plugins', 'bp-lock' ),
				$cap,
				'wbcomplugins',
				array( $this, 'render_hub' ),
				'dashicons-lightbulb',
				59
			);
		}

		add_submenu_page(
			'wbcomplugins',
			esc_html__( 'Private Community', 'bp-lock' ),
			esc_html__( 'Private Community', 'bp-lock' ),
			$cap,
			self::MENU_SLUG,
			array( $this, 'render_page' )
		);
	}

	/**
	 * Force the shared hub landing to render our clean card-panel
	 * dashboard, overriding whatever a legacy wbcom-wrapper plugin may
	 * have registered. See references/wbcom-wrapper-migration.md Part 15.
	 */
	public function takeover_hub_landing(): void {
		global $admin_page_hooks;
		if ( empty( $admin_page_hooks['wbcomplugins'] ) ) {
			return;
		}
		remove_all_actions( 'toplevel_page_wbcomplugins' );
		add_action( 'toplevel_page_wbcomplugins', array( $this, 'render_hub' ) );
	}

	/**
	 * Register the settings option used by the form. Sanitization stays
	 * with the legacy admin class so the save contract is byte-identical
	 * to the pre-2.3.0 form.
	 */
	public function register_settings(): void {
		register_setting(
			self::OPTION_GROUP,
			self::OPTION_NAME,
			array(
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
			)
		);
	}

	/**
	 * Sanitizer. Delegates to the battle-tested legacy sanitizer
	 * (Bp_Lock_Admin::bplock_sanitize_settings) so the option shape is
	 * identical to the old UI.
	 *
	 * Multi-tab sentinel guard (Playbook 7.1): the card-panel splits the
	 * single bplock_general_settings option across THREE settings tabs.
	 * Each tab posts only its own fields. The legacy sanitizer already
	 * merges into the stored option, but it cannot tell "this tab
	 * unchecked a checkbox" from "this tab never rendered that field" —
	 * so a checkbox unchecked on one tab could be silently kept ON if it
	 * is owned by another tab. We post a `bplock_tab_rendered_keys[]`
	 * sentinel from each view listing the checkbox/array keys it owns,
	 * then explicitly clear any rendered-but-absent key BEFORE handing
	 * off to the legacy sanitizer.
	 *
	 * @param mixed $input Raw form input.
	 * @return array Sanitized settings.
	 */
	public function sanitize_settings( $input ): array {
		if ( ! is_array( $input ) ) {
			$input = array();
		}

		// Checkbox + array keys that can be "rendered but cleared".
		// Only Full Protection renders a checkbox; the other two keys were
		// dropped from the UI in 2.3.0 and are no longer posted by any tab.
		$checkbox_keys = array( 'bplock-complete-site' );
		$array_keys    = array( 'bp-components' );

		$rendered_keys = array();
		if ( isset( $input['bplock_tab_rendered_keys'] ) && is_array( $input['bplock_tab_rendered_keys'] ) ) {
			foreach ( $input['bplock_tab_rendered_keys'] as $raw_key ) {
				$key = sanitize_text_field( wp_unslash( $raw_key ) );
				if ( in_array( $key, $checkbox_keys, true ) || in_array( $key, $array_keys, true ) ) {
					$rendered_keys[] = $key;
				}
			}
		}
		unset( $input['bplock_tab_rendered_keys'] );

		// For every checkbox/array key the current tab rendered but did
		// NOT submit, force an explicit "off"/empty so the legacy
		// sanitizer's merge does not preserve a stale value from the
		// stored option.
		foreach ( $rendered_keys as $key ) {
			if ( isset( $input[ $key ] ) ) {
				continue;
			}
			if ( in_array( $key, $array_keys, true ) ) {
				$input[ $key ] = array();
			}
			// Checkbox: leave absent — the legacy sanitizer unsets it from
			// the merged option when it is not present in $input.
		}

		// Hand off to the legacy sanitizer (single source of truth).
		if ( class_exists( 'Bp_Lock_Admin' ) ) {
			$legacy = new Bp_Lock_Admin( 'bp-lock', defined( 'BPLOCK_PLUGIN_VERSION' ) ? BPLOCK_PLUGIN_VERSION : '1.0.0' );
			return $legacy->bplock_sanitize_settings( $input );
		}

		return $input;
	}

	/**
	 * Enqueue admin assets only on our screen + the shared hub landing.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 */
	public function enqueue_assets( string $hook_suffix ): void {
		unset( $hook_suffix );
		$screen = get_current_screen();
		if ( ! $screen || ! $this->is_our_screen( $screen ) ) {
			return;
		}

		$version = defined( 'BPLOCK_PLUGIN_VERSION' ) ? BPLOCK_PLUGIN_VERSION : '1.0.0';

		wp_enqueue_style(
			'bp-lock-admin-panel',
			BPLOCK_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			$version
		);

		// wp_editor (TinyMCE) is used by the Protection Rules tab.
		if ( function_exists( 'wp_enqueue_editor' ) ) {
			wp_enqueue_editor();
		}

		wp_enqueue_script(
			'bp-lock-admin-panel',
			BPLOCK_PLUGIN_URL . 'assets/js/admin.js',
			array( 'jquery' ),
			$version,
			true
		);

		wp_localize_script(
			'bp-lock-admin-panel',
			'bplockAdmin',
			array(
				'ajaxUrl'          => admin_url( 'admin-ajax.php' ),
				'nonce'            => wp_create_nonce( 'bplock_admin_nonce' ),
				'i18n'             => array(
					'confirmCancel'   => __( 'Cancel', 'bp-lock' ),
					'confirmContinue' => __( 'Continue', 'bp-lock' ),
					'resetWhitelist'  => __( 'Reset whitelist to default values?', 'bp-lock' ),
					'clearWhitelist'  => __( 'Clear all whitelisted URLs? This will lock ALL pages including homepage and login!', 'bp-lock' ),
					'unsavedLeave'    => __( 'You have unsaved changes. Leave without saving?', 'bp-lock' ),
					'loadingPages'    => __( 'Loading…', 'bp-lock' ),
					/* translators: %d: number of pages added. */
					'pagesAdded'      => __( 'Added %d new pages', 'bp-lock' ),
					'allPagesAdded'   => __( 'All pages already added', 'bp-lock' ),
					/* translators: %d: maximum number of pages returned. */
					'pagesTruncated'  => __( 'Only the first %d pages were added. Use a wildcard rule such as /section/* to cover the rest.', 'bp-lock' ),
					/* translators: %d: number of duplicate URLs removed. */
					'duplicatesGone'  => __( 'Removed %d duplicates', 'bp-lock' ),
					'noDuplicates'    => __( 'No duplicates found', 'bp-lock' ),
					'errorLoading'    => __( 'Error loading pages', 'bp-lock' ),
					'connectionError' => __( 'Connection error', 'bp-lock' ),
				),
				'defaultWhitelist' => "# Homepage (remove this line to force login on homepage)\n/\n\n# WordPress Login Page\nwp-login.php\n\n# BuddyPress/BuddyBoss Register Page\nregister\n\n# Password Reset Pages\nwp-login.php?action=lostpassword\nwp-login.php?action=rp\nwp-login.php?action=resetpass\n\n# Add your custom URLs below (one per line)\n# Examples:\n# /contact\n# /about-us\n# /docs/*",
			)
		);
	}

	/**
	 * Suppress 3rd-party admin notices on our screen.
	 */
	public function suppress_foreign_notices(): void {
		$screen = get_current_screen();
		if ( ! $screen || ! $this->is_our_screen( $screen ) ) {
			return;
		}
		remove_all_actions( 'admin_notices' );
		remove_all_actions( 'all_admin_notices' );
	}

	/**
	 * True if the current screen is the plugin's admin page OR the
	 * shared hub landing (our callback owns the hub render too).
	 *
	 * @param WP_Screen $screen Current screen.
	 */
	private function is_our_screen( $screen ): bool {
		if ( empty( $screen->id ) ) {
			return false;
		}
		return (bool) preg_match( '/_page_' . preg_quote( self::MENU_SLUG, '/' ) . '$/', $screen->id )
			|| 'toplevel_page_wbcomplugins' === $screen->id;
	}

	/**
	 * Render the shared WB Plugins hub landing page.
	 */
	public function render_hub(): void {
		$view = BPLOCK_PLUGIN_PATH . 'includes/admin/views/hub.php';
		if ( file_exists( $view ) ) {
			include $view;
		}
	}

	/**
	 * Render the single admin page. Routes to the active tab.
	 */
	public function render_page(): void {
		$bplock_tabs = self::get_tabs();
		$tab_slugs   = array_keys( $bplock_tabs );
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$active = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : $tab_slugs[0];
		if ( ! isset( $bplock_tabs[ $active ] ) ) {
			$active = $tab_slugs[0];
		}

		$page_url = admin_url( 'admin.php?page=' . self::MENU_SLUG );
		$settings = get_option( self::OPTION_NAME, array() );
		if ( ! is_array( $settings ) ) {
			$settings = array();
		}

		$view_map            = array(
			'welcome'            => 'welcome',
			'partial-protection' => 'settings-partial-protection',
			'full-protection'    => 'settings-full-protection',
			'protection-rules'   => 'settings-protection-rules',
			'support'            => 'support',
			'discover'           => 'discover',
		);
		$view                = isset( $view_map[ $active ] ) ? $view_map[ $active ] : 'welcome';
		$in_settings_group   = in_array( $active, self::get_settings_tabs(), true );
		$settings_form_group = self::OPTION_GROUP;

		$view_path = BPLOCK_PLUGIN_PATH . 'includes/admin/views/' . $view . '.php';
		$layout    = BPLOCK_PLUGIN_PATH . 'includes/admin/views/layout.php';

		include $layout;
	}
}
