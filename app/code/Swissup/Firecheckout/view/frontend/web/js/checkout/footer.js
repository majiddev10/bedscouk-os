define([
    'ko',
    'jquery',
    'uiComponent',
    'mage/url',
], function (ko, $, Component, mageUrl) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Swissup_Firecheckout/checkout/footer',
        },

        initialize: function () {
            this._super();
            return this;
        },

        /**
         * Return store base URL (frontend)
         */
        getBaseUrl: function () {
            if (window.checkoutConfig && window.checkoutConfig.baseUrl) {
                return window.checkoutConfig.baseUrl;
            }
            return mageUrl.build('');
        },

        /**
         * Build a full URL from a relative path
         * Example: this.buildUrl('customer/account/login')
         */
        buildUrl: function (path) {
            return mageUrl.build(path);
        },
    });
});
