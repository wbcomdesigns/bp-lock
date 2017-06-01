<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
get_header();

//Retrieve Settings
$lockbp_settings = get_option( 'lockbp_settings' );
$loginurl = wp_login_url();
$registerurl = wp_registration_url();
?>

<style>
	
</style>

<div id="myNav" class="overlay">

  <!-- Button to close the overlay navigation -->

  <!-- Overlay content -->
  <div class="overlay-content">
  	<p class="lockbp-message">
	  	<!-- echo the message -->
		<?php if( isset( $lockbp_settings['locked_content'] ) && $lockbp_settings['locked_content']['type'] == 'message' ) {?>
			<?php echo $lockbp_settings['locked_content']['content'];?>
		<?php }?>

		<!-- echo the shortcodde -->
		<?php if( isset( $lockbp_settings['locked_content'] ) && $lockbp_settings['locked_content']['type'] == 'shortcode' ) {?>
			<?php $locked_content = $lockbp_settings['locked_content']['content'];?>
			<?php echo do_shortcode( "$locked_content" );?>
		<?php }?>
	</p>

    <a href="<?php echo $loginurl;?>" target="_blank"><?php _e( 'Login', LOCKBP_PLUGIN_TEXT_DOMAIN )?></a>
    <?php if ( get_option( 'users_can_register' ) ) {?>
    	<a href="<?php echo $registerurl;?>" target="_blank"><?php _e( 'Register', LOCKBP_PLUGIN_TEXT_DOMAIN )?></a>
    <?php }?>
  </div>

</div>

<?php get_footer(); ?>