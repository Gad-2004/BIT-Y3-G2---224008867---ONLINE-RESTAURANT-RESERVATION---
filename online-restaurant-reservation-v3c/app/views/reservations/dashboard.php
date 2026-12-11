<?php
$pageTitle = 'FoodReserve | Dashboard';
$currentPage = 'dashboard';
include dirname(__DIR__, 3) . '/includes/header.php';
?>
<main class="container dashboard-page">
    <section class="restaurants-intro manager-dashboard-intro"><p class="eyebrow"><?= $isManager ? 'FoodReserve Management' : 'FoodReserve' ?></p><h1><?= $isManager ? 'Manager Dashboard' : 'Reservation Dashboard' ?></h1>
        <p class="lede">Welcome, <?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?> Â· <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>.</p></section>
    <?php if ($isManager): ?>
    <section class="manager-stats" aria-label="Restaurant overview">
        <article class="manager-stat"><span class="manager-stat-label">Reservations</span><strong><?= count($reservations) ?></strong><span>All customer requests</span></article>
        <article class="manager-stat"><span class="manager-stat-label">Pending</span><strong><?= count(array_filter($reservations, static fn($reservation) => $reservation['status'] === 'pending')) ?></strong><span>Need a status update</span></article>
        <article class="manager-stat"><span class="manager-stat-label">Restaurants</span><strong><?= count($restaurants) ?></strong><span>Listed on FoodReserve</span></article>
        <article class="manager-stat"><span class="manager-stat-label">Available tables</span><strong><?= count(array_filter($allTables, static fn($table) => $table['status'] === 'available')) ?></strong><span>Ready for reservations</span></article>
    </section>
    <nav class="manager-shortcuts" aria-label="Dashboard shortcuts"><a class="button" href="#add-restaurant-form">Add restaurant</a><a class="button manager-secondary-button" href="#add-table-form">Add table</a></nav>
    <?php endif; ?>
    <?php if ($message !== ''): ?><p class="form-message <?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <?php if ($loadError !== ''): ?><p class="form-message error" role="alert"><?= htmlspecialchars($loadError, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <?php if (!$isManager): ?>
    <section id="reservations" class="dashboard-section customer-reservations" aria-labelledby="reservation-heading">
        <div class="customer-reservations-heading"><h2 id="reservation-heading">My Reservations</h2>
            <p class="section-description">View and update your reservation requests.</p></div>
        <div id="reservation-list" class="card-grid">
        <?php if (!$reservations): ?><p class="section-description">No reservations have been made yet.</p><?php endif; ?>
        <?php foreach ($reservations as $reservation): $timestamp = strtotime((string) $reservation['reservation_time']); ?>
            <article class="card customer-reservation-card"><h3><?= htmlspecialchars($reservation['restaurant_name'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><strong>Reservation ID:</strong> <?= (int) $reservation['reservation_id'] ?></p>
                <p><strong>Table:</strong> <?= htmlspecialchars($reservation['table_number'], ENT_QUOTES, 'UTF-8') ?></p>
                <p><strong>Date:</strong> <?= $timestamp ? date('Y-m-d', $timestamp) : 'â€”' ?></p><p><strong>Time:</strong> <?= $timestamp ? date('H:i', $timestamp) : 'â€”' ?></p>
                <p><strong>Party size:</strong> <?= (int) $reservation['party_size'] ?></p><p><strong>Status:</strong> <span class="reservation-status status-<?= htmlspecialchars($reservation['status'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(ucfirst($reservation['status']), ENT_QUOTES, 'UTF-8') ?></span></p>
                <details class="reservation-edit"><summary class="button">Edit reservation</summary>
                    <form class="reservation-edit-form" method="post" action="<?= htmlspecialchars($paths['base'] . 'process-reservation.php', ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(createCsrfToken(), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="action" value="update"><input type="hidden" name="reservation_id" value="<?= (int) $reservation['reservation_id'] ?>"><input type="hidden" name="restaurant_id" value="<?= (int) $reservation['restaurant_id'] ?>">
                        <label>Table<select name="table_id" required><?php foreach ($tablesByRestaurant[(int) $reservation['restaurant_id']] ?? [] as $optionTable): ?><?php if ($optionTable['status'] === 'available' || (int) $optionTable['table_id'] === (int) $reservation['table_id']): ?><option value="<?= (int) $optionTable['table_id'] ?>"<?= (int) $optionTable['table_id'] === (int) $reservation['table_id'] ? ' selected' : '' ?>>Table <?= htmlspecialchars($optionTable['table_number'], ENT_QUOTES, 'UTF-8') ?> (capacity <?= (int) $optionTable['capacity'] ?>)</option><?php endif; ?><?php endforeach; ?></select></label>
                        <label>Full name<input name="customer_name" maxlength="100" value="<?= htmlspecialchars($reservation['customer_name'], ENT_QUOTES, 'UTF-8') ?>" required></label>
                        <label>Phone<input name="customer_phone" maxlength="20" value="<?= htmlspecialchars($reservation['customer_phone'], ENT_QUOTES, 'UTF-8') ?>" required></label>
                        <label>Date<input type="date" name="reservation_date" min="<?= date('Y-m-d') ?>" value="<?= $timestamp ? date('Y-m-d', $timestamp) : '' ?>" required></label>
                        <label>Time<input type="time" name="reservation_time" value="<?= $timestamp ? date('H:i', $timestamp) : '' ?>" required></label>
                        <label>Party size<input type="number" name="party_size" min="1" max="100" value="<?= (int) $reservation['party_size'] ?>" required></label>
                        <button class="button" type="submit">Save reservation</button>
                    </form>
                </details>
                <form class="reservation-delete-form" method="post" action="<?= htmlspecialchars($paths['base'] . 'process-reservation.php', ENT_QUOTES, 'UTF-8') ?>" onsubmit="return confirm('Delete this reservation? This cannot be undone.')">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(createCsrfToken(), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="reservation_id" value="<?= (int) $reservation['reservation_id'] ?>"><button class="button dashboard-delete" type="submit">Delete reservation</button>
                </form>
            </article>
        <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($isManager): ?>
    <section id="restaurants" class="dashboard-section manager-restaurant-management" aria-labelledby="restaurant-management-heading">
        <div class="dashboard-section-heading"><div><h2 id="restaurant-management-heading">Restaurant Management</h2><p class="section-description">Add and update restaurants and their tables.</p></div></div>
        <div class="manager-tools-grid">
        <form id="add-restaurant-form" class="card dashboard-form" method="post" action="<?= htmlspecialchars($paths['base'] . 'process-management.php', ENT_QUOTES, 'UTF-8') ?>">
            <h3>Add Restaurant</h3><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(createCsrfToken(), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="action" value="restaurant-create">
            <div class="form-group"><label>Restaurant name</label><input name="name" maxlength="150" required></div><div class="form-group"><label>Location</label><input name="location" maxlength="255" required></div><div class="form-group"><label>Phone</label><input name="phone" maxlength="20"></div><button class="button" type="submit">Add restaurant</button>
        </form>
        <form id="add-table-form" class="card dashboard-form" method="post" action="<?= htmlspecialchars($paths['base'] . 'process-management.php', ENT_QUOTES, 'UTF-8') ?>">
            <h3>Add Table</h3><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(createCsrfToken(), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="action" value="table-create">
            <div class="form-group"><label for="table-restaurant">Restaurant</label><select id="table-restaurant" name="restaurant_id" required><option value="">Choose a restaurant</option><?php foreach ($restaurants as $restaurant): ?><option value="<?= (int) $restaurant['restaurant_id'] ?>"><?= htmlspecialchars($restaurant['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label>Table number</label><input name="table_number" maxlength="20" required></div><div class="form-group"><label>Capacity</label><input type="number" name="capacity" min="1" max="100" required></div><button class="button" type="submit">Add table</button>
        </form>
        </div>
        <?php foreach ($restaurants as $restaurant): $restaurantId = (int) $restaurant['restaurant_id']; ?>
            <article class="card manager-restaurant-card"><h3><?= htmlspecialchars($restaurant['name'], ENT_QUOTES, 'UTF-8') ?></h3><details class="manager-edit-details"><summary class="button">Edit restaurant</summary><form class="dashboard-form" method="post" action="<?= htmlspecialchars($paths['base'] . 'process-management.php', ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(createCsrfToken(), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="action" value="restaurant-update"><input type="hidden" name="restaurant_id" value="<?= $restaurantId ?>">
                <div class="form-group"><label>Restaurant name</label><input name="name" value="<?= htmlspecialchars($restaurant['name'], ENT_QUOTES, 'UTF-8') ?>" maxlength="150" required></div><div class="form-group"><label>Location</label><input name="location" value="<?= htmlspecialchars($restaurant['location'], ENT_QUOTES, 'UTF-8') ?>" maxlength="255" required></div><div class="form-group"><label>Phone</label><input name="phone" value="<?= htmlspecialchars($restaurant['phone'], ENT_QUOTES, 'UTF-8') ?>" maxlength="20"></div><button class="button" type="submit">Save restaurant</button>
            </form></details><form method="post" action="<?= htmlspecialchars($paths['base'] . 'process-management.php', ENT_QUOTES, 'UTF-8') ?>" onsubmit="return confirm('Delete this restaurant? It must have no tables or reservations.')"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(createCsrfToken(), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="action" value="restaurant-delete"><input type="hidden" name="restaurant_id" value="<?= $restaurantId ?>"><button class="button dashboard-delete" type="submit">Delete restaurant</button></form>
            <h4>Tables</h4>
            <?php foreach ($tablesByRestaurant[$restaurantId] ?? [] as $table): ?><details class="manager-edit-details"><summary class="button">Edit table <?= htmlspecialchars($table['table_number'], ENT_QUOTES, 'UTF-8') ?></summary><form class="dashboard-actions" method="post" action="<?= htmlspecialchars($paths['base'] . 'process-management.php', ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(createCsrfToken(), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="action" value="table-update"><input type="hidden" name="table_id" value="<?= (int) $table['table_id'] ?>">
                <label>Table # <input name="table_number" value="<?= htmlspecialchars($table['table_number'], ENT_QUOTES, 'UTF-8') ?>" maxlength="20" required></label><label>Capacity <input type="number" name="capacity" min="1" max="100" value="<?= (int) $table['capacity'] ?>" required></label><label>Status <select name="status"><option value="available"<?= $table['status'] === 'available' ? ' selected' : '' ?>>Available</option><option value="occupied"<?= $table['status'] === 'occupied' ? ' selected' : '' ?>>Occupied</option><option value="reserved"<?= $table['status'] === 'reserved' ? ' selected' : '' ?>>Reserved</option></select></label><button class="button" type="submit">Save table</button>
            </form></details><form method="post" action="<?= htmlspecialchars($paths['base'] . 'process-management.php', ENT_QUOTES, 'UTF-8') ?>" onsubmit="return confirm('Delete this table?')"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(createCsrfToken(), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="action" value="table-delete"><input type="hidden" name="table_id" value="<?= (int) $table['table_id'] ?>"><button class="button dashboard-delete" type="submit">Delete table</button></form><?php endforeach; ?>
            </article>
        <?php endforeach; ?>
    </section>
    <?php endif; ?>
</main>
<?php include dirname(__DIR__, 3) . '/includes/footer.php'; ?>
</body></html>
