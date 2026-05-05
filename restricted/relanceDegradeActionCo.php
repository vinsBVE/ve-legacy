<?php
/**
 * Script chargé d'inscrire une ligne dans la table "Action co" de la base  DirectIndustryDonnees
 * quand un annonceur degradé click sur le liens "  RENSEIGNEZ-VOUS ici   sur le détail de nos services et les conditions dabonnement !"
 * vers about-_2.html depuis le bloc d'info degradé idDico 503
 * @param $s int contains the society's ID
 * @param $source string contains the source's URL or name if it is an email
 * 
 * la ligne ecrite dans cette table comporte :
 * Titre = Demande d'information de la part d'un Dégradé
 * DateActionCo = Date du jour
 * IdentifCom = AssoCom de la fiche)
 * Validation = 0
 */
$log = new GestionLog();
$log->init('relandeDegradeActionCo.txt', 'Daily', 'a' );
ob_start();
include_once("/home/dirind/www/".$SITE_NAME."/scripts/ObjetGlobal.php");
echo(date("Y-m-d H:i:s")." - src= ".$source." - ");
$name = "";
if( isset($_GET['contactgender']) && isset($_GET['contactname']) ){
	$name = $_GET['contactgender']." ".$_GET['contactname'];
}
if($mailingOrigin) {
	$titre = "'Demande d\'information suite à mailing ".((!empty($name))?'('.$name.')':'')."'";	
}
else {
	$titre = "'Demande d\'information de la part d\'un dégradé ".((!empty($name))?'('.$name.')':'')."'";	
}
$dateActionCo = "'".date("Y-m-d")." 00:00:00'";
$Comentaires = "' Cette demande a été faite depuis la source: ".addslashes($source)."'";
echo($Comentaires);
// vérifier qu'il n'y a pas une ligne déjà crée dans "Action co"
$sql = "
    SELECT * 
    FROM `Action co` 
    WHERE RefFiche = $s 
    AND Validation = 0 
    AND Titre = $titre 
    AND DateActionCo = $dateActionCo;
    ";
$res = mysql_load_balanced_query($sql);
if($res && mysql_num_rows($res) > 0) {
    // Il y a déjà une ligne ecrite dans action co.
    echo("existe deja\n");
} 
else {
	// Recup de l'AssoCom de la fiche
	$sql = "
	    SELECT AssoCom 
	    FROM Societe 
	    WHERE ID = $s;
	";
	$res = mysql_load_balanced_query($sql);
	if ( $res && mysql_num_rows($res) > 0) {
	    $obj = mysql_fetch_object($res);
	    $AssoCom = $obj->AssoCom;
	    // Insertion de la ligne dans "Action co"
	    $sql = "
	        INSERT INTO `Action co` 
	        (RefFiche, Comentaires, Titre, DateActionCo, IdentifCom, Validation) 
	        VALUES ($s, $Comentaires, $titre, $dateActionCo, '$AssoCom', 0 );
	    ";
	    $res = mysql_load_balanced_query($sql);
	    if( $res ) {
	        echo("reussi\n");
	    }
	    else {
            echo("echec\n");
	    }
	}
	else{
	     echo("pas d'assocom\n");
	}
}
$log->write(ob_get_clean());
?>
