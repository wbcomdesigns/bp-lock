# Installation and Requirements

Private Community for BuddyPress turns a BuddyPress site into a members-only community by requiring login before a visitor can see protected content.

## Requirements

- WordPress 5.9 or later (tested up to WordPress 7.1).
- PHP 8.1 or later. Older PHP versions cannot activate the plugin; check your host before updating from 2.3.x.
- BuddyPress installed and active. BuddyPress is a hard dependency: if it is not active, the plugin deactivates itself and shows an admin notice explaining why. BuddyBoss Platform is not supported: WordPress will not activate the plugin there.
- A logged-in administrator account (settings require the `manage_options` capability).

## Install the plugin

1. Upload the plugin folder to `/wp-content/plugins/`, or install the ZIP from the Plugins screen.
2. Activate "Wbcom Designs - Private Community for BuddyPress" from the Plugins menu.
3. On activation you are redirected to the settings screen automatically. You can return to it any time from **WB Plugins > Private Community** in the admin sidebar.

A **Settings** link is also added to the plugin's row on the Plugins screen.

## Where the settings live

The plugin registers a shared **WB Plugins** top-level menu (used by other Wbcom plugins too) and adds a **Private Community** entry under it. The settings screen is organised into these tabs:

- **Welcome** - overview and quick start.
- **Partial Protection** - lock specific components and page URLs.
- **Full Protection** - lock the whole site and whitelist public pages.
- **Protection Rules** - choose what logged-out visitors see.
- **Support** - help links.

## Multisite

The plugin can be activated per site or network-wide. Each site keeps its own settings. When BuddyPress is network active on a multisite install, a **Blogs (Sites)** component becomes available in Partial Protection.
