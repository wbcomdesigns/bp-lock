<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://www.wbcomdesigns.com
 * @since      1.0.0
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/public
 * @author     Wbcom Designs <admin@wbcomdesigns.com>
 */
class Bp_Lock_Public {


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
	 * @param      string $plugin_name The name of the plugin.
	 * @param      string $version The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function bplock_enqueue_styles() {
		// Only load public assets for logged-out users (login/registration forms).
		if ( is_user_logged_in() ) {
			return;
		}

		$use_min = ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG );
		if ( is_rtl() ) {
			$min_rel = 'css/rtl/bp-lock-public.rtl.css';
			$src_rel = 'css/rtl/bp-lock-public.rtl.css';
		} else {
			$min_rel = 'css/min/bp-lock-public.min.css';
			$src_rel = 'css/bp-lock-public.css';
		}

		wp_enqueue_style( $this->plugin_name . '-font-awesome', BPLOCK_PLUGIN_URL . 'public/css/vendor/font-awesome.min.css', array(), $this->version, 'all' );
		wp_enqueue_style( $this->plugin_name, $this->bplock_asset_url( $min_rel, $src_rel, $use_min ), array(), $this->version, 'all' );
	}

	/**
	 * Resolve a public asset URL, falling back to the committed unminified
	 * source when the Grunt-built minified file is absent (dev checkout or an
	 * incomplete build). Without this, a missing `min/` build drops the entire
	 * front-end stylesheet/script and the protected page renders unstyled.
	 *
	 * @since 2.3.0
	 * @param string $min_rel Minified asset path, relative to `public/`.
	 * @param string $src_rel Unminified source path, relative to `public/`.
	 * @param bool   $use_min Whether to prefer the minified build.
	 * @return string Resolved asset URL.
	 */
	private function bplock_asset_url( $min_rel, $src_rel, $use_min = true ) {
		$base_dir = plugin_dir_path( __FILE__ );
		$relative = ( $use_min && file_exists( $base_dir . $min_rel ) ) ? $min_rel : $src_rel;

		// Final guard: if neither variant exists (e.g. missing RTL build), fall
		// back to the always-present unminified base stylesheet/script.
		if ( ! file_exists( $base_dir . $relative ) ) {
			$relative = ( false !== strpos( $src_rel, '.css' ) ) ? 'css/bp-lock-public.css' : 'js/bp-lock-public.js';
		}

		return plugin_dir_url( __FILE__ ) . $relative;
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function bplock_enqueue_scripts() {
		// Only load public assets for logged-out users (login/registration forms).
		if ( is_user_logged_in() ) {
			return;
		}

		$use_min = ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG );
		$js_url  = $this->bplock_asset_url( 'js/min/bp-lock-public.min.js', 'js/bp-lock-public.js', $use_min );
		wp_register_script( $this->plugin_name, $js_url, array( 'jquery' ), $this->version, false );
		wp_enqueue_script( $this->plugin_name );
		wp_localize_script(
			$this->plugin_name,
			'bplock_public_js_object',
			array(
				'ajaxurl'             => admin_url( 'admin-ajax.php' ),
				'nonce'               => wp_create_nonce( 'bp_lock_nonce' ),
				'is_recaptcha_active' => class_exists( 'Recaptcha_For_BuddyPress' ),
			)
		);

		wp_set_script_translations( $this->plugin_name, 'bp-lock' );
	}

	/**
	 * Check if the current page should be whitelisted (accessible without login).
	 *
	 * @since    1.0.0
	 * @return bool True if page should be accessible, false otherwise.
	 */
	private function bplock_is_whitelisted_page() {
		// Always allow access for logged-in users.
		if ( is_user_logged_in() ) {
			return true;
		}

		// Get current URL components.
		$current_url      = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
		$current_full_url = home_url( $current_url );
		$current_path     = wp_parse_url( $current_full_url, PHP_URL_PATH );

		// Get settings.
		$general_settings = get_option( 'bplock_general_settings', true );

		// Always allow access to the redirect page if set.
		$redirect_page = isset( $general_settings['logout_redirect_page'] ) ? $general_settings['logout_redirect_page'] : '';
		if ( ! empty( $redirect_page ) ) {
			global $post;
			if ( $post && (int) $redirect_page === $post->ID ) {
				return true;
			}
		}

		// Always allow BuddyPress activation pages (critical for user registration flow).
		// Use BP's native detection - works with custom slugs, pretty/non-pretty permalinks.
		if ( function_exists( 'bp_is_activation_page' ) && bp_is_activation_page() ) {
			return true;
		}
		// Fallback: Direct component check for edge cases.
		global $bp;
		if ( isset( $bp->current_component ) && 'activate' === $bp->current_component ) {
			return true;
		}

		// Check custom whitelisted URLs from textarea.
		$whitelist_urls = isset( $general_settings['bplock-whitelist-urls'] ) ? $general_settings['bplock-whitelist-urls'] : '';
		if ( ! empty( $whitelist_urls ) ) {
			// Split URLs by newline.
			$urls = explode( "\n", $whitelist_urls );

			/**
			 * Filter the whitelist URLs.
			 *
			 * @since 1.0.0
			 * @param array $urls Array of whitelisted URL patterns.
			 * @param string $current_url Current request URI.
			 */
			$urls = apply_filters( 'bplock_whitelist_urls', $urls, $current_url );

			foreach ( $urls as $url ) {
				$url = trim( $url );

				// Skip empty lines and comments.
				if ( empty( $url ) || 0 === strpos( $url, '#' ) ) {
					continue;
				}

				// Special check for homepage.
				if ( '/' === $url && ( is_home() || is_front_page() ) ) {
					return true;
				}

				// Handle wildcards (e.g., /docs/* to match all docs pages).
				$has_wildcard = false !== strpos( $url, '*' );
				if ( $has_wildcard ) {
					// Convert wildcard to regex pattern (fix: replace * before preg_quote to avoid escaping).
					$pattern = str_replace( '*', '___WILDCARD___', $url );
					$pattern = preg_quote( $pattern, '/' );
					$pattern = str_replace( '___WILDCARD___', '.*', $pattern );
					if ( preg_match( '/^' . $pattern . '$/i', $current_url ) ) {
						return true;
					}
					continue;
				}

				// Check for WordPress login page variations.
				if ( false !== strpos( $url, 'wp-login.php' ) ) {
					if ( false !== strpos( $current_url, $url ) ) {
						return true;
					}
				}

				// Check for BuddyPress register page.
				if ( 'register' === $url ) {
					// Check multiple BuddyPress register detection methods.
					if ( function_exists( 'bp_is_register_page' ) && bp_is_register_page() ) {
						return true;
					}
					global $bp;
					if ( isset( $bp->current_component ) && 'register' === $bp->current_component ) {
						return true;
					}
					if ( false !== strpos( $current_url, '/register' ) ) {
						return true;
					}
				}

				// Remove leading/trailing slashes for comparison.
				$url_clean     = trim( $url, '/' );
				$current_check = trim( $current_url, '/' );

				// Check if URL matches current page.
				if ( ! empty( $url_clean ) ) {
					// Check for exact match or partial match.
					if ( $current_check === $url_clean || false !== strpos( $current_check, $url_clean ) ) {
						return true;
					}

					// Check against full URL.
					if ( false !== strpos( $current_full_url, $url ) ) {
						return true;
					}

					// Check if it's a page slug.
					global $post;
					if ( $post && $post->post_name === $url_clean ) {
						return true;
					}

					// Check if it's a page ID.
					if ( $post && is_numeric( $url ) && (int) $url === $post->ID ) {
						return true;
					}
				}
			}
		}

		// Allow AJAX requests for login/register functionality.
		if ( wp_doing_ajax() ) {
			return true;
		}

		// Allow REST API authentication endpoints.
		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			$rest_route = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
			if ( false !== strpos( $rest_route, '/wp-json/' ) ) {
				// Allow authentication-related endpoints.
				if ( false !== strpos( $rest_route, '/jwt-auth/' ) ||
					false !== strpos( $rest_route, '/wp/v2/users/register' ) ||
					false !== strpos( $rest_route, '/wp/v2/users/lostpassword' ) ) {
					return true;
				}
			}
		}

		return false;
	}

	/**
	 * Whether the lock is active in any mode (Full Protection, or Partial with
	 * at least one locked BuddyPress component / URL). Used by the REST and
	 * feed/sitemap guards to decide when to enforce.
	 *
	 * @since 2.3.1
	 * @param array $general_settings Plugin settings.
	 * @return bool
	 */
	private function bplock_is_lock_active( $general_settings ) {
		if ( isset( $general_settings['bplock-complete-site'] ) && 'on' === $general_settings['bplock-complete-site'] ) {
			return true;
		}
		if ( ! empty( $general_settings['bp-components'] ) && is_array( $general_settings['bp-components'] ) ) {
			return true;
		}
		if ( ! empty( $general_settings['locked-urls'] ) ) {
			return true;
		}
		$legacy_pages = get_option( 'bplock-pages', array() );
		if ( ! empty( $legacy_pages ) && is_array( $legacy_pages ) ) {
			return true;
		}
		return false;
	}

	/**
	 * Resolve the current REST route (relative to the REST prefix), without a
	 * leading/trailing slash or query string. Runs during
	 * `rest_authentication_errors`, i.e. after the request is parsed.
	 *
	 * @since 2.3.1
	 * @return string
	 */
	private function bplock_current_rest_route() {
		$route = '';
		if ( ! empty( $GLOBALS['wp']->query_vars['rest_route'] ) ) {
			$route = $GLOBALS['wp']->query_vars['rest_route'];
		} else {
			$uri    = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
			$prefix = trailingslashit( rest_get_url_prefix() );
			$pos    = strpos( $uri, $prefix );
			if ( false !== $pos ) {
				$route = substr( $uri, $pos + strlen( $prefix ) );
			}
		}
		$route = (string) $route;
		$query = strpos( $route, '?' );
		if ( false !== $query ) {
			$route = substr( $route, 0, $query );
		}
		return trim( $route, '/' );
	}

	/**
	 * Whether a REST route stays reachable for logged-out visitors even while
	 * the lock is active - the authentication/registration allowlist. Filterable
	 * so JWT/OAuth or custom auth plugins can extend it.
	 *
	 * @since 2.3.1
	 * @param string $route            Current REST route.
	 * @param array  $general_settings Plugin settings.
	 * @return bool
	 */
	private function bplock_is_rest_route_allowed( $route, $general_settings ) {
		$allowed = array(
			'jwt-auth/v1/token',
			'jwt-auth/v1/token/validate',
		);

		/**
		 * Filter the REST routes that remain accessible to logged-out visitors
		 * while the lock is active (login, token, registration, etc.). Each entry
		 * is matched as an exact route or a route prefix.
		 *
		 * @since 2.3.1
		 * @param array  $allowed          Allowed route prefixes.
		 * @param string $route            Current REST route.
		 * @param array  $general_settings Plugin settings.
		 */
		$allowed = apply_filters( 'bplock_rest_allowed_routes', $allowed, $route, $general_settings );

		foreach ( (array) $allowed as $prefix ) {
			$prefix = trim( (string) $prefix, '/' );
			if ( '' === $prefix ) {
				continue;
			}
			if ( $route === $prefix || 0 === strpos( $route, $prefix . '/' ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Block REST API access for logged-out visitors while the lock is active.
	 *
	 * The template-level hooks (`template_include`/`bp_located_template`) never
	 * fire for REST requests, so without this a "private community" leaks every
	 * member, group, activity, page and post over `/wp-json/`. Full Protection
	 * blocks the whole API (minus an auth allowlist); Partial Protection blocks
	 * the BuddyPress namespace and user enumeration when any component is locked,
	 * leaving intentionally-public content reachable.
	 *
	 * @since 2.3.1
	 * @param WP_Error|null|true $errors Existing authentication errors.
	 * @return WP_Error|null|true
	 */
	public function bplock_restrict_rest_api( $errors ) {
		// Respect an explicit auth failure another plugin already set. A `true`
		// value only means "anonymous access was permitted" for this request -
		// on a private site we still enforce the lock, so we must NOT bail on
		// true (only on a real WP_Error).
		if ( is_wp_error( $errors ) ) {
			return $errors;
		}
		// Logged-in users are never restricted.
		if ( is_user_logged_in() ) {
			return $errors;
		}

		$general_settings = get_option( 'bplock_general_settings', array() );
		if ( ! is_array( $general_settings ) ) {
			$general_settings = array();
		}

		if ( ! $this->bplock_is_lock_active( $general_settings ) ) {
			return $errors;
		}

		$route = $this->bplock_current_rest_route();

		// Always keep the authentication/registration allowlist open.
		if ( $this->bplock_is_rest_route_allowed( $route, $general_settings ) ) {
			return $errors;
		}

		$complete_site = isset( $general_settings['bplock-complete-site'] ) && 'on' === $general_settings['bplock-complete-site'];

		if ( $complete_site ) {
			$should_block = true;
		} else {
			// Partial mode: lock the BuddyPress REST namespace and core user
			// enumeration when any BP component is locked; leave the rest public.
			$should_block = false;
			if ( ! empty( $general_settings['bp-components'] ) && is_array( $general_settings['bp-components'] ) ) {
				if ( 0 === strpos( $route, 'buddypress/' ) || 'wp/v2/users' === $route || 0 === strpos( $route, 'wp/v2/users/' ) ) {
					$should_block = true;
				}
			}
		}

		/**
		 * Filter whether the current REST route is blocked for logged-out
		 * visitors while the lock is active.
		 *
		 * @since 2.3.1
		 * @param bool   $should_block     Whether to block the route.
		 * @param string $route            Current REST route.
		 * @param array  $general_settings Plugin settings.
		 */
		$should_block = apply_filters( 'bplock_restrict_rest_route', $should_block, $route, $general_settings );

		if ( $should_block ) {
			return new WP_Error(
				'bplock_rest_forbidden',
				__( 'This site is private. Please log in to access the REST API.', 'bp-lock' ),
				array( 'status' => rest_authorization_required_code() )
			);
		}

		return $errors;
	}

	/**
	 * Block feeds and XML sitemaps for logged-out visitors when the whole site
	 * is locked (Full Protection). These are served before `template_include`,
	 * so they otherwise bypass the lock and syndicate/enumerate private content.
	 * Partial Protection intentionally keeps public content reachable, so its
	 * feed/sitemap stay open.
	 *
	 * @since 2.3.1
	 * @return void
	 */
	public function bplock_restrict_feeds_and_sitemaps() {
		if ( is_user_logged_in() ) {
			return;
		}

		$is_feed    = is_feed();
		$is_sitemap = (bool) get_query_var( 'sitemap' ) || (bool) get_query_var( 'sitemap-stylesheet' );
		if ( ! $is_feed && ! $is_sitemap ) {
			return;
		}

		$general_settings = get_option( 'bplock_general_settings', array() );
		if ( ! is_array( $general_settings ) ) {
			$general_settings = array();
		}

		// Only guard when the entire site is private.
		if ( ! isset( $general_settings['bplock-complete-site'] ) || 'on' !== $general_settings['bplock-complete-site'] ) {
			return;
		}

		// Honour the whitelist (e.g. an explicitly public URL).
		if ( $this->bplock_is_whitelisted_page() ) {
			return;
		}

		/**
		 * Filter whether the current feed/sitemap request is blocked for
		 * logged-out visitors while Full Protection is active.
		 *
		 * @since 2.3.1
		 * @param bool  $block            Whether to block the request.
		 * @param array $general_settings Plugin settings.
		 */
		if ( ! apply_filters( 'bplock_restrict_feeds', true, $general_settings ) ) {
			return;
		}

		nocache_headers();
		wp_die(
			esc_html__( 'This content is private. Please log in to view it.', 'bp-lock' ),
			esc_html__( 'Private content', 'bp-lock' ),
			array( 'response' => 403 )
		);
	}

	/**
	 * Apply protection (redirect or template) based on settings.
	 *
	 * @since    1.0.0
	 * @param string $template Current template.
	 * @param array  $general_settings Plugin settings.
	 * @return string Modified template.
	 */
	private function bplock_apply_protection( $template, $general_settings ) {
		global $bplock;

		/**
		 * Filter the protection method before applying protection.
		 *
		 * @since 1.0.0
		 * @param string $lr_form Protection method (plugin_form, custom_form, page_redirect).
		 * @param array $general_settings Plugin settings.
		 */
		$lr_form = apply_filters(
			'bplock_protection_method',
			isset( $general_settings['lr-form'] ) ? $general_settings['lr-form'] : 'plugin_form',
			$general_settings
		);

		/**
		 * Fires before applying protection to a page.
		 *
		 * @since 1.0.0
		 * @param string $lr_form Protection method.
		 * @param array $general_settings Plugin settings.
		 */
		do_action( 'bplock_before_apply_protection', $lr_form, $general_settings );

		if ( 'page_redirect' === $lr_form ) {
			$redirepage     = isset( $general_settings['logout_redirect_page'] ) ? $general_settings['logout_redirect_page'] : '';
			$redirepage_url = get_permalink( $redirepage );

			/**
			 * Filter the redirect URL for protected pages.
			 *
			 * @since 1.0.0
			 * @param string $redirepage_url Redirect URL.
			 * @param int $redirepage Redirect page ID.
			 */
			$redirepage_url = apply_filters( 'bplock_redirect_url', $redirepage_url, $redirepage );

			if ( ! empty( $redirepage_url ) ) {
				// Use PHP redirect instead of JavaScript.
				wp_safe_redirect( $redirepage_url );
				exit();
			}
		} elseif ( file_exists( $bplock->locked_content_template ) ) {
			$template = $bplock->locked_content_template;
		}

		/**
		 * Filter the template used for protected content.
		 *
		 * @since 1.0.0
		 * @param string $template Template path.
		 * @param string $lr_form Protection method.
		 * @param array $general_settings Plugin settings.
		 */
		return apply_filters( 'bplock_protected_template', $template, $lr_form, $general_settings );
	}

	/**
	 * Lock the complete site for non-logged-in users.
	 *
	 * @since    1.0.0
	 * @param string $template Current template.
	 * @return string Modified template.
	 */
	public function bplock_lock_complete_site( $template ) {
		$general_settings = get_option( 'bplock_general_settings', true );

		// Check if complete site lock is enabled.
		if ( ! isset( $general_settings['bplock-complete-site'] ) || 'on' !== $general_settings['bplock-complete-site'] ) {
			return $template;
		}

		// Check if user is logged in or on a whitelisted page.
		if ( $this->bplock_is_whitelisted_page() ) {
			return $template;
		}

		// Apply the protection.
		return $this->bplock_apply_protection( $template, $general_settings );
	}

	/**
	 * Modify the template of the locked pages.
	 *
	 * @since    1.0.0
	 *
	 * @param string $template BuddyPress Templates.
	 * @return string The modified template.
	 */
	public function bplock_lock_pages( $template ) {
		global $post, $bplock, $wp;

		$general_settings = get_option( 'bplock_general_settings', true );
		$lr_form          = isset( $general_settings['lr-form'] ) ? $general_settings['lr-form'] : 'plugin_form';

		// If complete site lock is enabled, handle it there instead.
		if ( isset( $general_settings['bplock-complete-site'] ) && 'on' === $general_settings['bplock-complete-site'] ) {
			return $this->bplock_lock_complete_site( $template );
		}

		// Check if user is logged in.
		if ( is_user_logged_in() ) {
			return $template;
		}

		// Check new URL-based protection first.
		$protected   = false;
		$current_url = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';

		// Get current URL as full URL for better comparison.
		$current_full_url = home_url( $current_url );

		/**
		 * Filter whether the current page should be protected.
		 *
		 * @since 1.0.0
		 * @param bool $protected Whether the page is protected.
		 * @param string $current_url Current request URI.
		 * @param array $general_settings Plugin settings.
		 */
		$protected = apply_filters( 'bplock_is_page_protected', $protected, $current_url, $general_settings );

		if ( ! $protected && isset( $general_settings['locked-urls'] ) && ! empty( $general_settings['locked-urls'] ) ) {
			$locked_urls = explode( "\n", $general_settings['locked-urls'] );

			/**
			 * Filter the list of locked URLs.
			 *
			 * @since 1.0.0
			 * @param array $locked_urls Array of locked URL patterns.
			 * @param string $current_url Current request URI.
			 */
			$locked_urls = apply_filters( 'bplock_locked_urls', $locked_urls, $current_url );

			// Resolve the request to its real permalink path so a URL-locked page
			// accessed via ?page_id=/?p=/?name= still matches (raw REQUEST_URI of
			// "/?page_id=42" would never match a stored "/members" pattern).
			$resolved_clean = '';
			$queried_id     = get_queried_object_id();
			if ( $queried_id ) {
				$permalink = get_permalink( $queried_id );
				if ( $permalink ) {
					$resolved_clean = trim( (string) wp_parse_url( $permalink, PHP_URL_PATH ), '/' );
				}
			}

			foreach ( $locked_urls as $url ) {
				$url = trim( $url );
				// Skip comments and empty lines.
				if ( empty( $url ) || 0 === strpos( $url, '#' ) ) {
					continue;
				}

				// Normalize URLs: if locked URL is full URL, extract path; otherwise use as-is.
				$url_path = $url;
				if ( 0 === strpos( $url, 'http://' ) || 0 === strpos( $url, 'https://' ) ) {
					// Extract path from full URL.
					$parsed   = wp_parse_url( $url );
					$url_path = isset( $parsed['path'] ) ? $parsed['path'] : '/';
					// Add query string if present.
					if ( isset( $parsed['query'] ) ) {
						$url_path .= '?' . $parsed['query'];
					}
					// Add fragment if present.
					if ( isset( $parsed['fragment'] ) ) {
						$url_path .= '#' . $parsed['fragment'];
					}
				}

				// Check for wildcard patterns.
				if ( false !== strpos( $url_path, '*' ) ) {
					// Replace * with placeholder, quote, then replace placeholder with .*.
					$pattern = str_replace( '*', '___WILDCARD___', $url_path );
					$pattern = preg_quote( $pattern, '/' );
					$pattern = str_replace( '___WILDCARD___', '.*', $pattern );
					if ( preg_match( '/^' . $pattern . '$/i', $current_url ) ) {
						$protected = true;
						break;
					}
				} else {
					// Check if current URL matches the pattern (with or without trailing slash).
					$url_clean = trim( $url_path, '/' );

					// Test both the raw request path and the resolved permalink path,
					// so /members and /?page_id=<members-page> are both caught.
					$candidates = array( trim( $current_url, '/' ) );
					if ( '' !== $resolved_clean ) {
						$candidates[] = $resolved_clean;
					}

					foreach ( $candidates as $candidate ) {
						// Exact match.
						if ( $candidate === $url_clean
							// Sub-path boundary: /page matches /page/subpage but not /page-2.
							|| 0 === strpos( $candidate, $url_clean . '/' )
							// Query string or fragment boundary.
							|| 0 === strpos( $candidate, $url_clean . '?' )
							|| 0 === strpos( $candidate, $url_clean . '#' ) ) {
							$protected = true;
							break 2;
						}
					}
				}
			}
		}

		// Fallback to old page-based protection.
		if ( ! $protected && isset( $general_settings['bplock-pages'] ) ) {
			$locked_pages = get_option( 'bplock-pages', true );
			$current_url  = home_url( $wp->request );

			if ( is_array( $locked_pages ) ) {
				// Check by page ID.
				if ( ! empty( $post ) && in_array( (int) $post->ID, array_map( 'intval', $locked_pages ), true ) ) {
					$protected = true;
				} elseif ( ! empty( $locked_pages ) && count( $locked_pages ) < 1000 ) {
					// Check by slug - memory efficient batch query.
					global $wpdb;
					$page_ids = array_filter( array_map( 'intval', $locked_pages ) );
					if ( ! empty( $page_ids ) ) {
						// Cache slugs lookup.
						$cache_key = 'bplock_page_slugs_' . md5( wp_json_encode( $page_ids ) );
						$slugs     = wp_cache_get( $cache_key );

						if ( false === $slugs ) {
							$placeholders = implode( ',', array_fill( 0, count( $page_ids ), '%d' ) );
							$query        = $wpdb->prepare(
								// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare
								"SELECT post_name FROM {$wpdb->posts} WHERE ID IN ($placeholders) AND post_type = 'page'",
								...$page_ids
							);
							// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery
							$slugs = $wpdb->get_col( $query );
							wp_cache_set( $cache_key, $slugs, '', 3600 ); // Cache for 1 hour.
						}

						foreach ( $slugs as $slug ) {
							if ( $slug && false !== strpos( $current_url, $slug ) ) {
								$protected = true;
								break;
							}
						}
					}
				}
			}
		}

		// Apply protection if needed.
		if ( $protected ) {
			/**
			 * Fires before protecting a page.
			 *
			 * @since 1.0.0
			 * @param string $current_url Current request URI.
			 * @param array $general_settings Plugin settings.
			 */
			do_action( 'bplock_protecting_page', $current_url, $general_settings );

			$template = $this->bplock_apply_protection( $template, $general_settings );
		}

		/**
		 * Filter the final template for the page.
		 *
		 * @since 1.0.0
		 * @param string $template Template path.
		 * @param bool $protected Whether the page was protected.
		 * @param array $general_settings Plugin settings.
		 */
		return apply_filters( 'bplock_page_template', $template, $protected, $general_settings );
	}

	/**
	 * Exclude locked content from search results.
	 *
	 * @since 1.0.0
	 * @param WP_Query $query The WP_Query instance (passed by reference).
	 * @return WP_Query The modified query.
	 */
	public function bplock_exclude_search( $query ) {
		global $wp;

		$general_settings = get_option( 'bplock_general_settings', true );

		// Skip if user is logged in.
		if ( is_user_logged_in() ) {
			return $query;
		}

		$match = array();

		// If Full Protection is enabled, exclude ALL pages except whitelisted ones.
		if ( isset( $general_settings['bplock-complete-site'] ) && 'on' === $general_settings['bplock-complete-site'] ) {
			// Get whitelisted page IDs efficiently.
			$whitelist_urls  = isset( $general_settings['bplock-whitelist-urls'] ) ? $general_settings['bplock-whitelist-urls'] : '';
			$whitelisted_ids = array();

			if ( ! empty( $whitelist_urls ) ) {
				$urls = explode( "\n", $whitelist_urls );
				foreach ( $urls as $url ) {
					$url = trim( $url );
					if ( empty( $url ) || 0 === strpos( $url, '#' ) || false !== strpos( $url, '*' ) ) {
						continue;
					}
					// Try to find page by path - memory efficient.
					$url_trimmed = trim( $url, '/' );
					if ( ! empty( $url_trimmed ) ) {
						$cache_key = 'bplock_page_by_path_' . md5( $url_trimmed );
						$page_id   = wp_cache_get( $cache_key );

						if ( false === $page_id ) {
							global $wpdb;
							// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
							$page_id = $wpdb->get_var(
								$wpdb->prepare(
									"SELECT ID FROM {$wpdb->posts} WHERE post_name = %s AND post_type = 'page' AND post_status = 'publish' LIMIT 1",
									$url_trimmed
								)
							);
							wp_cache_set( $cache_key, $page_id ? $page_id : 0, '', 3600 ); // Cache for 1 hour.
						}
						if ( $page_id ) {
							$whitelisted_ids[] = (int) $page_id;
						}
					}
				}
			}

			// Memory-efficient approach: Get all page IDs without loading full objects.
			$cache_key    = 'bplock_all_published_page_ids';
			$all_page_ids = wp_cache_get( $cache_key );

			if ( false === $all_page_ids ) {
				global $wpdb;
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
				$all_page_ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish'" );
				wp_cache_set( $cache_key, $all_page_ids, '', 3600 ); // Cache for 1 hour.
			}

			// Exclude all pages that are NOT whitelisted.
			foreach ( $all_page_ids as $page_id ) {
				if ( ! in_array( (int) $page_id, $whitelisted_ids, true ) ) {
					$match[] = (int) $page_id;
				}
			}
		} else {
			// Partial Protection mode - only exclude specifically protected content.

			// Get locked components from both old and new locations.
			$locked_bp_components = isset( $general_settings['bp-components'] ) ? $general_settings['bp-components'] : get_option( 'bp-components', array() );

			// Get locked pages from old location (new system uses URLs, harder to exclude from search).
			$locked_pages = get_option( 'bplock-pages', array() );
			// Exclude BuddyPress component pages.
			if ( ! empty( $locked_bp_components ) && is_array( $locked_bp_components ) ) {
				foreach ( $locked_bp_components as $bpc ) {
					$cache_key = 'bplock_component_page_id_' . md5( $bpc );
					$pid       = wp_cache_get( $cache_key );

					if ( false === $pid ) {
						global $wpdb;
						// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
						$pid = $wpdb->get_var(
							$wpdb->prepare(
								"SELECT ID FROM {$wpdb->posts} WHERE post_name = %s AND post_type = 'page' AND post_status = 'publish' LIMIT 1",
								$bpc
							)
						);
						wp_cache_set( $cache_key, $pid ? $pid : 0, '', 3600 ); // Cache for 1 hour.
					}
					if ( $pid ) {
						$match[] = (int) $pid;
					}
				}
			}

			// Exclude locked pages.
			if ( ! empty( $locked_pages ) && is_array( $locked_pages ) ) {
				foreach ( $locked_pages as $pid ) {
					if ( $pid && ! in_array( (int) $pid, array_map( 'intval', $match ), true ) ) {
						$match[] = $pid;
					}
				}
			}

			// For URL-based protection, try to find matching pages.
			if ( isset( $general_settings['locked-urls'] ) && ! empty( $general_settings['locked-urls'] ) ) {
				$locked_urls = explode( "\n", $general_settings['locked-urls'] );
				foreach ( $locked_urls as $url ) {
					$url = trim( $url );
					if ( empty( $url ) || 0 === strpos( $url, '#' ) || false !== strpos( $url, '*' ) ) {
						continue; // Skip comments and wildcards.
					}
					// Try to find page by path - memory efficient.
					$url_trimmed = trim( $url, '/' );
					if ( ! empty( $url_trimmed ) ) {
						$cache_key = 'bplock_locked_url_page_id_' . md5( $url_trimmed );
						$page_id   = wp_cache_get( $cache_key );

						if ( false === $page_id ) {
							global $wpdb;
							// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
							$page_id = $wpdb->get_var(
								$wpdb->prepare(
									"SELECT ID FROM {$wpdb->posts} WHERE post_name = %s AND post_type = 'page' AND post_status = 'publish' LIMIT 1",
									$url_trimmed
								)
							);
							wp_cache_set( $cache_key, $page_id ? $page_id : 0, '', 3600 ); // Cache for 1 hour.
						}
						if ( $page_id && ! in_array( (int) $page_id, array_map( 'intval', $match ), true ) ) {
							$match[] = (int) $page_id;
						}
					}
				}
			}
		}
		if ( $query->is_search ) {
			if ( ! empty( $match ) ) {
				$query->set( 'post__not_in', $match );
			}
		}

		return $query;
	}


	/**
	 * Modify the BuddyPress components template.
	 *
	 * @since    1.0.0
	 *
	 * @param array  $found_template Array of templates to attempt to load.
	 * @param string $templates Located template path.
	 * @return string The modified template.
	 */
	public function bplock_lock_bp_components( $found_template, $templates ) {
		global $bplock, $bp, $wp;

		$general_settings = get_option( 'bplock_general_settings', true );

		// If complete site lock is enabled and user is not logged in.
		if ( isset( $general_settings['bplock-complete-site'] ) && 'on' === $general_settings['bplock-complete-site'] && ! is_user_logged_in() ) {
			// Check if we're on a whitelisted page.
			if ( ! $this->bplock_is_whitelisted_page() ) {
				return $this->bplock_apply_protection( $found_template, $general_settings );
			}
			return $found_template;
		}

		// Get locked components from both old and new locations.
		$locked_bp_components = array();

		// Check new location first (in general settings).
		if ( isset( $general_settings['bp-components'] ) && is_array( $general_settings['bp-components'] ) ) {
			$locked_bp_components = $general_settings['bp-components'];
		}

		$lr_form = isset( $general_settings['lr-form'] ) ? $general_settings['lr-form'] : 'plugin_form';

		// Check if current component is protected.
		$protected = false;
		if ( ! is_user_logged_in() && ! empty( $locked_bp_components ) ) {
			// Check by component name.
			if ( isset( $bp->current_component ) && in_array( $bp->current_component, $locked_bp_components, true ) ) {
				$protected = true;
			} else {
				// Check by URL match.
				$current_url = home_url( $wp->request );
				foreach ( $locked_bp_components as $component ) {
					if ( false !== strpos( $current_url, $component ) ) {
						$protected = true;
						break;
					}
				}
			}
		}

		if ( $protected ) {
			$found_template = $this->bplock_apply_protection( $found_template, $general_settings );
		}
		return $found_template;
	}

	/**
	 * The shortcode template for user login.
	 *
	 * @since    1.0.0
	 */
	public function bplock_login_form_template() {
		global $bplock;
		?>
		<div class="bplock-login-form-container">
			<ul class="bplock-login-shortcode-tabs">
				<li class="tab-link current" id="bplock-login-tab" data-tab="tab-login"><i class="fa fa-sign-in" aria-hidden="true"></i> <?php esc_html_e( 'Login', 'bp-lock' ); ?></li>
				<?php $users_can_register = get_option( 'users_can_register' ); ?>
				<?php if ( $users_can_register ) { ?>
					<li class="tab-link" id="bplock-register-tab" data-tab="tab-register"><i class="fa fa-user-plus" aria-hidden="true"></i> <?php esc_html_e( 'Register', 'bp-lock' ); ?></li>
				<?php } ?>
			</ul>
			<div id="tab-login" class="tab-content current">
				<?php
				$file = $this->bplock_get_template( 'bplock-login-form.php' );
				if ( ! empty( $file ) && is_string( $file ) && file_exists( $file ) ) {
					include_once $file;
				}
				?>
			</div>
			<div id="tab-register" class="tab-content">
				<?php
				// $file = BPLOCK_PLUGIN_PATH . 'public/templates/bplock-register-form.php';
				$file = $this->bplock_get_template( 'bplock-register-form.php' );
				if ( null !== $file && '' !== $file && file_exists( $file ) ) {
					include_once $file;
				}
				?>
			</div>
		</div>
		</div>
		<?php
	}

	/**
	 * Check if rate limit has been exceeded for login attempts.
	 *
	 * @since 1.0.0
	 * @param string $identifier User identifier (username or IP).
	 * @return bool True if rate limit exceeded, false otherwise.
	 */
	private function bplock_is_rate_limited( $identifier ) {
		$transient_key = 'bplock_login_attempts_' . md5( $identifier );
		$attempts      = get_transient( $transient_key );

		if ( false === $attempts ) {
			$attempts = 0;
		}

		// Allow 5 attempts per 15 minutes.
		if ( $attempts >= 5 ) {
			return true;
		}

		return false;
	}

	/**
	 * Increment login attempts counter.
	 *
	 * @since 1.0.0
	 * @param string $identifier User identifier (username or IP).
	 */
	private function bplock_increment_login_attempts( $identifier ) {
		$transient_key = 'bplock_login_attempts_' . md5( $identifier );
		$attempts      = get_transient( $transient_key );

		if ( false === $attempts ) {
			$attempts = 0;
		}

		++$attempts;
		// Set transient for 15 minutes.
		set_transient( $transient_key, $attempts, 15 * MINUTE_IN_SECONDS );
	}

	/**
	 * Clear login attempts counter.
	 *
	 * @since 1.0.0
	 * @param string $identifier User identifier (username or IP).
	 */
	private function bplock_clear_login_attempts( $identifier ) {
		$transient_key = 'bplock_login_attempts_' . md5( $identifier );
		delete_transient( $transient_key );
	}

	/**
	 * AJAX server, to login the user.
	 *
	 * @since 1.0.0
	 */
	public function bplock_login() {
		if ( isset( $_POST['nonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'bp_lock_nonce' ) ) {
			exit();
		}
		if ( isset( $_POST['action'] ) && 'bplock_login' === $_POST['action'] ) {
			$username = isset( $_POST['username'] ) ? sanitize_text_field( wp_unslash( $_POST['username'] ) ) : '';
			// Don't sanitize password to preserve special characters.
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$password = isset( $_POST['password'] ) ? wp_unslash( $_POST['password'] ) : '';

			// Validate input fields.
			if ( empty( $username ) ) {
				$response = array(
					'message'       => esc_html__( 'Please enter your username or email address.', 'bp-lock' ),
					'login_success' => 'no',
				);
				wp_send_json_success( $response );
				die;
			}

			if ( empty( $password ) ) {
				$response = array(
					'message'       => esc_html__( 'Please enter your password.', 'bp-lock' ),
					'login_success' => 'no',
				);
				wp_send_json_success( $response );
				die;
			}

			// Get user IP for rate limiting.
			$user_ip               = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
			$rate_limit_identifier = $username ? $username : $user_ip;

			// Check rate limiting.
			if ( $this->bplock_is_rate_limited( $rate_limit_identifier ) ) {
				$response = array(
					'message'       => esc_html__( 'Too many login attempts. Please try again after 15 minutes.', 'bp-lock' ),
					'login_success' => 'no',
				);
				wp_send_json_success( $response );
				die;
			}

			$credentials   = array(
				'user_login'    => $username,
				'user_password' => $password,
				'remember'      => true,
			);
			$secure_cookie = true;
			$user          = wp_signon( $credentials, $secure_cookie );
			if ( is_wp_error( $user ) ) {
				// Increment failed login attempts.
				$this->bplock_increment_login_attempts( $rate_limit_identifier );
				$login_success = 'no';

				// Provide more specific error messages.
				$error_code = $user->get_error_code();
				switch ( $error_code ) {
					case 'invalid_username':
						$msg = esc_html__( 'Invalid username. Please check your username and try again.', 'bp-lock' );
						break;
					case 'invalid_email':
						$msg = esc_html__( 'Invalid email address. Please check your email and try again.', 'bp-lock' );
						break;
					case 'incorrect_password':
						$attempts_left = 5 - (int) get_transient( 'bplock_login_attempts_' . md5( $rate_limit_identifier ) );
						$msg           = sprintf(
							/* translators: %d: number of remaining attempts */
							esc_html__( 'Incorrect password. You have %d attempt(s) remaining.', 'bp-lock' ),
							max( 0, $attempts_left )
						);
						break;
					case 'authentication_failed':
						$msg = esc_html__( 'Authentication failed. Please contact the site administrator.', 'bp-lock' );
						break;
					default:
						// Fall back to original error message.
						$msg = $user->get_error_message();
						if ( empty( $msg ) ) {
							$msg = esc_html__( 'Login failed. Please check your credentials and try again.', 'bp-lock' );
						}
						break;
				}
			} else {
				// Clear login attempts on successful login.
				$this->bplock_clear_login_attempts( $rate_limit_identifier );
				$login_success = 'yes';
				$msg           = esc_html__( 'Login successful! Redirecting you now...', 'bp-lock' );
			}
			$response = array(
				'message'       => apply_filters( 'bplock_login_success_message', $msg ),
				'login_success' => $login_success,
			);
			wp_send_json_success( $response );
			die;
		}
	}

	/**
	 * AJAX server, to register the user.
	 *
	 * @since 1.0.0
	 */
	public function bplock_register() {
		// Security: Nonce must be present and valid.
		if ( ! isset( $_POST['nonce'] ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Security check failed: Missing nonce.', 'bp-lock' ) ) );
			die;
		}

		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'bp_lock_nonce' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Security check failed: Invalid nonce.', 'bp-lock' ) ) );
			die;
		}

		// Security: Check if WordPress registration is enabled.
		if ( ! get_option( 'users_can_register' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Registration is currently disabled.', 'bp-lock' ) ) );
			die;
		}

		if ( isset( $_POST['action'] ) && 'bplock_register' === $_POST['action'] ) {
			$email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
			$username = isset( $_POST['username'] ) ? sanitize_text_field( wp_unslash( $_POST['username'] ) ) : '';
			// Don't sanitize password to preserve special characters.
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$password = isset( $_POST['password'] ) ? wp_unslash( $_POST['password'] ) : '';

			// Validate required fields.
			if ( empty( $username ) ) {
				$response = array(
					'message'          => esc_html__( 'Please enter a username.', 'bp-lock' ),
					'register_success' => 'no',
				);
				wp_send_json_success( $response );
				die;
			}

			if ( empty( $email ) ) {
				$response = array(
					'message'          => esc_html__( 'Please enter your email address.', 'bp-lock' ),
					'register_success' => 'no',
				);
				wp_send_json_success( $response );
				die;
			}

			if ( ! is_email( $email ) ) {
				$response = array(
					'message'          => esc_html__( 'Please enter a valid email address.', 'bp-lock' ),
					'register_success' => 'no',
				);
				wp_send_json_success( $response );
				die;
			}

			if ( empty( $password ) ) {
				$response = array(
					'message'          => esc_html__( 'Please enter a password.', 'bp-lock' ),
					'register_success' => 'no',
				);
				wp_send_json_success( $response );
				die;
			}

			// Check password strength.
			if ( strlen( $password ) < 6 ) {
				$response = array(
					'message'          => esc_html__( 'Password must be at least 6 characters long.', 'bp-lock' ),
					'register_success' => 'no',
				);
				wp_send_json_success( $response );
				die;
			}

			// Check if username already exists.
			if ( username_exists( $username ) ) {
				$register_success = 'no';
				$msg              = esc_html__( 'This username is already taken. Please choose another one.', 'bp-lock' );
			} elseif ( email_exists( $email ) ) {
				$register_success = 'no';
				$msg              = esc_html__( 'An account with this email address already exists. Please use a different email or login.', 'bp-lock' );
			} else {
				$user_id = wp_create_user( $username, $password, $email );

				if ( is_wp_error( $user_id ) ) {
					$register_success = 'no';
					$error_code       = $user_id->get_error_code();

					switch ( $error_code ) {
						case 'existing_user_login':
							$msg = esc_html__( 'This username already exists. Please choose a different username.', 'bp-lock' );
							break;
						case 'existing_user_email':
							$msg = esc_html__( 'This email is already registered. Please use a different email or login.', 'bp-lock' );
							break;
						case 'empty_user_login':
							$msg = esc_html__( 'Username cannot be empty.', 'bp-lock' );
							break;
						case 'invalid_username':
							$msg = esc_html__( 'Invalid username. Please use only letters, numbers, spaces, underscores, hyphens, and dots.', 'bp-lock' );
							break;
						default:
							$msg = $user_id->get_error_message();
							if ( empty( $msg ) ) {
								$msg = esc_html__( 'Registration failed. Please try again or contact support.', 'bp-lock' );
							}
							break;
					}
				} else {
					// Automatically log in the user after successful registration.
					$credentials   = array(
						'user_login'    => $username,
						'user_password' => $password,
						'remember'      => true,
					);
					$secure_cookie = true;
					$loggedin_user = wp_signon( $credentials, $secure_cookie );

					if ( is_wp_error( $loggedin_user ) ) {
						$register_success = 'yes'; // Registration was successful.
						$msg              = esc_html__( 'Registration successful! Please login with your credentials.', 'bp-lock' );
					} else {
						$register_success = 'yes';
						$msg              = apply_filters( 'bplock_register_success_message', esc_html__( 'Registration successful! Logging you in...', 'bp-lock' ) );
					}
				}
			}
			$response = array(
				'message'          => $msg,
				'register_success' => $register_success,
			);
			wp_send_json_success( $response );
			die;
		}
	}

	/**
	 * Locate template.
	 *
	 * Locate the called template.
	 * Search Order:
	 * 1. /themes/child-theme/bp-lock/$template_name
	 * 2. /themes/theme/bp-lock/$template_name
	 * 3. /plugins/bp-lock/public/templates/$template_name.
	 *
	 * @since 1.0.0
	 *
	 * @param   string $template_name Template to load.
	 * @param   string $template_path Path to templates.
	 * @param   string $default_path Default path to template files.
	 * @return  string Path to the template file.
	 */
	public function bplock_locate_template( $template_name, $template_path = '', $default_path = '' ) {
		if ( ! $template_path ) {
			$template_path = 'bp-lock/';
		}

		if ( ! $default_path ) {
			$default_path = plugin_dir_path( __FILE__ ) . 'templates/';
		}

		$template = locate_template(
			array(
				$template_path . $template_name,
				$template_name,
			)
		);

		if ( ! $template ) {
			$template = $default_path . $template_name;
		}

		return apply_filters( 'bplock_locate_template', $template, $template_name, $template_path, $default_path );
	}

	/**
	 * Get template.
	 *
	 * Search for the template and include the file.
	 *
	 * @since 1.0.0
	 *
	 * @see bplock_get_template()
	 *
	 * @param string $template_name Template to load.
	 * @param array  $args Args passed for the template file.
	 * @param string $template_path Path to templates.
	 * @param string $default_path Default path to template files.
	 */
	public function bplock_get_template( $template_name, $args = array(), $template_path = '', $default_path = '' ) {
		if ( is_array( $args ) && isset( $args ) ) {
			// phpcs:ignore WordPress.PHP.DontExtract.extract_extract
			extract( $args );
		}

		$template_file = $this->bplock_locate_template( $template_name, $template_path, $default_path );

		if ( ! file_exists( $template_file ) ) {
			_doing_it_wrong( __FUNCTION__, sprintf( '<code>%s</code> does not exist.', esc_html( $template_file ) ), '1.0.0' );
			return;
		}

		include $template_file;
	}
}
