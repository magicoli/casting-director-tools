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

function casting_director_tools_display_talents_page()
{
  global $CastingDirectorOptions;
	if ( ! current_user_can( 'manage_options' ) ) {
			return;
	}
	require(plugin_dir_path(__FILE__) . 'inc/export-page.php');
}

add_action('admin_init', function () {
    if ($_GET['export'] ?? 0 && $_GET['page'] == 'casting-director-tools-talents') {
        require(plugin_dir_path(__FILE__) . 'inc/export-download.php');
    }
});
//
// function casting_director_tools_export_link( $links ) {
// 	// Build and escape the URL.
// 	$url = esc_url( add_query_arg(
// 		'page',
// 		'casting-director-tools-talents',
// 		get_admin_url() . 'options-general.php'
// 	) );
// 	// Create the link.
// 	$settings_link = "<a href='$url'>" . __( 'Export' ) . '</a>';
// 	// Adds the link to the end of the array.
// 	array_push(
// 		$links,
// 		$settings_link
// 	);
// 	return $links;
// } //end casting_director_tools_export_link()
// add_filter( 'plugin_action_links_casting-director-tools/casting-director-tools-talents.php', 'casting_director_tools_export_link' );
