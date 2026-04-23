define([
    'jquery',
    'ko',
    'uiComponent',
    'Magento_Checkout/js/model/quote',
    'Magento_SalesRule/js/action/set-coupon-code',
    'Magento_SalesRule/js/action/cancel-coupon',
    'Magento_SalesRule/js/model/coupon'
], function ($, ko, Component, quote, setCouponCodeAction, cancelCouponAction, coupon) {
    'use strict';

    // Shared state: all component instances read/write these
    var totals = quote.getTotals(),
        couponCode = coupon.getCouponCode(),
        isApplied = coupon.getIsApplied();

    if (totals()) {
        couponCode(totals()['coupon_code']);
    }
    isApplied(!!couponCode());

    return Component.extend({
        defaults: {
            template: 'Swissup_Firecheckout/payment/discount',

            /** Optional: can be passed from layout */
            formSelector: '',
            formId: '',
            inputId: '',
            headingId: '',
        },

        /** Shared observables */
        couponCode: couponCode,
        isApplied: isApplied,



        /**
         * Init component (create safe unique IDs)
         */
        initialize: function () {
            this._super();

            const uid = this.getUid();

            // Auto-generate IDs if not provided in layout XML
            this.formId = this.formId || ('discount-form-' + uid);
            this.inputId = this.inputId || ('discount-code-' + uid);
            this.headingId = this.headingId || ('discount-heading-' + uid);
            this.inputName = this.headingId || ('discount_code_' + uid);

            // Auto set formSelector if empty
            this.formSelector = this.formSelector || ('#' + this.formId);
            return this;
        },

        /**
         * Generate small unique suffix per instance
         */
        getUid: function () {
            return Math.random().toString(36).substring(2, 10);
        },

        /**
         * Apply coupon
         */
        apply: function () {
            if (this.validate()) {
                setCouponCodeAction(couponCode(), isApplied);
            }
        },

        /**
         * Cancel coupon
         */
        cancel: function () {
            if (this.validate()) {
                couponCode('');
                cancelCouponAction(isApplied);
            }
        },

        /**
         * Instance-specific form validation
         */
        validate: function () {
            const form = this.formSelector;

            // Trim spaces
            $(form + ' input[type="text"]').each(function () {
                $(this).val($(this).val().trim());
            });

            return $(form).validation() && $(form).validation('isValid');
        }
    });
});
