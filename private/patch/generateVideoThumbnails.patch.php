<?php
/* #ISS5783 recreate mising thumbnails
 * Generate thumbnails of product videos
 *
 * for ALL IDs WITHOUT thumbnails:
 * php -q -f /home/dirind/www/devX/private/patch/generateVideoThumbnails.patch.php ne devX
 *
 * for testing IDs WITHOUT thumbnails: third argument as the ids (1234,1212)
 * php -q -f /home/dirind/www/devX/private/patch/generateVideoThumbnails.patch.php ne devX '1234,1212'
 *
 * @KCG
 */

if ((!isset($SITE_ID) || empty($SITE_ID)) && (!isset($SITE_NAME) || empty($SITE_NAME)) && $argv[1] && $argv[2]) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
}

$ids_test = FALSE;
if (isset($argv[3]) && !empty($argv[3])) {
	$ids_test = $argv[3];
}

$reset = FALSE;

include_once('/home/dirind/www/'.$SITE_NAME.'/scripts/CronEnvironnement.php');
include_once("/home/dirind/www/".$SITE_NAME."/restricted/traitementVideo.class.php");
include_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');

echo "The product videos thumbnails patch starts proccessing\n";

$MSG = ""; // keeps the video ids which thumbnails could not be generated

// selects all video products and checks if the thumbnail exists (hasThumbnail)
// generates the thumbnails for those videos without thumbnails
$query = "
	SELECT 	`id` AS videoId
	FROM 	`videoProduit`
	WHERE 	`statut` <> 0
    AND     `typeVideo` = 'corporate'
	";

switch( $ids_test ){
    case "dev" :
        $query .= " LIMIT 20";
    case "reset" :
        $reset = TRUE;
        break;
    case FALSE :
        break;
    default :
       $query .= " AND `id` IN ($ids_test) ";
       break;
}

$result = mysql_load_balanced_query($query);
if($result){
	while ($row = mysql_fetch_assoc($result)) {
        $hasThumbnail = FALSE;
		if (FALSE === $reset) {
            $hasThumbnail = hasThumbnail($row['videoId']);
        }

        if (FALSE === $hasThumbnail) {
			$video = new traitementVideo($row['videoId'], true);
			if (!$video->saveThumbnail()) {
				$ERR_MSG = $row['videoId'].".jpg\n";
			}
        }
	}
}

// debug messages and sending alert email
if($MSG != ""){
	echo $err_msg = "The following thumbnails could not be generated:\n".$ERR_MSG;
	echo "An alert email has sent!\n";
    mail_htmltxt("technical@".make_fin_url(), "Product Video Patch Not Generated", $err_msg, "From:generateVideoThumbnails-patch@".make_fin_url()."\r\n");
} else {
	echo "The product videos thumbnails patch has done successfully\n";
}

// checks if the thumbnail for a given video Id exists
function hasThumbnail($videoId){
	global $SITE_NAME, $SITE_ID;
	$filename = "/home/dirind/www/".$SITE_NAME."/video_".$SITE_ID."/video-thb/".$videoId.".jpg";
	if(file_exists($filename)){
		return true;
	}
	return false;
}
