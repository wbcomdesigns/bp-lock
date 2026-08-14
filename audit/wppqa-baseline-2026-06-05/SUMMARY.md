# wppqa Baseline — bp-lock (Private Community for BuddyPress) — 2026-06-05

> **STALE — generated off branch 2.2.0, before the 2.3.0 admin rebuild and the 2.4.0 security work.**
> This file still describes `admin/wbcom/`, the nav-tab templates, five native `confirm()` calls
> and the `bploc_default_locked_message` typo. All of those were removed. Treat every claim here
> as historical until `/wp-plugin-onboard --refresh` regenerates it.
> Current inventory: [`audit/manifest.json`](manifest.json) (verified 2026-08-14).


Branch: `2.2.0` · Version: 2.2.0 · Run before manifest generation (hard rule #6).

## Per-check pass/fail

| Check | Passed | Failed | Skipped | Verdict |
|---|---|---|---|---|
| `wppqa_check_plugin_dev_rules` | 5 | 4 | 0 | 4 high findings (1 real confirm, 3 nonce-no-cap — see triage) |
| `wppqa_check_rest_js_contract` | 0 | 0 | 1 | Skipped — plugin registers no REST routes. N/A. |
| `wppqa_check_wiring_completeness` | 0 | 0 | 1 | Skipped — no `templates/`-dir read pattern the heuristic recognizes. Settings ARE read (see manifest); not a real gap. |

**Release-readiness gate:** `failed > 0` on plugin-dev-rules → NOT release-ready until the confirm() usages are migrated to a modal and the nopriv triage is confirmed.

## Findings — plugin-dev-rules (4)

### REAL
1. **[high] Browser `confirm()` used** — `admin/js/bp-lock-admin-ajax.js:167` (unsaved-changes tab-switch warning).
   Rule 10 bans native `confirm()`. Migrate to a modal.
   **Manifest note:** wppqa scans `.js` only and missed 4 MORE inline-script `confirm()` calls:
   - `admin/includes/bplock-general-settings.php:302` (reset whitelist)
   - `admin/includes/bplock-general-settings.php:310` (clear all whitelist)
   - `admin/templates/bplock-full-protection.php:171` (reset whitelist)
   - `admin/templates/bplock-full-protection.php:179` (clear all whitelist)
   True total = **5 confirm() sites** (see `static_analysis.confirm_usage`).

### TRIAGE (pre-classified per task instruction — wppqa flags nopriv endpoints as false 'nonce-no-cap')
2. **[high] nonce-no-cap** — `public/class-bp-lock-public.php:843` (`bplock_login`).
   **FALSE POSITIVE.** This is a `wp_ajax_nopriv_` (public, logged-out) login endpoint. A capability check is architecturally wrong here — the whole point is to authenticate anonymous visitors. It is nonce-protected (`bp_lock_nonce`) and rate-limited (5/15min). No action.
3. **[high] nonce-no-cap** — `public/class-bp-lock-public.php:952` (`bplock_register`).
   **FALSE POSITIVE.** `wp_ajax_nopriv_` registration endpoint, gated on `users_can_register`, nonce-protected. Public by design. No action.
4. **[high] nonce-no-cap** — `admin/wbcom/wbcom-admin-settings.php:44` (`wbcom_addons_cards`).
   **MINOR / wrapper boilerplate.** Logged-in `wp_ajax_` handler that only echoes back a sanitized string passed in the request (no DB write, no privileged op). Nonce-verified. Low impact; an explicit `current_user_can('manage_options')` would still be the correct hardening. Inherited from the OLD shared Wbcom wrapper.

## Net real issues to act on (not in scope for this onboarding)
- 5x native `confirm()` → modal migration (Rule 10).
- Optional: add cap check to `wbcom_addons_cards` and `bplock_get_all_pages`.
