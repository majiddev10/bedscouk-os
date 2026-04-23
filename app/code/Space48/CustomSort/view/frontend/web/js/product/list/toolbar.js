define([
    'jquery',
    'Magento_Theme/js/select-wrap'
], function ($) {
    'use strict';

    return function (widget) {

        $.widget('mage.productListToolbarForm', widget, {
            _create: function () {
                this._super();
                this._selectCorrectSortOrder();
            },

            /**
             * Read our custom URL parameters that define the sort field and direction to select the correct dropdown
             * in the 'sort by' on the frontend.
             *
             * @private
             */
            _selectCorrectSortOrder : function () {
                var
                    $sorter = $(this.options.orderControl),
                    urlParams = this._getUrlParams(),
                    direction = urlParams['product_list_dir'],
                    field = urlParams['product_list_order'];

                if (direction === 'desc') {
                    var optionValue = field + '-' + direction;
                    var $options = $sorter.find('option[value="' + optionValue + '"]');

                    if ($options.length > 0) {
                        $sorter.val(optionValue);
                    }
                }
            },

            /**
             * Handle the select change event, modifying the selected value to pull out the direction.
             *
             * @param event
             * @private
             */
            _processSelect: function (event) {
                var value = event.currentTarget.options[event.currentTarget.selectedIndex].value;
                var isDescending = false;

                if (value.indexOf('-desc') !== -1) {
                    // Do not treat descending as part of URL structure; instead
                    // pass isDescending = true to change Url method
                    isDescending = true;
                    value = value.replace('-desc', '');
                }

                this.changeUrl(
                    event.data.paramName,
                    value,
                    event.data.default,
                    isDescending
                );
            },

            /**
             * @param {String} paramName
             * @param {*} paramValue
             * @param {*} defaultValue
             * @param {Boolean} isDescending
             */
            changeUrl: function (paramName, paramValue, defaultValue, isDescending) {
                var decode = window.decodeURIComponent,
                    urlPaths = this.options.url.split('?'),
                    baseUrl = urlPaths[0],
                    paramData = this._getUrlParams(),
                    form, params, key, input, formKey;

                paramData[paramName] = paramValue;

                // If isDescending, add appropriate URL parameter before URL is
                // constructed.
                if (paramName === 'product_list_order') {
                    paramData['product_list_dir'] = isDescending ? 'desc' : 'asc';
                }

                if (this.options.post) {
                    form = document.createElement('form');
                    params = [this.options.mode, this.options.direction, this.options.order, this.options.limit];

                    for (key in paramData) {
                        if (params.indexOf(key) !== -1) { //eslint-disable-line max-depth
                            input = document.createElement('input');
                            input.name = key;
                            input.value = paramData[key];
                            form.appendChild(input);
                            delete paramData[key];
                        }
                    }
                    formKey = document.createElement('input');
                    formKey.name = 'form_key';
                    formKey.value = this.options.formKey;
                    form.appendChild(formKey);

                    paramData = $.param(paramData);
                    baseUrl += paramData.length ? '?' + paramData : '';

                    form.action = baseUrl;
                    form.method = 'POST';
                    document.body.appendChild(form);
                    form.submit();
                } else {
                    if (paramValue == defaultValue) { //eslint-disable-line eqeqeq
                        delete paramData[paramName];
                    }
                    paramData = $.param(paramData);
                    location.href = baseUrl + (paramData.length ? '?' + paramData : '');
                }
            },

            /**
             * Get the URL parameters from the provided URL.
             *
             * @returns {{}}
             * @private
             */
            _getUrlParams: function () {
                var decode = window.decodeURIComponent,
                    urlPaths = this.options.url.split('?'),
                    urlParams = urlPaths[1] ? urlPaths[1].split('&') : [],
                    paramData = {},
                    parameters;

                for (i = 0; i < urlParams.length; i++) {
                    parameters = urlParams[i].split('=');
                    paramData[decode(parameters[0])] = parameters[1] !== undefined ?
                        decode(parameters[1].replace(/\+/g, '%20')) :
                        '';
                }

                return paramData;
            }
        });

        return $.mage.productListToolbarForm;
    }
});
