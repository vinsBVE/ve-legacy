<?php
if ($idVideo=='') die("$idVideo vide");

include_once("/home/dirind/www/".$SITE_NAME."/restricted/traitementVideo.class.php");
$video = new traitementVideo($idVideo);
$video->remplaceFlvParVo();
echo "$idVideo ";
echo $video->statut;
$video->setStatut('1');
echo $video->statut;
?>