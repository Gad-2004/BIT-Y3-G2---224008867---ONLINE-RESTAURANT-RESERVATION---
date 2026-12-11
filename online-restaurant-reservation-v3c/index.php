<?php
declare(strict_types=1);
require_once __DIR__ . '/app/controllers/PageController.php';
$page = (string) ($_GET['page'] ?? 'login');
PageController::render($page);
