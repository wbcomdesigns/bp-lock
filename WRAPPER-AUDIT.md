# Wrapper Audit: bp-lock (Private Community for BuddyPress)

**Branch:** 2.2.0 working tree / version bumped to 2.3.0
**Audit date:** 2026-06-05
**Wrapper type:** NEW card-panel (Jetonomy / contact-me pattern)
**Auditor:** AutoVAP READ-ONLY pass

---

## Overall Verdict

**FIX-NEEDED**

One high-severity bug (Font Awesome font 404 after relocation) must be resolved before release; three minor/polish issues follow. Everything else is clean.

---

## 1. Controller Contract

| Method | Present? | Notes |
|---|---|---|
| `get_tabs()` | YES | 5 tabs with label/icon/group. Filterable via `bplock_admin_tabs`. |
| `get_settings_tabs()` | YES | Returns partial-protection, full-protection, protection-rules. |
| `register()` | YES | Hooks admin_menu (x2), admin_init, admin_enqueue_scripts, in_admin_header. |
| `add_menu()` | YES | Creates wbcomplugins hub if absent; attaches bp-lock submenu. Capability filterable. |
| `takeover_hub_landing()` | YES | Priority-999 takeover of toplevel_page_wbcomplugins. |
| `register_settings()` | YES | `register_setting('bplock_general_settings', 'bplock_general_settings', ...)`. Old registration in legacy class removed. |
| `sanitize_settings()` | YES | Sentinel-guarded merge + delegates to legacy `Bp_Lock_Admin::bplock_sanitize_settings()`. |
| `enqueue_assets()` | YES | Screen-scoped via `is_our_screen()`; enqueues `assets/css/admin.css` + `assets/js/admin.js`. |
| `is_our_screen()` | YES | Private; preg_match on `_page_bp-lock$` OR `toplevel_page_wbcomplugins`. |
| `suppress_foreign_notices()` | YES | Fires on `in_admin_header`; only removes on our screen. |
| `render_hub()` | YES | Includes `includes/admin/views/hub.php`. |
| `render_page()` | YES | Routes to view via `$view_map`; passes all required vars to shell. |

**Contract: COMPLETE.** No methods from the reference spec are missing.

---

## 2. Path-Constant Check

**PASS**

`BPLOCK_PLUGIN_PATH` is defined in `bp-lock.php` (plugin root) via `plugin_dir_path( __FILE__ )`. Every `include` in the controller uses `BPLOCK_PLUGIN_PATH . 'includes/admin/views/...'` — paths resolve to the plugin root correctly.

`BPLOCK_PLUGIN_URL` likewise defined at plugin root via `plugin_dir_url( __FILE__ )`. Asset enqueue URLs (`assets/css/admin.css`, `assets/js/admin.js`) resolve correctly and both files exist.

No `_FILE_` constant from an `includes/` subdirectory is used for view includes or asset URLs.

---

## 3. Tab ↔ View Map

| Tab slug | View file | Exists? | Dead link? | Orphan? |
|---|---|---|---|---|
| welcome | views/welcome.php | YES | No | No |
| partial-protection | views/settings-partial-protection.php | YES | No | No |
| full-protection | views/settings-full-protection.php | YES | No | No |
| protection-rules | views/settings-protection-rules.php | YES | No | No |
| support | views/support.php | YES | No | No |
| hub (render_hub) | views/hub.php | YES | No | No |

**Tab↔View map: COMPLETE. Zero dead links; zero orphan views.**

---

## 4. Option Wiring (End-to-End)

Single serialized option `bplock_general_settings`. All sub-keys audited:

| Sub-key | Registered? | Rendered? | Tab | Sentinel emitted? | Saved+sanitized? | Read-back? | Verdict |
|---|---|---|---|---|---|---|---|
| `bplock-complete-site` | YES (panel class) | YES (checkbox, line 54) | Full Protection | YES (hidden input, line 39) | `sanitize_settings()` → legacy unsets if absent | YES (welcome status card, full-protection view) | PASS |
| `bplock-whitelist-urls` | YES | YES (textarea, line 68-72) | Full Protection | n/a (always-present) | `sanitize_textarea_field()` | YES (textarea renders stored value) | PASS |
| `bp-components` | YES | YES (checkboxes, lines 94-100) | Partial Protection | YES (hidden input, line 72) | `array_map('sanitize_text_field')` | YES (checked attribute on reload) | PASS |
| `locked-urls` | YES | YES (textarea, line 114-118) | Partial Protection | n/a (always-present) | `sanitize_textarea_field()` | YES (textarea value from `$settings['locked-urls']`) | PASS |
| `lr-form` | YES | YES (radio buttons, lines 60-71) | Protection Rules | n/a (always-present radio) | validated against allowed array | YES (`checked()` helper on reload) | PASS |
| `custom_form_content` | YES | YES (wp_editor, line 85-93) | Protection Rules | n/a (always-present) | `wp_kses_post()` | YES (wp_editor renders stored value) | PASS |
| `locked_content` | YES | YES (wp_editor, lines 134-145) | Protection Rules | n/a (always-present) | `wp_kses_post()` | YES (wp_editor renders stored value) | PASS |
| `logout_redirect_page` | YES | YES (select, lines 107-115) | Protection Rules | n/a (always-present int) | `intval()` | YES (selected attribute on reload) | PASS |
| `bplock-bp-components` | In legacy sanitizer | NOT rendered in new views | — | NOT needed (not rendered) | — | — | PASS (legacy-only; safe) |
| `bplock-pages` | In legacy sanitizer | NOT rendered in new views | — | NOT needed (not rendered) | — | — | PASS (legacy-only; safe) |

No orphan fields. No options registered but never rendered. No name mismatches.

---

## 5. Multi-Tab Data-Loss Guard (Playbook 7.1)

**PRESENT and CORRECT.**

`Bp_Lock_Admin_Panel::sanitize_settings()` reads `bplock_tab_rendered_keys[]` sentinel values from the posted form data, validates them against a whitelist of known checkbox/array keys, then:

- For `bp-components` (array): sets `$input['bp-components'] = []` if rendered but absent — so clearing all checkboxes correctly clears the stored array.
- For `bplock-complete-site` (checkbox): leaves absent in `$input` if rendered but absent — the legacy sanitizer's `$checkbox_fields` loop then unsets it from the merged stored option.

The three settings tabs post only their own fields. Saving one tab cannot blank another tab's sub-keys because the `get_option()` merge in `bplock_sanitize_settings()` only overwrites what was actually POSTed (and the sentinel correctly handles checkbox-cleared-but-absent).

---

## 6. Legacy Wrapper Removal

| Check | Result |
|---|---|
| `admin/wbcom/` directory | DELETED (no such path) |
| `[wbcom_admin_setting_header]` shortcode references | ZERO (grep clean) |
| `wbcom-admin-setting*` CSS/JS handles/paths | ZERO references remaining |
| `wbcom-designs` top-level menu slug | Not present in new code |
| Missing/dead `wbcom-themes-page.php` include | GONE (deleted with admin/wbcom/) |
| Old admin CSS/JS handles (`bplock_admin_js_object`, `bp-lock-admin.css`) | ZERO remaining references |
| `bploc_default_locked_message` typo | CORRECTED: `bplock_default_locked_message` in settings-protection-rules.php (line 132, backed by comment) |
| Native `alert()` / `confirm()` | ZERO (grep confirms only a comment in admin.js line 4) |

---

## 7. Font Awesome Relocation — HIGH SEVERITY BUG

**FAIL**

The Font Awesome CSS file was relocated from `admin/css/vendor/font-awesome.min.css` to `public/css/vendor/font-awesome.min.css`. The font files were placed at `public/css/fonts/`.

The minified FA CSS uses the path `../../fonts/fontawesome-webfont.eot` (verified at line 4 of the file). Relative path resolution:

- CSS lives at: `public/css/vendor/font-awesome.min.css`
- `../../fonts/` from that location resolves to: `public/fonts/` (going up through `vendor/` and `css/`)
- Font files are at: `public/css/fonts/` (one level too deep)
- `public/fonts/` does NOT exist

The BUILD-LOG comment "(matches the `../fonts/` path inside the FA CSS)" was incorrect — the CSS uses `../../fonts/`, not `../fonts/`.

**Impact:** All Font Awesome glyphs in the public login/register templates render as blank rectangles:
- `public/class-bp-lock-public.php:756,759` (login/register tab icons)
- `public/templates/bplock-login-form.php:18,21,24`
- `public/templates/bplock-register-form.php:18,21,24`

**Fix:** Move font files from `public/css/fonts/` to `public/fonts/` (create directory). No change to the minified CSS or PHP is needed.

---

## 8. Hygiene Checks

### Native alert()/confirm()
CLEAN. Zero native `alert()` or `confirm()` calls in PHP or JS. The match in `assets/js/admin.js` is a comment only.

### Confirm modal (bplockConfirm)
Present. Promise-based, keyboard-accessible (Escape/Enter), focus returns to trigger. Used correctly by Reset Defaults and Clear All buttons via `data-bplock-confirm` attribute delegation.

### Toast (bplockToast)
Present. `role="status"`, auto-dismisses at 3.6s, supports info/success/error tones.

### Screen-scoped enqueue
PASS. Both `enqueue_assets()` and `suppress_foreign_notices()` gate on `is_our_screen()` before doing anything. Assets do NOT load on every admin page.

### Tap targets
- Base buttons (`.bplock-btn`): `min-height: 40px` — PASS
- Small buttons (`.bplock-btn-sm`): `min-height: 32px` — FAIL (below 40px minimum). Used for the toolbar buttons (Reset Defaults, Clear All, Add All Pages, Remove Duplicates) inside the whitelist card.
- FAQ accordion buttons: `min-height: 44px` — PASS
- Checkbox/radio labels: `min-height: 40px` — PASS

### Design tokens
- All admin palette colors are defined as `--bplock-admin-*` CSS variables under `.bplock-admin`.
- **Minor violations:** The confirm-modal styles (`.bplock-confirm`, `.bplock-confirm__title`, `.bplock-confirm__desc`, `.bplock-confirm-backdrop`) inject into `<body>` outside `.bplock-admin` scope. They use raw hex: `#fff`, `#1e293b`, `#64748b`, `rgba(15, 23, 42, 0.5)` instead of the defined tokens.
- `.bplock-notice--warn` uses raw `#92400e` instead of a token (no corresponding `--bplock-admin-warn-text` token defined).
- **Risk:** Zero XSS exposure — all values are hardcoded string literals in the plugin's own CSS. WPCS cosmetic only.

### Responsive
Two media blocks as required: `@media (max-width: 1024px)` (sidebar stacks) and `@media (max-width: 640px)` (full-width, header column-direction). PASS.

### Unescaped echo in class/style attributes (settings-full-protection.php)
Lines 62, 97, 98: `<?php echo $bplock_complete_on ? 'fixed-string' : 'fixed-string'; ?>` in `style=` and `class=` attributes. Value is a PHP boolean comparing to the stored string `'on'` — zero XSS risk as both ternary branches are hardcoded plugin literals. However, WPCS's `WordPress.Security.EscapeOutput` sniff will flag these because they are not wrapped in `esc_attr()`. Minor violation only.

### Dead-weight AJAX handler
`bplock_save_tab_settings_ajax` is wired (`wp_ajax_bplock_save_tab_settings`) but unused by the new UI (which saves through `options.php`). It is cap-guarded (`manage_options`) and nonce-verified, so it is not a security gap. The cap check comes AFTER the nonce check (line 186 nonce, line 191 cap) — non-standard ordering per WordPress best practice (cap should come first to prevent timing side-channels), but since the endpoint requires `is_user_logged_in()` implicitly (it is `wp_ajax_`, not `wp_ajax_nopriv_`), practical risk is negligible. Flagged for cleanup in a future pass.

### Manifest staleness
`audit/manifest.json` records `registered_at: admin/class-bp-lock-admin.php:316` for `bplock_general_settings`. That registration was removed; it now lives in `Bp_Lock_Admin_Panel::register_settings()`. Docs issue only; does not affect runtime.

---

## 9. Severity-Ranked Findings

| # | Severity | Area | Finding | File:line | Fix journey |
|---|---|---|---|---|---|
| 1 | HIGH | Font Awesome relocation | FA CSS uses `../../fonts/` relative path; fonts placed at `public/css/fonts/` resolve to `../fonts/`, not `../../fonts/`. Result: `public/fonts/` is missing so all FA glyphs 404 (blank boxes on login/register forms). | `public/css/vendor/font-awesome.min.css` (path) + `public/css/fonts/` (font file location) | Move font files from `public/css/fonts/` to `public/fonts/`. No CSS change needed. |
| 2 | MINOR | Tap target | `.bplock-btn-sm` has `min-height: 32px`, below the 40px skill minimum. Used for whitelist toolbar buttons. | `assets/css/admin.css:554` | Raise to `min-height: 40px` or verify these are paired with a larger hit area. |
| 3 | MINOR | Escaping | 3 unescaped `echo` calls in `style=` / `class=` attributes: all ternaries of hardcoded literals. Zero XSS risk; WPCS cosmetic violation. | `includes/admin/views/settings-full-protection.php:62,97,98` | Wrap with `esc_attr()`. |
| 4 | MINOR | CSS tokens | Confirm modal + warn notice use raw hex values (`#fff`, `#1e293b`, `#64748b`, `#92400e`, `rgba(15,23,42,0.5)`) outside the `.bplock-admin` token scope. | `assets/css/admin.css:895–935, 651–655` | Add missing token `--bplock-admin-warn-text`; either push tokens to `:root` or duplicate inside the modal selectors. |
| 5 | POLISH | AJAX handler ordering | `bplock_save_tab_settings_ajax` checks nonce before capability (non-standard). Dead-weight handler (unused by new UI). | `admin/class-bp-lock-admin.php:186–191` | Swap to cap-first in a cleanup release; or remove the whole handler. |
| 6 | POLISH | Manifest stale | `audit/manifest.json` still references `admin/class-bp-lock-admin.php:316` for `register_setting`, which was removed. | `audit/manifest.json` | Run `/wp-plugin-onboard --refresh` before next release. |
| 7 | INFO | BUILD-LOG inaccuracy | BUILD-LOG states fonts go to `public/css/fonts/*` "(matches the `../fonts/` path inside the FA CSS)". The FA CSS actually uses `../../fonts/`. The claim led to the HIGH bug above. | `BUILD-LOG.md:77` | Correct the comment after fixing the font path. |

---

## Summary Scorecard

| Check | Result |
|---|---|
| Controller contract (all methods) | PASS |
| Path-constant correctness (`BPLOCK_PLUGIN_PATH`, `BPLOCK_PLUGIN_URL`) | PASS |
| Tab ↔ view map completeness | PASS |
| Legacy wrapper fully removed | PASS |
| Option wiring (all sub-keys) | PASS |
| Multi-tab data-loss guard (Playbook 7.1) | PASS |
| Filter typo fixed (`bplock_default_locked_message`) | PASS |
| Native confirm() replaced with bplockConfirm() | PASS |
| Screen-scoped enqueue | PASS |
| Font Awesome font files resolve correctly | **FAIL** |
| Tap targets (all buttons) | **PARTIAL** (sm buttons 32px) |
| CSS token discipline | **PARTIAL** (confirm modal + warn use raw hex) |

