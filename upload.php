<?php
require_once __DIR__.'/config/db.php';
require_login();
$pageTitle='yt2009 - Upload Video';
require_once __DIR__.'/includes/header.php';
$pdo=db_connect();$error='';$ok='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_check();
    $title=trim($_POST['title']??'');
    $description=trim($_POST['description']??'');
    $category=trim($_POST['category']??'Entertainment');
    $tags=trim($_POST['tags']??'');
    $userId=$_SESSION['user_id'];
    if($title===''){
        $error='Please enter a title.';
    }elseif(!isset($_FILES['video_file'])||$_FILES['video_file']['error']!==UPLOAD_ERR_OK){
        $error='Please select a video file to upload.';
    }else{
        $file=$_FILES['video_file'];
        $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
        if(!in_array($ext,ALLOWED_VIDEO_EXT)){
            $error='Unsupported file type. Allowed: '.implode(', ',ALLOWED_VIDEO_EXT);
        }else{
            $name=uniqid('vid_',true).'.'.$ext;
            $dest=__DIR__.'/uploads/'.$name;
            if(move_uploaded_file($file['tmp_name'],$dest)){
                $thumbnail=null;
                $duration='0:00';
                $ffmpeg='ffmpeg';
                $ffprobe='ffprobe';
                $ffmpegAvailable=false;
                $execEnabled=function_exists('exec')&&!in_array('exec',array_map('trim',explode(',',ini_get('disable_functions'))));
                if($execEnabled){
                    @exec("$ffmpeg -version 2>&1",$out,$rc);
                    if($rc===0){$ffmpegAvailable=true;}
                }
                if($ffmpegAvailable){
                    $thumbName=uniqid('thumb_',true).'.jpg';
                    $thumbDest=__DIR__.'/thumbnails/'.$thumbName;
                    $thumbCmd="$ffmpeg -y -i ".escapeshellarg($dest)." -ss 00:00:01 -vframes 1 -q:v 2 ".escapeshellarg($thumbDest)." 2>&1";
                    @exec($thumbCmd,$thumbOut,$thumbRc);
                    if($thumbRc===0&&file_exists($thumbDest)&&filesize($thumbDest)>0){
                        $thumbnail='thumbnails/'.$thumbName;
                    }
                    $durCmd="$ffprobe -v error -show_entries format=duration -of default=noprint_wrappers=1:nokey=1 ".escapeshellarg($dest)." 2>&1";
                    @exec($durCmd,$durOut,$durRc);
                    if($durRc===0&&!empty($durOut[0])){
                        $seconds=(float)trim($durOut[0]);
                        $duration=gmdate('i:s',(int)$seconds);
                        if($seconds>=3600){$duration=gmdate('H:i:s',(int)$seconds);}
                    }
                }
                if(!empty($_FILES['thumbnail']['tmp_name'])&&$_FILES['thumbnail']['error']===UPLOAD_ERR_OK){
                    $tname=uniqid('thumb_',true).'.jpg';
                    if(move_uploaded_file($_FILES['thumbnail']['tmp_name'],__DIR__.'/thumbnails/'.$tname)){
                        $thumbnail='thumbnails/'.$tname;
                    }
                }
                if($thumbnail===null){
                    $thumbnail='assets/site-assets/default.png';
                }
                $pdo->prepare("INSERT INTO videos(user_id,title,description,category,tags,file_path,thumbnail,duration)VALUES(?,?,?,?,?,?,?,?)")->execute([$userId,$title,$description,$category,$tags,'uploads/'.$name,$thumbnail,$duration]);
                $ok='Video uploaded successfully!';
            }else{
                $error='Failed to save uploaded file.';
            }
        }
    }
}
?>
<div id="homepage-main-content"><div id="dragdrop" style="overflow:hidden;clear:both;"><div class="feedmodule" id="feedmodule-REC"><div class="feedmodule-header-wrapper"><div class="feedmodule-header"><h2 class="feedmodule-title">Upload Video</h2></div></div><div class="feedmodule-body" id="REC-feedmodule-body"><div class="feedmodule-sm-wrapper" id="feed_top_videos-content"><?php if($error):?><div style="color:#900;padding:8px;"><?=h($error)?></div><?php endif;?><?php if($ok):?><div style="color:#080;padding:8px;"><?=h($ok)?></div><?php endif;?><form method="post" action="<?=BASE_URL?>upload.php" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>"><table class="column-table" cellspacing="0" cellpadding="0"><tbody><tr><td class="field line"><label>Title</label><br/><input class="text" name="title" style="width:300px;" required/></td></tr><tr><td class="field line"><label>Description</label><br/><textarea name="description" style="width:300px;height:80px;"></textarea></td></tr><tr><td class="field line"><label>Category</label><br/><select name="category" style="width:306px;"><option>Entertainment</option><option>Music</option><option>Howto</option><option>Sports</option><option>News</option><option>Gaming</option><option>People</option><option>Comedy</option><option>Film</option></select></td></tr><tr><td class="field line"><label>Tags (comma separated)</label><br/><input class="text" name="tags" style="width:300px;" placeholder="e.g. retro, php, 2009"/></td></tr><tr><td class="field line"><label>Video file</label><br/><input type="file" name="video_file" required/></td></tr><tr><td class="field line"><label>Thumbnail (optional)</label><br/><input type="file" name="thumbnail" accept="image/*"/></td></tr><tr><td><button class="yt-button yt-button-primary" type="submit"><span>Upload Video</span></button></td></tr></tbody></table></form></div></div></div></div></div>
<?php require_once __DIR__.'/includes/footer.php'; ?>
