<?php
/**
 * Front-end protection: templates, search, REST, feeds, sitemaps and the
 * lock-screen login.
 *
 * @link       https://wbcomdesigns.com
 * @since      1.0.0
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/public
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Front-end protection.
 *
 * Every "is this locked for this visitor" answer comes from
 * bplock_is_locked(). The template, search, REST, feed and sitemap guards only
 * differ in how they find the path and post they are asking about.
 *
 * @since 1.0.0
 */
class Bp_Lock_Public {

	/**
	 * Failed attempts allowed per IP + username before the form refuses.
	 */
	const LOGIN_LIMIT_USER = 5;

	/**
	 * Failed attempts allowed per IP across all usernames (filter: bplock_login_ip_limit).
	 * Kept well above the per-username limit because a school, office, mobile carrier or CDN
	 * puts many members behind one IP.
	 */
	const LOGIN_LIMIT_IP = 50;

	/**
	 * Plugin settings.
	 *
	 * @return array
	 */
	private function bplock_settings() {
		$settings = get_option( 'bplock_general_settings', array() );
		return is_array( $settings ) ? $settings : array();
	}

	/**
	 * Whether Full Protection is on.
	 *
	 * @param array $settings Plugin settings.
	 * @return bool
	 */
	private function bplock_is_full( array $settings ) {
		return isset( $settings['bplock-complete-site'] ) && 'on' === $settings['bplock-complete-site'];
	}

	/**
	 * Locked BuddyPress component ids (Partial Protection).
	 *
	 * @param array $settings Plugin settings.
	 * @return string[]
	 */
	private function bplock_locked_components( array $settings ) {
		return isset( $settings['bp-components'] ) && is_array( $settings['bp-components'] ) ? $settings['bp-components'] : array();
	}

	/**
	 * Whether a component's content is hidden from visitors. Under Full
	 * Protection every component is private.
	 *
	 * @param string $component Component id.
	 * @param array  $settings  Plugin settings.
	 * @return bool
	 */
	private function bplock_is_component_locked( $component, array $settings ) {
		return $this->bplock_is_full( $settings ) || in_array( $component, $this->bplock_locked_components( $settings ), true );
	}

	/**
	 * The single lock decision for a path/post (Partial and Full).
	 *
	 * @since 2.4.0
	 * @param string[] $candidates Normalized paths (Bp_Lock_Url_Matcher::normalize()).
	 * @param int      $post_id    Post behind the path, 0 when none.
	 * @param array    $settings   Plugin settings.
	 * @return bool True when a logged-out visitor must not see it.
	 */
	private function bplock_is_locked( array $candidates, $post_id, array $settings ) {
		if ( is_user_logged_in() ) {
			return false;
		}

		$post_id = (int) $post_id;

		// Under "Redirect to a page" the target must stay reachable, or the redirect loops.
		// Under the other methods the saved page is unused and must not open a hole.
		if ( $post_id && isset( $settings['logout_redirect_page'] ) && 'page_redirect' === $this->bplock_protection_method( $settings ) && (int) $settings['logout_redirect_page'] === $post_id ) {
			return false;
		}

		$current = '/' . ( isset( $candidates[0] ) ? $candidates[0] : '' );

		if ( $this->bplock_is_full( $settings ) ) {
			/**
			 * Filter the Full Protection whitelist.
			 *
			 * @since 1.0.0
			 * @param array  $urls        Whitelisted URL patterns.
			 * @param string $current_url Path being checked.
			 */
			$whitelist = apply_filters( 'bplock_whitelist_urls', Bp_Lock_Url_Matcher::split_list( isset( $settings['bplock-whitelist-urls'] ) ? $settings['bplock-whitelist-urls'] : '' ), $current );
			foreach ( (array) $whitelist as $entry ) {
				$entry = trim( (string) $entry );
				// Numeric entries are post IDs.
				if ( is_numeric( $entry ) ? ( $post_id && (int) $entry === $post_id ) : Bp_Lock_Url_Matcher::matches( $entry, $candidates ) ) {
					return false;
				}
			}
			return true;
		}

		/**
		 * Filter the Partial Protection locked URL list.
		 *
		 * @since 1.0.0
		 * @param array  $locked_urls Locked URL patterns.
		 * @param string $current_url Path being checked.
		 */
		$locked_urls = apply_filters( 'bplock_locked_urls', Bp_Lock_Url_Matcher::split_list( isset( $settings['locked-urls'] ) ? $settings['locked-urls'] : '' ), $current );
		if ( Bp_Lock_Url_Matcher::matches_any( $locked_urls, $candidates ) ) {
			return true;
		}

		// A locked component's directory page (Members, Groups, Activity...).
		if ( $post_id ) {
			$directory_pages = (array) bp_core_get_directory_page_ids();
			foreach ( $this->bplock_locked_components( $settings ) as $component ) {
				if ( isset( $directory_pages[ $component ] ) && (int) $directory_pages[ $component ] === $post_id ) {
					return true;
				}
			}
		}

		return false;
	}

	/**
	 * Whether a post is locked for the current visitor.
	 *
	 * @since 2.4.0
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	public function bplock_is_post_locked( $post_id ) {
		if ( is_user_logged_in() ) {
			return false;
		}
		$candidates = Bp_Lock_Url_Matcher::candidates_for_post( $post_id );
		$settings   = $this->bplock_settings();

		// A post whose permalink cannot be resolved cannot be matched: private under Full, public under Partial.
		if ( empty( $candidates ) ) {
			return $this->bplock_is_full( $settings );
		}

		return $this->bplock_is_locked( $candidates, $post_id, $settings );
	}

	/**
	 * Whether the current BuddyPress screen belongs to a locked component.
	 * Uses BuddyPress's own routing, so a member or group slug that merely
	 * contains "groups" or "activity" is not caught.
	 *
	 * @since 2.4.0
	 * @param array $settings Plugin settings.
	 * @return bool
	 */
	private function bplock_is_bp_request_locked( array $settings ) {
		foreach ( $this->bplock_locked_components( $settings ) as $component ) {
			$hit = 'members' === $component
				? ( bp_is_user() || bp_is_members_component() )
				: bp_is_current_component( $component );
			if ( $hit ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Whether the current request is open under Full Protection.
	 *
	 * @since 1.0.0
	 * @return bool
	 */
	private function bplock_is_whitelisted_page() {
		if ( is_user_logged_in() || wp_doing_ajax() ) {
			return true;
		}

		// Account activation must always work, or new members can never get in.
		if ( bp_is_activation_page() ) {
			return true;
		}

		$settings   = $this->bplock_settings();
		$whitelist  = Bp_Lock_Url_Matcher::split_list( isset( $settings['bplock-whitelist-urls'] ) ? $settings['bplock-whitelist-urls'] : '' );
		$is_sitemap = (bool) get_query_var( 'sitemap' ) || (bool) get_query_var( 'sitemap-stylesheet' );
		$is_listing = is_feed() || $is_sitemap;

		if ( in_array( 'register', $whitelist, true ) && bp_is_register_page() ) {
			return true;
		}

		// "/" covers the front page (and its pagination), never its feed or sitemap.
		if ( in_array( '/', $whitelist, true ) && is_front_page() && ! $is_listing ) {
			return true;
		}

		$candidates = Bp_Lock_Url_Matcher::candidates_for_request();
		if ( $is_listing || ! is_front_page() ) {
			// /?s=, /?feed=rss2 and /?sitemap=index all normalize to the front page path.
			$candidates = array_values( array_diff( $candidates, array( '' ) ) );
		}

		return ! $this->bplock_is_locked( $candidates, get_queried_object_id(), $settings );
	}

	/**
	 * Whether any lock is configured.
	 *
	 * @since 2.3.1
	 * @param array $settings Plugin settings.
	 * @return bool
	 */
	private function bplock_is_lock_active( array $settings ) {
		return $this->bplock_is_full( $settings )
			|| ! empty( $this->bplock_locked_components( $settings ) )
			|| ! empty( Bp_Lock_Url_Matcher::split_list( isset( $settings['locked-urls'] ) ? $settings['locked-urls'] : '' ) );
	}

	/**
	 * Current REST route without slashes or query string.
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
		$route = strtok( (string) $route, '?' );
		return trim( (string) $route, '/' );
	}

	/**
	 * The 401 every REST guard returns.
	 *
	 * @return WP_Error
	 */
	private function bplock_rest_error() {
		return new WP_Error(
			'bplock_rest_forbidden',
			__( 'This site is private. Please log in to access the REST API.', 'lock-my-bp' ),
			array( 'status' => rest_authorization_required_code() )
		);
	}

	/**
	 * Block REST namespaces for visitors while the lock is active. Full
	 * Protection blocks the whole API minus an auth allowlist; Partial
	 * Protection blocks the BuddyPress namespace and user enumeration. Single
	 * locked posts are handled by bplock_restrict_rest_item(), lists by
	 * bplock_filter_search_results().
	 *
	 * @since 2.3.1
	 * @param WP_Error|null|true $errors Existing authentication errors.
	 * @return WP_Error|null|true
	 */
	public function bplock_restrict_rest_api( $errors ) {
		if ( is_wp_error( $errors ) || is_user_logged_in() ) {
			return $errors;
		}

		$settings = $this->bplock_settings();
		if ( ! $this->bplock_is_lock_active( $settings ) ) {
			return $errors;
		}

		$route = $this->bplock_current_rest_route();

		/**
		 * Filter the REST routes that stay open to visitors while the lock is
		 * active. Each entry matches an exact route or a route prefix.
		 *
		 * @since 2.3.1
		 * @param array  $allowed  Allowed route prefixes.
		 * @param string $route    Current REST route.
		 * @param array  $settings Plugin settings.
		 */
		$allowed = apply_filters( 'bplock_rest_allowed_routes', array( 'jwt-auth/v1/token', 'jwt-auth/v1/token/validate' ), $route, $settings );
		foreach ( (array) $allowed as $prefix ) {
			$prefix = trim( (string) $prefix, '/' );
			if ( '' !== $prefix && ( $route === $prefix || 0 === strpos( $route, $prefix . '/' ) ) ) {
				return $errors;
			}
		}

		$should_block = $this->bplock_is_full( $settings )
			|| ( ! empty( $this->bplock_locked_components( $settings ) )
				&& ( 0 === strpos( $route, 'buddypress/' ) || 'wp/v2/users' === $route || 0 === strpos( $route, 'wp/v2/users/' ) ) );

		/**
		 * Filter whether the current REST route is blocked for visitors.
		 *
		 * @since 2.3.1
		 * @param bool   $should_block Whether to block the route.
		 * @param string $route        Current REST route.
		 * @param array  $settings     Plugin settings.
		 */
		if ( apply_filters( 'bplock_restrict_rest_route', $should_block, $route, $settings ) ) {
			return $this->bplock_rest_error();
		}

		return $errors;
	}

	/**
	 * Refuse a single locked post over REST (wp/v2/pages/<id>, any post type,
	 * and the oEmbed endpoint), so a page locked on the front end is not
	 * readable through the API.
	 *
	 * @since 2.4.0
	 * @param mixed           $response Response so far.
	 * @param array           $handler  Route handler.
	 * @param WP_REST_Request $request  Request.
	 * @return mixed
	 */
	public function bplock_restrict_rest_item( $response, $handler, $request ) {
		if ( is_wp_error( $response ) || is_user_logged_in() ) {
			return $response;
		}

		$controller = isset( $handler['callback'] ) && is_array( $handler['callback'] ) ? $handler['callback'][0] : null;
		$post_id    = 0;
		if ( $controller instanceof WP_REST_Posts_Controller && isset( $request['id'] ) ) {
			$post_id = (int) $request['id'];
		} elseif ( '/oembed/1.0/embed' === $request->get_route() && isset( $request['url'] ) ) {
			$post_id = url_to_postid( (string) $request['url'] );
		}

		if ( $post_id && $this->bplock_is_post_locked( $post_id ) ) {
			return $this->bplock_rest_error();
		}

		return $response;
	}

	/**
	 * Stop the request with a 403 for a visitor.
	 *
	 * @return void
	 */
	private function bplock_forbidden() {
		nocache_headers();
		wp_die(
			esc_html__( 'This content is private. Please log in to view it.', 'lock-my-bp' ),
			esc_html__( 'Private content', 'lock-my-bp' ),
			array( 'response' => 403 )
		);
	}

	/**
	 * Guard WordPress feeds and XML sitemaps. Under Full Protection they are
	 * blocked unless whitelisted. Under Partial Protection locked posts are
	 * stripped from them by bplock_filter_search_results(), and the users
	 * sitemap closes while Members is locked.
	 *
	 * @since 2.3.1
	 * @return void
	 */
	public function bplock_restrict_feeds_and_sitemaps() {
		if ( is_user_logged_in() ) {
			return;
		}

		$sitemap = (string) get_query_var( 'sitemap' );
		if ( ! is_feed() && '' === $sitemap && ! get_query_var( 'sitemap-stylesheet' ) ) {
			return;
		}

		$settings = $this->bplock_settings();
		if ( $this->bplock_is_full( $settings ) ) {
			$block = ! $this->bplock_is_whitelisted_page();
		} else {
			$block = 'users' === $sitemap && in_array( 'members', $this->bplock_locked_components( $settings ), true );
		}

		/**
		 * Filter whether the current feed or sitemap request is blocked for
		 * visitors. Also runs for BuddyPress activity feeds.
		 *
		 * @since 2.3.1
		 * @param bool  $block    Whether to block the request.
		 * @param array $settings Plugin settings.
		 */
		if ( apply_filters( 'bplock_restrict_feeds', $block, $settings ) ) {
			$this->bplock_forbidden();
		}
	}

	/**
	 * Guard BuddyPress activity RSS feeds (sitewide, member, group, favorites,
	 * mentions...). BuddyPress serves them from bp_actions, where is_feed() is
	 * false, so the WordPress feed guard never sees them.
	 *
	 * @since 2.4.0
	 * @return void
	 */
	public function bplock_restrict_bp_feed() {
		if ( is_user_logged_in() ) {
			return;
		}

		$settings = $this->bplock_settings();
		if ( $this->bplock_is_full( $settings ) ) {
			$block = ! $this->bplock_is_whitelisted_page();
		} else {
			// Every activity feed carries activity; it also hangs off a member or group page.
			$block = $this->bplock_is_component_locked( 'activity', $settings ) || $this->bplock_is_bp_request_locked( $settings );
		}

		/** This filter is documented in public/class-bp-lock-public.php */
		if ( apply_filters( 'bplock_restrict_feeds', $block, $settings ) ) {
			$this->bplock_forbidden();
		}
	}

	/**
	 * Hide activity loops from visitors while Activity is locked, wherever
	 * BuddyPress renders them (group home, profile, widgets, shortcodes).
	 *
	 * @since 2.4.0
	 * @param bool $has_activities Whether the loop has items.
	 * @return bool
	 */
	public function bplock_hide_locked_activity( $has_activities ) {
		if ( ! $has_activities || is_user_logged_in() ) {
			return $has_activities;
		}
		return ! $this->bplock_is_component_locked( 'activity', $this->bplock_settings() );
	}

	/**
	 * Apply the configured protection (redirect or lock screen).
	 *
	 * @since 1.0.0
	 * @param string $template Current template.
	 * @param array  $settings Plugin settings.
	 * @return string
	 */
	private function bplock_apply_protection( $template, array $settings ) {
		$lr_form = $this->bplock_protection_method( $settings );

		/**
		 * Fires before protection is applied.
		 *
		 * @since 1.0.0
		 * @param string $lr_form  Protection method.
		 * @param array  $settings Plugin settings.
		 */
		do_action( 'bplock_before_apply_protection', $lr_form, $settings );

		if ( 'page_redirect' === $lr_form ) {
			$redirect_page = isset( $settings['logout_redirect_page'] ) ? (int) $settings['logout_redirect_page'] : 0;

			/**
			 * Filter the redirect URL for protected pages.
			 *
			 * @since 1.0.0
			 * @param string $redirect_url  Redirect URL.
			 * @param int    $redirect_page Redirect page ID.
			 */
			$redirect_url = apply_filters( 'bplock_redirect_url', $redirect_page ? get_permalink( $redirect_page ) : '', $redirect_page );
			if ( ! empty( $redirect_url ) ) {
				wp_safe_redirect( $redirect_url );
				exit;
			}
		} else {
			/**
			 * Filter the lock-screen template path.
			 *
			 * @since 1.0.0
			 * @param string $path Template path.
			 */
			$locked_template = apply_filters( 'bplock_locked_content_template', BPLOCK_PLUGIN_PATH . 'public/templates/bplock-locked-content-template.php' );
			if ( file_exists( $locked_template ) ) {
				$template = $locked_template;
				$this->bplock_enqueue_assets();
				$this->bplock_hide_locked_identity();
			}
		}

		/**
		 * Filter the template used for protected content.
		 *
		 * @since 1.0.0
		 * @param string $template Template path.
		 * @param string $lr_form  Protection method.
		 * @param array  $settings Plugin settings.
		 */
		return apply_filters( 'bplock_protected_template', $template, $lr_form, $settings );
	}

	/**
	 * What a locked view shows: plugin_form, custom_form or page_redirect.
	 *
	 * @since 2.4.0
	 * @param array $settings Plugin settings.
	 * @return string
	 */
	private function bplock_protection_method( array $settings ) {
		/**
		 * Filter the protection method (plugin_form, custom_form, page_redirect).
		 *
		 * @since 1.0.0
		 * @param string $lr_form  Protection method.
		 * @param array  $settings Plugin settings.
		 */
		return (string) apply_filters( 'bplock_protection_method', isset( $settings['lr-form'] ) ? $settings['lr-form'] : 'plugin_form', $settings );
	}

	/**
	 * Keep the lock screen from naming the member, group or page it hides.
	 *
	 * Neutral <title>, noindex, no comments feed link, and no meta description or link-preview
	 * tags from Activity Share, Yoast SEO or Rank Math, so a shared link or search snippet shows
	 * "Members Only" instead of the hidden content.
	 * Called only from bplock_apply_protection(), the one place a lock screen is chosen.
	 *
	 * @since 2.4.0
	 * @return void
	 */
	private function bplock_hide_locked_identity() {
		add_filter( 'pre_get_document_title', array( $this, 'bplock_locked_document_title' ), PHP_INT_MAX );
		add_filter( 'wp_robots', 'wp_robots_no_robots' );
		add_filter( 'bpas_open_graph_enabled', '__return_false', PHP_INT_MAX );

		// No comments feed link: its title names the page.
		remove_action( 'wp_head', 'feed_links_extra', 3 );

		// No member or group activity RSS link: its title names the member or group.
		remove_action( 'bp_head', 'bp_members_activity_feed' );
		remove_action( 'bp_head', 'bp_groups_activity_feed' );

		// Yoast SEO prints its own <title>, meta description, social tags (Slack reading-time rows included) and schema through presenters.
		add_filter( 'wpseo_title', array( $this, 'bplock_locked_document_title' ), PHP_INT_MAX );
		add_filter(
			'wpseo_frontend_presenters',
			static function ( $presenters ) {
				return array_filter(
					(array) $presenters,
					static function ( $presenter ) {
						return ! preg_match( '/\\\\(Open_Graph|Twitter|Slack)\\\\|(Schema|Meta_Description)_Presenter$/', get_class( $presenter ) );
					}
				);
			},
			PHP_INT_MAX
		);

		// Rank Math: social tags (Slack's "Written by" rows included), schema, meta description (built from the body), and its own robots tag.
		add_action(
			'rank_math/head',
			static function () {
				remove_all_actions( 'rank_math/opengraph/facebook' );
				remove_all_actions( 'rank_math/opengraph/twitter' );
				remove_all_actions( 'rank_math/opengraph/slack' );
			},
			0
		);
		add_filter( 'rank_math/json_ld', '__return_empty_array', PHP_INT_MAX );
		add_filter( 'rank_math/frontend/description', '__return_empty_string', PHP_INT_MAX );
		add_filter(
			'rank_math/frontend/robots',
			static function ( $robots ) {
				$robots          = (array) $robots;
				$robots['index'] = 'noindex';
				return $robots;
			},
			PHP_INT_MAX
		);
	}

	/**
	 * Neutral <title> for the lock screen.
	 *
	 * @since 2.4.0
	 * @return string
	 */
	public function bplock_locked_document_title() {
		/** This filter is documented in public/templates/bplock-locked-content-template.php */
		$title = wp_strip_all_tags( (string) apply_filters( 'bplock_locked_template_pg_title', __( 'Members Only', 'lock-my-bp' ) ) );
		return $title . ' &#8211; ' . get_bloginfo( 'name', 'display' );
	}

	/**
	 * Lock WordPress pages (Full Protection, or Partial Protected URLs).
	 *
	 * @since 1.0.0
	 * @param string $template Template path.
	 * @return string
	 */
	public function bplock_lock_pages( $template ) {
		if ( is_user_logged_in() ) {
			return $template;
		}

		$settings = $this->bplock_settings();

		if ( $this->bplock_is_full( $settings ) ) {
			return $this->bplock_is_whitelisted_page() ? $template : $this->bplock_apply_protection( $template, $settings );
		}

		$current_url = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';

		/**
		 * Filter whether the current page is protected before the rules run.
		 *
		 * @since 1.0.0
		 * @param bool   $protected   Whether the page is protected.
		 * @param string $current_url Request URI.
		 * @param array  $settings    Plugin settings.
		 */
		$protected = (bool) apply_filters( 'bplock_is_page_protected', false, $current_url, $settings );
		if ( ! $protected ) {
			$protected = $this->bplock_is_locked( Bp_Lock_Url_Matcher::candidates_for_request(), get_queried_object_id(), $settings );
		}

		if ( $protected ) {
			/**
			 * Fires before a page is protected.
			 *
			 * @since 1.0.0
			 * @param string $current_url Request URI.
			 * @param array  $settings    Plugin settings.
			 */
			do_action( 'bplock_protecting_page', $current_url, $settings );
			$template = $this->bplock_apply_protection( $template, $settings );
		}

		/**
		 * Filter the final template for the page.
		 *
		 * @since 1.0.0
		 * @param string $template  Template path.
		 * @param bool   $protected Whether the page was protected.
		 * @param array  $settings  Plugin settings.
		 */
		return apply_filters( 'bplock_page_template', $template, $protected, $settings );
	}

	/**
	 * Remove locked posts from the lists a visitor can pull them from: site
	 * search, feeds, REST collections (including wp/v2/search) and XML
	 * sitemaps. The main query of a singular page is left alone, so the
	 * template guard can show the lock screen instead of a 404.
	 *
	 * @since 2.4.0
	 * @param WP_Post[] $posts Posts returned for the query.
	 * @param WP_Query  $query The query.
	 * @return WP_Post[]
	 */
	public function bplock_filter_search_results( $posts, $query ) {
		if ( empty( $posts ) || is_user_logged_in() || ! ( $query instanceof WP_Query ) ) {
			return $posts;
		}

		$is_rest = defined( 'REST_REQUEST' ) && REST_REQUEST;
		if ( ! ( $query->is_search() || $query->is_feed() || $is_rest || get_query_var( 'sitemap' ) ) ) {
			return $posts;
		}

		$settings = $this->bplock_settings();
		if ( ! $this->bplock_is_lock_active( $settings ) ) {
			return $posts;
		}

		/**
		 * Filter whether locked posts are removed from search, feeds, REST lists
		 * and sitemaps. Returning false exposes their titles and excerpts.
		 *
		 * @since 2.4.0
		 * @param bool     $enabled  Whether to filter.
		 * @param WP_Query $query    The query.
		 * @param array    $settings Plugin settings.
		 */
		if ( ! apply_filters( 'bplock_filter_search_results', true, $query, $settings ) ) {
			return $posts;
		}

		$allowed = array();
		foreach ( $posts as $post ) {
			if ( ! $this->bplock_is_post_locked( $post->ID ) ) {
				$allowed[] = $post;
			}
		}
		return $allowed;
	}

	/**
	 * Lock BuddyPress screens (bp_located_template).
	 *
	 * @since 1.0.0
	 * @param string $found_template Located template path.
	 * @return string
	 */
	public function bplock_lock_bp_components( $found_template ) {
		if ( is_user_logged_in() ) {
			return $found_template;
		}

		$settings = $this->bplock_settings();
		$locked   = $this->bplock_is_full( $settings )
			? ! $this->bplock_is_whitelisted_page()
			: $this->bplock_is_bp_request_locked( $settings );

		return $locked ? $this->bplock_apply_protection( (string) $found_template, $settings ) : $found_template;
	}

	/**
	 * Enqueue the lock-screen assets. Called only when a lock screen or the
	 * login shortcode renders.
	 *
	 * @since 2.4.0
	 * @return void
	 */
	private function bplock_enqueue_assets() {
		wp_enqueue_style( 'bp-lock', BPLOCK_PLUGIN_URL . 'public/css/bp-lock-public.css', array( 'dashicons' ), BPLOCK_PLUGIN_VERSION );
		wp_enqueue_script( 'bp-lock', BPLOCK_PLUGIN_URL . 'public/js/bp-lock-public.js', array(), BPLOCK_PLUGIN_VERSION, true );
		wp_localize_script(
			'bp-lock',
			'bplockLogin',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'bp_lock_nonce' ),
				'i18n'    => array(
					'loggingIn' => __( 'Logging in...', 'lock-my-bp' ),
					'failed'    => __( 'Login failed. Please check your connection and try again.', 'lock-my-bp' ),
				),
			)
		);
	}

	/**
	 * The URL the visitor asked for, to return to after login.
	 *
	 * @since 2.4.0
	 * @return string
	 */
	public static function bplock_current_url() {
		$host = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';
		$uri  = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
		return '' === $host ? home_url( '/' ) : wp_validate_redirect( set_url_scheme( 'http://' . $host . $uri ), home_url( '/' ) );
	}

	/**
	 * [bplock_login_form] shortcode.
	 *
	 * @since 1.0.0
	 * @return string
	 */
	public function bplock_login_form_template() {
		$this->bplock_enqueue_assets();

		$bplock_redirect_to = self::bplock_current_url();
		$default_path       = BPLOCK_PLUGIN_PATH . 'public/templates/';
		$template           = locate_template( array( 'bp-lock/bplock-login-form.php', 'bplock-login-form.php' ) );

		/**
		 * Filter the login form template path. Themes can also override it
		 * with bp-lock/bplock-login-form.php.
		 *
		 * @since 1.0.0
		 * @param string $template      Template path.
		 * @param string $template_name Template file name.
		 * @param string $template_path Theme sub-folder.
		 * @param string $default_path  Plugin template folder.
		 */
		$template = apply_filters( 'bplock_locate_template', $template ? $template : $default_path . 'bplock-login-form.php', 'bplock-login-form.php', 'bp-lock/', $default_path );

		ob_start();
		if ( is_string( $template ) && file_exists( $template ) ) {
			include $template;
		}
		return '<div class="bplock-login-form-container">' . ob_get_clean() . '</div>';
	}

	/**
	 * Transient key for a failed-login counter.
	 *
	 * @param string $identifier IP or IP|username.
	 * @return string
	 */
	private function bplock_attempts_key( $identifier ) {
		return 'bplock_login_attempts_' . md5( $identifier );
	}

	/**
	 * AJAX: log the visitor in from the lock screen.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public function bplock_login() {
		if ( ! check_ajax_referer( 'bp_lock_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Your session expired. Please refresh the page and try again.', 'lock-my-bp' ) ), 403 );
		}

		// Field names match wp-login.php, so the form also works without JavaScript.
		$username = isset( $_POST['log'] ) ? sanitize_text_field( wp_unslash( $_POST['log'] ) ) : '';
		// Passwords are not sanitized: that would change special characters.
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$password = isset( $_POST['pwd'] ) ? (string) wp_unslash( $_POST['pwd'] ) : '';

		if ( '' === $username || '' === $password ) {
			wp_send_json_error( array( 'message' => __( 'Please enter your username and password.', 'lock-my-bp' ) ) );
		}

		// Count per IP + username (nobody can lock a member out from elsewhere) and per IP (one client cannot try every username).
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		/**
		 * Filter the visitor IP the lock-screen login limits count against.
		 *
		 * Behind a CDN or proxy every visitor arrives from the proxy's address; return the real
		 * client IP from the header your proxy sets. Forwarded headers are not trusted by default
		 * because any visitor can send them.
		 *
		 * @since 2.4.1
		 * @param string $ip REMOTE_ADDR.
		 */
		$ip = (string) apply_filters( 'bplock_client_ip', $ip );
		/**
		 * Filter how many failed lock-screen logins one IP may make across all usernames in 15 minutes.
		 *
		 * @since 2.4.1
		 * @param int $limit Default 50.
		 */
		$ip_limit = max( self::LOGIN_LIMIT_USER, (int) apply_filters( 'bplock_login_ip_limit', self::LOGIN_LIMIT_IP ) );
		$user_key = $this->bplock_attempts_key( $ip . '|' . strtolower( $username ) );
		$ip_key   = $this->bplock_attempts_key( $ip );
		$user_try = (int) get_transient( $user_key );
		$ip_try   = (int) get_transient( $ip_key );

		if ( $user_try >= self::LOGIN_LIMIT_USER || $ip_try >= $ip_limit ) {
			wp_send_json_error( array( 'message' => __( 'Too many login attempts. Please try again after 15 minutes.', 'lock-my-bp' ) ) );
		}

		$user = wp_signon(
			array(
				'user_login'    => $username,
				'user_password' => $password,
				'remember'      => true,
			)
		);

		if ( is_wp_error( $user ) ) {
			set_transient( $user_key, $user_try + 1, 15 * MINUTE_IN_SECONDS );
			set_transient( $ip_key, $ip_try + 1, 15 * MINUTE_IN_SECONDS );

			switch ( $user->get_error_code() ) {
				case 'invalid_username':
					$message = __( 'Invalid username. Please check your username and try again.', 'lock-my-bp' );
					break;
				case 'invalid_email':
					$message = __( 'Invalid email address. Please check your email and try again.', 'lock-my-bp' );
					break;
				case 'incorrect_password':
					/* translators: %d: number of remaining attempts */
					$message = sprintf( __( 'Incorrect password. You have %d attempt(s) remaining.', 'lock-my-bp' ), max( 0, self::LOGIN_LIMIT_USER - $user_try - 1 ) );
					break;
				default:
					// Captcha and security plugins report through the authenticate filter.
					$message = wp_strip_all_tags( $user->get_error_message() );
					if ( '' === $message ) {
						$message = __( 'Login failed. Please check your credentials and try again.', 'lock-my-bp' );
					}
			}
			wp_send_json_error( array( 'message' => $message ) );
		}

		delete_transient( $user_key );
		// A member's own typos stop counting against the shared IP once they log in. Other
		// usernames' failures stay, so a valid account cannot clear a password-spraying run.
		if ( $user_try > 0 && $ip_try > 0 ) {
			$left = max( 0, $ip_try - $user_try );
			if ( $left ) {
				set_transient( $ip_key, $left, 15 * MINUTE_IN_SECONDS );
			} else {
				delete_transient( $ip_key );
			}
		}

		$requested = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : '';
		$redirect  = wp_validate_redirect( $requested, home_url( '/' ) );
		/** This filter is documented in wp-login.php */
		$redirect = wp_validate_redirect( (string) apply_filters( 'login_redirect', $redirect, $requested, $user ), home_url( '/' ) );

		/**
		 * Filter the message shown after a successful lock-screen login.
		 *
		 * @since 1.0.0
		 * @param string $message Message.
		 */
		$message = (string) apply_filters( 'bplock_login_success_message', __( 'Login successful! Redirecting you now...', 'lock-my-bp' ) );

		wp_send_json_success(
			array(
				'message'  => wp_strip_all_tags( $message ),
				'redirect' => $redirect,
			)
		);
	}
}
