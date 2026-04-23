requirejs(['jquery', 'mage/url','domReady'], function($, urlBuilder) {
    let addressMapping = {
        street_1: 'Line1',
        street_2: 'Line2',
        country: 'CountryIso2',
        postcode: 'PostalCode',
        city: 'City',
        county: 'ProvinceName',
        company: 'Company'
    };

    $(document).ready(function () {
        $(document).on('click', function () {
            closeAllLists(this);
        });

        // wait until the address fields are rendered
        setInterval(function () {
            let streetInput = $("#street_1");
            if (streetInput.length === 0) {
                streetInput = $('[name*="street"][name*="[0]"]');
            }

            if (streetInput.length) {
                captureConfig(streetInput);
            }
        }, 100);
    });

    function captureConfig(streetInput) {
        if (streetInput.length !== 0) {
            streetInput.each(function (index, element) {
                if ($(element).data('loqate_parsed') !== 1) {
                    $(element).data('loqate_parsed', 1);
                    let form = $(element).closest('fieldset.admin__fieldset');

                    if (form.length === 0) {
                        form = $(element).closest('form');
                    }

                    // main elements
                    let street_1 = form.find('#street_1');
                    if (street_1.length === 0) {
                        street_1 = form.find('[name*="street"][name*="[0]"]');
                    }

                    let postcode = form.find('#zip');
                    if (postcode.length === 0) {
                        postcode = form.find('[name*="postcode"]');
                    }

                    let city = form.find('#city');
                    if (city.length === 0) {
                        city = form.find('[name*="city"]');
                    }

                    let country = form.find('#country');
                    if (country.length === 0) {
                        country = form.find('[name*="country_id"]');
                    }

                    let county_input = form.find('#region');
                    if (county_input.length === 0) {
                        county_input = form.find('[name*="region"]');
                    }

                    let company = form.find('#company');
                    if (company.length === 0) {
                        company = form.find('[name*="company"]');
                    }

                    const addressElements = {
                        street_1: street_1,
                        postcode: postcode,
                        city: city,
                        country: country,
                        county_input: county_input,
                        company: company
                    };

                    // create autocomplete container
                    let addressList = $("<div class='loqate-autocomplete-items'></div>");
                    $(element).parent().addClass('loqate-autocomplete-container');
                    $(addressList).insertAfter($(element));

                    // handle typing
                    let inputTimer = 0;
                    $(element).on('input', function () {
                        const selectedCountryIso2 = country.find('option:selected').val();

                        if ($(element).val()) {
                            if (inputTimer) clearTimeout(inputTimer);
                            inputTimer = setTimeout(function () {
                                getAddresses(element, addressList, selectedCountryIso2);
                            }, 500);
                        } else {
                            $(addressList).empty();
                        }
                    });

                    // handle selection
                    $(addressList).on('click', '.loqate-address-item', function () {
                        const addressId = $(this).attr('data-id');
                        const addressType = $(this).attr('data-type');
                        const selectedCountryIso2 = country.find('option:selected').val();

                        if (addressType === 'Container') {
                            getAddresses(element, addressList, selectedCountryIso2, addressId);
                        } else {
                            getCompleteAddress(addressId, addressElements, addressList);
                        }
                    });
                }
            });
        }
    }

    function getAddresses(streetInput, addressList, origin, containerId = null) {
        $(addressList).empty();
        const params = {text: $(streetInput).val(), origin: origin, containerId: containerId};
        const captureUrl = loqateFindUrl + '?' + $.param(params);

        $.ajax({
            type: "GET",
            url: captureUrl,
            showLoader: true,
            crossDomain: true,
            success: function (response) {
                if (response.error && response.message) {
                    displayError(response.message, addressList);
                } else {
                    handleFindApiResponse(response, addressList);
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                displayError(thrownError, addressList);
            }
        });
    }

    function getCompleteAddress(addressId, addressElements, addressList) {
        $(addressList).empty();
        const params = {address_id: addressId};
        const captureUrl = loqateRetrieveUrl + '?' + $.param(params);

        $.ajax({
            type: "GET",
            url: captureUrl,
            showLoader: true,
            success: function (response) {
                if (response.error && response.message) {
                    displayError(response.message, addressList);
                } else {
                    handleRetrieveApiResponse(response, addressElements);
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                displayError(thrownError, addressList);
            }
        });
    }

    function handleFindApiResponse(response, addressList) {
        if (Array.isArray(response)) {
            response.forEach(function (item) {
                let addressItem = $("<div class='loqate-address-item' data-id='" +
                    item.Id + "' data-type='" + item.Type + "'>" +
                    item.Text + (item.Description ? item.Description : "") + "</div>");
                $(addressItem).appendTo($(addressList));
            });
        }
    }

    function handleRetrieveApiResponse(response, addressElements) {
        if (Array.isArray(response)) {
            const autofillAddress = response[0];
            const evt = document.createEvent("HTMLEvents");
            evt.initEvent("change", false, true);

            const street1Field = $(addressElements.street_1);
            const street2Field = $('[name*="street"][name*="[1]"]'); // optional second line
            const countyField = $(addressElements.county_input);

            const line1 = autofillAddress['Line1'] || '';
            const line2 = autofillAddress['Line2'] || '';
            const province = autofillAddress['ProvinceName'] || '';

            let combinedStreet = '';

            if (street2Field.length > 0) {
                // Case 1: Two street lines exist → fill them separately
                if (street1Field.length > 0 && line1) {
                    street1Field.val(line1.trim()).change().get(0).dispatchEvent(evt);
                }
                if (street2Field.length > 0 && line2) {
                    street2Field.val(line2.trim()).change().get(0).dispatchEvent(evt);
                }

                // Fill county separately (if exists)
                if (countyField.length > 0 && province) {
                    countyField.val(province.trim()).change().get(0).dispatchEvent(evt);
                }

            } else if (street1Field.length > 0 && countyField.length > 0) {
                // Case 2: Only one street line exists + county exists
                // Combine Line1 + Line2 only (no county)
                combinedStreet = [line1, line2].filter(Boolean).join(', ');
                street1Field.val(combinedStreet).change().get(0).dispatchEvent(evt);

                // Fill county separately
                if (province) {
                    countyField.val(province.trim()).change().get(0).dispatchEvent(evt);
                }

            } else {
                // Case 3: Only one street line and NO county field
                // Combine Line1 + Line2 + ProvinceName into one
                combinedStreet = [line1, line2, province].filter(Boolean).join(', ');
                street1Field.val(combinedStreet).change().get(0).dispatchEvent(evt);
            }

            // Fill remaining standard fields
            const mappings = {
                postcode: 'PostalCode',
                city: 'City',
                country: 'CountryIso2',
                company: 'Company'
            };

            $.each(mappings, function (key, val) {
                const element = $(addressElements[key]);
                if (element.length > 0 && autofillAddress[val]) {
                    element.val(autofillAddress[val]).change().get(0).dispatchEvent(evt);
                }
            });
        }
    }


    function displayError(message, container) {
        if (!message) message = 'Unknown server error';
        const errorElem = $("<div class='loqate-error-item message error'>" + message + "</div>");
        $(errorElem).appendTo($(container));
    }

    function closeAllLists(elem) {
        $('.loqate-autocomplete-items').each(function () {
            if (!$(this).is(elem)) {
                $(this).empty();
            }
        });
    }
});
