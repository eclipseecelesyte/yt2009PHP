<?php
?>
<div class="clear"></div>
<div id="footer">
<div class="search">
<form autocomplete="off" class="search-form" action="<?=BASE_URL?>results.php" method="get" name="footer-search-form">
<input id="footer-search-term" class="search-term" name="search_query" type="text" value="" maxlength="128">
<input id="search-type-footer" name="search_type" type="hidden" value="">
<a class="yt-button yt-button-primary" id="" style="" href="#" onclick="document['footer-search-form'].submit();"><span><?=lang('lang_search')?></span></a>
</form>
</div>
<div class="links">
<table cellpadding="0" cellspacing="0">
<tr><th><?=lang('lang_footer_yt')?></th><th><?=lang('lang_footer_programs')?></th><th><?=lang('lang_footer_help')?></th><th><?=lang('lang_footer_policy')?></th><th><?=lang('lang_footer_discover')?></th></tr>
<tr><td><a href="<?=BASE_URL?>t/contact_us"><?=lang('lang_footer_contact')?></a></td><td><a href="<?=BASE_URL?>t/advertising"><?=lang('lang_footer_advertising')?></a></td><td><strong><a href="http://www.google.com/support/youtube/bin/static.py?page=start.cs&amp;hl=en-US"><?=lang('lang_footer_ghelp')?></a></strong></td><td><a href="<?=BASE_URL?>t/privacy"><?=lang('lang_footer_privacy')?></a></td><td><a href="<?=BASE_URL?>mobile"><?=lang('lang_footer_mobile')?></a></td></tr>
<tr><td><a href="http://www.googlestore.com/youtube"><?=lang('lang_footer_store')?></a></td><td><a href="http://code.google.com/apis/youtube/overview.html"><?=lang('lang_footer_dev')?></a></td><td><a href="<?=BASE_URL?>t/yt_handbook_home"><?=lang('lang_footer_handbook')?></a></td><td><a href="<?=BASE_URL?>t/terms"><?=lang('lang_footer_tos')?></a></td><td><a href="<?=BASE_URL?>youtubeonyoursite"><?=lang('lang_footer_site')?></a></td></tr>
<tr><td><a href="<?=BASE_URL?>press_room"><?=lang('lang_footer_press')?></a></td><td><a href="<?=BASE_URL?>partners"><?=lang('lang_footer_partner')?></a></td><td><a href="http://www.google.com/support/forum/p/youtube?hl=en"><?=lang('lang_footer_community')?></a></td><td><a href="<?=BASE_URL?>t/dmca_policy"><?=lang('lang_footer_dmca')?></a></td><td><a href="<?=BASE_URL?>youtubeonyourtv"><?=lang('lang_footer_tv')?></a></td></tr>
<tr><td><a href="http://ytbizblog.blogspot.com/"><?=lang('lang_footer_business')?></a></td><td><a href="<?=BASE_URL?>t/content_management"><?=lang('lang_footer_cm')?></a></td><td><a href="http://www.google.com/support/youtube/bin/request.py?contact_type=abuse&amp;hl=en-US"><?=lang('lang_footer_safety')?></a></td><td><a href="<?=BASE_URL?>t/community_guidelines"><?=lang('lang_footer_guidelines')?></a></td><td><a href="<?=BASE_URL?>t/rss_feeds"><?=lang('lang_footer_rss')?></a></td></tr>
<tr><td><a href="<?=BASE_URL?>blog"><?=lang('lang_footer_blog')?></a></td><td><a href="https://github.com/sponsors/ftde0" target="_blank"><?=lang('lang_footer_gh_sponsor')?></a></td><td><a href="<?=BASE_URL?>t/creators_corner"><?=lang('lang_footer_corner')?></a></td><td></td><td><a href="<?=BASE_URL?>testtube"><?=lang('lang_footer_test')?></a></td></tr>
<tr><td><a href="<?=BASE_URL?>yt2009_flags.htm"><?=lang('lang_footer_2009flags')?></a></td><td></td><td></td><td></td><td></td></tr>
</table>
</div>
<div class="region-and-language-pickers">
<div class="google-home"><a href="http://www.google.com/webmasters/igoogle/youtube.html"><?=lang('lang_footer_igoogle')?></a></div>
<div class="region-picker-box"><span class="region-label"><?=lang('lang_footer_location')?></span><strong class="region-title"><?=lang('lang_footer_worldwide')?></strong><a href="#" onclick="return false;"><?=lang('lang_footer_showloc')?></a><div id="region-picker-container"><div id="region-picker-loading" style="display: none">Loading...</div></div></div>
<div class="language-picker-box"><span class="language-label"><?=lang('lang_footer_language')?></span><strong class="language-title"><?=lang('lang_footer_langname')?></strong><a href="#" onclick="return false;"><?=lang('lang_footer_showlang')?></a><div id="language-picker-container"><div id="language-picker-loading" style="display: none">Loading...</div></div></div>
</div>
</div>
<div id="copyright"><?=lang('lang_footer_copyright')?></div>
</div>
<a name="pageBottom"></a>
<script src="<?=BASE_URL?>assets/site-assets/yt2009quicklist.js"></script>
<script src="<?=BASE_URL?>assets/site-assets/yt2009homepage.js"></script>
<script src="<?=BASE_URL?>assets/site-assets/yt2009langpicker.js"></script>
<script src="<?=BASE_URL?>assets/site-assets/search-suggestions.js"></script>
</body>
</html>
