define(['jquery', 'uiComponent', 'ko'], function ($, Component, ko) {
        'use strict';
        return Component.extend({
            defaults: {
                template: 'Focus_StorageAddons/storage-addons-modal-content',
                storageAddonsModalId: '#storage_addons_slide_modal',
                addons: [],
                filteredAddons: [],
                customOrder: ["S1", "S2", "S3", "S4", "S5", "S6", "OS"],
                selectedSize: ko.observable(''),
                selectedAddon: ko.observable(''),
                preselectApplied: false
            },
            initialize: function () {
                this._super();
                this.option_id = this.optionId;
                this.optionSelector = `select.product-custom-option[name="options[${this.option_id}]"]`;
                this.addChangeListeners();
                this.subscribeSizeChange();
                this.subscribeAddonSelection();
                this.addons = Object.values(this.addonsOptions)
                this.filteredAddons = ko.observableArray(Object.values(this.addons))
            },
            getAddons: function () {
                return this.filteredAddons;
            },
            addItem: function (option_id, value_id) {
                let selector = this.optionSelector + ` option[value="${value_id}"]`;
                $(selector).prop('selected', true);
                let optionValueTitle = $(selector).text();
                this.selectedAddon(optionValueTitle)
                $('.product-custom-option').trigger('change');
                $(this.storageAddonsModalId).modal('closeModal');
            },
            subscribeSizeChange: function () {
                const self = this;
                this.selectedSize.subscribe(function (newSize) {
                    if (newSize) {
                        const sortedAddons = self.addons
                            .filter(item => newSize === item.size)
                            .sort((a, b) => self.customOrder.indexOf(a.sku) - self.customOrder.indexOf(b.sku));

                        self.filteredAddons(sortedAddons);
                    } else {
                        self.filteredAddons(this.addons)
                    }
                });
            },
            subscribeAddonSelection: function () {
                const self = this;
                this.selectedAddon.subscribe(function (option = '') {
                    $('.selected-storage-info .selected-option').html(self.wrapPriceInStrong(option));
                    if (option) {
                        $('#storage_addons_slide_modal_trigger').addClass('hidden');
                        $('.selected-storage-item').removeClass('hidden');
                    } else {
                        $('.selected-storage-item').addClass('hidden');
                        $('#storage_addons_slide_modal_trigger').removeClass('hidden');
                    }
                    $('.product-custom-option').trigger('change');
                    self.showRequiredFieldError()
                });
            },
            wrapPriceInStrong: function (str) {
                return str.replace(/(\+\£\d+(?:\.\d{2})?)/, '<br><strong>$1</strong>');
            },
            getTitleText: function (title) {
                const parts = title.split(" - ");
                return parts.length > 1 ? parts[1].trim() : title;
            },
            showRequiredFieldError: function () {
                const errorId = `#select_${this.option_id}-error-addons`;
                const fieldWrapper = $('#storage_addon_container');
                $(errorId).remove();

                if (!$(this.optionSelector).val()) {
                    const errorDiv = $(`<div id="select_${this.option_id}-error-addons" class="addon-error">This is a required field.</div>`);
                    fieldWrapper.append(errorDiv);
                }
            },
            removeRequiredFieldError: function () {
                const errorId = `#select_${this.option_id}-error-addons`;
                $(errorId).remove();
            },
            processPreselection: function () {
                const self = this;
                self.preselectApplied = true;
                const selectedSize = $(`[data-attribute-code='divan_size'] .swatch-option.selected, [data-attribute-code='size'] .swatch-option.selected`);

                if (selectedSize.length) {
                    selectedSize.trigger('re-evaluate');
                }
            },
            addChangeListeners: function () {
                const self = this;

                $(document).on('click re-evaluate', "[data-attribute-code='divan_size'] .swatch-option, [data-attribute-code='size'] .swatch-option", function (event) {
                    let selectedOption = $(this);

                    self.preselectApplied = true;

                    if (event.type !== 're-evaluate' && !selectedOption.hasClass('selected')) {
                        self.selectedSize('');
                        self.selectedAddon('');
                        $(self.optionSelector).prop('selectedIndex', -1).trigger('change');
                        return;
                    }

                    let selectedLabel = selectedOption.data('option-label');
                    if (selectedLabel.includes('Kingsize')) {
                        selectedLabel = selectedLabel.replace('Kingsize', 'King Size');
                    }

                    if (selectedLabel.includes('KIngsize')) {
                        selectedLabel = selectedLabel.replace('KIngsize', 'King Size');
                        selectedLabel = selectedLabel.trim();
                    }

                    if (event.type !== 're-evaluate' && selectedLabel !== self.selectedSize._latestValue) {
                        $(self.optionSelector).prop('selectedIndex', -1);
                        $(self.optionSelector).trigger('change');
                        self.selectedAddon('')
                    }

                    self.selectedSize(selectedLabel);
                });

                $(document).on('click', '#product-addtocart-button', function () {
                    if (!$(self.optionSelector).val()) {
                        self.showRequiredFieldError();
                    } else {
                        self.removeRequiredFieldError();
                    }
                });

                $(document).on('click', '.selected-storage-actions .change-storage-btn', function () {
                    $(self.storageAddonsModalId).modal('openModal');
                })

                $(document).on('click', '.selected-storage-actions .remove-storage-btn', function () {
                    $(self.optionSelector).prop('selectedIndex', -1);
                    $(self.optionSelector).trigger('change');
                    self.selectedAddon('')
                })

                $(document).on('click', '#storage_addons_slide_modal_trigger', function () {
                    if (self.selectedSize._latestValue) {
                        $(self.storageAddonsModalId).modal('openModal');
                    } else if (!self.preselectApplied) {
                        self.processPreselection();
                        setTimeout(() => $('#storage_addons_slide_modal_trigger').trigger('click'), 100)
                    } else {
                        alert('Please select a size before selecting storage.');
                    }
                });
            }
        });
    }
);
