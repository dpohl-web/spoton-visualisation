<?php

/**
 * The locationcpt-specific functionality of the plugin.
 *
 * @link       https://q21.de
 * @since      1.0.0
 *
 * @package    Spoton-Visualisation
 * @subpackage Spoton-Visualisation/Cpt
 */

namespace Spoton_Visualisation\Admin;

use Spoton_Visualisation\Classes\Spoton_Card_Renderer;
use WP_Post;
use WP_Query;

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
class Spoton_Visualisation_Cpt {

    protected $allowed_tags = '<p><h1><h2><h3><h4><h5><h6><div><span><ul><ol><li><br>';
    protected $allowed_editor_options = 'undo,redo, formatselect, bullist, numlist';

    public function __construct() {
    }

    /**
     * Render Meta Box Content for address
     *
     * @param WP_Post $post The post object.
     *
     * @return void    Echo of the html string;
     */
    public function spoton_display_custom_address_box(WP_Post $post): void {
        $spoton_custom_address = get_post_meta($post->ID, 'spoton_custom_address', true);
        $spoton_select_org_address_id = '';
        $spoton_custom_address_name = '';
        $spoton_custom_address_line1 = '';
        $spoton_custom_address_line2 = '';
        $spoton_custom_address_longitude = '';
        $spoton_custom_address_latitude = '';

        if (!empty($spoton_custom_address)) {
            $spoton_select_org_address_id = $spoton_custom_address['spoton_select_org_address_id'] ?? '';
            $spoton_custom_address_name = $spoton_custom_address['spoton_custom_address_name'] ?? '';
            $spoton_custom_address_line1 = $spoton_custom_address['spoton_custom_address_line1'] ?? '';
            $spoton_custom_address_line2 = $spoton_custom_address['spoton_custom_address_line2'] ?? '';
            $spoton_custom_address_longitude = $spoton_custom_address['spoton_custom_address_longitude'] ?? '';
            $spoton_custom_address_latitude = $spoton_custom_address['spoton_custom_address_latitude'] ?? '';
        }
?>
        <p><?php _e('Please enter the necessary address information. Fill at least the name or one of the address rows. And please set the marker at the map to the correct position.', 'spoton-visualisation'); ?></p>
        <div class="spoton-metabox-container">
            <div id="spoton-address-meta-box"
                class="<?php echo ($spoton_select_org_address_id === '' ? '' : 'displaynone') ?>">
                <div class="form-group">
                    <label for="spoton_custom_address_name"><?php _e('Name', 'spoton'); ?></label>
                    <input type="text" name="spoton_custom_address_name" class="form-control"
                        id="spoton_custom_address_name" value="<?php echo $spoton_custom_address_name; ?>"
                        placeholder="<?php _e('Enter the name', 'spoton'); ?>">
                </div>
                <div class="form-group">
                    <label for="spoton_custom_address_line1"><?php _e('Addressline 1', 'spoton'); ?></label>
                    <input type="text" name="spoton_custom_address_line1" class="form-control"
                        id="spoton_custom_address_line1" value="<?php echo $spoton_custom_address_line1; ?>"
                        placeholder="<?php _e('Enter the street', 'spoton'); ?>">
                </div>
                <div class="form-group">
                    <label for="spoton_custom_address_line2"><?php _e('Addressline 2', 'spoton'); ?></label>
                    <input type="text" name="spoton_custom_address_line2" class="form-control"
                        id="spoton_custom_address_line2" value="<?php echo $spoton_custom_address_line2; ?>"
                        placeholder="<?php _e('Enter the City', 'spoton'); ?>">
                </div>
                <div class="form-group">
                    <button class="btn btn-primary" type="button"
                        id="spoton-refresh-map"><?php _e('Refresh map with the address', 'spoton'); ?></button>
                </div>


                <div class="spoton-example-container">
                    <div class="row">
                        <section class="col col-12">
                            <div class="row">
                                <section class="col col-12">
                                    <div id="spoton-maplocation" style="height: 350px"></div>
                                </section>
                            </div>
                            <div class="row">
                                <section class="col col-6">
                                    <label class="input">
                                        <input id="spoton_custom_address_longitude" name="spoton_custom_address_longitude"
                                            value="<?php echo $spoton_custom_address_longitude; ?>" />
                                        <!-- @Html.TextBoxFor(m => m.Location.Latitude, new {id = "Latitude", placeholder = "Latitude"}) -->
                                    </label>
                                </section>
                                <section class="col col-6">
                                    <label class="input">
                                        <input id="spoton_custom_address_latitude" name="spoton_custom_address_latitude"
                                            value="<?php echo $spoton_custom_address_latitude; ?>" />
                                        <!-- @Html.TextBoxFor(m => m.Location.Longitude, new {id = "Longitude", placeholder = "Longitude"}) -->
                                    </label>
                                </section>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    <?php
    }


    /**
     * Render Meta Box Content for mapped posts across all post types
     *
     * Displays a multiselect dropdown organized by post type, allowing users to select
     * posts from any public post type. Admin users can see all posts, while regular
     * users can only see their own unpublished posts plus all published posts.
     *
     * @since 1.0.0
     * @param WP_Post $post The current post object being edited.
     * @return void Outputs HTML directly to the browser.
     */
    public function spoton_display_spoton_posts_box(WP_Post $post): void {
        // Get current user permissions
        $is_admin_user = $this->spoton_is_admin_user();

        // Retrieve previously selected post IDs
        $selected_post_ids_serialized = get_post_meta($post->ID, 'spoton_post_box', true);
        $selected_post_ids = !empty($selected_post_ids_serialized) ? unserialize($selected_post_ids_serialized) : [];

        // Ensure we have an array
        if (!is_array($selected_post_ids)) {
            $selected_post_ids = [];
        }

        // Get all public post types excluding attachments
        $post_types = get_post_types([
            'public' => true,
            'exclude_from_search' => false
        ], 'objects');

        // Remove attachment post type if present
        unset($post_types['attachment']);
        unset($post_types[SPOTON_VISUALISATION_LOCATION_CPT]);

    ?>
        <div class="form-group row">
            <label for="spoton-posts" class="col-12 col-md-4 col-form-label">
                <?php _e('Involved posts', 'spoton-visualisation'); ?>
            </label>
            <div class="col-12 col-md-8">
                <select class="spoton-multiselect" id="spoton-posts" name="spoton-posts[]" multiple="multiple">
                    <?php $this->render_post_type_options($post_types, $selected_post_ids, $post, $is_admin_user); ?>
                </select>
            </div>
        </div>
        <?php
    }

    /**
     * Render option groups for each post type
     *
     * @since 1.0.0
     * @param array<string, WP_Post_Type> $post_types Array of post type objects.
     * @param array<int> $selected_post_ids Array of selected post IDs.
     * @param WP_Post $current_post The current post being edited.
     * @param bool $is_admin_user Whether current user is admin.
     * @return void Outputs HTML directly.
     */
    private function render_post_type_options(array $post_types, array $selected_post_ids, WP_Post $current_post, bool $is_admin_user): void {
        foreach ($post_types as $post_type_slug => $post_type_object) {
            $posts_for_type = $this->get_posts_for_type($post_type_slug, $current_post, $is_admin_user);

            if (empty($posts_for_type)) {
                continue;
            }

            $posts_for_type = $this->replace_empty_post_title_with_unique_string_and_sort_by_title($posts_for_type);
            $post_type_label = esc_html($post_type_object->labels->name);

        ?>
            <optgroup label="<?php echo esc_attr($post_type_label); ?>">
                <?php $this->render_post_options($posts_for_type, $selected_post_ids); ?>
            </optgroup>
        <?php
        }
    }

    /**
     * Get posts for a specific post type based on user permissions
     *
     * @since 1.0.0
     * @param string $post_type_slug The post type slug.
     * @param WP_Post $current_post The current post being edited.
     * @param bool $is_admin_user Whether current user is admin.
     * @return array<WP_Post> Array of post objects.
     */
    private function get_posts_for_type(string $post_type_slug, WP_Post $current_post, bool $is_admin_user): array {
        // Get unpublished posts (own posts only for non-admins)
        $unpublished_posts_args = [
            'post_type' => $post_type_slug,
            'post_status' => ['pending', 'draft'],
            'numberposts' => -1,
            'suppress_filters' => false,
        ];

        if (!$is_admin_user) {
            $unpublished_posts_args['author'] = $current_post->post_author;
        }

        $unpublished_posts = get_posts($unpublished_posts_args);

        // Get all published posts
        $published_posts = get_posts([
            'post_type' => $post_type_slug,
            'post_status' => 'publish',
            'numberposts' => -1,
            'suppress_filters' => false,
        ]);

        return array_merge($unpublished_posts, $published_posts);
    }

    /**
     * Render individual post options
     *
     * @since 1.0.0
     * @param array<WP_Post> $posts Array of post objects.
     * @param array<int> $selected_post_ids Array of selected post IDs.
     * @return void Outputs HTML directly.
     */
    private function render_post_options(array $posts, array $selected_post_ids): void {
        foreach ($posts as $single_post) {
            $post_title = esc_html($single_post->post_title);
            $is_selected = in_array((int)$single_post->ID, $selected_post_ids, true);
            $selected_attribute = $is_selected ? 'selected="selected"' : '';

            printf(
                '<option %s value="%d">%s</option>',
                $selected_attribute,
                (int)$single_post->ID,
                $post_title
            );
        }
    }

    /**
     * Render Meta Box Content for the short summary
     *
     * @param WP_Post $post The post object.
     *
     * @return void    Echo of the html string;
     */
    public function spoton_display_spoton_summary_box(WP_Post $post): void {
        wp_nonce_field('spoton_cpt_nonce', 'spoton_cpt_nonce_field');
        $spoton_summary_box = get_post_meta($post->ID, 'spoton_summary_box', true);
        $spoton_summary = '';
        if (!empty($spoton_summary_box)) {
            $spoton_summary = isset($spoton_summary_box['spoton_summary']) ? $spoton_summary_box['spoton_summary'] : '';
        }

        ?>
        <div class="form-group row">
            <label for="spoton_summary"
                class="col-4 col-form-label"><?php _e('Summary (max 350 characters). This is required field.', 'spoton') ?></label>
            <div class="col-8 col-md-8">
                <div class="row">
                    <div class="col-12">
                        <textarea maxlength="350" name="spoton_summary" class="form-control" id="spoton_summary"
                            placeholder="<?php _e('Please insert short description.', 'spoton'); ?>"><?php echo $spoton_summary; ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    <?php
    }

    /**
     * Render Meta Box Content for the hints for the user
     *
     * @param WP_Post $post The post object.
     *
     * @return void    Echo of the html string;
     */
    public function spoton_display_spoton_mandatory_fields_box(WP_Post $post): void {
    ?>
        <div class="form-group row">
            <div class="col-8 col-md-8">
                <div class="row">
                    <div class="col-12">
                        <p>
                            <?php
                            _e('Please enter a title and content above, also select at least one of the global taxonomies and select a featured image at the right side bar before submitting for publishing. For the other fields please have a look at the respective description.', 'spoton');
                            _e('Please consider to save your changes as draft before you submit it for publishing else you might loose your changes if the validation fails.', 'spoton');
                            ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    <?php
    }

    /**
     * For adding multiple meta boxes to the specific post type
     *
     * @return void
     */
    public function spoton_add_cpt_meta_boxes(): void {
        add_meta_box('spoton_mandatory_fields_box', __('Mandatory Fields', 'spoton-visualisation'), array(
            $this,
            'spoton_display_spoton_mandatory_fields_box',
        ), SPOTON_VISUALISATION_LOCATION_CPT, 'normal', 'high');

        add_meta_box('spoton_summary_box', __('Summary', 'spoton-visualisation'), array(
            $this,
            'spoton_display_spoton_summary_box',
        ), SPOTON_VISUALISATION_LOCATION_CPT, 'normal', 'high');

        add_meta_box('spoton_address_box', __('Address', 'spoton-visualisation'), array(
            $this,
            'spoton_display_custom_address_box',
        ), SPOTON_VISUALISATION_LOCATION_CPT, 'normal', 'core');

        add_meta_box('spoton_post_box', __('Mapped Posts', 'spoton-visualisation'), array(
            $this,
            'spoton_display_spoton_posts_box',
        ), SPOTON_VISUALISATION_LOCATION_CPT, 'normal', 'core');
        add_meta_box(
            'spoton_marker_logo_metabox',
            __('Map Marker Logo', 'spoton-visualisation'),
            [$this, 'spoton_render_marker_logo_metabox'],
            SPOTON_VISUALISATION_LOCATION_CPT,
            'side',
            'default'
        );
    }

    /**
     * We want to validate the editors inputs and prevent saving and give admin feedback if we have errors.
     *
     * @param int $post_id Post ID.
     * @param array $post_data Array of unslashed post data.
     *
     * @return void
     */
    public function spoton_validate_cpt_meta(int $post_id, array $post_data): void {
        if (get_post_type($post_id) !== SPOTON_VISUALISATION_LOCATION_CPT) {
            return;
        }
        if (wp_is_post_revision($post_id)) { // If this is just a revision, don't do anything.
            return;
        }

        if (($post_data['post_status'] === 'pending') || ($post_data['post_status'] === 'publish')) {

            $validation_failed = false;

            $message = '';

            if (empty($post_data['post_title'])) {
                $message .= (strlen($message) > 0 ? ', ' : '') . __('Title can\'t be empty', 'spoton');
                $validation_failed = true;
            }

            if (empty($post_data['post_content'])) {
                $message .= (strlen($message) > 0 ? ', ' : '') . __('Description can\'t be empty', 'spoton');
                $validation_failed = true;
            }

            if (empty($_POST['spoton_summary'])) {
                $message .= (strlen($message) > 0 ? ', ' : '') . __('Summary can\'t be empty', 'spoton');
                $validation_failed = true;
            }

            if (($_POST['_thumbnail_id'] <= 0)) {
                $message .= (strlen($message) > 0 ? ', ' : '') . __('Picture can\'t be empty', 'spoton');
                $validation_failed = true;
            }

            if (empty($_POST['spoton_custom_address_name']) && empty($_POST['spoton_costum_address_line1']) && empty($_POST['spoton_custom_address_line2'])) {
                $message .= (strlen($message) > 0 ? ', ' : '') . __('Address name and address lines 1 and 2 can\'t all be empty', 'spoton');
                $validation_failed = true;
            }

            if (($_POST['spoton_custom_address_longitude'] == 9.911041259765625) && ($_POST['spoton_custom_address_latitude'] == 51.54355938420332)) {
                $message .= (strlen($message) > 0 ? ', ' : '') . __('Marker has not been set. Please set the marker on the map to the correct position', 'spoton');
                $validation_failed = true;
            }

            if (!empty($_POST['spoton_logo_checkbox']) && $_POST['spoton_logo_checkbox'] == 1 && (empty($_POST['spoton_logo']) || $_POST['spoton_logo'] == 0)) {
                $message .= (strlen($message) > 0 ? ', ' : '') . __('If you want to use the logo in the overview you have to select one.', 'spoton');
                $validation_failed = true;
            }

            if ($validation_failed) {
                $this->send_message_on_validation_fail($message, $post_id);
            }
        }
    }

    /**
     * Save meta data to the database with proper validation and sanitization
     *
     * Handles saving of post relationships, custom address data, and summary information.
     * Includes security checks for nonce verification and capability validation.
     *
     * @since 1.0.0
     * @param int $post_id The ID of the post being saved.
     * @return void
     */
    public function spoton_save_cpt_meta(int $post_id): void {
        // Security checks
        if (!$this->validate_save_request()) {
            return;
        }

        // Capability check
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Prevent infinite loops during autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Process and save post relationships
        $this->save_post_relationships($post_id);

        // Process and save custom address data
        $this->save_custom_address_data($post_id);

        // Process and save summary data
        $this->save_summary_data($post_id);

        // Update post status if needed
        $this->spoton_change_post_status_to_pending_if_no_admin($post_id);

        $this->spoton_save_marker_logo_metabox($post_id);
    }

    /**
     * Validate the save request for security
     *
     * @since 1.0.0
     * @return bool True if request is valid, false otherwise.
     */
    private function validate_save_request(): bool {
        if (!isset($_POST['spoton_cpt_nonce_field'])) {
            return false;
        }

        if (!wp_verify_nonce($_POST['spoton_cpt_nonce_field'], 'spoton_cpt_nonce')) {
            return false;
        }

        return true;
    }

    /**
     * Save post relationship data
     *
     * @since 1.0.0
     * @param int $post_id The post ID to save data for.
     * @return void
     */
    private function save_post_relationships(int $post_id): void {
        $selected_posts = isset($_POST['spoton-posts']) && is_array($_POST['spoton-posts'])
            ? $_POST['spoton-posts']
            : [];

        // Sanitize and validate post IDs
        $sanitized_post_ids = [];
        foreach ($selected_posts as $post_id_raw) {
            $post_id_clean = absint($post_id_raw);
            if ($post_id_clean > 0 && get_post($post_id_clean)) {
                $sanitized_post_ids[] = $post_id_clean;
            }
        }

        // Remove duplicates and serialize
        $unique_post_ids = array_unique($sanitized_post_ids);
        $serialized_data = serialize($unique_post_ids);

        update_post_meta($post_id, 'spoton_post_box', $serialized_data);
    }

    /**
     * Save custom address data
     *
     * @since 1.0.0
     * @param int $post_id The post ID to save data for.
     * @return void
     */
    private function save_custom_address_data(int $post_id): void {
        $address_fields = [
            'spoton_custom_address_name' => 'text',
            'spoton_custom_address_line1' => 'text',
            'spoton_custom_address_line2' => 'text',
            'spoton_custom_address_longitude' => 'float',
            'spoton_custom_address_latitude' => 'float',
        ];

        $custom_address_data = [];
        foreach ($address_fields as $field_name => $field_type) {
            $raw_value = isset($_POST[$field_name]) ? $_POST[$field_name] : '';
            $custom_address_data[$field_name] = $this->sanitize_field_value($raw_value, $field_type);
        }

        update_post_meta($post_id, 'spoton_custom_address', $custom_address_data);
    }

    /**
     * Save summary data
     *
     * @since 1.0.0
     * @param int $post_id The post ID to save data for.
     * @return void
     */
    private function save_summary_data(int $post_id): void {
        $summary_text = isset($_POST['spoton_summary']) ? $_POST['spoton_summary'] : '';
        $sanitized_summary = sanitize_textarea_field($summary_text);

        $summary_data = [
            'spoton_summary' => $sanitized_summary,
        ];

        update_post_meta($post_id, 'spoton_summary_box', $summary_data);
    }

    /**
     * Sanitize field value based on type
     *
     * @since 1.0.0
     * @param mixed $value The value to sanitize.
     * @param string $type The expected data type.
     * @return string|float The sanitized value.
     */
    private function sanitize_field_value($value, string $type) {
        switch ($type) {
            case 'float':
                return (float) sanitize_text_field($value);
            case 'text':
            default:
                return sanitize_text_field($value);
        }
    }

/**
 * Append custom meta data to the post content for single post view
 * Fixed to prevent infinite loops with the_content filter
 *
 * @since 1.0.0
 * @param string $content The original post content HTML string
 * @return string Modified HTML string with appended meta data
 */
public function spoton_append_meta_to_content(string $content): string {
    global $post, $post_type;

    // Only process for our custom post type on singular views
    if ($post_type !== SPOTON_VISUALISATION_LOCATION_CPT || !is_singular(SPOTON_VISUALISATION_LOCATION_CPT)) {
        return $content;
    }

    // SCHUTZ VOR INFINITE LOOPS
    static $processing = false;
    if ($processing) {
        return $content;
    }
    $processing = true;

    $post_id = $post->ID;
    $meta_html = '';

    // Get all meta data
    $address_data = get_post_meta($post_id, 'spoton_custom_address', true);
    $linked_posts_data = get_post_meta($post_id, 'spoton_post_box', true);
    $logo_id = (int)get_post_meta($post_id, 'spoton_marker_logo_id', true);
    $use_logo = (bool)get_post_meta($post_id, 'spoton_use_marker_logo', true);

    // Process linked posts SICHER
    $linked_posts = [];
    if (!empty($linked_posts_data)) {
        $post_ids = unserialize($linked_posts_data);
        if (is_array($post_ids)) {
            foreach ($post_ids as $linked_post_id) {
                $linked_post = get_post($linked_post_id);
                if ($linked_post && $linked_post->post_status === 'publish') {
                    $linked_posts[] = $linked_post;
                }
            }
        }
    }

    // Check if we have any data to display
    $has_address = !empty($address_data);
    $has_linked_posts = !empty($linked_posts);
    $has_coordinates = (!empty($address_data['spoton_custom_address_longitude']) &&
        !empty($address_data['spoton_custom_address_latitude']));

    // If no data to display, reset flag and return
    if (!$has_address && !$has_linked_posts && !$has_coordinates) {
        $processing = false;
        return $content;
    }

    // Prepare map data for JavaScript
    $map_data = [
        'latitude' => $has_coordinates ? (float)$address_data['spoton_custom_address_latitude'] : 51.54355938420332,
        'longitude' => $has_coordinates ? (float)$address_data['spoton_custom_address_longitude'] : 9.911041259765625,
        'hasCustomIcon' => ($use_logo && $logo_id),
        'iconUrl' => '',
        'locationName' => !empty($address_data['spoton_custom_address_name']) ? $address_data['spoton_custom_address_name'] : get_the_title($post_id)
    ];

    // Get logo URL if available
    if ($map_data['hasCustomIcon']) {
        $logo_url = wp_get_attachment_image_url($logo_id, 'thumbnail');
        if ($logo_url) {
            $map_data['iconUrl'] = $logo_url;
        } else {
            $map_data['hasCustomIcon'] = false;
        }
    }

    // Start building the meta data section
    $meta_html .= '<section class="spoton-meta-data-section">';
    $meta_html .= '<div class="spoton-meta-container">';
    $meta_html .= '<nav class="spoton-meta-tabs">';

    // Determine which tabs to show
    $tab_count = 0;
    $first_tab = '';

    // Map tab (always first if coordinates available)
    if ($has_coordinates) {
        $meta_html .= '<button class="spoton-tab-button active" data-tab="map">' . __('Location', 'spoton-visualisation') . '</button>';
        $first_tab = 'map';
        $tab_count++;
    }

    if ($has_address) {
        $tab_class = ($tab_count === 0) ? 'spoton-tab-button active' : 'spoton-tab-button';
        $meta_html .= '<button class="' . $tab_class . '" data-tab="address">' . __('Address', 'spoton-visualisation') . '</button>';
        if ($tab_count === 0) {
            $first_tab = 'address';
        }
        $tab_count++;
    }

    if ($has_linked_posts) {
        $tab_class = ($tab_count === 0) ? 'spoton-tab-button active' : 'spoton-tab-button';
        $meta_html .= '<button class="' . $tab_class . '" data-tab="related">' . __('Related Posts', 'spoton-visualisation') . '</button>';
        if ($tab_count === 0) {
            $first_tab = 'related';
        }
        $tab_count++;
    }

    $meta_html .= '</nav>';

    // MAP TAB
    if ($has_coordinates) {
        $tab_class = ($first_tab === 'map') ? 'spoton-tab-content active' : 'spoton-tab-content';
        $meta_html .= '<div class="' . $tab_class . '" id="spoton-map-tab">';
        $meta_html .= '<div class="spoton-map-content">';
        $meta_html .= '<h3 class="spoton-section-title">' . __('Location on Map', 'spoton-visualisation') . '</h3>';
        $meta_html .= '<div class="spoton-map-container">';

        $meta_html .= '<div id="spoton-frontend-map" style="height: 400px; width: 100%;" data-map-config="' . esc_attr(json_encode($map_data)) . '"></div>';

        $meta_html .= '</div>';

        // Display coordinates
        $meta_html .= '<div class="spoton-coordinates">';
        $meta_html .= '<h4>' . __('Coordinates', 'spoton-visualisation') . '</h4>';
        $meta_html .= '<p>';
        $meta_html .= __('Latitude:', 'spoton-visualisation') . ' ' . esc_html($map_data['latitude']) . '<br>';
        $meta_html .= __('Longitude:', 'spoton-visualisation') . ' ' . esc_html($map_data['longitude']);
        $meta_html .= '</p>';
        $meta_html .= '</div>';

        $meta_html .= '</div></div>';
    }

    // Address Tab
    if ($has_address) {
        $tab_class = ($first_tab === 'address') ? 'spoton-tab-content active' : 'spoton-tab-content';
        $meta_html .= '<div class="' . $tab_class . '" id="spoton-address-tab">';
        $meta_html .= '<h3>Address Information</h3>';

        if (!empty($address_data['spoton_custom_address_name'])) {
            $meta_html .= '<p><strong>' . esc_html($address_data['spoton_custom_address_name']) . '</strong></p>';
        }
        if (!empty($address_data['spoton_custom_address_line1'])) {
            $meta_html .= '<p>' . esc_html($address_data['spoton_custom_address_line1']) . '</p>';
        }
        if (!empty($address_data['spoton_custom_address_line2'])) {
            $meta_html .= '<p>' . esc_html($address_data['spoton_custom_address_line2']) . '</p>';
        }

        $meta_html .= '</div>';
    }

    // Related Posts Tab - JETZT MIT CARD RENDERER!
    if ($has_linked_posts) {
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'classes/class-spoton-visualisation-card-renderer.php';
        
        $tab_class = ($first_tab === 'related') ? 'spoton-tab-content active' : 'spoton-tab-content';
        $meta_html .= '<div class="' . $tab_class . '" id="spoton-related-tab">';
        $meta_html .= '<h3>' . __('Related Posts', 'spoton-visualisation') . '</h3>';
        
        // Use the new Card Renderer class
        $card_config = [
            'show_map_icon' => false,
            'show_badges' => true,
            'show_excerpt' => true,
            'show_stats' => false,
            'show_actions' => true,
            'map_type' => 'related',
            'enable_map_interaction' => false
        ];
        
        $card_renderer = new Spoton_Card_Renderer($linked_posts, $card_config);
        $meta_html .= $card_renderer->render();
        
        $meta_html .= '</div>';
    }

    $meta_html .= '</div></section>';

    // WICHTIG: Flag zurücksetzen vor return
    $processing = false;

    return $content . $meta_html;
}



    /**
     * Only administrators should be able to save as published. Even the status is already 'publish'.
     *
     * @param string $post_id The id of the post
     *
     * @return void
     *
     * @since 1.0.0
     */
    protected function spoton_change_post_status_to_pending_if_no_admin(string $post_id): void {
        global $wpdb;
        if (!$this->spoton_is_admin_user()) {
            $post = get_post($post_id);
            if ('publish' === $post->post_status) {

                $wpdb->update($wpdb->posts, array('post_status' => 'pending'), array('ID' => $post_id)); //Update DB with pending status.

                clean_post_cache($post->ID); //clean the cache for the post


                $old_status = $post->post_status;
                $post->post_status = 'pending';
                wp_transition_post_status('publish', $old_status, $post); //Trigger all transition hooks in wordpress (in case other functions hook into those to do things.
            }
        }
    }

    /**
     * Check, if user has administrator role
     *
     * @return bool
     *
     * @since 1.0.0
     */
    protected function spoton_is_admin_user(): bool {
        global $current_user;

        $result = in_array('administrator', (array)$current_user->roles);

        return $result;
    }



    /**
     * This function is able to find the untitled posts of WP_Query or get_posts (if we search for draft posts) and replaces them with an unique title
     * The result is sorted by title asc.
     * 
     * @param array posts the array containning the posts
     *
     * @return array The titled and sorted of the posts
     */
    protected function replace_empty_post_title_with_unique_string_and_sort_by_title(array $posts): array {
        $index = 1;
        foreach ($posts as &$one_post) {
            if (empty($one_post->post_title)) {
                $one_post->post_title = __('Post without title') . ' ' . ($index);
                $index++;
            }
        }

        usort($posts, function ($a, $b) {
            return strcmp($a->post_title, $b->post_title);
        });

        return $posts;
    }

    /**
     * Renders the marker logo metabox content
     * 
     * @since 1.0.0
     * @param WP_Post $post The current post object being edited
     * @return void Outputs HTML directly
     */
    public function spoton_render_marker_logo_metabox(WP_Post $post): void {
        // Get saved metadata
        $logo_id = (int)get_post_meta($post->ID, 'spoton_marker_logo_id', true);
        $use_custom_logo = (bool)get_post_meta($post->ID, 'spoton_use_marker_logo', true);

    ?>
        <div class="spoton-marker-logo-metabox">
            <!-- Logo preview -->
            <div class="spoton-marker-logo-preview">
                <?php
                if ($logo_id) {
                    echo wp_get_attachment_image(
                        $logo_id,
                        'thumbnail',
                        false,
                        [
                            'class' => 'spoton-marker-logo-image',
                            'id' => 'spoton-marker-logo-preview'
                        ]
                    );
                } else {
                ?>
                    <img src="" class="spoton-marker-logo-image" id="spoton-marker-logo-preview" alt="" style="display: none;">
                <?php
                }
                ?>
            </div>

            <!-- Upload/Remove buttons -->
            <div class="spoton-marker-logo-buttons">
                <button type="button" class="button" id="spoton-upload-marker-logo">
                    <?php _e('Upload Logo', 'spoton-visualisation'); ?>
                </button>

                <button type="button" class="button" id="spoton-remove-marker-logo" <?php echo $logo_id ? '' : 'style="display:none;"'; ?>>
                    <?php _e('Remove Logo', 'spoton-visualisation'); ?>
                </button>

                <input type="hidden" name="spoton_marker_logo_id" id="spoton-marker-logo-id" value="<?php echo esc_attr($logo_id); ?>">
            </div>

            <!-- Use custom logo checkbox -->
            <div class="spoton-marker-logo-usage">
                <label class="spoton-checkbox-label">
                    <input
                        type="checkbox"
                        name="spoton_use_marker_logo"
                        id="spoton-use-marker-logo"
                        value="1"
                        <?php checked($use_custom_logo, true); ?>
                        class="spoton-use-logo-checkbox">
                    <?php _e('Use this logo on map', 'spoton-visualisation'); ?>
                </label>
                <p class="description spoton-logo-description">
                    <?php _e('If unchecked, the default marker will be used', 'spoton-visualisation'); ?>
                </p>
            </div>
        </div>
<?php
    }

    /**
     * Saves the marker logo metabox data
     * 
     * @since 1.0.0
     * @param int $post_id The ID of the post being saved
     * @return void
     */
    public function spoton_save_marker_logo_metabox(int $post_id): void {
        // Save logo ID
        $logo_id = isset($_POST['spoton_marker_logo_id']) ? (int)$_POST['spoton_marker_logo_id'] : 0;
        update_post_meta($post_id, 'spoton_marker_logo_id', $logo_id);

        // Save checkbox state
        $use_logo = isset($_POST['spoton_use_marker_logo']) ? 1 : 0;
        update_post_meta($post_id, 'spoton_use_marker_logo', $use_logo);
    }

    /**
     * This function interrupts the save, redirects to the same post edit form and shows a message to the user if the validation of the form failed.
     * @param string $message The message for the user containing the errors.
     * @param int $post_id Which post was saved and to which we want to redirect.
     *
     * @return void
     */
    protected function send_message_on_validation_fail(string $message, int $post_id): void {
        update_option('spoton_my_notifications', json_encode(array('error', $message))); // Add a notification
        header('Location: ' . get_edit_post_link($post_id, 'redirect')); // And redirect
        exit;
    }
}
