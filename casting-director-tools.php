<?php
/**
 * Plugin Name:     Casting Director Tools
 * Plugin URI:      https://git.magiiic.com/wordpress/casting-director-tools
 * GitLab Plugin URI: https://git.magiiic.com/wordpress/casting-director-tools
 * Description:     A small collection of tools for casting directors
 * Author:          Olivier van Helden
 * Author URI:      https://magiiic.com/
 * Text Domain:     casting-director-tools
 * Domain Path:     /languages
 * Version:         0.1.2.1
 *
 * @package         Casting_Director_Tools
 *
 * Icon1x: https://git.magiiic.com/wordpress/casting-director-tools/-/raw/master/assets/icon-128x128.png
 * Icon2x: https://git.magiiic.com/wordpress/casting-director-tools/-/raw/master/assets/icon-256x256.png
 * BannerHigh: https://git.magiiic.com/wordpress/casting-director-tools/-/raw/master/assets/banner-1544x500.png
 * BannerLow: https://git.magiiic.com/wordpress/casting-director-tools/-/raw/master/assets/banner-722x250.png
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) die;

if (!defined('PLUGIN_NAME')) define('PLUGIN_NAME', 'Casting Director Tools');
if (!defined('PLUGIN_SLUG')) define('PLUGIN_SLUG', 'casting-director-tools');

if(is_admin()) {
  require_once __DIR__ . '/admin/init.php';
  // require_once __DIR__ . '/admin/wp-dependencies.php';
}

/** Enable plugin updates, un comment "// true" line for license check **/
require_once plugin_dir_path( __FILE__ ) . 'lib/wp-package-updater/class-wp-package-updater.php';
$casting_director_tools_updater = new WP_Package_Updater(
	'https://magiiic.com',
	wp_normalize_path( __FILE__ ),
	wp_normalize_path( plugin_dir_path( __FILE__ ) ),
	// true
);
