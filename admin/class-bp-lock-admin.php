<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://www.wbcomdesigns.com
 * @since      1.0.0
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/admin
 * @author     Wbcom Designs <admin@wbcomdesigns.com>
 */
class Bp_Lock_Admin {


	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Plugin settings tabs.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      array    $plugin_settings_tabs    Tabs of the plugin.
	 */
	public $plugin_settings_tabs;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string $plugin_name    The name of this plugin.
	 * @param      string $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function bplock_enqueue_styles() {
		if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
			$extension = is_rtl() ? '.rtl.css' : '.css';
			$path      = is_rtl() ? '/rtl' : '';
		} else {
			$extension = is_rtl() ? '.rtl.css' : '.min.css';
			$path      = is_rtl() ? '/rtl' : '/min';
		}

		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		if (
			( isset( $_SERVER['REQUEST_URI'] ) && false !== stripos( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), $this->plugin_name ) ) ||
			( isset( $_GET['page'] ) && 'wbcomplugins' === sanitize_text_field( wp_unslash( $_GET['page'] ) ) )
		) {
			// phpcs:enable WordPress.Security.NonceVerification.Recommended
			wp_enqueue_style( $this->plugin_name . '-font-awesome', plugin_dir_url( __FILE__ ) . 'css/vendor/font-awesome.min.css', array(), $this->version, 'all' );
			// Selectize CSS removed - no longer needed.
			wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css' . $path . '/bp-lock-admin' . $extension, array(), $this->version, 'all' );
			// Enqueue AJAX styles with proper minification/RTL support.
			wp_enqueue_style( $this->plugin_name . '-ajax', plugin_dir_url( __FILE__ ) . 'css' . $path . '/bp-lock-admin-ajax' . $extension, array(), $this->version, 'all' );
		}
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function bplock_enqueue_scripts() {
		if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
			$extension = '.js';
			$path      = '';
		} else {
			$extension = '.min.js';
			$path      = '/min';
		}
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		if (
			( isset( $_SERVER['REQUEST_URI'] ) && false !== stripos( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), $this->plugin_name ) ) ||
			( isset( $_GET['page'] ) && 'wbcomplugins' === sanitize_text_field( wp_unslash( $_GET['page'] ) ) )
		) {
			// phpcs:enable WordPress.Security.NonceVerification.Recommended
			// Selectize JS removed - no longer needed.

			wp_register_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js' . $path . '/bp-lock-admin' . $extension, array( 'jquery' ), $this->version, true );
			wp_enqueue_script( $this->plugin_name );

			// Enqueue the AJAX handler script with proper minification support.
			wp_enqueue_script( $this->plugin_name . '-ajax', plugin_dir_url( __FILE__ ) . 'js' . $path . '/bp-lock-admin-ajax' . $extension, array( 'jquery' ), $this->version, true );

			wp_localize_script(
				$this->plugin_name,
				'bplock_admin_js_object',
				array(
					'ajaxurl'    => admin_url( 'admin-ajax.php' ),
					'nonce'      => wp_create_nonce( 'bplock_admin_nonce' ),
					'save_nonce' => wp_create_nonce( 'bplock_admin_nonce' ),
				)
			);

			wp_set_script_translations( $this->plugin_name, 'bp-lock' );
			wp_set_script_translations( $this->plugin_name . '-ajax', 'bp-lock' );
		}
	}

	/**
	 * Add an admin options page.
	 *
	 * @since    1.0.0
	 */
	public function bplock_add_options_page() {
		if ( empty( $GLOBALS['admin_page_hooks']['wbcomplugins'] ) ) {
			add_menu_page( esc_html__( 'WB Plugins', 'bp-lock' ), esc_html__( 'WB Plugins', 'bp-lock' ), 'manage_options', 'wbcomplugins', array( $this, 'bplock_options_page_content' ), 'dashicons-lightbulb', 59 );
			add_submenu_page( 'wbcomplugins', esc_html__( 'General', 'bp-lock' ), esc_html__( 'General', 'bp-lock' ), 'manage_options', 'wbcomplugins' );
		}
		add_submenu_page( 'wbcomplugins', esc_html__( 'Private Community Settings', 'bp-lock' ), esc_html__( 'Private Community', 'bp-lock' ), 'manage_options', 'bp-lock', array( $this, 'bplock_options_page_content' ) );
	}

	/**
	 * Hide all notices from the settings page.
	 *
	 * @since    1.0.0
	 */
	public function wbcom_hide_all_admin_notices_from_setting_page() {
		$wbcom_pages_array  = array( 'wbcomplugins', 'wbcom-plugins-page', 'wbcom-support-page', 'bp-lock' );
		$wbcom_setting_page = filter_input( INPUT_GET, 'page', FILTER_SANITIZE_SPECIAL_CHARS ) ? filter_input( INPUT_GET, 'page', FILTER_SANITIZE_SPECIAL_CHARS ) : '';

		if ( in_array( $wbcom_setting_page, $wbcom_pages_array, true ) ) {
			remove_all_actions( 'admin_notices' );
			remove_all_actions( 'all_admin_notices' );
		}
	}

	/**
	 * Create options page content.
	 *
	 * @since    1.0.0
	 */
	public function bplock_options_page_content() {
		$tab = filter_input( INPUT_GET, 'tab', FILTER_SANITIZE_SPECIAL_CHARS ) ? filter_input( INPUT_GET, 'tab', FILTER_SANITIZE_SPECIAL_CHARS ) : 'welcome';
		?>
		<div class="wrap">
			<div class="wbcom-bb-plugins-offer-wrapper">
				<div id="wb_admin_logo">
				</div>
			</div>
			<div class="wbcom-wrap">
				<div class="blpro-header">
					<div class="wbcom_admin_header-wrapper">
						<div id="wb_admin_plugin_name">
							<?php esc_html_e( 'Private Community', 'bp-lock' ); ?>
							<span>
								<?php
								/* translators: %s: Plugin version number. */
								printf( esc_html__( 'Version %s', 'bp-lock' ), esc_attr( $this->version ) );
								?>
							</span>
						</div>
						<?php echo do_shortcode( '[wbcom_admin_setting_header]' ); ?>
					</div>
				</div>
				<div class="wbcom-admin-settings-page">
					<?php
					$this->bplock_plugin_settings_tabs();
					do_settings_sections( $tab );
					?>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Create tabs on the options page.
	 *
	 * @since    1.0.0
	 */
	public function bplock_plugin_settings_tabs() {
		$current_tab = filter_input( INPUT_GET, 'tab', FILTER_SANITIZE_SPECIAL_CHARS ) ? filter_input( INPUT_GET, 'tab', FILTER_SANITIZE_SPECIAL_CHARS ) : 'welcome';

		echo '<div class="wbcom-tabs-section"><div class="nav-tab-wrapper"><div class="wb-responsive-menu"><span>' . esc_html__( 'Menu', 'bp-lock' ) . '</span><input class="wb-toggle-btn" type="checkbox" id="wb-toggle-btn"><label class="wb-toggle-icon" for="wb-toggle-btn"><span class="wb-icon-bars"></span></label></div><ul>';
		foreach ( $this->plugin_settings_tabs as $tab_key => $tab_caption ) {
			$active = $current_tab === $tab_key ? 'nav-tab-active' : '';
			echo '<li class=' . esc_attr( $tab_key ) . '><a class="nav-tab ' . esc_attr( $active ) . '" href="?page=' . esc_attr( $this->plugin_name ) . '&tab=' . esc_attr( $tab_key ) . '">' . wp_kses( $tab_caption, array( 'span' => array( 'class' => array() ) ) ) . '</a></li>';
		}
		echo '</ul></div></div>';
	}

	/**
	 * Register General Settings.
	 *
	 * @since    1.0.0
	 */
	public function bplock_general_settings() {
		// Welcome tab.
		$this->plugin_settings_tabs['welcome'] = '<span class="dashicons dashicons-admin-home"></span> ' . esc_html__( 'Welcome', 'bp-lock' );
		add_settings_section( 'bplock_welcome_settings', ' ', array( $this, 'bplock_welcome_page_content' ), 'welcome' );

		// Partial Protection tab.
		$this->plugin_settings_tabs['partial-protection'] = '<span class="dashicons dashicons-unlock"></span> ' . esc_html__( 'Partial Protection', 'bp-lock' );
		add_settings_section( 'bplock_partial_protection', ' ', array( $this, 'bplock_partial_protection_content' ), 'partial-protection' );

		// Full Protection tab.
		$this->plugin_settings_tabs['full-protection'] = '<span class="dashicons dashicons-lock"></span> ' . esc_html__( 'Full Protection', 'bp-lock' );
		add_settings_section( 'bplock_full_protection', ' ', array( $this, 'bplock_full_protection_content' ), 'full-protection' );

		// Protection Rules tab.
		$this->plugin_settings_tabs['protection-rules'] = '<span class="dashicons dashicons-admin-settings"></span> ' . esc_html__( 'Protection Rules', 'bp-lock' );
		add_settings_section( 'bplock_protection_rules', ' ', array( $this, 'bplock_protection_rules_content' ), 'protection-rules' );

		// Support tab.
		$this->plugin_settings_tabs['support'] = '<span class="dashicons dashicons-sos"></span> ' . esc_html__( 'Support', 'bp-lock' );
		add_settings_section( 'bplock_support', ' ', array( $this, 'bplock_support_content' ), 'support' );
	}

	/**
	 * Welcome Tab Content.
	 *
	 * @since    1.0.0
	 */
	public function bplock_welcome_page_content() {
		if ( file_exists( BPLOCK_PLUGIN_PATH . 'admin/templates/bplock-welcome-page.php' ) ) {
			require_once BPLOCK_PLUGIN_PATH . 'admin/templates/bplock-welcome-page.php';
		}
	}

	/**
	 * General Tab Content.
	 *
	 * @since    1.0.0
	 */
	public function bplock_general_settings_content() {
		if ( file_exists( BPLOCK_PLUGIN_PATH . 'admin/includes/bplock-general-settings.php' ) ) {
			require_once BPLOCK_PLUGIN_PATH . 'admin/includes/bplock-general-settings.php';
		}
	}

	/**
	 * Partial Protection Tab Content.
	 *
	 * @since    1.0.0
	 */
	public function bplock_partial_protection_content() {
		if ( file_exists( BPLOCK_PLUGIN_PATH . 'admin/templates/bplock-partial-protection.php' ) ) {
			require_once BPLOCK_PLUGIN_PATH . 'admin/templates/bplock-partial-protection.php';
		}
	}

	/**
	 * Full Protection Tab Content.
	 *
	 * @since    1.0.0
	 */
	public function bplock_full_protection_content() {
		if ( file_exists( BPLOCK_PLUGIN_PATH . 'admin/templates/bplock-full-protection.php' ) ) {
			require_once BPLOCK_PLUGIN_PATH . 'admin/templates/bplock-full-protection.php';
		}
	}

	/**
	 * Protection Rules Tab Content.
	 *
	 * @since    1.0.0
	 */
	public function bplock_protection_rules_content() {
		if ( file_exists( BPLOCK_PLUGIN_PATH . 'admin/templates/bplock-protection-rules.php' ) ) {
			require_once BPLOCK_PLUGIN_PATH . 'admin/templates/bplock-protection-rules.php';
		}
	}

	/**
	 * Support Tab Content.
	 *
	 * @since    1.0.0
	 */
	public function bplock_support_content() {
		if ( file_exists( BPLOCK_PLUGIN_PATH . 'admin/templates/bplock-support.php' ) ) {
			require_once BPLOCK_PLUGIN_PATH . 'admin/templates/bplock-support.php';
		}
	}

	/**
	 * Register General tab settings.
	 *
	 * @since    1.0.0
	 */
	public function bplock_register_settings_function() {
		register_setting(
			'bplock_general_settings',
			'bplock_general_settings',
			array(
				'sanitize_callback' => array( $this, 'bplock_sanitize_settings' ),
			)
		);
	}

	/**
	 * Sanitize settings callback for WordPress Settings API.
	 * Properly sanitizes each field type to preserve formatting.
	 *
	 * @since    2.1.0
	 * @param    array $input Raw input from form submission.
	 * @return   array Sanitized settings.
	 */
	public function bplock_sanitize_settings( $input ) {
		if ( ! is_array( $input ) ) {
			return array();
		}

		$sanitized = array();

		// Get existing settings to preserve data from other tabs.
		$existing = get_option( 'bplock_general_settings', array() );

		// Merge with existing settings.
		$sanitized = $existing;

		// List of checkbox fields that should be removed when not present.
		$checkbox_fields = array( 'bplock-complete-site', 'bplock-bp-components', 'bplock-pages', 'bplock-custom-post-types' );

		// Remove checkbox values if they're not in the input (unchecked).
		foreach ( $checkbox_fields as $checkbox_field ) {
			if ( ! isset( $input[ $checkbox_field ] ) && isset( $sanitized[ $checkbox_field ] ) ) {
				unset( $sanitized[ $checkbox_field ] );
			}
		}

		// Sanitize each field based on its type.
		foreach ( $input as $key => $value ) {
			switch ( $key ) {
				case 'bp-components':
					// Array of component slugs.
					$sanitized[ $key ] = is_array( $value ) ? array_map( 'sanitize_text_field', $value ) : array();
					break;

				case 'locked-urls':
				case 'bplock-whitelist-urls':
					// Textarea fields - preserve line breaks.
					$sanitized[ $key ] = sanitize_textarea_field( $value );
					break;

				case 'locked_content':
				case 'custom_form_content':
					// Rich text fields - preserve HTML formatting and line breaks.
					$sanitized[ $key ] = wp_kses_post( $value );
					break;

				case 'logout_redirect_page':
					// Integer page ID.
					$sanitized[ $key ] = intval( $value );
					break;

				case 'bplock-complete-site':
				case 'bplock-bp-components':
				case 'bplock-pages':
				case 'bplock-custom-post-types':
					// Checkbox values - only save if 'on'.
					if ( 'on' === $value ) {
						$sanitized[ $key ] = 'on';
					} else {
						unset( $sanitized[ $key ] );
					}
					break;

				case 'lr-form':
					// Radio button - one of specific values.
					$allowed_values    = array( 'plugin_form', 'custom_form', 'page_redirect' );
					$sanitized[ $key ] = in_array( $value, $allowed_values, true ) ? $value : 'plugin_form';
					break;

				default:
					// Default to text field sanitization.
					$sanitized[ $key ] = sanitize_text_field( $value );
					break;
			}
		}

		return $sanitized;
	}

	/**
	 * AJAX handler to get all pages for whitelist.
	 *
	 * @since    1.0.0
	 */
	public function bplock_get_all_pages_ajax() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'bplock_admin_nonce' ) ) {
			wp_send_json_error( 'Invalid nonce' );
		}

		// Memory-efficient approach: Get only page IDs and generate URLs.
		$cache_key = 'bplock_all_page_ids_ajax';
		$page_ids  = wp_cache_get( $cache_key );

		if ( false === $page_ids ) {
			global $wpdb;
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$page_ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish'" );
			wp_cache_set( $cache_key, $page_ids, '', 3600 ); // Cache for 1 hour.
		}
		$page_urls = array();

		foreach ( $page_ids as $page_id ) {
			$page_urls[] = str_replace( home_url(), '', get_permalink( $page_id ) );
		}

		wp_send_json_success( $page_urls );
	}

	/**
	 * AJAX handler to save tab-specific settings.
	 * Preserves settings from other tabs while saving current tab.
	 *
	 * @since    1.0.0
	 */
	public function bplock_save_tab_settings_ajax() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'bplock_admin_nonce' ) ) {
			wp_send_json_error( 'Invalid security token. Please refresh the page and try again.' );
		}

		// Check user capabilities.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'You do not have permission to save these settings.' );
		}

		// Get current tab.
		$current_tab = isset( $_POST['tab'] ) ? sanitize_text_field( wp_unslash( $_POST['tab'] ) ) : '';

		// Get existing settings.
		$existing_settings = get_option( 'bplock_general_settings', array() );

		// Get new settings from the form - DON'T sanitize here to preserve formatting.
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$new_settings = isset( $_POST['bplock_general_settings'] ) ? wp_unslash( $_POST['bplock_general_settings'] ) : array();

		// Define which fields belong to each tab.
		$tab_fields = array(
			'partial-protection' => array( 'bp-components', 'locked-urls' ),
			'full-protection'    => array( 'bplock-complete-site', 'bplock-whitelist-urls' ),
			'protection-rules'   => array( 'locked_content', 'lr-form', 'custom_form_content', 'logout_redirect_page' ),
		);

		// Merge settings based on current tab.
		if ( isset( $tab_fields[ $current_tab ] ) ) {
			// Start with existing settings.
			$merged_settings = $existing_settings;

			// Update only the fields for the current tab.
			foreach ( $tab_fields[ $current_tab ] as $field ) {
				if ( isset( $new_settings[ $field ] ) ) {
					// Sanitize based on field type.
					if ( 'bp-components' === $field ) {
						$merged_settings[ $field ] = array_map( 'sanitize_text_field', (array) $new_settings[ $field ] );
					} elseif ( 'locked-urls' === $field || 'bplock-whitelist-urls' === $field ) {
						// Preserve line breaks in textarea fields.
						$merged_settings[ $field ] = sanitize_textarea_field( $new_settings[ $field ] );
					} elseif ( 'locked_content' === $field || 'custom_form_content' === $field ) {
						// Preserve HTML and line breaks in rich text fields.
						$merged_settings[ $field ] = wp_kses_post( $new_settings[ $field ] );
					} elseif ( 'bplock-complete-site' === $field ) {
						// Only save if value is 'on'.
						if ( 'on' === $new_settings[ $field ] ) {
							$merged_settings[ $field ] = 'on';
						} else {
							// Remove from settings if not 'on'.
							unset( $merged_settings[ $field ] );
						}
					} elseif ( 'logout_redirect_page' === $field ) {
						$merged_settings[ $field ] = intval( $new_settings[ $field ] );
					} elseif ( 'lr-form' === $field ) {
						$merged_settings[ $field ] = sanitize_text_field( $new_settings[ $field ] );
					} else {
						$merged_settings[ $field ] = sanitize_text_field( $new_settings[ $field ] );
					}
				} elseif ( 'bp-components' === $field ) {
					// Clear the array when no components are selected.
					$merged_settings[ $field ] = array();
				} elseif ( 'bplock-complete-site' === $field ) {
					// Remove from settings when checkbox is unchecked.
					unset( $merged_settings[ $field ] );
				}
			}

			// Save the merged settings.
			update_option( 'bplock_general_settings', $merged_settings );

			wp_send_json_success(
				array(
					'message' => 'Settings saved successfully!',
					'tab'     => $current_tab,
				)
			);
		} else {
			wp_send_json_error( 'Invalid tab specified.' );
		}
	}
}
