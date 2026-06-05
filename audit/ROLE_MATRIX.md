# Role Matrix — bp-lock

Legend: C=Create R=Read U=Update D=Delete · "-"=no access.

| Feature | Admin | Editor | Author | Subscriber | Logged-out |
|---|---|---|---|---|---|
| Plugin settings pages (read/save) | RU | - | - | - | - |
| Save tab settings (AJAX) | U | - | - | - | - |
| Get all pages (AJAX) | R | R* | R* | R* | - |
| Dismiss review notice | U | - | - | - | - |
| Front login form (AJAX nopriv) | n/a | n/a | n/a | n/a | C (authenticate) |
| Front register (AJAX nopriv) | n/a | n/a | n/a | n/a | C (if users_can_register) |
| View protected content | R | R | R | R | gated |

Only custom enforcement is `manage_options`. `bplock_get_all_pages` and `wbcom_addons_cards`
verify nonce but have NO capability check (R* = any logged-in user who has a valid nonce;
low impact — read-only / echo-only, but should be hardened with current_user_can).
The two `nopriv` endpoints are public by design (authenticate anonymous visitors).
