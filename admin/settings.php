<?php
/**
 * Settings
 *
 * Author: Olivier van Helden
 * Version: 0.0.1
 */

if ( ! defined( 'WPINC' ) ) die;

function casting_director_tools_register_settings() {
  casting_director_tools_add_option( 'casting_director_tools_licence_key', "", array('name' => 'Licence key'));
  // casting_director_tools_add_option( 'woocommerce_checkout_simplify', false, array('name' => 'Remove address from checkout form', 'type' => 'boolean', 'category' => 'WooCommerce'));
  // casting_director_tools_add_option( 'woocommerce_extra_body_classes', false, array('name' => 'Add WooCommerce body classes', 'type' => 'boolean', 'category' => 'WooCommerce'));
}
add_action( 'admin_init', 'casting_director_tools_register_settings' );

function casting_director_tools_display_settings_page()
{
  global $CastingDirectorOptions;
	if ( ! current_user_can( 'manage_options' ) ) {
			return;
	}
	require(plugin_dir_path(__FILE__) . 'inc/settings-page.php');
}

function casting_director_tools_settings_link( $links ) {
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
} //end casting_director_tools_settings_link()
add_filter( 'plugin_action_links_casting-director-tools/casting-director-tools.php', 'casting_director_tools_settings_link' );

function casting_director_tools_add_option($option, $default=NULL, $args) {
    global $CastingDirectorOptions;
    if(empty($option)) return;

    if(empty($args['category'])) $args['category'] = 'default';
    if(empty($args['type'])) $args['type'] = 'string';
    if(empty($args['name'])) $args['name'] = $option;

    $CastingDirectorOptions[$args['category']][$option]=$args;
    add_option( $option, $default);
    register_setting( 'casting_director_tools', $option);
}
