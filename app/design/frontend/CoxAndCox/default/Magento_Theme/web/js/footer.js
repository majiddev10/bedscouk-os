define([
    'jquery',
    'matchMedia',
    'domReady!'
], function($, mediaCheck) {

    mediaCheck({
        media: '(min-width: 768px)',

        exit: function () {
            $('.link-block').click(function() {
                $(this).toggleClass('active');
                $(this).find("ul").slideToggle();
            });
        }

    });
});