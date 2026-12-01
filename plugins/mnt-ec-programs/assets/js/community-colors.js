jQuery(function ($) {
    $('.mnt-ec-color-picker').wpColorPicker();
    // WordPress adds terms via AJAX; reset the picker only after a successful add.
    $(document).ajaxSuccess(function (event, xhr, settings) {
        if (typeof settings.data === 'string' && /(?:^|&)action=add-tag(?:&|$)/.test(settings.data) && xhr.responseXML && xhr.responseXML.getElementsByTagName('term_id').length) {
            $('.mnt-ec-color-picker').val('').trigger('change');
        }
    });
});
