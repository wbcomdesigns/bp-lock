<?php
/**
 * Single URL matching engine for every allow/deny decision in the plugin.
 *
 * Historically the whitelist (allow) and the locked-URL list (deny) each had
 * their own matcher. They diverged: the deny list gained path-boundary
 * semantics in 2.3.1 while the allow list kept a loose `strpos()` substring
 * test. That meant a single whitelist entry silently un-protected every URL
 * that merely contained it - whitelisting "secret" exposed
 * "/secret-area/payroll/", and whitelisting "a" exposed the entire site.
 *
 * Every allow/deny decision now routes through this class so the two lists can
 * never drift apart again.
 *
 * Matching rules (identical for allow and deny):
 *
 * - Blank lines and lines starting with `#` are ignored by the caller.
 * - `/` matches only the site front page.
 * - A pattern containing `*` is treated as a glob and anchored: `/docs/*`
 *   matches `/docs/a` and `/docs/a/b`, never `/docsomething`.
 * - Any other pattern matches the exact path, or a path directly beneath it:
 *   `/about` matches `/about` and `/about/team`, but NOT `/about-us`.
 * - Matching is case-insensitive and ignores leading/trailing slashes, the
 *   query string and the fragment.
 *
 * @link       http://www.wbcomdesigns.com
 * @since      2.4.0
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Matches request paths against user-supplied URL patterns.
 *
 * @since 2.4.0
 */
class Bp_Lock_Url_Matcher {

	/**
	 * Split a textarea of URL patterns into a clean list.
	 *
	 * Drops blank lines and `#` comments so every caller skips them the same way.
	 *
	 * @since 2.4.0
	 * @param string $raw Raw textarea value.
	 * @return array List of trimmed, non-empty, non-comment patterns.
	 */
	public static function split_list( $raw ) {
		if ( empty( $raw ) || ! is_string( $raw ) ) {
			return array();
		}

		$patterns = array();
		foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
			$line = trim( $line );
			if ( '' === $line || 0 === strpos( $line, '#' ) ) {
				continue;
			}
			$patterns[] = $line;
		}

		return $patterns;
	}

	/**
	 * Reduce a pattern or URL to a comparable path.
	 *
	 * Accepts a full URL, an absolute path or a bare slug and returns the path
	 * with the site's subdirectory prefix, surrounding slashes, query string and
	 * fragment removed, lowercased.
	 *
	 * @since 2.4.0
	 * @param string $value Pattern or URL.
	 * @return string Normalized path ('' for the front page).
	 */
	public static function normalize( $value ) {
		$value = trim( (string) $value );
		if ( '' === $value ) {
			return '';
		}

		// Full URL - keep only the path component.
		if ( 0 === strpos( $value, 'http://' ) || 0 === strpos( $value, 'https://' ) || 0 === strpos( $value, '//' ) ) {
			$parsed = wp_parse_url( $value );
			$value  = isset( $parsed['path'] ) ? $parsed['path'] : '/';
		}

		// Drop query string and fragment - they are never part of a page's identity.
		$value = strtok( $value, '?' );
		$value = strtok( (string) $value, '#' );

		// Strip the site's subdirectory prefix so patterns work on subdir installs.
		$home_path = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
		$value     = trim( (string) $value, '/' );
		if ( '' !== $home_path && 0 === stripos( $value, $home_path . '/' ) ) {
			$value = substr( $value, strlen( $home_path ) + 1 );
		} elseif ( '' !== $home_path && 0 === strcasecmp( $value, $home_path ) ) {
			$value = '';
		}

		return strtolower( trim( $value, '/' ) );
	}

	/**
	 * Whether a single pattern matches any of the supplied candidate paths.
	 *
	 * @since 2.4.0
	 * @param string $pattern    Raw pattern from the settings textarea.
	 * @param array  $candidates Normalized candidate paths (see normalize()).
	 * @return bool
	 */
	public static function matches( $pattern, $candidates ) {
		$pattern = trim( (string) $pattern );
		if ( '' === $pattern || 0 === strpos( $pattern, '#' ) ) {
			return false;
		}

		$candidates = array_map( 'strval', (array) $candidates );

		// "/" is the front page and nothing else.
		if ( '/' === $pattern ) {
			return in_array( '', $candidates, true );
		}

		$has_wildcard = false !== strpos( $pattern, '*' );
		$normalized   = self::normalize( $pattern );

		if ( $has_wildcard ) {
			// normalize() strips slashes but leaves the "*" intact. Quote each
			// literal segment separately and join with ".*" - a placeholder
			// token cannot be used here because preg_quote() escapes NUL bytes
			// and mangles anything else that looks like a metacharacter.
			$segments = explode( '*', $normalized );
			foreach ( $segments as $index => $segment ) {
				$segments[ $index ] = preg_quote( $segment, '#' );
			}
			$regex = implode( '.*', $segments );

			foreach ( $candidates as $candidate ) {
				if ( preg_match( '#^' . $regex . '$#i', $candidate ) ) {
					return true;
				}
			}

			return false;
		}

		if ( '' === $normalized ) {
			return false;
		}

		foreach ( $candidates as $candidate ) {
			// Exact match, or a path directly beneath the pattern. The trailing
			// "/" is what stops "/about" from matching "/about-us".
			if ( $candidate === $normalized || 0 === strpos( $candidate, $normalized . '/' ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Whether any pattern in the list matches any candidate path.
	 *
	 * @since 2.4.0
	 * @param array $patterns   Patterns from split_list().
	 * @param array $candidates Normalized candidate paths.
	 * @return bool
	 */
	public static function matches_any( $patterns, $candidates ) {
		foreach ( (array) $patterns as $pattern ) {
			if ( self::matches( $pattern, $candidates ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Normalized candidate paths for a given post.
	 *
	 * @since 2.4.0
	 * @param int $post_id Post ID.
	 * @return array Candidate paths (empty when the permalink cannot be resolved).
	 */
	public static function candidates_for_post( $post_id ) {
		$post_id = (int) $post_id;
		if ( $post_id <= 0 ) {
			return array();
		}

		$permalink = get_permalink( $post_id );
		if ( ! $permalink ) {
			return array();
		}

		return array( self::normalize( $permalink ) );
	}

	/**
	 * Normalized candidate paths for the current request.
	 *
	 * Returns both the raw request path and the resolved permalink path, so a
	 * page reached through `?page_id=42` matches a pattern stored as `/members`.
	 *
	 * @since 2.4.0
	 * @return array Unique normalized candidate paths.
	 */
	public static function candidates_for_request() {
		$candidates = array();

		$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
		if ( '' !== $request_uri ) {
			$candidates[] = self::normalize( $request_uri );
		}

		$queried_id = get_queried_object_id();
		if ( $queried_id ) {
			$candidates = array_merge( $candidates, self::candidates_for_post( $queried_id ) );
		}

		return array_values( array_unique( $candidates ) );
	}
}
