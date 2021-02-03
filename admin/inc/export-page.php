<?php
    if ($_GET['export'] ?? 0) {
      // echo "OK GOT IT";
        require(plugin_dir_path(__FILE__) . 'export-download.php');
        die();
    }
?>
<div class="wrap">
<h1>Export talents</h1>
<p>Generating and downloading data can negatively impact system performance.</p>
<?php
foreach (['user'] as $k => $v) {
  $url = esc_url( add_query_arg(
		'page','casting-director-tools-talents',
    // 'export',$v,
		get_admin_url() . "admin.php"
	) );
  $url = esc_url( add_query_arg(
		// 'page','casting-director-tools',
    'export',$v,
		$url
	) );
  // $link=add_query_arg('export',$v,get_permalink());
?>
    <!-- <p> -->
      <a class="cdt-export-link" target="_blank" href="<?=$url?>">
          <!-- "<?php  ?>"> -->
            <button>Download talents</button>
        </a>
    <!-- </p> -->
    <!-- <script type="text/javascript">
        jQuery('.cdt-export-link').off().on('click', function(e) {
            if (!confirm('Generating and downloading meta data can negatively impact system performance. Are you sure you want to continue?')) {
                e.preventDefault();
            }
        });
    </script> -->
<?php } // endforeach ?>
</div>
