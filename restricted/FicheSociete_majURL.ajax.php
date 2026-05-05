<?php
include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/Items/Announcer/ItemAnnouncer.class.php');
/*
 * Script AJAX: actualise une ligne de la table Annonceurs désignée par $_POST['s'] en affectant un URL et en mettant à jour la date qui lui est associée
 * @param $_POST['s'] int l'ID de l'annonceur (colonne RefFiche)
 * @param $_POST['key'] string le type d'URL à modifier (dt_urlsalon ou dt_urlnews)
 * @param $_POST['val'] string l'URL
 */
if( isset($_POST['s']) && isset($_POST['key']) && isset($_POST['val']) ) {

	$newURL = mysql_real_escape_string(stripslashes($_POST['val']));

	switch($_POST['key']) {
		case 'dt_urlsalon' :
			$typeLog = 'SALON';
			break;
		case 'dt_urlnews' :
			$typeLog = 'PUB';
			break;
		default:
			echo('Err 6811'); //paramètre non prévu
			die(0);
			break;
	}
	$myAnn = new ItemAnnouncer($_POST['s']);
	switch($_POST['key']) {
 		case 'dt_urlsalon':
			$myAnn->setExhibitionURL($newURL);
			$myAnn->setExhibitionURLDate();
 		break;
 		case 'dt_urlnews':
			$myAnn->setNewsURL($newURL);
			$myAnn->setNewsURLDate();
 		break;
 		default:
 			echo("Wrong type");
 	}
 	$myAnn->save();
    	if($newURL=='') {
    		$infoURL="URL supprimé";
    	}
    	else {
    		$infoURL=$newURL;
    	}
    	$feedback = logAction($_POST['s'], 'INTERNE', $typeLog, $_POST['s'], 'URL','Modification d\'URL: '.$infoURL);

    	if($feedback===false) {
    		echo('Err 77496: '.mysql_error());
    	}
    	else {
	    	echo('1');
    	}
}
else {
	echo('Err 1857'); //paramétrage incorrect
}

?>
