<?php
require_login();require_once __DIR__.'/config/db.php';$pdo=db_connect();
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$videoId=filter_input(INPUT_POST,'video_id',FILTER_VALIDATE_INT);$rating=filter_input(INPUT_POST,'rating',FILTER_VALIDATE_FLOAT);$userId=$_SESSION['user_id'];
if($videoId&&$rating!==false&&$rating>=1&&$rating<=5){$pdo->prepare("INSERT INTO video_ratings(video_id,user_id,rating)VALUES(?,?,?) ON DUPLICATE KEY UPDATE rating=VALUES(rating)")->execute([$videoId,$userId,$rating]);}}
$back=$_SERVER['HTTP_REFERER']??BASE_URL;header("Location: ".$back);exit;
