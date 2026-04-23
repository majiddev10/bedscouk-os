var config = {
    map: {
        '*': {
            invalidateCart:'Focus_Payoneer/js/invalidate-cart',
            payoneerWidget:'Focus_Payoneer/js/op-payment-widget-v3'
        }
    },
    shim: {
        payoneerWidget: {
            deps: ['jquery']
        }
    }
};
