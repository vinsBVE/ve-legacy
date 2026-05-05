<?php

if (!$SITE_ID) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	$id = $argv[3];
	$ext = $argv[4];
	$modif = $argv[5];
	$html = 0;
} else {
	$html = 1;
}

if (!$ext) {
	$ext = "jpg";
}

if ($modif != '') {
    $modif = 'Modification';
}

include_once "/home/dirind/www/www/private/DiPoPImageNe.class.php";
$src_dep = "/home/dirind/www/" . $SITE_NAME . "/images_" . $SITE_ID . "/logo-vo/L" . $id . $modif . "." . $ext;

//creation des images photo
$img = new DiPoPImageNe($src_dep);
$img->save_images_societe($id, $modif);

if ($html) {
?>
    <script language="JavaScript">window.close();</script>
<?php
}
?>