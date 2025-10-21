<?php

namespace Spoton_Visualisation\Admin;

use Exception;

/**
 * Enhanced admin functionality with settings page for post type configurations.
 *
 * @since 1.0.0
 * @package spoton-visualisation
 */
class Spoton_Visualisation_Settings {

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
     * Option name for storing configurations.
     *
     * @since 1.0.0
     * @var string
     */
    private string $option_name = 'spoton_post_type_configs';

    /**
     * Initialize the settings functionality.
     *
     * @since 1.0.0
     * @param string $plugin_name The plugin name.
     * @param string $version The plugin version.
     */
    public function __construct(string $plugin_name, string $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    /**
     * Add settings page to admin menu with ADMIN capability.
     *
     * @since 1.0.0
     * @return void
     */
    public function add_settings_page(): void {
        add_submenu_page(
            'edit.php?post_type=' . SPOTON_VISUALISATION_LOCATION_CPT,
            __('Post Type Maps', 'spoton-visualisation'),
            __('⚡ Post Type Maps', 'spoton-visualisation'),
            'manage_options', // ZURÜCK ZU: 'manage_options' für Settings
            'spoton-post-type-maps',
            [$this, 'render_settings_page']
        );
    }

    /**
     * Enhanced enqueue styles for settings page
     *
     * @since 1.0.0
     * @param string $hook_suffix The current admin page hook
     * @return void
     */
    public function enqueue_admin_scripts(string $hook_suffix): void {
        // Settings page specific styles and scripts
        if ($hook_suffix === 'spoton_location_cpt_page_spoton-post-type-maps') {
            wp_enqueue_style(
                $this->plugin_name . '_settings',
                plugin_dir_url(__FILE__) . 'css/spoton-settings.css',
                [],
                $this->version,
                'all'
            );

            wp_enqueue_script(
                $this->plugin_name . '_settings_js',
                plugin_dir_url(__FILE__) . 'js/spoton-visualisation-settings.js',
                ['jquery'],
                $this->version,
                true
            );

            // Localize script for AJAX
            wp_localize_script(
                $this->plugin_name . '_settings_js',
                'spotonSettingsAjax',
                [
                    'ajaxurl' => admin_url('admin-ajax.php'),
                    'nonce' => wp_create_nonce('spoton_admin_nonce'),
                    'strings' => [
                        'confirmDelete' => __('Are you sure you want to delete this configuration?', 'spoton-visualisation'),
                        'copied' => __('Copied!', 'spoton-visualisation'),
                        'copyError' => __('Copy failed', 'spoton-visualisation')
                    ]
                ]
            );
        }
    }

    /**
     * Register settings and fields.
     *
     * @since 1.0.0
     * @return void
     */
    public function register_settings(): void {
        register_setting(
            'spoton_post_type_settings',
            $this->option_name,
            [$this, 'sanitize_settings']
        );

        add_settings_section(
            'spoton_post_type_configs_section',
            __('Post Type Map Configurations', 'spoton-visualisation'),
            [$this, 'render_section_description'],
            'spoton-post-type-maps'
        );
    }

    /**
     * Render the modern settings page.
     *
     * @since 1.0.0
     * @return void
     */
    public function render_settings_page(): void {
        $configurations = get_option($this->option_name, []);
?>
        <div class="wrap spoton-settings-wrap">
            <!-- Modern Header -->
            <div class="spoton-settings-header">
                <h1>⚡ <?php _e('Post Type Map Configurations', 'spoton-visualisation'); ?></h1>
                <p class="spoton-settings-subtitle"><?php _e('Create and manage dynamic map configurations for different post types', 'spoton-visualisation'); ?></p>
            </div>

            <div class="spoton-settings-container">
                <!-- Existing Configurations -->
                <div class="spoton-existing-configs">
                    <div class="spoton-section-header">
                        <h2><?php _e('🗂️ Existing Configurations', 'spoton-visualisation'); ?></h2>
                        <span class="spoton-config-count"><?php echo count($configurations); ?> <?php _e('configurations', 'spoton-visualisation'); ?></span>
                    </div>
                    <div class="spoton-configs-content">
                        <?php $this->render_existing_configurations($configurations); ?>
                    </div>
                </div>

                <!-- Add New Configuration -->
                <div class="spoton-new-config">
                    <div class="spoton-section-header">
                        <h2><?php _e('➕ Add New Configuration', 'spoton-visualisation'); ?></h2>
                        <span class="spoton-section-badge"><?php _e('Create', 'spoton-visualisation'); ?></span>
                    </div>
                    <div class="spoton-form-content">
                        <?php $this->render_new_configuration_form(); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php
    }

    /**
     * Render existing configurations with modern card design.
     *
     * @since 1.0.0
     * @param array<string, mixed> $configurations Array of existing configurations.
     * @return void
     */
    private function render_existing_configurations(array $configurations): void {
        if (empty($configurations)) {
            ?>
            <div class="spoton-empty-state">
                <div class="spoton-empty-icon">📋</div>
                <h3><?php _e('No configurations found', 'spoton-visualisation'); ?></h3>
                <p><?php _e('Create your first configuration to get started with dynamic post type maps', 'spoton-visualisation'); ?></p>
            </div>
            <?php
            return;
        }

    ?>
        <div class="spoton-configs-grid">
            <?php foreach ($configurations as $config_id => $config): ?>
                <div class="spoton-config-card" data-config-id="<?php echo esc_attr($config_id); ?>">
                    <div class="spoton-config-card-header">
                        <h3 class="spoton-config-name"><?php echo esc_html($config['name'] ?? ''); ?></h3>
                        <div class="spoton-config-actions">
                            <button type="button" class="spoton-action-btn spoton-edit-btn edit-config" data-config-id="<?php echo esc_attr($config_id); ?>" title="<?php _e('Edit Configuration', 'spoton-visualisation'); ?>">
                                ✏️
                            </button>
                            <button type="button" class="spoton-action-btn spoton-delete-btn delete-config" data-config-id="<?php echo esc_attr($config_id); ?>" title="<?php _e('Delete Configuration', 'spoton-visualisation'); ?>">
                                🗑️
                            </button>
                        </div>
                    </div>
                    
                    <div class="spoton-config-card-body">
                        <div class="spoton-config-detail">
                            <span class="spoton-detail-label"><?php _e('Post Type:', 'spoton-visualisation'); ?></span>
                            <span class="spoton-detail-value"><?php echo esc_html($config['post_type'] ?? ''); ?></span>
                        </div>
                        
                        <?php if (!empty($config['taxonomy'])): ?>
                        <div class="spoton-config-detail">
                            <span class="spoton-detail-label"><?php _e('Taxonomy:', 'spoton-visualisation'); ?></span>
                            <span class="spoton-detail-value"><?php echo esc_html($config['taxonomy']); ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($config['terms'])): ?>
                        <div class="spoton-config-detail">
                            <span class="spoton-detail-label"><?php _e('Terms:', 'spoton-visualisation'); ?></span>
                            <div class="spoton-terms-list">
                                <?php
                                foreach ($config['terms'] as $term_id) {
                                    $term = get_term($term_id);
                                    if ($term && !is_wp_error($term)) {
                                        echo '<span class="spoton-term-badge">' . esc_html($term->name) . '</span>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="spoton-config-card-footer">
                        <div class="spoton-shortcode-section">
                            <label class="spoton-shortcode-label"><?php _e('Shortcode:', 'spoton-visualisation'); ?></label>
                            <div class="spoton-shortcode-container">
                                <code class="spoton-shortcode-display">[spoton_post_type_map config="<?php echo esc_attr($config_id); ?>"]</code>
                                <button type="button" class="spoton-copy-btn copy-shortcode" data-shortcode="[spoton_post_type_map config=&quot;<?php echo esc_attr($config_id); ?>&quot;]">
                                    📋 <?php _e('Copy', 'spoton-visualisation'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php
    }

    /**
 * Render new configuration form with CORRECTED action
 */
private function render_new_configuration_form(): void {
    $post_types = $this->get_available_post_types();
?>
    <!-- GEÄNDERT: Form sendet jetzt an admin-post.php -->
    <form method="post" action="<?php echo admin_url('admin-post.php'); ?>" class="spoton-config-form">
        <input type="hidden" name="action" value="spoton_save_config">
        <?php wp_nonce_field('spoton_save_config', 'spoton_config_nonce'); ?>

        <div class="spoton-form-grid">
            <div class="spoton-form-field">
                <label for="config_name" class="spoton-form-label">
                    <span class="spoton-label-icon">🏷️</span>
                    <?php _e('Configuration Name', 'spoton-visualisation'); ?>
                    <span class="spoton-required">*</span>
                </label>
                <input type="text" id="config_name" name="config_name" class="spoton-form-input" required placeholder="<?php _e('Enter a descriptive name', 'spoton-visualisation'); ?>">
                <p class="spoton-form-description"><?php _e('Give this configuration a descriptive name.', 'spoton-visualisation'); ?></p>
            </div>

            <div class="spoton-form-field">
                <label for="post_type_select" class="spoton-form-label">
                    <span class="spoton-label-icon">📝</span>
                    <?php _e('Post Type', 'spoton-visualisation'); ?>
                    <span class="spoton-required">*</span>
                </label>
                <select id="post_type_select" name="post_type" class="spoton-form-select" required>
                    <option value=""><?php _e('Select Post Type', 'spoton-visualisation'); ?></option>
                    <?php foreach ($post_types as $post_type): ?>
                        <option value="<?php echo esc_attr($post_type->name); ?>">
                            <?php echo esc_html($post_type->labels->name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="spoton-form-field">
                <label for="taxonomy_select" class="spoton-form-label">
                    <span class="spoton-label-icon">🏷️</span>
                    <?php _e('Taxonomy', 'spoton-visualisation'); ?>
                </label>
                <select id="taxonomy_select" name="taxonomy" class="spoton-form-select" disabled>
                    <option value=""><?php _e('Select Post Type first', 'spoton-visualisation'); ?></option>
                </select>
            </div>

            <div class="spoton-form-field">
                <label for="terms_select" class="spoton-form-label">
                    <span class="spoton-label-icon">🎯</span>
                    <?php _e('Terms', 'spoton-visualisation'); ?>
                </label>
                <select id="terms_select" name="terms[]" multiple class="spoton-form-select spoton-multi-select" disabled>
                    <option value=""><?php _e('Select Taxonomy first', 'spoton-visualisation'); ?></option>
                </select>
                <p class="spoton-form-description"><?php _e('Hold Ctrl/Cmd to select multiple terms.', 'spoton-visualisation'); ?></p>
            </div>

            <div class="spoton-form-field spoton-full-width">
                <label for="posts_string" class="spoton-form-label">
                    <span class="spoton-label-icon">📊</span>
                    <?php _e('Label for Related Items', 'spoton-visualisation'); ?>
                </label>
                <input type="text" id="posts_string" name="posts_string" class="spoton-form-input" value="Related Posts" placeholder="<?php _e('e.g., Articles, Events, Products', 'spoton-visualisation'); ?>">
                <p class="spoton-form-description"><?php _e('Label used for related posts display (e.g., "Articles", "Events", "Products").', 'spoton-visualisation'); ?></p>
            </div>
        </div>

        <div class="spoton-form-actions">
            <button type="submit" name="save_config" class="spoton-primary-btn">
                <span class="spoton-btn-icon">💾</span>
                <?php _e('Save Configuration', 'spoton-visualisation'); ?>
            </button>
            <button type="button" class="spoton-secondary-btn" onclick="document.querySelector('.spoton-config-form').reset();">
                <span class="spoton-btn-icon">🔄</span>
                <?php _e('Reset Form', 'spoton-visualisation'); ?>
            </button>
        </div>
    </form>
<?php
}

/**
 * Handle form submission via admin-post.php
 *
 * @since 1.0.0
 * @return void
 */
public function handle_form_submission(): void {
    // Debug logging
    error_log('SpotOn: admin-post form submission detected');
    error_log('SpotOn: POST data: ' . print_r($_POST, true));

    // Nonce verification
    if (!wp_verify_nonce($_POST['spoton_config_nonce'], 'spoton_save_config')) {
        wp_die(__('Security check failed.', 'spoton-visualisation'));
    }

    // Capability check
    if (!current_user_can('manage_options')) {
        wp_die(__('You do not have permission to perform this action.', 'spoton-visualisation'));
    }

    // Validate required fields
    $config_name = sanitize_text_field($_POST['config_name'] ?? '');
    $post_type = sanitize_text_field($_POST['post_type'] ?? '');
    $taxonomy = sanitize_text_field($_POST['taxonomy'] ?? '');
    $terms = array_map('intval', $_POST['terms'] ?? []);
    $posts_string = sanitize_text_field($_POST['posts_string'] ?? 'Posts');

    if (empty($config_name) || empty($post_type)) {
        wp_die(__('Configuration name and post type are required.', 'spoton-visualisation'));
    }

    try {
        $configurations = get_option($this->option_name, []);
        
        $config_data = [
            'name' => $config_name,
            'post_type' => $post_type,
            'taxonomy' => $taxonomy,
            'terms' => $terms,
            'posts_string' => $posts_string
        ];

        $config_id = 'config_' . uniqid();
        $configurations[$config_id] = $config_data;
        
        $result = update_option($this->option_name, $configurations);
        
        if ($result !== false) {
            // Redirect back with success message
            $redirect_url = add_query_arg([
                'page' => 'spoton-post-type-maps',
                'post_type' => SPOTON_VISUALISATION_LOCATION_CPT,
                'message' => 'config_saved',
                'type' => 'success'
            ], admin_url('edit.php'));
            
            wp_redirect($redirect_url);
            exit;
        } else {
            wp_die(__('Failed to save configuration.', 'spoton-visualisation'));
        }
    } catch (Exception $e) {
        error_log('SpotOn Settings Error: ' . $e->getMessage());
        wp_die(__('An error occurred while saving.', 'spoton-visualisation'));
    }
}

    /**
     * Get available post types for selection.
     *
     * @since 1.0.0
     * @return array<\WP_Post_Type> Array of post type objects.
     */
    private function get_available_post_types(): array {
        $post_types = get_post_types([
            'public' => true,
            'exclude_from_search' => false
        ], 'objects');

        // Remove attachment and our location post type
        unset($post_types['attachment']);
        unset($post_types[SPOTON_VISUALISATION_LOCATION_CPT]);

        return $post_types;
    }

    // ... (Rest der Methoden bleiben unverändert)

    /**
     * Handle AJAX request for getting taxonomies of a post type.
     *
     * @since 1.0.0
     * @return void
     */
    public function ajax_get_post_type_taxonomies(): void {
        check_ajax_referer('spoton_admin_nonce', 'nonce');

        $post_type = sanitize_text_field($_POST['post_type'] ?? '');

        if (empty($post_type)) {
            wp_die(__('Invalid post type.', 'spoton-visualisation'));
        }

        $taxonomies = get_object_taxonomies($post_type, 'objects');

        $response = [];
        foreach ($taxonomies as $taxonomy) {
            if ($taxonomy->public) {
                $response[] = [
                    'value' => $taxonomy->name,
                    'label' => $taxonomy->labels->name
                ];
            }
        }

        wp_send_json_success($response);
    }

    /**
     * Handle AJAX request for getting terms of a taxonomy.
     *
     * @since 1.0.0
     * @return void
     */
    public function ajax_get_taxonomy_terms(): void {
        check_ajax_referer('spoton_admin_nonce', 'nonce');

        $taxonomy = sanitize_text_field($_POST['taxonomy'] ?? '');

        if (empty($taxonomy)) {
            wp_die(__('Invalid taxonomy.', 'spoton-visualisation'));
        }

        $terms = get_terms([
            'taxonomy' => $taxonomy,
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC'
        ]);

        $response = [];
        if (!is_wp_error($terms)) {
            foreach ($terms as $term) {
                $response[] = [
                    'value' => $term->term_id,
                    'label' => $term->name . ' (' . $term->count . ')'
                ];
            }
        }

        wp_send_json_success($response);
    }

    /**
     * Sanitize settings input.
     *
     * @since 1.0.0
     * @param array<string, mixed> $input Raw input data.
     * @return array<string, mixed> Sanitized data.
     */
    public function sanitize_settings(array $input): array {
        $sanitized = [];

        foreach ($input as $key => $config) {
            if (is_array($config)) {
                $sanitized[$key] = [
                    'name' => sanitize_text_field($config['name'] ?? ''),
                    'post_type' => sanitize_text_field($config['post_type'] ?? ''),
                    'taxonomy' => sanitize_text_field($config['taxonomy'] ?? ''),
                    'terms' => array_map('intval', $config['terms'] ?? []),
                    'posts_string' => sanitize_text_field($config['posts_string'] ?? 'Posts')
                ];
            }
        }

        return $sanitized;
    }

    /**
     * Enhanced form processing with ADMIN capability check
     *
     * @since 1.0.0
     * @return void
     */
    public function process_form_submission(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            error_log('SpotOn: POST request detected');
            error_log('SpotOn: Current user: ' . wp_get_current_user()->user_login);
            error_log('SpotOn: User ID: ' . wp_get_current_user()->ID);
            error_log('SpotOn: manage_options: ' . (current_user_can('manage_options') ? 'YES' : 'NO'));
            error_log('SpotOn: edit_posts: ' . (current_user_can('edit_posts') ? 'YES' : 'NO'));
            error_log('SpotOn: POST data: ' . print_r($_POST, true));
        }
        // Check if this is our form submission
        if (!isset($_POST['save_config'])) {
            return;
        }

        // Debug logging
        error_log('SpotOn: Form submission detected by user: ' . wp_get_current_user()->user_login);
        error_log('SpotOn: User capabilities: ' . print_r(wp_get_current_user()->allcaps, true));

        // Nonce verification
        if (!wp_verify_nonce($_POST['spoton_config_nonce'], 'spoton_save_config')) {
            error_log('SpotOn: Nonce verification failed');
            $this->redirect_with_message('nonce_failed', 'error');
            return;
        }

        // ZURÜCK ZU: 'manage_options' für Settings-Funktionen
        if (!current_user_can('manage_options')) {
            error_log('SpotOn: User lacks manage_options capability');
            $this->redirect_with_message('capability_failed', 'error');
            return;
        }

        // Validate required fields
        $config_name = sanitize_text_field($_POST['config_name'] ?? '');
        $post_type = sanitize_text_field($_POST['post_type'] ?? '');
        $taxonomy = sanitize_text_field($_POST['taxonomy'] ?? '');
        $terms = array_map('intval', $_POST['terms'] ?? []);
        $posts_string = sanitize_text_field($_POST['posts_string'] ?? 'Posts');
        $edit_config_id = sanitize_text_field($_POST['edit_config_id'] ?? '');

        if (empty($config_name) || empty($post_type)) {
            $this->redirect_with_message('required_fields', 'error');
            return;
        }

        try {
            $configurations = get_option($this->option_name, []);
            
            $config_data = [
                'name' => $config_name,
                'post_type' => $post_type,
                'taxonomy' => $taxonomy,
                'terms' => $terms,
                'posts_string' => $posts_string
            ];

            if (!empty($edit_config_id) && isset($configurations[$edit_config_id])) {
                // Update existing configuration
                $configurations[$edit_config_id] = $config_data;
                $message_key = 'config_updated';
            } else {
                // Create new configuration
                $config_id = 'config_' . uniqid();
                $configurations[$config_id] = $config_data;
                $message_key = 'config_saved';
            }
            
            $result = update_option($this->option_name, $configurations);
            
            if ($result !== false) {
                $this->redirect_with_message($message_key, 'success');
            } else {
                $this->redirect_with_message('save_failed', 'error');
            }
        } catch (Exception $e) {
            error_log('SpotOn Settings Error: ' . $e->getMessage());
            $this->redirect_with_message('exception', 'error');
        }
    }

    /**
     * Redirect with message using URL parameters
     *
     * @since 1.0.0
     * @param string $message_key Message key for translation
     * @param string $type Message type (success, error, warning)
     * @return void
     */
    private function redirect_with_message(string $message_key, string $type): void {
        $redirect_url = add_query_arg([
            'page' => 'spoton-post-type-maps',
            'post_type' => SPOTON_VISUALISATION_LOCATION_CPT,
            'message' => $message_key,
            'type' => $type
        ], admin_url('edit.php'));

        wp_redirect($redirect_url);
        exit;
    }

    /**
     * Display admin notices based on URL parameters
     *
     * @since 1.0.0
     * @return void
     */
    public function display_admin_notices(): void {
        // Only show notices on our settings page
        $current_screen = get_current_screen();
        if (!$current_screen || strpos($current_screen->id, 'spoton-post-type-maps') === false) {
            return;
        }

        $message_key = $_GET['message'] ?? '';
        $type = $_GET['type'] ?? 'info';

        if (empty($message_key)) {
            return;
        }

        $messages = [
            'config_saved' => __('Configuration saved successfully!', 'spoton-visualisation'),
            'config_updated' => __('Configuration updated successfully!', 'spoton-visualisation'),
            'nonce_failed' => __('Security check failed. Please try again.', 'spoton-visualisation'),
            'capability_failed' => __('You do not have permission to save settings.', 'spoton-visualisation'),
            'required_fields' => __('Configuration name and post type are required.', 'spoton-visualisation'),
            'save_failed' => __('Failed to save configuration. Please try again.', 'spoton-visualisation'),
            'exception' => __('An error occurred while saving. Please check the error log.', 'spoton-visualisation'),
            'config_deleted' => __('Configuration deleted successfully!', 'spoton-visualisation'),
            'delete_failed' => __('Failed to delete configuration.', 'spoton-visualisation')
        ];

        $message = $messages[$message_key] ?? '';

        if (empty($message)) {
            return;
        }

        $css_class = $type === 'error' ? 'notice-error' : 'notice-success';

        printf(
            '<div class="notice %s is-dismissible"><p>%s</p></div>',
            esc_attr($css_class),
            esc_html($message)
        );
    }

    /**
     * Render section description.
     *
     * @since 1.0.0
     * @return void
     */
    public function render_section_description(): void {
        echo '<p>' . __('Create map configurations for different post types and their categories. Each configuration generates a unique shortcode.', 'spoton-visualisation') . '</p>';
    }

   /**
     * Handle AJAX request for deleting configuration with CORRECTED capability
     *
     * @since 1.0.0
     * @return void
     */
    public function ajax_delete_config(): void {
         if (!check_ajax_referer('spoton_admin_nonce', 'nonce', false)) {
            wp_send_json_error([
                'message' => __('Security check failed.', 'spoton-visualisation'),
                'error_code' => 'nonce_failed'
            ]);
        }

        if (!current_user_can('manage_options')) {
            wp_send_json_error([
                'message' => __('You do not have permission to perform this action.', 'spoton-visualisation'),
                'error_code' => 'capability_failed'
            ]);
        }

        // Validate input
        $config_id = sanitize_text_field($_POST['config_id'] ?? '');
        
        if (empty($config_id)) {
            wp_send_json_error([
                'message' => __('Invalid configuration ID.', 'spoton-visualisation'),
                'error_code' => 'invalid_id'
            ]);
        }

        // Attempt deletion
        try {
            $configurations = get_option($this->option_name, []);
            
            if (!isset($configurations[$config_id])) {
                wp_send_json_error([
                    'message' => __('Configuration not found.', 'spoton-visualisation'),
                    'error_code' => 'not_found'
                ]);
            }

            unset($configurations[$config_id]);
            $result = update_option($this->option_name, $configurations);
            
            if ($result !== false) {
                wp_send_json_success([
                    'message' => __('Configuration deleted successfully.', 'spoton-visualisation'),
                    'redirect_url' => add_query_arg([
                        'page' => 'spoton-post-type-maps',
                        'post_type' => SPOTON_VISUALISATION_LOCATION_CPT,
                        'message' => 'config_deleted',
                        'type' => 'success'
                    ], admin_url('edit.php'))
                ]);
            } else {
                wp_send_json_error([
                    'message' => __('Failed to delete configuration.', 'spoton-visualisation'),
                    'error_code' => 'delete_failed'
                ]);
            }
        } catch (Exception $e) {
            error_log('SpotOn Delete Error: ' . $e->getMessage());
            wp_send_json_error([
                'message' => __('An error occurred while deleting.', 'spoton-visualisation'),
                'error_code' => 'exception'
            ]);
        }
    }

     /**
     * Handle AJAX request for getting configuration data with CORRECTED capability
     *
     * @since 1.0.0
     * @return void
     */
    public function ajax_get_config_data(): void {
        check_ajax_referer('spoton_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('You do not have permission to access this data.', 'spoton-visualisation'));
        }

        $config_id = sanitize_text_field($_POST['config_id'] ?? '');
        
        if (empty($config_id)) {
            wp_send_json_error(__('Invalid configuration ID.', 'spoton-visualisation'));
        }

        $configurations = get_option($this->option_name, []);
        
        if (isset($configurations[$config_id])) {
            wp_send_json_success($configurations[$config_id]);
        } else {
            wp_send_json_error(__('Configuration not found.', 'spoton-visualisation'));
        }
    }
}
