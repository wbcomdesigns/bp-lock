<?php
/**
 * Bp_Lock card-panel admin: menu, enqueue, settings, page rendering.
 *
 * Replaces the legacy Wbcom wrapper chrome (admin/wbcom/) and the
 * nav-tab settings page. Follows the wp-plugin-development skill
 * Part 6 card-panel pattern and references/wbcom-wrapper-migration.md
 * (Parts 5, 6, 7.1, 15).
 *
 * Data contract: the single option `bplock_general_settings`, sanitized by
 * sanitize_settings(). The menu slug stays `bp-lock` so bookmarks keep
 * working.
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
				'label' => __( 'Welcome', 'lock-my-bp' ),
				'icon'  => 'dashicons-admin-home',
				'group' => 'main',
			),
			'partial-protection' => array(
				'label' => __( 'Partial Protection', 'lock-my-bp' ),
				'icon'  => 'dashicons-unlock',
				'group' => 'settings',
			),
			'full-protection'    => array(
				'label' => __( 'Full Protection', 'lock-my-bp' ),
				'icon'  => 'dashicons-lock',
				'group' => 'settings',
			),
			'protection-rules'   => array(
				'label' => __( 'Protection Rules', 'lock-my-bp' ),
				'icon'  => 'dashicons-admin-settings',
				'group' => 'settings',
			),
			'support'            => array(
				'label' => __( 'Support', 'lock-my-bp' ),
				'icon'  => 'dashicons-sos',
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
		add_action( 'wp_ajax_bplock_get_all_pages', array( $this, 'get_all_pages_ajax' ) );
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
				esc_html__( 'WB Plugins', 'lock-my-bp' ),
				esc_html__( 'WB Plugins', 'lock-my-bp' ),
				$cap,
				'wbcomplugins',
				array( $this, 'render_hub' ),
				'dashicons-lightbulb',
				59
			);
		}

		add_submenu_page(
			'wbcomplugins',
			esc_html__( 'Private Community', 'lock-my-bp' ),
			esc_html__( 'Private Community', 'lock-my-bp' ),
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
	 * Register the settings option used by the form.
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
	 * Sanitize a save from any of the three settings tabs.
	 *
	 * The tabs share one option and each posts only its own fields, so the
	 * input is merged into the stored value. A checkbox or checkbox list that
	 * is unticked drops out of the POST entirely, so each tab posts a
	 * `bplock_tab_rendered_keys[]` sentinel naming the keys it owns: a key the
	 * tab rendered but did not send is cleared, a key it never rendered is
	 * kept. Until 2.4.0 the Full Protection switch was cleared on every save,
	 * so saving the Partial Protection tab turned Full Protection off.
	 *
	 * @param mixed $input Raw form input.
	 * @return array Sanitized settings.
	 */
	public function sanitize_settings( $input ): array {
		$input    = is_array( $input ) ? $input : array();
		$existing = get_option( self::OPTION_NAME, array() );
		$clean    = is_array( $existing ) ? $existing : array();

		$rendered = isset( $input['bplock_tab_rendered_keys'] ) ? array_map( 'sanitize_text_field', (array) $input['bplock_tab_rendered_keys'] ) : array();
		unset( $input['bplock_tab_rendered_keys'] );

		foreach ( array( 'bplock-complete-site', 'bp-components' ) as $owned_key ) {
			if ( in_array( $owned_key, $rendered, true ) && ! isset( $input[ $owned_key ] ) ) {
				unset( $clean[ $owned_key ] );
			}
		}

		foreach ( $input as $key => $value ) {
			switch ( $key ) {
				case 'bp-components':
					$clean[ $key ] = is_array( $value ) ? array_values( array_map( 'sanitize_key', $value ) ) : array();
					break;
				case 'locked-urls':
				case 'bplock-whitelist-urls':
					$clean[ $key ] = sanitize_textarea_field( $value );
					break;
				case 'locked_content':
				case 'custom_form_content':
					$clean[ $key ] = wp_kses_post( $value );
					break;
				case 'logout_redirect_page':
					$clean[ $key ] = absint( $value );
					break;
				case 'bplock-complete-site':
					if ( 'on' === $value ) {
						$clean[ $key ] = 'on';
					} else {
						unset( $clean[ $key ] );
					}
					break;
				case 'lr-form':
					$clean[ $key ] = in_array( $value, array( 'plugin_form', 'custom_form', 'page_redirect' ), true ) ? $value : 'plugin_form';
					break;
				default:
					$clean[ sanitize_key( $key ) ] = is_scalar( $value ) ? sanitize_text_field( (string) $value ) : '';
			}
		}

		return $clean;
	}

	/**
	 * AJAX: published page paths for the Full Protection "Add all pages" button.
	 *
	 * @since 1.0.0
	 */
	public function get_all_pages_ajax(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'You do not have permission to do this.', 'lock-my-bp' ), 403 );
		}
		check_ajax_referer( 'bplock_admin_nonce', 'nonce' );

		/**
		 * Filter how many pages the "add all pages" helper returns.
		 *
		 * @since 2.4.0
		 * @param int $limit Maximum number of pages.
		 */
		$limit = max( 1, (int) apply_filters( 'bplock_get_all_pages_limit', 500 ) );

		$page_ids = get_posts(
			array(
				'post_type'              => 'page',
				'post_status'            => 'publish',
				'posts_per_page'         => $limit + 1,
				'fields'                 => 'ids',
				'orderby'                => 'title',
				'order'                  => 'ASC',
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
				'update_post_meta_cache' => false,
				'suppress_filters'       => false,
			)
		);

		$truncated = count( $page_ids ) > $limit;
		$page_ids  = array_slice( $page_ids, 0, $limit );
		if ( $page_ids ) {
			_prime_post_caches( $page_ids, false, false );
		}

		$home_url  = home_url();
		$page_urls = array();
		foreach ( $page_ids as $page_id ) {
			$permalink = get_permalink( $page_id );
			if ( $permalink ) {
				$page_urls[] = str_replace( $home_url, '', $permalink );
			}
		}

		wp_send_json_success(
			array(
				'urls'      => $page_urls,
				'truncated' => $truncated,
				'limit'     => $limit,
			)
		);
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
					'confirmCancel'   => __( 'Cancel', 'lock-my-bp' ),
					'confirmContinue' => __( 'Continue', 'lock-my-bp' ),
					'resetWhitelist'  => __( 'Reset whitelist to default values?', 'lock-my-bp' ),
					'clearWhitelist'  => __( 'Clear all whitelisted URLs? This will lock ALL pages including homepage and login!', 'lock-my-bp' ),
					'unsavedLeave'    => __( 'You have unsaved changes. Leave without saving?', 'lock-my-bp' ),
					'loadingPages'    => __( 'Loading…', 'lock-my-bp' ),
					/* translators: %d: number of pages added. */
					'pagesAdded'      => __( 'Added %d new pages', 'lock-my-bp' ),
					'allPagesAdded'   => __( 'All pages already added', 'lock-my-bp' ),
					/* translators: %d: maximum number of pages returned. */
					'pagesTruncated'  => __( 'Only the first %d pages were added. Use a wildcard rule such as /section/* to cover the rest.', 'lock-my-bp' ),
					/* translators: %d: number of duplicate URLs removed. */
					'duplicatesGone'  => __( 'Removed %d duplicates', 'lock-my-bp' ),
					'noDuplicates'    => __( 'No duplicates found', 'lock-my-bp' ),
					'errorLoading'    => __( 'Error loading pages', 'lock-my-bp' ),
					'connectionError' => __( 'Connection error', 'lock-my-bp' ),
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
		);
		$view                = isset( $view_map[ $active ] ) ? $view_map[ $active ] : 'welcome';
		$in_settings_group   = in_array( $active, self::get_settings_tabs(), true );
		$settings_form_group = self::OPTION_GROUP;

		$view_path = BPLOCK_PLUGIN_PATH . 'includes/admin/views/' . $view . '.php';
		$layout    = BPLOCK_PLUGIN_PATH . 'includes/admin/views/layout.php';

		include $layout;
	}
}
