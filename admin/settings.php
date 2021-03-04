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
    'name' => __('Make coffee after login', 'casting-director-tools'),
    'type'=>'boolean',
    'readonly' => $readonly,
  ));
  cdt_settings_add_option( 'license_key_casting-director-tools', "", array(
    'name' => __('Licence key', 'casting-director-tools'),
    'description' => __('Licence key will unlock automatic updates and future features.', 'casting-director-tools'),
    'readonly' => $readonly,
  ));
  cdt_settings_add_option( 'cdt_token', "", array(
    'name' => __('Token', 'casting-director-tools'),
    'description' => __('Random string, used to authenticate passwordless exports. If changed, any existing automation must be reconfigured with the new download url.', 'casting-director-tools'),
    'readonly' => $readonly,
  ));
  cdt_settings_add_option( 'cdt_profile_url_endpoint', "", array(
    'category' => __('Profiles', 'casting-director-tools'),
    'name' => __('Profiles URL endpoint', 'casting-director-tools'),
    'type'=>'text',
    'default'=>'author',
    'readonly' => $readonly,
  ));
  cdt_settings_add_option( 'cdt_adduser_clean', "", array(
    'category' => __('Profiles', 'casting-director-tools'),
    'name' => __('Adjust "add user" form', 'casting-director-tools'),
    'type'=>'boolean',
    'readonly' => $readonly,
    'description' => __('Hide and automatically generate user_login, require first and last name, strip unnecessary fields.', 'casting-director-tools'),
  ));
  cdt_settings_add_option( 'cdt_adduser_clean_admin', "", array(
    'category' => __('Profiles', 'casting-director-tools'),
    'name' => __('Adjust "add user" form for admin too', 'casting-director-tools'),
    'type'=>'boolean',
    'description' => __('For debug purpose.', 'casting-director-tools'),
    'readonly' => (get_option('cdt_adduser_clean')) ? $readonly : true,
  ));
  // cdt_settings_add_option( 'cdt_export_url', "", array(
  //   'name' => __('Download url', 'casting-director-tools'),
  //   'type'=>'showlink',
  // ));
  // cdt_settings_add_option( 'cdt_export_vcf', "", array(
  //   'name' => __('Address book', 'casting-director-tools'),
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
	$settings_link = "<a href='$url'>" . __( 'Settings' , 'casting-director-tools') . '</a>';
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
