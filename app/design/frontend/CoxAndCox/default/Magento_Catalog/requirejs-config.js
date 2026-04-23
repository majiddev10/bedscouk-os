var config = {
    paths: {
        'quantity-selector': 'Magento_Catalog/js/quantity-selector',
        'view-switcher': 'Magento_Catalog/js/view-switcher',
        'pdpTabs': 'Magento_Catalog/js/pdp-tabs',
        'addtocartsticky': 'Magento_Catalog/js/product/addtocart-sticky'
    },
    config: {
        mixins: {
            'Magento_Theme/js/view/breadcrumbs': {
                'Magento_Catalog/js/product/breadcrumbs-mixin': true
            }
        }
    }
};
