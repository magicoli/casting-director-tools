<?php
$export_url = get_option('cdt_export_url');
// $export_vcf = get_option(cdt_export_vcf);
?>
<div class="wrap">
  <h1 class=wp-heading-inline>Talents</h1>
  <a class=page-title-action href="<?=$export_url?>" class="page-title-action"><?php _e("Download", 'casting-director-tools'); ?></a>
  <?php if(!empty($export_vcf)) { ?>
    <a class=page-title-action href="<?=$export_vcf?>" class="page-title-action"><?php _e("Address book", 'casting-director-tools'); ?></a>
  <?php } ?>
  <p><?php _e("Use the download button to export the talents list as .csv", 'casting-director-tools'); ?> <?php if($export_vcf) { _e("or .vcf", 'casting-director-tools') ; } ?></p>
  <?php
  if(!get_option('cdt_token') |! get_option('license_key_casting-director-tools') ) {
    echo "<p>" . sprintf( __("For automation, a licence key and a token must be defined %sin settings page%s", 'casting-director-tools'),
    "<a href='" . menu_page_url('casting-director-tools-settings', false) . "'>",
    "</a>" ) . "</p>";
  }
  ?>
</div>
