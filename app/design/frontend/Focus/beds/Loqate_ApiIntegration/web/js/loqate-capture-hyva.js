(function () {
    'use strict';

    // Prevents the street input listener from re-triggering a search
    // when setFieldValue programmatically dispatches 'input' after autofill.
    let isAutofilling = false;

    document.addEventListener('DOMContentLoaded', () => {
        document.addEventListener('click', (e) => {
            closeAllLists(e.target);
        });

        initLoqate();
    });

    function initLoqate() {
        let streetInputs = document.querySelectorAll('#street_1, [name*="street"][name*="[0]"]');

        streetInputs.forEach((element) => {
            if (element.dataset.loqate_parsed === '1') {
                return;
            }
            element.dataset.loqate_parsed = '1';

            let form = element.closest('fieldset.admin__fieldset') || element.closest('form');

            if (!form) {
                return;
            }

            let street1 = form.querySelector('#street_1') || form.querySelector('[name*="street"][name*="[0]"]');
            let postcode = form.querySelector('#zip') || form.querySelector('[name*="postcode"]');
            let city = form.querySelector('#city') || form.querySelector('[name*="city"]');
            let country = form.querySelector('#country') || form.querySelector('[name*="country_id"]');
            let countyInput = form.querySelector('#region') || form.querySelector('[name*="region"]');
            let company = form.querySelector('#company') || form.querySelector('[name*="company"]');

            const addressElements = {
                street_1: street1,
                postcode: postcode,
                city: city,
                country: country,
                county_input: countyInput,
                company: company
            };

            // Create autocomplete dropdown container
            let addressList = document.createElement('div');
            addressList.className = 'loqate-autocomplete-items';
            element.parentNode.classList.add('loqate-autocomplete-container');
            element.parentNode.insertBefore(addressList, element.nextSibling);

            // Handle typing with debounce
            let inputTimer = 0;
            element.addEventListener('input', () => {
                if (isAutofilling) {
                    return;
                }
                const selectedCountry = country ? country.value : '';

                if (element.value) {
                    clearTimeout(inputTimer);
                    inputTimer = setTimeout(() => {
                        getAddresses(element, addressList, selectedCountry);
                    }, 500);
                } else {
                    addressList.innerHTML = '';
                }
            });

            // Handle selection via event delegation
            addressList.addEventListener('click', (e) => {
                const item = e.target.closest('.loqate-address-item');
                if (!item) {
                    return;
                }

                clearTimeout(inputTimer);

                const addressId = item.dataset.id;
                const addressType = item.dataset.type;
                const selectedCountry = country ? country.value : '';

                if (addressType === 'Container') {
                    getAddresses(element, addressList, selectedCountry, addressId);
                } else {
                    getCompleteAddress(addressId, addressElements, addressList, form);
                }
            });
        });
    }

    function getAddresses(streetInput, addressList, origin, containerId) {
        addressList.innerHTML = '';

        const params = new URLSearchParams({ text: streetInput.value, origin: origin || '' });
        if (containerId) {
            params.append('containerId', containerId);
        }

        fetch(loqateFindUrl + '?' + params.toString())
            .then((res) => res.json())
            .then((response) => {
                if (response.error && response.message) {
                    displayError(response.message, addressList);
                } else {
                    handleFindApiResponse(response, addressList);
                }
            })
            .catch((err) => {
                displayError(err.message, addressList);
            });
    }

    function getCompleteAddress(addressId, addressElements, addressList, form) {
        addressList.innerHTML = '';

        const params = new URLSearchParams({ address_id: addressId });

        fetch(loqateRetrieveUrl + '?' + params.toString())
            .then((res) => res.json())
            .then((response) => {
                if (response.error && response.message) {
                    displayError(response.message, addressList);
                } else {
                    handleRetrieveApiResponse(response, addressElements, form);
                    addressList.innerHTML = '';
                }
            })
            .catch((err) => {
                displayError(err.message, addressList);
            });
    }

    function handleFindApiResponse(response, addressList) {
        if (!Array.isArray(response)) {
            return;
        }

        response.forEach((item) => {
            const div = document.createElement('div');
            div.className = 'loqate-address-item';
            div.dataset.id = item.Id;
            div.dataset.type = item.Type;
            // Use textContent to prevent XSS from API-returned strings
            div.textContent = item.Text + (item.Description || '');
            addressList.appendChild(div);
        });
    }

    function handleRetrieveApiResponse(response, addressElements, form) {
        if (!Array.isArray(response) || !response.length) {
            return;
        }

        const autofillAddress = response[0];
        const street1Field = addressElements.street_1;
        const street2Field = form.querySelector('[name*="street"][name*="[1]"]');
        const countyField = addressElements.county_input;

        const line1 = autofillAddress['Line1'] || '';
        const line2 = autofillAddress['Line2'] || '';
        const province = autofillAddress['ProvinceName'] || '';

        if (street2Field) {
            // Case 1: Two street lines exist — fill them separately
            if (line1) setFieldValue(street1Field, line1.trim());
            if (line2) setFieldValue(street2Field, line2.trim());
            if (province && countyField) setFieldValue(countyField, province.trim());

        } else if (street1Field && countyField) {
            // Case 2: One street line + county field — combine Line1+Line2, fill county separately
            const combined = [line1, line2].filter(Boolean).join(', ');
            setFieldValue(street1Field, combined);
            if (province) setFieldValue(countyField, province.trim());

        } else {
            // Case 3: One street line only — combine Line1+Line2+ProvinceName
            const combined = [line1, line2, province].filter(Boolean).join(', ');
            setFieldValue(street1Field, combined);
        }

        // Fill remaining standard fields
        const mappings = {
            postcode: 'PostalCode',
            city: 'City',
            country: 'CountryIso2',
            company: 'Company'
        };

        Object.entries(mappings).forEach(([key, val]) => {
            if (addressElements[key] && autofillAddress[val]) {
                setFieldValue(addressElements[key], autofillAddress[val]);
            }
        });
    }

    /**
     * Set a form field value and dispatch both 'input' and 'change' events.
     *
     * Alpine.js listens to 'input' via @input.debounce directives (onChange, changeCountry).
     * Dispatching 'input' ensures Alpine updates availableRegions and validation state after autofill.
     */
    function setFieldValue(element, value) {
        if (!element || !value) {
            return;
        }
        isAutofilling = true;
        element.value = value;
        element.dispatchEvent(new Event('input', { bubbles: true }));
        element.dispatchEvent(new Event('change', { bubbles: true }));
        isAutofilling = false;
    }

    function displayError(message, container) {
        const div = document.createElement('div');
        div.className = 'loqate-error-item message error';
        div.textContent = message || 'Unknown server error';
        container.appendChild(div);
    }

    function closeAllLists(elem) {
        document.querySelectorAll('.loqate-autocomplete-items').forEach((list) => {
            if (list !== elem) {
                list.innerHTML = '';
            }
        });
    }
})();
