define([
    'uiComponent',
    'ko',
    'jquery',
    'Magento_Customer/js/customer-data',
    'domReady!'
], function (Component, ko, $, customerData) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Focus_MattressAddon/mattress-addon',
            products: [],
            selectedSize: '',
            isModalVisible: false,
            isInfoPopupVisible: false,
            activeInfoProduct: null,
            selectedAddonProduct: null,
            addonProducts: {}
        },

        initialize: function () {
            this._super();

            this.products = ko.observableArray([]);
            this.selectedSize = ko.observable('');
            this.isModalVisible = ko.observable(false);
            this.isInfoPopupVisible = ko.observable(false);
            this.activeInfoProduct = ko.observable(null);
            this.selectedAddonProduct = ko.observable(null);

            this.hasAddonForSelectedSize = ko.computed(function () {
                var size = this.selectedSize();
                if (!size) {
                    return true;
                }

                var normalizedLabel = size.trim().replace(/Kingsize/gi, 'King Size');
                var productsForSize = this.addonProducts[normalizedLabel] || [];

                return productsForSize.length > 0;

            }, this);


            this.preloadedImages = ko.observableArray([]);
            this._preloadImages();

            this.initSizeObserver();
            this.checkInitialSize();

            return this;
        },

        _preloadImages: function () {
            var images = new Set();
            var self = this;

            if (self.addonProducts) {
                Object.values(self.addonProducts).forEach(function (products) {
                    if (Array.isArray(products)) {
                        products.forEach(function (product) {
                            if (product.image) images.add(product.image);
                            if (product.popup_image) images.add(product.popup_image);
                        });
                    } else {
                        // Handle case where products might be an object instead of array (rare but possible in PHP array to JS object conversion)
                        Object.values(products).forEach(function (product) {
                            if (product.image) images.add(product.image);
                            if (product.popup_image) images.add(product.popup_image);
                        });
                    }
                });
            }

            this.preloadedImages(Array.from(images));
        },

        checkInitialSize: function () {
            var selectedOption = $('.swatch-option.selected');
            if (selectedOption.length) {
                var attributeCode = selectedOption.closest('[data-attribute-code]').data('attribute-code');
                if (attributeCode === "divan_size" || attributeCode === "size") {
                    this.selectedSize(selectedOption.data('option-label'));
                    this.getAvailableProducts(this.selectedSize());
                }
            }
        },

        initSizeObserver: function () {
            var self = this;

            $(document).on('click', '.swatch-option', function () {
                var selectedOption = $(this);

                if (selectedOption.hasClass('disabled')) {
                    return;
                }

                var attributeCode = selectedOption.closest('[data-attribute-code]').data('attribute-code');

                if (attributeCode === "divan_size" || attributeCode === "size") {
                    // Use setTimeout to wait for Magento's swatch widget to update classes
                    setTimeout(function () {
                        var container = selectedOption.closest('.swatch-attribute-options');
                        var activeOption = container.find('.swatch-option.selected');

                        if (activeOption.length === 0) {
                            if (self.selectedSize() !== '') {
                                self.resetAddonState();
                                self.selectedSize('');
                            }
                        } else {
                            var currentLabel = activeOption.data('option-label');
                            if (currentLabel !== self.selectedSize()) {
                                self.resetAddonState();
                                self.selectedSize(currentLabel);
                                self.getAvailableProducts(currentLabel);
                            }
                        }
                    }, 0);
                }
            });
        },

        resetAddonState: function () {
            this.selectedAddonProduct(null);
            this.products([]);

            this.deselectCustomOption();
        },

        getAvailableProducts: function (optionLabel) {
            var self = this;
            if (!optionLabel) {
                self.products([]);

                return;
            }

            var normalizedLabel = optionLabel.trim().replace(/Kingsize/gi, 'King Size');
            var productsForSize = self.addonProducts[normalizedLabel] || [];

            var productsArray = Array.isArray(productsForSize)
                ? productsForSize
                : Object.values(productsForSize);

            self.products(productsArray);
            console.log('MattressAddon: Available products for size:', productsArray);
        },

        openSlideOver: function () {
            if (!this.selectedSize()) {
                alert('Please select a Size before adding a mattress.');
                return;
            }
            this.isModalVisible(true);
            this.getAvailableProducts(this.selectedSize());
        },

        closeSlideOver: function () {
            this.isModalVisible(false);
        },

        closeOnOverlayClick: function (data, event) {
            if (!event.target.closest('.addon-slide-over-content')) {
                this.closeSlideOver();
            }
        },

        popupAddToCart: function (product) {
            var self = this;

            if (typeof event !== 'undefined') {
                event.stopPropagation();
                event.preventDefault();
            }

            self.selectCustomOption(product.value);
            self.selectedAddonProduct(product);
            self.closeSlideOver();
        },

        removeAddon: function () {
            this.selectedAddonProduct(null);
            this.deselectCustomOption();
        },

        changeAddon: function () {
            this.openSlideOver();
        },

        viewInfo: function (product) {
            this.activeInfoProduct(product);
            this.isInfoPopupVisible(true);
        },

        closeInfoPopup: function () {
            this.isInfoPopupVisible(false);
            this.activeInfoProduct(null);
        },

        closeOnInfoOverlayClick: function (data, event) {
            var $popup = $('#view-info-popup-wrapper .view-info-popup-main-parent');
            if (!$popup.is(event.target) && $popup.has(event.target).length === 0) {
                this.closeInfoPopup();
            }
        },

        selectCustomOption: function (value) {
            let optionId = this.addonOptionId;
            let selector = `[name="options[${optionId}]"]`;
            $(selector).val(value).trigger('change');
        },

        deselectCustomOption: function () {
            let optionId = this.addonOptionId;
            let selector = `[name="options[${optionId}]"]`;
            $(selector).val('').trigger('change');
        }
    });
});
