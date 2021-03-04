<?php
/**
 * Settings
 *
 * Author: Olivier van Helden
 * Version: 0.0.1
 */

if ( ! defined( 'WPINC' ) ) die;

function cdt_register_settings() {
  if ( ! current_user_can( 'manage_options' ) ) {
    $readonly=true;
  }
  cdt_settings_add_option('cdt_coffee', "", array(
    'name' => __('Make coffee after login'),
    'type'=>'boolean',
    'readonly' => $readonly,
  ));
  cdt_settings_add_option( 'license_key_casting-director-tools', "", array(
    'name' => __('Licence key'),
    'description' => __('Licence key will unlock automatic updates and future features.'),
    'readonly' => $readonly,
  ));
  cdt_settings_add_option( 'cdt_token', "", array(
    'name' => __('Token'),
    'description' => __('Random string, used to authenticate passwordless exports. If changed, any existing automation must be reconfigured with the new download url.'),
    'readonly' => $readonly,
  ));
  cdt_settings_add_option( 'cdt_profile_url_endpoint', "", array(
    'category' => __('Profiles'),
    'name' => __('Profiles URL endpoint'),
    'type'=>'text',
    'default'=>'author',
    'readonly' => $readonly,
  ));
  cdt_settings_add_option( 'cdt_adduser_clean', "", array(
    'category' => __('Profiles'),
    'name' => __('Adjust "add user" form'),
    'type'=>'boolean',
    'readonly' => $readonly,
    'description' => __('Hide and automatically generate user_login, require first and last name, strip unnecessary fields.'),
  ));
  cdt_settings_add_option( 'cdt_adduser_clean_admin', "", array(
    'category' => __('Profiles'),
    'name' => __('Adjust "add user" form for admin too'),
    'type'=>'boolean',
    'description' => __('For debug purpose.'),
    'readonly' => (get_option('cdt_adduser_clean')) ? $readonly : true,
  ));
  // cdt_settings_add_option( 'cdt_export_url', "", array(
  //   'name' => __('Download url'),
  //   'type'=>'showlink',
  // ));
  // cdt_settings_add_option( 'cdt_export_vcf', "", array(
  //   'name' => __('Address book'),
  //   'type'=>'showlink',
  // ));
}
add_action( 'admin_init', 'cdt_register_settings' );

function cdt_display_settings_page()
{
  global $CastingDirectorOptions;
	// if ( ! current_user_can( 'manage_options' ) ) {
	// 		return;
	// }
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
