# Private Community for BuddyPress - documentation

The guides in [`website/`](website/) are this repository's copy, written and
reviewed alongside the code.

**Nothing is published or synced to an external docs site *from this
repository*.** That is deliberate: no build step, no sync tool, no upload.

That is not the same as saying no public documentation exists.
<https://docs.wbcomdesigns.com/doc_category/buddypress-lock/> is maintained
separately and is where `readme.txt` sends customers, because this repository is
**private** - every `github.com/wbcomdesigns/bp-lock/blob/...` link is a 404 for
anyone outside the team, on every branch.

So: edit the markdown here for the team, and treat the docs site as a separate
surface that a human updates. If the two drift, this repository is the one that
was reviewed with the code.

| Guide | For |
|---|---|
| [Getting started](website/getting-started/README.md) | Install, pick a mode, verify it works |
| [Settings reference](website/settings/README.md) | Every option, and exactly how URL rules match |
| [Developer guide](website/developer-guide/README.md) | Hooks, filters, templates, upgrade notes |

## Repository notes

| Document | Purpose |
|---|---|
| [`BUILD_PROCESS.md`](BUILD_PROCESS.md) | Grunt build and release packaging |
| [`../CHANGELOG.md`](../CHANGELOG.md) | Version history |
| [`../CLAUDE.md`](../CLAUDE.md) | Working notes for contributors |
| [`../audit/`](../audit/) | Manifest and audit reports |

## Removed in 2.4.0

`USER_GUIDE.md`, `DEVELOPER_GUIDE.md`, `TESTING_GUIDE.md` and
`TAB_ICONS_IMPLEMENTATION.md` were written in August 2025 for the tab-based
admin that 2.3.0 replaced. They described screens that no longer exist, so they
were removed rather than left to mislead. Their accurate content lives in the
three guides above.
