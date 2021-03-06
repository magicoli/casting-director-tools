<?php
/**
 * Settings
 *
 * Author: Olivier van Helden
 * Version: 0.0.1
 */

if ( ! defined( 'WPINC' ) ) die;

// Set constants. Only CDT_SLUG should be changed, other values are fetched from plugin file
// Some of these might also need to be defined in js files
if ( ! defined( 'CDT_SLUG' ) ) define('CDT_SLUG', 'casting-director-tools' );
if ( ! defined( 'CDT_DATA_PLUGIN' ) ) define('CDT_DATA_PLUGIN', CDT_SLUG . "/" . CDT_SLUG . ".php" );

$plugin_data = get_file_data(WP_PLUGIN_DIR . "/" . CDT_DATA_PLUGIN, array(
  'Name' => 'Plugin Name',
  'PluginURI' => 'Plugin URI',
  'Version' => 'Version',
  'Description' => 'Description',
  'Author' => 'Author',
  'AuthorURI' => 'Author URI',
  'TextDomain' => 'Text Domain',
  'DomainPath' => 'Domain Path',
  'Network' => 'Network',
));
if ( ! defined( 'CDT_PLUGIN_NAME' ) ) define('CDT_PLUGIN_NAME', $plugin_data['Name'] );
if ( ! defined( 'CDT_SHORTNAME' ) ) define('CDT_SHORTNAME', preg_replace('/ - .*/', '', CDT_PLUGIN_NAME ) );
if ( ! defined( 'CDT_PLUGIN_URI' ) ) define('CDT_PLUGIN_URI', $plugin_data['PluginURI'] );
if ( ! defined( 'CDT_AUTHOR_NAME' ) ) define('CDT_AUTHOR_NAME', $plugin_data['Author'] );
if ( ! defined( 'CDT_TXDOM' ) ) define('CDT_TXDOM', ($plugin_data['TextDomain']) ? $plugin_data['TextDomain'] : CDT_SLUG );
if ( ! defined( 'CDT_DATA_SLUG' ) ) define('CDT_DATA_SLUG', sanitize_title(CDT_PLUGIN_NAME) );
if ( ! defined( 'CDT_STORE_LINK' ) ) define('CDT_STORE_LINK', "<a href=" . CDT_PLUGIN_URI . " target=_blank>" . CDT_AUTHOR_NAME . "</a>");

/* translators: %s is replaced by the name of the plugin, untranslated */
if ( ! defined( 'CDT_REGISTER_TEXT' ) ) define('CDT_REGISTER_TEXT', sprintf(__('Get a license key on %s website', CDT_TXDOM), CDT_STORE_LINK) );
// End Constants

require(plugin_dir_path(__FILE__) . 'talents.php');
require(plugin_dir_path(__FILE__) . 'menus.php');
require(plugin_dir_path(__FILE__) . 'settings.php');
// require(plugin_dir_path(__FILE__) . 'woocommerce.php');

add_action( 'wp_loaded', 'disable_theme_registration_notice' );
function disable_theme_registration_notice() {
  update_site_option( 'the7_registered', 'yes' );
}

// Hide WPPUS license key warning on plugins page if there is a license key
//
add_action( 'admin_head', 'cdt_alter_license_notice', 99, 0 );
function cdt_alter_license_notice() {
  $handle = CDT_SLUG . '-wppus-hide-licence-warnings';
  $js = plugins_url(CDT_SLUG . '/js/wppus-hide-licence-warnings.js');
  wp_register_script( $handle, $js, array( 'wp-i18n', 'jquery' ) );
  wp_set_script_translations( $handle, CDT_TXDOM );
  wp_enqueue_script( $handle, $js );
  foreach ( [ 'CDT_SLUG', 'CDT_DATA_SLUG', 'CDT_DATA_PLUGIN', 'CDT_TXDOM', 'CDT_REGISTER_TEXT' ] as $CONST ) {
    wp_add_inline_script( $handle, "const $CONST = '" . constant($CONST) . "';", 'before' );
  }
  wp_add_inline_script( $handle, "const CDT_SHOW_HIDE = '" . __( 'Show/Hide License key', 'casting-director-tools' ) . "';", 'before' );
}
