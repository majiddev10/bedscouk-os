/*jshint browser:true jquery:true*/
define(['jquery'], function($) {
    'use strict';

    return function(config, node) {
        var timerHandle;
        var namespace = 'search';

        $(document).on('cox.mobileNavigationafterOpenCanvas', close);
        $(node).on('blur', handleBlur);
        $(node).on('focus', handleFocus);

        function handleFocus() {
            window.clearTimeout(timerHandle);
            open();
        }

        function handleBlur() {
            timerHandle = window.setTimeout(close, 250);
        }

        function open() {
            $(config.labelSelector).addClass('active');
            $(document).trigger(namespace + ':open');
        }

        function close() {
            $(config.labelSelector).removeClass('active');
        }
    };
});
