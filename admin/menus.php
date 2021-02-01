<?php
/**
 * Settings
 *
 * Author: Olivier van Helden
 * Version: 0.0.1
 */

if ( ! defined( 'WPINC' ) ) die;

global $CastingDirectorOptions;
function casting_director_tools_register_settings_pages() {
  // default Settings submenu
  // add_options_page(PLUGIN_NAME, PLUGIN_NAME, 'manage_options', PLUGIN_SLUG, 'casting_director_tools_display_settings_page');

  // Own menu
  add_menu_page(
    'Casting Director Tools', // page title
    'Casting Director', // menu title
    'manage_options', // capability
    'casting-director-tools', // slug
    'casting_director_tools_display_settings_page', // callable function
    // plugin_dir_path(__FILE__) . 'options.php', // slug
    // null,	// callable function
    plugin_dir_url(__FILE__) . '../assets/icon-24x24.png', // icon url
    2 // position
  );
  add_submenu_page('casting-director-tools',
    __('Casting Director Tools Status', "casting-director-tools"),
    __('Status'),
    'manage_options',
    'casting-director-tools',
    'casting_director_tools_display_settings_page');
}
add_action('admin_menu', 'casting_director_tools_register_settings_pages');
