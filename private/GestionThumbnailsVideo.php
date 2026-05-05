<?php
/** ---------------------------------------------------------------------------
 * @filesource : GestionThumbnailsVideos.php
 * Type        : Fichier source PHP
 * Ticket      : #2545
 * Sujet       : Gérer les thumbnails des vidéos pour le référencement.
 * Plateforme  : Toutes
 *
 * @author     : Camille ATTIA
 * @version    :
 * @since      : 02.09.2008
 * Modifié     : --.--.----
 *
 * ----------------------------------------------------------------------------
 * @uses
 *    - Le script est appelé depuis la page d'administration des vidéos en
 *      cliquant sur le lien "=> Voir le thumbnail" mais peut-être appelé
 *      également en saisissant son URL. Ce dernier appel est à utiliser pour
 *      générer automatiquement tous les thumbnails des vidéos.
 *
 *    - http://www.directindustry.com/private/GestionThumbnailsVideo.php
 *      -> !!! RIEN FAIRE !!!
 *
 *    - http://www.directindustry.com/private/GestionThumbnailsVideo.php?action=generer
 *         ou
 *      php -q -f /home/dirind/www/private/GestionThumbnailsVideo.php di www generer
 *      -> Générer automatiquement tous les thumbnails des vidéos à partir
 *         de leurs identifiants respectifs extraits de la base de données.
 *
 *    - http://www.directindustry.com/private/GestionThumbnailsVideo.php?action=voir&identifiantThumbnail=x
 *      -> Voir un thumbnail pour une vidéo à partir de son identifiant.
 *
 *    - http://www.directindustry.com/private/GestionThumbnailsVideo.php?action=regenerer&identifiantThumbnail=x&positionThumbnail=HH:MM:SS
 *         ou
 *      php -q -f /home/dirind/www/private/GestionThumbnailsVideo.php di www regenerer x HH:MM:SS
 *      -> Regénérer un thumbnail pour une vidéo à partir de son identifiant et
 *         de la position voulue du thumbnail dans la vidéo.
 *
 * ----------------------------------------------------------------------------
 */



// Vérifier le contexte d'exécution.
if (!isset($SITE_ID)) {

	// Initialiser l'identifiant du site.
	$SITE_ID   = $argv[1];
	// Initialiser le nom du site.
	$SITE_NAME = $argv[2];

	// Inclure.
	include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";

} // if



// Inclure.
include_once("/home/dirind/www/".$SITE_NAME."/restricted/traitementVideo.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");



function traitementVideo_saveThumbnail($idThb, $posThb, $verbose=false) {

	// Initialiser le traitement de la vidéo.
	$traitementVideo = new traitementVideo($idThb, true);

	// Générer le thumbnail de la vidéo et retourner le résultat.
	return($traitementVideo->saveThumbnail($posThb, $verbose));

} // function



?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
	<head>
		<!--<link href="./img/favicon.ico" rel="SHORTCUT ICON">-->
		<link href="/private/admin.css.php" rel="stylesheet" type="text/css"/>
		<meta http-equiv="Content-type" content="text/html;charset=<?=PROJECT_CHARSET?>"/>
		<meta name="author" content="Camille ATTIA"/>
		<meta name="audience" content="all"/>
		<meta name="content-language" content="fr"/>
		<meta name="copyright" content=""/>
		<meta name="date" content=""/>
		<meta name="description" content=""/>
		<meta name="expires" content=""/>
		<meta name="generator" content="PHPEclipse"/>
		<meta name="keywords" content=""/>
		<meta name="page-topic" content=""/>
		<meta name="page-type" content=""/>
		<meta name="publisher" content="Camille Attia"/>
		<meta name="revisit-after" content=""/>
		<meta name="robots" content=""/>
		<script type="text/javascript">

			function validerPositionThumbnail() {

				// Vérifier la valeur de la position du thumbnail.
				if (document.getElementById('positionThumbnail').value == "HH:MM:SS") {

					// Initialiser la valeur de la position du thumbnail.
					document.getElementById('positionThumbnail').value = "00:10:00";

				} // if

				return(true);

			} // function

		</script>
		<title>Gestion des Thumbnails des vidéos</title>
	</head>
	<body bgcolor="<?php echo $SITE_BGCOLOR; ?>">
		<br/>
		<center>
			<table border="0" cellpadding="3" cellspacing="0" class="admintable">
<?

// Obtenir le paramètre.
$action = (isset($_GET["action"])) ? ($_GET["action"]) : ($argv[3]);

// Vérifier le paramètre.
switch ($action) {

	// ------------------------------------------------------------------------
	// GENERER LES THUMBNAILS
	case "generer" :

		// Initialiser la valeur de sortie du script.
		$bool_sortie   = true;

		// Initialiser le nombre de thumbnails.
		$int_nbThumbnails    = 0;
		// Initialiser le nombre maximum de thumbnails.
		$int_nbMaxThumbnails = 0;

		// Initialiser la requète SQL.
		$str_requeteSQL =
		"SELECT `ID`".
		"  FROM `videoProduit`".
		" WHERE `videoProduit`.`statut` <> 0";

		// Executer la requète SQL.
		$ressourceSQL = mysql_load_balanced_query($str_requeteSQL);

		// Traiter le résultat de la requète SQL.
		while ($tab_resultatsSQL = mysql_fetch_row($ressourceSQL)) {

			// Incrémenter le nombre maximum de thumbnails.
			$int_nbMaxThumbnails++;

			echo "			<tr>\n";
			echo "				<td align=\"left\">\n";

			// Générer le thumbnail de la vidéo.
			if (traitementVideo_saveThumbnail($tab_resultatsSQL[0], "00:00:10.00", true)) {

				// Incrémenter le nombre de thumbnails.
				$int_nbThumbnails++;

			} // if

			// Vider le buffer.
			flush();

			echo "				</td>\n";
			echo "			</tr>\n";

		} // while

		echo "			<tr>\n";
		echo "				<td>\n";
		echo "					<font color=\"#CC0000\">".$int_nbThumbnails."</font><b>/</b>".$int_nbMaxThumbnails." générés<br/>\n";
		echo "				</td>\n";
		echo "			</tr>\n";

		break;

	// ------------------------------------------------------------------------
	// VOIR LE THUMBNAIL || RE-GENERER LE THUMBNAIL
	case "voir" : case "regenerer" :

		// Obtenir l'identifiant du thumbnail.
		$identifiantThumbnail = (isset($_GET["identifiantThumbnail"])) ? ($_GET["identifiantThumbnail"]) : ($argv[4]);

		echo "			<tr>\n";
		echo "				<th colspan=\"2\">\n";
		echo "					Gestion du thumbnail ".$identifiantThumbnail."\n";
		echo "				</th>\n";
		echo "			</tr>\n";

		// Vérifier le paramètre.
		if ($action == "regenerer") {

			echo "			<tr>\n";
			echo "				<td colspan=\"2\">\n";
			echo "					<font color=\"";

			// Obtenir le paramètre.
			$positionThumbnail = (isset($_GET["positionThumbnail"])) ? ($_GET["positionThumbnail"]) : ($argv[5]);

			// Générer le thumbnail de la vidéo.
			if (traitementVideo_saveThumbnail($identifiantThumbnail, $positionThumbnail.".00", false)) {

				echo "#00CC00\"><b>Génération réussie !!!";

			} else {

				echo "#CC0000\"><b>Génération échouée !!!";

			} // if

			echo "					</b></font>\n";
			echo "				</td>\n";
			echo "			</tr>\n";

		} // if

		// Initialiser le chemin du thumbnail.
		$srcThumbnail = "https://".make_url_site("Fr", "img")."/video_".$SITE_ID."/video-thb/".$identifiantThumbnail.".jpg";
		//$srcThumbnail = "http://devf.www.directindustry.com/video_di/video-thb/".$identifiantThumbnail.".jpg";

		echo "			<tr>\n";
		echo "				<td>\n";

		// Vérifier l'existence du Thumbnail.
		if (file($srcThumbnail)) {

			echo "					<img alt=\"Thumbnail ".$identifiantThumbnail."\" height=\"160\" src=\"".$srcThumbnail."\" width=\"160\"/>\n";

		} else {

			echo "Pas de thumbnail<br/>\ndisponible !\n";

		} // if

		echo "				</td>\n";
		echo "				<td width=\"166\">\n";
		echo "					Le thumbnail ci-contre a été généré, à la 10ème seconde de la vidéo, par le traitement automatique des vidéos.<br/><br/>\n";
		echo "					Pour en re-générer un manuellement avec un repère précis dans la vidéo, il suffit de renseigner le formulaire ci-dessous.<br/><br/>\n";
		echo "				</td>\n";
		echo "			</tr>\n";
		echo "			<tr>\n";
		echo "				<td colspan=\"2\">\n";
		echo "					<form action=\"https://".make_url_site("Fr", "www")."/private/GestionThumbnailsVideo.php\" method=\"get\" onSubmit=\"javascript:return validerPositionThumbnail(); return false;\">\n";
		echo "						<input id=\"action\" name=\"action\" type=\"hidden\" value=\"regenerer\"/><br/>\n";
		echo "						<input id=\"identifiantThumbnail\" name=\"identifiantThumbnail\" type=\"hidden\" value=\"".$identifiantThumbnail."\"/><br/>\n";
		echo "						Temps de capture du thumbnail : <input id=\"positionThumbnail\" maxlength=\"9\" name=\"positionThumbnail\" onClick=\"javascript:this.value='';\" size=\"10\" type=\"text\" value=\"HH:MM:SS\"/><br/><br/>\n";
		echo "						<input id=\"submitThumbnail\" name=\"submitThumbnail\" type=\"submit\" value=\"Générer le thumbnail\"/><br/>\n";
		echo "					</form>\n";
		echo "				</td>\n";
		echo "			</tr>\n";
		echo "			<tr>\n";
		echo "				<td colspan=\"2\">\n";
		echo "					<input id=\"fermerPage\" name=\"fermerPage\" onClick=\"javascript:window.close();\" type=\"button\" value=\"Fermer la fenêtre\"/>\n";
		echo "				</td>\n";
		echo "			</tr>\n";

		break;

	// ------------------------------------------------------------------------
	// DEFAUT
	default :

		echo "			<tr>\n";
		echo "				<th>\n";
		echo "					Gestion des thumbnails\n";
		echo "				</th>\n";
		echo "			</tr>\n";
		echo "			<tr>\n";
		echo "				<td>\n";
		echo "					<font color=\"#CC0000\"><b>Paramètres manquants !!!</b></font>\n";
		echo "				</td>\n";
		echo "			</tr>\n";
		echo "			<tr>\n";
		echo "				<td>\n";
		echo "					<input id=\"fermerPage\" name=\"fermerPage\" onClick=\"javascript:window.close();\" type=\"button\" value=\"Fermer la fenêtre\"/>\n";
		echo "				</td>\n";
		echo "			</tr>\n";

		break;

} // switch

?>			</table>
		</center>
	</body>
</html>
