<?php
$pageTitle = 'FoodReserve | About Us';
$currentPage = 'about';
$paths = require dirname(__DIR__, 3) . '/includes/paths.php';
include dirname(__DIR__, 3) . '/includes/header.php';
?>
<!-- Website Header -->
    

    <!-- Main Content -->
    <main class="container">

        <!-- Introduction -->
        <section class="about-intro">

            <p class="eyebrow">About FoodReserve</p>

            <h1>Making Restaurant Reservations Easier.</h1>

            <p class="lede">
                FoodReserve is an online restaurant reservation platform
                designed to help customers discover restaurants and
                reserve tables easily through the internet.
            </p>

        </section>

        <!-- Our Mission -->
        <section class="about-section">

            <h2>Our Mission</h2>

            <p>
                Our mission is to simplify the restaurant reservation
                process by connecting customers with restaurants through
                a convenient and reliable online platform.
            </p>

        </section>

        <!-- What We Offer -->
        <section class="about-section">

            <h2>What We Offer</h2>

            <div class="card-grid">

                <article class="card">
                    <h3>Discover Restaurants</h3>

                    <p>
                        Customers can explore different restaurants,
                        view their locations, and choose where they
                        would like to dine.
                    </p>
                </article>

                <article class="card">
                    <h3>Easy Reservations</h3>

                    <p>
                        Customers can select their preferred date,
                        time, and number of guests to reserve a table.
                    </p>
                </article>

                <article class="card">
                    <h3>Reservation Management</h3>

                    <p>
                        Restaurant staff can manage customer
                        reservations and organize table seating.
                    </p>
                </article>

            </div>

        </section>

        <!-- Why Choose Us -->
        <section class="about-section">

            <h2>Why Choose FoodReserve?</h2>

            <p>
                FoodReserve saves customers time by allowing them
                to make restaurant reservations without physically
                visiting the restaurant or making phone calls.
                It also helps restaurant staff organize reservations
                more efficiently.
            </p>

        </section>

    </main>

<?php include dirname(__DIR__, 3) . '/includes/footer.php'; ?>


</body>
</html>









