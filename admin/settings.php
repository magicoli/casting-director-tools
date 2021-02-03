<?php
/**
 * Settings
 *
 * Author: Olivier van Helden
 * Version: 0.0.1
 */

if ( ! defined( 'WPINC' ) ) die;

function cdt_register_settings() {
  cdt_settings_add_option( 'cdt_licence_key', "", array(
    'name' => 'Licence key',
    'description' => 'Licence key will unlock automatic updates and future features.',
  ));
  cdt_settings_add_option( 'cdt_token', "", array(
    'name' => 'Token',
    'type'=>'password',
    'description' => 'A random string, for authentication-less exports. If changed, any existing automation must be updated with the new export url.',
  ));
  cdt_settings_add_option('cdt_coffee', "", array(
    'name' => 'Make coffee after login',
    'label' => 'Yes',
    'type'=>'boolean',
  ));
}
add_action( 'admin_init', 'cdt_register_settings' );

function cdt_display_settings_page()
{
  global $CastingDirectorOptions;
	if ( ! current_user_can( 'manage_options' ) ) {
			return;
	}
	require(plugin_dir_path(__FILE__) . 'inc/settings-page.php');
}

function cdt_settings_link( $links ) {
	// Build and escape the URL.
	$url = esc_url( add_query_arg(
		'page',
		'casting-director-tools',
		get_admin_url() . 'options-general.php'
	) );
	// Create the link.
	$settings_link = "<a href='$url'>" . __( 'Settings' ) . '</a>';
	// Adds the link to the end of the array.
	array_push(
		$links,
		$settings_link
	);
	return $links;
} //end cdt_settings_link()
add_filter( 'plugin_action_links_casting-director-tools/casting-director-tools.php', 'cdt_settings_link' );

function cdt_settings_add_option($option, $default=NULL, $args) {
    global $CastingDirectorOptions;
    if(empty($option)) return;

    if(empty($args['category'])) $args['category'] = 'default';
    if(empty($args['type'])) $args['type'] = 'string';
    if(empty($args['name'])) $args['name'] = $option;

    $CastingDirectorOptions[$args['category']][$option]=$args;
    add_option( $option, $default);
    register_setting( 'casting_director_tools', $option);
}
