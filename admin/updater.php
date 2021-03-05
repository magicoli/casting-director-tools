<?php

add_action( 'admin_head', 'cdt_alter_license_notice', 99, 0 );
function cdt_alter_license_notice() {
  global $wppus_alter_license_form;

  if ( $wppus_alter_license_form['casting-director-tools'] ) {

    return;
  }

  ?>
  <style>
    /* .button.wppus-license-switch {
      margin-left: 5px;
      font-weight: normal;
    } */
    /* .hidden {
      display: none;
    }
    #wrap_license_casting-director-tools* {
      display: none;
    } */
  </style>
  <script type="text/javascript">
    jQuery(function($) {

      if ($('body').hasClass('wppus-license-form-alter-done-casting-director-tools')) {
        return;
      }

      var licenseRow = $( ".plugin-update-tr:has([data-package_slug='casting-director-tools'])" );
      var installRow = $( "[data-slug='casting-director-tools']");
      if(! installRow) return;

      $(".wrap-license[data-package_slug='casting-director-tools']").each( function( index, element ) {
        element = $(element);

        if (element.find('.current-license').html().length) {
          var buttonText = "<?php echo esc_html_e( 'License key', 'casting-director-tools' ); ?>";

          licenseRow.hide();
          installRow.find('div.row-actions').append(' <span> | <a class="wppus-license-switch casting-director-tools" href="#">' + buttonText + '</a></span>');
        } else {
          licenseRow.show();
          var RegisterText = "<?php echo sprintf(__('Register on %s to get a license key', 'casting-director-tools'), '<a href=https://magiiic.com/wordpress/casting-director-tools/ target=_blank>Magiiic.com</a>'); ?>";
          licenseRow.find('.wrap-license').append( "<p class='getlicense'>" + RegisterText + "</p>" );
        }
      });

      $('.wppus-license-switch.casting-director-tools').on('click', function(e) {
        e.preventDefault();
        licenseRow.toggle();
      });

      $('body').addClass('wppus-license-form-alter-done-casting-director-tools');
    });

  </script>
  <?php

  $wppus_alter_license_form['casting-director-tools'] = true;
}
