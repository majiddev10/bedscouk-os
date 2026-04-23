define([
    'jquery',
    'matchMedia',
    'jquery/ui',
    'Magento_Theme/js/mobile-navigation',
    'Magento_Theme/js/mega-nav',
], function($, mediaCheck) {
    'use strict';

    var _name = 'navigation';

    $.widget('cox.' + _name, {
        options: {
            breakpoint: '(min-width: 1200px)',
        },

        /**
         *  @private
         */
        _create: function() {
            this._registerMedia();
        },

        /**
         *  @private
         */
        _registerMedia: function() {
            mediaCheck({
                media: this.options.breakpoint,
                entry: this._handleEntry.bind(this),
                exit: this._handleExit.bind(this),
            });
        },

        /**
         *  @private
         */
        _handleEntry: function() {
            this.element.data('coxMobileNavigation') &&
                this.element.mobileNavigation('destroy');

            this.element.meganav();
        },

        /**
         *  @private
         */
        _handleExit: function() {
            this.element.data('coxMegaNav') && this.element.meganav('destroy');
            this.element.mobileNavigation();
        },
    });

    return $.cox[_name];
});
