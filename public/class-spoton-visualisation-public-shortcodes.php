<?php

namespace Spoton_Visualisation\Frontend;

use Spoton_Visualisation\Classes\Spoton_Card_Renderer;

/**
 * Public-facing shortcode functionality with unified map rendering and enhanced filtering.
 *
 * @since 1.0.0
 * @package spoton-visualisation
 */
class Spoton_Visualisation_Public_Shortcodes {

    /**
     * Plugin name.
     *
     * @since 1.0.0
     * @var string
     */
    private string $plugin_name;

    /**
     * Plugin version.
     *
     * @since 1.0.0
     * @var string
     */
    private string $version;

    /**
     * Initialize the class and set its properties.
     *
     * @since 1.0.0
     * @param string $plugin_name The name of this plugin.
     * @param string $version The version of this plugin.
     */
    public function __construct(string $plugin_name, string $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
        $this->load_dependencies();
    }

    /**
     * Load required dependencies.
     *
     * @since 1.0.0
     */
    private function load_dependencies(): void {
        // Load helper files if needed
    }

    /**
     * Register both shortcodes.
     *
     * @since 1.0.0
     * @return void
     */
    public function register_shortcodes(): void {
        add_shortcode('spoton_locations_map', [$this, 'render_locations_map']);
        add_shortcode('spoton_post_type_map', [$this, 'render_post_type_map']);
    }

    /**
     * Render the locations map shortcode (original functionality with post counts).
     *
     * @since 1.0.0
     * @param array<string, mixed> $atts Shortcode attributes.
     * @return string HTML output for the shortcode.
     */
    public function render_locations_map(array $atts = []): string {
        // Parse shortcode attributes
        $atts = shortcode_atts([
            'height' => '500px',
            'zoom' => '10',
            'center_lat' => '51.1657',
            'center_lng' => '10.4515',
            'show_categories' => 'true',
            'show_search' => 'true',
            'show_list' => 'true',
            'string_for_posts' => 'Posts'
        ], $atts, 'spoton_locations_map');

        // Get all published locations
        $locations = $this->get_all_locations();

        if (empty($locations)) {
            return '<p>' . __('No locations found.', 'spoton-visualisation') . '</p>';
        }

        // Get categories for filtering
        $categories = $this->get_location_categories();

        // Prepare map data with post count support
        $map_data = [
            'locations' => $this->prepare_locations_data($locations, true), // true = include post counts
            'center' => [
                'lat' => (float)$atts['center_lat'],
                'lng' => (float)$atts['center_lng']
            ],
            'zoom' => (int)$atts['zoom'],
            'mapId' => 'spoton-locations-map-' . uniqid(),
            'postsString' => $atts['string_for_posts'],
            'showSearch' => $atts['show_search'] === 'true',
            'showCategories' => $atts['show_categories'] === 'true',
            'showList' => $atts['show_list'] === 'true',
            'mapType' => 'locations'
        ];

        // Start output buffering
        ob_start();
        $this->render_unified_map_html($atts, $map_data, $categories);
        return ob_get_clean();
    }

    /**
     * Render post type map shortcode with unified functionality.
     *
     * @since 1.0.0
     * @param array<string, mixed> $atts Shortcode attributes.
     * @return string HTML output for the shortcode.
     */
    public function render_post_type_map(array $atts = []): string {
        $atts = shortcode_atts([
            'config' => '',
            'height' => '500px',
            'zoom' => '10',
            'center_lat' => '51.1657',
            'center_lng' => '10.4515',
            'show_categories' => 'true',
            'show_search' => 'true',
            'show_list' => 'true'
        ], $atts, 'spoton_post_type_map');

        if (empty($atts['config'])) {
            return '<p>' . __('Error: No configuration specified.', 'spoton-visualisation') . '</p>';
        }

        $configurations = get_option('spoton_post_type_configs', []);
        $config = $configurations[$atts['config']] ?? null;

        if (!$config) {
            return '<p>' . __('Error: Configuration not found.', 'spoton-visualisation') . '</p>';
        }

        // Get posts for this configuration
        $posts = $this->get_configured_posts($config);

        if (empty($posts)) {
            return '<p>' . __('No posts found for this configuration.', 'spoton-visualisation') . '</p>';
        }

        // Get only the configured terms for filtering with actual post counts
        $categories = [];
        if (!empty($config['taxonomy']) && !empty($config['terms'])) {
            $categories = $this->get_configured_terms_with_post_counts($config['taxonomy'], $config['terms'], $config['post_type']);
        }

        // Prepare map data without post counts (not applicable for external post types)
        $map_data = [
            'locations' => $this->prepare_posts_data($posts, $config['taxonomy']),
            'center' => [
                'lat' => (float) $atts['center_lat'],
                'lng' => (float) $atts['center_lng']
            ],
            'zoom' => (int) $atts['zoom'],
            'mapId' => 'spoton-post-type-map-' . uniqid(),
            'postsString' => $config['posts_string'] ?? 'Posts',
            'configName' => $config['name'] ?? 'Map',
            'showSearch' => $atts['show_search'] === 'true',
            'showCategories' => $atts['show_categories'] === 'true' && !empty($categories),
            'showList' => $atts['show_list'] === 'true',
            'mapType' => 'post_type',
            'taxonomy' => $config['taxonomy'] ?? ''
        ];

        // Start output buffering
        ob_start();
        $this->render_unified_map_html($atts, $map_data, $categories);
        return ob_get_clean();
    }

    /**
     * Unified map HTML rendering with enhanced filtering and conditional list display.
     *
     * @since 1.0.0
     * @param array<string, mixed> $atts Shortcode attributes.
     * @param array<string, mixed> $map_data Map configuration data.
     * @param array<object> $categories Category objects for filtering.
     * @return void
     */
    private function render_unified_map_html(array $atts, array $map_data, array $categories = []): void {
        ?>
        <div class="spoton-map-container spoton-<?php echo esc_attr($map_data['mapType']); ?>-container" 
             data-show-list="<?php echo $map_data['showList'] ? 'true' : 'false'; ?>">
            
            <?php if ($map_data['showSearch'] || $map_data['showCategories']): ?>
            <!-- Search and Filter Controls -->
            <div class="spoton-map-controls">
                
                <?php if ($map_data['showSearch']): ?>
                <div class="spoton-search-container">
                    <input type="text" 
                           id="spoton-location-search" 
                           placeholder="<?php echo esc_attr(__('Search locations...', 'spoton-visualisation')); ?>" 
                           class="spoton-search-input">
                </div>
                <?php endif; ?>

                <?php if ($map_data['showCategories'] && !empty($categories)): ?>
                <div class="spoton-filter-container">
                    <select id="spoton-category-select" class="spoton-category-filter">
                        <option value="">
                            <?php 
                            if ($map_data['mapType'] === 'post_type') {
                                $taxonomy_obj = get_taxonomy($map_data['taxonomy']);
                                $taxonomy_name_plural = $taxonomy_obj ? $taxonomy_obj->labels->name : $map_data['taxonomy'];
                                printf(__('All %s', 'spoton-visualisation'), ucfirst($taxonomy_name_plural));
                            } else {
                                _e('All Categories', 'spoton-visualisation');
                            }
                            ?>
                        </option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo esc_attr($category->term_id); ?>">
                                <?php echo esc_html($category->name); ?> (<?php echo $category->post_count; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>

                <div class="spoton-results-info">
                    <span id="spoton-locations-count"><?php echo count($map_data['locations']); ?></span>
                    <?php 
                    if ($map_data['mapType'] === 'locations') {
                        _e('locations found', 'spoton-visualisation');
                    } else {
                        echo esc_html($map_data['postsString']) . ' ' . __('found', 'spoton-visualisation');
                    }
                    ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Map Container -->
            <div id="<?php echo esc_attr($map_data['mapId']); ?>" 
                 class="spoton-locations-map" 
                 style="height: <?php echo esc_attr($atts['height']); ?>; width: 100%;" 
                 data-map-config="<?php echo esc_attr(json_encode($map_data)); ?>">
            </div>

            <?php if ($map_data['showList']): ?>
                <?php
                require_once plugin_dir_path( dirname( __FILE__ ) ) . 'classes/class-spoton-visualisation-card-renderer.php';
                $card_config = [
                    'show_map_icon' => true,
                    'show_badges' => ($map_data['mapType'] === 'post_type'),
                    'show_excerpt' => true,
                    'show_stats' => ($map_data['mapType'] === 'locations'),
                    'show_actions' => true,
                    'map_type' => $map_data['mapType'],
                    'posts_string' => $map_data['postsString'],
                    'enable_map_interaction' => true
                ];

                $card_renderer = new Spoton_Card_Renderer($map_data['locations'], $card_config);
                echo $card_renderer->render();
                ?>
            <?php endif; ?>
        </div>
        <?php
    }

    // ... Rest der Methoden bleiben unverändert aus der vorherigen Version ...

    /**
     * Get all published locations.
     *
     * @since 1.0.0
     * @return array<\WP_Post> Array of WP_Post objects.
     */
    private function get_all_locations(): array {
        $query = new \WP_Query([
            'post_type' => SPOTON_VISUALISATION_LOCATION_CPT,
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => 'title',
            'order' => 'ASC'
        ]);

        return $query->posts;
    }

    /**
     * Get posts based on configuration with show on map filter.
     *
     * @since 1.0.0
     * @param array<string, mixed> $config Configuration array.
     * @return array<\WP_Post> Array of post objects.
     */
    private function get_configured_posts(array $config): array {
        $query_args = [
            'post_type' => $config['post_type'],
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'meta_query' => [
                'relation' => 'AND',
                [
                    'key' => 'spoton_coordinates',
                    'compare' => 'EXISTS'
                ],
                [
                    'key' => 'spoton_show_on_map',
                    'value' => '1',
                    'compare' => '='
                ]
            ]
        ];

        // Add taxonomy query if terms are specified
        if (!empty($config['taxonomy']) && !empty($config['terms'])) {
            $query_args['tax_query'] = [
                [
                    'taxonomy' => $config['taxonomy'],
                    'field' => 'term_id',
                    'terms' => $config['terms']
                ]
            ];
        }

        $query = new \WP_Query($query_args);
        return $query->posts;
    }

    /**
     * Prepare locations data for JavaScript consumption.
     *
     * @since 1.0.0
     * @param array<\WP_Post> $locations Array of WP_Post objects.
     * @param bool $include_post_counts Whether to include post counts.
     * @return array<array<string, mixed>> Prepared location data array.
     */
    private function prepare_locations_data(array $locations, bool $include_post_counts = false): array {
        $prepared_locations = [];

        foreach ($locations as $location) {
            $address_data = get_post_meta($location->ID, 'spoton_custom_address', true);
            $logo_id = (int) get_post_meta($location->ID, 'spoton_marker_logo_id', true);
            $use_logo = (bool) get_post_meta($location->ID, 'spoton_use_marker_logo', true);

            // Skip locations without coordinates
            if (empty($address_data['spoton_custom_address_latitude']) || 
                empty($address_data['spoton_custom_address_longitude'])) {
                continue;
            }

            $location_categories = wp_get_post_terms($location->ID, 'vips_groups_' . SPOTON_VISUALISATION_LOCATION_CPT);
            $category_ids = !empty($location_categories) ? wp_list_pluck($location_categories, 'term_id') : [];

            $location_data = [
                'id' => $location->ID,
                'title' => $location->post_title,
                'url' => get_permalink($location->ID),
                'excerpt' => get_the_excerpt($location->ID),
                'lat' => (float) $address_data['spoton_custom_address_latitude'],
                'lng' => (float) $address_data['spoton_custom_address_longitude'],
                'address' => [
                    'name' => $address_data['spoton_custom_address_name'] ?? '',
                    'line1' => $address_data['spoton_custom_address_line1'] ?? '',
                    'line2' => $address_data['spoton_custom_address_line2'] ?? ''
                ],
                'categories' => $category_ids,
                'hasCustomIcon' => ($use_logo && $logo_id),
                'iconUrl' => ''
            ];

            // Add post count only for location CPT
            if ($include_post_counts) {
                $location_data['postsCount'] = $this->get_location_posts_count($location->ID);
            }

            // Get custom icon URL if available
            if ($location_data['hasCustomIcon']) {
                $logo_url = wp_get_attachment_image_url($logo_id, 'thumbnail');
                if ($logo_url) {
                    $location_data['iconUrl'] = $logo_url;
                } else {
                    $location_data['hasCustomIcon'] = false;
                }
            }

            $prepared_locations[] = $location_data;
        }

        return $prepared_locations;
    }

    /**
     * Prepare posts data for JavaScript consumption with term names.
     *
     * @since 1.0.0
     * @param array<\WP_Post> $posts Array of post objects.
     * @param string $taxonomy Taxonomy name to get terms from.
     * @return array<array<string, mixed>> Prepared posts data.
     */
    private function prepare_posts_data(array $posts, string $taxonomy = ''): array {
        $prepared_posts = [];

        foreach ($posts as $post) {
            $coordinates = get_post_meta($post->ID, 'spoton_coordinates', true);
            $marker_icon_id = (int) get_post_meta($post->ID, 'spoton_marker_icon_id', true);
            $use_custom_marker = (bool) get_post_meta($post->ID, 'spoton_use_custom_marker', true);

            // Skip posts without coordinates
            if (empty($coordinates['latitude']) || empty($coordinates['longitude'])) {
                continue;
            }

            // Get all categories/terms for this post
            $post_categories = wp_get_post_terms($post->ID, get_object_taxonomies($post->post_type));
            $category_ids = !empty($post_categories) ? wp_list_pluck($post_categories, 'term_id') : [];

            // Get specific taxonomy terms if specified
            $term_names = [];
            if (!empty($taxonomy)) {
                $post_terms = wp_get_post_terms($post->ID, $taxonomy);
                if (!empty($post_terms) && !is_wp_error($post_terms)) {
                    $term_names = wp_list_pluck($post_terms, 'name');
                }
            }

            $post_data = [
                'id' => $post->ID,
                'title' => $post->post_title,
                'url' => get_permalink($post->ID),
                'excerpt' => get_the_excerpt($post->ID),
                'lat' => (float) $coordinates['latitude'],
                'lng' => (float) $coordinates['longitude'],
                'address' => [
                    'name' => '',
                    'line1' => '',
                    'line2' => ''
                ],
                'categories' => $category_ids,
                'hasCustomIcon' => ($use_custom_marker && $marker_icon_id),
                'iconUrl' => '',
                'postType' => get_post_type_object($post->post_type)->labels->singular_name ?? $post->post_type,
                'termNames' => $term_names
            ];

            // Get custom icon URL if available
            if ($post_data['hasCustomIcon']) {
                $icon_url = wp_get_attachment_image_url($marker_icon_id, 'thumbnail');
                if ($icon_url) {
                    $post_data['iconUrl'] = $icon_url;
                } else {
                    $post_data['hasCustomIcon'] = false;
                }
            }

            $prepared_posts[] = $post_data;
        }

        return $prepared_posts;
    }

    /**
     * Get location categories for filtering with post counts.
     *
     * @since 1.0.0
     * @return array<object> Array of term objects with post_count property.
     */
    private function get_location_categories(): array {
        $terms = get_terms([
            'taxonomy' => 'vips_groups_' . SPOTON_VISUALISATION_LOCATION_CPT,
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC'
        ]);

        if (is_wp_error($terms)) {
            return [];
        }

        // Calculate actual post counts for visible locations (with coordinates)
        foreach ($terms as $term) {
            $term->post_count = $this->count_visible_locations_for_term(SPOTON_VISUALISATION_LOCATION_CPT, 'vips_groups_' . SPOTON_VISUALISATION_LOCATION_CPT, $term->term_id);
        }

        return $terms;
    }

    /**
     * Count visible locations for a specific term (locations with coordinates).
     *
     * @since 1.0.0
     * @param string $post_type Post type.
     * @param string $taxonomy Taxonomy name.
     * @param int $term_id Term ID.
     * @return int Number of visible locations.
     */
    private function count_visible_locations_for_term(string $post_type, string $taxonomy, int $term_id): int {
        // First get all posts with the meta key and taxonomy term
        $query = new \WP_Query([
            'post_type' => $post_type,
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_query' => [
                [
                    'key' => 'spoton_custom_address',
                    'compare' => 'EXISTS'
                ]
            ],
            'tax_query' => [
                [
                    'taxonomy' => $taxonomy,
                    'field' => 'term_id',
                    'terms' => [$term_id]
                ]
            ]
        ]);

        if (empty($query->posts)) {
            return 0;
        }

        // Now manually check which posts have valid coordinates
        $valid_count = 0;
        foreach ($query->posts as $post_id) {
            $address_data = get_post_meta($post_id, 'spoton_custom_address', true);
            
            // Check if coordinates exist and are not empty
            if (!empty($address_data['spoton_custom_address_latitude']) && 
                !empty($address_data['spoton_custom_address_longitude'])) {
                $valid_count++;
            }
        }

        return $valid_count;
    }

    /**
     * Get configured terms with actual post counts from visible posts.
     *
     * @since 1.0.0
     * @param string $taxonomy Taxonomy name.
     * @param array<int> $term_ids Array of term IDs from configuration.
     * @param string $post_type Post type for counting.
     * @return array<object> Array of term objects with post_count property.
     */
    private function get_configured_terms_with_post_counts(string $taxonomy, array $term_ids, string $post_type): array {
        if (empty($term_ids)) {
            return [];
        }

        $terms = get_terms([
            'taxonomy' => $taxonomy,
            'include' => $term_ids,
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC'
        ]);

        if (is_wp_error($terms)) {
            return [];
        }

        // Calculate actual post counts for visible posts
        foreach ($terms as $term) {
            $term->post_count = $this->count_visible_posts_for_term($post_type, $taxonomy, $term->term_id);
        }

        return $terms;
    }

    /**
     * Count visible posts for a specific term.
     *
     * @since 1.0.0
     * @param string $post_type Post type.
     * @param string $taxonomy Taxonomy name.
     * @param int $term_id Term ID.
     * @return int Number of visible posts.
     */
    private function count_visible_posts_for_term(string $post_type, string $taxonomy, int $term_id): int {
        $query = new \WP_Query([
            'post_type' => $post_type,
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_query' => [
                'relation' => 'AND',
                [
                    'key' => 'spoton_coordinates',
                    'compare' => 'EXISTS'
                ],
                [
                    'key' => 'spoton_show_on_map',
                    'value' => '1',
                    'compare' => '='
                ]
            ],
            'tax_query' => [
                [
                    'taxonomy' => $taxonomy,
                    'field' => 'term_id',
                    'terms' => [$term_id]
                ]
            ]
        ]);

        return $query->found_posts;
    }

    /**
     * Get categories for a specific taxonomy (legacy method for compatibility).
     *
     * @since 1.0.0
     * @param string $taxonomy Taxonomy name.
     * @return array<object> Array of term objects.
     */
    private function get_post_type_categories(string $taxonomy): array {
        $terms = get_terms([
            'taxonomy' => $taxonomy,
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC'
        ]);

        return is_wp_error($terms) ? [] : $terms;
    }

    /**
     * Get only the configured terms for filtering (legacy method for compatibility).
     *
     * @since 1.0.0
     * @param string $taxonomy Taxonomy name.
     * @param array<int> $term_ids Array of term IDs from configuration.
     * @return array<object> Array of term objects.
     */
    private function get_configured_terms(string $taxonomy, array $term_ids): array {
        if (empty($term_ids)) {
            return [];
        }

        $terms = get_terms([
            'taxonomy' => $taxonomy,
            'include' => $term_ids,
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC'
        ]);

        return is_wp_error($terms) ? [] : $terms;
    }

    /**
     * Get related posts count for a location.
     *
     * @since 1.0.0
     * @param int $location_id Location post ID.
     * @return int Number of related posts.
     */
    private function get_location_posts_count(int $location_id): int {
        $linked_posts_data = get_post_meta($location_id, 'spoton_post_box', true);
        
        if (empty($linked_posts_data)) {
            return 0;
        }
        
        $post_ids = unserialize($linked_posts_data);
        
        if (!is_array($post_ids)) {
            return 0;
        }
        
        $published_count = 0;
        foreach ($post_ids as $post_id) {
            $post = get_post($post_id);
            if ($post && $post->post_status === 'publish') {
                $published_count++;
            }
        }
        
        return $published_count;
    }
}
