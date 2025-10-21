<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://q21.de
 * @since             1.0.0
 * @package           Spoton-Visualisation
 *
 * @wordpress-plugin
 * Plugin Name:       SpotOn Visualisation
 * Description:       Interactive Leaflet maps for locations and any post type – includes search, filters, badges and responsive card lists.
 * Version:           1.0.1
 * Author:            David Pohl
 * Author URI:        https://q21.de
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       spoton-visualisation
 * Domain Path:       /languages
 */
namespace Spoton_Visualisation;

use Spoton_Visualisation\Includes\Spoton_Visualisation;
use Spoton_Visualisation\Includes\Spoton_Visualisation_Activator;
use Spoton_Visualisation\Includes\Spoton_Visualisation_Deactivator;

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'SPOTON_VISUALISATION_VERSION', '1.0.0' );

require_once plugin_dir_path( dirname( __FILE__ ) ) . 'spoton-visualisation/constants.php';

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-spoton-visualisation-activator.php
 */
function activate_spoton_visualisation() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-spoton-visualisation-activator.php';
	Spoton_Visualisation_Activator::spoton_visualisation_activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-spoton-visualisation-deactivator.php
 */
function deactivate_spoton_visualisation() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-spoton-visualisation-deactivator.php';
	Spoton_Visualisation_Deactivator::spoton_visualisation_deactivate();
}

register_activation_hook( __FILE__, 'activate_spoton_visualisation' );
register_deactivation_hook( __FILE__, 'deactivate_spoton_visualisation' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-spoton-visualisation.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_spoton_visualisation() {

	$plugin = new Spoton_Visualisation();
	$plugin->run();

}
run_spoton_visualisation();
