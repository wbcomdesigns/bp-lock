# Profile Progress

> **PRO** - This page requires BuddyPress Private Community Pro.

**WB Plugins > Community Pro > Profile Progress.** Show members how complete their profile is, and optionally make them finish it before using the rest of the community.

## The progress bar

Tick **Show the progress bar** to add a completion percentage under the member's name in the profile header. Under **What Counts Toward Completion**, pick which profile field groups, and whether the profile photo and cover photo, count toward 100%.

The bar follows the member's profile visibility: someone who cannot see the profile does not see the bar either.

## Mandatory requirements

| Setting | What the member has to do |
|---|---|
| Require all mandatory fields | Fill in every profile field marked required. |
| Require a profile photo | Upload a profile photo. |
| Require a cover image | Upload a cover image. |

Each requirement has its own reminder message, shown as a notice.

While a requirement is missing, a logged-in member who opens any other community page is sent to the screen that fixes it: Edit Profile for fields, Change Profile Photo for the photo, Change Cover Image for the cover. The profile screens stay open so they can fix it. Once everything is done they see "Profile completed successfully." and can move around normally.

Site administrators are never redirected. Developers can skip the check with the `bp_force_profile_completion_skip_check` filter, or change where members are sent with `buddypress_private_community_completion_redirect`.
