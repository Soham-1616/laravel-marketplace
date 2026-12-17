document.addEventListener('DOMContentLoaded', () => {
    const typeInputs = document.querySelectorAll('input[name="type"]');
    const categorySelect = document.getElementById('category_id');
    const subcategorySelect = document.getElementById('subcategory_id');
    const countrySelect = document.getElementById('country_id');
    const stateSelect = document.getElementById('state_id');
    const citySelect = document.getElementById('city_id');
    const areaSelect = document.getElementById('area_id');

    const resetSelect = (select, placeholder) => {
        if (!select) return;
        select.innerHTML = '';
        const option = document.createElement('option');
        option.value = '';
        option.textContent = placeholder;
        select.appendChild(option);
    };

    const populateSelect = (select, items, placeholder, selectedValue = '') => {
        resetSelect(select, placeholder);
        items.forEach((item) => {
            const option = document.createElement('option');
            option.value = String(item.id);
            option.textContent = item.name;
            if (String(item.id) === String(selectedValue)) {
                option.selected = true;
            }
            select.appendChild(option);
        });
    };

    const fetchJson = async (url) => {
        const response = await fetch(url, {
            headers: { 'Accept': 'application/json' },
        });
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    };

    typeInputs.forEach((input) => {
        input.addEventListener('change', async () => {
            if (!categorySelect) return;
            const selectedType = input.value;
            const previousCategory = categorySelect.value;
            try {
                const categories = await fetchJson(`/ajax/categories?type=${encodeURIComponent(selectedType)}`);
                populateSelect(categorySelect, categories, '-- Select Category --', previousCategory);
                if (!categorySelect.value) {
                    resetSelect(subcategorySelect, '-- Select Subcategory --');
                }
            } catch (err) {
                console.error('Failed to load categories:', err);
            }
        });
    });

    if (categorySelect && subcategorySelect) {
        categorySelect.addEventListener('change', async () => {
            const categoryId = categorySelect.value;
            resetSelect(subcategorySelect, '-- Select Subcategory --');
            if (!categoryId) return;
            try {
                const subcategories = await fetchJson(`/ajax/subcategories/${encodeURIComponent(categoryId)}`);
                populateSelect(subcategorySelect, subcategories, '-- Select Subcategory --');
            } catch (err) {
                console.error('Failed to load subcategories:', err);
            }
        });
    }

    if (countrySelect && stateSelect) {
        countrySelect.addEventListener('change', async () => {
            const countryId = countrySelect.value;
            resetSelect(stateSelect, '-- Select State --');
            resetSelect(citySelect, '-- Select City --');
            resetSelect(areaSelect, '-- Select Area (Optional) --');
            if (!countryId) return;
            try {
                const states = await fetchJson(`/ajax/states/${encodeURIComponent(countryId)}`);
                populateSelect(stateSelect, states, '-- Select State --');
            } catch (err) {
                console.error('Failed to load states:', err);
            }
        });
    }

    if (stateSelect && citySelect) {
        stateSelect.addEventListener('change', async () => {
            const stateId = stateSelect.value;
            resetSelect(citySelect, '-- Select City --');
            resetSelect(areaSelect, '-- Select Area (Optional) --');
            if (!stateId) return;
            try {
                const cities = await fetchJson(`/ajax/cities/${encodeURIComponent(stateId)}`);
                populateSelect(citySelect, cities, '-- Select City --');
            } catch (err) {
                console.error('Failed to load cities:', err);
            }
        });
    }

    if (citySelect && areaSelect) {
        citySelect.addEventListener('change', async () => {
            const cityId = citySelect.value;
            resetSelect(areaSelect, '-- Select Area (Optional) --');
            if (!cityId) return;
            try {
                const areas = await fetchJson(`/ajax/areas/${encodeURIComponent(cityId)}`);
                populateSelect(areaSelect, areas, '-- Select Area (Optional) --');
            } catch (err) {
                console.error('Failed to load areas:', err);
            }
        });
    }
});
