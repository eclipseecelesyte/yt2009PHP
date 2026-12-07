<?php
define('DB_HOST', '');
define('DB_NAME', '');
define('DB_USER', '');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
define('BASE_URL','http://youtube.lunmo.ws/');
define('SITE_NAME','yt2009');
define('MAX_UPLOAD_MB',100);
define('ALLOWED_VIDEO_EXT',['mp4','webm','ogg','flv','avi','mov']);
define('ALLOWED_IMG_EXT',['jpg','jpeg','png','gif']);

function asset($p){return BASE_URL.ltrim($p,'/');}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES|ENT_HTML5,'UTF-8');}

function db_connect(){
 static $pdo=null;
 if($pdo===null){
  $dsn="mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;
  $opts=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false];
  try{$pdo=new PDO($dsn,DB_USER,DB_PASS,$opts);}catch(PDOException $e){http_response_code(500);die("DB error");}
 }
 return $pdo;
}

function require_login(){if(session_status()===PHP_SESSION_NONE){session_start();}if(empty($_SESSION['user_id'])){header("Location: ".BASE_URL."login.php?next=".urlencode($_SERVER['REQUEST_URI']??'/'));exit;}}

function csrf_token(){if(empty($_SESSION['csrf_token'])){$_SESSION['csrf_token']=bin2hex(random_bytes(32));}return $_SESSION['csrf_token'];}
function csrf_check(){$t=$_POST['csrf_token']??$_GET['csrf_token']??'';if(!hash_equals($_SESSION['csrf_token']??'',$t)){http_response_code(403);die("CSRF");}}

$lang=null;
function lang($k){global $lang;if($lang===null){$lang=require __DIR__.'/lang.php';}return $lang[$k]??$k;}

function truncate_title($t,$len=11){return mb_strlen($t)>$len?mb_substr($t,0,$len).'...':$t;}

function safe_ext($fn){$e=strtolower(pathinfo($fn,PATHINFO_EXTENSION));return in_array($e,ALLOWED_VIDEO_EXT)||in_array($e,ALLOWED_IMG_EXT)?$e:false;}
