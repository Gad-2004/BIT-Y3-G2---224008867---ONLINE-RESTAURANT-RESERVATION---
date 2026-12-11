<?php
declare(strict_types=1);
$action=(string)($_POST['action']??'');
if (str_starts_with($action,'table-')) require __DIR__.'/app/controllers/TableController.php';
else require __DIR__.'/app/controllers/RestaurantController.php';
