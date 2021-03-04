<?php
/**
 * Settings
 *
 * Author: Olivier van Helden
 * Version: 0.0.1
 */

if ( ! defined( 'WPINC' ) ) die;

global $CastingDirectorOptions;
function cdt_register_settings_pages() {
  // default Settings submenu
  // add_options_page('Casting Director Tools', 'Casting Director Tools', 'manage_options', casting-director-tools, 'cdt_display_settings_page');

  // Own menu
  add_menu_page(
    'Casting Director Tools', // page title
    'Casting Director', // menu title
    'list_users', // capability
    'casting-director-tools', // slug
    'cdt_display_talents_page', // callable function
    // plugin_dir_path(__FILE__) . 'options.php', // slug
    // null,	// callable function
    plugin_dir_url(__FILE__) . '../assets/icon-24x24.png', // icon url
    2 // position
  );
  add_submenu_page(
    'casting-director-tools',
    __('Talents', 'casting-director-tools'),
    __('Talents', 'casting-director-tools'),
    'list_users',
    'casting-director-tools',
    'cdt_display_talents_page',
  );
  add_submenu_page(
    'casting-director-tools',  // parent_slug
    sprintf(__('%s Settings', 'casting-director-tools'), 'Casting Director Tools'), // $page_title
    __('Settings', 'casting-director-tools'), // menu_title
    'list_users',
    // 'manage_options', // capability
    'casting-director-tools-settings', // menu_slug
    'cdt_display_settings_page', // callable function
  );
  // add_submenu_page(
  //   '', // parent_slug
  //   '', // $page_title
  //   '', // menu_title
  //   '', // capability
  //   '', // menu_slug
  //   '', // callable function
  //   '', // position
  // );
}
add_action('admin_menu', 'cdt_register_settings_pages');
