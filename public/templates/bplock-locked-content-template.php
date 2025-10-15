<?php

/**
 * BuddyPress Locked Template Content.
 *
 * @link       http://www.wbcomdesigns.com
 * @since      1.0.0
 *
 * @package    Bp_Lock
 * @subpackage Bp_Lock/public/templates
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
global $post, $bplock;
get_header();

$pg_title          = __('Members Only', 'bp-lock');
$general_settings  = get_option('bplock_general_settings', true);
$lr_form           = isset($general_settings['lr-form']) ? $general_settings['lr-form'] : 'plugin_form';
$custom_form_content = isset($general_settings['custom_form_content']) ? $general_settings['custom_form_content'] : '';
$locked_content    = isset($general_settings['locked_content']) ? $general_settings['locked_content'] : '';

if (empty($locked_content)) {
	$site_name = get_bloginfo('name');
	$page_title = $post ? get_the_title($post->ID) : '';

	// Create a more engaging default message with dynamic content
	$default_message = sprintf(
		/* translators: 1: site name, 2: page title */
		__('<strong>Members-Only Content</strong><br>This content on %1$s is exclusively available to our registered members. %2$s Please <a href="%3$s">sign in</a> to your account or <a href="%4$s">create one</a> to unlock full access to our community features, resources, and discussions.', 'bp-lock'),
		esc_html($site_name),
		$page_title ? sprintf(__('You\'re trying to access: <em>%s</em>.', 'bp-lock'), esc_html($page_title)) : '',
		wp_login_url(get_permalink()),
		wp_registration_url()
	);

	$locked_content = apply_filters('bplock_default_locked_message', $default_message);
}
?>

<div class="wrap">
	<div id="primary" class="content-area">
		<main id="main" class="site-main" role="main">
			<article id="post-<?php echo esc_attr($post ? $post->ID : 0); ?>" <?php post_class(); ?>>
				<header class="entry-header">
					<h1 class="entry-title blpro-locked-title"><?php echo wp_kses_post(apply_filters('bplock_locked_template_pg_title', $pg_title)); ?></h1>
				</header><!-- .entry-header -->
				<div class="entry-content">
					<div class="bplock-login-form-container-wrapper">
						<?php do_action('bplock_before_login_form'); ?>

						<div class="bplock-content">
							<?php
							if ('plugin_form' === $lr_form) { ?>
								
								<div class="bplock-locked-message"><?php echo wp_kses_post($locked_content); ?></div>

								<?php echo do_shortcode('[bplock_login_form]');
							} elseif ('custom_form' === $lr_form) {
								echo '<div class="bplock-custom-content">' . do_shortcode($custom_form_content) . '</div>';
							}
							?>
						</div><!-- .bplock-content -->

						<?php do_action('bplock_after_login_form'); ?>
					</div><!-- .bplock-login-form-container-wrapper -->
				</div><!-- .entry-content -->
			</article><!-- #post-## -->
		</main><!-- .site-main -->
	</div><!-- .content-area -->
</div><!-- .wrap -->
<?php get_footer(); ?>