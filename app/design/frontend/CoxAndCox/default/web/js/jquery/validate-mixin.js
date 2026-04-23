define([
    'jquery',
], function ($) {
    'use strict';

    return function() {
        $.validator.setDefaults({
            highlight: function(element, errorClass, validClass) {
                if (element.type === 'radio')
                {
                    this.findByName(element.name).addClass(errorClass).removeClass(validClass);
                    this.findByName(element.name).parents('.control').parent('.field').addClass(errorClass).removeClass(validClass);
                }
                else
                {
                    $(element).addClass(errorClass).removeClass(validClass);
                    $(element).parents('.control').parent('.field').addClass('_error').removeClass(validClass);
                }
            },
            unhighlight: function(element, errorClass, validClass) {
                if (element.type === 'radio')
                {
                    this.findByName(element.name).removeClass(errorClass).addClass(validClass);
                    this.findByName(element.name).parents('.control').parent('.field').removeClass(errorClass).addClass(validClass);
                }
                else
                {
                    $(element).removeClass(errorClass).addClass(validClass);
                    $(element).parents('.control').parent('.field').removeClass('_error').addClass(validClass);
                }
            }
        });
    };
});
