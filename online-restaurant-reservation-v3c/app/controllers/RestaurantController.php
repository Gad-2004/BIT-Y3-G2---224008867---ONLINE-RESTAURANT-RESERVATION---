<?php
declare(strict_types=1);
$root=dirname(__DIR__,2); $paths=require $root.'/includes/paths.php'; require_once $root.'/includes/auth_session.php'; require_once __DIR__.'/../models/RestaurantModel.php';
requireRole(['admin','manager','staff'],$paths['base'].'index.php');
if ($_SERVER['REQUEST_METHOD']!=='POST'||!verifyCsrfToken(isset($_POST['csrf_token'])?(string)$_POST['csrf_token']:null)) { http_response_code(403); exit('Invalid management request.'); }
$message='The requested change was saved.';
try {
 $model=new RestaurantModel(getPDOConnection()); $action=(string)($_POST['action']??'');
 if ($action==='restaurant-create'||$action==='restaurant-update') {
  $name=trim((string)($_POST['name']??'')); $location=trim((string)($_POST['location']??'')); $phone=trim((string)($_POST['phone']??''));
  $id=filter_var($_POST['restaurant_id']??null,FILTER_VALIDATE_INT);
  if ($name===''||$location===''||strlen($name)>150||strlen($location)>255||strlen($phone)>20||($action==='restaurant-update'&&!$id)) throw new InvalidArgumentException('Enter valid restaurant details.');
  if ($action==='restaurant-create') $model->create($name,$location,$phone); else $model->update((int)$id,$name,$location,$phone);
 } elseif ($action==='restaurant-delete') {
  $id=filter_var($_POST['restaurant_id']??null,FILTER_VALIDATE_INT); if (!$id||!$model->delete((int)$id)) throw new RuntimeException('Restaurant could not be deleted; it may still have tables or reservations.');
 } else throw new InvalidArgumentException('Unknown restaurant action.');
 $_SESSION['dashboard_message_type']='success';
} catch(Throwable $e) { error_log('FoodReserve restaurant management failed: '.$e->getMessage()); $message=$e instanceof InvalidArgumentException||$e instanceof RuntimeException?$e->getMessage():'The change could not be saved. Check related reservations and try again.'; $_SESSION['dashboard_message_type']='error'; }
$_SESSION['dashboard_message']=$message; header('Location: '.$paths['pages'].'dashboard.php'); exit;