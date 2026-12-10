<?php
require_once __DIR__.'/config.php';
if(session_status()!==PHP_SESSION_ACTIVE){
 $sessions=__DIR__.'/storage/sessions';if(!is_dir($sessions))mkdir($sessions,0700,true);
 session_save_path($sessions);session_name('SPONSOR_AUTONOME');
 session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','cookie_path'=>parse_url(BASE_URL,PHP_URL_PATH)?:'/','use_strict_mode'=>true]);
}
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
function e($v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function redirect(string $url):void{header('Location: '.$url);exit;}
function csrfToken():string{return $_SESSION['csrf_token']??=bin2hex(random_bytes(32));}
function csrfField():string{return '<input type="hidden" name="csrf_token" value="'.e(csrfToken()).'">';}
function checkCsrf():void{if(!is_string($_POST['csrf_token']??null)||!hash_equals(csrfToken(),$_POST['csrf_token'])){http_response_code(403);exit('Requête non autorisée.');}}
function flash(string $type,string $msg):void{$_SESSION['flash']=['type'=>$type,'msg'=>$msg];}
function getFlash():?array{$m=$_SESSION['flash']??null;unset($_SESSION['flash']);return $m;}
function currentUser():?array{
 if(empty($_SESSION['user_id']))return null;
 $q=db()->prepare('SELECT id_user,nom,prenom,email,role FROM user WHERE id_user=?');$q->execute([$_SESSION['user_id']]);return $q->fetch()?:null;
}
function requireLogin():void{if(!currentUser())redirect(url('View/FrontOffice/login.php'));}
function requireAdmin():void{requireLogin();if(currentUser()['role']!=='admin'){http_response_code(403);exit('Accès réservé à l’administration.');}}
