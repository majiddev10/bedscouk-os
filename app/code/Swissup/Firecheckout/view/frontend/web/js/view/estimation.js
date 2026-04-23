define([
    'uiComponent',
    'Magento_Checkout/js/model/quote',
    'Magento_Catalog/js/price-utils',
    'Magento_Checkout/js/model/totals',
    'Magento_Checkout/js/model/sidebar',
    'jquery',
    'mage/collapsible'
], function (Component, quote, priceUtils, totals, sidebarModel, $) {
    'use strict';

    return Component.extend({
        isLoading: totals.isLoading,

        /**
         * Called after Knockout renders the template.
         */
        initCollapse: function (element) {
            var $el = $(element).find('.accordion.estimated-with-summary');

            if ($el.length && !$el.data('mageCollapsible')) {
                $el.collapsible({
                    collapsible: true,
                    openedState: 'active',
                    active: false,
                    animate: { duration: 500, easing: 'easeOutCubic' }
                });
            }
        },

        getQuantity: function () {
            if (totals.totals()) {
                return parseFloat(totals.totals()['items_qty']);
            }
            return 0;
        },

        getPureValue: function () {
            if (totals.totals()) {
                return parseFloat(totals.getSegment('grand_total').value);
            }
            return 0;
        },

        showSidebar: function () {
            sidebarModel.show();
        },

        getFormattedPrice: function (price) {
            return priceUtils.formatPriceLocale(price, quote.getPriceFormat());
        },

        getValue: function () {
            return this.getFormattedPrice(this.getPureValue());
        }
    });
});
