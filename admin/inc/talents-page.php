<?php
// if ($_GET['export'] ?? 0) {
//   // echo "OK GOT IT";
//   require(plugin_dir_path(__FILE__) . 'export-download.php');
//   die();
// }
$export_url = get_option(cdt_export_url);
?>
<div class="wrap">
  <h1 class=wp-heading-inline>Talents</h1>
  <a class=page-title-action href="<?=$export_url?>" class="page-title-action"><?php _e("Download"); ?></a>
  <!-- <p>Generating and downloading data can negatively impact system performance.</p>
  <a class="cdt-export-link" target="_blank" href="<?=$export_url?>"><button>Download talents</button></a>
  <?=$export_url?> -->
</div>
