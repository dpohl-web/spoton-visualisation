<?php

namespace Spoton_Visualisation\Classes;

/**
 * Unified card renderer for posts and locations
 * Provides consistent card layout across different contexts
 *
 * @since 1.0.0
 * @package spoton-visualisation
 */
class Spoton_Card_Renderer {

    /**
     * Array of posts/locations to render
     *
     * @since 1.0.0
     * @var array<\WP_Post|array>
     */
    private array $items;

    /**
     * Configuration options for rendering
     *
     * @since 1.0.0
     * @var array<string, mixed>
     */
    private array $config;

    /**
     * Default configuration
     *
     * @since 1.0.0
     * @var array<string, mixed>
     */
    private array $default_config = [
        'show_map_icon' => false,
        'show_badges' => false,
        'show_excerpt' => true,
        'show_stats' => false,
        'show_actions' => true,
        'map_type' => 'related',
        'posts_string' => 'Posts',
        'grid_class' => 'spoton-cards-grid',
        'container_class' => 'spoton-cards-container',
        'enable_map_interaction' => false
    ];

    /**
     * Initialize the card renderer
     *
     * @since 1.0.0
     * @param array<\WP_Post|array> $items Array of WP_Post objects or prepared data arrays
     * @param array<string, mixed> $config Configuration options
     */
    public function __construct(array $items, array $config = []) {
        $this->items = $items;
        $this->config = array_merge($this->default_config, $config);
    }

    /**
     * Render the cards and return HTML string
     *
     * @since 1.0.0
     * @return string HTML output
     */
    public function render(): string {
        if (empty($this->items)) {
            return '<p>' . __('No items found.', 'spoton-visualisation') . '</p>';
        }

        $prepared_items = $this->prepare_items_data();

        ob_start();
        ?>
        <div class="<?php echo esc_attr($this->config['container_class']); ?>">
            <div class="<?php echo esc_attr($this->config['grid_class']); ?>">
                <?php foreach ($prepared_items as $item): ?>
                    <?php $this->render_single_card($item); ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Prepare items data for consistent structure
     *
     * @since 1.0.0
     * @return array<array<string, mixed>> Prepared items data
     */
    private function prepare_items_data(): array {
        $prepared_items = [];

        foreach ($this->items as $item) {
            if ($item instanceof \WP_Post) {
                $prepared_items[] = $this->prepare_post_data($item);
            } elseif (is_array($item)) {
                $prepared_items[] = $this->prepare_array_data($item);
            }
        }

        return $prepared_items;
    }

    /**
     * Prepare WP_Post object data
     *
     * @since 1.0.0
     * @param \WP_Post $post WordPress post object
     * @return array<string, mixed> Prepared post data
     */
    private function prepare_post_data(\WP_Post $post): array {
        $post_type_obj = get_post_type_object($post->post_type);
        
        // Get custom marker data if available
        $marker_icon_id = (int) get_post_meta($post->ID, 'spoton_marker_icon_id', true);
        $use_custom_marker = (bool) get_post_meta($post->ID, 'spoton_use_custom_marker', true);
        $logo_id = (int) get_post_meta($post->ID, 'spoton_marker_logo_id', true);
        $use_logo = (bool) get_post_meta($post->ID, 'spoton_use_marker_logo', true);

        // Determine icon data
        $has_custom_icon = false;
        $icon_url = '';
        
        if ($use_custom_marker && $marker_icon_id) {
            $icon_url = wp_get_attachment_image_url($marker_icon_id, 'thumbnail');
            $has_custom_icon = !empty($icon_url);
        } elseif ($use_logo && $logo_id) {
            $icon_url = wp_get_attachment_image_url($logo_id, 'thumbnail');
            $has_custom_icon = !empty($icon_url);
        }

        // Get terms for badges
        $term_names = [];
        if ($this->config['show_badges']) {
            $taxonomies = get_object_taxonomies($post->post_type);
            foreach ($taxonomies as $taxonomy) {
                $terms = wp_get_post_terms($post->ID, $taxonomy);
                if (!empty($terms) && !is_wp_error($terms)) {
                    $term_names = array_merge($term_names, wp_list_pluck($terms, 'name'));
                }
            }
        }

        return [
            'id' => $post->ID,
            'title' => $post->post_title,
            'url' => get_permalink($post->ID),
            'excerpt' => get_the_excerpt($post->ID),
            'hasCustomIcon' => $has_custom_icon,
            'iconUrl' => $icon_url,
            'termNames' => array_unique($term_names),
            'postType' => $post_type_obj ? $post_type_obj->labels->singular_name : ucfirst($post->post_type),
            'postsCount' => 0 // Not applicable for related posts
        ];
    }

    /**
     * Prepare array data (already prepared from shortcodes)
     *
     * @since 1.0.0
     * @param array<string, mixed> $item_data Array data
     * @return array<string, mixed> Prepared item data
     */
    private function prepare_array_data(array $item_data): array {
        // Ensure all required fields exist with defaults
        return array_merge([
            'id' => 0,
            'title' => '',
            'url' => '',
            'excerpt' => '',
            'hasCustomIcon' => false,
            'iconUrl' => '',
            'termNames' => [],
            'postType' => '',
            'postsCount' => 0
        ], $item_data);
    }

    /**
     * Render a single card
     *
     * @since 1.0.0
     * @param array<string, mixed> $item Prepared item data
     * @return void
     */
    private function render_single_card(array $item): void {
        $location_id_attr = $this->config['enable_map_interaction'] ? 'data-location-id="' . esc_attr($item['id']) . '"' : '';
        
        $card_classes = 'spoton-location-card spoton-visible';
        ?>
        <div class="<?php echo esc_attr($card_classes); ?>" <?php echo $location_id_attr; ?>>
            <div class="spoton-card-top">
                <!-- Card Header with Map Icon -->
                <div class="spoton-card-header">
                    <div class="spoton-card-header-content">
                        <?php if ($this->config['show_map_icon']): ?>
                            <div class="spoton-card-map-icon">
                                <?php if ($item['hasCustomIcon'] && !empty($item['iconUrl'])): ?>
                                    <img src="<?php echo esc_url($item['iconUrl']); ?>" alt="Custom Marker" class="spoton-custom-map-icon">
                                <?php else: ?>
                                    <div class="spoton-default-map-icon">📍</div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <h3 class="spoton-card-title">
                            <a href="<?php echo esc_url($item['url']); ?>">
                                <?php echo esc_html($item['title']); ?>
                            </a>
                        </h3>
                    </div>
                    
                    <?php if ($this->config['show_badges'] && !empty($item['termNames'])): ?>
                        <div class="spoton-card-badges">
                            <?php foreach ($item['termNames'] as $termName): ?>
                                <span class="spoton-card-badge">
                                    <?php echo esc_html($termName); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Card Content -->
                <div class="spoton-card-content">
                    <?php if ($this->config['show_excerpt'] && !empty($item['excerpt'])): ?>
                        <div class="spoton-card-excerpt">
                            <?php echo esc_html(wp_trim_words($item['excerpt'], 20)); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="spoton-card-bottom">
                <?php if ($this->config['show_stats'] && isset($item['postsCount']) && $item['postsCount'] > 0): ?>
                    <div class="spoton-card-stats">
                        <div class="spoton-stat-item">
                            <span class="spoton-stat-number"><?php echo $item['postsCount']; ?></span>
                            <span class="spoton-stat-label"><?php echo esc_html($this->config['posts_string']); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if ($this->config['show_actions']): ?>
                    <!-- Card Actions -->
                    <div class="spoton-card-actions">
                        <?php if ($this->config['enable_map_interaction']): ?>
                            <button class="spoton-card-button spoton-zoom-to-marker" data-location-id="<?php echo $item['id']; ?>">
                                <span class="spoton-button-icon">🗺️</span>
                                <?php _e('Show on map', 'spoton-visualisation'); ?>
                            </button>
                        <?php endif; ?>
                        
                        <a href="<?php echo esc_url($item['url']); ?>" class="spoton-card-button spoton-card-link">
                            <span class="spoton-button-icon">👁️</span>
                            <?php 
                            if ($this->config['map_type'] === 'locations') {
                                _e('View details', 'spoton-visualisation');
                            } else {
                                _e('Read More', 'spoton-visualisation');
                            }
                            ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }

}
