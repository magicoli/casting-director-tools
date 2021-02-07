<?php
// if ($_GET['export'] ?? 0) {
//   // echo "OK GOT IT";
//   require(plugin_dir_path(__FILE__) . 'export-download.php');
//   die();
// }
$export_url = get_option(cdt_export_url);
$export_vcf = get_option(cdt_export_vcf);
?>
<div class="wrap">
  <h1 class=wp-heading-inline>Talents</h1>
  <a class=page-title-action href="<?=$export_url?>" class="page-title-action"><?php _e("Download"); ?></a>
  <?php if($export_vcf) { ?>
    <a class=page-title-action href="<?=$export_vcf?>" class="page-title-action"><?php _e("Address book"); ?></a>
  <?php } ?>
  <!-- <p>Generating and downloading data can negatively impact system performance.</p>
  <a class="cdt-export-link" target="_blank" href="<?=$export_url?>"><button>Download talents</button></a>
  <?=$export_url?> -->
  <p>Use the download button to export the talents list as .csv <?php if($export_vcf) { echo "or .vcf" ; } ?></p>
  <?php if(!get_option('cdt_token') |! get_option('cdt_licence_key') ) { ?>
    <p>For automation, a licence key and a token must be <a href="<?php menu_page_url('casting-director-tools-settings'); ?>">defined in settings page</a>.</p>
  <?php } ?>
</div>
