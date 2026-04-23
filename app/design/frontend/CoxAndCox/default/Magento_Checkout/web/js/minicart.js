define(['jquery'], function($) {
    'use strict';

    var $minicart = $("[data-block='minicart']"),
        $html = $('html'),
        namespace = 'minicart';

    $minicart.on('dropdowndialogclose', close);
    $minicart.on('dropdowndialogopen', beforeOpen);
    $(document).on('cox.mobileNavigationafterOpenCanvas', close);

    function beforeOpen() {
        $html.addClass('minicart-before-open');
        setTimeout(open, 42);
    }

    function open() {
        $html.addClass('minicart-open');
        $minicart.trigger(namespace + ':open');
    }

    function close() {
        $html.removeClass('minicart-before-open');
        $html.removeClass('minicart-open');
    }

    return;
});
