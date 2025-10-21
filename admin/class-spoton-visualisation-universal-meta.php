<?php

namespace Spoton_Visualisation\Admin;

/**
 * Universal coordinates and marker meta box for any post type.
 *
 * @since 1.0.0
 * @package spoton-visualisation
 */
class Spoton_Visualisation_Universal_Meta {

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
     * Initialize the class
     *
     * @since 1.0.0
     * @param string $plugin_name Plugin name
     * @param string $version Plugin version
     */
    public function __construct(string $plugin_name = '', string $version = '') {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    /**
     * Register all hooks for universal meta functionality
     *
     * @since 1.0.0
     * @return void
     */
    public function register_hooks(): void {
        add_action('add_meta_boxes', [$this, 'add_meta_boxes']);
        add_action('save_post', [$this, 'save_meta_box_data']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_scripts']);
    }

    /**
     * Enqueue admin scripts for post editors with configured post types
     *
     * @since 1.0.0
     * @param string $hook_suffix Current admin page
     * @return void
     */
    public function enqueue_admin_scripts(string $hook_suffix): void {
        // Only load on post.php and post-new.php (post editors)
        if (!in_array($hook_suffix, ['post.php', 'post-new.php'])) {
            return;
        }

        global $post;
        if (!$post) {
            return;
        }

        // Check if current post type is configured for coordinates
        $configurations = get_option('spoton_post_type_configs', []);
        $configured_post_types = [];
        
        foreach ($configurations as $config) {
            if (!empty($config['post_type'])) {
                $configured_post_types[] = $config['post_type'];
            }
        }

        // Only enqueue if current post type is configured
        if (!in_array($post->post_type, $configured_post_types)) {
            return;
        }

        // Enqueue WordPress media uploader
        wp_enqueue_media();

        // Enqueue Leaflet for mini map
        wp_enqueue_script(
            'leaflet_js',
            'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
            [],
            $this->version,
            true
        );

        wp_enqueue_style(
            'leaflet_css',
            'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
            [],
            $this->version
        );

        // Enqueue meta box specific JavaScript
        wp_enqueue_script(
            'spoton_meta_box_js',
            plugin_dir_url(__FILE__) . '../js/spoton-visualisation-meta-box.js',
            ['jquery', 'media-upload'],
            $this->version,
            true
        );

        // Enqueue meta box CSS
        wp_enqueue_style(
            'spoton_meta_box_css',
            plugin_dir_url(__FILE__) . '../css/spoton-meta-box.css',
            [],
            $this->version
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
                    'enterAddress' => __('Please enter an address', 'spoton-visualisation'),
                    'noMarkerSelected' => __('No custom marker selected', 'spoton-visualisation')
                ]
            ]
        );
    }

    /**
     * Add meta boxes to configured post types.
     *
     * @since 1.0.0
     * @return void
     */
    public function add_meta_boxes(): void {
        $configurations = get_option('spoton_post_type_configs', []);
        $post_types_with_coords = [];

        // Collect all post types that need coordinate fields
        foreach ($configurations as $config) {
            if (!empty($config['post_type'])) {
                $post_types_with_coords[] = $config['post_type'];
            }
        }

        $post_types_with_coords = array_unique($post_types_with_coords);

        // Add meta boxes to each configured post type
        foreach ($post_types_with_coords as $post_type) {
            add_meta_box(
                'spoton_universal_coordinates',
                __('Map Coordinates & Marker', 'spoton-visualisation'),
                [$this, 'render_coordinates_meta_box'],
                $post_type,
                'side',
                'default'
            );
        }
    }

    /**
     * Enhanced meta box rendering with show on map checkbox
     *
     * @since 1.0.0
     * @param \WP_Post $post The current post object.
     * @return void
     */
    public function render_coordinates_meta_box(\WP_Post $post): void {
        wp_nonce_field('spoton_universal_coordinates_nonce', 'spoton_universal_coordinates_nonce_field');

        // Get saved values
        $coordinates = get_post_meta($post->ID, 'spoton_coordinates', true);
        $marker_icon_id = (int) get_post_meta($post->ID, 'spoton_marker_icon_id', true);
        $use_custom_marker = (bool) get_post_meta($post->ID, 'spoton_use_custom_marker', true);
        $show_on_map = (bool) get_post_meta($post->ID, 'spoton_show_on_map', true); // New checkbox value

        // Address fields
        $address_line1 = get_post_meta($post->ID, 'spoton_address_line1', true);
        $address_line2 = get_post_meta($post->ID, 'spoton_address_line2', true);

        $latitude = $coordinates['latitude'] ?? '';
        $longitude = $coordinates['longitude'] ?? '';
        ?>
        <div class="spoton-universal-meta-container">
            
            <!-- Show on Map Option -->
            <div class="spoton-map-visibility-section">
                <h4><?php _e('Map Visibility', 'spoton-visualisation'); ?></h4>
                
                <p>
                    <label>
                        <input type="checkbox" 
                               name="spoton_show_on_map" 
                               id="spoton-show-on-map" 
                               value="1" 
                               <?php checked($show_on_map, true); ?>>
                        <?php _e('Show this post on the map', 'spoton-visualisation'); ?>
                    </label>
                </p>
                
                <p class="description">
                    <?php _e('Check this box to include this post in map displays. You must also set coordinates below.', 'spoton-visualisation'); ?>
                </p>
            </div>

            <!-- Address Section -->
            <div class="spoton-address-section">
                <h4><?php _e('Address', 'spoton-visualisation'); ?></h4>
                
                <p>
                    <label for="spoton_address_line1"><?php _e('Address Line 1:', 'spoton-visualisation'); ?></label>
                    <input type="text" 
                           id="spoton_address_line1" 
                           name="spoton_address_line1" 
                           value="<?php echo esc_attr($address_line1); ?>" 
                           class="widefat"
                           placeholder="<?php _e('Street, House Number', 'spoton-visualisation'); ?>">
                </p>
                
                <p>
                    <label for="spoton_address_line2"><?php _e('Address Line 2:', 'spoton-visualisation'); ?></label>
                    <input type="text" 
                           id="spoton_address_line2" 
                           name="spoton_address_line2" 
                           value="<?php echo esc_attr($address_line2); ?>" 
                           class="widefat"
                           placeholder="<?php _e('Postal Code, City', 'spoton-visualisation'); ?>">
                </p>

                <p>
                    <button type="button" class="button button-primary" id="spoton-refresh-map">
                        <?php _e('Set Marker from Address', 'spoton-visualisation'); ?>
                    </button>
                </p>
            </div>

            <!-- Coordinates Section -->
            <div class="spoton-coordinates-section">
                <h4><?php _e('Coordinates', 'spoton-visualisation'); ?></h4>
                
                <p>
                    <label for="spoton_latitude"><?php _e('Latitude:', 'spoton-visualisation'); ?></label>
                    <input type="number" 
                           id="spoton_latitude" 
                           name="spoton_latitude" 
                           value="<?php echo esc_attr($latitude); ?>" 
                           step="any" 
                           class="widefat"
                           placeholder="e.g. 52.520008">
                </p>
                
                <p>
                    <label for="spoton_longitude"><?php _e('Longitude:', 'spoton-visualisation'); ?></label>
                    <input type="number" 
                           id="spoton_longitude" 
                           name="spoton_longitude" 
                           value="<?php echo esc_attr($longitude); ?>" 
                           step="any" 
                           class="widefat"
                           placeholder="e.g. 13.404954">
                </p>

                <p class="description">
                    <?php _e('Enter coordinates manually, use the address fields above, or drag the marker on the map.', 'spoton-visualisation'); ?>
                </p>

                <!-- Interactive Map Container -->
                <div id="spoton-maplocation" style="height: 300px; width: 100%; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px;"></div>
                
                <p class="description" style="font-style: italic; color: #666;">
                    <?php _e('Drag the red marker to adjust the exact position.', 'spoton-visualisation'); ?>
                </p>
            </div>

            <!-- Marker Icon Section -->
            <div class="spoton-marker-section">
                <h4><?php _e('Custom Marker Icon', 'spoton-visualisation'); ?></h4>
                
                <div class="spoton-marker-preview">
                    <?php if ($marker_icon_id): ?>
                        <?php echo wp_get_attachment_image($marker_icon_id, 'thumbnail', false, [
                            'class' => 'spoton-marker-preview-image',
                            'id' => 'spoton-marker-preview'
                        ]); ?>
                    <?php else: ?>
                        <div class="spoton-no-marker">
                            <p><?php _e('No custom marker selected', 'spoton-visualisation'); ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="spoton-marker-actions">
                    <button type="button" class="button" id="spoton-upload-marker-icon">
                        <?php _e('Upload Marker Icon', 'spoton-visualisation'); ?>
                    </button>
                    
                    <button type="button" class="button" id="spoton-remove-marker-icon" 
                            <?php echo $marker_icon_id ? '' : 'style="display:none;"'; ?>>
                        <?php _e('Remove Icon', 'spoton-visualisation'); ?>
                    </button>
                </div>

                <p>
                    <label>
                        <input type="checkbox" 
                               name="spoton_use_custom_marker" 
                               id="spoton-use-custom-marker" 
                               value="1" 
                               <?php checked($use_custom_marker, true); ?>>
                        <?php _e('Use custom marker icon on map', 'spoton-visualisation'); ?>
                    </label>
                </p>

                <p class="description">
                    <?php _e('Recommended size: 32x32 pixels. Supported formats: PNG, JPG, SVG', 'spoton-visualisation'); ?>
                </p>

                <input type="hidden" name="spoton_marker_icon_id" id="spoton-marker-icon-id" value="<?php echo esc_attr($marker_icon_id); ?>">
            </div>
        </div>

        <style>
        .spoton-coordinate-tools {
            margin: 10px 0;
        }
        .spoton-coordinate-tools .button {
            margin-right: 5px;
            margin-bottom: 5px;
        }
        .spoton-marker-preview {
            margin: 10px 0;
            min-height: 60px;
            border: 1px dashed #ddd;
            padding: 10px;
            text-align: center;
            background: #f9f9f9;
        }
        .spoton-marker-preview-image {
            max-width: 100px;
            height: auto;
        }
        .spoton-no-marker {
            color: #666;
            font-style: italic;
        }
        .spoton-marker-actions .button {
            margin-right: 5px;
        }
        #spoton-maplocation {
            border-radius: 4px;
        }
        .spoton-map-visibility-section {
            border: 2px solid #0073aa;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 20px;
            background: #f0f8ff;
        }
        .spoton-map-visibility-section h4 {
            margin-top: 0;
            color: #0073aa;
        }
        .spoton-map-visibility-section label {
            font-weight: 600;
            color: #333;
        }
        .spoton-address-section,
        .spoton-coordinates-section,
        .spoton-marker-section {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e1e1e1;
        }
        .spoton-marker-section:last-child {
            border-bottom: none;
        }
        </style>
        <?php
    }

    /**
     * Save meta box data including show on map checkbox
     *
     * @since 1.0.0
     * @param int $post_id The post ID.
     * @return void
     */
    public function save_meta_box_data(int $post_id): void {
        // Security checks
        if (!isset($_POST['spoton_universal_coordinates_nonce_field'])) {
            return;
        }

        if (!wp_verify_nonce($_POST['spoton_universal_coordinates_nonce_field'], 'spoton_universal_coordinates_nonce')) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Save show on map checkbox
        $show_on_map = isset($_POST['spoton_show_on_map']) ? 1 : 0;
        update_post_meta($post_id, 'spoton_show_on_map', $show_on_map);

        // Save coordinates
        $latitude = sanitize_text_field($_POST['spoton_latitude'] ?? '');
        $longitude = sanitize_text_field($_POST['spoton_longitude'] ?? '');

        if (!empty($latitude) && !empty($longitude)) {
            $coordinates = [
                'latitude' => (float) $latitude,
                'longitude' => (float) $longitude
            ];
            update_post_meta($post_id, 'spoton_coordinates', $coordinates);
        } else {
            delete_post_meta($post_id, 'spoton_coordinates');
        }

        // Save address fields
        $address_line1 = sanitize_text_field($_POST['spoton_address_line1'] ?? '');
        $address_line2 = sanitize_text_field($_POST['spoton_address_line2'] ?? '');

        update_post_meta($post_id, 'spoton_address_line1', $address_line1);
        update_post_meta($post_id, 'spoton_address_line2', $address_line2);

        // Save marker settings
        $marker_icon_id = (int) ($_POST['spoton_marker_icon_id'] ?? 0);
        $use_custom_marker = isset($_POST['spoton_use_custom_marker']) ? 1 : 0;

        update_post_meta($post_id, 'spoton_marker_icon_id', $marker_icon_id);
        update_post_meta($post_id, 'spoton_use_custom_marker', $use_custom_marker);
    }
}
