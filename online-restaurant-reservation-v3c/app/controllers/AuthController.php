<?php
declare(strict_types=1);
$root=dirname(__DIR__,2); require_once $root.'/includes/auth_session.php'; require_once __DIR__.'/../models/UserModel.php';

/** Handles sign-in, registration, and sign-out requests. */
final class AuthController
{
    public static function login(string $dashboardUrl): array
    {
        $error=''; $email='';
        if ($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['login_submit'])) {
            $email=trim((string)($_POST['email']??'')); $password=(string)($_POST['password']??'');
            if (!verifyCsrfToken(isset($_POST['csrf_token'])?(string)$_POST['csrf_token']:null)) $error='Your sign-in request expired. Refresh the page and try again.';
            else { try { if (loginUser($email,$password)) { header('Location: '.$dashboardUrl); exit; } $error='Email or password is incorrect.'; }
                catch(Throwable $e) { error_log('FoodReserve sign-in failed: '.$e->getMessage()); $error='Sign-in is temporarily unavailable. Please try again later.'; } }
        }
        return ['error'=>$error,'email'=>$email];
    }

    private static function registrationRedirect(string $base,string $message,string $type='error'): void
    {
        $_SESSION['registration_message']=$message; $_SESSION['registration_message_type']=$type;
        header('Location: '.$base.'index.php?registration='.($type==='success'?'success':'error')); exit;
    }

    public static function register(array $paths): void
    {
        if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Allow: POST'); http_response_code(405); exit('Method not allowed.'); }
        if (isLoggedIn()) { header('Location: '.$paths['pages'].'dashboard.php'); exit; }
        if (!verifyCsrfToken(isset($_POST['csrf_token'])?(string)$_POST['csrf_token']:null) ) self::registrationRedirect($paths['base'],'Your registration request expired. Refresh the page and try again.');
        $username=trim((string)($_POST['username']??'')); $email=trim((string)($_POST['email']??''));
        $submittedRole=$_POST['role']??null;
        if ($submittedRole!==null&&$submittedRole!=='customer') self::registrationRedirect($paths['base'],'Public registration only creates customer accounts.');
        $role='customer';
        $password=(string)($_POST['password']??''); $confirm=(string)($_POST['confirm_password']??'');
        if ($username===''||$email===''||$password===''||$confirm==='') self::registrationRedirect($paths['base'],'Please complete all registration fields.');
        $length=preg_match_all('/./us',$username,$unused);
        if ($length===false||$length>80) self::registrationRedirect($paths['base'],'Username must be 80 characters or fewer.');
        if (!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>150) self::registrationRedirect($paths['base'],'Enter a valid email address.');
        if ($password!==$confirm) self::registrationRedirect($paths['base'],'The passwords do not match.');
        if (strlen($password)<8||strlen($password)>4096) self::registrationRedirect($paths['base'],'Password must be at least 8 characters long.');
        try {
            $users=new UserModel(getPDOConnection());
            if ($users->findByEmail($email)) self::registrationRedirect($paths['base'],'An account with that email already exists. Please sign in or use another email.');
            $users->create($username,$email,$password,$role);
            self::registrationRedirect($paths['base'],'Your account was created. You can now sign in.','success');
        } catch(PDOException $e) {
            if ($e->getCode()==='23000') self::registrationRedirect($paths['base'],'An account with that email already exists. Please sign in or use another email.');
            error_log('FoodReserve registration failed: '.$e->getMessage()); self::registrationRedirect($paths['base'],'Registration is temporarily unavailable. Please try again later.');
        } catch(Throwable $e) { error_log('FoodReserve registration failed: '.$e->getMessage()); self::registrationRedirect($paths['base'],'Registration is temporarily unavailable. Please try again later.'); }
    }

    public static function logout(string $homeUrl): void
    {
        if ($_SERVER['REQUEST_METHOD']!=='POST'||!verifyCsrfToken(isset($_POST['csrf_token'])?(string)$_POST['csrf_token']:null)) { http_response_code(403); exit('Invalid logout request.'); }
        logoutUser(); header('Location: '.$homeUrl); exit;
    }
}
