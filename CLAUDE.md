# Plugin: Private Community for BuddyPress (bp-lock)

> **READ FIRST:** [`audit/manifest.json`](audit/manifest.json) is the canonical inventory —
> 0 REST endpoints, 5 AJAX handlers, 6 admin pages, 5 settings tabs, 2 shortcodes, 0 tables,
> 0 cron, 0 CLI, 8 actions + 14 filters fired. Use it before grepping. Companions:
> [`audit/FEATURE_AUDIT.md`](audit/FEATURE_AUDIT.md), [`audit/CODE_FLOWS.md`](audit/CODE_FLOWS.md),
> [`audit/ROLE_MATRIX.md`](audit/ROLE_MATRIX.md), wppqa baseline
> [`audit/wppqa-baseline-2026-06-05/SUMMARY.md`](audit/wppqa-baseline-2026-06-05/SUMMARY.md).
> Refresh via `/wp-plugin-onboard --refresh` after non-trivial changes.

> **Development skill:** all work on this plugin follows **`wp-plugin-development`**
> (the 16 admin rules, Part 6 Admin UI, design tokens, dev hygiene — em-dash/inline-SVG/Lucide,
> escaping, security). The admin UI here predates the modern pattern; see "Admin wrapper" below.

## Quick reference
- **Main file**: `bp-lock.php`
- **Version**: `2.3.1` (branch `2.3.1`)
- **Namespace**: global, class prefix `Bp_Lock_`
- **Text domain**: `bp-lock`
- **Constants**: `BPLOCK_PLUGIN_VERSION/PATH/URL`, `BPLOCK_TEXT_DOMAIN`, `BPLOCK_IS_BP_ACTIVE`
- **Extends**: null (standalone free addon)
- **Hard dependency**: BuddyPress (`class_exists('Buddypress')` gate; self-deactivates if absent)
- **Architecture**: WordPress Plugin Boilerplate — `Bp_Lock` core + `Bp_Lock_Loader` hook registry

## Key entry points
- Bootstrap: `bp-lock.php` (`plugins_loaded` → `bplock_plugin_init` → `run_bp_lock`)
- Core orchestrator: `includes/class-bp-lock.php`
- Hook registry: `includes/class-bp-lock-loader.php`
- Globals + legacy-option migration: `includes/class-bp-lock-globals.php`
- Admin (menu/tabs/settings/AJAX): `admin/class-bp-lock-admin.php`
- Front protection + login/register AJAX: `public/class-bp-lock-public.php`
- Settings form: `admin/includes/bplock-general-settings.php`
- Tab templates: `admin/templates/bplock-*.php`

## Admin wrapper — classification: OLD
This plugin uses the **OLD** Wbcom admin wrapper:
`admin/wbcom/wbcom-admin-settings.php` (class `Wbcom_Admin_Settings`, the
`[wbcom_admin_setting_header]` shortcode, `admin_menu` prio 999 for Our Plugins/Themes/Support).
Settings are tab-driven via `do_settings_sections($tab)`.
- It is NOT the INTERMEDIATE pattern (`includes/shared-admin/class-wbcom-shared-dashboard.php` — absent).
- It is NOT the NEW pattern (`includes/admin/views/shell.php` — absent).
- Menu parent slug: `wbcomplugins` (top-level, pos 59). Primary settings page slug: `bp-lock`
  (callback `Bp_Lock_Admin::bplock_options_page_content`), registered on `admin_menu` via
  `bplock_add_options_page`.
- Target for modernization: `wp-plugin-development` Part 6 (card-based admin shell).

## Settings (Options API only — no custom tables)
Single serialized option `bplock_general_settings` (Settings API group of same name, sanitize
callback `bplock_sanitize_settings`). Sub-keys: `bplock-complete-site`, `bplock-whitelist-urls`,
`locked-urls`, `bp-components`, `bplock-bp-components`, `bplock-pages`, `lr-form`,
`custom_form_content`, `locked_content`, `logout_redirect_page`. Legacy standalone options:
`bp-components`, `bplock-pages`, `custom-post-types` (vestigial), plus migration flags
`bplock_gen_globals_copied`, `bplock-default-set`. Feedback site-options:
`bp_lock_activation_date`, `bp_lock_no_bug`. Full list: `manifest.json#/settings`.

## Important patterns
- Front assets load for logged-out users only.
- Admin assets gate on `REQUEST_URI contains 'bp-lock'` OR `?page=wbcomplugins`.
- Login is rate-limited (5 attempts / 15 min, transient keyed username|IP).
- Passwords are intentionally NOT sanitized (preserve special chars) — documented `phpcs:ignore`.
- Two `wp_ajax_nopriv_` endpoints (login/register) are public BY DESIGN.
- Extensive filter surface for protection logic (`bplock_is_page_protected`,
  `bplock_protection_method`, `bplock_protected_template`, `bplock_whitelist_urls`,
  `bplock_locked_urls`, `bplock_locate_template`).

## Known issues surfaced by onboarding (NOT fixed in this pass)
1. **5x native `confirm()`** (Rule 10 of wp-plugin-development) — `admin/js/bp-lock-admin-ajax.js:167`
   plus 4 inline-script calls in `admin/includes/bplock-general-settings.php:302,310` and
   `admin/templates/bplock-full-protection.php:171,179`. Migrate to a modal.
2. **Filter-name typo** — `bploc_default_locked_message` (missing `k`) at
   `admin/includes/bplock-general-settings.php:255` vs `bplock_default_locked_message` elsewhere.
3. **Missing template file** — `Our Themes` submenu callback includes
   `admin/wbcom/templates/wbcom-themes-page.php`, which does not exist in the repo.
4. (Triaged false positives) wppqa flags `bplock_login`/`bplock_register` as nonce-no-cap;
   they are public nopriv endpoints by design. `wbcom_addons_cards` / `bplock_get_all_pages`
   are nonce-only and could optionally add `current_user_can('manage_options')`.

## CSS selectors (for testing/dev)
- Admin: `.wbcom-tabs-section`, `.nav-tab`, `.wbcom-settings-section-wrap`, `.wb-switch`,
  `#bplock-complete-site`, `#bplock-whitelist-section`, `.lr-form`, `#blpro-page-list`.
- Front: `.bplock-login-form-container`, `.bplock-login-shortcode-tabs`, `.tab-link`,
  `#tab-login`, `#tab-register`.

## Recent changes
| Date | Type | Description | Files |
|---|---|---|---|
| 2026-07-10 | security | 2.3.1 - Closed the content-leak class the template-only lock never covered. Enforcement was ONLY on `template_include`/`bp_located_template`, which never fire for REST/feeds/sitemaps, so a "private" site served every member/group/activity/page over `/wp-json/`, `/feed/`, and `wp-sitemap.xml` to logged-out visitors (runtime-confirmed 200). Added `rest_authentication_errors` guard (`bplock_restrict_rest_api`): Full Protection blocks ALL routes minus an auth allowlist; Partial blocks the `buddypress/*` namespace + `wp/v2/users` when any component is locked; logged-in bypass preserved. CRITICAL guard detail: bail only on `is_wp_error($errors)`, NOT `! empty()` - a prior filter returns `true` ("anonymous allowed") for logged-out REST, which `! empty()` wrongly treated as "already authenticated" and let through. Added `template_redirect@0` guard (`bplock_restrict_feeds_and_sitemaps`): 403 for feeds+sitemaps under Full Protection (Partial leaves the public blog feed open). Hardened partial-mode URL match to resolve `?page_id=`/`?p=` via `get_queried_object_id()`/permalink so a URL-locked page can't be reached by its query URL. New filters: `bplock_rest_allowed_routes`, `bplock_restrict_rest_route`, `bplock_restrict_feeds`. Headers: Requires PHP 7.4 + Requires Plugins: buddypress. Verified via curl A/B (anon 401/403, auth 200, partial scoping). | includes/class-bp-lock.php, public/class-bp-lock-public.php, bp-lock.php, readme.txt |
| 2026-07-10 | feature | Added a "Discover" tab (curated More-Free-Tools promo, 9 products with brand logos + CTAs) to the card-panel admin, matching the Todo plugin's Discover. New `includes/admin/views/discover.php` + `assets/images/ecosystem/*` (copied from Todo) + `.bplock-discover-*` CSS in admin.css; registered in `Bp_Lock_Admin_Panel::get_tabs()` (group `account`) + view_map. Fixed the em-dash inside a translated msgid (support.php:19). Verified in-browser: desktop 3-col grid + 390px single-col, logos load. | includes/admin/class-bp-lock-admin-panel.php, includes/admin/views/discover.php, assets/css/admin.css, includes/admin/views/support.php, assets/images/ecosystem/* |
| 2026-06-30 | bug-fix | Protected page rendered unstyled when the gitignored min build is absent (enqueue 404). Added `bplock_asset_url()` fallback to committed unminified source; added theme-aware dark-mode tokens (`[data-bx-mode="dark"]`/`.buddyx-dark-theme`) so the Members-Only card/form are readable in BuddyX/BuddyX Pro/Reign dark mode. | public/class-bp-lock-public.php, public/css/bp-lock-public.css |
| 2026-06-05 | onboard | Generated audit/manifest.json + feature reports + graph + wppqa baseline + this CLAUDE.md. No functional changes. | audit/*, CLAUDE.md |
