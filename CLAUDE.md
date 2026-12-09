# Plugin: Private Community for BuddyPress (bp-lock)

> **READ FIRST:** [`audit/manifest.json`](audit/manifest.json) is the canonical inventory —
> 0 REST endpoints, **2 AJAX handlers** (1 admin + 1 nopriv login), **2 admin menu registrations**,
> **5 tabs** (3 of them post settings), **1 shortcode**, 0 tables, 0 cron, 0 CLI,
> **5 actions + 21 filters** fired. Verified against source 2026-11-18.
> Use it before grepping.
>
> **Companion reports are STALE — do not trust without re-verifying:**
> [`audit/FEATURE_AUDIT.md`](audit/FEATURE_AUDIT.md) and
> [`audit/CODE_FLOWS.md`](audit/CODE_FLOWS.md) were generated off branch 2.2.0 and still
> describe `admin/wbcom/`, the nav-tab templates, the five native `confirm()` calls and the
> `bploc_` filter typo — all removed in 2.3.0/2.4.0. Same for the wppqa baseline
> [`audit/wppqa-baseline-2026-06-05/SUMMARY.md`](audit/wppqa-baseline-2026-06-05/SUMMARY.md).
> [`audit/ROLE_MATRIX.md`](audit/ROLE_MATRIX.md) is unaffected.
> A full `/wp-plugin-onboard --refresh` is due to regenerate them.

> **Development skill:** all work on this plugin follows **`wp-plugin-development`**
> (the 16 admin rules, Part 6 Admin UI, design tokens, dev hygiene — em-dash/inline-SVG/Lucide,
> escaping, security). The admin UI follows the modern card-panel pattern; see "Admin wrapper" below.

## Quick reference
- **Main file**: `bp-lock.php`
- **Version**: `2.4.0` (branch `2.4.0`)
- **Namespace**: global, class prefix `Bp_Lock_`
- **Text domain**: `lock-my-bp` (the WordPress.org slug; renamed in 2.4.2). Menu slug, handles and file names stay `bp-lock`
- **Constants**: `BPLOCK_PLUGIN_VERSION/PATH/URL`
- **PHP**: 8.1+ (no syntax above 8.1)
- **Extends**: null (standalone free addon)
- **Hard dependency**: BuddyPress only (`Requires Plugins: buddypress`, `class_exists('BuddyPress')` gate; not BuddyBoss)
- **Architecture**: plain bootstrap. `bplock_plugin_init()` in `bp-lock.php` registers every hook directly; no loader class.

## Key entry points
- Bootstrap + hook wiring + one-shot migrations (`bplock_upgrade()`, gated on `bplock_db_version`): `bp-lock.php`
- Admin controller (menu, views, enqueue, settings sanitizer, pages AJAX): `includes/admin/class-bp-lock-admin-panel.php`
- Front protection + login AJAX: `public/class-bp-lock-public.php`
- URL matching (allow + deny): `includes/class-bp-lock-url-matcher.php`
- Admin views: `includes/admin/views/*.php`

## Admin wrapper — classification: NEW (card-panel)
This plugin uses the **NEW** Wbcom admin pattern since 2.3.0:
`includes/admin/class-bp-lock-admin-panel.php` renders `includes/admin/views/layout.php` (never name a file `shell.php`: host WAFs block zips that contain one)
with a sidebar + cards. Views live in `includes/admin/views/` (welcome, settings-partial-protection,
settings-full-protection, settings-protection-rules, support, hub).
- The legacy `admin/wbcom/` wrapper, its `[wbcom_admin_setting_header]` shortcode and the
  `admin/templates/bplock-*.php` tab templates were **deleted** in 2.3.0. Do not look for them.
- Menu: top-level `wbcomplugins` ("WB Plugins", pos 59) → submenu slug `bp-lock`.
  It is **not** under Settings — the readme said so until 2.4.0 and sent users to the wrong screen.

## Settings (Options API only — no custom tables)
Single serialized option `bplock_general_settings` (Settings API group of same name, sanitize
callback `Bp_Lock_Admin_Panel::sanitize_settings`). Sub-keys: `bplock-complete-site`, `bplock-whitelist-urls`,
`locked-urls`, `bp-components`, `lr-form`, `custom_form_content`, `locked_content`,
`logout_redirect_page`. Each settings tab posts a `bplock_tab_rendered_keys[]` sentinel for the
checkbox keys it owns; never clear a key a tab did not render. Migration flags:
`bplock_db_version`, `bplock-default-set`, `bplock_components_migrated`. Full list: `manifest.json#/settings`.

## Important patterns
- Front assets are enqueued only when a lock screen or `[bplock_login_form]` renders.
- Admin assets load on the plugin screen and the `wbcomplugins` hub.
- One lock decision: `Bp_Lock_Public::bplock_is_locked( $candidates, $post_id, $settings )`. Template,
  search, REST, feed and sitemap guards all call it; never add a guard that decides on its own.
- BuddyPress component locks follow BP routing (`bp_is_user()`, `bp_is_members_component()`,
  `bp_is_current_component()`), never URL substrings. BP activity feeds are guarded on
  `bp_activity_feed_prefetch` (they bypass `is_feed()`); activity loops via `bp_has_activities`.
- Login (`wp_ajax_nopriv_bplock_login`) is public BY DESIGN: nonce mandatory, rate limit per IP+username
  (5) and per IP (20), 15 min. The form uses wp-login field names (`log`, `pwd`, `redirect_to`) so it
  works without JavaScript. Registration always goes to the BuddyPress signup page.
- Passwords are intentionally NOT sanitized (preserve special chars) — documented `phpcs:ignore`.
- Lock-screen notices use BuddyPress `.bp-feedback` markup inside `.buddypress-wrap`; own CSS is a `:where()` fallback.
- Every allow/deny decision goes through `Bp_Lock_Url_Matcher` (2.4.0). Never add a
  second matcher: the whitelist and locked list diverging is what caused the 2.4.0
  privacy bugs. Boundary semantics, not substring.
- Filter surface for protection logic: `bplock_is_page_protected`, `bplock_protection_method`, `bplock_protected_template`,
  `bplock_whitelist_urls`, `bplock_locked_urls`, `bplock_locate_template`,
  `bplock_filter_search_results`, `bplock_rest_allowed_routes`, `bplock_restrict_rest_route`,
  `bplock_restrict_feeds`. Full list: `audit/manifest.json#/hooks_fired`.

## Known issues
None outstanding from the 2.4.0 audit. For history: the three issues listed here
until 2.4.0 (five native `confirm()` calls, the `bploc_default_locked_message`
typo, and a missing `wbcom-themes-page.php`) were all resolved in 2.3.0 — the
entry stayed stale for two releases and actively misled. Verify against source
before trusting any list like this.

Still open, deliberately deferred (see `audit/REORG-AUDIT-2026-08-13.md`):
- Admin IA presents three settings tabs for what is one mode plus one gate.

## CSS selectors (for testing/dev)
- Admin: `.bplock-admin`, `.bplock-card`, `.bplock-btn`, `.bplock-check`, `.bplock-radio`,
  `#bplock-complete-site`, `#bplock-whitelist-urls`, `#bplock-add-current-pages`, `.lr-form`.
  (The old `.wbcom-tabs-section` / `.nav-tab` selectors died with the 2.3.0 admin.)
- Front: `.bplock-login-form-container`, `form.bplock-form`, `#bplock-login-username`,
  `#bplock-login-password`, `.bplock-notice .bp-feedback`.

## Build
No Node. `bin/local-ci.sh` (lint, WPCS, PHPStan L5, versions, POT), `bin/build-release.sh`
(git archive minus `.distignore`). See `BUILD.md`.

## History
Do not keep a changelog here. `readme.txt` and `CHANGELOG.md` own version
history; a stale table in this file has misled work before.
