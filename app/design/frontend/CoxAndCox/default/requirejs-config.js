var config = {
    map: {
        '*': {
            navigation: 'Magento_Theme/js/navigation',
        }
    },
    paths: {
        'slick': 'js/lib/slick.min',
        'picturefill': 'js/lib/picturefill.min',
        'topNav': 'js/top-nav'
    },
    deps: [
        'picturefill',
    ],
    config: {
        mixins: {
            'mage/validation': {
                'js/jquery/validate-mixin': true
            }
        }
    }
};
