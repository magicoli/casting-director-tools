jQuery(function($) {
  // Constants must be defined before via php or here
  //
  // CDT_SLUG  your plugin slug (aka directory name)
  // CDT_DATA_PLUGIN the plugin file, usually CDT_SLUG/CDT_SLUG.php
  // CDT_SHOW_HIDE the show/hide link text, eg "Show/Hide License Key"
  // CDT_REGISTER_TEXT the line added below empty license field, eg "Register your plugin at https://example.com"

  if ($('body').hasClass('wppus-license-form-alter-done-' + CDT_SLUG )) return;

  var installRow = $( "[data-plugin='" + CDT_DATA_PLUGIN + "']");
  var licenseRow = $( ".plugin-update-tr:has([data-package_slug='" + CDT_SLUG + "'])" );
  var switchClass = CDT_SLUG + '-license-switch';

  if(! installRow) return;

  $(".wrap-license[data-package_slug='" + CDT_SLUG + "']").each( function( index, element ) {
    element = $(element);

    if (element.find('.current-license').html().length) {
      licenseRow.hide();
      installRow.find('div.row-actions').append('<span> | <a class="'  + switchClass + '" href="#">' + CDT_SHOW_HIDE + '</a></span>');
    } else {
      licenseRow.show();
      licenseRow.find('.wrap-license').append( "<p class='getlicense'>" + CDT_REGISTER_TEXT + "</p>" );
    }
  });

  $( '.' + switchClass ).on('click', function(e) {
    e.preventDefault();
    licenseRow.toggle();
  });

  $('body').addClass('wppus-license-form-alter-done-' + CDT_SLUG);
});
