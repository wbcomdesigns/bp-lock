# Changelog
All notable changes to BP Lock (Private Community for BuddyPress) will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.4.2] - 2026-12-09

### Fixed
- Text domain is now `lock-my-bp`, the WordPress.org slug, so WordPress.org language packs load. Option keys, handles and file names are unchanged.

## [2.4.1] - 2026-12-08

### Changed
- `Bp_Lock_Public::LOGIN_LIMIT_IP` raised from 20 to 50; the per IP + username limit stays at 5.
- A successful lock-screen login subtracts that username's own failures from the IP counter. Other usernames' failures stay, so a valid account cannot clear a spraying run.

### Added
- `bplock_login_ip_limit` filter (int, default 50, never below the per-username limit).
- `bplock_client_ip` filter (default `REMOTE_ADDR`) for sites behind a CDN or proxy.

### Fixed
- Admin tokens are scoped to `.bplock-toast-host` and `.bplock-confirm-backdrop`, which mount on `body`: the toast is readable and the confirm popup is solid over a dimmed page.

## [2.4.0] - 2026-11-18

### Security (fix batch, 2026-11-18)
- The lock screen hides what it protects from link previews too (`bplock_hide_locked_identity()`, hooked from `bplock_apply_protection()`): `bpas_open_graph_enabled` false, Yoast `wpseo_title` + `wpseo_frontend_presenters` without Open Graph, Twitter and Schema, Rank Math facebook/twitter/slack tags removed, `rank_math/json_ld` empty and `rank_math/frontend/robots` noindex, core `wp_robots` noindex. Same pattern as Private Community Pro 3.2.1.
- The redirect page is exempt from locking only when the protection method is `page_redirect`. Before, a saved (hidden) redirect page stayed public under the other methods even when listed in Protected URLs.
- One lock decision (`Bp_Lock_Public::bplock_is_locked()`) now backs the template, search, REST, feed and sitemap guards. Single locked posts are refused over REST (`rest_request_before_callbacks`, any `WP_REST_Posts_Controller` route plus oEmbed); REST lists, feeds and sitemaps drop locked posts through `the_posts`.
- BuddyPress activity feeds are guarded on `bp_activity_feed_prefetch` (they run from `bp_actions`, where `is_feed()` is false). `bp_has_activities` returns false for visitors while Activity is locked.
- Component locks use `bp_is_user()`, `bp_is_members_component()` and `bp_is_current_component()` instead of `strpos()` on the URL.
- Lock-screen login: nonce required, rate limit keyed on IP + username (5) and IP (20), real `<form>` with wp-login field names and `redirect_to`, `login_redirect` applied. The Register tab and `bplock_register` are removed; the link goes to `bp_get_signup_page()`.

- `bplock_upgrade()` runs once per version on `init` (priority 1), not `plugins_loaded`: its legacy `bplock-pages` to `locked-urls` conversion calls `get_permalink()`, which fatals before `$wp_rewrite` exists.
### Removed (fix batch, 2026-11-18)
- Grunt, `package.json`, `Bp_Lock`, `Bp_Lock_Loader`, `Bp_Lock_I18n`, `Bp_Lock_Globals` (+ `$bplock`), `Bp_Lock_Admin` (sanitizer and AJAX moved into `Bp_Lock_Admin_Panel`), `BP_Lock_Feedback`, activator/deactivator stubs, `uninstall.php`, the Discover tab, Font Awesome, constants `BPLOCK_TEXT_DOMAIN`, `BPLOCK_IS_BP_ACTIVE`, `BPLOCK_IS_MULTISITE`, `BPLOCK_IS_BP_NETWORK_ACTIVE`.

### Security
- Locked pages are no longer exposed through site search. `bplock_exclude_search()` resolved locked URLs with `WHERE post_name = <path>`, comparing a full path against a bare slug, so no nested page ever resolved, and wildcard rules were skipped outright. A locked page kept its title, URL and excerpt in anonymous search results while direct access was correctly blocked, so the site owner saw protection working.
- Whitelist entries now match on path boundaries instead of substrings. With Full Protection on, whitelisting `secret` also served `/secret-area/payroll/` to logged-out visitors; a one-character entry exposed the entire site. The locked-URL list gained boundary matching in 2.3.1 and the whitelist never did.
- Legacy page-ID locking no longer matches by slug substring, so locking a page slugged `about` no longer locks `/about-us-blog/`.
- Added `ABSPATH` guards to `admin/class-bp-lock-admin.php`, `includes/class-bp-lock-activator.php`, `includes/class-bp-lock-deactivator.php`, `includes/class-bp-lock-i18n.php` and `public/class-bp-lock-public.php`.
- A bare `/` whitelist entry no longer un-protects XML sitemaps or feeds. WordPress reports `is_home()`/`is_front_page()` as true on sitemap requests, so under Full Protection the front-page whitelist rule leaked `/wp-sitemap.xml`. The homepage branch now excludes feed and sitemap requests. Verified: with Full Protection on and the whitelist set to `/`, the front page returns 200 while `/wp-sitemap.xml` and `/feed/` return 403.
- On a fresh install the Partial Protection tab showed no components ticked while the runtime locked members, groups and activity. The defaults block seeded only the standalone `bp-components` option; the tab reads `bplock_general_settings['bp-components']`. The seed now writes the key the UI reads, a one-shot migration (`bplock_components_migrated`) lifts pre-2.4.0 standalone values into it, and only then is the runtime fallback removed, leaving one source of truth.

### Added
- `Bp_Lock_Url_Matcher`, the single matching engine now used for every allow and deny decision, so the whitelist and locked list cannot diverge again. Covered by 16 semantic cases.
- Filters `bplock_filter_search_results`, `bplock_get_all_pages_limit`, `bplock_redirect_page_limit`.
- Warning on the Partial Protection tab when Full Protection is on, stating that nothing on the tab is being applied, linking to the Full Protection tab, and confirming the settings are preserved. Full Protection short-circuits before any Partial rule is evaluated, and until now only a tip line hinted at it.

### Changed
- Search filtering moved from `pre_get_posts` to `the_posts`. The old hook ran on every query on the site and discarded the work unless the query happened to be a search, and built a `post__not_in` containing every non-whitelisted page ID.
- The redirect-page picker and the add-all-pages AJAX handler use bounded `get_posts()` with primed caches instead of unbounded `SELECT`s. The add-all-pages response is now `{ urls, truncated, limit }`; the bundled script accepts the old bare array too.
- CI runs on every branch with no failure suppression, backed by committed `composer.json`, `phpcs.xml.dist` and `phpstan.neon.dist`.

### Fixed
- Upgrades from pre-2.0 no longer lose the locked-page list. The migration wrote it to the `custom-post-types` option instead of `bplock-pages`, so the runtime read a key that was never populated. A one-time repair recovers misplaced lists and drops the dead option.
- Removed the silent 1,000-page cap that disabled slug matching on large sites, contradicting the readme's "no limits".
- Duplicate detection in the add-all-pages tool compares URLs exactly instead of by substring.
- Five `get_option( 'bplock_general_settings', true )` call sites passed a boolean as the *default*, so a missing option returned `true` and callers then indexed a bool as an array. All now pass `array()`.
- The WP.org review notice no longer embeds a raw `<style>` block. Moved to `admin/css/bp-lock-feedback.css` and enqueued on `admin_enqueue_scripts` rather than at render time, so it cannot paint unstyled.
- The settings sanitiser and the panel's multi-tab sentinel no longer treat `bplock-bp-components`, `bplock-pages` and `bplock-custom-post-types` as live checkboxes. No view has posted them since 2.3.0, so the list described a contract that no longer existed.
- `readme.txt` documentation links pointed into a private GitHub repository and returned 404 for every customer regardless of branch. They now point at the public documentation site.

### Removed
- Dead reads in `Bp_Lock_Globals::setup_plugin_global()` for seven underscore keys (`lock_bp_components`, `lock_wp_pages`, `lock_cpt`, `locked_cpts`, `locked_pages`, `locked_bp_components`, `lr_form`) that no settings screen has written since 1.x. The properties keep their previous default values at declaration, because the one-shot migration still writes several of them into options.
- The plugin no longer defines BuddyPress's `BP_ENABLE_MULTIBLOG` and `BP_ROOT_BLOG` constants. Loading before BuddyPress alphabetically, it was pinning multisite installs to root blog 1 with multiblog disabled.
- Six hand-rolled `wp_cache_set()` calls that had no invalidation path anywhere, so new or renamed pages went stale for an hour on any site with a persistent object cache.
- `docs/USER_GUIDE.md`, `docs/DEVELOPER_GUIDE.md`, `docs/TESTING_GUIDE.md` and `docs/TAB_ICONS_IMPLEMENTATION.md`, which documented the admin UI removed in 2.3.0. Replaced by `docs/website/`.

## [2.3.1] - 2026-07-10

### Security
- Blocked the REST API for logged-out visitors while the lock is active. Full Protection blocks every route except the login allowlist; Partial Protection blocks the BuddyPress namespace and user enumeration when a component is locked. Enforcement had only ever run on `template_include`/`bp_located_template`, which never fire for REST, so a "private" site served every member, group, activity and page over `/wp-json/` to anyone.
- Blocked feeds and XML sitemaps for logged-out visitors under Full Protection, so private content is no longer syndicated or enumerated.
- Hardened partial-mode URL locking so a locked page cannot be reached through its `?page_id=` or `?p=` query URL.

### Added
- Discover tab in the card-panel admin listing other free Wbcom tools.
- Filters `bplock_rest_allowed_routes`, `bplock_restrict_rest_route`, `bplock_restrict_feeds`.

### Changed
- Declared `Requires PHP: 7.4` and `Requires Plugins: buddypress` in the plugin headers.
- Tested up to WordPress 7.0.
- Refreshed the WP.org screenshots against seeded data.

## [2.3.0] - 2026-06-05

### Changed
- Rebuilt the admin settings screen with the modern Wbcom card-panel UI (sidebar navigation, cards, accessible toggle switches, FAQ accordion).
- Joined the shared "WB Plugins" hub dashboard, with a priority-999 hub-landing takeover so mixed installs render the clean card grid.
- Replaced all five native `confirm()` calls with an in-page accessible confirmation modal; AJAX feedback now uses toast notifications.

### Fixed
- Corrected the default-locked-message filter name typo `bploc_default_locked_message` -> `bplock_default_locked_message`.

### Security
- Added a `current_user_can( 'manage_options' )` check to the `bplock_get_all_pages` admin AJAX handler (previously nonce-only).

### Removed
- Removed the legacy shared admin wrapper (`admin/wbcom/`) and the unused `admin/css/`, `admin/js/`, `admin/templates/`, `admin/includes/`, and `admin/fonts/` trees. Font Awesome (used by the public login form) was relocated to `public/css/vendor/` + `public/css/fonts/`.

## [2.2.0] - 2026-05-12

### Changed
- Fixed all WordPress Coding Standards violations across 28 PHP files: strict comparisons, Yoda conditions, proper type casting.
- Replaced deprecated `parse_url()` and `serialize()` usage with WordPress equivalents.
- Tested up to WordPress 6.9.

### Security
- Added `ABSPATH` direct-access protection to the PHP files that lacked it. (Five files were still missing it and were fixed in 2.4.0.)

### Fixed
- Cleared all Plugin Check errors.

## [2.1.2] - 2025-11-28

### Security
- Fixed a critical registration bypass that allowed user registration without proper nonce verification.
- Hardened nonce verification with separate checks for presence and validity.
- Added WordPress registration-setting validation to prevent unauthorised registrations.

### Changed
- Front-end scripts and styles load only for logged-out visitors, preventing conflicts with other plugins.
- Admin AJAX assets load minified builds in production.
- Added the wbcom assets to the build process for minification and RTL support.

### Fixed
- All CSS/JS files use minified builds when `SCRIPT_DEBUG` is disabled.

## [2.1.1] - 2025-01-12

### Fixed
- Fixed BuddyPress activation pages being locked in both partial and full protection modes
- Activation URLs (e.g., `/activate/TOKEN/`) now properly bypass protection to allow new user account activation
- Implemented BuddyPress-native detection using `bp_is_activation_page()` for URL-structure agnostic handling
- Added activation patterns to default whitelist template for visual documentation
- Fix works with custom activation slugs, pretty/non-pretty permalinks, and all BuddyPress configurations

## [2.1.0] - 2025-10-16

### Enhanced
- Improved login and registration popup display and functionality
- Enhanced UI for login and register forms with better styling
- Improved save settings button design and user experience
- Enhanced locked message content display and formatting
- Better form handling with custom content messages positioned above forms
- Modernized CSS styling throughout the plugin
- Advanced whitelist support with wildcard patterns for flexible URL protection

### Fixed
- Fixed protection rules form submission and validation issues
- Fixed line break rendering in restriction messages to display properly
- Fixed custom content message positioning in login/registration forms
- Fixed settings persistence to prevent data loss
- Fixed duplicate entry prevention in protection rules
- Fixed null post object handling to prevent PHP warnings
- Fixed AJAX handler to properly preserve newlines and HTML formatting in rich text fields

### Security
- Implemented double sanitization for enhanced security across all inputs
- Improved data validation and escaping

### Developer
- Enhanced translation system for better internationalization support
- WordPress Coding Standards (WPCS) compliance improvements
- Updated default content and messaging
- Improved code quality and maintainability

## [2.0.0] - 2025-09-01

### Major Rewrite
This is a complete rewrite of the plugin with modern architecture and improved functionality.

### Added
- **New Admin Interface**: Complete redesign with tabbed navigation
  - Welcome tab with quick setup guide
  - Partial Protection tab for selective locking
  - Full Protection tab for site-wide locking
  - Protection Rules tab for configuration
  - Support tab for help and documentation

- **Partial Protection Mode**
  - Protect specific BuddyPress components (Members, Groups, Activity)
  - URL-based protection with pattern matching
  - Support for wildcard URLs (e.g., /docs/*, /members/*)
  - Migrate from page IDs to URL-based system

- **Full Protection Mode**
  - Lock entire site with whitelist exceptions
  - Smart default whitelisting (home, login, register)
  - Custom whitelist URLs with wildcard support

- **Protection Rules**
  - Plugin form (built-in login/registration)
  - Custom form (any shortcode)
  - Page redirect (redirect to specific page)

- **Security Enhancements**
  - Rate limiting for login attempts (5 per 15 minutes)
  - Improved nonce verification
  - Better input sanitization and validation
  - Secure password handling

- **Developer Features**
  - 15+ action and filter hooks
  - Extensive customization options
  - Clean OOP architecture
  - PHPDoc documentation

### Changed
- Migrated from page-based to URL-based protection system
- Improved memory efficiency for large sites
- Better AJAX and REST API handling
- Enhanced error messages and user feedback
- Modernized code structure following WordPress standards

### Fixed
- PHP 8.2 compatibility issues
- Undefined array key warning in activation redirect
- BuddyPress/BuddyBoss detection improvements
- Search exclusion logic enhancements
- Memory leak prevention in large queries

### Performance
- Memory-efficient database queries
- Batch limiting for large datasets (1000 page limit)
- Smart caching for frequently accessed data
- Optimized URL generation and matching

### Compatibility
- WordPress 6.7.1 ready
- PHP 8.2 compatible
- BuddyPress 14.0 compatible
- Proper conflict handling with BuddyBoss

## [1.9.3] - Previous Version
* Enhancement: Managed register button style for better user experience
* Fix: Resolved BP lock login page issue and removed tab for register option
* Enhancement: Improved admin UI for a smoother workflow
* Update: Ensured consistent and meaningful labels throughout the interface
* Update: Changed label text to be more descriptive and consistent
* Enhancement: Used constants, consistent output functions, and correctly escaped attributes
* Fix: Addressed deprecation notices, including PHP deprecated implicit conversion from float to int
* Fix: Resolved PHP deprecated issue

## Migration Notes for 2.0.0

### For Users
- Settings are automatically migrated from older versions
- Page-based locks are converted to URL-based locks
- No action required - the plugin handles migration automatically

### For Developers
- Review custom code using old hooks
- Update any direct database queries
- Test integrations with the new filter system
- Check compatibility with new URL-based protection

### Breaking Changes
- Direct access to option 'bplock-pages' deprecated (use 'locked-urls' instead)
- Some internal functions renamed for clarity
- Hook priorities changed (now using 999 for main filters)