<?php
/**
 * Private Community Full Protection Settings.
 *
 * @link       http://www.wbcomdesigns.com
 * @since      1.0.0
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/admin/includes
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

$general_settings = get_option('bplock_general_settings', true);

$lock_complete_site = (isset($general_settings['bplock-complete-site']) && 'on' == $general_settings['bplock-complete-site']) ? 'checked' : '';

// Get saved whitelist or set defaults
$default_whitelist = "# Homepage (remove this line to force login on homepage)\n/\n\n# WordPress Login Page\nwp-login.php\n\n# BuddyPress/BuddyBoss Register Page\nregister\n\n# Password Reset Pages\nwp-login.php?action=lostpassword\nwp-login.php?action=rp\nwp-login.php?action=resetpass\n\n# Add your custom URLs below (one per line)\n# Examples:\n# /contact\n# /about-us\n# /docs/*";

$whitelist_urls = (isset($general_settings['bplock-whitelist-urls'])) ? $general_settings['bplock-whitelist-urls'] : $default_whitelist;
?>
<div class="wbcom-tab-content">
	<form action="options.php" method="POST">
		<?php
		settings_fields('bplock_general_settings');
		do_settings_sections('bplock_general_settings');
		?>
		<div class="wrap">
			<div class="wbcom-welcome-main-wrapper">
				<div class="wbcom-admin-title-section">
					<h3><?php esc_html_e('Full Site Protection', 'bp-lock'); ?></h3>
					<p class="description"><?php esc_html_e('Lock your entire website and specify which pages remain public. Perfect for membership sites.', 'bp-lock'); ?></p>
				</div>
				<div class="wbcom-admin-option-wrap wbcom-admin-option-wrap-view">
					<div class='bplock-general-settings-container'>
						<div class="form-table">
							
							<!-- Enable Full Site Protection -->
							<div class="wbcom-settings-section-wrap">
								<div class="wbcom-settings-section-options-heading">
									<label for="bplock-complete-site">
										<i class="dashicons dashicons-lock" style="font-size: 20px; vertical-align: middle; margin-right: 5px; color: #d63638;"></i>
										<?php esc_html_e('Enable Full Site Lock', 'bp-lock'); ?>
									</label>
									<p class="description"><?php esc_html_e('When enabled, visitors must login to access any page except those whitelisted below.', 'bp-lock'); ?></p>
								</div>
								<div class="wbcom-settings-section-options">
									<label class="wb-switch">
										<input type="checkbox" id="bplock-complete-site" name="bplock_general_settings[bplock-complete-site]" <?php echo esc_attr($lock_complete_site); ?>>
										<span class="wb-slider wb-round"></span>
									</label>
								</div>
							</div>
							
							<!-- Whitelist URLs -->
							<div class="wbcom-settings-section-wrap" id="bplock-whitelist-section" style="<?php echo $lock_complete_site ? '' : 'display:none;'; ?>">
								<div class="wbcom-settings-section-options-heading">
									<label for="bplock-whitelist-urls">
										<i class="dashicons dashicons-yes-alt" style="font-size: 20px; vertical-align: middle; margin-right: 5px; color: #00a32a;"></i>
										<?php esc_html_e('Public Pages (Whitelist)', 'bp-lock'); ?>
									</label>
									<p class="description"><?php esc_html_e('These pages will remain accessible without login. One URL per line.', 'bp-lock'); ?></p>
								</div>
								<div class="wbcom-settings-section-options">
									<textarea 
										id="bplock-whitelist-urls" 
										name="bplock_general_settings[bplock-whitelist-urls]" 
										rows="20" 
										cols="50" 
										style="width: 100%; max-width: 700px; font-family: 'Courier New', monospace; font-size: 13px; line-height: 1.6; padding: 15px; border: 1px solid #c3c4c7; border-radius: 4px;"><?php echo esc_textarea($whitelist_urls); ?></textarea>
									<p class="description" style="margin-top: 10px;">
										<button type="button" class="button" id="bplock-reset-whitelist" style="margin-right: 5px;">
											<?php esc_html_e('Reset Defaults', 'bp-lock'); ?>
										</button>
										<button type="button" class="button" id="bplock-clear-whitelist" style="margin-right: 5px;">
											<?php esc_html_e('Clear', 'bp-lock'); ?>
										</button>
										<button type="button" class="button" id="bplock-add-current-pages">
											<?php esc_html_e('Add All Pages', 'bp-lock'); ?>
										</button>
									</p>
								</div>
							</div>

							<!-- Protection Status -->
							<div class="wbcom-settings-section-wrap" style="background: <?php echo $lock_complete_site ? '#d4f4dd' : '#f0f0f1'; ?>; padding: 15px; border-radius: 5px; margin-top: 20px;">
								<p style="margin: 0;">
									<?php if ($lock_complete_site) : ?>
										<i class="dashicons dashicons-shield-alt" style="color: #00a32a; font-size: 20px; vertical-align: middle;"></i>
										<strong style="color: #00a32a;"><?php esc_html_e('Protection Active', 'bp-lock'); ?></strong>
									<?php else : ?>
										<i class="dashicons dashicons-shield" style="color: #787c82; font-size: 20px; vertical-align: middle;"></i>
										<strong style="color: #787c82;"><?php esc_html_e('Protection Inactive', 'bp-lock'); ?></strong>
									<?php endif; ?>
								</p>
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
	
	// Show/hide whitelist URLs field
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
	
	// Reset to defaults
	$('#bplock-reset-whitelist').on('click', function(e) {
		e.preventDefault();
		if (confirm('<?php esc_html_e('Reset whitelist to default values?', 'bp-lock'); ?>')) {
			$('#bplock-whitelist-urls').val(defaultWhitelist);
		}
	});
	
	// Clear all
	$('#bplock-clear-whitelist').on('click', function(e) {
		e.preventDefault();
		if (confirm('<?php esc_html_e('Clear all whitelisted URLs? This will lock ALL pages including homepage and login!', 'bp-lock'); ?>')) {
			$('#bplock-whitelist-urls').val('');
		}
	});
	
	// Add all current pages
	$('#bplock-add-current-pages').on('click', function(e) {
		e.preventDefault();
		// Ajax call to get all pages
		$.post(ajaxurl, {
			action: 'bplock_get_all_pages',
			nonce: '<?php echo wp_create_nonce('bplock_admin_nonce'); ?>'
		}, function(response) {
			if (response.success) {
				var currentVal = $('#bplock-whitelist-urls').val();
				var newPages = "\n\n# All Site Pages (added automatically)\n" + response.data.join("\n");
				$('#bplock-whitelist-urls').val(currentVal + newPages);
			}
		});
	});
});
</script>