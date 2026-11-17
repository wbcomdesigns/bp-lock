# Membership Restrictions

> **PRO** - This page requires BuddyPress Private Community Pro.

**WB Plugins > Community Pro > Membership Restrictions.** Set what logged-in members can do, one user role at a time.

## Pick a role

Choose a role in **Configure access for role**, set its rules, and click **Save Settings**. Repeat for each role. Administrators are not in the list and are never restricted. A member with several roles is stopped if any of their roles is restricted.

## Redirect Settings

Where members of this role are sent when they open a page they may not see: a page you pick, or any URL. With neither set they go to the home page.

## BuddyPress Community Access

Block this role from the Activity Stream, the Groups Directory, the Members Directory, other members' profiles, or single group pages. A blocked member is redirected as set above. Their own profile always stays open.

## Feature-Specific Restrictions

Switch off a whole feature for this role: Friends or Messages disappear for them completely, and the activity posting form is hidden. To keep a feature but limit it, use the Friendship and Messaging sections below instead.

## Group Participation Limits

Rules for public, private and hidden groups, set separately for each type:

- **Join** - block joining, or set a maximum number of groups of that type. A maximum of 0 blocks joining entirely. The limit also covers accepting invitations and requesting membership.
- **Leave** - stop members leaving groups of that type once they have joined.
- **View** - redirect members away from single groups of that type (public and private only).
- **Groups Directory** - leave groups of that type out of the groups directory (public and private only).

**Groups Creation** can stop this role creating any group, or only public, private or hidden groups, and set a maximum number of groups they can create (0 means no limit). **Member Limit** stops members of this role joining a group that already has that many members.

## Friendship Interaction Limits

Stop this role sending or receiving friend requests or removing friends, and set a maximum number of friends.

## Messaging Constraints

Stop this role starting conversations, replying, messaging several people at once, messaging people who are not their friends, or deleting threads. You can also cap how many people they can message and how many messages they can send in total, per hour, per day, per month or per year. Every limit defaults to 0, meaning unlimited.

When a rule stops a member, they see a notice explaining why. Change the wording on the [Notice Messages](notice-messages.md) tab.
