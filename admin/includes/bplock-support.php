<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
?>
<div class="bplock-adming-setting">
	<div class="bplock-tab-header"><h3><?php _e( 'Have some questions?', BPLOCK_TEXT_DOMAIN );?></h3></div>
		<div class="bplock-admin-settings-block">
		<div id="bplock-settings-tbl">
			<div class="bplock-admin-row">
				<div>
					<button class="bplock-accordion"><?php _e( 'What plugin does this plugin require?', BPLOCK_TEXT_DOMAIN );?></button>
					<div class="panel">
						<p>
							<?php _e( 'This plugin does not require any specific plugin. Although this plugin supports BuddyPress, if active.', BPLOCK_TEXT_DOMAIN );?>
						</p>
					</div>
				</div>
			</div>

			<div class="bplock-admin-row">
				<div>
					<button class="bplock-accordion"><?php _e( 'How does this plugin work?', BPLOCK_TEXT_DOMAIN );?></button>
					<div class="panel">
						<p><?php _e( 'This plugin allows the site administrator to secure some components of WordPress and BuddyPress (if active).', BPLOCK_TEXT_DOMAIN );?></p>
						<p><?php _e( 'You can lockdown WordPress Pages, any Custom Post Type and any BuddyPress Component and can have some content displayed like if you want to show any shortcode content or any simple message.', BPLOCK_TEXT_DOMAIN );?></p>
					</div>
				</div>
			</div>

			<div class="bplock-admin-row">
				<div>
					<button class="bplock-accordion"><?php _e( 'How to go for any custom development?', BPLOCK_TEXT_DOMAIN );?></button>
					<div class="panel">
						<p><?php _e( 'If you need additional help you can contact us for <a href="https://wbcomdesigns.com/contact/" target="_blank" title="Custom Development by Wbcom Designs">Custom Development</a>.', BPLOCK_TEXT_DOMAIN );?></p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>