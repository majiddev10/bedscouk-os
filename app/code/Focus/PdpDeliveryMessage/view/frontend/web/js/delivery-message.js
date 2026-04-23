define([
    'jquery',
    'mage/url'
], function ($, urlBuilder) {
    'use strict';

    return function (config) {
        var requiredAttributes = [];

        $('.swatch-attribute[data-hasrequired="* Required Fields"]').each(function () {
            requiredAttributes.push({
                code: $(this).data('attributeCode'),
                id: $(this).data('attributeId')
            });
        });

        function allRequiredSelected() {
            return requiredAttributes.every(function (attr) {
                return $('.swatch-attribute[data-attribute-code="' + attr.code + '"]')
                    .find('.swatch-option.selected').length > 0;
            });
        }

        function getSelectedSwatchData() {
            var selectedData = {};
            $('.swatch-attribute').each(function () {
                var $container = $(this);
                var attrCode = $container.data('attributeCode');
                var attrId = $container.data('attributeId');
                var selectedOption = $container.find('.swatch-option.selected');

                if (selectedOption.length) {
                    selectedData[attrCode] = {
                        attribute_id: attrId,
                        id: selectedOption.data('optionId'),
                        label: selectedOption.data('optionLabel'),
                        attributeLabel: $container.find('.swatch-attribute-label').text().trim()
                    };
                }
            });
            return selectedData;
        }

        $('[data-role="swatch-options"]').on('click', '.swatch-option', function () {
            setTimeout(function () {
                var configData = getSelectedSwatchData();

                $.ajax({
                    url: config.ajaxUrl,
                    type: 'POST',
                    data: {
                        form_key: $('input[name="form_key"]').val(),
                        config_data: JSON.stringify(configData),
                        product_id: config.productId
                    },
                    success: function (response) {
                        if (response.success) {
                            if (response.message) {
                                $('.product-info-main .stock-text').text(response.message);
                            } else {
                                var defaultText = $('.product-info-main .stock-text').data('default-text');
                                $('.product-info-main .stock-text').text(defaultText);
                            }
                        }
                    }
                });
            }, 100);
        });
    };
});
