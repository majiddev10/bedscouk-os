define(
    ['jquery',
        'mage/url',
        'Magento_Customer/js/customer-data'],
    function ($, url, customerData) {
        'use strict';
        return function (config, element) {
            const form = $(element);
            const removeField = form.find(config.removeCouponSelector);
            const couponInput = form.find(config.couponCodeSelector);

            $(document).on('click', '[data-role="apply-discount"]', function () {
                removeField.val(0).trigger('change');
                sendCoupon();
            });

            $(document).on('click', '[data-role="cancel-discount"]', function () {
                removeField.val(1).trigger('change');
                sendCoupon();
            });

            couponInput.on('keypress', function (e) {
                if (e.key === 'Enter' || e.keyCode === 13) {
                    e.preventDefault();
                    removeField.val(0).trigger('change');
                    sendCoupon();
                }
            });

            const showMessage = (message, isSuccess =  true) => {
                const messageContainer = $('<div/>', {
                    'class': isSuccess ? 'message-success' : 'message-error',
                    'text': message,
                });

                setTimeout(() => form.find('.message-success, .message-error').remove(), 2000);
                form.prepend(messageContainer);
            }

            function sendCoupon()
            {
                const couponCode = couponInput.val().trim();
                if (!couponCode && removeField.val() === 0) {
                    showMessage('Please enter a coupon code.', false);
                    return;
                }

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: {
                        'remove': removeField.val(),
                        'coupon_code': couponCode,
                        'form_key': window.FORM_KEY
                    },
                    dataType: 'json',
                    success: function (response) {
                        showMessage(response.message, response.success);

                        if (response.success) {
                            customerData.reload(['cart'], true);
                        }
                    },
                    error: function () {
                        showMessage('Something went wrong. Please try again later.', false);
                    }
                })
            }

        }
    }
)
