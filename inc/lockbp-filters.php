<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

//Custom Hooks
if (!class_exists('Lock_BP_Hooks')) {
  class Lock_BP_Hooks {
    /**
     * Constructor
     */
    public function __construct() {
      add_filter('template_include', array($this, 'lockbp_page_template'));
      add_filter('archive_template', array($this, 'lockbp_cpt_template'));
      add_filter('single_template', array($this, 'lockbp_cpt_single_template'));
    }

    /**
     * Actions performed to show the lock template for wp pages
     */
    public function lockbp_page_template($template) { //echo $template; die;
      global $post, $bp;
      $page_id = $post->ID;
      $bp_pages = get_option('bp-pages');
      $lockbp_settings = get_option('lockbp_settings');
      $lock_bp_template = LOCKBP_PLUGIN_PATH . 'inc/templates/lockbp-lock.php';

      if( LOCKBP_BP_ACTIVE ) {
        //Lock BP Components
        if (isset($lockbp_settings['locked_bp_components']) && in_array($bp->current_component, $lockbp_settings['locked_bp_components']) && !is_user_logged_in()) {
          if (file_exists($lock_bp_template)) {
            $template = $lock_bp_template;
          }
        }
      } else {
        //Lock WP Pages
        if (isset($lockbp_settings['locked_pages']) && in_array($post->ID, $lockbp_settings['locked_pages']) && !is_user_logged_in()) {
          if (file_exists($lock_bp_template)) {
            $template = $lock_bp_template;
          }
        }
      }
      return $template;
    }

    /**
     * Actions performed to show the lock template for cpts
     */
    public function lockbp_cpt_template($template) {
      global $post;
      $lockbp_settings = get_option('lockbp_settings');

      //echo '<pre>'; print_r( $lockbp_settings ); die;
      if (is_archive()) {
        if (isset($lockbp_settings['locked_cpts']) && in_array($post->post_type, $lockbp_settings['locked_cpts']) && !is_user_logged_in()) {
          $lock_bp_template = LOCKBP_PLUGIN_PATH . 'inc/templates/lockbp-lock.php';
          if (file_exists($lock_bp_template)) {
            $template = $lock_bp_template;
          }
        }
      }
      return $template;
    }

    /**
     * Actions performed to show the lock template for cpts single pages
     */
    public function lockbp_cpt_single_template($template) {
      global $post;
      $lockbp_settings = get_option('lockbp_settings');
      if (is_single()) {
        if (isset($lockbp_settings['locked_cpts']) && in_array($post->post_type, $lockbp_settings['locked_cpts']) && !is_user_logged_in()) {
          $lock_bp_template = LOCKBP_PLUGIN_PATH . 'inc/templates/lockbp-lock.php';
          if (file_exists($lock_bp_template)) {
            $template = $lock_bp_template;
          }
        }
      }
      return $template;
    }
  }
  new Lock_BP_Hooks();
}
