define(['jquery', 'Magento_Swatches/js/swatch-renderer', 'domReady!'], function ($) {

    var checkSelectedSwatch = {

        init: function (config, node) {
            self = this;
            self.config = config;
            self.$node = $(node);

            if (self.checkLs()) {
                self.swatchId = self.getLs(self.config.productId);
                self.selectSwatch(self.$node, self.swatchId);
            }
        },

        getLs: function (key) {
            // get cached swatch selection from LocalStorage
            let entry = JSON.parse(localStorage.getItem(key)||'0');
            if (!entry) return null;
            return entry.selectedSwatch;
        },

        selectSwatch: function(element, id) {
            // wrapped in setTimeout to make sure element has been rendered
            setTimeout(function() {
                let $swatch = element.find('.swatch-option[option-id="' + id + '"]');
                $swatch.trigger('click');
            }, 0);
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
        checkSelectedSwatch.init(config, node);
    }
});
