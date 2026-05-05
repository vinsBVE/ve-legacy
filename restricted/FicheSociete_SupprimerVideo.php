<?php
/**
*	Suppression de la video $id
*/
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
if( !has_right($s,$w,5) ) {
	header("Location: /");
	die("");
}
if($id){
	?>
	<link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css">
	Suppression de la video <?=$id?> en cours...<br>
	<?php
        $log_profil=($profil=='CLIENT'?'CLIENT':'INTERNE');
	include("/home/dirind/www/".$SITE_NAME."/restricted/traitementVideo.class.php");
	$vidSupp = new traitementVideo($id);
	$p = $vidSupp->idProduit;
	$lgVideo = $vidSupp->langue;
	$vidSupp->supprimer($log_profil);
	echo "Suppression effectuée";

    if( $vidSupp->typeVideo == 'corporate') {
    	$logMessage= 'corporate de la société ';
    	$suffixeIdElementActualise= 'video_corporate_'.$lgVideo;
    }
    else {
    	$logMessage= 'du produit ';
    	$suffixeIdElementActualise= 'video_'.$p.'_'.$lgVideo;
    }
}
?>
<script>

	if(window.opener){
		urlOpener = window.opener.document.location.toString();
		//si la popUp a été appellée par la fiche société
		idx = urlOpener.indexOf("FicheSociete.php");
		if (idx!=-1) {
			//Méthode bourrine mais qui fonctionne (à par qu'on perd le positionnement dans la page)
			//window.opener.document.location.reload();
		// ou
			//méthode subtile, mais il faut redéfinir le onclick...
			//(pour ne pas appeller le lecteur video mais la popup de modification. c'est à faire. )
			//en droit = on et stag et commercial:


			// On redefinit le onClick de l'appelant pour qu'il ne s'ouvre plus sur une video qui a été supprimée
			//onClickString= function () { lectureVideo('-1', '<?=$p;?>', '<?=$lgVideo;?>', '<?=$vidSupp->typeVideo;?>' ); };

			if (window.opener.document.getElementById('img_<?=$suffixeIdElementActualise;?>')){
				// Droit=ON : on modifie l'url de l'image
				elt = window.opener.document.getElementById('img_<?=$suffixeIdElementActualise;?>');
				elt.src='../images_<?=$SITE_ID?>/2ai/video-no.gif';
				// On appelle la fonction qui va modifier le onclic de l'image pour qu'il ouvre la popup de nouvelle video
				window.opener.lectureVideoRAZ( elt.id, '<?=$p;?>','<?=$lgVideo;?>','<?=$vidSupp->typeVideo;?>');

			}
			//en droit client
			else{
				// Droit Client + Commercial + Stagiaire : on redéfinit la couleur de fond du bouton
				elt = window.opener.document.getElementById('<?=$suffixeIdElementActualise;?>');
				elt.style.color = '#0000FF';
				elt.style.background = '#FFFFFF';
				// On appelle la fonction qui va modifier le onclic du bouton pour qu'il ouvre la popup de nouvelle video
				window.opener.lectureVideoRAZ( elt.id, '<?=$p;?>','<?=$lgVideo;?>','<?=$vidSupp->typeVideo;?>');
			}


		}
		if (document.getElementById('lecteurVideo_idVideo')){
			document.getElementById('lecteurVideo_idVideo').value = '-1';
		}
	}
	window.close();
</script>
