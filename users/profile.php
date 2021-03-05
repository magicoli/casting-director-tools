<?php
/**
 * Settings
 *
 * Author: Olivier van Helden
 * Version: 0.1
 */

###
# TODO: setting for name capitalization
#
// add_action( 'plugins_loaded', 'um_disable_capitalize', 0 );
// function um_disable_capitalize() {
//   if(is_um_active()) {
//     UM()->options()->set('force_display_name_capitlized'),false);
//   }
// }

if ( ! defined( 'WPINC' ) ) die;

add_action('admin_init', 'cdt_user_profile_fields_disable');
function cdt_user_profile_fields_disable() {
  global $pagenow;

  // apply only to user profile or user edit pages
  if ($pagenow!=='profile.php' && $pagenow!=='user-edit.php' && $pagenow!=='user-new.php') {
    return;
  }

  if($pagenow!=='profile.php' && $pagenow!=='user-edit.php')
  add_action( 'admin_footer', 'cdt_user_profile_fields_disable_login_field' );

  if(!get_option('cdt_adduser_clean')) return;

  // do not change anything for the administrator
  // if (current_user_can('administrator')) return;
  add_action( 'admin_footer', 'cdt_user_profile_fields_disable_js' );
}

function cdt_user_profile_fields_disable_login_field() {
  ?>
  <script>
  jQuery(document).ready( function($) {
    $('#user_login').val('auto-generated');
    $('#user_login').attr("aria-required", false);
		$('tr.form-field:has(#user_login)').attr("hidden", "true");
		$('tr.form-field:has(#first_name)').addClass("form-required");
		$('tr.form-field:has(#last_name)').addClass("form-required");
    // $('tr.form-field:has(#url)').attr("hidden", "true");
    // $('tr:has(#um-role)').attr("hidden", "true");
    // $('tr:has(#ure_other_roles_list)').attr("hidden", "true");
    // $('tr:has(#ure_select_other_roles)').attr("hidden", "true");
  });
  </script>
<?php
}

/**
* Disables selected fields in WP Admin user profile (profile.php, user-edit.php)
*/
function cdt_user_profile_fields_disable_js() {
  ?>
  <script>
  jQuery(document).ready( function($) {
    var fields_to_hide = ['ure_other_roles_list', 'um-role', 'url'];
    for(i=0; i<fields_to_hide.length; i++) {
      if ( $('#'+ fields_to_hide[i]).length ) {
        $('tr:has(#' + fields_to_hide[i] +')').attr("hidden", "true");
      }
    }

    var fields_to_disable = ['role', 'ure_select_other_roles', 'ure_other_roles_list'];
    for(i=0; i<fields_to_disable.length; i++) {
      if ( $('#'+ fields_to_disable[i]).length ) {
        $('#'+ fields_to_disable[i]).attr("disabled", "disabled");
      }
    }

  });
</script>
<?php
}

function cdt_generate_user_login($data) {
  if($_REQUEST['user_login'] != "auto-generated") return $data;

  global $wpdb;
  $user = $wpdb->get_row($wpdb->prepare("select * from ".$wpdb->prefix."users where user_email = %s", $_REQUEST['email']));
  if($user) return $data;
  // echo "User: <pre>" . print_r($user, true) . "</pre>";
  // echo "Request: <pre>" . print_r($_REQUEST, true) . "</pre>"; exit;
  if ( $_REQUEST['first_name'] && $_REQUEST['last_name']) {
    $user_login = strtolower(preg_replace("/[^[:alnum:]]+/", ".",
      $_REQUEST['first_name'] .".". $_REQUEST['last_name']
    ));
  } else if ( $_REQUEST['email'] ) {
    $user_login = strtolower(preg_replace("/[^[:alnum:]]+/", ".",
      $user->first_name . "." . $user->last_name
    ));
  }
  // if(empty($user_login)) return $data; // $user_login empty, should never happen

  $i="";
  while($check = $wpdb->get_row($wpdb->prepare("SELECT * FROM ".$wpdb->prefix."users where user_login = '%s'", "$user_login$i"))) {
    $i++;
  }
  if(!empty($i)) $user_login="${user_login}.${i}";

  $data['user_login'] = $user_login;
  $data['user_nicename'] = $user_login;
  return $data;
}
// add_action( 'wp_pre_insert_user_data', 'cdt_generate_user_login', 10, 1);
add_filter( 'wp_pre_insert_user_data', 'cdt_generate_user_login' );

add_action("admin_init", "cdt_fix_nickname_and_redirect_to_profile");
function cdt_fix_nickname_and_redirect_to_profile() {
	if(!empty($_GET['id']) && !empty($_GET['update']) && ($_GET['update'] == 'add')) {
		$userid = $_GET['id'];
		$user = get_userdata( $userid );
    update_user_meta($userid, 'nickname', $user->user_login);

    // if(is_plugin_active('ultimate-member')) $redirect = "/profil/$user->user_login";
    // else $redirect = admin_url("/user-edit.php?user_id=".$user->ID);
    $redirect = "/profil/" . $user->user_login . "/?um_action=edit";
		wp_redirect( $redirect );
	}
}

add_action( 'register_form', 'cdt_register_form' );
add_action( 'woocommerce_register_form_start', 'cdt_register_form' );
function cdt_register_form() {
  $first_name = ( ! empty( $_POST['first_name'] ) ) ? trim( $_POST['first_name'] ) : '';
  $last_name = ( ! empty( $_POST['last_name'] ) ) ? trim( $_POST['last_name'] ) : '';

  ?>
  <p class="form-row form-row-first">
    <label for="first_name"><?php _e( 'First Name' , 'casting-director-tools') ?> <span class="required">*</span></label>
    <input type="text" name="first_name" id="first_name" class="input" value="<?php echo esc_attr( wp_unslash( $first_name ) ); ?>" size="25" required />
  </p>

  <p class="form-row form-row-last">
    <label for="last_name"><?php _e( 'Last Name' , 'casting-director-tools') ?> <span class="required">*</span></label>
    <input type="text" name="last_name" id="last_name" class="input" value="<?php echo esc_attr( wp_unslash( $last_name ) ); ?>" size="25" required />
  </p>
  <div class="clear"></div>

  <?php
}

//2. Add validation. In this case, we make sure first_name is required.
add_filter( 'registration_errors', 'cdt_registration_errors', 10, 3 );
add_filter( 'woocommerce_registration_errors', 'cdt_registration_errors', 10, 3 );
function cdt_registration_errors( $errors, $sanitized_user_login, $user_email ) {

  if ( empty( $_POST['first_name'] ) || ! empty( $_POST['first_name'] ) && trim( $_POST['first_name'] ) == '' ) {
    $errors->add( 'first_name_error', sprintf('<strong>%s</strong>: %s.', __( 'Error', 'casting-director-tools' ), __('You must include a first name', 'casting-director-tools' ) ) );
  }
  if ( empty( $_POST['last_name'] ) || ! empty( $_POST['last_name'] ) && trim( $_POST['last_name'] ) == '' ) {
    $errors->add( 'last_name_error', sprintf('<strong>%s</strong>: %s.', __( 'Error', 'casting-director-tools' ), __('You must include a last name', 'casting-director-tools' ) ) );
  }
  return $errors;
}

//3. Finally, save our extra registration user meta.
add_action( 'user_register', 'cdt_user_register' );
add_action( 'woocommerce_created_customer', 'cdt_user_register' );
function cdt_user_register( $user_id ) {
  if ( ! empty( $_POST['first_name'] ) ) {
    update_user_meta( $user_id, 'first_name', trim( $_POST['first_name'] ) );
    update_user_meta( $user_id, 'last_name', trim( $_POST['last_name'] ) );
  }
}
