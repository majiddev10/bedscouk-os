define(['CoxAndCox_MentionMe/js/mentionme-exchange-data'], function (mmexchange) {
    'use strict';

    var self;

    var MentionMe = {
        init: function (config) {
            self = this;
            self.config = config;
            mmexchange.dataContainer = self.config.url;
        }
    };

    return function (config) {
        MentionMe.init(config);
    }
});
