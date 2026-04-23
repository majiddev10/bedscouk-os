define(['jquery', 'mage/translate'], function ($, $t) {
    'use strict';
    return function (rules) {
        rules['phoneUK'] = {
            handler: function (value) {
                // Reset message at the start of every validation
                this.message = $t('Please specify a valid phone number');

                value = value.replace(/\s+/g, '');

                if (!value || value.length === 0) {
                    return true;
                }

                let validStart = /^(\+44|0)/.test(value);
                if (!validStart) {
                    this.message = $t('Phone number must start with 0 or +44');
                    return false;
                }

                let ukPhoneRegex = /^(\(?(0|\+44)[1-9]{1}\d{1,4}?\)?\s?\d{3,4}\s?\d{3,4})$/;
                return ukPhoneRegex.test(value);


            },
            message: $t('Please specify a valid phone number')
        };

        return rules;
    };
});
