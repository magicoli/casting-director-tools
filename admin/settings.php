<?php
/**
 * Settings
 *
 * Author: Olivier van Helden
 * Version: 0.0.1
 */

if ( ! defined( 'WPINC' ) ) die;

function casting_director_tools_register_settings() {
  // add_option( 'menu_categories_enabled', false);
  // register_setting( 'casting_director_tools', 'menu_categories_enabled');
  // add_option( 'woocommerce_checkout_simplify', false);
  // register_setting( 'casting_director_tools', 'woocommerce_checkout_simplify');
  casting_director_tools_add_option( 'woocommerce_extra_body_classes', false, 'boolean', 'WooCommerce');
  // register_setting( 'casting_director_tools', 'woocommerce_extra_body_classes');
  // add_option( 'woocommerce_disable_product_lightbox', false);
  // register_setting( 'casting_director_tools', 'woocommerce_disable_product_lightbox');
  // add_option( 'woocommerce_disable_product_zoom', false);
  // register_setting( 'casting_director_tools', 'woocommerce_disable_product_zoom');
}
add_action( 'admin_init', 'casting_director_tools_register_settings' );

function casting_director_tools_display_settings_page()
{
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

function casting_director_tools_add_option($option, $default=NULL, $type='string', $category='default') {
    global $CastingDirectorSettings;
    if(empty($category) || empty($option)) return;

    $CastingDirectorSettings[$category][$option]['type']=$type;
    $CastingDirectorSettings[$category][$option]['default']=$default;
    add_option( $option, $default);
    register_setting( 'casting_director_tools', $option);
}
