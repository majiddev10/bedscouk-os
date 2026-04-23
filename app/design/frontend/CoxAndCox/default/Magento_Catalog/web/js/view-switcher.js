define([
    'jquery',
    'mage/cookies'
], function($) {

    var root;

    var viewSwitcher = {
        init: function (config, element) {
            /* Switcher for view modes on product listing page */
            root = this;

            this.$el = $(element);
            this.$viewModes = this.$el.find('.js-view-mode');
            this.$grid = $('.' + config.gridClass);

            this.modeClasses = [];

            this.cookieName = 'category_view_switcher_mode';
            this.cookieLifetime = config.cookieLifetime;

            this.buildAvailableModesList();

            this.$viewModes.on('click', function () {
                root.setMode($(this).data('view-mode-class'));
            });

            this.setModeFromCookie();
        },

        buildAvailableModesList: function () {
            this.$viewModes.each(function () {
                /* Create array of all grid classes */
                root.modeClasses.push($(this).data('view-mode-class'));
            });
        },

        setMode: function (className) {
            var $activeButton = $('[data-view-mode-class="' + className + '"]');

            $activeButton.addClass('is-active').siblings().removeClass('is-active');

            for (var i=0;i<this.modeClasses.length;++i) {
                /* Remove each of the grid classes from the array */
                this.$grid.removeClass(root.modeClasses[i]);
            }

            this.$grid.addClass(className);

            this.setCookie(className);
        },

        setCookie: function (cookie) {
            $.mage.cookies.set(this.cookieName, cookie, this.cookieLifetime);
        },

        setModeFromCookie: function () {
            var cookie = $.mage.cookies.get(this.cookieName)

            if (cookie) {
                this.setMode(cookie);
            }
        }
    };

    return function (config, element) {
        viewSwitcher.init(config, element);
    };

});
