<?php
require_login();require_once __DIR__.'/config/db.php';$pdo=db_connect();
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$videoId=filter_input(INPUT_POST,'video_id',FILTER_VALIDATE_INT);$content=trim($_POST['content']??'');$userId=$_SESSION['user_id'];
if($videoId&&$content!==''){$pdo->prepare("INSERT INTO comments(video_id,user_id,content)VALUES(?,?,?)")->execute([$videoId,$userId,$content]);}}
$back=$_SERVER['HTTP_REFERER']??BASE_URL;header("Location: ".$back);exit;
