<?php
require_login();require_once __DIR__.'/config/db.php';$pdo=db_connect();$channelId=filter_input(INPUT_GET,'channel',FILTER_VALIDATE_INT);$userId=$_SESSION['user_id'];
if($channelId){$existing=$pdo->prepare("SELECT 1 FROM subscriptions WHERE subscriber_id=? AND channel_id=?");$existing->execute([$userId,$channelId]);if($existing->fetchColumn()){$pdo->prepare("DELETE FROM subscriptions WHERE subscriber_id=? AND channel_id=?")->execute([$userId,$channelId]);}else{$pdo->prepare("INSERT INTO subscriptions(subscriber_id,channel_id)VALUES(?,?)")->execute([$userId,$channelId]);}}
$back=$_SERVER['HTTP_REFERER']??BASE_URL;header("Location: ".$back);exit;
