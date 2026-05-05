<?php
/*
CAT20080125 fonctions tirées de PasserelleBD_DI . php (en préparation de l'élimination de ce fichier)
*/

// Pour pouvoir utliser selection_site()
include_once('/home/dirind/www/' . $SITE_NAME . '/private/selectionSite.inc.php');

/**
* recupere les contenus du mail de type $mail
*/
function getMail($mail, $langue_choisie){
	global $SITE_LABEL;
	$sql = "SELECT  Nom as typeMail,
                    `Objet-".$langue_choisie."` as Objet,
                    `TexteHTM-".$langue_choisie."` as TexteHTM,
                    `pj1-".$langue_choisie."` as PJ1, `pj2-".$langue_choisie."` as PJ2 ,
                    `pj3-".$langue_choisie."` as PJ3 ,
                    `Avec AR` as AR,
                    SignTech
            FROM common.MessageMail
            WHERE Nom LIKE '".$mail."'
            LIMIT 1;";
    $r = mysql_load_balanced_query($sql);
    if($r)   $res = mysql_fetch_assoc($r);
    else     $res = array();
    return $res;
}


/**
* recupere la liste des parametres des mails
*/
function getParamMail($langue_choisie){
    global $SITE_LABEL, $SITE_ID;
    $sql = "
        SELECT 	Name as NomParam,
                `mail".mb_strtoupper($SITE_ID, PROJECT_CHARSET)."-".$langue_choisie."` as valeurParam,
				IF(INSTR(Name,'Intro'),1,0) as isIntro
        FROM common.MessageMailParametres
		ORDER BY isIntro DESC
    ";
    $r = mysql_load_balanced_query($sql);
    $tab_param = array();
    if($r) {
        while( $data = mysql_fetch_assoc($r) ) {
            $tab_param[$data["NomParam"]] = $data["valeurParam"];
        }
    }
    return $tab_param;
}


/**
* recupere des infos dans la table Annonceur (infos qu'on n'a pas en ligne
*/
function getContacts($s){
    global $SITE_LABEL;
    $sql = "
        Select NomSociete, ContactActif4 as contact4 , ContactActif5 as contact5 , ContactActif6 as contact6
        From " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
        Where RefFiche = '".$s."'
    ";
    $r = mysql_load_balanced_query($sql);
    if($r) return mysql_fetch_assoc($r);
    return array();
}

/**
* recupere la liste des infos de Facture
*/
function getDateFacture($s){
    global $SITE_LABEL;
    $sql = "
        SELECT F.DateDebAbon as DebutAbonnement , FM.DateButoir
        FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Facture F
        INNER JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".Facture_Multipaiement FM ON F.NumPF = FM.NumPF AND FM.NumEcheance
        WHERE F.RefFiche = '".$s."'
          AND F.NdeFacture=0
          AND F.NbProd=''
        ORDER BY F.DateFacture DESC;";
    $r = mysql_load_balanced_query($sql);
    $tab_facture = array();
    if($r) {
        while( $data = mysql_fetch_assoc($r) ) {
            $tab_facture[] = $data;
        }
    }
    return $tab_facture;
}


/**
* recupere la liste des infos Annonceurs
*/
function getAnnonceur($s){
    global $SITE_LABEL;
    $sql = "
        SELECT *
        FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
        WHERE RefFiche = '".$s."';";
    $r = mysql_load_balanced_query($sql);
    if($r) return mysql_fetch_assoc($r);
    return array();
}

/**
* Remplace dans le texte tous les mots clef du type §?(motClef)?§ avec le texte contenu dans l'enregistrement ayant pour Name (motClef)
* de la table MessageMailParametres.
*/
function remplaceMotClefMessageMailParametres($txt, $l){
	global $SITE_ID, $SITE_LABEL;
	return remplaceMotClef('`Name`', '`mail'.mb_strtoupper($SITE_ID, PROJECT_CHARSET).'-'.$l.'`', '`common`.`MessageMailParametres`', $txt, $l);
}

/**
*	Remplace dans $txt tous les motClef de la forme §?(motClef)?§ ayant une correspondance dans la table $table
*	$champsClef DOIT etre une clef primaire de la table
*	(prend le champs d'identifiant $champsClef, récupère la valeur du champs $champsVal correspondant, et remplace les
*	motClef contenus dans $txt avec cette derniere
*/
function remplaceMotClef($champsClef, $champsVal, $table, $txt){
	$sql = "SELECT ".$champsClef." as clef, ".$champsVal." as val FROM ".$table;
	$rep = mysql_load_balanced_query($sql);
	$tabRecherche  = array();
	$tabRemplacement = array();
	while(($lig=mysql_fetch_assoc($rep))!==false){
		$tabRecherche[] = '§?'.$lig['clef'].'?§';
		$tabRemplacement[] = $lig['val'];
	}
	$return = str_replace($tabRecherche, $tabRemplacement, $txt);
	return $return;
}

?>
