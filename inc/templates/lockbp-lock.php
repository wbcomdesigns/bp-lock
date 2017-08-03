<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
get_header();

//Retrieve Settings
$lockbp_settings = get_option( 'lockbp_settings' );
$loginurl = wp_login_url();
$registerurl = wp_registration_url();
?>
<!-- Overlay content -->
<div class="lockbp-content">
  	<p class="lockbp-message">
	  	<!-- echo the message -->
		<?php if( isset( $lockbp_settings['locked_content'] ) && $lockbp_settings['locked_content']['type'] == 'message' ) {?>
			<?php echo $lockbp_settings['locked_content']['content'];?>
		<?php }?>

		<!-- echo the shortcodde -->
		<?php
		if( isset( $lockbp_settings['locked_content'] ) && $lockbp_settings['locked_content']['type'] == 'shortcode' ) {
			$locked_content = $lockbp_settings['locked_content']['content'];
			
			$shortcode = rtrim( ltrim( $locked_content, '[' ), ']' );
			if( strpos( $shortcode, ' ' ) !== false ) {
				$shortcode = explode( ' ', $shortcode )[0];
			}
			
			
			if( shortcode_exists( $shortcode ) ) {
				echo do_shortcode( "$locked_content" );
			} else {
				_e( 'The shortcode does not exist. May be, the plugin or theme that defines the shortcode <b><u>'.$locked_content.'</u></b> is inactive.', LOCKBP_PLUGIN_TEXT_DOMAIN );
			}
		}
		?>
	</p>

	<div class="lockbp-locked-actions">
		<input type="button" value="<?php _e( 'Login', LOCKBP_PLUGIN_TEXT_DOMAIN )?>" onclick="window.open('<?php echo $loginurl;?>','_blank')">
		<?php if ( get_option( 'users_can_register' ) ) {?>
			<input type="button" value="<?php _e( 'Register', LOCKBP_PLUGIN_TEXT_DOMAIN )?>" onclick="window.open('<?php echo $registerurl;?>','_blank')">
		<?php }?>
	</div>
</div>
<?php get_footer(); ?>