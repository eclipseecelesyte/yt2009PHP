<?php
require_login();require_once __DIR__.'/config/db.php';$pdo=db_connect();$videoId=filter_input(INPUT_GET,'video',FILTER_VALIDATE_INT);$userId=$_SESSION['user_id'];
if($videoId){$existing=$pdo->prepare("SELECT 1 FROM favorites WHERE user_id=? AND video_id=?");$existing->execute([$userId,$videoId]);if($existing->fetchColumn()){$pdo->prepare("DELETE FROM favorites WHERE user_id=? AND video_id=?")->execute([$userId,$videoId]);}else{$pdo->prepare("INSERT INTO favorites(user_id,video_id)VALUES(?,?)")->execute([$userId,$videoId]);}}
$back=$_SERVER['HTTP_REFERER']??BASE_URL;header("Location: ".$back);exit;
