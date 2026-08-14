# Feature Audit — Private Community for BuddyPress (bp-lock)

> **STALE — generated off branch 2.2.0, before the 2.3.0 admin rebuild and the 2.4.0 security work.**
> This file still describes `admin/wbcom/`, the nav-tab templates, five native `confirm()` calls
> and the `bploc_default_locked_message` typo. All of those were removed. Treat every claim here
> as historical until `/wp-plugin-onboard --refresh` regenerates it.
> Current inventory: [`audit/manifest.json`](manifest.json) (verified 2026-08-14).


Version 2.2.0 · branch `2.2.0` · generated 2026-06-05 by wp-plugin-onboard.
Canonical inventory: [`manifest.json`](manifest.json). Code paths: [`CODE_FLOWS.md`](CODE_FLOWS.md).

## What the plugin does
Locks a BuddyPress/BuddyBoss community for logged-out visitors. Three protection modes
plus a configurable gate (plugin form / 3rd-party shortcode / page redirect). Requires
BuddyPress active (self-deactivates otherwise).

---

## 1. Front-end protection (core feature)

| Surface | Hook | Handler | Notes |
|---|---|---|---|
| Page lockdown | `template_include` (prio 999) | `Bp_Lock_Public::bplock_lock_pages` | Full-site OR partial URL/page protection. |
| Full-site lockdown | (via above) | `bplock_lock_complete_site` | `bplock-complete-site=on` overrides all; whitelist URLs stay public. |
| BP component lock | `bp_located_template` (prio 999) | `bplock_lock_bp_components` | Restricts BP components in `bp-components`. |
| Search exclusion | `pre_get_posts` | `bplock_exclude_search` | Hides locked pages/components from search for logged-out users. |

Protection method (`lr-form`): `plugin_form` (show plugin login form template), `custom_form`
(render 3rd-party shortcode), `page_redirect` (`wp_safe_redirect` to chosen page).
Whitelist + locked URL matching supports `#comments`, `*` wildcards, slugs, page IDs, full URLs.

## 2. AJAX handlers

| Action | File:method | Nonce | Cap | Caller |
|---|---|---|---|---|
| `bplock_get_all_pages` | admin/class-bp-lock-admin.php::bplock_get_all_pages_ajax | bplock_admin_nonce | none | admin whitelist UI |
| `bplock_save_tab_settings` | admin/class-bp-lock-admin.php::bplock_save_tab_settings_ajax | bplock_admin_nonce | manage_options | admin tab save |
| `nopriv_bplock_login` | public/class-bp-lock-public.php::bplock_login | bp_lock_nonce | public (rate-limited) | front login form |
| `nopriv_bplock_register` | public/class-bp-lock-public.php::bplock_register | bp_lock_nonce | public (users_can_register) | front register form |
| `wbcom_addons_cards` | admin/wbcom/wbcom-admin-settings.php::wbcom_addons_cards_links | wbcom_admin_setting_nonce | none | wrapper Our Plugins page |

> Login is rate-limited to 5 attempts / 15 min (transient keyed on username|IP).
> Register auto-logs-in on success and is gated on `users_can_register`.

## 3. REST endpoints
_None._

## 4. Admin pages & settings

OLD Wbcom wrapper. Top-level menu `wbcomplugins` (pos 59, registered only if not already
present), with submenus. Primary settings page slug `bp-lock` (callback
`bplock_options_page_content`), tab-based via `do_settings_sections($tab)`.

Tabs: Welcome · Partial Protection · Full Protection · Protection Rules · Support.
Wrapper submenus: Our Plugins · Our Themes · Support.

Settings option: single serialized `bplock_general_settings` array (Settings API group of the
same name, sanitize callback `bplock_sanitize_settings`). Plus legacy standalone options
`bp-components`, `bplock-pages`, `custom-post-types`, and two one-time migration flags. Full
key list in `manifest.json#/settings`.

> Missing file: `Our Themes` submenu callback includes `admin/wbcom/templates/wbcom-themes-page.php`, which does not exist in the repo.

## 5. Shortcodes

| Tag | Handler | Purpose |
|---|---|---|
| `bplock_login_form` | Bp_Lock_Public::bplock_login_form_template | Tabbed login/register form anywhere. |
| `wbcom_admin_setting_header` | Wbcom_Admin_Settings::wbcom_admin_setting_header_html | Wrapper admin header nav. |

## 6. Content types
CPTs: _None._ Taxonomies: _None._ (Legacy CPT-protection feature deprecated/removed; the
`custom-post-types` option is vestigial.)

## 7. JS modules

| Path | Role |
|---|---|
| admin/js/bp-lock-admin.js | Admin settings UI (tab switching, form change tracking). |
| admin/js/bp-lock-admin-ajax.js | AJAX save + unsaved-changes guard (uses native `confirm()` — Rule 10). |
| public/js/bp-lock-public.js | Front login/register AJAX (bplock_login / bplock_register). |
| admin/wbcom/assets/js/wbcom-admin-setting.js | Wrapper header / plugin-installer JS. |

## 8. CSS modules
admin/css/bp-lock-admin.css, admin/css/bp-lock-admin-ajax.css, public/css/bp-lock-public.css,
admin/wbcom/assets/css/wbcom-admin-setting.css, bundled FontAwesome (admin/css/vendor + admin/fonts).

## 9. Email templates
_None._

## 10. Cron jobs
_None._

## 11. DB tables
_None._ (Options API only.)

## 12. Integrations
- **BuddyPress / BuddyBoss** — hard dependency. `class_exists('Buddypress')` gate; uses
  `bp_is_activation_page`, `bp_is_register_page`, `buddypress()->buddyboss`, `$bp->current_component`.
- **reCAPTCHA for BuddyPress** — soft detect `class_exists('Recaptcha_For_BuddyPress')` (localized to public JS).

## 13. Capabilities
Only `manage_options` (admin). Enforced at the tab-save AJAX, feedback dismissal, and all menu
registrations. No custom caps. See `ROLE_MATRIX.md`.

## 14. Extensibility (hooks fired)
8 actions + 14 filters fired, all with `consumed_by: []` (none self-consumed). Notable filters:
`bplock_is_page_protected`, `bplock_protection_method`, `bplock_protected_template`,
`bplock_whitelist_urls`, `bplock_locked_urls`, `bplock_locate_template`,
`bplock_locked_content_template`. **Bug:** `bploc_default_locked_message` (typo, missing `k`)
vs `bplock_default_locked_message` used elsewhere — inconsistent filter name.
