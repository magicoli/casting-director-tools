<?php

global $wpdb;
// $suffix = time() . rand() . rand();
// $tempTable = 'temp_cdt_export_' . $suffix;
// $wpdb->query('drop table if exists ' . $tempTable);
// $wpdb->query("create temporary table {$tempTable}(id bigint unsigned not null primary key, meta_value longtext)");
// $type = $_GET['export'];
// $baseTable = $wpdb->prefix . $type . 's';
// $table = $wpdb->prefix . $type . 'meta_flat';
// $wpdb->query('drop table if exists ' . $table);
// $wpdb->query("create table {$table} like {$baseTable}");
// $wpdb->query("insert into {$table} select * from {$baseTable}");
// $query = "select meta_key from {$wpdb->prefix}{$type}meta group by meta_key";
//
// foreach ($wpdb->get_results($query) as $k1 => $v1) {
//     $column = $wpdb->_real_escape($v1->meta_key);
//     $column = str_replace('-', '_', $column);
//     $wpdb->query("alter table {$table} add column {$column} longtext");
//     $wpdb->query('truncate ' . $tempTable);
//     $wpdb->query("insert into {$tempTable} select {$type}_id, group_concat(meta_value) from {$wpdb->prefix}{$type}meta where meta_key = '{$column}' group by {$type}_id, meta_key");
//     $wpdb->query("update {$table} f inner join {$tempTable} t on f.{$type}_id = t.id set {$column} = t.meta_value");
// }

$path = wp_upload_dir();
$dir = $path['path'];


$source = $dir . "/{$type}_{$suffix}.csv";
$fp = fopen($source, 'w');

$args = array(
  'role_in'    => array('members','um_member','um_expired_member','free-member','subscriber','customer'),
  'orderby' => array('user_nicename'),
  'order'   => 'ASC',
);
$query="select um_key from {$wpdb->prefix}um_metadata group by um_key order by um_key";
$results = $wpdb->get_results("$query");
foreach($results as $object) {
  $um_keys[] = $object->um_key;
  // echo "'$object->um_key',\n";
}
$um_keys=array(
  'nickname', // 1121
  'first_name', // 711
  'last_name', // 1041
  'birth_date', // 612
  'country', // 14
  'country_21', // 65
  'region', // 4

  'mobile_number', // 5
  'numtel', // 4
  'phone_number', // 765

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
  'photos', // 728
  'photos_17', // 679
  'photos_17_18', // 617
  'photos_17_18_19', // 511
  'photos_17_18_19_20', // 423

  // 'Cicatrices', // 4
  // 'confection', // 70
  // 'Couleurcheveux', // 109
  // 'encolure', // 47
  // 'gender', // 5
  // 'hanche', // 75
  // 'hauteur', // 174
  // 'hide_in_members', // 3
  // 'LongueurCheveux', // 113
  // 'LongueurJeans', // 59
  // 'Piercing', // 4
  // 'pointure', // 58
  // 'poitrine', // 117
  // 'taille', // 112
  // 'taillejeans', // 84
  // 'Tatouage', // 4
  // 'Yeux', // 95
  //
  // 'um_member_directory_data', // 8
  // 'wp_capabilities', // 13
);
// print_r($um_keys);

// $membersquery = new WP_User_Query( $args );
// $users = $membersquery->get_results();
$users = get_users( $args );

// echo '<ul>';
$i=0;
foreach ( $users as $user ) {
  // fputcsv($fp, array_keys($user));
  // print_r($user);
  // $meta = get_user_meta($user->ID);
  $row=array(
    'ID' => $user->ID,
    'user_email' => $user->user_email,
    'first_name' => $meta['first_name'][0],
    'last_name' => $meta['last_name'][0],
    // 'user_activation_key' => $user->user_activation_key,
    // 'locale' => $meta['locale'][0],
    // 'user_status' => $user->user_status,
    // 'display_name' => $user->display_name,
    // 'description' => $meta['description'][0],
    'user_login' => $user->user_login,
    'nickname' => $meta['nickname'][0],
    // 'user_pass' => $user->user_pass,
    'user_nicename' => $user->user_nicename,
    'website' => $user->user_url,
    'user_registered' => $user->user_registered,
    'profile' => get_author_posts_url( $user->ID, $user->user_nicename ),
    // 'query' => $query,
  );
  $query = "select um_key, um_value FROM {$wpdb->prefix}um_metadata WHERE user_id=" . $user->ID . ";";
  $results = $wpdb->get_results("$query", OBJECT_K);
  // $result = $wpdb->get_results($query);
  foreach($um_keys as $key) {
    $string=$results[$key]->um_value;
    if (is_array(unserialize($string))) {
      $array=unserialize($string);
      $value=implode(",", $array);
    } else {
      $value=$string;
    }
    $row[$key] = $value;
  }
  // print_r($row);
  // echo "UM\n";
  // print_r($um);
  if($i==0) fputcsv($fp, array_keys($row));
  fputcsv($fp, $row);
  $i++;
  // if($i>5) break;
}
// echo "</pre>";
// echo '</ul>';

// foreach ($wpdb->get_results("select * from {$table}", ARRAY_A) as $k1 => $v1) {
//     if ($k1 == 0) {
//         fputcsv($fp, array_keys($v1));
//     }
//     fputcsv($fp, $v1);
// }

fclose($fp);
$dest = $dir . "/{$type}meta_flat.csv";
rename($source, $dest);
// $wpdb->query('drop table ' . $tempTable);

header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=\"" . PLUGIN_NAME . "-export.csv\"");
header("Pragma: no-cache");
header("Expires: 0");
die(file_get_contents($dest));
