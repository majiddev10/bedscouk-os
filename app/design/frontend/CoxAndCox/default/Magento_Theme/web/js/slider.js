define(['jquery', 'slick'], function($) {
    'use strict'

    return function (config, node) {
        if (typeof(config.initializeOnEvent) == 'string') {
            // Initialize event for dynamic content such as
            // SLI product carousels
            var sliInit = function () {
                if($(node).find('.featured__item').length > config.slidesToShow) {
                    $(node).slick(config);
                }
            }

            // Initialize on:
            // Document ready: in case SLI content loads before this script
            // On custom event: In case SLI content loads after this script
            $(window).load(sliInit);
            $(node).on(config.initializeOnEvent, sliInit);

        } else {
            $(document).ready(function () {
                $(node).slick(config);
            });
        }
    }
});
