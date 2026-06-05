<?php
/**
 * Welcome tab: getting-started cards.
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/includes/admin/views
 * @since      2.3.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Parent view provides $settings and $page_url.
 *
 * @var array  $settings
 * @var string $page_url
 */

$bplock_partial_url = $page_url . '&tab=partial-protection';
$bplock_full_url    = $page_url . '&tab=full-protection';
$bplock_rules_url   = $page_url . '&tab=protection-rules';

// Snapshot the current protection state for the overview card.
$bplock_complete_on = isset( $settings['bplock-complete-site'] ) && 'on' === $settings['bplock-complete-site'];
$bplock_components  = ( isset( $settings['bp-components'] ) && is_array( $settings['bp-components'] ) ) ? $settings['bp-components'] : array();
$bplock_locked_urls = ! empty( $settings['locked-urls'] ) ? trim( (string) $settings['locked-urls'] ) : '';
$bplock_has_partial = ! empty( $bplock_components ) || '' !== $bplock_locked_urls;
?>

<div class="bplock-card bplock-welcome-hero">
	<div class="bplock-card__body">
		<p class="bplock-welcome-hero__lead"><?php esc_html_e( 'Create a private community by controlling access to your content. Protect specific pages and BuddyPress components, or lock your entire site for logged-out visitors.', 'bp-lock' ); ?></p>
	</div>
</div>

<div class="bplock-card">
	<div class="bplock-card__head">
		<p class="bplock-card__title"><?php esc_html_e( 'Protection Status', 'bp-lock' ); ?></p>
		<p class="bplock-card__desc"><?php esc_html_e( 'What is currently active on your site.', 'bp-lock' ); ?></p>
	</div>
	<div class="bplock-card__body">
		<?php if ( $bplock_complete_on ) : ?>
			<p class="bplock-status bplock-status--on">
				<span class="dashicons dashicons-shield-alt" aria-hidden="true"></span>
				<?php esc_html_e( 'Full Site Protection is active — visitors must log in to access any page except your whitelist.', 'bp-lock' ); ?>
			</p>
		<?php elseif ( $bplock_has_partial ) : ?>
			<p class="bplock-status bplock-status--on">
				<span class="dashicons dashicons-shield" aria-hidden="true"></span>
				<?php esc_html_e( 'Partial Protection is active — specific components and pages require login.', 'bp-lock' ); ?>
			</p>
		<?php else : ?>
			<p class="bplock-status bplock-status--off">
				<span class="dashicons dashicons-unlock" aria-hidden="true"></span>
				<?php esc_html_e( 'No protection is active yet. Your whole site is currently public.', 'bp-lock' ); ?>
				<a href="<?php echo esc_url( $bplock_partial_url ); ?>" class="bplock-inline-hint"><?php esc_html_e( 'Set it up', 'bp-lock' ); ?></a>
			</p>
		<?php endif; ?>
	</div>
</div>

<div class="bplock-card">
	<div class="bplock-card__head">
		<p class="bplock-card__title"><?php esc_html_e( 'Choose How to Protect', 'bp-lock' ); ?></p>
	</div>
	<div class="bplock-card__body">
		<div class="bplock-choice-grid">
			<a href="<?php echo esc_url( $bplock_partial_url ); ?>" class="bplock-choice">
				<span class="bplock-choice__icon" aria-hidden="true"><span class="dashicons dashicons-unlock"></span></span>
				<span class="bplock-choice__title"><?php esc_html_e( 'Partial Protection', 'bp-lock' ); ?></span>
				<span class="bplock-choice__desc"><?php esc_html_e( 'Lock specific BuddyPress components and individual pages, keeping the rest of your site public.', 'bp-lock' ); ?></span>
			</a>
			<a href="<?php echo esc_url( $bplock_full_url ); ?>" class="bplock-choice">
				<span class="bplock-choice__icon" aria-hidden="true"><span class="dashicons dashicons-lock"></span></span>
				<span class="bplock-choice__title"><?php esc_html_e( 'Full Protection', 'bp-lock' ); ?></span>
				<span class="bplock-choice__desc"><?php esc_html_e( 'Lock the entire site with one toggle and whitelist the pages that stay public. Best for membership sites.', 'bp-lock' ); ?></span>
			</a>
			<a href="<?php echo esc_url( $bplock_rules_url ); ?>" class="bplock-choice">
				<span class="bplock-choice__icon" aria-hidden="true"><span class="dashicons dashicons-admin-settings"></span></span>
				<span class="bplock-choice__title"><?php esc_html_e( 'Protection Rules', 'bp-lock' ); ?></span>
				<span class="bplock-choice__desc"><?php esc_html_e( 'Decide what visitors see on a protected page: a login form, custom content, or a redirect.', 'bp-lock' ); ?></span>
			</a>
		</div>
	</div>
</div>

<div class="bplock-card">
	<div class="bplock-card__head">
		<p class="bplock-card__title"><?php esc_html_e( 'Get Help', 'bp-lock' ); ?></p>
	</div>
	<div class="bplock-card__body">
		<div class="bplock-resource-grid">
			<div class="bplock-resource">
				<h3><span class="dashicons dashicons-book" aria-hidden="true"></span><?php esc_html_e( 'Documentation', 'bp-lock' ); ?></h3>
				<p><?php esc_html_e( 'Step-by-step guides to configure and customize your private community settings.', 'bp-lock' ); ?></p>
				<a href="https://docs.wbcomdesigns.com/doc_category/buddypress-lock/" class="bplock-btn bplock-btn-secondary" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View Documentation', 'bp-lock' ); ?></a>
			</div>
			<div class="bplock-resource">
				<h3><span class="dashicons dashicons-sos" aria-hidden="true"></span><?php esc_html_e( 'Support Center', 'bp-lock' ); ?></h3>
				<p><?php esc_html_e( 'Get help from our support team whenever you need assistance.', 'bp-lock' ); ?></p>
				<a href="https://wbcomdesigns.com/support/" class="bplock-btn bplock-btn-secondary" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Get Support', 'bp-lock' ); ?></a>
			</div>
			<div class="bplock-resource">
				<h3><span class="dashicons dashicons-admin-comments" aria-hidden="true"></span><?php esc_html_e( 'Feedback', 'bp-lock' ); ?></h3>
				<p><?php esc_html_e( 'Help us improve by sharing your experience and suggestions.', 'bp-lock' ); ?></p>
				<a href="https://wbcomdesigns.com/submit-review/" class="bplock-btn bplock-btn-secondary" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Share Feedback', 'bp-lock' ); ?></a>
			</div>
		</div>
	</div>
</div>
