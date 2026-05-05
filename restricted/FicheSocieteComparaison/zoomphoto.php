<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
	   "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?=strtolower($l)?>" lang="<?=strtolower($l)?>">
    <head>
        <title><?=$SITE_LABEL?></title>
    	<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>"/>
    </head>
    <body>
        <?php
        if(mb_strpos($img, 'L', 0, PROJECT_CHARSET)!==0){
            $src = LibUrl::getBackMainProductPictureUrl($img, 'g');
        }
        else{
           	$src = 'https://'.make_url_site($l,'img').'/images_'.$SITE_ID.'/logo-g/'.$img.'.gif?r='.rand(0,10000);
        }
        list($width,$height) = getimagesize($src);
        $mtop = - $height/2;
        $mleft = - $width/2;
        $style = 'height:'.$height.'px;width:'.$width.'px;position:absolute;top:50%;margin-top:'.$mtop.'px;left:50%;margin-left:'.$mleft.'px;';
        ?>
        <div>
            <img id="photo" src="<?=$src?>" style="<?=$style?>" alt="<?=$img?>"/>
        </div>
    </body>
</html>