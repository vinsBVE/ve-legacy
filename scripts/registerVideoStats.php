<?php
/**
 * Fichier appellé en ajax depuis le stand d'une société lorsqu'on clique sur une video
 * (depuis la fonction javascript lectureVideoSitePublique() ou lectureVideoSimple() dans le
 * fichier lecteurVideo.class.php
 */

// C'est du json qu'on retourne au browser
header('Content-Type: application/json');

// Initialisation de l'objet résultat
$resultObject = new StdClass();
$resultObject->result = false;
$resultObject->error = 'Aucune données reconnues dans l\'appel au script';

include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibTableVisite.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibVisiteur.php");

// Vérification des données recues et traitement
if (isset($_POST['videoInfo'])) {
    $videoInfo = json_decode(stripslashes($_POST['videoInfo']));
	if ($videoInfo and ($videoInfo instanceof StdClass)){
	    // Vérification des données.
	    $resultObject->error = '';
	    if (!$videoInfo->idVideo) {
	    	$paramsOk = false;
	    	$resultObject->error .= 'Pas d\'identifiant vidéo' . "\n";
	    }
	    if (!$videoInfo->idVisit) {
	    	$paramsOk = false;
	    	$resultObject->error .= 'Pas d\'identifiant de visite' . "\n";
	    }
	    if (!$videoInfo->tableIndex) {
	    	$paramsOk = false;
	    	$resultObject->error .= 'Pas d\'index de table visite';
	    }

	    // Si on a enregistré aucune erreur on continue.
	    if (empty($resultObject->error)) {
            $urlVideo = make_url_site('En', 'video') . '/video_' . $SITE_ID;
            $urlVideo .= '/video-flv/' . addslashes($videoInfo->idVideo) . '.flv';
            // Index de la table visite.
            $tableIndex = addslashes($videoInfo->tableIndex);
            $nomTableVisite = LibTableVisite::getNomTableVisite($videoInfo->tableIndex,$SITE_ID);
            // Identifiant de la visite.
            $idVisit = addslashes($videoInfo->idVisit);

            // Requête de mise à jour de la visite pour enregister le passage sur la video.
            if(!LibVisiteur::isInternalVisitor()){
            	$updateStatQuery = "
	        						UPDATE
	           								".$nomTableVisite."
	        						SET
	           								VideoVue = CONCAT_WS(
	               													\"\\n\",
    	           													IF(VideoVue='', NULL, VideoVue),
	               													'" . $urlVideo . "'
	           											)
	        						WHERE
	           								ID = '" . $idVisit . "'";
            	$resultUpdate = mysql_load_balanced_query($updateStatQuery);

            	// Vérification du résultat de la requête.
            	if ($resultUpdate) {
            		$resultObject->result = true;
            	}
            	else {
                	$resultObject->error = 'Erreur SQL pour la mise à jour des stats' . "\n";
                	$resultObject->error .= 'Requête: ' . $updateStatQuery . "\n";
                	$resultObject->error .= 'Erreur mysql: ' . mysql_error();
            	}
            }
	    }
	}
}

// retour du résultat
echo json_encode($resultObject);
?>
