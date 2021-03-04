<?php
if ( ! defined( 'WPINC' ) ) die;

switch ($_GET['export']) {
  case 'csv':
    $ContentType="text/csv";
    break;
  case 'vcf':
    $ContentType="text/x-vcard";
    break;

  default:
    echo "Unknown format " . $_GET['export'];
    echo __("Unknown format");
    die;
}
$ext=$_GET['export'];
global $wpdb;

$source = get_temp_dir() . "cdt-export-download.$ext";
$fp = fopen($source, 'w');

// $profilebaseurl = dirname(um_user_profile_url());
$profilebaseurl=get_site_url() . "/" . (get_option('cdt_profile_url_endpoint') ? get_option('cdt_profile_url_endpoint') : 'author') . "/";

$args = array(
  'role_in'    => array('members','um_member','um_expired_member','free-member','subscriber','customer'),
  'orderby' => array('ID'),
  'order'   => 'DESC',
);
// $query="select um_key from {$wpdb->prefix}um_metadata group by um_key order by um_key";
// $results = $wpdb->get_results("$query");
// foreach($results as $object) {
//   $um_keys[] = $object->um_key;
//   // echo "'$object->um_key',\n";
// }
$um_keys=array(
  'nickname', // 1121
  'first_name', // 711
  'last_name', // 1041
  'phone_number', // 765
  // 'mobile_number', // 5
  // 'numtel', // 4
  'birth_date', // 612

  'country', // 14
  'country_21', // 65
  'region', // 4


  'langue', // 4
  'langue_16', // 27
  'Langues', // 107

  'facebook', // 276
  'linkedin', // 88
  'instagram', // 236
  'youtube', // 128

  'pro', // 2
  'prof', // 4
  'professionele', // 2
  'role_select', // 1

  'video_vimeo', // 102
  'video_youtube', // 88
  'videoautre', // 219
  'videovim', // 2

  // 'adresse', // 4
  //
  // 'description', // 368
  // 'biogr', // 419
  // 'cover_photo', // 4
  //
  // 'profile_privacy', // 1
  //
  // 'Bio', // 1
  // 'CV', // 480
  // 'profile_photo', // 3
  // 'photos', // 728
  // 'photos_17', // 679
  // 'photos_17_18', // 617
  // 'photos_17_18_19', // 511
  // 'photos_17_18_19_20', // 423

  'Cicatrices', // 4
  'confection', // 70
  'Couleurcheveux', // 109
  'encolure', // 47
  'gender', // 5
  'hanche', // 75
  'hauteur', // 174
  'hide_in_members', // 3
  'LongueurCheveux', // 113
  'LongueurJeans', // 59
  'Piercing', // 4
  'pointure', // 58
  'poitrine', // 117
  'taille', // 112
  'taillejeans', // 84
  'Tatouage', // 4
  'Yeux', // 95
  //
  // 'um_member_directory_data', // 8
  // 'wp_capabilities', // 13
);
// print_r($um_keys);

// $membersquery = new WP_User_Query( $args );
// $users = $membersquery->get_results();
$users = get_users( $args );

$i=0;
foreach ( $users as $user ) {
  // fputcsv($fp, array_keys($user));
  // print_r($user);
  $um = UM()->user($user-ID);

  $meta = get_user_meta($user->ID);
  $row=array(
    'ID' => $user->ID,
    'first_name' => $meta['first_name'][0],
    'last_name' => $meta['last_name'][0],
    'birth_date' => '', // 612
    'user_email' => $user->user_email,
    'phone_number' => '', // 765
    // 'mobile_number', // 5
    // 'numtel', // 4

    'profile' => $profilebaseurl . $user->user_nicename . "/",
    'user_nicename' => $user->user_nicename,
    'website' => $user->user_url,
    // 'age' => '', // 612
    // 'display_name' => $user->display_name,
    // 'description' => $meta['description'][0],
    // 'user_pass' => $user->user_pass,
    // 'user_login' => $user->user_login,
    // 'nickname' => $meta['nickname'][0],
    'user_registered' => $user->user_registered,
    // 'locale' => $meta['locale'][0],
    // 'user_status' => $user->user_status,
    // 'user_activation_key' => $user->user_activation_key,
    // 'query' => $query,
  );
  $query = "select um_key, um_value FROM {$wpdb->prefix}um_metadata WHERE user_id=" . $user->ID . ";";
  $results = $wpdb->get_results("$query", OBJECT_K);
  // $result = $wpdb->get_results($query);
  foreach($um_keys as $key) {
    $string=$results[$key]->um_value;
    if (is_array(unserialize($string))) {
      $value=implode(",", unserialize($string));
    } else {
      $value=$string;
    }
    switch ($key) {
      case 'phone_number':
      case 'mobile_number':
      case 'numtel':
      $row[$key] = ($value) ? "$value " : "";
      break;

      case 'birth_date':
      // $row[$key] = preg_replace(':(\d{4})/(\d{2})/(\d{2}):', '${3}/${2}/${1}', $value);
      $row[$key] = ($value) ? date("d/m/Y", strtotime($value)) : NULL;
      break;

      default:
      $row[$key] = $value;
      break;
    }
  }

  switch ($_GET['export']) {
    case 'csv':
      if($i==0) fputcsv($fp, array_keys($row));
      fputcsv($fp, $row);
      // code...
      break;

    case 'vcf':
      $vCard = "BEGIN:VCARD\r\n";
      $vCard .= "VERSION:3.0\r\n";
      $vCard .= "FN:" . $row['first_name'] . " " . $row['last_name'] . "\r\n";
      $vCard .= "TITLE:" . $company_name . "\r\n";

      $vCard .= "EMAIL;TYPE=internet,pref:" . $row['user_email'] . "\r\n";
      // if($getPhoto) $vCard .= "PHOTO;ENCODING=b;TYPE=JPEG:" . $photo . "\r\n"; }
      $vCard .= "TEL;TYPE=work,voice:" . $row['mobile_number'] . "\r\n";
      $vCard .= "UID:" . $row['user_nicename'] . "@{$_SERVER['SERVER_NAME']}\r\n";
      $vCard .= "END:VCARD\r\n";

      fwrite($fp, $vCard);
  }
  $i++;
  // if($i>5) break;
}

// $dest = wp_upload_dir()['basedir'] . "/export-download.$ext";
// rename($source, $dest);
fclose($fp);

header("Content-type: $ContentType charset=" . get_bloginfo('charset'));
header("Content-Disposition: attachment; filename=\"" . 'Casting Director Tools' . "-export.$ext\"");
header("Pragma: no-cache");
header("Expires: 0");
readfile($source);
unlink($source);
die;
