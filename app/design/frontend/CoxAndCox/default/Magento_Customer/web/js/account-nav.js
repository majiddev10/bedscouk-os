define(['jquery'], function($) {

    var navigation = function (config) {
        $(config.button).text($('.account-nav .nav.item.current').text());

        $(config.button).on('click', function(){
            $(config.nav).toggleClass('is-active');
        });
    }

    return navigation;
});
