<?php
require_once __DIR__.'/../config/db.php';
if(session_status()===PHP_SESSION_NONE){session_start();}
$user=null;
if(!empty($_SESSION['user_id'])){$pdo=db_connect();$stmt=$pdo->prepare("SELECT id,username,channel_name,avatar FROM users WHERE id=? AND is_active=1");$stmt->execute([$_SESSION['user_id']]);$user=$stmt->fetch();}
$loginInsert='';
if($user){$avatar=$user['avatar']?asset($user['avatar']):asset('assets/site-assets/default.png');$loginInsert='<div class="identity-box" style="display:inline-flex;align-items:center;gap:8px;"><img class="photo" src="'.$avatar.'" height="24" width="24" style="border-radius:3px;"/><span class="href hLink" style="font-weight:bold;">'.h($user['username']).'</span><ul class="links" style="display:flex;gap:10px;list-style:none;margin:0;padding:0;"><li><a class="hLink smallText" href="'.BASE_URL.'my_videos_upload">'.lang('lang_upload_btn').'</a></li><li><a class="hLink smallText" href="'.BASE_URL.'account">Account</a></li><li><a class="hLink smallText" href="'.BASE_URL.'logout.php">Sign out</a></li></ul></div>';}else{$loginInsert='<div class="identity-box" style="display:inline-flex;align-items:center;gap:10px;"><a href="'.BASE_URL.'login.php" class="yt-button yt-button-primary" style="display:inline-flex;align-items:center;"><span>'.lang('lang_sign_in').'</span></a><a href="'.BASE_URL.'register.php" class="yt-button" style="display:inline-flex;align-items:center;"><span>'.lang('lang_create_account').'</span></a></div>';}
$navUser='';
if($user){$navUser='<a href="'.BASE_URL.'watch_queue" id="quicklist-nav" style="background-color: rgb(255, 255, 255);" class="hid">'.lang('lang_quicklist').' (<span id="quicklist-nav-count">?</span>)</a><a href="'.BASE_URL.'my_subscriptions.php?masthead=1">'.lang('lang_subs_btn').'</a><a href="'.BASE_URL.'#">'.lang('lang_history_btn').'</a><a class="yt-button yt-button-urgent yt-button-short" href="'.BASE_URL.'upload.php"><span>'.lang('lang_upload_btn').'</span></a>';}else{$navUser='<a class="yt-button yt-button-urgent yt-button-short" href="'.BASE_URL.'login.php"><span>'.lang('lang_sign_in').'</span></a>';}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD//EN" "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<html lang="en">
<head>
<title><?=h($pageTitle??'yt2009 - Broadcast Yourself.')?></title>
<link id="www-core-css" rel="stylesheet" href="<?=asset('www-core-vfl120136.css')?>">
<link rel="stylesheet" href="<?=asset('assets/site-assets/www-the-rest-vfl120680.css')?>">
<link rel="stylesheet" href="<?=asset('assets/site-assets/search-suggestions.css')?>">
<link rel="stylesheet" href="<?=asset('assets/site-assets/html5-player.css')?>">
<style>
.video-grid{overflow:hidden;zoom:1;margin:-8px;}
.video-grid .video-list{float:left;width:140px;margin:8px;}
.video-grid .video-thumb{width:120px;height:90px;object-fit:cover;border:1px solid #ccc;}
.video-grid .video-title a{display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:120px;font-weight:bold;}
.video-grid .video-data{margin-left:0;}
.video-grid .video-channel{font-size:11px;color:#666;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:120px;}
.video-grid .video-meta{font-size:11px;color:#999;}
.yt2009-home-featured{margin-bottom:12px;}
.yt2009-home-featured h2{font-size:16px;margin:0 0 8px 0;}
</style>
<?= $extraCss??'' ?>
</head>
<body class="en_US is-english">
<div id="page"></div>
<div id="masthead-container">
<div id="masthead">
<a href="<?=BASE_URL?>"><button id="logo" class="master-sprite" title="" onclick="window.top.location.href='<?=BASE_URL?>'; return false;"></button></a>
<div id="masthead-search">
<form autocomplete="off" class="search-form" action="<?=BASE_URL?>results.php" method="get" name="searchForm">
<input id="masthead-search-term" class="search-term" name="search_query" type="text" tabindex="1" value="<?=h($_GET['search_query']??'')?>" maxlength="128">
<input id="search-type-masthead" name="search_type" type="hidden" value="">
<a class="yt-button yt-button-primary" id="" style="" href="#" onclick="document['searchForm'].submit()"><span><?=lang('lang_search')?></span></a>
</form>
</div>
<div id="masthead-utility"><?= $loginInsert ?></div>
<div id="masthead-nav-user"><?= $navUser ?></div>
<div id="masthead-nav-main"><a href="<?=BASE_URL?>"><?=lang('lang_home')?></a><a href="<?=BASE_URL?>videos.php"><?=lang('lang_videos')?></a><a href="<?=BASE_URL?>channels.php"><?=lang('lang_channels')?></a></div>
<div id="masthead-end"></div>
</div>
</div>
<div id="baseDiv" class="date-20091116 video-info ">
