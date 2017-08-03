<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

?>
<div class="lockbp-adming-setting">
	<div class="lockbp-tab-header">
		<h3><?php _e( 'Have some questions?', LOCKBP_PLUGIN_TEXT_DOMAIN );?></h3>
	</div>

	<div class="lockbp-admin-settings-block">
		<div id="lockbp-settings-tbl">
			<div class="lockbp-admin-row">
				<div>
					<button class="lockbp-accordion"><?php _e( 'Plugin Working?', LOCKBP_PLUGIN_TEXT_DOMAIN );?></button>
					<div class="panel">
						<p><?php _e( 'This plugin allows the site administrator to secure some components of <strong>WordPress</strong> and <strong>BuddyPress (if enabled)</strong>.', LOCKBP_PLUGIN_TEXT_DOMAIN );?></p>
						<p><?php _e( 'You can lockdown WordPress <strong>Pages</strong>, any <strong>Custom Post Type</strong> and any BuddyPress Component and can have some content displayed like if you want to show any shortcode content or any simple message.', LOCKBP_PLUGIN_TEXT_DOMAIN );?></p>
					</div>
				</div>
			</div>

			<div class="lockbp-admin-row">
				<div>
					<button class="lockbp-accordion"><?php _e( 'Any plugin dependency?', LOCKBP_PLUGIN_TEXT_DOMAIN );?></button>
					<div class="panel">
						<p><?php _e( 'This plugin <strong>does not require</strong> any specific plugin. Although this plugin supports BuddyPress.', LOCKBP_PLUGIN_TEXT_DOMAIN );?></p>
					</div>
				</div>
			</div>

			<div class="lockbp-admin-row">
				<div>
					<button class="lockbp-accordion"><?php _e( 'How to go for any custom development?', LOCKBP_PLUGIN_TEXT_DOMAIN );?></button>
					<div class="panel">
						<p><?php _e( 'If you need additional help you can contact us for <a href="https://wbcomdesigns.com/contact/" target="_blank" title="Custom Development by Wbcom Designs">Custom Development</a>.', LOCKBP_PLUGIN_TEXT_DOMAIN );?></p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>