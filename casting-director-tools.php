<?php
/**
 * Plugin Name:     Casting Director Tools
 * Plugin URI:      https://git.magiiic.com/wordpress/casting-director-tools
 * GitLab Plugin URI: https://git.magiiic.com/wordpress/casting-director-tools
 * Description:     All is said in the title
 * Author:          Olivier van Helden
 * Author URI:      https://magiiic.com/
 * Text Domain:     casting-director-tools
 * Domain Path:     /languages
 * Version:         0.1.0
 *
 * @package         Casting_Director_Tools
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) die;

// if (!defined('PLUGIN_NAME')) define('PLUGIN_NAME', 'Casting Director Tools');
// if (!defined('PLUGIN_SLUG')) define('PLUGIN_SLUG', 'casting-director-tools');
//
// if(is_admin()) {
//   require_once __DIR__ . '/admin/settings.php';
//   // require_once __DIR__ . '/admin/wp-dependencies.php';
// }

/** Enable plugin updates with license check **/
require_once plugin_dir_path( __FILE__ ) . 'lib/wp-package-updater/class-wp-package-updater.php';
$casting_director_tools_updater = new WP_Package_Updater(
	'https://magiiic.com',
	wp_normalize_path( __FILE__ ),
	wp_normalize_path( plugin_dir_path( __FILE__ ) ),
	// true
);
