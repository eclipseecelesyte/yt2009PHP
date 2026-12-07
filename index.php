<?php
$pageTitle='yt2009 - Home';
$extraCss='<style>#feed_top_videos-content .video-time{margin-top:-25px !important;}.feedmodule-sm-wrapper{margin-bottom:0px !important;}</style>';
require_once __DIR__.'/includes/header.php';
$pdo=db_connect();
$stmt=$pdo->prepare("SELECT v.id,v.title,v.description,v.category,v.tags,v.file_path,v.thumbnail,v.duration,v.views,v.created_at,u.username,u.channel_name,u.avatar FROM videos v JOIN users u ON v.user_id=u.id WHERE v.is_public=1 ORDER BY v.created_at DESC LIMIT 9");
$stmt->execute();$videos=$stmt->fetchAll();
function videoThumbnail($v){return $v['thumbnail']?$v['thumbnail']:'/assets/site-assets/default.png';}
?>
<div id="homepage-main-content" class="homepage-non-interactive">
<div id="dragdrop" style="overflow:hidden;clear:both;">
<div id="iyt-add-remove-module-div" class="hid yt2009-login-only-box"><div class="iyt-add-remove-module"><span class="master-sprite img-php-add-remove-button iyt-add-remove-module-icon"></span><a href="<?=BASE_URL?>account#customize/homepage">Add / Remove Modules</a></div></div>
<div class="feedmodule" id="feedmodule-REC"><div class="feedmodule-header-wrapper"><div class="feedmodule-header"><h2 class="feedmodule-title"><?=lang('lang_recommended')?></h2></div></div><div class="feedmodule-body" id="REC-feedmodule-body"><div class="feedmodule-sm-wrapper" id="feed_top_videos-content">
<?php if(empty($videos)):?><div class="feedmodule-empty">No videos yet. Be the first to upload!</div><?php else:?><div class="video-grid"><?php foreach($videos as $v):?><div class="video-list yt2009_f"><a class="vtf" href="<?=BASE_URL?>watch.php?v=<?=(int)$v['id']?>"><img src="<?=h(videoThumbnail($v))?>" class="video-thumb yt2009-thumb" height="90" width="120" loading="lazy"/></a><div class="video-data"><h3 class="video-title"><a class="video-link" href="<?=BASE_URL?>watch.php?v=<?=(int)$v['id']?>"><?=h(truncate_title($v['title']))?></a></h3><div class="video-channel"><a class="video-channel-link" href="<?=BASE_URL?>channel.php?id=<?=$v['channel_id']??0?>"><?=h($v['channel_name']??$v['username'])?></a></div><div class="video-meta"><span class="video-views"><?=number_format($v['views'])?> views</span> <span class="video-time"><?=h($v['created_at'])?></span></div></div></div><?php endforeach;?></div><?php endif;?></div></div></div>
</div>
<div class="main-spacer-bottom"></div>
</div>
<div id="homepage-side-content" class="">
<div id="iyt-login-suggest-side-box" class="homepage-side-block"><div style="border:1px solid rgb(153,153,153);padding:5px;"><div style="border:1px solid rgb(204,204,204);padding:4px;background:#eee;text-align:center;"><?=lang('lang_hp_sign_prompt')?></div></div></div>
<div class="clear"></div>
<div class="homepage-side-block"><div id="homepage-whats-new-block"><div class="side-announcement-box yt-rounded"><div class="homepage-whats-new-content"><div class="homepage-block-heading"><?=lang('lang_hp_whatsnew')?></div><div class="clear"></div><div class="homepage-whatsnew-entry"><div class="homepage-whatsnew-entry-title"><a href="<?=BASE_URL?>t/creators_corner"><?=lang('lang_hp_corner_title')?></a></div><div class="homepage-whatsnew-text"><?=lang('lang_hp_corner_desc')?></div></div><div class="clear"></div><div class="homepage-whatsnew-entry"><div class="homepage-whatsnew-entry-title"><a href="http://youtube-global.blogspot.com/"><?=lang('lang_hp_channel_title')?></a></div><div class="homepage-whatsnew-text"><?=lang('lang_hp_channel_desc')?></div></div><div class="clear"></div><div class="alignR" style="padding-top:5px;"><a href="http://youtube-global.blogspot.com/"><?=lang('lang_hp_blog')?></a></div><div style="font-size:1px;height:1px;"><br/></div></div><div class="spacer">&nbsp;</div></div></div></div>
</div>
<div class="clear"></div>
<div id="promos" class="clear"></div>
<?php require_once __DIR__.'/includes/footer.php'; ?>
