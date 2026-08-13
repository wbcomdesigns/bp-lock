# Private Community for BuddyPress - documentation

Customer-facing documentation lives in [`website/`](website/) and is the only
place guides are maintained. Nothing is published to an external docs site from
this repository.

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
