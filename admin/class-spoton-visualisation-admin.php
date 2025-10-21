<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://q21.de
 * @since      1.0.0
 *
 * @package    Spoton-Visualisation
 * @subpackage Spoton-Visualisation/admin
 */

namespace Spoton_Visualisation\Admin;
use Spoton_Visualisation\Admin\Spoton_Visualisation_Tutorial;

defined('ABSPATH') or die('Nope, not accessing this');
/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and example hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Spoton-Visualisation
 * @subpackage Spoton-Visualisation/admin
 * @author     q21 <dpohl@q21.de>
 */
class Spoton_Visualisation_Admin {

    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $plugin_name    The ID of this plugin.
     */
    private string $plugin_name;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $version    The current version of this plugin.
     */
    private string $version;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param    string  $plugin_name  The name of this plugin.
     * @param    string  $version      The version of this plugin.
     */
    public function __construct(string $plugin_name, string $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    /**
     * Enqueue the stylesheets for the admin area.
     *
     * @since    1.0.0
     * @param string $hook_suffix The current admin page hook
     * @return   void
     */
    public function enqueue_styles(string $hook_suffix): void {
        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Spoton_Visualisation_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Spoton_Visualisation_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_style($this->plugin_name . '_slimselect', plugin_dir_url(__FILE__) . 'css/slimselect.min.css', array(), $this->version, 'all');
        wp_enqueue_style($this->plugin_name . '_leaflet', plugin_dir_url(__FILE__) . 'css/leaflet.css', array(), $this->version, 'all');
        wp_enqueue_style(
            $this->plugin_name . '_bootstrap',
            plugin_dir_url(__FILE__) . 'css/bootstrap.min.css',
            [],
            $this->version,
            'all'
        );

        wp_enqueue_style(
            $this->plugin_name . '_tutorial',
            plugin_dir_url(__FILE__) . 'css/spoton-visualisation-tutorial.css',
            [],
            $this->version,
            'all'
        );

        wp_enqueue_style(
            $this->plugin_name . '_settings',
            plugin_dir_url(__FILE__) . 'css/spoton-visualisation-settings.css',
            [],
            $this->version,
            'all'
        );

        wp_enqueue_style(
            $this->plugin_name,
            plugin_dir_url(__FILE__) . 'css/spoton-visualisation-admin.css',
            [],
            $this->version,
            'all'
        );
    }

    /**
     * Enqueue the JavaScript for the admin area.
     *
     * @since    1.0.0
     * @param string $hook_suffix The current admin page hook
     * @return   void
     */
    public function enqueue_scripts(string $hook_suffix): void {
        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Spoton_Visualisation_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Spoton_Visualisation_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_script($this->plugin_name . '_leaflet_js', plugin_dir_url(__FILE__) . 'js/leaflet.js', array(), $this->version, true);
        wp_register_script($this->plugin_name . '_bootstrap_js', plugin_dir_url(__FILE__) . 'js/bootstrap.min.js', array(), $this->version, true);
        wp_enqueue_script($this->plugin_name . '_bootstrap_js');
        wp_register_script($this->plugin_name . '_slimselect_js', plugin_dir_url(__FILE__) . 'js/slimselect.min.js', array(), $this->version, true);
        wp_enqueue_script($this->plugin_name . '_slimselect_js');
        wp_register_script($this->plugin_name . '__custom_js', plugin_dir_url(__FILE__) . 'js/spoton-visualisation-admin.js', array('jquery', 'wp-i18n'), $this->version, true);
        wp_enqueue_script($this->plugin_name . '__custom_js');


        wp_localize_script($this->plugin_name . '__custom_js', 'customScriptVars', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'selectLogoTitle' => __('Select Map Marker Logo', 'spoton-visualisation'),
            'useLogoButton' => __('Use this logo', 'spoton-visualisation'),
        ));

        if ($hook_suffix === 'spoton_location_cpt_page_spoton-post-type-maps') {
            // Enqueue settings-specific JavaScript
            wp_enqueue_script(
                $this->plugin_name . '_settings_js',
                plugin_dir_url(__FILE__) . 'js/spoton-visualisation-settings.js',
                ['jquery'],
                $this->version,
                true
            );

            // Localize script with admin data
            wp_localize_script(
                $this->plugin_name . '_settings_js',
                'spotonAdmin',
                [
                    'ajaxurl' => admin_url('admin-ajax.php'),
                    'nonce' => wp_create_nonce('spoton_admin_nonce'),
                    'confirmDelete' => __('Are you sure you want to delete this configuration?', 'spoton-visualisation'),
                    'copySuccess' => __('Shortcode copied to clipboard!', 'spoton-visualisation'),
                    'copyError' => __('Failed to copy shortcode', 'spoton-visualisation')
                ]
            );
        }

        if (in_array($hook_suffix, ['post.php', 'post-new.php'])) {
            global $post;

            if ($post) {
                // Check if current post type is configured for coordinates
                $configurations = get_option('spoton_post_type_configs', []);
                $configured_post_types = [];

                foreach ($configurations as $config) {
                    if (!empty($config['post_type'])) {
                        $configured_post_types[] = $config['post_type'];
                    }
                }

                // Only enqueue if current post type is configured
                if (in_array($post->post_type, $configured_post_types)) {
                    // Enqueue WordPress media uploader
                    wp_enqueue_media();

                    // Enqueue meta box specific JavaScript
                    wp_enqueue_script(
                        'spoton_meta_box_js',
                        plugin_dir_url(__FILE__) . 'js/spoton-visualisation-meta-box.js',
                        ['jquery', 'media-upload'],
                        $this->version,
                        true
                    );

                    // Localize script for admin functionality
                    wp_localize_script(
                        'spoton_meta_box_js',
                        'spotonMetaBox',
                        [
                            'ajaxurl' => admin_url('admin-ajax.php'),
                            'nonce' => wp_create_nonce('spoton_meta_box_nonce'),
                            'strings' => [
                                'selectMarkerIcon' => __('Select Marker Icon', 'spoton-visualisation'),
                                'useThisImage' => __('Use this image', 'spoton-visualisation'),
                                'locationDetected' => __('Location detected successfully!', 'spoton-visualisation'),
                                'locationError' => __('Unable to detect location', 'spoton-visualisation'),
                                'addressNotFound' => __('Address not found', 'spoton-visualisation'),
                                'enterAddress' => __('Please enter an address', 'spoton-visualisation')
                            ]
                        ]
                    );
                }
            }
        }
    }

    /**
     * Action Hook 'init' callback to register spoton post types with CORRECTED capabilities.
     *
     * @return void
     */
    public function spoton_register_cpt(): void {
        $args_label = 'SpotOn Location';
        $args_description = 'Post Type for the SpotOn location';
        $labels_name = 'SpotOn Locations';
        $labels_singular_name = 'spoton location';
        $labels_menu_name = 'SpotOn Location';
        $labels_name_admin_bar = 'SpotOn Location';

        $labels = array(
            'name' => _x($labels_name, 'Post Type General Name', 'spoton-visualisation'),
            'singular_name' => _x($labels_singular_name, 'Post Type Singular Name', 'spoton-visualisation'),
            'menu_name' => __($labels_menu_name, 'spoton-visualisation'),
            'name_admin_bar' => __($labels_name_admin_bar, 'spoton-visualisation'),
            'archives' => __('Item Archives', 'spoton-visualisation'),
            'attributes' => __('Item Attributes', 'spoton-visualisation'),
            'parent_item_colon' => __('Parent Item:', 'spoton-visualisation'),
            'all_items' => __('All Items', 'spoton-visualisation'),
            'add_new_item' => __('Add New Item', 'spoton-visualisation'),
            'add_new' => __('Add New', 'spoton-visualisation'),
            'new_item' => __('New Item', 'spoton-visualisation'),
            'edit_item' => __('Edit Item', 'spoton-visualisation'),
            'update_item' => __('Update Item', 'spoton-visualisation'),
            'view_item' => __('View Item', 'spoton-visualisation'),
            'view_items' => __('View Items', 'spoton-visualisation'),
            'search_items' => __('Search Item', 'spoton-visualisation'),
            'not_found' => __('Not found', 'spoton-visualisation'),
            'not_found_in_trash' => __('Not found in Trash', 'spoton-visualisation'),
            'featured_image' => __('Featured Image', 'spoton-visualisation'),
            'set_featured_image' => __('Set featured image', 'spoton-visualisation'),
            'remove_featured_image' => __('Remove featured image', 'spoton-visualisation'),
            'use_featured_image' => __('Use as featured image', 'spoton-visualisation'),
            'insert_into_item' => __('Insert into item', 'spoton-visualisation'),
            'uploaded_to_this_item' => __('Uploaded to this item', 'spoton-visualisation'),
            'items_list' => __('Items list', 'spoton-visualisation'),
            'items_list_navigation' => __('Items list navigation', 'spoton-visualisation'),
            'filter_items_list' => __('Filter items list', 'spoton-visualisation')
        );

        $args = array(
            'label' => __($args_label, 'spoton-visualisation'),
            'description' => __($args_description, 'spoton-visualisation'),
            'labels' => $labels,
            'supports' => array(
                'title',
                'editor',
                'thumbnail'
            ),
            'hierarchical' => false,
            'public' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'menu_position' => 5,
            'show_in_admin_bar' => true,
            'show_in_nav_menus' => true,
            'can_export' => true,
            'has_archive' => true,
            'exclude_from_search' => false,
            'publicly_queryable' => true,
            'capability_type' => 'post',
            'map_meta_cap' => true,
            'show_in_rest' => true
        );
        
        register_post_type(SPOTON_VISUALISATION_LOCATION_CPT, $args);
        $this->spoton_register_taxonomy(SPOTON_VISUALISATION_LOCATION_CPT);
    }

    /**
     * Registers a custom taxonomy (category for filtering content in the app) for our custom post types.
     *
     * @param string $post_type
     *
     * @return void
     */
    private function spoton_register_taxonomy(string $post_type): void {
        $labels = array(
            'name' => _x('Groups', 'taxonomy general name', 'vips'),
            'singular_name' => _x('Group', 'taxonomy singular name', 'vips'),
            'search_items' => __('Search Groups', 'vips'),
            'all_items' => __('All Groups', 'vips'),
            'parent_item' => __('Parent Group', 'vips'),
            'parent_item_colon' => __('Parent Group:', 'vips'),
            'edit_item' => __('Edit Group', 'vips'),
            'update_item' => __('Update Group', 'vips'),
            'add_new_item' => __('Add New Group', 'vips'),
            'new_item_name' => __('New Group Name', 'vips'),
            'menu_name' => __('Groups', 'vips'),
        );

        register_taxonomy(
            'vips_groups_' . $post_type,
            array($post_type),
            array(
                'hierarchical' => false,
                "meta_box_cb" => "post_categories_meta_box",
                'labels' => $labels,
                'show_ui' => true,
                'show_admin_column' => true,
                'query_var' => true,
                'rewrite' => array('slug' => 'type'),
                'capabilities' => array(
                    'manage_terms' => 'manage_categories',
                    'edit_terms'   => 'manage_categories',
                    'delete_terms' => 'manage_categories',
                    'assign_terms' => 'assign_categories',
                ),
            )
        );
    }

    /**
     * Filter Hook 'use_block_editor_for_post_type' callback. We have to disable the gutenberg editor in our spoton cpt
     *
     * @param bool $current_status Whether the post type can be edited or not. Default true.
     * @param string $post_type The post type being checked.
     *
     * @return bool  $current_status False to disable the editor
     */
    public function spoton_disable_gutenberg(bool $current_status, string $post_type): bool {
        if ($post_type === SPOTON_VISUALISATION_LOCATION_CPT) {
            return false;
        }

        return $current_status;
    }

    /**
     * Action Hook 'admin_notices' callback.
     * Shows custom notifications on wordpress admin panel
     *
     * @return void
     */
    public function spoton_custom_admin_notification(): void {
        $notifications = get_option('spoton_my_notifications');

        if (!empty($notifications)) {
            $notifications = json_decode($notifications);
            switch ($notifications[0]) {
                // case 'error': # red
                case 'updated':
                    $class = $notifications[0];
                    break;
                // case 'update-nag': # ?
                case 'notice-warning': # ?
                    $class = $notifications[0];
                    break;
                default:
                    # Defaults to error just in case
                    $class = 'error';
            }

            $is_dismissable = '';
            if (isset($notifications[2]) && $notifications[2] == true)
                $is_dismissable = 'is_dismissable';

            echo '<div class="' . $class . ' notice ' . $is_dismissable . '">';
            echo '<p>' . $notifications[1] . '</p>';
            echo '</div>';

            # Let's reset the notification
            update_option('spoton_my_notifications', false);
        }
    }

    /**
     * Enhanced admin menu with CORRECTED capabilities
     *
     * @since 1.0.0
     * @return void
     */
    public function spoton_admin_menu(): void {
        if (!current_user_can('edit_posts')) {
            remove_menu_page('edit.php?post_type=' . SPOTON_VISUALISATION_LOCATION_CPT);
            return;
        }

        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-spoton-visualisation-tutorial.php';
        
        // Add Tutorial submenu page
        add_submenu_page(
            'edit.php?post_type=' . SPOTON_VISUALISATION_LOCATION_CPT,
            __('SpotOn Tutorial', 'spoton-visualisation'),
            __('📚 Tutorial', 'spoton-visualisation'),
            'edit_posts',
            'spoton-tutorial',
            [Spoton_Visualisation_Tutorial::class, 'render_tutorial_page']
        );
    }
}
