<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

//Add admin page for saving API Key Settings
if( !class_exists( 'LockBPAdmin' ) ) {
    class LockBPAdmin{

        //Constructor
        public function __construct() {
            add_action( 'admin_menu', array( $this, 'lockbp_menu_page' ) );
        }

        //Actions performed on loading admin_menu
        public function lockbp_menu_page() {
            add_menu_page( __('Lock My BuddyPress', LOCKBP_PLUGIN_TEXT_DOMAIN), __('Lock WP BP', LOCKBP_PLUGIN_TEXT_DOMAIN), 'manage_options', LOCKBP_PLUGIN_TEXT_DOMAIN, array($this, 'lockbp_admin_options_page'), 'dashicons-lock', 3);
        }

        public function lockbp_admin_options_page() {
            include 'lockbp-admin-options-page.php';
        }
    }
    new LockBPAdmin();
}
