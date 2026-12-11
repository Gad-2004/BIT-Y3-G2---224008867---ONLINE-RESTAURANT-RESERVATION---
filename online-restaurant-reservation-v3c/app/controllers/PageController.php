<?php
declare(strict_types=1);

/** Selects existing page views while the original public URLs remain compatible. */
final class PageController
{
    public static function render(string $view): void
    {
        $root = dirname(__DIR__, 2);
        $paths = require $root . '/includes/paths.php';
        require_once $root . '/includes/auth_session.php';
        require_once __DIR__ . '/AuthController.php';
        require_once __DIR__ . '/../models/UserModel.php';
        require_once __DIR__ . '/../models/RestaurantModel.php';
        require_once __DIR__ . '/../models/TableModel.php';
        require_once __DIR__ . '/../models/ReservationModel.php';
        $user = currentUser();
        $restaurants = $tablesByRestaurant = $allTables = $reservations = [];
        $loadError = '';
        $message = $messageType = $reservationMessage = $reservationMessageType = '';
        $isManager = false;
        $loginError = '';
        $loginEmail = '';
        $registrationMessage = $_SESSION['registration_message'] ?? '';
        $registrationMessageType = $_SESSION['registration_message_type'] ?? 'error';
        unset($_SESSION['registration_message'], $_SESSION['registration_message_type']);
        $registrationModalOpen = isset($_GET['registration']) && $_GET['registration'] === 'error';

        if ($view === 'login') {
            $loginResult = AuthController::login($paths['pages'] . 'dashboard.php');
            $loginError = $loginResult['error'];
            $loginEmail = $loginResult['email'];
        }

        if ($view === 'restaurants' || $view === 'dashboard') {
            try {
                $pdo = getPDOConnection();
                $restaurantModel = new RestaurantModel($pdo);
                $tableModel = new TableModel($pdo);
                $reservationModel = new ReservationModel($pdo);
                if ($view === 'restaurants') {
                    $restaurants = $restaurantModel->all();
                    foreach ($tableModel->allWithRestaurants() as $table) {
                        $tablesByRestaurant[(int) $table['restaurant_id']][] = $table;
                    }
                    $reservationMessage = $_SESSION['reservation_message'] ?? '';
                    $reservationMessageType = $_SESSION['reservation_message_type'] ?? 'error';
                    unset($_SESSION['reservation_message'], $_SESSION['reservation_message_type']);
                } else {
                    requireLogin($paths['base'] . 'index.php');
                    $isManager = in_array($user['role'] ?? '', ['admin', 'manager', 'staff'], true);
                    $reservations = $isManager ? $reservationModel->all() : $reservationModel->forUser((int) $user['user_id']);
                    $allTables = $tableModel->allWithRestaurants();
                    foreach ($allTables as $table) {
                        $tablesByRestaurant[(int) $table['restaurant_id']][] = $table;
                    }
                    if ($isManager) $restaurants = $restaurantModel->all();
                    $message = $_SESSION['dashboard_message'] ?? $_SESSION['reservation_message'] ?? '';
                    $messageType = $_SESSION['dashboard_message_type'] ?? $_SESSION['reservation_message_type'] ?? 'success';
                    unset($_SESSION['dashboard_message'], $_SESSION['dashboard_message_type'], $_SESSION['reservation_message'], $_SESSION['reservation_message_type']);
                }
            } catch (Throwable $exception) {
                error_log('FoodReserve page data load failed: ' . $exception->getMessage());
                $loadError = $view === 'dashboard' ? 'Dashboard data is temporarily unavailable.' : 'Restaurant information is temporarily unavailable.';
            }
        }
        $allowed = [
            'login' => __DIR__ . '/../views/auth/login.php',
            'restaurants' => __DIR__ . '/../views/restaurants/index.php',
            'dashboard' => __DIR__ . '/../views/reservations/dashboard.php',
            'about' => __DIR__ . '/../views/layouts/about.php',
        ];
        if (!isset($allowed[$view])) {
            http_response_code(404);
            exit('Page not found.');
        }
        if ($view === 'login' && isLoggedIn()) {
            header('Location: ' . $paths['pages'] . 'dashboard.php');
            exit;
        }
        require $allowed[$view];
    }
}
