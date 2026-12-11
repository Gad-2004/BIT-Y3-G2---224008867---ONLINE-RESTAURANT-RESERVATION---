<?php
declare(strict_types=1);
$root=dirname(__DIR__,2); $paths=require $root.'/includes/paths.php'; require_once $root.'/includes/auth_session.php'; require_once __DIR__.'/../models/TableModel.php';
requireRole(['admin','manager','staff'],$paths['base'].'index.php');
if ($_SERVER['REQUEST_METHOD']!=='POST'||!verifyCsrfToken(isset($_POST['csrf_token'])?(string)$_POST['csrf_token']:null)) { http_response_code(403); exit('Invalid management request.'); }
$message='The requested change was saved.';
try {
 $model=new TableModel(getPDOConnection()); $action=(string)($_POST['action']??'');
 if ($action==='table-create') {
  $restaurantId=filter_var($_POST['restaurant_id']??null,FILTER_VALIDATE_INT); $number=trim((string)($_POST['table_number']??'')); $capacity=filter_var($_POST['capacity']??null,FILTER_VALIDATE_INT);
  if (!$restaurantId||$number===''||strlen($number)>20||!$capacity||$capacity>100) throw new InvalidArgumentException('Enter a valid table number and capacity.');
  $model->addSafely((int)$restaurantId,$number,(int)$capacity);
 } elseif ($action==='table-update') {
  $id=filter_var($_POST['table_id']??null,FILTER_VALIDATE_INT); $number=trim((string)($_POST['table_number']??'')); $capacity=filter_var($_POST['capacity']??null,FILTER_VALIDATE_INT); $status=(string)($_POST['status']??'');
  if (!$id||$number===''||strlen($number)>20||!$capacity||$capacity>100||!in_array($status,['available','occupied','reserved'],true)) throw new InvalidArgumentException('Enter valid table details.');
  $model->updateSafely((int)$id,$number,(int)$capacity,$status);
 } elseif ($action==='table-delete') {
  $id=filter_var($_POST['table_id']??null,FILTER_VALIDATE_INT); if (!$id||!$model->delete((int)$id)) throw new RuntimeException('Table could not be deleted; it may have reservations.');
 } else throw new InvalidArgumentException('Unknown table action.');
 $_SESSION['dashboard_message_type']='success';
} catch(Throwable $e) { error_log('FoodReserve table management failed: '.$e->getMessage()); $message=$e instanceof InvalidArgumentException||$e instanceof RuntimeException?$e->getMessage():'The change could not be saved. Check related reservations and try again.'; $_SESSION['dashboard_message_type']='error'; }
$_SESSION['dashboard_message']=$message; header('Location: '.$paths['pages'].'dashboard.php'); exit;
