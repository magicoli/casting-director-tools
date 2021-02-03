<div class="wrap">
	<h1><?php echo PLUGIN_NAME; ?></h1>
	<!-- <h1>OpenSimulator</h1> -->
  <?php screen_icon(); ?>
	<form method="post" action="options.php">
		<?php settings_fields( 'casting_director_tools' ); ?>
		<table class=form-table>
<?php
			foreach ($CastingDirectorOptions as $category => $options) {
				do_settings_sections( 'cdt_sections' );
?>
      <!-- Menu Categories section -->
<?php		if($category!='default') { ?>
					<tr><th colspan=2>
						<h2><?php _e($category);?></h2>
					</th></tr>
<?php
				}
				foreach ($options as $option => $args) {
					$before="";
					$after="";
					// $type=($type=='boolean') ? 'checkbox' : $type;
					$default=$args['default'];
					$name=$args['name'];
					$checked=get_option($option) ? "checked" : "";
					$value=get_option($option);
					$value=$value ? $value : $default;
					$label="<label for='$option'>" . __("$name") . "</label>";
					$type=$args['type'];
					$description=($args['description']) ? "<div class=description>{$args['description']}</div>" : "";
					switch ($type) {
						case 'boolean':
							$type='checkbox';
							$input="<input id='$option' name='$option' type='$type' $checked/>";
							$after=$label;
							break;

						case 'string';
						case '';
						case NULL;
							$type='text';
						default:
							$input="<input id='$option' name='$option' type='$type' class=regular-text value='$value' $checked/>";
							$before=$label;
							break;
					}
					echo "
					<tr valign='top'>
						<th scope='row'>$before</th>
						<td>
						$input$after
						$description
						</td>
					</tr>";
 				};
			};
?>
		</table>
		<?php  submit_button(); ?>
	</form>
</div>
