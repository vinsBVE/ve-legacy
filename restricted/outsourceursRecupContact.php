<?php

/*
 * This interface enables outsourcers to obtain marketing contacts from annoncers.
 * Fichiers associés:
 * outsourceursRecupContact.css les styles de cette interface
 * outsourceursRecupContact.class.php la classe frontière de cette interface
 *
 *
 */

include_once(Application::getPathBeginning().'/restricted/restricted_auth.fun.php');
include_once(Application::getPathBeginning()."/restricted/outsourceursRecupContact.class.php");
include_once(Application::getPathBeginning()."/restricted/Items/Announcer/ItemAnnouncerOutsourcersCollection.class.php");
include_once(Application::getPathBeginning()."/scripts/cookies.fun.php");

//La frontière gère l'affichage et/ou les entrées
$frontier = new outsourceursRecupContact();

//On met à 0 tous les champs qu'on veut compter
$countNotEmptyDataTab = array();
$countNotEmptyDataTab['RefFiche']=0;
$countNotEmptyDataTab['MrMme4']=0;
$countNotEmptyDataTab['Prenom4']=0;
$countNotEmptyDataTab['Nom4']=0;
$countNotEmptyDataTab['Fontion4']=0;
$countNotEmptyDataTab['Email']=0;
$countNotEmptyDataTab['Telephone4']=0;
$countNotEmptyDataTab['TelPortable']=0;
$countNotEmptyDataTab['TelephoneStandard']=0;
$countNotEmptyDataTab['Fax4']=0;
$countNotEmptyDataTab['EmailGeneral']=0;
$countNotEmptyDataTab['StatutsDappel']=0;
$countNotEmptyDataTab['dossier']=0;
$totalResults=0;
//On charge les annonceurs que l'on va afficher
$otherData=array(); //On ne charge pas que des objets Annonceurs, malheureusement. Ce tableau est là pour contenir les autres

//Init de la classe métier
$listeAnnonceurs = new ItemAnnouncerOutsourcersCollection();
$listeAnnonceurs->loadTabForOutsourceursRecupContact(getOrderBySql(),$countNotEmptyDataTab,$otherData,$totalResults);

$myTitle="Outsourceurs: récupération des contacts (".$countNotEmptyDataTab['RefFiche']."/".$totalResults.")";
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
        "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="<?=$l?>" xml:lang="<?=$l?>">
<head>
    <title><?php echo($myTitle);?></title>
    <meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>"/>
    <link href="outsourceursRecupContact.css" rel="stylesheet" type="text/css"/>
    <script type="text/javascript" src="XmlHttpGen.js"></script>
    <script type="text/javascript" src="outsourceursRecupContact.js"></script>
    <script type="text/javascript" src="/restricted/positionFixed.js"></script>
    <script type="text/javascript" src="/scripts/win_utils.js" /></script>

</head>
<body>
<?php
	// On l'appelle après body à cause du carré rouge de login
	@authenticate_ve_user();
    //on force l'affichage du wiki
    $NoteDebug->AffWiki = true;
    echo $NoteDebug->Wiki('interface_OutsourceursRecupContact');

?>
    <div style="position: absolute">
        <select name="site_selector" onchange="document.location.href=this.options[this.selectedIndex].value;">
<?php
    $siteLabelArr = array("di" => "DirectIndustry","ne" => "NauticExpo","ae" => "ArchiExpo","me" => "MedicalExpo","ag" => "AgriExpo","ar" => "AeroExpo");
    $saveSITE_LABEL = $SITE_LABEL;
    foreach($siteLabelArr as $siteId => $myLabel) {
    	$SITE_LABEL = $myLabel;
    	$siteName = 'www';
    	echo('<option value="https://'.$siteName.'.'.make_fin_url(Application::getLanguage(), $siteId).'/restricted/outsourceursRecupContact.php" ');
    	if($myLabel==$saveSITE_LABEL) {
    		echo('selected="selected"');
    	}
    	echo(' >'.$myLabel."</option>");
    }
    $SITE_LABEL = $saveSITE_LABEL;
?>
        </select>
    </div>
    <div style="text-align:center;"><span style="font-size:16pt;font-weight:bold;"><?php echo($myTitle);?></span></div>
    <br/>
<div id="mobileHeader">
<table class="tabListe tabWidth" cellspacing="1" align="center">
<?php
    echo($frontier->getHtml_ColGroup());
    echo($frontier->getHtml_TableHead($countNotEmptyDataTab));
?>
</table>
</div>
<script type="text/javascript">
        // <![CDATA[
            <?php if(isset($_GET['scrollLeft'])) {
                echo("document.documentElement.scrollLeft=".$_GET['scrollLeft'].";");
            }
            ?>

        // ]]>
</script>

<div style="height: 70px;"> <?php //Espace vide pour laisser la place a l'entete de la table ?>
&nbsp;
</div>

<table class="tabListe tabWidth" id="myBigTable" cellspacing="1" align="center">

<?php
    echo($frontier->getHtml_ColGroup());

    foreach($listeAnnonceurs->getItems() as $myAnnoncer) {

    	echo($frontier->getHtml_TableLine($myAnnoncer,$otherData[$myAnnoncer->getAnnouncerID()]));
    }

?>


</table>
<div id="stopScroll">&nbsp;</div>

<script type="text/javascript">

        // <![CDATA[
            start_resteDansEcran("mobileHeader", "vertical", 0, 50, "myBigTable");

        // ]]>

</script>

</body>
</html>

<?php
	function getOrderBySql() {
		if(isset($_GET["orderBy"])) {
			switch($_GET["orderBy"]) {
				case "nom_societe_desc": $orderBySql = "NomSociete DESC"; break;
				case "nom_societe_asc": $orderBySql = "NomSociete ASC"; break;
				case "prenom_desc": $orderBySql = "Prenom4 DESC"; break;
				case "prenom_asc": $orderBySql = "Prenom4 ASC"; break;
				case "nom_desc": $orderBySql = "Nom4 DESC"; break;
				case "nom_asc": $orderBySql = "Nom4 ASC"; break;
				case "fonction_desc": $orderBySql = "Fontion4 DESC"; break;
				case "fonction_asc": $orderBySql = "Fontion4 ASC"; break;
				case "date_confirm_desc": $orderBySql = "ConfirResCom DESC"; break;
				case "date_confirm_asc": $orderBySql = "ConfirResCom ASC"; break;
				case "email_perso_desc": $orderBySql = "Email DESC"; break;
				case "email_perso_asc": $orderBySql = "Email ASC"; break;
				case "tel_resp_desc": $orderBySql = "Telephone4 DESC"; break;
				case "tel_resp_asc": $orderBySql = "Telephone4 ASC"; break;
				case "portable_desc": $orderBySql = "TelPortable DESC"; break;
				case "portable_asc": $orderBySql = "TelPortable ASC"; break;
				case "tel_gen_desc": $orderBySql = "TelephoneStandard DESC"; break;
				case "tel_gen_asc": $orderBySql = "TelephoneStandard ASC"; break;
				case "fax_gen_desc": $orderBySql = "Fax4 DESC"; break;
				case "fax_gen_asc": $orderBySql = "Fax4 ASC"; break;
				case "email_soc_desc": $orderBySql = "EmailGeneral DESC"; break;
				case "email_soc_asc": $orderBySql = "EmailGeneral ASC"; break;
				case "pays_desc": $orderBySql = "C.C_Fr DESC"; break;
				case "pays_asc": $orderBySql = "C.C_Fr ASC"; break;
				case "tz_desc": $orderBySql = "A.TZ DESC"; break;
				case "tz_asc": $orderBySql = "A.TZ ASC"; break;
				case "lg_desc": $orderBySql = "A.Language DESC"; break;
				case "lg_asc": $orderBySql = "A.Language ASC"; break;
				case "commercial_desc": $orderBySql = "A.AssoComFr DESC"; break;
				case "commercial_asc": $orderBySql = "A.AssoComFr ASC"; break;
				case "cat_prod_desc": $orderBySql = "A.CatDef DESC"; break;
				case "cat_prod_asc": $orderBySql = "A.CatDef ASC"; break;
		        case "statutsdappel_desc": $orderBySql = "A.StatutsDappel DESC"; break;
		        case "statutsdappel_asc": $orderBySql = "A.StatutsDappel ASC"; break;
		        case "dossier_desc": $orderBySql = "A.dossier DESC"; break;
		        case "dossier_asc": $orderBySql = "A.dossier ASC"; break;

				default: $orderBySql = "AssoComFr, NomSociete "; break;
			}
		} else {
			$orderBySql = "needsVerifContact ASC, AssoComFr, NomSociete ";
		}
		return($orderBySql);
	}
?>
