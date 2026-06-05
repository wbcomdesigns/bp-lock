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
 * Legacy admin service class — retained post-migration ONLY for:
 *   - bplock_sanitize_settings()   (called by Bp_Lock_Admin_Panel)
 *   - bplock_get_all_pages_ajax()  (wp_ajax_bplock_get_all_pages)
 *   - bplock_save_tab_settings_ajax() (wp_ajax_bplock_save_tab_settings)
 *
 * The menu, enqueue, nav-tab settings page, settings-section, per-tab
 * content, and notice-suppression methods were removed in 2.3.0 when the
 * card-panel admin (Bp_Lock_Admin_Panel) took over the UI surface.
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
		// Capability check (admin-only utility) — added in 2.3.0.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'You do not have permission to perform this action.' );
		}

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
