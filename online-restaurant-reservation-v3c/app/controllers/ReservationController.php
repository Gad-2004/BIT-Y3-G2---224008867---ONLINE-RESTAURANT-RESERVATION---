<?php
declare(strict_types=1);
$root=dirname(__DIR__,2); $paths=require $root.'/includes/paths.php'; require_once $root.'/includes/auth_session.php'; require_once __DIR__.'/../models/ReservationModel.php';
function reservationRedirect(string $url,string $message,string $type='error'): void { $_SESSION['reservation_message']=$message; $_SESSION['reservation_message_type']=$type; header('Location: '.$url); exit; }
if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Allow: POST'); http_response_code(405); exit('Method not allowed.'); }
if (!verifyCsrfToken(isset($_POST['csrf_token'])?(string)$_POST['csrf_token']:null)) reservationRedirect($paths['pages'].'restaurants.php','Your request expired. Refresh the page and try again.');
$action=(string)($_POST['action']??'create');
if ($action==='reservation-status') {
 requireRole(['admin','manager','staff'],$paths['base'].'index.php'); $id=filter_var($_POST['reservation_id']??null,FILTER_VALIDATE_INT); $status=(string)($_POST['status']??'');
 if (!$id||!in_array($status,['pending','confirmed','cancelled','completed'],true)) { $_SESSION['dashboard_message']='Select a valid reservation status.'; $_SESSION['dashboard_message_type']='error'; }
 else { try { (new ReservationModel(getPDOConnection()))->setStatus((int)$id,$status); $_SESSION['dashboard_message']='Reservation status updated.'; $_SESSION['dashboard_message_type']='success'; } catch(Throwable $e) { error_log('FoodReserve reservation status update failed: '.$e->getMessage()); $_SESSION['dashboard_message']='The reservation status could not be updated.'; $_SESSION['dashboard_message_type']='error'; } }
 header('Location: '.$paths['pages'].'dashboard.php'); exit;
}
requireRole(['customer'],$paths['base'].'index.php'); $user=currentUser(); $userId=(int)$user['user_id']; $dashboard=$paths['pages'].'dashboard.php';
try {
 $model=new ReservationModel(getPDOConnection());
 if ($action==='cancel'||$action==='delete') {
  $id=filter_var($_POST['reservation_id']??null,FILTER_VALIDATE_INT); if (!$id) reservationRedirect($dashboard,'Reservation not found.');
  if ($action==='cancel') { $ok=$model->cancelPending((int)$id,$userId); reservationRedirect($dashboard,$ok?'Reservation cancelled.':'Only your pending reservations can be cancelled.',$ok?'success':'error'); }
  $ok=$model->delete((int)$id,$userId); reservationRedirect($dashboard,$ok?'Reservation deleted.':'Reservation not found.',$ok?'success':'error');
 }
 $isUpdate=$action==='update'; $returnUrl=$isUpdate?$dashboard:$paths['pages'].'restaurants.php';
 $reservationId=$isUpdate?filter_var($_POST['reservation_id']??null,FILTER_VALIDATE_INT):null;
 $restaurantId=filter_var($_POST['restaurant_id']??null,FILTER_VALIDATE_INT); $tableId=filter_var($_POST['table_id']??null,FILTER_VALIDATE_INT);
 $name=trim((string)($_POST['customer_name']??'')); $phone=trim((string)($_POST['customer_phone']??'')); $date=(string)($_POST['reservation_date']??''); $time=(string)($_POST['reservation_time']??''); $partySize=filter_var($_POST['party_size']??null,FILTER_VALIDATE_INT);
 if (!in_array($action,['create','update'],true)||($isUpdate&&!$reservationId)||!$restaurantId||!$tableId||$name===''||$phone===''||strlen($name)>100||strlen($phone)>20||!$partySize||$partySize>100) reservationRedirect($returnUrl,'Check the reservation details and try again.');
 $dateTime=DateTimeImmutable::createFromFormat('!Y-m-d H:i',$date.' '.$time); $errors=DateTimeImmutable::getLastErrors();
 if (!$dateTime||($errors&&($errors['warning_count']||$errors['error_count']))||$dateTime->format('Y-m-d H:i')!==$date.' '.$time||$dateTime<=new DateTimeImmutable()) reservationRedirect($returnUrl,'Choose a valid future reservation date and time.');
 $duration=filter_var(getenv('RESERVATION_DURATION_MINUTES')?:'120',FILTER_VALIDATE_INT); $duration=$duration!==false&&$duration>=30&&$duration<=480?$duration:120;
 $model->saveBooking($isUpdate?(int)$reservationId:null,$userId,(int)$restaurantId,(int)$tableId,$name,$phone,$dateTime->format('Y-m-d H:i:s'),(int)$partySize,$duration);
 reservationRedirect($dashboard,$isUpdate?'Your reservation was updated.':'Your reservation request was submitted.','success');
} catch(DomainException $e) { reservationRedirect($returnUrl??$dashboard,$e->getMessage()); }
catch(Throwable $e) { error_log('FoodReserve reservation action failed: '.$e->getMessage()); reservationRedirect($returnUrl??$dashboard,'Reservation service is temporarily unavailable. Please try again.'); }