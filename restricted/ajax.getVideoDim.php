<?php
if(!$idVideo) die('-1');

$sql = "
SELECT widthVO, heightVO 
FROM videoProduit 
WHERE id = ".$idVideo;
$res = mysql_load_balanced_query($sql);
if ($res){
	include_once("/home/dirind/www/".$SITE_NAME."/restricted/traitementVideo.class.php");
	$lig = mysql_fetch_assoc($res);
	if($lig['widthVO']!='' && $lig['heightVO']!=''){
		$dim = traitementVideo::getDimEncadrement($lig['widthVO'], $lig['heightVO'], 480, 360);
		echo $dim['w'].'x'.$dim['h'];
		//echo $lig['widthVO'].'x'.$lig['heightVO'];
	}
	else{
		echo -1;
	}
}
else{
	echo -1;
}
?>