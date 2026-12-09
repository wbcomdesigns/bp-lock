# Frequently Asked Questions

## Do I need BuddyPress to use this plugin?

Yes. BuddyPress is required. If it is not active the plugin deactivates itself and shows a notice. BuddyBoss Platform is not supported: WordPress will not activate the plugin there.

## Can I keep some pages public while protecting others?

Yes. Use Partial Protection to protect only the components and URLs you choose, or use Full Protection with a whitelist of public pages.

## Can members still register while my site is locked?

Yes. The registration and login pages, and BuddyPress account activation pages, stay public so new members can sign up and activate. When WordPress registration ("Anyone can register") is enabled, the built-in form shows a Create an account link to the BuddyPress registration page.

## What do non-members see on protected content?

Whatever you choose in Protection Rules: the built-in login form with your message, your own custom content, or a redirect to a page you pick.

## Do logged-in users see everything?

Yes. Any logged-in user bypasses protection. The plugin does not do role-based access on its own. For per-role rules, combine it with a membership plugin using the `bplock_is_page_protected` filter.

## How do wildcards work?

`*` matches any characters. `/docs/*` matches everything under `/docs/`. Matching is case-insensitive. Wildcards work in both the Protected URLs box (partial mode) and the whitelist (full mode).

## Can I protect media files?

The plugin protects page requests, not direct file URLs. It can gate an attachment page, but protecting direct file downloads requires server-level configuration.

## Will protected content show in search or search engines?

Locked content is removed from your site's search results, feeds, XML sitemaps and REST lists for logged-out visitors, and reading a single locked page through the REST API is refused. Because logged-out visitors cannot view it, locked content is effectively hidden from search engines too. Keep key pages public if you need them indexed.

## Does it work with my theme and page builders?

It works with properly coded themes and is styled to stay readable in dark themes such as BuddyX, BuddyX Pro, and Reign. Page content built with Elementor, Divi, or the block editor is gated the same as any other page.

## Does it support multisite?

Yes. Activate per site or network-wide. Each site keeps its own settings. When BuddyPress is network active, a Blogs (Sites) component is available in Partial Protection.

## Is the plugin translated?

It loads any language pack from translate.wordpress.org for the text domain `lock-my-bp`, and ships a POT file for your own translations. Since 2.4.2 those language packs load; before 2.4.2 the plugin used a different text domain, so they were not applied.

## Where are the settings stored, and can I export them?

In a single WordPress option, `bplock_general_settings`. There are no custom tables, so a standard database or options export includes them.

## How do I temporarily turn protection off?

Turn off Full Site Lock and uncheck your Partial Protection rules, or deactivate the plugin.
