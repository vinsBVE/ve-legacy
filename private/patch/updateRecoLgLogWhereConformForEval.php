<?php
/*************************************************************************************
 * updateRecoLgLogWhereConformForEval
 * 
 * Auteur		: Hervé BERAUD
 * Date			: 21/12/2011
 * 
 * Description	:
 * 		Script à usage unique permettant la mise à jour du champ RecoLgLog
 * 		de la table PDF quant celui ci n'est pas conforme en terme de syntaxe
 * 		pour être utilisé dans un eval.
 * 		Problème corrigé en parallèle lors de la génération des PDF.
 * 
 * Paramêtres	:
 * 		1 = site id (ae | di | ne | me)
 * 		2 = site name (devve | www)
 * 
 * Utilisation	: 
 * 		/usr/bin/php -f updateRecoLgLogWhereConformForEval.php <site id> <site name>
 *************************************************************************************/
/*************************************************************************************
 * Définir les fonctions
 *************************************************************************************/
/**
 * getPdfNotValide
 * Récupérer la liste des PDF non valides, 
 * ainsi que la chaine de caractère à rectifier
 * @return array
 */
function getPdfNotValide()
{
    // Définir la base de la requete
    $requete = "
    	SELECT 
    		ID, 
    		RecoLgLog
    	FROM
    		PDF
    	WHERE
    		RecoLgLog REGEXP \"'[A-Za-z]{2}'\"
    ";
    
    $tabResult = array();
    $execQuery = mysql_load_balanced_query($requete);
    // Mettre en forme les données récupérés
    while($row = mysql_fetch_assoc($execQuery)) {
        array_push(
            $tabResult,
            array($row["ID"] => $row["RecoLgLog"])
        );
    }
    return $tabResult;
}

/**
 * setValideFormat
 * Formater correctement la chaine posant problèmes
 * @param string $chaine
 * @return string
 */
function setValideFormat($chaine)
{
    foreach(Application::getAllLanguage() as $langue) {
	    if(preg_match("/'" . $langue . "'/", $chaine)) {
	        $chaine = preg_replace(
	        	"/'" . $langue . "'/", 
	        	"\'" . $langue . "\'", 
	            $chaine
	        );
	    }
	}
	return serialize($chaine);
}

/**
 * updatePdfNotValide
 * Mettre à jour les PDF mal formaté
 * @param array $resultats
 */
function updatePdfNotValide($resultats)
{
    foreach($resultats as $pdf) {
        foreach($pdf as $key => $value) {
            $requete = "
            	UPDATE 
            		PDF 
            	SET 
            		RecoLgLog=\"" . setValideFormat($value) . "\" 
            	WHERE
            		ID = " . $key;
            echo $requete;
            mysql_load_balanced_query($requete);
        }
    }
}
/*************************************************************************************
 * Main
 *************************************************************************************/
// Controler la présence de tous les arguments
if(!isset($argv[1]) || !isset($argv[2])) {
    echo "Usage : /usr/bin/php -f updateRecoLgLogWhereConformForEval.php (di|ae|ne|me) (www|devve)\n\n";
    return 1;
}

// Permettre l'utilisation via un script parallèle
if (!isset($SITE_ID) && !isset($SITE_NAME)) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
}
// Inclure l'environnement d'execution des crons
include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";

// Récupérer les PDF non valides
$result = getPdfNotValide();
// Mettre à jour les PDF non valides
updatePdfNotValide($result);
return 0;
?>
