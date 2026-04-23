define(['jquery', 'Magento_Swatches/js/swatch-renderer'], function ($) {

    var fabricSwatch = {

        init: function (config, node) {
            self = this;
            self.config = config;
            self.$node = $(node);
            self.config.fabricColourCount = self.countSwatches(self.$node);
            self.$swatchContainer = self.$node.find($(config.containerSelector));
            self.$swatchOption = self.$node.find($('.swatch-option'));
            self.render(self.$swatchContainer, self.config);
            self.deleteLsItem(config.productId);
            self.events(config.productId);
        },

        addToggleButton: function(element, config) {
            $.get(config.icon, function(data) {
                element.prepend('<a class="' + config.urlClass + '" href="' + config.productUrl + '" alt="More options">' + data + '</a>');
            }, "html");
        },

        countSwatches: function(node) {
            return node.find('.swatch-attribute-options').children('.swatch-option').length;
        },

        render: function(element, config) {
            if (config.fabricColourCount > config.swatchLimit) {
                self.addToggleButton(element, config);
            }
        },

        events: function (id) {
            self = this;

            if (self.checkLs) {
                self.$swatchOption.on('click', function() {
                    let selectedSwatch = $(this).attr('option-id');
                    // store currently selected swatch in LocalStorage on a per-product basis
                    self.setLsItem(id, selectedSwatch);
                }) ;
            }
        },

        setLsItem: function ( key, value ) {
            localStorage.setItem( key, JSON.stringify({
                selectedSwatch : value
            }) );
        },

        deleteLsItem: function ( key ) {
            localStorage.removeItem(key);
        },

        checkLs: function () {
            // check if browser has LocalStorage
            return ('localStorage' in window);
        },

        $: function (selector) {
            return $(selector, self.$node);
        }

    };

    return function (config, node) {
        fabricSwatch.init(config, node);
    }
});