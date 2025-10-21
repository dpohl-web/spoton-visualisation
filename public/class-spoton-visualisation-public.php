<?php

namespace Spoton_Visualisation\Frontend;

/**
 * Public-facing functionality of the plugin.
 *
 * @link       https://q21.de
 * @since      1.0.0
 *
 * @package    spoton-visualisation
 * @subpackage spoton-visualisation/public
 */
class Spoton_Visualisation_Public {

    /**
     * Plugin name.
     *
     * @var string
     * @since 1.0.0
     */
    private string $plugin_name;

    /**
     * Plugin version.
     *
     * @var string
     * @since 1.0.0
     */
    private string $version;

    /**
     * Constructor.
     *
     * @param string $plugin_name Plugin name.
     * @param string $version Plugin version.
     * @since 1.0.0
     */
    public function __construct(string $plugin_name, string $version) {
        $this->plugin_name = $plugin_name;
        $this->version     = $version;
    }

    /**
     * Enqueue public styles.
     *
     * @since 1.0.0
     */
    public function enqueue_styles(): void {
        wp_enqueue_style($this->plugin_name . '_leaflet', plugin_dir_url(__FILE__) . 'css/leaflet.css', array(), $this->version, 'all');
        wp_enqueue_style(
            $this->plugin_name . '_bootstrap',
            plugin_dir_url(__FILE__) . 'css/bootstrap.min.css',
            [],
            $this->version,
            'all'
        );
        wp_enqueue_style(
            $this->plugin_name . '_public',
            plugin_dir_url(__FILE__) . 'css/spoton-visualisation-public.css',
            [],
            $this->version,
            'all'
        );
    }

    /**
     * Enqueue public scripts with unified shortcode support.
     *
     * @since 1.0.0
     */
    public function enqueue_scripts(): void {
        global $post;
        
        wp_enqueue_script($this->plugin_name . '_leaflet_js', plugin_dir_url(__FILE__) . 'js/leaflet.js', array(), $this->version, true);
        
        wp_register_script(
            'spoton_visualisation_bootstrap',
            plugin_dir_url(__FILE__) . 'js/bootstrap.min.js',
            [],
            $this->version,
            true
        );
        
        wp_register_script(
            'spoton_visualisation_custom_jquery',
            plugin_dir_url(__FILE__) . 'js/spoton-visualisation-public.js',
            ['jquery', 'wp-i18n'],
            $this->version,
            true
        );

        wp_register_script($this->plugin_name . '__custom_map_js', plugin_dir_url(__FILE__) . 'js/spoton-frontend-map.js', array('jquery'), $this->version, true);
        wp_enqueue_script($this->plugin_name . '__custom_map_js');

        wp_enqueue_script('spoton_visualisation_bootstrap');
        wp_enqueue_script('spoton_visualisation_custom_jquery');

        // Unified shortcode script for both shortcodes
        if ($post && (has_shortcode($post->post_content, 'spoton_locations_map') || has_shortcode($post->post_content, 'spoton_post_type_map'))) {
            wp_enqueue_script(
                $this->plugin_name . '__spoton-map-shortcode-js',
                plugin_dir_url(__FILE__) . 'js/spoton-map-shortcode.js',
                ['jquery', $this->plugin_name . '_leaflet_js'],
                $this->version,
                true
            );

            // Enhanced localization for both shortcodes
            wp_localize_script(
                $this->plugin_name . '__spoton-map-shortcode-js',
                'spotonMapShortcode',
                [
                    'showOnMapText' => __('Show on map', 'spoton-visualisation'),
                    'viewDetailsText' => __('View details', 'spoton-visualisation'),
                    'noResultsText' => __('No locations found.', 'spoton-visualisation'),
                    'searchPlaceholder' => __('Search locations...', 'spoton-visualisation'),
                    'relatedText' => __('Related', 'spoton-visualisation'),
                    'readMoreText' => __('Read More', 'spoton-visualisation'),
                    'noPostsText' => __('No posts found.', 'spoton-visualisation'),
                    'mapLoadError' => __('Map could not be loaded.', 'spoton-visualisation')
                ]
            );
        }

        wp_localize_script('spoton_visualisation_custom_jquery', 'spoton_visualisation_js_object', [
            'ajaxurl' => admin_url('admin-ajax.php'),
        ]);

        wp_set_script_translations('spoton_visualisation_custom_jquery', 'spoton-visualisation', plugin_dir_path(__FILE__) . '../languages');
    }
}
