<?php
/**
 * BuddyPress Lock General Tab Setting Content.
 *
 * @link       http://www.wbcomdesigns.com
 * @since      1.0.0
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/admin/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$general_settings = get_option( 'bplock_general_settings', true );

$lock_complete_site = ( isset( $general_settings['bplock-complete-site'] ) && 'on' === $general_settings['bplock-complete-site'] ) ? 'checked' : '';

// Get saved whitelist or set defaults.
$default_whitelist = "# Homepage (remove this line to force login on homepage)\n/\n\n# WordPress Login Page\nwp-login.php\n\n# BuddyPress/BuddyBoss Register Page\nregister\n\n# Password Reset Pages\nwp-login.php?action=lostpassword\nwp-login.php?action=rp\nwp-login.php?action=resetpass\n\n# Add your custom URLs below (one per line)\n# Examples:\n# /contact\n# /about-us\n# /docs/*";

$whitelist_urls = ( isset( $general_settings['bplock-whitelist-urls'] ) ) ? $general_settings['bplock-whitelist-urls'] : $default_whitelist;

$lock_bp_components = ( isset( $general_settings['bplock-bp-components'] ) && 'on' === $general_settings['bplock-bp-components'] ) ? 'checked' : '';

$lock_wp_pages = ( isset( $general_settings['bplock-pages'] ) && 'on' === $general_settings['bplock-pages'] ) ? 'checked' : '';

$lock_cpt = ( isset( $general_settings['bplock-custom-post-types'] ) && 'on' === $general_settings['bplock-custom-post-types'] ) ? 'checked' : '';

$locked_content = ( isset( $general_settings['locked_content'] ) ) ? $general_settings['locked_content'] : '';

$lr_form = ( isset( $general_settings['lr-form'] ) ) ? $general_settings['lr-form'] : 'plugin_form';

$cfc_style = ( 'plugin_form' === $lr_form || 'page_redirect' === $lr_form ) ? 'display:none;' : '';

$custom_form_content = ( isset( $general_settings['custom_form_content'] ) ) ? $general_settings['custom_form_content'] : '';

// Memory-efficient approach: Get only ID and title, not full page objects.
$cache_key    = 'bplock_published_pages';
$bplock_pages = wp_cache_get( $cache_key );

if ( false === $bplock_pages ) {
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$bplock_pages = $wpdb->get_results( "SELECT ID, post_title FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' ORDER BY post_title ASC" );
	wp_cache_set( $cache_key, $bplock_pages, '', 3600 ); // Cache for 1 hour.
}
foreach ( $bplock_pages as $bplock_page ) {
	$wp_pages[ $bplock_page->ID ] = $bplock_page->post_title;
}
?>
<div class="wbcom-tab-content">
	<form action="options.php" method="POST">
		<?php
		settings_fields( 'bplock_general_settings' );
		do_settings_sections( 'bplock_general_settings' );
		?>
		<div class="wrap">
			<div class="wbcom-welcome-main-wrapper">
				<div class="wbcom-admin-title-section">
					<h3><?php esc_html_e( 'General Settings', 'bp-lock' ); ?></h3>
				</div>
				<div class="wbcom-admin-option-wrap wbcom-admin-option-wrap-view">
					<div class='bplock-general-settings-container'>
						<div class="form-table">
							<!-- Lock Complete Site -->
							<div class="wbcom-settings-section-wrap">
								<div class="wbcom-settings-section-options-heading">
									<label for="bplock-complete-site"><?php esc_html_e( 'Lock Complete Site', 'bp-lock' ); ?></label>
									<p class="description"><?php esc_html_e( 'Enable this option to lock the entire site for non-logged-in users.', 'bp-lock' ); ?></p>
									<p class="description"><?php esc_html_e( 'By default, these pages remain accessible: Homepage, WordPress Login page, and BuddyPress/BuddyBoss Register page.', 'bp-lock' ); ?></p>
									<p class="description" style="color: #d63638; font-weight: 500;"><?php esc_html_e( 'Note: When enabled, this will override all other lock settings below.', 'bp-lock' ); ?></p>
								</div>
								<div class="wbcom-settings-section-options">
									<label class="wb-switch">
										<input type="checkbox" id="bplock-complete-site" name="bplock_general_settings[bplock-complete-site]" <?php echo esc_attr( $lock_complete_site ); ?>>
										<span class="wb-slider wb-round"></span>
									</label>
								</div>
							</div>
							
							<!-- Whitelist URLs (only visible when Complete Site Lock is enabled) -->
							<div class="wbcom-settings-section-wrap" id="bplock-whitelist-section" style="<?php echo esc_attr( $lock_complete_site ? '' : 'display:none;' ); ?>">
								<div class="wbcom-settings-section-options-heading">
									<label for="bplock-whitelist-urls"><?php esc_html_e( 'Whitelisted URLs (Pages That Remain Accessible)', 'bp-lock' ); ?></label>
									<p class="description"><?php esc_html_e( 'Edit the list below to control which pages remain accessible when the site is locked.', 'bp-lock' ); ?></p>
									<p class="description" style="color: #2271b1;"><strong><?php esc_html_e( '💡 Tip:', 'bp-lock' ); ?></strong> <?php esc_html_e( 'Remove the homepage (/) line if you want to force login on the homepage too.', 'bp-lock' ); ?></p>
									<p class="description"><strong><?php esc_html_e( 'Format Guidelines:', 'bp-lock' ); ?></strong></p>
									<ul style="list-style: disc; margin-left: 20px;">
										<li class="description"><?php esc_html_e( 'One URL per line', 'bp-lock' ); ?></li>
										<li class="description"><?php esc_html_e( 'Lines starting with # are comments (ignored)', 'bp-lock' ); ?></li>
										<li class="description"><?php esc_html_e( 'Use * for wildcards (e.g., /docs/* for all docs pages)', 'bp-lock' ); ?></li>
										<li class="description"><?php esc_html_e( 'Supports slugs, paths, full URLs, or page IDs', 'bp-lock' ); ?></li>
									</ul>
								</div>
								<div class="wbcom-settings-section-options">
									<textarea 
										id="bplock-whitelist-urls" 
										name="bplock_general_settings[bplock-whitelist-urls]" 
										rows="20" 
										cols="50" 
										style="width: 100%; max-width: 600px; font-family: 'Courier New', monospace; font-size: 13px; line-height: 1.5;"><?php echo esc_textarea( $whitelist_urls ); ?></textarea>
									<p class="description" style="margin-top: 10px;">
										<strong><?php esc_html_e( 'Quick Actions:', 'bp-lock' ); ?></strong>
										<a href="#" id="bplock-reset-whitelist" style="margin-left: 10px;"><?php esc_html_e( 'Reset to Defaults', 'bp-lock' ); ?></a>
										<a href="#" id="bplock-clear-whitelist" style="margin-left: 10px;"><?php esc_html_e( 'Clear All', 'bp-lock' ); ?></a>
									</p>
								</div>
							</div>
							
							<hr style="margin: 20px 0; border-top: 1px solid #e5e5e5;">
							
							<!-- Lock BuddyPress Components, If BP Active -->
							<?php
							if ( defined( 'BPLOCK_IS_MULTISITE' ) && ( BPLOCK_IS_MULTISITE || ( class_exists( 'BuddyPress' ) && isset( buddypress()->buddyboss ) ) ) && defined( 'BPLOCK_IS_BP_NETWORK_ACTIVE' ) && ( BPLOCK_IS_BP_NETWORK_ACTIVE || ( class_exists( 'BuddyPress' ) && isset( buddypress()->buddyboss ) ) ) ) {
								if ( isset( buddypress()->buddyboss ) ) {
									$plugin_name = 'BuddyBoss';
								} else {
									$plugin_name = 'BuddyPress';
								}

								?>
								<div class="wbcom-settings-section-wrap">
									<div class="wbcom-settings-section-options-heading">
										<?php /* translators: %s: Plugin name (BuddyPress or BuddyBoss) */ ?>
										<label for="bplock-bp-components"><?php printf( esc_html__( 'Restrict %s Components', 'bp-lock' ), esc_html( $plugin_name ) ); ?></label>
										<?php /* translators: %s: Plugin name (BuddyPress or BuddyBoss) */ ?>
										<p class="description"><?php printf( esc_html__( 'Enable this option to restrict access to %s components for logged-out users.', 'bp-lock' ), esc_html( $plugin_name ) ); ?></p>
									</div>
									<div class="wbcom-settings-section-options">
										<label class="wb-switch">
											<input type="checkbox" id="bplock-bp-components" name="bplock_general_settings[bplock-bp-components]" <?php echo esc_attr( $lock_bp_components ); ?>>
											<span class="wb-slider wb-round"></span>
										</label>
									</div>
								</div>
								<?php
							} elseif ( ( defined( 'BPLOCK_IS_BP_ACTIVE' ) && BPLOCK_IS_BP_ACTIVE ) || ( class_exists( 'BuddyPress' ) && isset( buddypress()->buddyboss ) ) ) {
								if ( isset( buddypress()->buddyboss ) ) {
									$plugin_name = 'BuddyBoss';
								} else {
									$plugin_name = 'BuddyPress';
								}
								?>
								<div class="wbcom-settings-section-wrap">
									<div class="wbcom-settings-section-options-heading">
										<?php /* translators: %s: Plugin name (BuddyPress or BuddyBoss) */ ?>
										<label for="bplock-bp-components"><?php printf( esc_html__( 'Restrict %s Components', 'bp-lock' ), esc_html( $plugin_name ) ); ?></label>
										<?php /* translators: %s: Plugin name (BuddyPress or BuddyBoss) */ ?>
										<p class="description"><?php printf( esc_html__( 'Enable this option to restrict access to %s components for logged-out users.', 'bp-lock' ), esc_html( $plugin_name ) ); ?></p>
									</div>
									<div class="wbcom-settings-section-options">
										<label class="wb-switch">
											<input type="checkbox" id="bplock-bp-components" name="bplock_general_settings[bplock-bp-components]" <?php echo esc_attr( $lock_bp_components ); ?>>
											<span class="wb-slider wb-round"></span>
										</label>
									</div>
								</div>
							<?php } ?>

							<!-- Lock Pages -->
							<div class="wbcom-settings-section-wrap">
								<div class="wbcom-settings-section-options-heading">
									<label for="bplock-pages"><?php esc_html_e( 'Restrict WordPress Pages', 'bp-lock' ); ?></label>
									<p class="description"><?php esc_html_e( 'Enable this option to restrict access to WordPress pages for non-logged-in users.', 'bp-lock' ); ?></p>
								</div>
								<div class="wbcom-settings-section-options">
									<label class="wb-switch">
										<input type="checkbox" id="bplock-pages" name="bplock_general_settings[bplock-pages]" <?php echo esc_attr( $lock_wp_pages ); ?>>
										<span class="wb-slider wb-round"></span>
									</label>
								</div>
							</div>

							<!-- Login/Registration Form -->
							<div class="wbcom-settings-section-wrap">
								<div class="wbcom-settings-section-options-heading">
									<label for="bplock-pages"><?php esc_html_e( 'Login and Registration Form', 'bp-lock' ); ?></label>
								</div>
								<div class="wbcom-settings-section-options wbcom-settings-member-retraction">
									<div class="bplock-general-settings-section-col3">
										<input id="plugin_form" type="radio" class="lr-form" data-id="plugin_form" name="bplock_general_settings[lr-form]" value="plugin_form" <?php echo checked( 'plugin_form', $lr_form ); ?>>
										<label for="plugin_form"><?php esc_html_e( "Use Plugin's Template", 'bp-lock' ); ?></label>
									</div>
									<div class="bplock-general-settings-section-col3">
										<input id="custom_form" type="radio" class="lr-form" data-id="custom_form" name="bplock_general_settings[lr-form]" value="custom_form" <?php echo checked( 'custom_form', $lr_form ); ?>>
										<label for="custom_form"><?php esc_html_e( '3rd Party Plugin Shortcode', 'bp-lock' ); ?></label>
									</div>
									<div class="bplock-general-settings-section-col3">
										<input id="page_redirect" type="radio" class="lr-form" data-id="page_redirect" name="bplock_general_settings[lr-form]" value="page_redirect" <?php echo checked( 'page_redirect', $lr_form ); ?>>
										<label for="page_redirect"><?php esc_html_e( 'Redirect to Page', 'bp-lock' ); ?></label>
									</div>
								</div>
							</div>

							<!-- Custom Form Textarea -->
							<div class="wbcom-settings-section-wrap custom_form" style="<?php echo esc_attr( $cfc_style ); ?>">
								<div class="wbcom-settings-section-options-heading">
									<label for="bplock-txtarea"><?php esc_html_e( 'Custom Form Content', 'bp-lock' ); ?></label>
									<p class="description"><?php echo esc_html__( 'Please insert a login/registration form shortcode.', 'bp-lock' ); ?></p>
								</div>
								<div class="wbcom-settings-member-retraction wbcom-settings-section-options">
									<input type="text" id="custom_form_content" name="bplock_general_settings[custom_form_content]" value="<?php echo esc_attr( $custom_form_content ); ?>">
								</div>
							</div>
							<?php

							if ( 'page_redirect' === $lr_form ) {
								$style = '';
							} else {
								$style = 'display:none;';
							}
							?>
							<div class="wbcom-settings-section-wrap" id="logout_redirect_page" style="<?php echo esc_attr( $style ); ?>">
								<div class="wbcom-settings-section-options-heading"><label for="blogname"><?php esc_html_e( 'Select Page to Redirect', 'bp-lock' ); ?></label>
									<p class="description" id="tagline-description"><?php esc_html_e( 'Select the page to which non-logged-in users will be redirected when accessing restricted content. Note: The redirect page itself will remain accessible.', 'bp-lock' ); ?>
									</p>
								</div>
								<div class="wbcom-settings-section-options wbcom-settings-member-retraction">
									<select id="blpro-page-list" name="bplock_general_settings[logout_redirect_page]">
										<?php if ( ! empty( $wp_pages ) ) { ?>
											<?php foreach ( $wp_pages as $pgid => $wp_page ) { ?>
												<?php $selected = ( ! empty( $general_settings['logout_redirect_page'] ) && (int) $pgid === (int) $general_settings['logout_redirect_page'] ) ? 'selected' : ''; ?>
												<option value="<?php echo esc_attr( $pgid ); ?>" <?php echo esc_attr( $selected ); ?>><?php echo esc_html( $wp_page ); ?></option>
											<?php } ?>
										<?php } ?>
									</select>
								</div>
							</div>

							<!-- Display Content -->

							<?php
							if ( 'page_redirect' === $lr_form ) {
								$style = 'display:none;';
							} else {
								$style = '';
							}
							?>
							<div class="wbcom-settings-section-wrap" id="wp-bplock-locked-content-wrap-view" style="<?php echo esc_attr( $style ); ?>">
								<div class="wbcom-settings-section-options-heading">
									<label for="bplock-display-content"><?php esc_html_e( 'Custom Restriction Message', 'bp-lock' ); ?></label>
									<p class="description"><?php esc_html_e( 'The above message will be displayed on the protected pages.', 'bp-lock' ); ?></p>
								</div>
								<div class="wbcom-settings-member-retraction">
									<?php
									$options = array(
										'textarea_rows' => 5,
										'textarea_name' => 'bplock_general_settings[locked_content]',
									);
									?>
									<?php
									if ( empty( $locked_content ) ) {
										$locked_content = apply_filters( 'bploc_default_locked_message', esc_html__( 'Hey Member! Thanks for checking this page out -- however, it’s restricted to logged members only. If you’d like to access it, please login to the website.', 'bp-lock' ) );
									}
									wp_editor( $locked_content, 'bplock-locked-content', $options );
									?>
								</div>
							</div>
						</div>
						<div class="bplock-submit">
							<?php submit_button(); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</form>
</div>

<script type="text/javascript">
jQuery(document).ready(function($) {
	// Default whitelist content
	var defaultWhitelist = "# Homepage (remove this line to force login on homepage)\n/\n\n# WordPress Login Page\nwp-login.php\n\n# BuddyPress/BuddyBoss Register Page\nregister\n\n# Password Reset Pages\nwp-login.php?action=lostpassword\nwp-login.php?action=rp\nwp-login.php?action=resetpass\n\n# Add your custom URLs below (one per line)\n# Examples:\n# /contact\n# /about-us\n# /docs/*";
	
	// Show/hide whitelist URLs field based on Complete Site Lock toggle
	$('#bplock-complete-site').on('change', function() {
		if ($(this).is(':checked')) {
			$('#bplock-whitelist-section').slideDown();
			// If textarea is empty, populate with defaults
			if ($('#bplock-whitelist-urls').val().trim() === '') {
				$('#bplock-whitelist-urls').val(defaultWhitelist);
			}
		} else {
			$('#bplock-whitelist-section').slideUp();
		}
	});
	
	// Also dim other sections when complete site lock is enabled
	$('#bplock-complete-site').on('change', function() {
		if ($(this).is(':checked')) {
			$('.wbcom-settings-section-wrap').not('#bplock-whitelist-section').not(':first').css('opacity', '0.5');
		} else {
			$('.wbcom-settings-section-wrap').css('opacity', '1');
		}
	});
	
	// Reset to defaults
	$('#bplock-reset-whitelist').on('click', function(e) {
		e.preventDefault();
		if (confirm('<?php esc_html_e( 'Reset whitelist to default values?', 'bp-lock' ); ?>')) {
			$('#bplock-whitelist-urls').val(defaultWhitelist);
		}
	});
	
	// Clear all
	$('#bplock-clear-whitelist').on('click', function(e) {
		e.preventDefault();
		if (confirm('<?php esc_html_e( 'Clear all whitelisted URLs? This will lock ALL pages including homepage and login!', 'bp-lock' ); ?>')) {
			$('#bplock-whitelist-urls').val('');
		}
	});
	
	// On page load, check if complete site lock is enabled
	if ($('#bplock-complete-site').is(':checked')) {
		$('.wbcom-settings-section-wrap').not('#bplock-whitelist-section').not(':first').css('opacity', '0.5');
	}
});
</script>