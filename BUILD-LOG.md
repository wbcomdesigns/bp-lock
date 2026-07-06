# BUILD-LOG — bp-lock Admin Wrapper Migration (OLD → Card Panel)

**Plugin:** Wbcom Designs – Private Community for BuddyPress (`bp-lock`)
**Branch:** `2.2.0` (working tree; version bumped to **2.3.0**)
**Date:** 2026-06-05
**Type:** UX-only migration (reskin) + approved safe fixes. No data-layer rename.
**State:** Built + verified. NOT committed / pushed / activated. DB untouched.

---

## What this migration did

Replaced the OLD Wbcom tab wrapper (`admin/wbcom/wbcom-admin-settings.php` +
`[wbcom_admin_setting_header]` shortcode + `nav-tab-wrapper` page) with the new
card-panel admin shell (jetonomy/contact-me pattern): page header + sidebar nav +
card body, scoped `--bplock-admin-*` tokens, toast + confirm modal helpers, and the
shared **WB Plugins** hub landing with a priority-999 takeover for mixed installs.

The data contract is **unchanged**. The single option `bplock_general_settings`
is still registered against the same group (`bplock_general_settings`) and sanitized
by the same legacy callback (`Bp_Lock_Admin::bplock_sanitize_settings`). Menu slug
stays `bp-lock`; the menu parent stays `wbcomplugins`. Settings still save via
`options.php` (Settings API) — the existing mechanism was kept, not converted.

---

## Files CREATED (10)

```
includes/admin/class-bp-lock-admin-panel.php       # controller: menu + settings + enqueue + render + hub takeover
includes/admin/views/shell.php                     # page header + sidebar nav + body slot (+ wp-header-end marker)
includes/admin/views/hub.php                        # WB Plugins hub landing (wrapper-helper-slug filtered)
includes/admin/views/welcome.php                    # Welcome tab (status snapshot + choice cards + resources)
includes/admin/views/settings-partial-protection.php
includes/admin/views/settings-full-protection.php
includes/admin/views/settings-protection-rules.php
includes/admin/views/support.php                    # FAQ accordion + help links
assets/css/admin.css                                # --bplock-admin-* token card CSS (2 media blocks)
assets/js/admin.js                                  # bplockToast + bplockConfirm + all former inline-script behaviour
```

## Files DELETED (16)

```
admin/wbcom/                                         (entire dir)
  wbcom-admin-settings.php                           (class Wbcom_Admin_Settings + [wbcom_admin_setting_header] + wbcom_addons_cards)
  templates/wbcom-license-page.php
  templates/wbcom-plugins-page.php
  templates/wbcom-support-page.php
  assets/css/wbcom-admin-setting.css
  assets/js/wbcom-admin-setting.js
admin/css/bp-lock-admin.css                          (folded into assets/css/admin.css)
admin/css/bp-lock-admin-ajax.css
admin/js/bp-lock-admin.js                            (folded into assets/js/admin.js)
admin/js/bp-lock-admin-ajax.js                       (contained 1 native confirm())
admin/templates/bplock-welcome-page.php              (-> includes/admin/views/welcome.php)
admin/templates/bplock-partial-protection.php        (-> settings-partial-protection.php)
admin/templates/bplock-full-protection.php           (-> settings-full-protection.php; contained 2 native confirm())
admin/templates/bplock-protection-rules.php          (-> settings-protection-rules.php)
admin/templates/bplock-support.php                   (-> support.php)
admin/includes/bplock-general-settings.php           (ORPHAN: a "General" content method that was never wired into any tab; contained 2 native confirm())
```

> Note: the missing/404 `admin/wbcom/templates/wbcom-themes-page.php` include is gone
> with the wrapper (its `Our Themes` submenu + dead include no longer registered).

## Files RELOCATED (8 — git R100 renames, NOT deletions)

The OLD `admin/css/` tree held the **front-end** Font Awesome stylesheet + fonts that
the public login/register templates use (`fa fa-check`, `fa fa-times-circle`,
`fa fa-info-circle`). Public code is KEEP, so these were moved into the public tree
rather than dropped:

```
admin/css/vendor/font-awesome.min.css        -> public/css/vendor/font-awesome.min.css
admin/fonts/fontawesome-webfont.{eot,svg,ttf,woff,woff2}, FontAwesome.otf
                                              -> public/fonts/*   (the FA CSS at public/css/vendor/ uses "../../fonts/", which resolves to public/fonts/)
admin/wbcom/assets/imgs/bp_lock.png          -> assets/images/bp_lock.png   (used by the review-prompt feedback notice)
```

`public/class-bp-lock-public.php` FA enqueue path updated to
`public/css/vendor/font-awesome.min.css`. `admin/class-bp-lock-feedback.php` image
path updated to `assets/images/bp_lock.png`.

## Files MODIFIED (7)

- `includes/class-bp-lock.php` — dropped the `admin/wbcom/wbcom-admin-settings.php`
  require; added the `includes/admin/class-bp-lock-admin-panel.php` require;
  `define_admin_hooks()` now instantiates `Bp_Lock_Admin_Panel`->`register()` and
  keeps ONLY the two AJAX hooks on the retained legacy class (the legacy menu /
  enqueue / settings-section / nav-tab page / notice-hide wiring is removed).
- `admin/class-bp-lock-admin.php` — reduced to its post-migration scope:
  `__construct`, `bplock_sanitize_settings`, `bplock_get_all_pages_ajax`,
  `bplock_save_tab_settings_ajax`. All dead UI methods + the `$plugin_settings_tabs`
  property removed; class docblock rewritten to describe the retained surface.
- `admin/class-bp-lock-feedback.php` — image src repointed to relocated asset.
- `public/class-bp-lock-public.php` — FA stylesheet path repointed to public tree.
- `bp-lock.php` — `Version: 2.3.0` + `BPLOCK_PLUGIN_VERSION '2.3.0'`.
- `readme.txt` — `Stable tag: 2.3.0` + 2.3.0 changelog entry.
- `CHANGELOG.md` — 2.3.0 entry.

---

## Safe fixes applied (approved scope)

1. **Deleted `admin/wbcom/`** incl. the dead/missing `wbcom-themes-page.php` include.
2. **Cap check added** to `bplock_get_all_pages_ajax` —
   `current_user_can( 'manage_options' )` before the nonce check (was nonce-only).
   `wbcom_addons_cards` was deleted entirely with the wrapper (no longer needs a cap).
3. **All 5 native `confirm()` replaced** with the `bplockConfirm()` promise modal +
   `bplockToast()` (no native `alert`/`confirm` anywhere now — verified by grep):
   - `admin/js/bp-lock-admin-ajax.js:167` (unsaved-tab-switch) → unsaved-changes
     `beforeunload` guard in `assets/js/admin.js` (the destructive switch-confirm is
     no longer needed: the new sidebar nav is plain links and the settings form
     posts atomically to options.php).
   - `admin/includes/bplock-general-settings.php:302,310` (orphan file, deleted) and
     `admin/templates/bplock-full-protection.php:171,179` → the Reset / Clear All
     buttons in `settings-full-protection.php` now route through `bplockConfirm()`.
4. **Filter typo fixed** — `bploc_default_locked_message` →
   `bplock_default_locked_message` in `settings-protection-rules.php` (kept the
   corrected name; the broken one was never a working contract).
5. **Version bump** to 2.3.0 across header + constant + readme Stable tag + changelogs.

## Multi-tab data-loss guard (Playbook 7.1)

The three settings tabs (Partial / Full / Protection Rules) all write into the ONE
`bplock_general_settings` option. `Bp_Lock_Admin_Panel::sanitize_settings()` reads a
`bplock_tab_rendered_keys[]` sentinel emitted by each tab view, explicitly clears any
rendered-but-absent checkbox/array key, then delegates to the legacy
`bplock_sanitize_settings()` (which merges into the stored option). This prevents a
save on one tab from wiping another tab's sub-keys:
- `settings-partial-protection.php` emits sentinel for `bp-components`.
- `settings-full-protection.php` emits sentinel for `bplock-complete-site`.
- `settings-protection-rules.php` writes only always-present radio/text/int/select
  fields (`lr-form`, `custom_form_content`, `logout_redirect_page`, `locked_content`)
  — no sentinel needed.

## Left as-is (intentional, per brief)

- `bplock_login` / `bplock_register` — public `wp_ajax_nopriv_*` endpoints, untouched.
- `wp_ajax_bplock_save_tab_settings` handler — retained + still wired (already has a
  `manage_options` cap). The new UI saves through `options.php`, so this AJAX path is
  not used by the new forms, but it is reachable, cap-guarded, and harmless to keep.
- All public protection logic, templates, shortcode, REST(none)/cron(none) — untouched.

---

## Verification

- **`php -l`** — clean on all 13 created/modified PHP files (0 syntax errors).
- **`node --check assets/js/admin.js`** — clean.
- **WPCS (`wpcs` MCP)** — `includes/admin/` directory: **0 errors, 0 warnings**
  (19 cosmetic alignment warnings were auto-fixed with phpcbf). `admin/class-bp-lock-admin.php`
  and `includes/class-bp-lock.php`: **no violations**.
- **Option-key preservation** — `register_setting` group + name both remain
  `bplock_general_settings`; every sub-key the new views write
  (`bp-components`, `locked-urls`, `bplock-complete-site`, `bplock-whitelist-urls`,
  `lr-form`, `custom_form_content`, `logout_redirect_page`, `locked_content`) matches
  what `bplock_sanitize_settings` handles. No key renamed, added, or dropped.
- **Class-load smoke test** (WP-stubbed `php -r`) — `Bp_Lock_Admin_Panel` +
  `Bp_Lock_Admin` load without fatals; tabs/settings-tabs/option constants correct;
  retained sanitizer + both AJAX handlers present; dead menu method confirmed removed.
- **Cross-layer wiring** — every JS-bound `#bplock-*` id exists in the views; the one
  AJAX action (`bplock_get_all_pages`) has its PHP handler; no orphan selectors/handlers.
- **No native dialogs** — grep confirms zero `alert(` / `confirm(` across
  `includes/ admin/ public/ assets/`.
- **No dangling refs** — grep confirms no PHP/JS references to the deleted
  `admin/wbcom`, `wbcom-admin-setting*`, `bplock_admin_js_object`, deleted admin
  CSS/JS, or `bploc_default_locked_message`.
- **Staging** — only intended paths staged; the single "vendor" hit is the FA
  stylesheet **relocation** rename (`admin/css/vendor/` → `public/css/vendor/`), not a
  composer tooling dir. No commit/push performed.

---

## TODOs / needs human eyes (deferred — out of approved scope)

1. **Browser verification not run here** (the brief's verify contract is static; this
   site has bp-lock inactive and BuddyPress not active, so the admin page could not be
   loaded live). Before release, do the Playbook Part 13 browser pass on a site with
   BuddyPress active: render each tab, save each settings tab and confirm the
   `bplock_general_settings` row matches the old shape, click Reset/Clear/Add-Pages/
   Remove-Duplicates (confirm modal fires), resize to 390px, console + debug.log clean,
   and confirm the public login form still renders the FA icons from the new path.
2. **Feedback-notice inline `<style>`** in `admin/class-bp-lock-feedback.php`
   (lines ~162–262) is a pre-existing inline `<style>` block on the core **Plugins**
   screen (not our admin page). It predates this migration and is outside the wrapper
   scope. Move it to an enqueued stylesheet in a dedicated pass (gate F1).
3. **`bplock_save_tab_settings` AJAX handler is now dead-weight** for the new UI (forms
   post to options.php). It is kept because it is reachable + cap-guarded, but a future
   cleanup release could remove it and its JS caller is already gone. Flagged, not removed,
   to keep this PR strictly UX-scoped.
4. **`languages/bp-lock.pot`** should be regenerated before release (new strings added
   across the 8 new view/JS files). Not done here (release-time step).
5. **Build pipeline / minified assets** — the old UI shipped `.min` admin assets; the
   new `assets/css/admin.css` + `assets/js/admin.js` are unminified single files (loaded
   directly, no `.min` switch). `gruntfile.js` may need its admin-asset globs updated for
   the next build. Flagged for the release/build owner.

## Fix: Font Awesome font 404 (WRAPPER-AUDIT finding #1, HIGH) — 2026-06-05

The 6 FA font files were `git mv`'d from `public/css/fonts/` to `public/fonts/` (new
dir created). Root cause: `public/css/vendor/font-awesome.min.css` references its glyphs
via `url('../../fonts/fontawesome-webfont.*')`; from `public/css/vendor/` that resolves to
`public/fonts/`, but the migration had placed the fonts one level too deep at
`public/css/fonts/` (so `public/fonts/` did not exist and every glyph 404'd as a blank box
on the public login/register forms). No CSS and no PHP enqueue were changed — the existing
`../../fonts/` path now resolves to real files. Verified: all 5 web font formats
(eot/woff2/woff/ttf/svg) referenced by the CSS resolve to existing files under
`public/fonts/`; empty `public/css/fonts/` removed; grep confirms no code/CSS/grunt target
referenced the old `public/css/fonts/` path (only docs did). The earlier relocation note in
this log ("-> public/css/fonts/* (matches the ../fonts/ path)") was inaccurate on both the
destination and the relative path; corrected above to `public/fonts/*` with `../../fonts/`.

```
public/css/fonts/FontAwesome.otf                -> public/fonts/FontAwesome.otf
public/css/fonts/fontawesome-webfont.eot        -> public/fonts/fontawesome-webfont.eot
public/css/fonts/fontawesome-webfont.svg        -> public/fonts/fontawesome-webfont.svg
public/css/fonts/fontawesome-webfont.ttf        -> public/fonts/fontawesome-webfont.ttf
public/css/fonts/fontawesome-webfont.woff       -> public/fonts/fontawesome-webfont.woff
public/css/fonts/fontawesome-webfont.woff2      -> public/fonts/fontawesome-webfont.woff2
```
