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

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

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

		/*
		 * Checkbox fields that must be cleared when absent from the POST.
		 *
		 * Only 'bplock-complete-site' is still rendered by any view. The
		 * card-panel admin stopped posting 'bplock-bp-components',
		 * 'bplock-pages' and 'bplock-custom-post-types' in 2.3.0, so keeping
		 * them here described a contract that no longer existed and invited
		 * cross-tab save bugs.
		 */
		$checkbox_fields = array( 'bplock-complete-site' );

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

		/**
		 * Filter how many pages the "add all pages" helper will return.
		 *
		 * The list is bounded because it is pasted into a textarea: a site with
		 * thousands of pages produced an unusable list, an unbounded
		 * `SELECT ID FROM wp_posts`, and one `get_permalink()` query per row.
		 *
		 * @since 2.4.0
		 * @param int $limit Maximum number of pages to return.
		 */
		$limit = (int) apply_filters( 'bplock_get_all_pages_limit', 500 );
		$limit = max( 1, $limit );

		/*
		 * get_posts() with `fields => ids` is a single indexed query, and
		 * `update_post_term_cache => false` keeps it lean. Priming the post
		 * cache once means the get_permalink() loop below costs no further
		 * queries - previously it issued one per page (a classic N+1).
		 */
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
		if ( $truncated ) {
			$page_ids = array_slice( $page_ids, 0, $limit );
		}

		if ( ! empty( $page_ids ) ) {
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
}
