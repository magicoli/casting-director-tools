<?php
/**
 * Export talents
 *
 * Author: Olivier van Helden
 *    Includes code from https://github.com/linchpinsoftware/wordpress_flat_metadata
 * Version: 0.0.1
 *
 * @Package: Casting Director Tools
 */

if ( ! defined( 'WPINC' ) ) die;

function cdt_display_talents_page()
{
  global $CastingDirectorOptions;
	if ( ! current_user_can( 'list_users' ) ) {
			return;
	}
	require(plugin_dir_path(__FILE__) . 'inc/talents-page.php');
}

add_action('init', function () {
  $check=hash("md5", get_option('license_key_casting-director-tools').get_option('cdt_token') );
  if ($_GET['export'] ?? 0 && $_GET['page'] == 'casting-director-tools-talents' ) {
    if($check==$_GET['hash'] || current_user_can( 'list_users' ) ) {
      require(plugin_dir_path(__FILE__) . 'inc/export-download.php');
      die();
    }
  }
});
