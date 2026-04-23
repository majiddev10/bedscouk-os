define([
    'ko',
    'jquery',
    'uiComponent',
    'mage/url',
    'Magento_Customer/js/model/customer',
], function (ko, $, Component, mageUrl, customer) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Swissup_Firecheckout/checkout/header'
        },
        isCustomerLoggedIn: customer.isLoggedIn,

        initialize: function () {
            this._super();

            // set up simple URLs
            this.storeLogo = this.getStoreLogoUrl();
            this.loginUrl = this.getLoginUrl();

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

        /**
         * Return store logo URL
         * Uses Magento’s default checkoutConfig.logoSrc if available
         */
        getStoreLogoUrl: function () {
            if (window.checkoutConfig && window.checkoutConfig.storeLogoUrl) {
                return window.checkoutConfig.storeLogoUrl;
            }
            // fallback path
            return this.buildUrl('media/logo/stores/1/logo_bk.png');
        },

        /**
         * Return login URL
         */
        getLoginUrl: function () {
            return this.buildUrl('customer/account/login');
        },
          /**
         * Return cart page URL
         */
        getCartUrl: function () {
            return this.buildUrl('checkout/cart/');
        },
        getCartIconUrl: function () {
            return require.toUrl('Swissup_Firecheckout/images/basket.svg');
        }
    });
});
