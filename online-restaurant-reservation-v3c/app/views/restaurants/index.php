<?php
$pageTitle = 'FoodReserve | Restaurants';
$currentPage = 'restaurants';
$locations = array_values(array_unique(array_map(static fn($r) => (string) $r['location'], $restaurants)));
include dirname(__DIR__, 3) . '/includes/header.php';
?>
<main class="container">
    <section class="restaurants-intro">
        <p class="eyebrow">Explore FoodReserve</p><h1>Our Restaurants</h1>
        <p class="lede">Find a restaurant by name, location, or phone number.</p>
    </section>
    <?php if ($reservationMessage !== ''): ?><p class="form-message <?= htmlspecialchars($reservationMessageType, ENT_QUOTES, 'UTF-8') ?>" role="status"><?= htmlspecialchars($reservationMessage, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <?php if ($loadError !== ''): ?><p class="form-message error" role="alert"><?= htmlspecialchars($loadError, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <section class="table-filters restaurant-search" aria-label="Search restaurants" data-search-endpoint="<?= htmlspecialchars($paths['base'] . 'api/restaurants.php', ENT_QUOTES, 'UTF-8') ?>">
        <div class="filter-field"><label for="table-search">Search restaurants</label><input type="search" id="table-search" placeholder="Search by name, location, or phone..."></div>
        <div class="filter-field"><label for="restaurant-location-filter">Filter by location</label><select id="restaurant-location-filter"><option value="">All locations</option><?php foreach ($locations as $location): ?><option value="<?= htmlspecialchars($location, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($location, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></div>
    </section>
    <section class="restaurant-list" id="restaurant-list" aria-label="Restaurants">
        <?php foreach ($restaurants as $restaurant): $restaurantId = (int) $restaurant['restaurant_id']; ?>
            <article class="restaurant-list-card" data-restaurant-id="<?= $restaurantId ?>">
                <div class="restaurant-logo-placeholder">FOODRESERVE</div>
                <div class="restaurant-card-details"><h2><?= htmlspecialchars($restaurant['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><strong>Location:</strong> <?= htmlspecialchars($restaurant['location'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($restaurant['phone'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php $restaurantTables = $tablesByRestaurant[$restaurantId] ?? []; ?>
                    <details class="restaurant-tables-details"><summary class="button restaurant-visit-button">Visit Us</summary>
                    <?php $availableTables = array_filter($restaurantTables, static fn($table) => $table['status'] === 'available'); ?>
                    <?php if ($restaurantTables): ?><div class="restaurant-tables-panel"><h3>Available tables</h3><?php if ($availableTables): ?><div class="card-grid">
                        <?php foreach ($restaurantTables as $table): $available = $table['status'] === 'available' && ($user['role'] ?? '') === 'customer'; ?>
                            <?php if ($table['status'] !== 'available') continue; ?><article class="restaurant-table-card"><h3>Table <?= htmlspecialchars($table['table_number'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <p><strong>Capacity:</strong> <?= (int) $table['capacity'] ?> people</p>
                                <?php if ($available): ?><button type="button" class="button" data-reserve-table data-restaurant-id="<?= $restaurantId ?>" data-table-id="<?= (int) $table['table_id'] ?>" data-restaurant-name="<?= htmlspecialchars($restaurant['name'], ENT_QUOTES, 'UTF-8') ?>" data-table-number="<?= htmlspecialchars($table['table_number'], ENT_QUOTES, 'UTF-8') ?>">Reserve</button><?php elseif (($user['role'] ?? '') !== 'customer'): ?><span>Customer accounts can request this table.</span><?php endif; ?>
                                <?php if (!$user): ?><a class="button" href="<?= htmlspecialchars($paths['base'] . 'index.php', ENT_QUOTES, 'UTF-8') ?>">Sign in to reserve</a><?php endif; ?>
                            </article>
                        <?php endforeach; ?></div><?php else: ?><p class="section-description">There are no available tables right now.</p><?php endif; ?></div>
                    <?php else: ?><div class="restaurant-tables-panel"><p class="section-description">No tables have been listed yet.</p></div><?php endif; ?></details>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
    <?php if (!$restaurants && $loadError === ''): ?><p class="section-description">No restaurants are registered yet.</p><?php endif; ?>
    <p id="restaurant-search-empty" class="section-description" role="status" hidden>No restaurants match your search.</p>
    <p id="restaurant-search-error" class="form-message error" role="alert" hidden>Restaurant search is temporarily unavailable. Please try again.</p>
    <dialog class="reservation-dialog" id="reservation-dialog" aria-labelledby="reservation-dialog-title">
        <section class="reservation-section"><button type="button" class="drawer-close reservation-close" data-close-reservation aria-label="Close reservation form">&times;</button>
            <p class="eyebrow">Book Your Table</p><h2 id="reservation-dialog-title">Reserve the Table</h2><p id="selected-table" class="section-description"></p>
            <?php if (($user['role'] ?? '') === 'customer'): ?>
            <form class="reservation-form" id="reservation-form" method="post" action="<?= htmlspecialchars($paths['base'] . 'process-reservation.php', ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(createCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="restaurant_id" id="reservation-restaurant-id"><input type="hidden" name="table_id" id="reservation-table-id">
                <div class="form-group"><label for="customer-name">Full Name</label><input type="text" id="customer-name" name="customer_name" value="<?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?>" autocomplete="name" maxlength="100" required></div>
                <div class="form-group"><label for="reservation-phone">Phone Number</label><input type="tel" id="reservation-phone" name="customer_phone" autocomplete="tel" maxlength="20" required></div>
                <div class="form-group"><label for="reservation-date">Reservation Date</label><input type="date" id="reservation-date" name="reservation_date" required></div>
                <div class="form-group"><label for="reservation-time">Reservation Time</label><input type="time" id="reservation-time" name="reservation_time" required></div>
                <div class="form-group"><label for="party-size">Party Size</label><input type="number" id="party-size" name="party_size" min="1" max="100" required></div>
                <button type="submit" class="button">Submit Reservation</button>
            </form><?php endif; ?>
        </section>
    </dialog>
</main>
<?php include dirname(__DIR__, 3) . '/includes/footer.php'; ?>
<script src="<?= htmlspecialchars($paths['js'], ENT_QUOTES, 'UTF-8') ?>app.js"></script>
<script type="module" src="<?= htmlspecialchars($paths['js'], ENT_QUOTES, 'UTF-8') ?>modal.js"></script>
</body></html>
