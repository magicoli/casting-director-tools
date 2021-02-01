<div class="wrap">
	<h1><?php echo PLUGIN_NAME; ?></h1>
	<!-- <h1>OpenSimulator</h1> -->
  <?php screen_icon(); ?>
	<form method="post" action="options.php">
		<?php settings_fields( 'casting_director_tools' ); ?>
		<table class=form-table>

      <!-- Menu Categories section -->
			<!-- <tr><th colspan=2>
				<h2><?php _e("Menu categories");?></h2>
			</th></tr>
			<tr valign="top">
				<th scope="row"></th>
				<td><input type="checkbox" class=regular-text id="menu_categories_enabled" name="menu_categories_enabled" <?php if (get_option('menu_categories_enabled')) echo "checked"; ?> /><label for="menu_categories_enabled"><?php _e("Generate categories submenus");?></label></td>
			</tr> -->
      <!-- End Menu Categories section -->

			<!-- Menu Categories section -->
			<tr><th colspan=2>
				<h2><?php _e("WooCommerce");?></h2>
			</th></tr>
			<!-- <tr valign="top">
				<th scope="row"></th>
				<td><input type="checkbox" class=regular-text id="woocommerce_checkout_simplify" name="woocommerce_checkout_simplify" <?php if (get_option('woocommerce_checkout_simplify')) echo "checked"; ?> /><label for="woocommerce_checkout_simplify"><?php _e("Remove checkout address fields");?></label></td>
			</tr> -->
			<tr valign="top">
				<th scope="row"></th>
				<td><input type="checkbox" class=regular-text id="woocommerce_extra_body_classes" name="woocommerce_extra_body_classes" <?php if (get_option('woocommerce_extra_body_classes')) echo "checked"; ?> /><label for="woocommerce_extra_body_classes"><?php _e("Add extra body classes");?></label></td>
			</tr>
			<!-- <tr valign="top">
				<th scope="row"></th>
				<td><input type="checkbox" class=regular-text id="woocommerce_disable_product_zoom" name="woocommerce_disable_product_zoom" <?php if (get_option('woocommerce_disable_product_zoom')) echo "checked"; ?> /><label for="woocommerce_disable_product_zoom"><?php _e("Disable product zoom");?></label></td>
			</tr>
			<tr valign="top">
				<th scope="row"></th>
				<td><input type="checkbox" class=regular-text id="woocommerce_disable_product_lightbox" name="woocommerce_disable_product_lightbox" <?php if (get_option('woocommerce_disable_product_lightbox')) echo "checked"; ?> /><label for="woocommerce_disable_product_lightbox"><?php _e("Disable product lightbox");?></label></td>
			</tr> -->
      <!-- End Menu Categories section -->

		</table>
		<?php  submit_button(); ?>
	</form>
</div>
