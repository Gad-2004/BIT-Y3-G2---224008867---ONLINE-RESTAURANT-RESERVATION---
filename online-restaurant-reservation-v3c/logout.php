<?php
declare(strict_types=1);
$paths=require __DIR__.'/includes/paths.php';
require_once __DIR__.'/app/controllers/AuthController.php';
AuthController::logout($paths['base'].'index.php');
