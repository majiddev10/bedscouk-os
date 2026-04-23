define([
    'knockout',
], function (ko) {
    'use strict';

    var self;

    var exchangeData = {
        init: function () {
            self = this;
            self.dataContainer = ko.observable();
        }
    };

    return function() {
        exchangeData.init();
    }
});
