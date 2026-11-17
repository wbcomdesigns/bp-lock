# Developer guide

Reference for extending Private Community for BuddyPress. Everything here is verified against 2.4.0.

## Architecture

```
bp-lock.php                              bootstrap, BuddyPress gate, constants
includes/class-bp-lock.php               orchestrator, registers every hook
includes/class-bp-lock-loader.php        hook registry
includes/class-bp-lock-url-matcher.php   the single allow/deny matching engine
includes/class-bp-lock-globals.php       legacy globals and one-time migrations
includes/admin/class-bp-lock-admin-panel.php  admin menu, views, enqueue
includes/admin/views/                    admin screens
admin/class-bp-lock-admin.php            settings sanitising and one AJAX handler
public/class-bp-lock-public.php          all front-end protection
public/templates/                        overridable templates
```

Protection is applied on `template_include` and `bp_located_template` (both at priority 999), on `rest_authentication_errors`, on `template_redirect` (priority 0) for feeds and sitemaps, and on `the_posts` for search results.

## Bp_Lock_Url_Matcher

Every allow and deny decision runs through this class, so the whitelist and the locked list can never disagree. Use it if you extend matching.

```php
$candidates = Bp_Lock_Url_Matcher::candidates_for_request();
$rules      = Bp_Lock_Url_Matcher::split_list( $textarea_value );

if ( Bp_Lock_Url_Matcher::matches_any( $rules, $candidates ) ) {
	// The current request matches one of the rules.
}
```

| Method | Purpose |
|---|---|
| `split_list( $raw )` | Textarea to array, dropping blanks and `#` comments |
| `normalize( $value )` | URL, path or slug to a comparable path |
| `matches( $pattern, $candidates )` | One rule against candidate paths |
| `matches_any( $patterns, $candidates )` | Any rule against candidate paths |
| `candidates_for_post( $post_id )` | Normalized path for a post |
| `candidates_for_request()` | Normalized paths for the current request, including the resolved permalink |

Semantics are documented in [How URL rules match](../settings/settings.md#how-url-rules-match).

## Filters

### Protection decisions

```php
// Force a page to be protected, or exempt one.
add_filter( 'bplock_is_page_protected', function ( $protected, $current_url, $settings ) {
	if ( str_starts_with( $current_url, '/vip/' ) ) {
		return true;
	}
	return $protected;
}, 10, 3 );
```

| Filter | Args | Purpose |
|---|---|---|
| `bplock_is_page_protected` | `$protected, $current_url, $settings` | Override the decision for the current page |
| `bplock_locked_urls` | `$urls, $current_url` | Modify the locked-URL list at runtime |
| `bplock_whitelist_urls` | `$urls, $current_url` | Modify the whitelist at runtime |
| `bplock_page_template` | `$template, $protected, $settings` | Final say on the template used |
| `bplock_protected_template` | `$template` | The template used for a locked page |

### Search, REST, feeds

| Filter | Args | Purpose |
|---|---|---|
| `bplock_filter_search_results` | `$enabled, $query, $settings` | Return false to stop removing locked content from search results |
| `bplock_rest_allowed_routes` | `$routes` | Routes that stay open under Full Protection |
| `bplock_restrict_rest_route` | `$restrict, $route, $settings` | Per-route override |
| `bplock_restrict_feeds` | `$restrict` | Whether feeds and sitemaps are blocked |

> Returning `false` from `bplock_filter_search_results` exposes the titles, URLs and excerpts of locked content to logged-out visitors. It exists for sites that filter search another way.

### Admin

| Filter | Args | Purpose |
|---|---|---|
| `bplock_admin_menu_capability` | `$cap` | Capability required to see the settings, default `manage_options` |
| `bplock_admin_tabs` | `$tabs` | Add or remove admin tabs |
| `bplock_get_all_pages_limit` | `$limit` | Cap for the add-all-pages tool, default 500 |
| `bplock_redirect_page_limit` | `$limit` | Cap for the redirect-page picker, default 200 |

### Content and messages

| Filter | Args | Purpose |
|---|---|---|
| `bplock_default_locked_message` | `$message` | Default restriction message |
| `bplock_locked_content_template` | `$content` | Content shown on a locked page |
| `bplock_locked_template_pg_title` | `$title` | Title on the locked page |
| `bplock_login_success_message` | `$message` | Shown after a successful login |
| `bplock_register_success_message` | `$message` | Shown after a successful registration |
| `bplock_redirect_url` | `$url` | Where visitors go after logging in |
| `bplock_locate_template` | `$template, $template_name, $template_path, $default_path` | Template resolution |

## Actions

| Action | Args | Fires |
|---|---|---|
| `bplock_before_apply_protection` | `$template, $settings` | Before a page is locked |
| `bplock_protecting_page` | `$current_url, $settings` | When a page is being locked |
| `bplock_before_login_form` | - | Above the login form |
| `bplock_after_login_form` | - | Below the login form |
| `bp_lock_after_login_form` | - | Legacy alias, kept for back compatibility |
| `bp_lock_after_register_form` | - | Below the registration form |

## Shortcode

`[bplock_login_form]` renders the login and registration card anywhere.

## Templates

Copy any of these into your theme to override them. Resolution order is `yourtheme/bp-lock/<file>`, then the plugin's own copy.

```
public/templates/bplock-locked-content-template.php
public/templates/bplock-login-form.php
public/templates/bplock-register-form.php
```

## Login rate limiting

The built-in login form allows 5 attempts per 15 minutes, keyed on username and IP, stored in a transient. Passwords are deliberately not sanitised so special characters survive.

## Upgrade notes for 2.4.0

- The `bplock_get_all_pages` AJAX action now returns `{ urls, truncated, limit }` instead of a bare array. The bundled script accepts both shapes; update any custom script that consumes it.
- `bplock_exclude_search()` on `pre_get_posts` was replaced by `bplock_filter_search_results()` on `the_posts`. Code that removed the old filter to disable search exclusion should use the `bplock_filter_search_results` filter instead.
- The plugin no longer defines `BP_ENABLE_MULTIBLOG` or `BP_ROOT_BLOG`. Set them in `wp-config.php` if your multisite relied on the old behaviour.
