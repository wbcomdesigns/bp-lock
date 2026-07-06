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
}
