# What's new in 2.4.1

2.4.1 makes the login limit on the members-only screen fairer to members who share a network, and fixes two display problems on the settings screens.

## Login limit

- **Members who mistype and then log in no longer use up the shared limit.** When a member logs in successfully, their own failed attempts are taken off the count for their network address.
- **The limit per network address is raised from 20 to 50** failed attempts in 15 minutes. The limit per username stays at 5.
- Developers can change the address limit with the `bplock_login_ip_limit` filter. Sites behind a CDN or proxy can return the visitor's real address with the `bplock_client_ip` filter. See [Visitor gate](../features/visitor-gate.md).

## Settings screen fixes

- The "No duplicates found" message from **Remove Duplicates** is readable.
- The Reset Defaults and Clear All confirmation popup has a solid background over a dimmed page.

## Install folder

- **The download now installs into the `lock-my-bp` folder**, the same folder WordPress.org uses. If you install the zip by hand over a copy in the old `bp-lock` folder, the second copy is skipped instead of stopping the site with an error: deactivate and delete the old copy afterwards.

## Retest after updating

1. Log out, open a locked page, enter a wrong password once, then log in with the right one: you reach the page.
2. Open **WB Plugins > Private Community > Full Protection**, choose **Clear All** in the whitelist toolbar, and confirm the popup is readable; choose Cancel and check the whitelist is unchanged.
