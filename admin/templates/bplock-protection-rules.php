<?php
/**
 * Private Community Protection Rules Settings.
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

$locked_content = (isset($general_settings['locked_content'])) ? $general_settings['locked_content'] : '';
$lr_form = (isset($general_settings['lr-form'])) ? $general_settings['lr-form'] : 'plugin_form';
$cfc_style = ('plugin_form' === $lr_form || 'page_redirect' === $lr_form) ? 'display:none;' : '';
$custom_form_content = (isset($general_settings['custom_form_content'])) ? $general_settings['custom_form_content'] : '';

$wp_pages = array();
// Memory-efficient approach: Get only ID and title, not full page objects
$cache_key = 'bplock_published_pages_rules';
$pages = wp_cache_get($cache_key);

if ($pages === false) {
	global $wpdb;
	$pages = $wpdb->get_results("SELECT ID, post_title FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' ORDER BY post_title ASC");
	wp_cache_set($cache_key, $pages, '', 3600); // Cache for 1 hour
}
foreach ($pages as $page) {
	$wp_pages[$page->ID] = $page->post_title;
}
?>
<div class="wbcom-tab-content">
	<form action="options.php" method="POST">
		<?php
		settings_fields('bplock_general_settings');
		do_settings_sections('bplock_general_settings');

		// Preserve settings from other tabs
		$preserved_fields = array(
			'bp-components',
			'locked-urls',
			'bplock-complete-site',
			'bplock-whitelist-urls'
		);

		foreach ($preserved_fields as $field) {
			if (isset($general_settings[$field])) {
				if (is_array($general_settings[$field])) {
					// Handle array fields like bp-components
					foreach ($general_settings[$field] as $value) {
						echo '<input type="hidden" name="bplock_general_settings[' . esc_attr($field) . '][]" value="' . esc_attr($value) . '">';
					}
				} else {
					// For multiline text fields, use esc_attr to preserve line breaks
					echo '<input type="hidden" name="bplock_general_settings[' . esc_attr($field) . ']" value="' . esc_attr($general_settings[$field]) . '">';
				}
			}
		}
		?>
		<div class="wrap">
			<div class="wbcom-welcome-main-wrapper">
				<div class="wbcom-admin-title-section">
					<h3><?php esc_html_e('Protection Rules', 'bp-lock'); ?></h3>
				</div>
				<div class="wbcom-admin-option-wrap wbcom-admin-option-wrap-view">
					<div class='bplock-general-settings-container'>
						<div class="form-table">
							
							<!-- Protection Action -->
							<div class="wbcom-settings-section-wrap">
								<div class="wbcom-settings-section-options-heading">
									<label for="lr-form"><?php esc_html_e('Protection Method', 'bp-lock'); ?></label>
									<p class="description"><?php esc_html_e('Choose how to handle visitors on protected pages.', 'bp-lock'); ?></p>
								</div>
								<div class="wbcom-settings-section-options">
									<div class="wbcom-settings-member-retraction">
										<label>
											<input type="radio" class="lr-form" name="bplock_general_settings[lr-form]" <?php echo ('plugin_form' === $lr_form) ? 'checked' : ''; ?> value="plugin_form" data-id="plugin_form">
											<?php esc_html_e('Show Login Form', 'bp-lock'); ?>
										</label>
										<br><br>
										<label>
											<input type="radio" class="lr-form" name="bplock_general_settings[lr-form]" <?php echo ('custom_form' === $lr_form) ? 'checked' : ''; ?> value="custom_form" data-id="custom_form">
											<?php esc_html_e('Show Custom Content', 'bp-lock'); ?>
										</label>
										<br><br>
										<label>
											<input type="radio" class="lr-form" name="bplock_general_settings[lr-form]" <?php echo ('page_redirect' === $lr_form) ? 'checked' : ''; ?> value="page_redirect" data-id="page_redirect">
											<?php esc_html_e('Redirect to Another Page', 'bp-lock'); ?>
										</label>
									</div>
								</div>
							</div>

							<!-- Custom Content/Shortcode -->
							<div class="wbcom-settings-section-wrap custom_form" style="<?php echo esc_attr($cfc_style); ?>">
								<div class="wbcom-settings-section-options-heading">
									<label for="bplock-custom-form-content"><?php esc_html_e('Custom Content', 'bp-lock'); ?></label>
									<p class="description"><?php esc_html_e('Add custom HTML or shortcodes to display instead of the login form.', 'bp-lock'); ?></p>
								</div>
								<div class="wbcom-settings-member-retraction">
									<?php
									if (empty($custom_form_content)) {
										$custom_form_content = __('<strong>Members-Only Content</strong><br>This content is exclusively available to our registered members. Please sign in to your account or create one to unlock full access to our community features, resources, and discussions.', 'bp-lock');
									}
									$custom_options = array(
										'textarea_rows' => 8,
										'textarea_name' => 'bplock_general_settings[custom_form_content]',
									);
									wp_editor($custom_form_content, 'bplock-custom-form-content', $custom_options);
									?>
									<p class="description" style="margin-top: 10px;">
										<?php esc_html_e('Examples:', 'bp-lock'); ?>
										<code>[bplock_login_form]</code>,
										<code>[wp_login_form]</code>
									</p>
								</div>
							</div>

							<!-- Redirect Page -->
							<?php
							$redirect_page_id = isset($general_settings['logout_redirect_page']) ? $general_settings['logout_redirect_page'] : '';
							$style = ('page_redirect' === $lr_form) ? '' : 'display:none;';
							?>
							<div class="wbcom-settings-section-wrap" id="logout_redirect_page" style="<?php echo esc_attr($style); ?>">
								<div class="wbcom-settings-section-options-heading">
									<label for="bplock-logout-redirect-page"><?php esc_html_e('Redirect Page', 'bp-lock'); ?></label>
									<p class="description"><?php esc_html_e('Select page to redirect visitors.', 'bp-lock'); ?></p>
								</div>
								<div class="wbcom-settings-section-options">
									<select name="bplock_general_settings[logout_redirect_page]" id="bplock-logout-redirect-page">
										<option value=""><?php esc_html_e('Select Page', 'bp-lock'); ?></option>
										<?php if (!empty($wp_pages)) : ?>
											<?php foreach ($wp_pages as $id => $page_title) : ?>
												<option value="<?php echo esc_attr($id); ?>" <?php echo ($id == $redirect_page_id) ? 'selected' : ''; ?>>
													<?php echo esc_html($page_title); ?>
												</option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</div>
							</div>

							<!-- Restriction Message -->
							<?php
							$style = ('plugin_form' === $lr_form) ? '' : 'display:none;';
							?>
							<div class="wbcom-settings-section-wrap" id="wp-bplock-locked-content-wrap-view" style="<?php echo esc_attr($style); ?>">
								<div class="wbcom-settings-section-options-heading">
									<label for="bplock-locked-content"><?php esc_html_e('Restriction Message', 'bp-lock'); ?></label>
									<p class="description"><?php esc_html_e('This message appears above the login form to explain why login is required.', 'bp-lock'); ?></p>
								</div>
								<div class="wbcom-settings-section-options">
									<?php
									$options = array(
										'textarea_rows' => 5,
										'textarea_name' => 'bplock_general_settings[locked_content]',
										'media_buttons' => false,
										'teeny' => true,
										'quicktags' => true,
									);
									if (empty($locked_content)) {
										$locked_content = apply_filters('bploc_default_locked_message', __('<strong>Members-Only Content</strong><br>This content is exclusively available to our registered members. Please sign in to your account or create one to unlock full access to our community features, resources, and discussions.', 'bp-lock'));
									}
									wp_editor($locked_content, 'bplock-locked-content', $options);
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
	// Show/hide fields based on protection action selection
	$('.lr-form').click(function() {
		var option = $(this).data('id');
		
		if (option == 'custom_form') {
			$('.custom_form').show();
			$('#wp-bplock-locked-content-wrap-view').hide();
			$('#logout_redirect_page').hide();
		} else if (option == 'page_redirect') {
			$('#logout_redirect_page').show();
			$('.custom_form').hide();
			$('#wp-bplock-locked-content-wrap-view').hide();
		} else {
			$('#wp-bplock-locked-content-wrap-view').show();
			$('.custom_form').hide();
			$('#logout_redirect_page').hide();
		}
	});
});
</script>