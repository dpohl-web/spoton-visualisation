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
final class Spoton_Visualisation_Tutorial {
    /**
     * Render the tutorial page with comprehensive guide
     *
     * @since 1.0.0
     * @return void
     */
    public static function render_tutorial_page(): void {
?>
        <div class="wrap spoton-tutorial-wrap">
            <!-- Tutorial Header -->
            <div class="spoton-tutorial-header">
                <h1><?php _e('🗺️ SpotOn Visualisation Tutorial', 'spoton-visualisation'); ?></h1>
                <p><?php _e('Master the art of creating stunning interactive maps for your WordPress site', 'spoton-visualisation'); ?></p>
            </div>

            <!-- Quick Navigation -->
            <div class="spoton-tutorial-nav">
                <h3><?php _e('📋 Quick Navigation', 'spoton-visualisation'); ?></h3>
                <div class="spoton-nav-grid">
                    <a href="#getting-started" class="spoton-nav-item">
                        <strong><?php _e('🚀 Getting Started', 'spoton-visualisation'); ?></strong><br>
                        <small><?php _e('Basic setup and first steps', 'spoton-visualisation'); ?></small>
                    </a>
                    <a href="#shortcodes" class="spoton-nav-item">
                        <strong><?php _e('📝 Shortcodes Guide', 'spoton-visualisation'); ?></strong><br>
                        <small><?php _e('Complete shortcode reference', 'spoton-visualisation'); ?></small>
                    </a>
                    <a href="#locations-map" class="spoton-nav-item">
                        <strong><?php _e('📍 Locations Map', 'spoton-visualisation'); ?></strong><br>
                        <small><?php _e('Creating location-based maps', 'spoton-visualisation'); ?></small>
                    </a>
                    <a href="#post-type-map" class="spoton-nav-item">
                        <strong><?php _e('📄 Post Type Maps', 'spoton-visualisation'); ?></strong><br>
                        <small><?php _e('Dynamic post type mapping', 'spoton-visualisation'); ?></small>
                    </a>
                    <a href="#customization" class="spoton-nav-item">
                        <strong><?php _e('🎨 Customization', 'spoton-visualisation'); ?></strong><br>
                        <small><?php _e('Styling and configuration', 'spoton-visualisation'); ?></small>
                    </a>
                    <a href="#troubleshooting" class="spoton-nav-item">
                        <strong><?php _e('🔧 Troubleshooting', 'spoton-visualisation'); ?></strong><br>
                        <small><?php _e('Common issues and solutions', 'spoton-visualisation'); ?></small>
                    </a>
                </div>
            </div>

            <!-- Getting Started Section -->
            <div id="getting-started" class="spoton-tutorial-section">
                <div class="spoton-section-header">
                    <h2><span class="spoton-step-counter">1</span><?php _e('🚀 Getting Started', 'spoton-visualisation'); ?></h2>
                </div>
                <div class="spoton-section-content">
                    <p><?php _e('Welcome to SpotOn Visualisation! This powerful plugin allows you to create interactive maps with custom markers, locations, and dynamic content integration.', 'spoton-visualisation'); ?></p>

                    <div class="spoton-feature-grid">
                        <div class="spoton-feature-card">
                            <div class="spoton-feature-icon">🗺️</div>
                            <h4><?php _e('Interactive Maps', 'spoton-visualisation'); ?></h4>
                            <p><?php _e('Create beautiful, responsive maps with custom markers and popups', 'spoton-visualisation'); ?></p>
                        </div>
                        <div class="spoton-feature-card">
                            <div class="spoton-feature-icon">📍</div>
                            <h4><?php _e('Location Management', 'spoton-visualisation'); ?></h4>
                            <p><?php _e('Manage locations with addresses, coordinates, and custom icons', 'spoton-visualisation'); ?></p>
                        </div>
                        <div class="spoton-feature-card">
                            <div class="spoton-feature-icon">🔍</div>
                            <h4><?php _e('Search & Filter', 'spoton-visualisation'); ?></h4>
                            <p><?php _e('Built-in search and category filtering for better user experience', 'spoton-visualisation'); ?></p>
                        </div>
                        <div class="spoton-feature-card">
                            <div class="spoton-feature-icon">📱</div>
                            <h4><?php _e('Responsive Design', 'spoton-visualisation'); ?></h4>
                            <p><?php _e('Fully responsive maps that work perfectly on all devices', 'spoton-visualisation'); ?></p>
                        </div>
                    </div>

                    <div class="spoton-tips-box">
                        <h4><?php _e('💡 Pro Tip', 'spoton-visualisation'); ?></h4>
                        <p><?php _e('Before creating your first map, plan out your locations and decide whether you need a simple location map or a dynamic post type map. This will help you choose the right approach from the start!', 'spoton-visualisation'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Shortcodes Guide Section -->
            <div id="shortcodes" class="spoton-tutorial-section">
                <div class="spoton-section-header">
                    <h2><span class="spoton-step-counter">2</span><?php _e('📝 Complete Shortcodes Reference', 'spoton-visualisation'); ?></h2>
                </div>
                <div class="spoton-section-content">
                    <p><?php _e('SpotOn Visualisation provides two powerful shortcodes for different mapping needs:', 'spoton-visualisation'); ?></p>

                    <h3><?php _e('📍 Locations Map Shortcode', 'spoton-visualisation'); ?></h3>
                    <div class="spoton-code-block">
                        <button class="spoton-copy-button" onclick="copyToClipboard(this)"><?php _e('Copy', 'spoton-visualisation'); ?></button>
                        [spoton_locations_map height="500px" zoom="10" center_lat="51.1657" center_lng="10.4515" show_categories="true" show_search="true" show_list="true" string_for_posts="Related Posts"]
                    </div>

                    <h3><?php _e('📄 Post Type Map Shortcode', 'spoton-visualisation'); ?></h3>
                    <div class="spoton-code-block">
                        <button class="spoton-copy-button" onclick="copyToClipboard(this)"><?php _e('Copy', 'spoton-visualisation'); ?></button>
                        [spoton_post_type_map config="your_config_id" height="600px" zoom="12" center_lat="52.520008" center_lng="13.404954" show_categories="true" show_search="true" show_list="false"]
                    </div>

                    <h3><?php _e('📋 Parameter Reference', 'spoton-visualisation'); ?></h3>
                    <table class="spoton-parameter-table">
                        <thead>
                            <tr>
                                <th><?php _e('Parameter', 'spoton-visualisation'); ?></th>
                                <th><?php _e('Description', 'spoton-visualisation'); ?></th>
                                <th><?php _e('Default Value', 'spoton-visualisation'); ?></th>
                                <th><?php _e('Example', 'spoton-visualisation'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="spoton-param-name">height</span></td>
                                <td><?php _e('Sets the height of the map container', 'spoton-visualisation'); ?></td>
                                <td><span class="spoton-param-default">500px</span></td>
                                <td><code>height="400px"</code></td>
                            </tr>
                            <tr>
                                <td><span class="spoton-param-name">zoom</span></td>
                                <td><?php _e('Initial zoom level (1-19)', 'spoton-visualisation'); ?></td>
                                <td><span class="spoton-param-default">10</span></td>
                                <td><code>zoom="15"</code></td>
                            </tr>
                            <tr>
                                <td><span class="spoton-param-name">center_lat</span></td>
                                <td><?php _e('Initial center latitude', 'spoton-visualisation'); ?></td>
                                <td><span class="spoton-param-default">51.1657</span></td>
                                <td><code>center_lat="52.520008"</code></td>
                            </tr>
                            <tr>
                                <td><span class="spoton-param-name">center_lng</span></td>
                                <td><?php _e('Initial center longitude', 'spoton-visualisation'); ?></td>
                                <td><span class="spoton-param-default">10.4515</span></td>
                                <td><code>center_lng="13.404954"</code></td>
                            </tr>
                            <tr>
                                <td><span class="spoton-param-name">show_categories</span></td>
                                <td><?php _e('Enable/disable category filter dropdown', 'spoton-visualisation'); ?></td>
                                <td><span class="spoton-param-default">true</span></td>
                                <td><code>show_categories="false"</code></td>
                            </tr>
                            <tr>
                                <td><span class="spoton-param-name">show_search</span></td>
                                <td><?php _e('Enable/disable search functionality', 'spoton-visualisation'); ?></td>
                                <td><span class="spoton-param-default">true</span></td>
                                <td><code>show_search="false"</code></td>
                            </tr>
                            <tr>
                                <td><span class="spoton-param-name">show_list</span></td>
                                <td><?php _e('Show/hide the list of items below the map', 'spoton-visualisation'); ?></td>
                                <td><span class="spoton-param-default">true</span></td>
                                <td><code>show_list="false"</code></td>
                            </tr>
                            <tr>
                                <td><span class="spoton-param-name">string_for_posts</span></td>
                                <td><?php _e('Label for related posts (locations map only)', 'spoton-visualisation'); ?></td>
                                <td><span class="spoton-param-default"><?php _e('Posts', 'spoton-visualisation'); ?></span></td>
                                <td><code>string_for_posts="<?php _e('Articles', 'spoton-visualisation'); ?>"</code></td>
                            </tr>
                            <tr>
                                <td><span class="spoton-param-name">config</span></td>
                                <td><?php _e('Configuration ID (post type map only)', 'spoton-visualisation'); ?></td>
                                <td><span class="spoton-param-default"><?php _e('Required', 'spoton-visualisation'); ?></span></td>
                                <td><code>config="events_map"</code></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Locations Map Section -->
            <div id="locations-map" class="spoton-tutorial-section">
                <div class="spoton-section-header">
                    <h2><span class="spoton-step-counter">3</span><?php _e('📍 Creating Location Maps', 'spoton-visualisation'); ?></h2>
                </div>
                <div class="spoton-section-content">
                    <p><?php _e('Location maps display your custom location posts with addresses, coordinates, and optional related content.', 'spoton-visualisation'); ?></p>

                    <h3><?php _e('Step-by-Step Setup:', 'spoton-visualisation'); ?></h3>

                    <h4><span class="spoton-step-counter">1</span><?php _e('Create Location Posts', 'spoton-visualisation'); ?></h4>
                    <p><?php printf(__('Navigate to %s in your WordPress admin and create your location posts.', 'spoton-visualisation'), '<strong>' . __('SpotOn Locations → Add New', 'spoton-visualisation') . '</strong>'); ?></p>

                    <h4><span class="spoton-step-counter">2</span><?php _e('Add Location Details', 'spoton-visualisation'); ?></h4>
                    <ul>
                        <li><?php _e('📝 Enter location name and description', 'spoton-visualisation'); ?></li>
                        <li><?php _e('🏠 Fill in address information', 'spoton-visualisation'); ?></li>
                        <li><?php _e('📍 Set coordinates (manually or via geocoding)', 'spoton-visualisation'); ?></li>
                        <li><?php _e('🖼️ Upload custom marker icon (optional)', 'spoton-visualisation'); ?></li>
                        <li><?php _e('🔗 Link related posts (optional)', 'spoton-visualisation'); ?></li>
                    </ul>

                    <h4><span class="spoton-step-counter">3</span><?php _e('Insert Shortcode', 'spoton-visualisation'); ?></h4>
                    <div class="spoton-example-showcase">
                        <h4><?php _e('🎯 Basic Example', 'spoton-visualisation'); ?></h4>
                        <div class="spoton-code-block">
                            <button class="spoton-copy-button" onclick="copyToClipboard(this)"><?php _e('Copy', 'spoton-visualisation'); ?></button>
                            [spoton_locations_map]
                        </div>
                    </div>

                    <div class="spoton-example-showcase">
                        <h4><?php _e('🎯 Advanced Example', 'spoton-visualisation'); ?></h4>
                        <div class="spoton-code-block">
                            <button class="spoton-copy-button" onclick="copyToClipboard(this)"><?php _e('Copy', 'spoton-visualisation'); ?></button>
                            [spoton_locations_map height="600px" zoom="12" center_lat="52.520008" center_lng="13.404954" show_categories="true" show_search="true" show_list="true" string_for_posts="<?php _e('Related Articles', 'spoton-visualisation'); ?>"]
                        </div>
                    </div>

                    <div class="spoton-tips-box">
                        <h4><?php _e('💡 Location Map Features', 'spoton-visualisation'); ?></h4>
                        <ul>
                            <li><?php _e('✅ Automatic marker clustering for better performance', 'spoton-visualisation'); ?></li>
                            <li><?php _e('✅ Search functionality for location names and addresses', 'spoton-visualisation'); ?></li>
                            <li><?php _e('✅ Category filtering with post counts', 'spoton-visualisation'); ?></li>
                            <li><?php _e('✅ Related posts counter badges on markers', 'spoton-visualisation'); ?></li>
                            <li><?php _e('✅ Modern card layout for location listings', 'spoton-visualisation'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Post Type Map Section -->
            <div id="post-type-map" class="spoton-tutorial-section">
                <div class="spoton-section-header">
                    <h2><span class="spoton-step-counter">4</span><?php _e('📄 Creating Post Type Maps', 'spoton-visualisation'); ?></h2>
                </div>
                <div class="spoton-section-content">
                    <p><?php _e('Post type maps allow you to display any WordPress post type (events, products, etc.) on interactive maps with custom configurations.', 'spoton-visualisation'); ?></p>

                    <h3><?php _e('Configuration Setup:', 'spoton-visualisation'); ?></h3>

                    <h4><span class="spoton-step-counter">1</span><?php _e('Create Configuration', 'spoton-visualisation'); ?></h4>
                    <p><?php printf(__('Go to %s and create a new configuration:', 'spoton-visualisation'), '<strong>' . __('SpotOn Locations → Post Type Maps', 'spoton-visualisation') . '</strong>'); ?></p>
                    <ul>
                        <li><?php _e('🏷️ Give it a descriptive name', 'spoton-visualisation'); ?></li>
                        <li><?php _e('📝 Select the post type to display', 'spoton-visualisation'); ?></li>
                        <li><?php _e('🏷️ Choose taxonomy for filtering (optional)', 'spoton-visualisation'); ?></li>
                        <li><?php _e('🎯 Select specific terms to include (optional)', 'spoton-visualisation'); ?></li>
                        <li><?php _e('📊 Set the posts string (e.g., "Events", "Products")', 'spoton-visualisation'); ?></li>
                    </ul>

                    <h4><span class="spoton-step-counter">2</span><?php _e('Prepare Your Posts', 'spoton-visualisation'); ?></h4>
                    <p><?php _e('For posts to appear on the map, they need:', 'spoton-visualisation'); ?></p>
                    <ul>
                        <li><?php _e('✅ Coordinates (set via the meta box)', 'spoton-visualisation'); ?></li>
                        <li><?php _e('✅ "Show on Map" checkbox enabled', 'spoton-visualisation'); ?></li>
                        <li><?php _e('🖼️ Custom marker icon (optional)', 'spoton-visualisation'); ?></li>
                    </ul>

                    <div class="spoton-warning-box">
                        <h4><?php _e('⚠️ Important Note', 'spoton-visualisation'); ?></h4>
                        <p><?php _e('Only posts with the "Show on Map" checkbox enabled AND valid coordinates will appear on your map. Make sure to check both when editing your posts!', 'spoton-visualisation'); ?></p>
                    </div>

                    <h4><span class="spoton-step-counter">3</span><?php _e('Use the Shortcode', 'spoton-visualisation'); ?></h4>
                    <div class="spoton-example-showcase">
                        <h4><?php _e('🎯 Post Type Map Example', 'spoton-visualisation'); ?></h4>
                        <div class="spoton-code-block">
                            <button class="spoton-copy-button" onclick="copyToClipboard(this)"><?php _e('Copy', 'spoton-visualisation'); ?></button>
                            [spoton_post_type_map config="events_2024" height="500px" zoom="11" show_list="true"]
                        </div>
                    </div>

                    <div class="spoton-tips-box">
                        <h4><?php _e('💡 Post Type Map Features', 'spoton-visualisation'); ?></h4>
                        <ul>
                            <li><?php _e('✅ Support for any WordPress post type', 'spoton-visualisation'); ?></li>
                            <li><?php _e('✅ Taxonomy-based filtering', 'spoton-visualisation'); ?></li>
                            <li><?php _e('✅ Custom marker icons per post', 'spoton-visualisation'); ?></li>
                            <li><?php _e('✅ Term badges in post cards', 'spoton-visualisation'); ?></li>
                            <li><?php _e('✅ Selective post display via checkbox', 'spoton-visualisation'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Customization Section -->
            <div id="customization" class="spoton-tutorial-section">
                <div class="spoton-section-header">
                    <h2><span class="spoton-step-counter">5</span><?php _e('🎨 Customization Options', 'spoton-visualisation'); ?></h2>
                </div>
                <div class="spoton-section-content">
                    <h3><?php _e('🖼️ Custom Marker Icons', 'spoton-visualisation'); ?></h3>
                    <p><?php _e('Upload custom marker icons to make your maps unique:', 'spoton-visualisation'); ?></p>
                    <ul>
                        <li><?php _e('📏 Recommended size: 32x32 pixels', 'spoton-visualisation'); ?></li>
                        <li><?php _e('📁 Supported formats: PNG, JPG, SVG', 'spoton-visualisation'); ?></li>
                        <li><?php _e('🎯 Upload via WordPress Media Library', 'spoton-visualisation'); ?></li>
                        <li><?php _e('✅ Enable "Use custom marker icon" checkbox', 'spoton-visualisation'); ?></li>
                    </ul>

                    <h3><?php _e('🎛️ Map Configurations', 'spoton-visualisation'); ?></h3>
                    <div class="spoton-code-block">
                        <button class="spoton-copy-button" onclick="copyToClipboard(this)"><?php _e('Copy', 'spoton-visualisation'); ?></button>
                        /* <?php _e('Custom map height for mobile', 'spoton-visualisation'); ?> */
                        [spoton_locations_map height="300px" zoom="8" show_list="false"]

                        /* <?php _e('Large map with detailed view', 'spoton-visualisation'); ?> */
                        [spoton_locations_map height="700px" zoom="15" center_lat="48.8566" center_lng="2.3522"]

                        /* <?php _e('Minimal map without controls', 'spoton-visualisation'); ?> */
                        [spoton_post_type_map config="simple_map" show_search="false" show_categories="false" show_list="false"]
                    </div>

                    <h3><?php _e('🎨 Styling Customization', 'spoton-visualisation'); ?></h3>
                    <p><?php _e('The plugin includes modern, responsive CSS that you can customize:', 'spoton-visualisation'); ?></p>
                    <ul>
                        <li><?php _e('🎨 Card layouts with gradient headers', 'spoton-visualisation'); ?></li>
                        <li><?php _e('📱 Fully responsive design', 'spoton-visualisation'); ?></li>
                        <li><?php _e('🔍 Interactive search and filter controls', 'spoton-visualisation'); ?></li>
                        <li><?php _e('✨ Smooth animations and hover effects', 'spoton-visualisation'); ?></li>
                    </ul>
                </div>
            </div>

            <!-- Troubleshooting Section -->
            <div id="troubleshooting" class="spoton-tutorial-section">
                <div class="spoton-section-header">
                    <h2><span class="spoton-step-counter">6</span><?php _e('🔧 Troubleshooting', 'spoton-visualisation'); ?></h2>
                </div>
                <div class="spoton-section-content">
                    <h3><?php _e('❓ Common Issues & Solutions', 'spoton-visualisation'); ?></h3>

                    <h4><?php _e('🚫 Map not displaying', 'spoton-visualisation'); ?></h4>
                    <ul>
                        <li><?php _e('✅ Check if Leaflet JavaScript is loading properly', 'spoton-visualisation'); ?></li>
                        <li><?php _e('✅ Verify shortcode syntax is correct', 'spoton-visualisation'); ?></li>
                        <li><?php _e('✅ Ensure locations have valid coordinates', 'spoton-visualisation'); ?></li>
                        <li><?php _e('✅ Check browser console for JavaScript errors', 'spoton-visualisation'); ?></li>
                    </ul>

                    <h4><?php _e('📍 Markers not appearing', 'spoton-visualisation'); ?></h4>
                    <ul>
                        <li><?php _e('✅ Verify "Show on Map" checkbox is enabled (post type maps)', 'spoton-visualisation'); ?></li>
                        <li><?php _e('✅ Check that coordinates are properly set', 'spoton-visualisation'); ?></li>
                        <li><?php _e('✅ Ensure posts are published, not draft', 'spoton-visualisation'); ?></li>
                        <li><?php _e('✅ Verify configuration includes correct terms', 'spoton-visualisation'); ?></li>
                    </ul>

                    <h4><?php _e('🔍 Search/Filter not working', 'spoton-visualisation'); ?></h4>
                    <ul>
                        <li><?php printf(__('✅ Make sure %s is set', 'spoton-visualisation'), '<code>show_search="true"</code>'); ?></li>
                        <li><?php _e('✅ Check that posts have content to search', 'spoton-visualisation'); ?></li>
                        <li><?php _e('✅ Verify category assignments are correct', 'spoton-visualisation'); ?></li>
                        <li><?php _e('✅ Ensure JavaScript is enabled in browser', 'spoton-visualisation'); ?></li>
                    </ul>

                    <div class="spoton-warning-box">
                        <h4><?php _e('🛠️ Debug Mode', 'spoton-visualisation'); ?></h4>
                        <p><?php _e('If you\'re experiencing issues, enable WordPress debug mode by adding these lines to your wp-config.php:', 'spoton-visualisation'); ?></p>
                        <div class="spoton-code-block">
                            define('WP_DEBUG', true);
                            define('WP_DEBUG_LOG', true);
                        </div>
                        <p><?php _e('Check the debug.log file in /wp-content/ for detailed error messages.', 'spoton-visualisation'); ?></p>
                    </div>

                    <div class="spoton-tips-box">
                        <h4><?php _e('💌 Need Help?', 'spoton-visualisation'); ?></h4>
                        <p><?php _e('If you\'re still experiencing issues:', 'spoton-visualisation'); ?></p>
                        <ul>
                            <li><?php _e('📧 Contact plugin support with specific error messages', 'spoton-visualisation'); ?></li>
                            <li><?php _e('🖥️ Include browser console output', 'spoton-visualisation'); ?></li>
                            <li><?php _e('📝 Describe your setup and configuration', 'spoton-visualisation'); ?></li>
                            <li><?php _e('🔗 Provide a link to the problematic page if possible', 'spoton-visualisation'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <script>
                function copyToClipboard(button) {
                    const codeBlock = button.parentNode;
                    const code = codeBlock.textContent.replace('<?php _e('Copy', 'spoton-visualisation'); ?>', '').trim();

                    navigator.clipboard.writeText(code).then(function() {
                        const originalText = button.textContent;
                        button.textContent = '<?php _e('Copied!', 'spoton-visualisation'); ?>';
                        button.style.background = '#28a745';

                        setTimeout(function() {
                            button.textContent = originalText;
                            button.style.background = '#667eea';
                        }, 2000);
                    }).catch(function(err) {
                        console.error('Could not copy text: ', err);
                    });
                }

                // Smooth scrolling for navigation links
                document.querySelectorAll('.spoton-nav-item').forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        const targetId = this.getAttribute('href');
                        const targetElement = document.querySelector(targetId);
                        if (targetElement) {
                            targetElement.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    });
                });
            </script>
        </div>
<?php
    }
}
