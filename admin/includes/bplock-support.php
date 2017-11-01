<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
?>
<div class="bplock-adming-setting">
	<div class="bplock-tab-header"><h3><?php _e( 'Have some questions?', BPLOCK_TEXT_DOMAIN );?></h3></div>
		<div class="bplock-admin-settings-block">
		<div id="bplock-settings-tbl">
			<div class="bplock-admin-row">
				<div>
					<button class="bplock-accordion"><?php _e( 'Is this plugin requires another plugin?', BPLOCK_TEXT_DOMAIN );?></button>
					<div class="panel">
						<p>
							<?php _e( 'This plugin does not require any specific plugin. Although this plugin supports BuddyPress, if active.', BPLOCK_TEXT_DOMAIN );?>
						</p>
					</div>
				</div>
			</div>

			<div class="bplock-admin-row">
				<div>
					<button class="bplock-accordion"><?php _e( 'What does this plugin work?', BPLOCK_TEXT_DOMAIN );?></button>
					<div class="panel">
						<p><?php _e( 'This plugin allows the site administrator to secure components of BuddyPress (if active), WordPress pages, custom post types from non-logged in users.', BPLOCK_TEXT_DOMAIN );?></p>
						<p><?php _e( 'You can lockdown WordPress Pages, any Custom Post Type and any BuddyPress Component and can have some content displayed like if you want to show any shortcode content or any simple message.', BPLOCK_TEXT_DOMAIN );?></p>
					</div>
				</div>
			</div>

			<div class="bplock-admin-row">
				<div>
					<button class="bplock-accordion"><?php _e( 'Why BuddyPress Components setting tab, Custom Post Type setting tab and Page setting tab not displayed in plugin settings after plugin activate?', BPLOCK_TEXT_DOMAIN );?></button>
					<div class="panel">
						<p><?php _e( 'These setting tabs will be displayed after enable Lock option in general tab in plugin setting page.', BPLOCK_TEXT_DOMAIN );?></p>
					</div>
				</div>
			</div>

			<div class="bplock-admin-row">
				<div>
					<button class="bplock-accordion"><?php _e( 'If user locked BuddyPress \'groups\' component, what will be happen?', BPLOCK_TEXT_DOMAIN );?></button>
					<div class="panel">
						<p><?php _e( 'If the user will lock BuddyPress \'groups\' component, then groups page will not display groups list and restrict access on the single group page too and show content which will be set by admin in Locked Content.', BPLOCK_TEXT_DOMAIN );?></p>
					</div>
				</div>
			</div>

			<div class="bplock-admin-row">
				<div>
					<button class="bplock-accordion"><?php _e( 'If user locked BuddyPress \'members\' component, what will be happen?', BPLOCK_TEXT_DOMAIN );?></button>
					<div class="panel">
						<p><?php _e( 'If the user will lock BuddyPress \'members\' component, then groups page will not display members list and restrict access on the single member page too and show content which will be set by admin in \'Locked Content\'.', BPLOCK_TEXT_DOMAIN );?></p>
					</div>
				</div>
			</div>

			<div class="bplock-admin-row">
				<div>
					<button class="bplock-accordion"><?php _e( 'In any archive page locked page content will display or not?', BPLOCK_TEXT_DOMAIN );?></button>
					<div class="panel">
						<p>
							<?php _e( 'No, archive page will not be displayed any content of the locked page.', BPLOCK_TEXT_DOMAIN );?>
						</p>
					</div>
				</div>
			</div>

			<div class="bplock-admin-row">
				<div>
					<button class="bplock-accordion"><?php _e( 'Can we access single page of locked custom post type?', BPLOCK_TEXT_DOMAIN );?></button>
					<div class="panel">
						<p>
							<?php _e( 'We can\'t access single page of locked custom post type.', BPLOCK_TEXT_DOMAIN );?>
						</p>
					</div>
				</div>
			</div>

			<div class="bplock-admin-row">
				<div>
					<button class="bplock-accordion"><?php _e( 'When we search anything related to locked component and page, it\'s content will be displayed or not?', BPLOCK_TEXT_DOMAIN );?></button>
					<div class="panel">
						<p>
							<?php _e( 'No, anything will not be displayed in search content if related page or component already blocked', BPLOCK_TEXT_DOMAIN );?>
						</p>
					</div>
				</div>
			</div>

			<div class="bplock-admin-row">
				<div>
					<button class="bplock-accordion"><?php _e( 'How to contact support?', BPLOCK_TEXT_DOMAIN );?></button>
					<div class="panel">
						<p><?php _e( 'Please submit details at ', BPLOCK_TEXT_DOMAIN ); ?><a href="http://wbcomdesigns.com/contact" rel="nofollow" target="_blank"><?php _e( 'Wbcom Designs', BPLOCK_TEXT_DOMAIN ); ?></a> <?php _e( 'for any query related to the plugin and BuddyPress. ', BPLOCK_TEXT_DOMAIN ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
