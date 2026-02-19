<?php
/**
 * This file is used for rendering and saving plugin welcome settings.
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
?>

<div class="wbcom-tab-content">
	<div class="wbcom-welcome-main-wrapper">
		<div class="wbcom-welcome-head">
			<p class="wbcom-welcome-description"><?php esc_html_e( 'Create a private community by controlling access to your content. Protect specific pages or lock your entire site.', 'bp-lock' ); ?></p>
		</div><!-- .wbcom-welcome-head -->

		<div class="wbcom-welcome-content">
			<div class="wbcom-welcome-support-info">
				<h3><?php esc_html_e( 'Getting Started', 'bp-lock' ); ?></h3>
				<p><?php esc_html_e( 'Everything you need to set up your private community.', 'bp-lock' ); ?></p>
				<div class="wbcom-support-info-wrap">
					<div class="wbcom-support-info-widgets">
						<div class="wbcom-support-inner">
							<h3><span class="dashicons dashicons-book"></span><?php esc_html_e( 'Documentation', 'bp-lock' ); ?></h3>
							<p><?php esc_html_e( 'Step-by-step guides to configure and customize your private community settings.', 'bp-lock' ); ?></p>
							<a href="<?php echo esc_url( 'https://docs.wbcomdesigns.com/doc_category/buddypress-lock/' ); ?>" class="button button-primary button-welcome-support" target="_blank"><?php esc_html_e( 'View Documentation', 'bp-lock' ); ?></a>
						</div>
					</div>

					<div class="wbcom-support-info-widgets">
						<div class="wbcom-support-inner">
							<h3><span class="dashicons dashicons-sos"></span><?php esc_html_e( 'Support Center', 'bp-lock' ); ?></h3>
							<p><?php esc_html_e( 'Get help from our support team whenever you need assistance.', 'bp-lock' ); ?></p>
							<a href="<?php echo esc_url( 'https://wbcomdesigns.com/support/' ); ?>" class="button button-primary button-welcome-support" target="_blank"><?php esc_html_e( 'Get Support', 'bp-lock' ); ?></a>
						</div>
					</div>

					<div class="wbcom-support-info-widgets">
						<div class="wbcom-support-inner">
							<h3><span class="dashicons dashicons-admin-comments"></span><?php esc_html_e( 'Feedback', 'bp-lock' ); ?></h3>
							<p><?php esc_html_e( 'Help us improve by sharing your experience and suggestions.', 'bp-lock' ); ?></p>
							<a href="<?php echo esc_url( 'https://wbcomdesigns.com/submit-review/' ); ?>" class="button button-primary button-welcome-support" target="_blank"><?php esc_html_e( 'Share Feedback', 'bp-lock' ); ?></a>
						</div>
					</div>
				</div>
			</div>
		</div><!-- .wbcom-welcome-content -->
	</div><!-- .wbcom-welcome-main-wrapper -->
</div><!-- .wbcom-tab-content -->