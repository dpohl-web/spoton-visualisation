<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://q21.de
 * @since      1.0.0
 *
 * @package    Spoton-Visualisation
 * @subpackage Spoton-Visualisation/includes
 */
namespace Spoton_Visualisation\Includes;

use Spoton_Visualisation\Admin\Spoton_Visualisation_Admin;
use Spoton_Visualisation\Admin\Spoton_Visualisation_Cpt;
use Spoton_Visualisation\Admin\Spoton_Visualisation_Settings;
use Spoton_Visualisation\Admin\Spoton_Visualisation_Universal_Meta;
use Spoton_Visualisation\Frontend\Spoton_Visualisation_Public;
use Spoton_Visualisation\Frontend\Spoton_Visualisation_Public_Shortcodes;

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Spoton-Visualisation
 * @subpackage Spoton-Visualisation/includes
 * @author     q21 <dpohl@q21.de>
 */
class Spoton_Visualisation {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      Spoton_Visualisation_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		if ( defined( 'SPOTON_VISUALISATION_VERSION' ) ) {
			$this->version = SPOTON_VISUALISATION_VERSION;
		} else {
			$this->version = '1.0.0';
		}
		$this->plugin_name = 'spoton-visualisation';

		$this->load_dependencies();
		$this->define_admin_hooks();
		$this->define_public_hooks();

	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - Spoton_Visualisation_Loader. Orchestrates the hooks of the plugin.
	 * - Spoton_Visualisation_i18n. Defines internationalization functionality.
	 * - Spoton_Visualisation_Admin. Defines all hooks for the admin area.
	 * - Spoton_Visualisation_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-spoton-visualisation-loader.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-spoton-visualisation-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-spoton-visualisation-public.php';
		
		/**
		 * The class responsible for defining all unified shortcodes that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'public/class-spoton-visualisation-public-shortcodes.php';

        /**
		 * The class responsible for defining all metaboxes for the location cpt.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/class-spoton-visualisation-cpt.php';

        /**
		 * The class responsible for defining the settings.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/class-spoton-visualisation-settings.php';

        /**
		 * The class responsible for defining the universal meta boxes.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/class-spoton-visualisation-universal-meta.php';
		
		$this->loader = new Spoton_Visualisation_Loader();

	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {

		$plugin_admin = new Spoton_Visualisation_Admin( $this->get_plugin_name(), $this->get_version() );
        $spoton_visualisation_cpt = new Spoton_Visualisation_Cpt();
        $settings = new Spoton_Visualisation_Settings($this->plugin_name, $this->version);
        $universal_meta = new Spoton_Visualisation_Universal_Meta($this->plugin_name, $this->version);

		// Core admin functionality
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
        $this->loader->add_action( 'init', $plugin_admin, 'spoton_register_cpt', 0, 0 );
        $this->loader->add_filter( 'use_block_editor_for_post_type', $plugin_admin, 'spoton_disable_gutenberg', 10, 2);
        
        // Location CPT functionality
        $this->loader->add_action( 'add_meta_boxes', $spoton_visualisation_cpt, 'spoton_add_cpt_meta_boxes' );
		$this->loader->add_action( 'pre_post_update' , $spoton_visualisation_cpt, 'spoton_validate_cpt_meta', 10, 2 );
        $this->loader->add_action( 'save_post_'.SPOTON_VISUALISATION_LOCATION_CPT , $spoton_visualisation_cpt, 'spoton_save_cpt_meta' );
        $this->loader->add_filter( 'the_content', $spoton_visualisation_cpt, 'spoton_append_meta_to_content' );
        
        // Admin notifications and menu
		$this->loader->add_action( 'admin_notices', $plugin_admin, 'spoton_custom_admin_notification' );
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'spoton_admin_menu' );

        // Settings page functionality
        $this->loader->add_action('admin_menu', $settings, 'add_settings_page');
        $this->loader->add_action('admin_init', $settings, 'register_settings');
        $this->loader->add_action('admin_init', $settings, 'process_form_submission');
        $this->loader->add_action('admin_enqueue_scripts', $settings, 'enqueue_admin_scripts');
        $this->loader->add_action('admin_notices', $settings, 'display_admin_notices');
        $this->loader->add_action('admin_post_spoton_save_config', $settings, 'handle_form_submission');
        
        // Settings AJAX handlers
        $this->loader->add_action('wp_ajax_spoton_get_post_type_taxonomies', $settings, 'ajax_get_post_type_taxonomies');
        $this->loader->add_action('wp_ajax_spoton_get_taxonomy_terms', $settings, 'ajax_get_taxonomy_terms');
        $this->loader->add_action('wp_ajax_spoton_delete_config', $settings, 'ajax_delete_config');
        $this->loader->add_action('wp_ajax_spoton_get_config_data', $settings, 'ajax_get_config_data');
        
        // Universal meta boxes for post types
        $this->loader->add_action('add_meta_boxes', $universal_meta, 'add_meta_boxes');
        $this->loader->add_action('save_post', $universal_meta, 'save_meta_box_data');
        $this->loader->add_action('admin_enqueue_scripts', $universal_meta, 'enqueue_admin_scripts');

	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin with unified shortcode system.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {

		$plugin_public = new Spoton_Visualisation_Public( $this->get_plugin_name(), $this->get_version() );
		$plugin_public_shortcodes = new Spoton_Visualisation_Public_Shortcodes($this->get_plugin_name(), $this->get_version());

		// Core public functionality
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
        
        // Unified shortcode registration - both shortcodes handled by one class
        $this->loader->add_shortcode( 'spoton_locations_map', $plugin_public_shortcodes, 'render_locations_map' );
        $this->loader->add_shortcode( 'spoton_post_type_map', $plugin_public_shortcodes, 'render_post_type_map' );

	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->spoton_visualisation_run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    Spoton_Visualisation_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}

}
