# Plugin: Private Community for BuddyPress (bp-lock)

> **READ FIRST:** [`audit/manifest.json`](audit/manifest.json) is the canonical inventory —
> 0 REST endpoints, **3 AJAX handlers** (1 admin + 2 nopriv), **2 admin menu registrations**,
> **6 tabs** (3 of them post settings), **1 shortcode**, 0 tables, 0 cron, 0 CLI,
> **6 actions + 22 filters** fired. Verified against source 2026-08-14.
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
- Admin controller (menu/views/enqueue): `includes/admin/class-bp-lock-admin-panel.php`
- Admin sanitising + AJAX: `admin/class-bp-lock-admin.php`
- Front protection + login/register AJAX: `public/class-bp-lock-public.php`
- URL matching (allow + deny): `includes/class-bp-lock-url-matcher.php`
- Admin views: `includes/admin/views/*.php`

## Admin wrapper — classification: NEW (card-panel)
This plugin uses the **NEW** Wbcom admin pattern since 2.3.0:
`includes/admin/class-bp-lock-admin-panel.php` renders `includes/admin/views/layout.php` (never name a file `shell.php`: host WAFs block zips that contain one)
with a sidebar + cards. Views live in `includes/admin/views/` (welcome, settings-partial-protection,
settings-full-protection, settings-protection-rules, support, discover, hub).
- The legacy `admin/wbcom/` wrapper, its `[wbcom_admin_setting_header]` shortcode and the
  `admin/templates/bplock-*.php` tab templates were **deleted** in 2.3.0. Do not look for them.
- `admin/class-bp-lock-admin.php` survives as a thin shell: settings sanitising plus the single
  `bplock_get_all_pages` AJAX handler.
- Menu: top-level `wbcomplugins` ("WB Plugins", pos 59) → submenu slug `bp-lock`.
  It is **not** under Settings — the readme said so until 2.4.0 and sent users to the wrong screen.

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

Still open, deliberately deferred to 2.5.0 (see `audit/REORG-AUDIT-2026-08-13.md`):
- `Bp_Lock_Public` is a ~1.3k LOC god class covering enqueue, protection, REST,
  feeds, search, login and templates.
- Admin IA presents three settings tabs for what is one mode plus one gate.
- Standalone legacy options (`bp-components`, `bplock-pages`) still shadow the
  serialized option; one-shot migration then removal is the plan.
- Font Awesome ships ~1MB of webfonts for a handful of icons.

## CSS selectors (for testing/dev)
- Admin: `.bplock-admin`, `.bplock-card`, `.bplock-btn`, `.bplock-check`, `.bplock-radio`,
  `#bplock-complete-site`, `#bplock-whitelist-urls`, `#bplock-add-current-pages`, `.lr-form`.
  (The old `.wbcom-tabs-section` / `.nav-tab` selectors died with the 2.3.0 admin.)
- Front: `.bplock-login-form-container`, `.bplock-login-shortcode-tabs`, `.tab-link`,
  `#tab-login`, `#tab-register`.

## History
Do not keep a changelog here. `readme.txt` and `CHANGELOG.md` own version
history; a stale table in this file has misled work before.
