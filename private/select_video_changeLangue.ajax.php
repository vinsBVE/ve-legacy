<?php
include_once("/home/dirind/www/".$SITE_NAME."/restricted/traitementVideo.class.php");
//initialisation
$objVid = new traitementVideo($idVideo);
$idProduit = $objVid->idProduit;
//si le produit auquel appartient cette video possède déja une video dans la lagnue présentement demandée : on alerte
$idVideoExistante = traitementVideo::videoEnLangue($lg, $idProduit);
if ($idVideoExistante){
	echo "Ce produit possède déja une video en anglais ($idVideoExistante), veuillez supprimer cette video d'abord";
}
else{
	$objVid->langue = "$lg";
	$objVid->toBDD();
}

?>
