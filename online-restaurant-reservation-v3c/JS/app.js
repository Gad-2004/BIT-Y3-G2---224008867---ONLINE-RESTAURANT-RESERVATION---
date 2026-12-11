// FOODRESERVE RESTAURANT STATISTICS

// Select all restaurant cards
const restaurantCards = document.querySelectorAll(".restaurant-card");

// Select the element that displays the count
const restaurantCount = document.querySelector("#restaurant-count");

// Create a function to count restaurants
function updateRestaurantCount() {

    // Get the total number of restaurant cards
    const totalRestaurants = restaurantCards.length;

    // Display the total number
    if (restaurantCount) {
        restaurantCount.textContent = totalRestaurants;
    }

}

// Execute the function
updateRestaurantCount();

// RESTAURANT TABLE FILTERS
const searchInput = document.getElementById('table-search');
const restaurantLocationFilter = document.getElementById('restaurant-location-filter');
const restaurantSearchEmpty = document.getElementById('restaurant-search-empty');
const capacityFilter = document.getElementById('capacity-filter');
const statusFilter = document.getElementById('status-filter');
const tableSections = document.querySelectorAll('.table-section');
const restaurantSearch = document.querySelector('.restaurant-search[data-search-endpoint]');
const restaurantList = document.getElementById('restaurant-list');
const restaurantListCards = restaurantList?.querySelectorAll('.restaurant-list-card') ?? [];
const restaurantSearchError = document.getElementById('restaurant-search-error');

if (searchInput && restaurantSearch && restaurantList && restaurantListCards.length) {
    let searchTimer;
    let activeRequest;

    async function searchRestaurants() {
        activeRequest?.abort();
        activeRequest = new AbortController();

        const parameters = new URLSearchParams({
            q: searchInput.value.trim(),
            location: restaurantLocationFilter?.value ?? ''
        });
        restaurantList.setAttribute('aria-busy', 'true');
        if (restaurantSearchError) restaurantSearchError.hidden = true;

        try {
            const response = await fetch(`${restaurantSearch.dataset.searchEndpoint}?${parameters}`, {
                headers: { Accept: 'application/json' },
                signal: activeRequest.signal
            });
            const result = await response.json();
            if (!response.ok || !result.success || !Array.isArray(result.restaurants)) {
                throw new Error(result.message || 'Restaurant search failed.');
            }

            const matchingIds = new Set(result.restaurants.map(restaurant => String(restaurant.restaurant_id)));
            let visibleCount = 0;
            restaurantListCards.forEach(card => {
                const visible = matchingIds.has(card.dataset.restaurantId);
                card.hidden = !visible;
                if (visible) visibleCount += 1;
            });
            if (restaurantSearchEmpty) restaurantSearchEmpty.hidden = visibleCount > 0;
        } catch (error) {
            if (error.name === 'AbortError') return;
            restaurantListCards.forEach(card => { card.hidden = false; });
            if (restaurantSearchEmpty) restaurantSearchEmpty.hidden = true;
            if (restaurantSearchError) restaurantSearchError.hidden = false;
        } finally {
            restaurantList.removeAttribute('aria-busy');
        }
    }

    function scheduleRestaurantSearch() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(searchRestaurants, 250);
    }

    searchInput.addEventListener('input', scheduleRestaurantSearch);
    restaurantLocationFilter?.addEventListener('change', scheduleRestaurantSearch);
}

if (searchInput && capacityFilter && statusFilter) {
    function filterRestaurantTables() {
        const searchTerm = searchInput.value.trim().toLowerCase();
        const selectedCapacity = capacityFilter.value;
        const selectedStatus = statusFilter.value;

        tableSections.forEach(section => {
            const restaurantName = section.querySelector('h2').textContent.toLowerCase();
            let visibleRows = 0;

            section.querySelectorAll('tbody tr').forEach(row => {
                const tableName = row.cells[0].textContent.toLowerCase();
                const capacity = row.cells[1].textContent.match(/\d+/)?.[0] || '';
                const isAvailable = row.querySelector('.available') !== null;
                const matchesSearch = !searchTerm || `${restaurantName} ${tableName}`.includes(searchTerm);
                const matchesCapacity = !selectedCapacity || capacity === selectedCapacity;
                const matchesStatus = !selectedStatus ||
                    (selectedStatus === 'available' ? isAvailable : !isAvailable);
                const isVisible = matchesSearch && matchesCapacity && matchesStatus;

                row.hidden = !isVisible;
                if (isVisible) visibleRows += 1;
            });

            section.classList.toggle('is-filtered-empty', visibleRows === 0);
        });
    }

    searchInput.addEventListener('input', filterRestaurantTables);
    capacityFilter.addEventListener('change', filterRestaurantTables);
    statusFilter.addEventListener('change', filterRestaurantTables);
}

// STATIC TABLE DRAWER FOR THE RESTAURANTS PAGE
const tableDrawer = document.getElementById('table-drawer');
const tableCardList = document.getElementById('table-card-list');
const drawerTitle = document.getElementById('drawer-title');
let drawerTrigger = null;

function closeTableDrawer() {
    if (!tableDrawer) return;

    tableDrawer.classList.remove('is-open');
    tableDrawer.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('drawer-open');
    drawerTrigger?.focus();
}

document.querySelectorAll('[data-open-tables]').forEach(button => {
    button.addEventListener('click', () => {
        const restaurantKey = button.dataset.openTables;
        const template = document.getElementById(`tables-${restaurantKey}`);
        const restaurantName = button.closest('.restaurant-card-details').querySelector('h2').textContent;

        if (!tableDrawer || !template || !tableCardList) return;

        drawerTrigger = button;
        drawerTitle.textContent = `${restaurantName} Tables`;
        tableCardList.replaceChildren(template.content.cloneNode(true));
        tableDrawer.classList.add('is-open');
        tableDrawer.setAttribute('aria-hidden', 'false');
        document.body.classList.add('drawer-open');
        tableDrawer.querySelector('.drawer-close').focus();
    });
});

tableDrawer?.querySelectorAll('[data-close-tables]').forEach(button => {
    button.addEventListener('click', closeTableDrawer);
});

document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && tableDrawer?.classList.contains('is-open')) {
        closeTableDrawer();
    }
});
