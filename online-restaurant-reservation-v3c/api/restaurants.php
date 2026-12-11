<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db_connection.php';
require_once __DIR__ . '/../app/controllers/RestaurantApiController.php';

RestaurantApiController::search();
