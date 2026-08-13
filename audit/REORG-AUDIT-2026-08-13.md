# bp-lock — Usability + Dead-Code + Reorganization Audit

_Generated 2026-08-13 · branch `2.3.1` · version 2.3.1 · ux-audit: 1 block / 18 advisory_

> Scope: usability of admin + front lock UX, duplicate logic, dead/legacy code, and a concrete reorg plan.  
> §0 rendered-surface: **partial** — plugin currently **inactive** on wbcom-free.local; Playwright hit HTTP 403 on admin. Findings below are from live source + option inventory. Re-run screens after activate.

---

## Executive verdict

The **card-panel admin (2.3.0)** is the right UI direction, but the plugin still carries a **WordPress Plugin Boilerplate skeleton + pre-2.0 globals/options layer** under it. Protection logic is concentrated in one **1,410-line** public class with **duplicated URL matchers**. Admin IA forces a 3-tab mental model (Partial / Full / Rules) for what is really **one mode + one gate**. Reorg should be **IA collapse + public-class split + legacy purge**, not another visual reskin.

---

## 1. Current shape (what actually runs)

```
bp-lock.php                          bootstrap + BP gate
includes/class-bp-lock.php           orchestrator (WPPB)
includes/class-bp-lock-loader.php    hook registry
includes/class-bp-lock-i18n.php      textdomain
includes/class-bp-lock-globals.php   LEGACY global $bplock + one-time migrations
includes/class-bp-lock-activator.php EMPTY
includes/class-bp-lock-deactivator.php EMPTY
includes/admin/class-bp-lock-admin-panel.php   REAL admin UI (2.3.0+)
includes/admin/views/*               8 views (welcome…discover)
admin/class-bp-lock-admin.php        sanitize + 1 AJAX only (shell of old admin)
admin/class-bp-lock-feedback.php     WP.org review nag (inline <style> block)
public/class-bp-lock-public.php      ALL front logic (1,410 LOC)
public/templates/*                   lock gate templates
assets/{css,js}/admin.*              card-panel
public/{css,js}/*                    front + Font Awesome (1MB fonts/)
```

**Live admin surface:** `WB Plugins → Private Community` · tabs: Welcome · Partial · Full · Protection Rules · Support · Discover.

**Live front surface:** template swap (`template_include` / `bp_located_template`) + REST/feed/sitemap guards (2.3.1) + login/register AJAX + search exclusion.

---

## 2. Usability findings (admin IA)

| # | Severity | Finding | Why it hurts |
|---|---|---|---|
| U1 | **High** | Three settings tabs for one decision tree | User must visit Partial **and** Full **and** Rules. Full overrides Partial (mentioned only in a tip). Status on Welcome does not explain *what* is locked. |
| U2 | **High** | Mode conflict is silent | Enabling Full while Partial still has components/URLs saved looks “active” in Partial UI but is ignored at runtime. No disable/warning UI. |
| U3 | **Medium** | “Protection Rules” is misnamed | It is the **gate** (login form / custom / redirect), not rules. Users expect URL/component rules here. |
| U4 | **Medium** | Free-text URL lists as primary UX | Locked URLs + whitelist are raw textareas. Easy to typo; no page picker for Partial (Full has “Add All Pages” AJAX only). |
| U5 | **Medium** | Welcome duplicates Support | Docs / Support / Feedback cards appear on Welcome **and** Support. Discover is a third promo surface. |
| U6 | **Medium** | Defaults seed confusion | `bp-components` standalone option still holds `members/groups/activity` from `bplock-default-set`, while UI reads `bplock_general_settings[bp-components]`. Fresh installs can look “unlocked” in UI while legacy option still exists. |
| U7 | **Low** | Dashicons everywhere | ux-foundation prefers Lucide. Advisory only; consistent but outdated. |
| U8 | **Low** | Multi-tab save mental load | Sentinel `bplock_tab_rendered_keys` works, but users must Save on each settings tab. One form would remove that class of bugs. |

### Recommended admin IA (target)

```
Private Community
├── Overview          (status + mode switch: Off | Partial | Full)
├── What to lock      (components + locked URLs)     [disabled when Full]
├── Public exceptions (whitelist)                    [shown when Full]
├── Visitor experience (gate: form / custom / redirect + message)
└── Help              (Support FAQ + docs; Discover optional footer)
```

One save. Mode radio at top. Partial fields disabled (not hidden without explanation) when Full is on.

---

## 3. Usability findings (front / visitor)

| # | Severity | Finding |
|---|---|---|
| F1 | Medium | Lock card + Font Awesome stack (~1MB fonts) for ~6 icons |
| F2 | Medium | Whitelist matcher uses loose `strpos` (substring); locked-URL matcher uses path-boundary logic — **behavior differs** between allow/deny lists → support tickets |
| F3 | Low | Register tab depends on `users_can_register`; no admin hint when registration is off |
| F4 | Low | Front CSS has `outline: none` without focus-visible replacement (a11y) |

---

## 4. Duplicate code

| Dup | Where | Action |
|---|---|---|
| **URL pattern matcher** | `bplock_is_whitelisted_page()` (~150 LOC) vs locked-URL loop in `bplock_lock_pages()` (~80 LOC) — both do comment-skip, wildcard→regex, path trim | Extract `Bp_Lock_Url_Matcher::matches( $pattern, $request )` used by both; **one** matching semantics |
| **Settings merge / checkbox clear** | `Bp_Lock_Admin_Panel::sanitize_settings()` + `Bp_Lock_Admin::bplock_sanitize_settings()` | Fold into one sanitizer class; drop dual instantiation |
| **Default locked message** | Hardcoded in Protection Rules view + locked template paths | Single helper / filter |
| **Page ID→URL listing** | AJAX `bplock_get_all_pages` + Protection Rules page select + search-exclusion page-by-path queries | Shared `Bp_Lock_Pages` helper |
| **Welcome vs Support resource cards** | Nearly same three CTAs | One partial |

---

## 5. Dead / legacy / zombie code

### Safe to remove or collapse soon

| Item | Evidence | Notes |
|---|---|---|
| `Bp_Lock_Activator` / `Deactivator` | Empty `activate()` / `deactivate()` | Keep hooks or delete both + register_activation_hook |
| Most of `Bp_Lock_Globals` | Reads **never-written** keys: `lock_bp_components`, `lock_wp_pages`, `lock_cpt`, `locked_cpts`, `locked_pages`, `locked_bp_components`, `lr_form` (UI writes `lr-form`, `bp-components`, …) | Only real consumer: `$bplock->locked_content_template`. Replace with constant/filter helper |
| Standalone option `custom-post-types` | CPT feature removed; globals even **writes pages into this key** (bug at globals.php:242) | Delete option on upgrade; stop writing |
| Checkbox keys `bplock-bp-components`, `bplock-pages`, `bplock-custom-post-types` in sanitizer | No view posts them anymore | Keep read-compat one release, then drop |
| Legacy page-ID path in `bplock_lock_pages` / search | UI migrated to `locked-urls`; migration runs in Partial view | Finish one-shot migration → delete runtime fallback |
| Standalone `bp-components` option | Still seeded; runtime prefers `bplock_general_settings[bp-components]` | Migrate once → delete |
| `admin/class-bp-lock-admin.php` as separate class | Only sanitize + AJAX | Move into `includes/admin/` and delete `admin/` (keep feedback elsewhere or retire) |
| `docs/TAB_ICONS_IMPLEMENTATION.md` | Documents **deleted** nav-tab admin | Delete or archive |
| Stale `audit/manifest.json` | Still describes `admin/wbcom/`, old tabs, old AJAX | Refresh via onboard |
| Stale `CLAUDE.md` “Known issues” / “Admin wrapper: OLD” | Fixed in 2.3.0 | Rewrite |

### Bug to fix during purge

`includes/class-bp-lock-globals.php:242` — `update_option( 'custom-post-types', $locked_pages )` should have been `bplock-pages`. Harmless after CPT removal but proves globals migration is untrusted.

### Keep (not dead)

| Item | Why |
|---|---|
| REST / feed / sitemap guards | Real 2.3.1 security surface |
| Discover tab | Product choice (promo); optional to demote under Help |
| Feedback class | Still ships; needs F1 fix (inline `<style>`) or retire for free.org plugins that already use hub |

### Asset dead weight

| Asset | Size | Note |
|---|---|---|
| `public/fonts/` (FA webfonts) | **~1.0 MB** | Only a handful of `fa fa-*` icons in login/register | Replace with inline SVG / Lucide subset |
| `public/css/vendor/font-awesome.min.css` | 31 KB | Goes with fonts |

---

## 6. Structural problems (why reorg is needed)

1. **God class:** `Bp_Lock_Public` owns enqueue, whitelist, URL lock, BP lock, search exclusion, REST, feeds, login, register, templates (~1.4k LOC).
2. **Split-brain admin:** Panel (UI) + Admin (sanitize/AJAX) + Feedback + empty Activator — four admin-ish files for one product.
3. **Option spaghetti:** One serialized option + 4 standalone options + migration flags; UI writes A, runtime sometimes reads B.
4. **WPPB boilerplate tax:** Loader + I18n + Activator + Deactivator + index.php stubs add indirection without value for a small plugin.
5. **Matching inconsistency:** Allow-list vs deny-list algorithms diverge (substring vs boundary) — product bug, not just style.

---

## 7. Target architecture (reorg)

```
bp-lock.php
includes/
  Plugin.php                 # bootstrap, hooks (replace Bp_Lock + Loader)
  Settings.php               # get/update/sanitize single option + migrations
  Protection/
    Engine.php               # should_protect( $context ): bool
    Url_Matcher.php          # one matcher for whitelist + locked URLs
    Rest_Guard.php
    Feed_Sitemap_Guard.php
    Search_Filter.php
  Auth/
    Login_Ajax.php
    Register_Ajax.php
  Admin/
    Panel.php                # menu, enqueue, render
    Ajax_Pages.php
    views/                   # Overview, Lock, Exceptions, Gate, Help
  Front/
    Assets.php
    Templates.php
assets/
  css/admin.css
  css/public.css             # no Font Awesome
  js/admin.js
  js/public.js
```

**Data contract (keep for one major, then simplify):**

```
bplock_general_settings = {
  mode: 'off' | 'partial' | 'full',          // replaces bplock-complete-site boolean + inferred partial
  bp_components: [],
  locked_urls: '',
  whitelist_urls: '',
  gate: 'plugin_form' | 'custom_form' | 'page_redirect',
  custom_form_content, locked_content, logout_redirect_page
}
```

Migrate old keys on `admin_init` once; delete standalone `bp-components`, `bplock-pages`, `custom-post-types`.

---

## 8. Phased cleanup playbook

### Phase A — Hygiene (low risk, 1 PR)
- [ ] Fix globals.php:242 bug or delete the whole migration block if flag already `copied` on all installs
- [ ] Move sanitize + AJAX into `Admin_Panel` / `Admin/Ajax`; delete hollow `Bp_Lock_Admin` shell
- [ ] Delete empty Activator/Deactivator **or** document why kept
- [ ] Fix feedback inline `<style>` (F1 block) → enqueue CSS
- [ ] Refresh `manifest.json` + `CLAUDE.md`; delete `docs/TAB_ICONS_IMPLEMENTATION.md`
- [ ] Add `CHANGELOG.md` 2.3.1 section; bump `package.json`

### Phase B — Dedup protection (medium risk, 1 PR)
- [ ] Extract `Url_Matcher` with **boundary** semantics for both lists
- [ ] Extract `Settings` reader (no more `get_option(..., true)` boolean defaults)
- [ ] Collapse `$bplock` global to template-path helper
- [ ] One-shot migrate `bp-components` + `bplock-pages` → serialized option; drop runtime fallbacks

### Phase C — Admin IA (UX, 1–2 PRs)
- [ ] Collapse to Overview + Lock + Exceptions + Gate (+ Help)
- [ ] Mode radio; disable Partial fields when Full
- [ ] Page picker for locked URLs (reuse AJAX)
- [ ] Demote Discover / merge Welcome+Support help cards

### Phase D — Front polish
- [ ] Drop Font Awesome; SVG icons
- [ ] Focus-visible rings; logical CSS properties
- [ ] §0 screenshots: Welcome / Lock / Full / Gate / locked Members / locked page @ 1440 + 390, light + BuddyX dark

### Phase E — Optional skeleton slim
- [ ] Replace WPPB Loader with direct `add_action` in `Plugin.php` (or keep Loader if CI/tests depend on it)

---

## 9. Screen index (§0)

| Screen | Route | Status |
|---|---|---|
| Hub | `admin.php?page=wbcomplugins` | pending (plugin inactive / 403) |
| Welcome | `?page=bp-lock&tab=welcome` | pending |
| Partial | `?page=bp-lock&tab=partial-protection` | pending |
| Full | `?page=bp-lock&tab=full-protection` | pending |
| Rules | `?page=bp-lock&tab=protection-rules` | pending |
| Support | `?page=bp-lock&tab=support` | pending |
| Discover | `?page=bp-lock&tab=discover` | pending |
| Locked page (anon) | any locked URL | pending |
| Locked BP Members (anon) | `/members/` | pending |
| Login form gate | locked template | pending |

---

## 10. ux-audit snapshot (2026-08-13)

| Severity | Count | Top items |
|---|---|---|
| block | 1 | Feedback inline `<style>` |
| advisory | 18 | Dashicons ×10, outline:none ×3, RTL physical margins ×5 |

---

## 11. What not to do

- Do not reskin admin again without collapsing the three settings tabs.
- Do not add more free-text URL features until matchers are unified.
- Do not keep writing standalone options — they are the root of “UI says X, site does Y”.
- Do not treat stale `audit/manifest.json` / CLAUDE “known issues” as truth without refresh.
