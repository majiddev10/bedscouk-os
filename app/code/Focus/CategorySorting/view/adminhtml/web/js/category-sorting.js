//Export Functionality
function exportCategoryReport() {
    var categoryId = document.getElementById('category_id').value;

    if (!categoryId) {
        alert('Please select a category.');
        return;
    }

    var url = exportUrl + '?category_id=' + categoryId;

    var existing = document.getElementById('download_frame');
    if (existing) existing.remove();

    var iframe = document.createElement('iframe');
    iframe.id = 'download_frame';
    iframe.style.display = 'none';
    iframe.src = url;

    document.body.appendChild(iframe);

    setTimeout(function () {
        require(['Magento_Ui/js/modal/alert'], function (alert) {
            alert({
                title: 'Export Complete',
                content: 'CSV export completed successfully.',
                actions: {
                    always: function () {
                        location.reload();
                    }
                }
            });
        });
    }, 500);
}

// Clear search functionality
function clearSearch() {
    const searchInput = document.getElementById('dropdownSearch');
    searchInput.value = '';
    searchInput.dispatchEvent(new Event('input'));
    document.querySelector('.clear-search').style.display = 'none';
}

// toggle child categories
function toggleChildren(event, element) {
    event.stopPropagation();
    const parentOption = element.closest('.parent-category');
    const childContainer = parentOption.nextElementSibling;

    if (childContainer.style.display === 'none') {
        childContainer.style.display = 'block';
        element.textContent = '▼';
    } else {
        childContainer.style.display = 'none';
        element.textContent = '▶';
    }
}

function toggleDropdown() {
    const dropdown = document.getElementById('categoryDropdown');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}

function initializeDropdown() {
    const dropdown = document.getElementById('categoryDropdown');
    const trigger = document.querySelector('.dropdown-trigger');
    const hiddenInput = document.getElementById('category_id');
    const searchInput = document.getElementById('dropdownSearch');
    const options = document.querySelectorAll('.dropdown-option');
    const checkboxes = document.querySelectorAll('.category-checkbox');
    const exportSection = document.querySelector('.export');
    const importSection = document.querySelector('.import');

    exportSection.style.display = 'none';
    importSection.style.display = 'none';

    searchInput.addEventListener('input', function () {
        document.querySelector('.clear-search').style.display = this.value ? 'block' : 'none';

        const filter = this.value.toLowerCase();
        const options = document.querySelectorAll('.dropdown-option');

        options.forEach(function (option) {
            const name = option.getAttribute('data-name');
            const level = parseInt(option.getAttribute('data-level'));
            const parent = option.closest('.child-categories-container');
            const isChild = parent !== null;

            if (name.includes(filter)) {
                option.style.display = 'flex';
                if (isChild) {
                    let currentParent = parent;
                    while (currentParent) {
                        currentParent.style.display = 'block';
                        const parentOption = currentParent.previousElementSibling;
                        if (parentOption) {
                            parentOption.style.display = 'flex';
                            const toggle = parentOption.querySelector('.toggle-children');
                            if (toggle) toggle.textContent = '▼';
                        }
                        currentParent = currentParent.parentElement.closest('.child-categories-container');
                    }
                }
            } else {
                option.style.display = 'none';
            }
        });
    });

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            checkboxes.forEach(cb => {
                if (cb !== this) cb.checked = false;
            });

            if (this.checked) {
                const label = this.closest('.dropdown-option').getAttribute('data-name');
                const id = this.value;

                trigger.textContent = this.closest('.dropdown-option').textContent.replace(/^▶|▼/, '').trim();
                hiddenInput.value = id;

                exportSection.style.display = 'block';
                importSection.style.display = 'block';

                dropdown.style.display = 'none';
            } else {
                trigger.textContent = 'Select Category';
                hiddenInput.value = '';

                exportSection.style.display = 'none';
                importSection.style.display = 'none';
            }
        });
    });

    document.querySelectorAll('.category-checkbox').forEach(function (checkbox) {
        checkbox.addEventListener('click', function (e) {
            e.stopPropagation();

            document.querySelectorAll('.category-checkbox').forEach(cb => {
                if (cb !== this) cb.checked = false;
            });

            if (this.checked) {
                const option = this.closest('.dropdown-option');
                const label = option.getAttribute('data-name');
                const id = this.value;

                trigger.textContent = option.textContent.replace(/^▶|▼/, '').trim();
                hiddenInput.value = id;

                exportSection.style.display = 'block';
                importSection.style.display = 'block';

                dropdown.style.display = 'none';
            } else {
                trigger.textContent = 'Select Category';
                hiddenInput.value = '';

                exportSection.style.display = 'none';
                importSection.style.display = 'none';
            }
        });
    });

    document.querySelectorAll('.dropdown-option').forEach(function (opt) {
        opt.addEventListener('click', function (e) {
            if (!e.target.closest('label')) {
                e.stopPropagation();
                e.preventDefault();
            }
        });
    });

    document.addEventListener('click', function (e) {
        if (!document.querySelector('.custom-category-dropdown').contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });

    document.querySelectorAll('.toggle-children').forEach(toggle => {
        toggle.textContent = '▼';
    });
}

initializeDropdown();
