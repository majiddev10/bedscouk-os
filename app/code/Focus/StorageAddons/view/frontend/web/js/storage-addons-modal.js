define([
    "jquery",
    "Magento_Ui/js/modal/modal"
], function ($, modal) {
    return function (config, elem) {

        let modalContentElem = $(config.contentElemId);
        let title = config.title;
        let options = {
            type: 'slide',
            responsive: true,
            innerScroll: true,
            title: title,
            buttons: []
        };

        let popup = modal(options, modalContentElem);
    }
});
