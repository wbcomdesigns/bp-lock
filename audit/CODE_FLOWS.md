# Code Flows — Private Community for BuddyPress (bp-lock)

> **STALE — generated off branch 2.2.0, before the 2.3.0 admin rebuild and the 2.4.0 security work.**
> This file still describes `admin/wbcom/`, the nav-tab templates, five native `confirm()` calls
> and the `bploc_default_locked_message` typo. All of those were removed. Treat every claim here
> as historical until `/wp-plugin-onboard --refresh` regenerates it.
> Current inventory: [`audit/manifest.json`](manifest.json) (verified 2026-08-14).


Version 2.2.0 · generated 2026-06-05. Derived from `manifest.json`.

## Bootstrap
```
bp-lock.php (plugins_loaded)
  └─ bplock_plugin_init() → if class_exists('Buddypress')
       └─ run_bp_lock() → new Bp_Lock() → ->run()
            ├─ load_dependencies() (loader, i18n, admin, globals, public, wbcom wrapper, feedback)
            ├─ set_locale()
            ├─ define_admin_hooks()   (admin_menu, admin_init, admin_enqueue, 2 AJAX)
            ├─ define_globals()       (global $bplock = new Bp_Lock_Globals → migrates legacy options)
            └─ define_public_hooks()  (wp_enqueue, template_include@999, bp_located_template@999,
                                       shortcode bplock_login_form, nopriv login/register, pre_get_posts)
  admin_init: bplock_requires_buddypress() self-deactivates if BP missing.
```

## FLOW 1 — Logged-out visitor hits a protected page
```
Request → template_include (999) → Bp_Lock_Public::bplock_lock_pages
  ├─ get_option('bplock_general_settings')
  ├─ if bplock-complete-site=on → bplock_lock_complete_site
  │     └─ bplock_is_whitelisted_page() (homepage/login/register/whitelist URLs/AJAX/REST-auth)
  │         → not whitelisted → bplock_apply_protection
  ├─ else partial: match locked-urls (wildcards/exact/prefix) → $protected
  │     fallback: legacy bplock-pages page-ID/slug match (cached $wpdb)
  └─ if $protected → do_action('bplock_protecting_page') → bplock_apply_protection
        bplock_apply_protection:
          filter bplock_protection_method → lr-form
          action bplock_before_apply_protection
          page_redirect → wp_safe_redirect(filter bplock_redirect_url); exit
          else → $template = $bplock->locked_content_template (filter bplock_locked_content_template)
          return filter bplock_protected_template
  Output: locked-content template OR redirect.
```
Key files: public/class-bp-lock-public.php · includes/class-bp-lock-globals.php ·
public/templates/bplock-locked-content-template.php

## FLOW 2 — Front-end login (AJAX)
```
Form (shortcode bplock_login_form or locked template)
  → POST admin-ajax action=bplock_login (nonce bp_lock_nonce)
  → wp_ajax_nopriv_bplock_login → Bp_Lock_Public::bplock_login
       verify nonce → validate username/password
       rate-limit check (bplock_is_rate_limited, 5/15min transient)
       wp_signon → on fail increment attempts + coded error message
                 → on success clear attempts
       wp_send_json_success({message (filter bplock_login_success_message), login_success})
  JS redirects on login_success=yes.
```
Register flow mirrors this: action=bplock_register → wp_create_user → auto wp_signon,
gated on users_can_register, password min 6 chars.

## FLOW 3 — Admin settings save (tab AJAX)
```
Settings page (?page=bp-lock&tab=...) → bplock_options_page_content
  → bplock_plugin_settings_tabs() + do_settings_sections($tab)
  Save: JS POST action=bplock_save_tab_settings (nonce bplock_admin_nonce)
   → bplock_save_tab_settings_ajax
        verify nonce + current_user_can('manage_options')
        load existing bplock_general_settings, merge ONLY current tab's fields
        per-field sanitize (textarea/wp_kses_post/intval/whitelist) → update_option
        wp_send_json_success
  Also: Settings-API form (options.php) path on General tab via register_setting +
        bplock_sanitize_settings.
```
Key files: admin/class-bp-lock-admin.php · admin/includes/bplock-general-settings.php ·
admin/templates/bplock-*.php

## FLOW 4 — Search exclusion
```
pre_get_posts → bplock_exclude_search
  logged-out + is_search → build $match[] of protected page IDs
  (complete-site: all published pages minus whitelisted; partial: BP component pages +
   bplock-pages + locked-urls resolved to IDs, all cached 1h)
  $query->set('post__not_in', $match)
```

## Required settings per flow
- Flow 1: `bplock-complete-site` OR `locked-urls`/`bplock-pages`; `lr-form`; `logout_redirect_page` (if redirect).
- Flow 2: `users_can_register` (register); plugin login form rendered (lr-form=plugin_form).
- Flow 4: `bplock-complete-site` or partial locks.

## Dependencies
BuddyPress (hard) · BuddyBoss (detected) · reCAPTCHA for BuddyPress (soft).
