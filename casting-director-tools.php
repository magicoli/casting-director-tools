<?php
/**
 * Plugin Name:     Casting Director Tools
 * Plugin URI:      https://magiiic.com/wordpress/casting-director-tools/
 * Description:     Handy Tools for casting directors
 * Author:          Magiiic
 * Author URI:      https://magiiic.com/
 * Text Domain:     casting-director-tools
 * Domain Path:     /languages
 * Version:         0.6.10
 *
 * @package         Casting_Director_Tools
 *
 * Icon1x: https://magiiic.com/assets/casting-director-tools/icon-128x128.png
 * Icon2x: https://magiiic.com/assets/casting-director-tools/icon-256x256.png
 * BannerHigh: https://magiiic.com/assets/casting-director-tools/banner-1544x500.jpg
 * BannerLow: https://magiiic.com/assets/casting-director-tools/banner-772x250.jpg
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) die;

function cdt_load_textdomain() {
	$textdomain = "casting-director-tools";
	load_plugin_textdomain( $textdomain, false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
}
cdt_load_textdomain();
// add_action( 'init', 'cdt_load_textdomain' );
//   some translations are missing when using add_action,
//   must be triggered before acf fields definitions in inc/post-fields.php

if(is_admin()) {
  require_once __DIR__ . '/admin/init.php';
  // require_once __DIR__ . '/admin/wp-dependencies.php';
}

require(plugin_dir_path(__FILE__) . '/vendor/autoload.php');
require(plugin_dir_path(__FILE__) . '/users/profile.php');

WP_Dependency_Installer::instance( __DIR__ )->run();

/** Enable plugin updates, un comment "// true" line for license check **/
require_once plugin_dir_path( __FILE__ ) . 'lib/wp-package-updater/class-wp-package-updater.php';
$cdt_updater = new WP_Package_Updater(
	'https://magiiic.com',
	wp_normalize_path( __FILE__ ),
	wp_normalize_path( plugin_dir_path( __FILE__ ) ),
	true
);

function cdt_load_plugin_css() {
    // $plugin_url = plugin_dir_url( __FILE__ );
    wp_enqueue_style( 'cdt', plugin_dir_url( __FILE__ ) . 'style.css' );
    // dev only
    // wp_enqueue_style( 'cdt', plugin_dir_url( __FILE__ ) . 'style.css', array(), time() , 'all' );
}
add_action( 'wp_enqueue_scripts', 'cdt_load_plugin_css' );
