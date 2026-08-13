<?php
/**
 * The global variable functionality of the plugin.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Bp_Lock
 * @subpackage Bp_Lock/includes
 * @author     Wbcom Designs <admin@wbcomdesigns.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * The global variable functionality of the plugin.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Bp_Lock
 * @subpackage Bp_Lock/includes
 * @author     Wbcom Designs <admin@wbcomdesigns.com>
 */
class Bp_Lock_Globals {

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      string    $plugin_name
	 */
	public $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      string    $version
	 */
	public $version;

	/**
	 * The variable holds whether to lock BuddyPress components or not.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      string    $lock_bp_components
	 */
	public $lock_bp_components = 'no';

	/**
	 * The variable holds whether to lock wp pages or not.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      string    $lock_wp_pages
	 */
	public $lock_wp_pages = 'no';

	/**
	 * The variable holds whether to lock cpt or not.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      string    $lock_cpt
	 */
	public $lock_cpt = 'no';

	/**
	 * The variable holds the locked page content.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      string    $locked_content
	 */
	public $locked_content;

	/**
	 * The variable holds the array of locked custom post types.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      array    $locked_cpts
	 */
	public $locked_cpts = array();

	/**
	 * The variable holds the array of locked WordPress pages.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      array    $locked_pages
	 */
	public $locked_pages = array();

	/**
	 * The variable holds the array of locked BuddyPress components.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      array    $locked_bp_components
	 */
	public $locked_bp_components = array();

	/**
	 * The variable holds the path of the locked content template.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      array    $locked_content_template
	 */
	public $locked_content_template;

	/**
	 * Lr_form
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      array     $lr_form
	 */
	public $lr_form = array();


	/**
	 * Custom_form_content
	 *
	 * @since    1.0.0
	 * @access   public
	 *
	 * @var      array  $custom_form_content
	 */
	public $custom_form_content;

	/**
	 * Define the global class constructor of the plugin.
	 *
	 * @since    1.0.0
	 *
	 * @param string $plugin_name Plugin Name.
	 * @param int    $version Version of Plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
		$this->setup_plugin_global();
		$this->copy_plugin_globals_to_option();
	}

	/**
	 * Define the global vaiable values.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function setup_plugin_global() {
		global $bplock;
		$bplock_general_settings = get_option( 'bplock_general_settings' );

		/*
		 * Only three of these keys are ever written by the admin UI.
		 *
		 * Until 2.4.0 this method also populated $bplock from
		 * `lock_bp_components`, `lock_wp_pages`, `lock_cpt`, `locked_cpts`,
		 * `locked_pages`, `locked_bp_components` and `lr_form` - underscore
		 * keys that no version of the settings screen has written since 1.x
		 * (the UI writes `bp-components`, `locked-urls`, `lr-form` and so on).
		 * Every one of those properties therefore sat at its default forever,
		 * which made the global look like a mirror of the settings when it was
		 * not. Protection reads `bplock_general_settings` directly.
		 *
		 * The properties are still declared, and still default, so any third
		 * party touching $bplock keeps working.
		 */
		$this->locked_content = '';
		if ( ! empty( $bplock_general_settings['locked_content'] ) ) {
			$this->locked_content = $bplock_general_settings['locked_content'];
		}

		$this->custom_form_content = array();
		if ( ! empty( $bplock_general_settings['custom_form_content'] ) ) {
			$this->custom_form_content = $bplock_general_settings['custom_form_content'];
		}

		$locked_content_file_path      = BPLOCK_PLUGIN_PATH . 'public/templates/bplock-locked-content-template.php';
		$this->locked_content_template = apply_filters( 'bplock_locked_content_template', $locked_content_file_path );
	}

	/**
	 * Update Global options
	 */
	public function copy_plugin_globals_to_option() {

		$general_settings = get_option( 'bplock_general_settings' );
		if ( ! is_array( $general_settings ) ) {
			$general_settings = array();
		}
		$bplock_gen_globals_copied = get_option( 'bplock_gen_globals_copied' );
		if ( ! $bplock_gen_globals_copied && 'copied' !== $bplock_gen_globals_copied ) {
			$general_settings['bplock-bp-components']     = $this->lock_bp_components;
			$general_settings['bplock-pages']             = $this->lock_wp_pages;
			$general_settings['bplock-custom-post-types'] = $this->lock_cpt;
			$general_settings['locked_content']           = $this->locked_content;
			$general_settings['lr-form']                  = 'plugin_form';
			update_option( 'bplock_general_settings', $general_settings );

			update_option( 'bp-components', $this->locked_bp_components );

			/*
			 * Until 2.4.0 the locked-page list was written to the
			 * 'custom-post-types' option instead of 'bplock-pages' - a
			 * copy-paste slip that meant the migration never populated the key
			 * the runtime actually reads, so a pre-2.0 site's locked pages were
			 * silently dropped on upgrade. The custom-post-type feature itself
			 * no longer exists, so nothing writes that option any more.
			 */
			update_option( 'bplock-pages', $this->locked_pages );

			update_option( 'bplock_gen_globals_copied', 'copied' );
		}

		/*
		 * One-time repair for installs that ran the buggy migration above:
		 * move the page IDs back out of 'custom-post-types' if the correct key
		 * is still empty, then drop the dead option.
		 */
		if ( ! get_option( 'bplock_pages_key_repaired' ) ) {
			$misplaced = get_option( 'custom-post-types', array() );
			$current   = get_option( 'bplock-pages', array() );

			if ( is_array( $misplaced ) && ! empty( $misplaced ) && empty( $current ) ) {
				update_option( 'bplock-pages', $misplaced );
			}

			delete_option( 'custom-post-types' );
			update_option( 'bplock_pages_key_repaired', 1 );
		}

		$plugin_default = get_option( 'bplock-default-set' );
		if ( ! $plugin_default && 'bplock-default' !== $plugin_default ) {
			$default_components = array( 'members', 'groups', 'activity' );

			/*
			 * Write the key the admin UI actually reads.
			 *
			 * Until 2.4.0 this seeded only the standalone `bp-components`
			 * option while the Partial Protection tab read
			 * `bplock_general_settings['bp-components']`. On a fresh install
			 * that left the UI showing nothing ticked while the runtime
			 * fallback still locked members, groups and activity - the site was
			 * locked in a way the admin screen flatly denied.
			 */
			$general_settings['bplock-bp-components'] = 'on';
			$general_settings['bp-components']        = $default_components;
			update_option( 'bplock_general_settings', $general_settings );
			update_option( 'bplock-default-set', 'bplock-default' );

			update_option( 'bp-components', $default_components );
		}

		/*
		 * One-shot migration for installs seeded before 2.4.0: lift the
		 * standalone option into the serialized settings so there is a single
		 * source of truth, then stop depending on the standalone copy. It is
		 * left in place rather than deleted so a downgrade still works.
		 */
		if ( ! get_option( 'bplock_components_migrated' ) ) {
			$settings_now = get_option( 'bplock_general_settings', array() );
			$standalone   = get_option( 'bp-components', array() );

			if ( is_array( $settings_now ) && empty( $settings_now['bp-components'] ) && ! empty( $standalone ) && is_array( $standalone ) ) {
				$settings_now['bp-components'] = array_values( $standalone );
				update_option( 'bplock_general_settings', $settings_now );
			}

			update_option( 'bplock_components_migrated', 1 );
		}
	}
}
