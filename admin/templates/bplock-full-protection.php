<?php
/**
 * Private Community Full Protection Settings.
 *
 * @link       http://www.wbcomdesigns.com
 * @since      1.0.0
 *
 * @changelog  1.1.0  Added intelligent duplicate prevention for "Add All Pages"
 *                    Added "Remove Duplicates" utility button
 *                    Improved UX with loading states and success feedback
 *                    Added timestamp tracking for bulk page additions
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
$default_whitelist = "# Homepage (remove this line to force login on homepage)\n/\n\n# WordPress Login Page\nwp-login.php\n\n# BuddyPress/BuddyBoss Register Page\nregister\n\n# BuddyPress Account Activation\nactivate\n/activate/*\n\n# Password Reset Pages\nwp-login.php?action=lostpassword\nwp-login.php?action=rp\nwp-login.php?action=resetpass\n\n# Add your custom URLs below (one per line)\n# Examples:\n# /contact\n# /about-us\n# /docs/*";

$whitelist_urls = ( isset( $general_settings['bplock-whitelist-urls'] ) ) ? $general_settings['bplock-whitelist-urls'] : $default_whitelist;
?>
<div class="wbcom-tab-content">
	<form action="options.php" method="POST">
		<?php
		settings_fields( 'bplock_general_settings' );
		do_settings_sections( 'bplock_general_settings' );

		// Preserve settings from other tabs.
		$preserved_fields = array(
			'bp-components',
			'locked-urls',
			'locked_content',
			'lr-form',
			'custom_form_content',
			'logout_redirect_page',
		);

		foreach ( $preserved_fields as $field ) {
			if ( isset( $general_settings[ $field ] ) ) {
				if ( is_array( $general_settings[ $field ] ) ) {
					// Handle array fields like bp-components.
					foreach ( $general_settings[ $field ] as $value ) {
						echo '<input type="hidden" name="bplock_general_settings[' . esc_attr( $field ) . '][]" value="' . esc_attr( $value ) . '">';
					}
				} else {
					// For multiline text fields, use esc_attr to preserve line breaks.
					echo '<input type="hidden" name="bplock_general_settings[' . esc_attr( $field ) . ']" value="' . esc_attr( $general_settings[ $field ] ) . '">';
				}
			}
		}
		?>
		<div class="wrap">
			<div class="wbcom-welcome-main-wrapper">
				<div class="wbcom-admin-title-section">
					<h3><?php esc_html_e( 'Full Site Protection', 'bp-lock' ); ?></h3>
					<p class="description"><?php esc_html_e( 'Lock your entire website and specify which pages remain public. Perfect for membership sites.', 'bp-lock' ); ?></p>
				</div>
				<div class="wbcom-admin-option-wrap wbcom-admin-option-wrap-view">
					<div class='bplock-general-settings-container'>
						<div class="form-table">
							
							<!-- Enable Full Site Protection -->
							<div class="wbcom-settings-section-wrap">
								<div class="wbcom-settings-section-options-heading">
									<label for="bplock-complete-site">
										<i class="dashicons dashicons-lock" style="font-size: 20px; vertical-align: middle; margin-right: 5px; color: #d63638;"></i>
										<?php esc_html_e( 'Enable Full Site Lock', 'bp-lock' ); ?>
									</label>
									<p class="description"><?php esc_html_e( 'When enabled, visitors must login to access any page except those whitelisted below.', 'bp-lock' ); ?></p>
								</div>
								<div class="wbcom-settings-section-options">
									<label class="wb-switch">
										<input type="checkbox" id="bplock-complete-site" name="bplock_general_settings[bplock-complete-site]" <?php echo esc_attr( $lock_complete_site ); ?>>
										<span class="wb-slider wb-round"></span>
									</label>
								</div>
							</div>
							
							<!-- Whitelist URLs -->
							<div class="wbcom-settings-section-wrap" id="bplock-whitelist-section" style="<?php echo esc_attr( $lock_complete_site ? '' : 'display:none;' ); ?>">
								<div class="wbcom-settings-section-options-heading">
									<label for="bplock-whitelist-urls">
										<i class="dashicons dashicons-yes-alt" style="font-size: 20px; vertical-align: middle; margin-right: 5px; color: #00a32a;"></i>
										<?php esc_html_e( 'Public Pages (Whitelist)', 'bp-lock' ); ?>
									</label>
									<p class="description"><?php esc_html_e( 'These pages will remain accessible without login. One URL per line.', 'bp-lock' ); ?></p>
								</div>
								<div class="wbcom-settings-section-options">
									<textarea 
										id="bplock-whitelist-urls" 
										name="bplock_general_settings[bplock-whitelist-urls]" 
										rows="20" 
										cols="50" 
										style="width: 100%; max-width: 700px; font-family: 'Courier New', monospace; font-size: 13px; line-height: 1.6; padding: 15px; border: 1px solid #c3c4c7; border-radius: 4px;"><?php echo esc_textarea( $whitelist_urls ); ?></textarea>
									<p class="description" style="margin-top: 10px;">
										<button type="button" class="button" id="bplock-reset-whitelist" style="margin-right: 5px;" title="<?php esc_attr_e( 'Restore default whitelist URLs', 'bp-lock' ); ?>">
											<?php esc_html_e( 'Reset Defaults', 'bp-lock' ); ?>
										</button>
										<button type="button" class="button" id="bplock-clear-whitelist" style="margin-right: 5px;" title="<?php esc_attr_e( 'Remove all URLs (careful: locks everything!)', 'bp-lock' ); ?>">
											<?php esc_html_e( 'Clear All', 'bp-lock' ); ?>
										</button>
										<button type="button" class="button" id="bplock-add-current-pages" style="margin-right: 5px;" title="<?php esc_attr_e( 'Add all WordPress pages (skips duplicates)', 'bp-lock' ); ?>">
											<span class="dashicons dashicons-plus" style="vertical-align: text-top;"></span>
											<?php esc_html_e( 'Add All Pages', 'bp-lock' ); ?>
										</button>
										<button type="button" class="button" id="bplock-remove-duplicates" title="<?php esc_attr_e( 'Remove duplicate URLs from the list', 'bp-lock' ); ?>">
											<span class="dashicons dashicons-filter" style="vertical-align: text-top;"></span>
											<?php esc_html_e( 'Remove Duplicates', 'bp-lock' ); ?>
										</button>
									</p>
									<p class="description" style="margin-top: 8px; font-size: 12px; color: #787c82;">
										<span class="dashicons dashicons-info-outline" style="font-size: 14px; vertical-align: text-top;"></span>
										<?php esc_html_e( 'Tip: "Add All Pages" intelligently skips pages that are already in your whitelist.', 'bp-lock' ); ?>
									</p>
								</div>
							</div>

							<!-- Protection Status -->
							<div class="wbcom-settings-section-wrap" style="background: <?php echo $lock_complete_site ? '#d4f4dd' : '#f0f0f1'; ?>; padding: 15px; border-radius: 5px; margin-top: 20px;">
								<p style="margin: 0;">
									<?php if ( $lock_complete_site ) : ?>
										<i class="dashicons dashicons-shield-alt" style="color: #00a32a; font-size: 20px; vertical-align: middle;"></i>
										<strong style="color: #00a32a;"><?php esc_html_e( 'Protection Active', 'bp-lock' ); ?></strong>
									<?php else : ?>
										<i class="dashicons dashicons-shield" style="color: #787c82; font-size: 20px; vertical-align: middle;"></i>
										<strong style="color: #787c82;"><?php esc_html_e( 'Protection Inactive', 'bp-lock' ); ?></strong>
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
	
	// Add all current pages (with duplicate prevention)
	$('#bplock-add-current-pages').on('click', function(e) {
		e.preventDefault();

		var $button = $(this);
		var originalText = $button.text();

		// Show loading state
		$button.text('Loading...').prop('disabled', true);

		// Ajax call to get all pages
		$.post(ajaxurl, {
			action: 'bplock_get_all_pages',
			nonce: '<?php echo esc_js( wp_create_nonce( 'bplock_admin_nonce' ) ); ?>'
		}, function(response) {
			if (response.success && response.data) {
				var currentVal = $('#bplock-whitelist-urls').val();
				var existingUrls = [];
				var newUrls = [];
				var addedCount = 0;

				// Parse existing URLs from the textarea
				var lines = currentVal.split('\n');
				for (var i = 0; i < lines.length; i++) {
					var line = lines[i].trim();
					// Skip comments and empty lines
					if (line && !line.startsWith('#')) {
						existingUrls.push(line);
					}
				}

				// Check each page URL and add only if not already present
				for (var j = 0; j < response.data.length; j++) {
					var pageUrl = response.data[j];
					var isAlreadyAdded = false;

					// Check if this URL already exists
					for (var k = 0; k < existingUrls.length; k++) {
						if (existingUrls[k] === pageUrl || existingUrls[k].includes(pageUrl)) {
							isAlreadyAdded = true;
							break;
						}
					}

					// Add to new URLs if not already present
					if (!isAlreadyAdded) {
						newUrls.push(pageUrl);
						addedCount++;
					}
				}

				// Only append if there are new URLs to add
				if (newUrls.length > 0) {
					var timestamp = new Date().toLocaleString();
					var newContent = "\n\n# Pages added on " + timestamp + " (" + addedCount + " new)\n" + newUrls.join("\n");
					$('#bplock-whitelist-urls').val(currentVal + newContent);

					// Show success message
					$button.text('✓ Added ' + addedCount + ' new pages');
					setTimeout(function() {
						$button.text(originalText).prop('disabled', false);
					}, 2000);
				} else {
					// All pages already added
					$button.text('✓ All pages already added');
					setTimeout(function() {
						$button.text(originalText).prop('disabled', false);
					}, 2000);
				}
			} else {
				// Error occurred
				$button.text('Error loading pages');
				setTimeout(function() {
					$button.text(originalText).prop('disabled', false);
				}, 2000);
			}
		}).fail(function() {
			// Network error
			$button.text('Connection error');
			setTimeout(function() {
				$button.text(originalText).prop('disabled', false);
			}, 2000);
		});
	});

	// Remove duplicate URLs
	$('#bplock-remove-duplicates').on('click', function(e) {
		e.preventDefault();

		var $button = $(this);
		var originalText = $button.text();
		var currentVal = $('#bplock-whitelist-urls').val();
		var lines = currentVal.split('\n');
		var uniqueUrls = [];
		var comments = [];
		var seenUrls = {};
		var duplicatesFound = 0;

		// Process each line
		for (var i = 0; i < lines.length; i++) {
			var line = lines[i].trim();

			// Preserve empty lines between sections
			if (line === '' && i > 0 && i < lines.length - 1) {
				comments.push('');
				continue;
			}

			// Preserve comments
			if (line.startsWith('#') || line === '') {
				comments.push(lines[i]); // Keep original formatting for comments
			} else {
				// It's a URL - check for duplicates
				if (!seenUrls[line]) {
					seenUrls[line] = true;
					uniqueUrls.push(line);

					// Add any preceding comments
					if (comments.length > 0) {
						uniqueUrls = comments.concat(uniqueUrls);
						comments = [];
					}
				} else {
					duplicatesFound++;
				}
			}
		}

		// Add any remaining comments
		if (comments.length > 0) {
			uniqueUrls = uniqueUrls.concat(comments);
		}

		if (duplicatesFound > 0) {
			// Update textarea with deduplicated content
			$('#bplock-whitelist-urls').val(uniqueUrls.join('\n'));

			// Show success message
			$button.text('✓ Removed ' + duplicatesFound + ' duplicates');
			setTimeout(function() {
				$button.text(originalText);
			}, 2000);

			// Mark form as changed
			$('#bplock-whitelist-urls').trigger('change');
		} else {
			// No duplicates found
			$button.text('✓ No duplicates found');
			setTimeout(function() {
				$button.text(originalText);
			}, 2000);
		}
	});

	// Add a sort URLs button functionality (bonus feature)
	$('#bplock-sort-urls').on('click', function(e) {
		e.preventDefault();

		var currentVal = $('#bplock-whitelist-urls').val();
		var lines = currentVal.split('\n');
		var sections = [];
		var currentSection = { comments: [], urls: [] };

		// Parse into sections
		for (var i = 0; i < lines.length; i++) {
			var line = lines[i];

			if (line.trim().startsWith('#')) {
				// If we have URLs in current section, save it and start new
				if (currentSection.urls.length > 0) {
					sections.push(currentSection);
					currentSection = { comments: [line], urls: [] };
				} else {
					currentSection.comments.push(line);
				}
			} else if (line.trim() !== '') {
				currentSection.urls.push(line);
			} else if (currentSection.comments.length > 0 || currentSection.urls.length > 0) {
				// Empty line - save current section if it has content
				sections.push(currentSection);
				currentSection = { comments: [], urls: [] };
			}
		}

		// Don't forget the last section
		if (currentSection.comments.length > 0 || currentSection.urls.length > 0) {
			sections.push(currentSection);
		}

		// Sort URLs within each section
		var result = [];
		for (var j = 0; j < sections.length; j++) {
			if (sections[j].comments.length > 0) {
				result = result.concat(sections[j].comments);
			}
			if (sections[j].urls.length > 0) {
				sections[j].urls.sort();
				result = result.concat(sections[j].urls);
			}
			// Add empty line between sections (except last)
			if (j < sections.length - 1) {
				result.push('');
			}
		}

		$('#bplock-whitelist-urls').val(result.join('\n'));
		$(this).text('✓ Sorted');
		setTimeout(function() {
			$(this).text('Sort URLs');
		}.bind(this), 2000);
	});
});
</script>