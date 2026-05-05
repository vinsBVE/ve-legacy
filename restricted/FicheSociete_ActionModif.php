<?php
/**
 * @addtotheme FicheSociete
 * Popup des modifs faites par client ?? - stagiaire sur une fiche societe pour saisies des données dans la table correspondante sous Access (Marseille)
 * Appelle le script de passerelle entre serveurs di et serveur MSSQL de marseille
 *
 * @param : $s = id de la societe
 *
 */
include(Application::getPathBeginning() . '/scripts/ObjetGlobal.php');
include_once(Application::getPathBeginning() . '/restricted/FSProperty.php');
include_once(Application::getPathBeginning() . '/restricted/AbstractFicheSociete.class.php');
include_once(Application::getPathBeginning() . '/private/statutcom.inc.php');
include_once(Application::getPathBeginning() . '/restricted/waitSearch.class.php');
include_once(Application::getPathBeginning() . '/restricted/helpZone/helpZoneAffichage.class.php');
include_once(Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementCompany.class.php');


// TRACE
include_once(Application::getPathBeginning() . '/restricted/traceComparaison.php');


$waitSearch = new waitSearch();

// initialisation des variables
$s = $_REQUEST["s"];
$w = $_REQUEST['w'];


_traceComparaisonMessage( Application::getSiteId(),
    $s,
    "FicheSociete_ActionModif - FicheSociete_ActionModif : Demarrage ACTIONMODIF");

$no_date = true;
if(isset($_REQUEST['no_date'])) $no_date = ($_REQUEST['no_date'] == '1');
elseif(isset($_REQUEST['majDate'])) $no_date = $_REQUEST['majDate'] == '0';
elseif(isset($_REQUEST['validerDate'])) $no_date = $_REQUEST['validerDate'] == '0';

$droit = $_REQUEST['droit'];
$droitChk = $_REQUEST['droitChk'];
if ( empty($s) || empty($w) || empty($droit) ) {
    die("Paramètre(s) manquant(s) (id société, passwd ou type de profil), éxécution impossible.");
}
require_once("/home/dirind/www/".Application::getSiteName()."/restricted/FicheSocieteComparaison/ComparModifStand.class.php");

/*
include_once("/home/dirind/www/".$SITE_NAME."/restricted/OutilsDeModification.class.php");
$tools = new OutilsDeModification();
$champs = array();
$champs['RemarqueSociete'] = $RemarqueSociete;
$tools->majModifSocieteStand($s, $champs, 'ON');
*/

$comp = new ComparModifStand($s,$w,$droit);
$comp->getHtml(); // pour avoir tout l'objet cplt initialisé
$nb_prod_avant = $comp->getNbProdOnlineAvantModif();
$nbProd = $comp->getNbProdOnlineApresModif();

_traceComparaisonMessage( Application::getSiteId(),
    $s,
	"FicheSociete_ActionModif : après construction ComparModifStand : " . $nb_prod_avant . " / " . $nbProd );

//calcul du nombre de produit on Line apres les modifications
$lpm = $comp->getListeProduitApresModif($s);
_traceComparaisonMessage( Application::getSiteId(),
    $s,
	"FicheSociete_ActionModif : après construction listeProduitsAprèsModif");


// pour mettre le champ "RemarqueSociete" dans le textarea commentaire
// afin de l'enregistrer dans logActionAnnonceur.
if($envoyer_mail!=1){ // seulement qd on valide.
    $listModifSociete = $comp->getModifSociete();
    $comment_perso = $listModifSociete->RemarqueSociete;
}
else{
    $comment_perso = '';
}
$nbProdOnlineApresModif = 0;
foreach($lpm as $idProd=>$prod){
    if ($prod->VisibleEnLigne!='0') $nbProdOnlineApresModif++;
    }

//récupération de l'asso tech
$sql_info = "SELECT AssoTech, AssoCom FROM Societe WHERE ID = " . (int)$s;
$res_info = mysql_load_balanced_cache_query($sql_info);
list($assoTech, $assoCom) = mysql_fetch_array($res_info);

//on regarde qui a touche a la fiche et quand
$tab_droit_fiche=array("CLIENT","STAG","DI","COMMERCIAL");
require_once("/home/dirind/www/".Application::getSiteName()."/restricted/OutilsDeModification.class.php");
$tool = new OutilsDeModification();
$profilModif = $tool->getPremierProfil($s);
$profilDateModif = $tool->getDatePremierProfil($s);

//récupere le nom société
$tabArgs = array($s,"En");
$objSoc = $__GLOB__->createObject("ElementCompany",$s,$tabArgs);

_traceComparaisonMessage( Application::getSiteId(),
    $s,
    "FicheSociete_ActionModif- Après récupération ElementCompany");


//regarde si la fiche est nouvelle (pas de produits en ligne, fiche offline, fiche pas degradée)
$is_new = is_new_fs($s);

_traceComparaisonMessage( Application::getSiteId(),
    $s,
    "Après is_new_fs");

$tab_mails = 	array(
					"Doublons" => "Email doublon",
					"incomplet" => "Email incomplet",
					"modif"=>"Email de modif",
					"MODIFinterne"=>"Email de modif interne",
					"CommunicationOutsourceur" => "Email Outsourceur",
					"aucun"=>"Aucun"
				);

//vérification de la présence ou non de doublons dans la fiche
$tab_result_doublon = array();
$societeHasDoublon = has_doublon($s,$tab_result_doublon, TRUE, array(), $comp->getDuplicateProductService(), $comp->getCachedBClassProductMap(), $comp->getCachedScenarioFullBeanMap());
_traceComparaisonMessage( Application::getSiteId(),
    $s,
    "Après has_doublon");


//vérification de la complétude de la fiche
$ficheIncomplete = is_incomplet($s);
_traceComparaisonMessage( Application::getSiteId(),
    $s,
    "FicheSociete_ActionModif - Apres is_complet");


//la societe est-elle online
_traceComparaisonMessage( Application::getSiteId(),
    $s,
    "FicheSociete_ActionModif- Avant getSociete");
$mySociete = $comp->getSociete();
_traceComparaisonMessage( Application::getSiteId(),
    $s,
    "FicheSociete_ActionModif- Après getSociete");

//si doublon ou incomplet on ne selectionne pas crea par defaut et on ne passe pas la fiche online meme si nouvelle
if ( $is_new ) {
    if(1 == $societeHasDoublon || 1 == $ficheIncomplete || 'STAG' == $profilModif) {
    	$is_new = false;
    }
}
////quelles modifications ont été faites aux produits de cette société ?
$resProd = mysql_load_balanced_query("
			SELECT
				ModifProduitStand.ModifImage,
				ModifProduitStand.scenarioId as mkw,
				ModifProduitStand.deleted as deleted,
				ModifProduitStand.Marque,
				Produit.scenarioId as pkw,
				ModifSocieteStand.ModifLogo
            FROM
           		Produit
            LEFT JOIN ModifProduitStand
                ON Produit.ID = ModifProduitStand.ID
            LEFT JOIN ModifSocieteStand
                ON ModifSocieteStand.ID = Produit.RefSociete
            WHERE
                Produit.RefSociete = " . $s
        ) or die(mysql_error());

_traceComparaisonMessage( Application::getSiteId(),
    $s,
    "FicheSociete_ActionModif- Après query ModifStand");

$nb_modif = 0;
while ($lig = mysql_fetch_array($resProd)){
    //ajout, suppression de produit, ou modification de KW
    if ( $lig['deleted'] == '1' ) {
        $nb_supp++;
        $diff_supp = true;
        $nb_modif++;
    }
	else if ( $lig['pkw'] == '0' ) {
        $nb_ajout++;
        $diff_ajout = true;
        $nb_modif++;
    }
    elseif ($lig['mkw']!=$lig['pkw'] && NULL !== $lig['mkw']){
        $diff_kw = true;
        $nb_modif++;
    }
    //modification de marque
    if ($lig['Marque']!=''){
        $diff_marque = true;
        $nb_modif++;
    }
    //modification d'image
    if ($lig['ModifImage']!=''){
        $diff_photo = true;
        $nb_modif++;
    }
    if($lig['ModifLogo']=='1') {
        $diff_logo = true;
        $nb_modif++;
    }
}

_traceComparaisonMessage( Application::getSiteId(),
    $s,
    "FicheSociete_ActionModif- Après calcul compteur modifs");
//C'est ici que se font les tests pour les emails checkés et le type d'email, et pas ailleurs désormais PBL
//A partir de maintenant on fait en sorte qu'un seul bouton radio soit checké
/*
+'Envoyer mail'
|+'STAG': 'Email outsourceur'+'modif mail'
|+'COMMERCIAL': 'Aucun'
|+'CLIENT'
||+doublons : 'Email doublon'+'modif mail'
||+sinon : 'Email incomplet'+'modif mail'
+'Valider + mail'
|+doublons OU incomplet
||+'STAG': 'Email outsourceur'+'modif mail'
||+'COMMERCIAL': 'Aucun'
||+'CLIENT'
|||+doublons : 'Email doublon'+'modif mail'
|||+sinon : 'Email incomplet'+'modif mail'
|+offline: 'Aucun'
|+dégradé: 'Aucun'
|+sinon
||'STAG' OU 'DI': 'Email modif'+'modif'
||'CLIENT' OU 'COMMERCIAL': 'Email modif'+'direct'



 */
$checkedRadioEmail=$tab_mails['aucun'];
$checkedRadioType='';
if(TRUE === isset($_GET["envoyer_mail"]) || 1 == $societeHasDoublon || 1 == $ficheIncomplete) { //cas de l'envoi de mail simple sans validation
    _traceComparaisonMessage( Application::getSiteId(),
        $s,
    	"FicheSociete_ActionModif - Branche envoyer_mail");

	switch($profilModif) {

        case 'STAG':
            $checkedRadioEmail=$tab_mails['CommunicationOutsourceur'];
            $checkedRadioType='modif';
	        break;

	    case 'COMMERCIAL':
            $checkedRadioEmail=$tab_mails['aucun'];
            $checkedRadioType='';
    	    break;

		case 'CLIENT':
            if(1 == $societeHasDoublon) { //doublons
            	$checkedRadioEmail=$tab_mails['Doublons'];
                $checkedRadioType='modif';
            } else { //incomplet ou non
            	$checkedRadioEmail=$tab_mails['incomplet'];
                $checkedRadioType='modif';
            }
        	break;
	}
}
else{ //cas de la validation + envoi de mail
    //on commence par tester si la societe est online ou pas

	_traceComparaisonMessage( Application::getSiteId(),
        $s,
    	"FicheSociete_ActionModif - ELSE Branche envoyer_mail");


    if(!Permissions::isOnLine($objSoc->getStatutCom())) { //offline
        	$checkedRadioEmail=$tab_mails['aucun'];
            $checkedRadioType='';
        }
	else{ //online

        if(Permissions::getPermission('IS_DEGRADE',$objSoc->getStatutCom())) { //dégradé, dégradé définitif, retiré
            $checkedRadioEmail=$tab_mails['aucun'];
            $checkedRadioType='';
        }
		else{

            switch($profilModif) {

                case 'STAG':
                case 'DI':
                case 'ON':
                    $checkedRadioEmail=$tab_mails['MODIFinterne'];
                    $checkedRadioType='modif';
                	break;

                case 'CLIENT':
                case 'COMMERCIAL':
                    $checkedRadioEmail=$tab_mails['modif'];
                    $checkedRadioType='direct';
               		break;
                }
        }
    }
}

_traceComparaisonMessage( Application::getSiteId(),
        $s,
    	"FicheSociete_ActionModif - fIN maj CHECKED...");

//Proposer la possibilité d'ouvrir Access
if(!Permissions::isOnLine($objSoc->getStatutCom()) || Permissions::getPermission('IS_DEGRADE',$objSoc->getStatutCom())) {
	$ouvrirAccess=true;
}
else{
	$ouvrirAccess=false;
}

//Conditions pour cocher la signature 'Interface'
$signatureInterfaceChecked =
    !isset($_GET["envoyer_mail"])
    && Permissions::isOnLine($objSoc->getStatutCom())
    && !Permissions::getPermission('IS_DEGRADE',$objSoc->getStatutCom())
    && ( $profilModif=='STAG' || $profilModif=='DI' || $profilModif=='ON');



//préparation de l'url de retour
$back_url = "\"/restricted/FicheSocieteComparaison/index.php?s=".$_REQUEST['s']."&w=".$_REQUEST['w']."&droit=".$_REQUEST["droit"]."\"";

_traceComparaisonMessage( Application::getSiteId(),
        $s,
    	"FicheSociete_ActionModif - Avant dernière MAJ contenu");

//Date de derniere mise à jour du contenu
$req = "SELECT DerniereMAJContenu
        FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
        WHERE RefFiche = '$s';";
$rep = mysql_load_balanced_query($req);
$lig = mysql_fetch_assoc($rep);

_traceComparaisonMessage( Application::getSiteId(),
        $s,
    	"FicheSociete_ActionModif - Après dernière MAJ contenu et before HTML");

$derniereMajContenu = mb_substr($lig['DerniereMAJContenu'], 0, 10, PROJECT_CHARSET);

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title><?=Application::getSiteLabel()?></title>
<link href="FicheSociete_Style.css" type="text/css" rel="stylesheet" />
<?php
//Ajout du javascript pour afficher l'aide
echo(jsAide());
?>
<style type="text/css">
.colgauche{
	text-align:right;
	font-size:9pt;
}


</style>
<?php
include("/home/dirind/www/".Application::getSiteName()."/restricted/ajax.js.php");

$index_tr = 0;
?>
<script type="text/vbscript" src="/restricted/vbs/virtualexpo.vbs.php"></script>
<script type="text/javascript" src="FicheSociete.js" ></script>
<script type="text/javascript">
    //<![CDATA[
    window.resizeTo(screen.availWidth,screen.availHeight);
    window.moveTo(0,0);
    function enregistre_fiche(){
        //on regarde si au moins une case est cochée... sinon on n'autorise pas la soumission du formulaire
    	nb_elem_form = document.forms["form_passerelle"].elements.length;
    	nb_cac = 0;
    	nb_cac_checked = 0;
    	outsourceurSelected = false;
    	//Having at least one field chosen/checked is not necessary when Email Outsourceur is selected.
    	if(document.getElementById('mail_CommunicationOutsourceur').checked == true){
    		outsourceurSelected = true;
    	}
    	for(i=0;i<nb_elem_form;i++){
    		if(document.forms["form_passerelle"].elements[i].type == "checkbox"){
    			nb_cac++;
    			if(document.forms["form_passerelle"].elements[i].checked){
    				nb_cac_checked++;
    			}
    		}
    	}
    <?php
    if($from_page != "comp"){
        ?>
        if(nb_cac_checked > 0 || outsourceurSelected){
        <?php
        }
        ?>
    		//on envoie les infos du formulaire en xmlhttp et on relance le FS_ValideFSCache mais avec en parametre $action=1
    		//on cree la chaine d'envoi des parametres;
    		data = "ajax.actionCoEnregistrement.php?s="+document.getElementById('s').value
    		data+= "&type="+document.getElementById('type').value;
    		for(i=0;i<nb_elem_form;i++){
    			if(document.forms["form_passerelle"].elements[i].type == "checkbox" || document.forms["form_passerelle"].elements[i].type == "radio"){
    				if(document.forms["form_passerelle"].elements[i].checked){
    					data += "&"+document.forms["form_passerelle"].elements[i].name+"="+document.forms["form_passerelle"].elements[i].value;
    				}
    			}
    			else if(document.forms["form_passerelle"].elements[i].type != "button")	{
    				data += "&"+document.forms["form_passerelle"].elements[i].name+"="+encodeURIComponent(document.forms["form_passerelle"].elements[i].value);
    			}
    		}
    		// on fait une passerelle pour action co et cela vérifie le dépassement d'abonnement
<?php
            // Test si on est passé par le bouton envoyer un mail, dans ce cas il n'y a pas de Validation.

            if (FALSE === isset($_GET["onlyMail"])) {
?>
                sjaxIt(data);
<?php
            }
?>
    			le_s = document.getElementById("s").value;
    			le_w = document.getElementById("w").value;
    			le_texte = document.getElementById("texte_supp").value;
    			if(document.getElementById("voir_mail_non").checked){
    				le_voir = 0;
    			}
    			else{
    				le_voir = 1;
    			}
    			les_mails = document.getElementsByName("mail");
    			nb_mails = les_mails.length;
    			for(i=0;i<nb_mails;i++){
    				if(les_mails[i].checked){
    					le_mail = les_mails[i].value;
    				}
    			}
    			//LISTE DES SIGNATURES (Marque, Doublon, Interface) (ie. pas la signature du commercial)
    			var sign = document.forms["form_passerelle"].signatures;
    			var nb_sign = sign.length;
    			if (typeof(nb_sign)=='undefined'){
    				nb_sign = 1;
    			}
    			var signatures = '';
    			for(i=0; i<nb_sign; i++){
    				if (sign[i].checked){
    					signatures += '&signatures[]='+sign[i].value;
    				}
    			}
    			//LISTE DES SIGNATURES récupérées en base de donnée
    			//normalement c'est pareil qu'en haut, mais si on mets qu'un seul checkbox, il n'est pas
    			//considéré comme un tableau...  j'ai donc traité le cas particulier ici
    			var signEnBDD = document.forms["form_passerelle"].signaturesEnBDD;
    			var nb_signEnBDD = signEnBDD.length;
    			var signaturesEnBDD = '';
    			if (typeof(nb_signEnBDD)=='undefined') {
    				nb_signEnBDD = 1;
    				if (signEnBDD.checked) {
    					signaturesEnBDD += '&signaturesEnBDD[]='+signEnBDD.value;
    				}
    			}
    			else{
    				for(i=0; i<nb_sign; i++){
    					if(signEnBDD[i].checked){
    						signaturesEnBDD += '&signaturesEnBDD[]='+signEnBDD[i].value;
    					}
    				}
    			}
    			//LISTE DES MODIFICATIONS
    			var mod = new Array();
    			//nb: les mots cléfs utilisés (img, DocDevOu, etc. ) font référence aux clefs du tableau de ModifieMail.inc.php
    			if(document.getElementById("check_logo").checked){
    				mod.push("logo");
    			}
    			if(document.getElementById("check_photo").checked){
    				mod.push("img");
    			}
    			if(document.getElementById("majDate").checked){
    				var majDate = '1';
    			}
    			if(document.getElementById("check_docdev").checked){
    				mod.push("DocDevOu");
    			}
    			if(document.getElementById("check_def").checked){
    				mod.push("definitions");
    			}
    			if(document.getElementById("check_marque").checked){
    				mod.push("specifications");
    			}
    			if(document.getElementById("check_ajout").checked){
    				mod.push("XprodMod_<?=$nb_ajout?>");
    			}
    			if(document.getElementById("check_supp").checked){
    				mod.push("XprodSup_<?=$nb_supp?>");
    			}
    			if(document.getElementById("check_idp").checked){
    				mod.push("idp");
    			}
    			var modifications = '';
    			for(i=0; i<mod.length; i++){
    				modifications += "&mod[]="+mod[i];
    			}
    			// on redirige
    			if(le_mail == "aucun"){
    				//si il n'y a pas de doublon, ni d'incomplet et que on n'a pas appuyer sur le bouton "envoyer un mail"
    <?php
    if(0 == $societeHasDoublon && 0 == $ficheIncomplete && 1 != $envoyer_mail ){
        $duplicateProductMap = new Map();
        $duplicateProductMap->add('hasDuplicateProduct', $societeHasDoublon);
        $duplicateProductMap->add('list', $tab_result_doublon);
        $duplicateProductService = $comp->getDuplicateProductService();
        $duplicateProductService->saveCachedDuplicateProductMap($s, WebContextManagerImpl::getSiteBean()->getName(), $duplicateProductMap);

    ?>
    				document.location.href = "FicheSociete_ValideFSCache.php?s="+le_s+"&w="+le_w+"&droit=on&action=2&aspiration_idp=<?=$aspiration_idp?>&majDate="+majDate+"&droitChk=<?=$droitChk?>&MAJ2010=<?=$MAJ2010?>&from_page=<?=$from_page?>";
    <?php
    }
    else{
    ?>
    				window.alert("<?=($societeHasDoublon?"Il y a des doublons.":"")." ".($ficheIncomplete?"Fiche incomplete.":"")?> La validation est interrompue.");
    				//window.close();
    				if(2 < window.history.length) {
    				 	window.history.go(-2);
    				}
    				window.history.go(-1);
    <?php
    }
    ?>
    			}
    			else{
    				document.location.href = "FicheSociete_ModifieMail.php?s="+le_s+"&w="+le_w+"&src_mail=FicheSociete&texte_supp="+le_texte+"&droitChk=<?=$droitChk?>&voir_mail="+le_voir+"&mail="+le_mail+"&aspiration_idp=<?=$aspiration_idp?>"+signatures+signaturesEnBDD+modifications+"&majDate="+majDate+"&envoyer_mail=<?=$envoyer_mail?>&MAJ2010=<?=$MAJ2010?>&from_page=<?=$from_page?>";
    			}
    <?php
    if($from_page != "comp"){
    ?>
    	}
    	else{
    		alert("Il faut qu'au moins une case soit cochée!!");
    	}
    <?php
    }
    ?>
    }
    function afficheCacheSignature(e){
    	if(e.value=='mail_aucun'){
    		document.getElementById('signatures').style.display = 'none';
    		document.getElementById('voir_mail').style.display = 'none';
    	}
    	else{
    		document.getElementById('signatures').style.display = 'block';
    		document.getElementById('voir_mail').style.display = 'block';
    	}
    }
    function ouvrir_fiche(s,w){
    	window.moveTo(0,0);
    	window.resizeTo(screen.availWidth,screen.availHeight);
    	document.location.href = <?php echo $back_url;?>;
    }
    function test_grise(){
    	nb_elem = document.forms["form_passerelle"].elements.length;
    	j=0;
    	for(i=0;i<nb_elem;i++){
    		if((document.forms["form_passerelle"].elements[i].type == "checkbox" ||  document.forms["form_passerelle"].elements[i].type == "radio")){
    			if(document.forms["form_passerelle"].elements[i].checked){
    				var obj = document.getElementById("tr_"+j);
    				obj.style.backgroundColor = "#D8D8D8";
    			}
    			else{
    				var obj = document.getElementById("tr_"+j);
    				obj.style.backgroundColor = "#FFFFFF";
    			}
    			j++;
    		}
    	}
    	//si aucun mail selectionne on decoche les deux cases sur la modif du mail ou non
    	if(document.getElementById("mail_aucun").checked){
    		document.getElementById("voir_mail_non").checked = false;
    		document.getElementById("voir_mail_oui").checked = false;
    		document.getElementById("tr_"+index_pasvoir).style.backgroundColor = "#FFFFFF";
    		document.getElementById("tr_"+index_voir).style.backgroundColor = "#FFFFFF";
    	}
    	else{
    		//si on selectionne un mail et qu'aucune case de voir ou pas le mail n'est cochée on coche ne pas voir
    		if(document.getElementById("voir_mail_non").checked == false && document.getElementById("voir_mail_oui").checked == false){
    			document.getElementById("voir_mail_non").checked = true
    			document.getElementById("tr_"+index_pasvoir).style.backgroundColor = "#D8D8D8";
    		}
    	}
    }
    //]]>
</script>
<?php echo $waitSearch->getHtmlHead()?>
</head>
<body topmargin="0">
<?php

// affichage du bouton activer / désactiver l'aide
$img_base_url = 'https://'.make_url_site($l,'img').'/images_di/2ai';
?>
		<div style="position:relative;float:left;margin-top:3px;margin-left:3px;width:40px;z-index:150;">
            <input type="image" src="<?=$img_base_url?>/picto_aide_open.gif" value="afficher l'aide" onClick="afficherBulles();" alt="Activer l'aide" title="Activer l'aide"/>
		    <input type="image" src="<?=$img_base_url?>/picto_aide_close.gif" value="cacher l'aide" onClick="cacherBulles();" alt="Fermer l'aide" title="Fermer l'aide"/>
		</div>
<?php
// affichage du bouton activer / désactiver l'aide
echo $__GLOB__->NoteDebug->Wiki('catalogues', 2);
// déclaration des aides sur les cellules du bandeau haut de recherche
$help0=new helpZoneAffichage("validefs","tabentete","1px solid red");
$help1=new helpZoneAffichage("validefs","tabmodif","1px solid red");
$help2=new helpZoneAffichage("validefs","tabpar","1px solid red");
$help3=new helpZoneAffichage("validefs","commentaire","1px solid red");
$help4=new helpZoneAffichage("validefs","tabselection","1px solid red");
$help5=new helpZoneAffichage("validefs","tabsignatures","1px solid red");
$help6=new helpZoneAffichage("validefs","tabmodifmail","1px solid red");
$help7=new helpZoneAffichage("validefs","taboptions","1px solid red");
$help8=new helpZoneAffichage("validefs","btretour","1px solid red");
$help9=new helpZoneAffichage("validefs","btvalider","1px solid red");
$help10=new helpZoneAffichage("validefs","btenvoyermail","1px solid red");

echo $waitSearch->getHtmlBody();

$__GLOB__->NoteDebug->Calque();
$__GLOB__->NoteDebug->Comment("\$_REQUEST = " . var_export($_REQUEST,true));
$__GLOB__->NoteDebug->Comment("\$tab_mails = " . var_export($tab_mails,true));
?>
<?=$__GLOB__->NoteDebug->Wiki('point9_ED_plus_mail');?>


<br><br>
<table border="0" width="700" cellpadding="0" align="center" >
	<tr>
		<td align="center" >
			<img src="<?=AbstractFicheSociete::getUrlLogo(Application::getSiteId(), $objSoc->getCompanyId(), 'Modification', 'Fr');?>" ><br>
			<div style="background-color: <?= Permissions::getColor($objSoc->getStatutCom()) ?>; padding: 6px;position: relative;" <?php if(isset($help0)) echo $help0->inTheBalise();?>>
				<font size="3" color="#FFFFFF"><b><?= $objSoc->getCompanyName() ?></b>
				<?php
				if($ouvrirAccess) {
				echo('(<a href="#" style="color:#F0F0FF;cursor:pointer;" onclick="OuvreAccess(\''.$assoTech.'\',\''.$s.'\');">'.$objSoc->getCompanyId().'</a>)');
				} else {
				echo('('.$objSoc->getCompanyId().')');
				}
				?>
				<br/>
				<i><?= $StatutCom2Txt[$objSoc->getStatutCom()] ?></i></font>
			</div>
			<br><br>
		</td>
 	</tr>
</table>

<center>
<form method="POST" id="form_passerelle" name="form_passerelle" style="display: none">
	<table id="table_modif" width="700" height=450 border="0">
		<tr>
			<td align="left" valign="top">
				<table  border="0" width="300" cellpadding="0">
					<tr>
						<td align="center"><font size="3"><b>Modifications Effectuées</b></font>
						</td>
					</tr>
					<tr>
						<td align="center">
							<div <?php if(isset($help1)) echo $help1->inTheBalise().'style="padding-top: 1px;position: relative;"'?>>
								<table 	border="1"
                                		style="border-collapse:collapse;border-color:#C0C0C0"
                                        cellpadding="0"
                                        width="300"
                                        id="tableModifications">
									<tr id="tr_<?=$index_tr; $index_tr++?>">
										<td class="colgauche">Changement Logo</td>
										<td align="center"><input type="checkbox" name="liste_check[check_logo]" id="check_logo" <?php if($diff_logo) echo "CHECKED";?> onclick="test_grise()"></td>
									</tr>
									<tr id="tr_<?=$index_tr; $index_tr++?>">
										<td class="colgauche">Changement Photo Produit</td>
										<td align="center">
											<input type="checkbox" name="liste_check[check_photo]" id="check_photo" <?php if($diff_photo) echo "CHECKED";?> onclick="test_grise()">
										</td>
									</tr>
									<tr id="tr_<?=$index_tr; $index_tr++?>">
										<td class="colgauche">Changement Doc ou Devis ou Où acheter<?= (Application::getSiteId()!='di' && 'me' != Application::getSiteId()) ? "ou Pro" : "" ?></td>
										<td align="center">
											<input type="checkbox" name="liste_check[check_docdev]" id="check_docdev" <?php if($diff_docdev) echo "CHECKED";?> onclick="test_grise()">
										</td>
									</tr>
									<tr id="tr_<?=$index_tr; $index_tr++?>">
										<td class="colgauche">Changement Définition</td>
										<td align="center">
											<input type="checkbox" name="liste_check[check_def]" id="check_def" <?php if($diff_kw) echo "CHECKED";?> onclick="test_grise()">
										</td>
									</tr>
									<tr id="tr_<?=$index_tr; $index_tr++?>">
										<td class="colgauche">Changement Marque</td>
										<td align="center">
											<input type="checkbox" name="liste_check[check_marque]" id="check_marque" <?php if($diff_marque) echo "CHECKED";?> onclick="test_grise()">
										</td>
									</tr>
									<tr id="tr_<?=$index_tr; $index_tr++?>">
										<td class="colgauche">Ajout de <?=$nb_ajout?> Produit</td>
										<td align="center">
											<input type="checkbox" name="liste_check[check_ajout]" id="check_ajout" <?php if($diff_ajout) echo "CHECKED";?> onclick="test_grise()">
										</td>
									</tr>
									<tr id="tr_<?=$index_tr; $index_tr++?>">
										<td class="colgauche">Suppression de <?=$nb_supp?> Produit</td>
										<td align="center">
											<input type="checkbox" name="liste_check[check_supp]" id="check_supp" <?php if($diff_supp) echo "CHECKED";?> onclick="test_grise()">
										</td>
                					</tr>
                					<tr id="tr_<?=$index_tr; $index_tr++?>">
                    					<td class="colgauche">Ajout / modif IDP</td>
                    					<td align="center">
                    						<input type="checkbox" name="liste_check[check_idp]" id="check_idp" <?php if($diff_idp) echo "CHECKED";?> onclick="test_grise()">
                    					</td>
                					</tr>
		     					</table>
		     				</div>
		 				</td>
	     			</tr>
		 			<tr>
						<td align="center">
							<div <?php if(isset($help2)) echo $help2->inTheBalise().'style="padding-top: 1px;position: relative;"'?>>
								<table border="1" style="border-color:#C0C0C0;border-collapse:collapse" width="300">
			    					<tr>
			        					<td colspan="2" align="center"><b>Par : </b></td>
			    					</tr>
										<?php
										$index = 0;
										$date_cours = date("Y-m-d H:m:s",time());
										$decoupDate = preg_split("/[- :]+/", $profilDateModif);
										foreach ($tab_droit_fiche as $val_fiche) {
											if (trim($val_fiche) == trim($profilModif) || (trim($val_fiche)=='DI' && trim($profilModif)=='ON')) {
										?>
									<tr>
					                	<td id="tr_<?=$index_tr?>" title="<? echo $decoupDate[1]."/".$decoupDate[2]."/".$decoupDate[0]." ".$decoupDate[3].":".$decoupDate[4].":".$decoupDate[5]?>" align="right"><?=(trim($val_fiche)=='DI'?'CONTENU':$val_fiche)?></td>
										<td align="center">
											<input type="radio" name="histo_op" value="<? echo $profilModif.";;".$date_cours;?>" checked="checked" onclick="test_grise()">
										</td>
									</tr>
										<?php
											}
										else {
										?>
									<tr>
										<td id="tr_<?=$index_tr?>" align="right"><?=(trim($val_fiche)=='DI'?'CONTENU':$val_fiche)?></td>
										<td align="center">
											<input type="radio" name="histo_op" value="<? echo $val_fiche.";;".$date_cours;?>" onclick="test_grise()">
										</td>
									</tr>
										<?php
											}
											$index_tr++;
										}
										?>
								</table>
							</div>
						</td>
					</tr>
					<tr>
						<td align="left">
							<div <?php if(isset($help3)) echo $help3->inTheBalise().'style="position: relative;"'?>>
								<table border="0" >
			    					<tr>
			        					<td align="center"><font size="2"><b>Commentaire</b></font></td>
			    					</tr>
			    					<tr>
			        					<td align="center">
			        						<textarea name="comment_perso" id="comment_perso" cols="45" rows="4"><?php echo $comment_perso; ?></textarea>
			        					</td>
			    					</tr>
								</table>
							</div>
						</td>
					</tr>
					<tr>
						<td>
							<table style="border-collapse:collapse" border="0" align="left" >
								<?php
								if(1 == $societeHasDoublon){
								?>
								<tr>
									<td align="center" colspan="2"><Font size="3" color="Red"><b>Presence de doublons dans la fiche !! </b></font></td>
								</tr>
								<?php
								}
								if(1 == $ficheIncomplete){
								?>
								<tr>
								   <td align="center" colspan="2"><Font size="3" color="Red"><b>Données incomplètes (manque image(s) et/ou definition(s) produits !! </b></font></td>
								</tr>
								<?php
								}
								?>
							</table>
                        </td>
                    </tr>
				</table>
 			</td>
 			<td align="right"  valign="top">
				<table border="0" width="300" >
				    <tr>
				        <td align="center">
				            <table style="border-collapse:collapse" border="0" >
				                <tr>
				                    <td align="center"><font size="3"><b>Sélection mail</b></font></td>
				                </tr>
				                <tr>
				                    <td align="center" style="padding-left:5px">
										<div <?php if(isset($help4)) echo $help4->inTheBalise().'style="padding-top: 1px;position: relative;"'?>>
											<table style="border-collapse:collapse;border-color:#C0C0C0" border="1" width="300">
												<?php

												$__GLOB__->NoteDebug->Comment('$is_new = '.($is_new?'true':'false')."\n");
												$__GLOB__->NoteDebug->Comment('$nb_modif = '.$nb_modif."\n");
												$__GLOB__->NoteDebug->Comment('$queDesNouveauxProd = '.($queDesNouveauxProd?'true':'false')."\n");
												$__GLOB__->NoteDebug->Comment('$permissionsOk = '.($permissionsOk?'true':'false')."\n");

												foreach ($tab_mails as $type_mail => $titre_mail){
												?>
											        <tr id="tr_<?=$index_tr?>">
											            <td align="right" style="padding-right:5px"><font size="2"><?=$titre_mail?></font></td>
											            <td align="center" width="50">
											                <input type="radio" id="mail_<?=$type_mail?>" name="mail" value="<?=$type_mail?>" <?php
											                    if( $checkedRadioEmail==$titre_mail ){
											                        echo "CHECKED";
											                    }?> onclick="test_grise();afficheCacheSignature(this);">
											            </td>
											        </tr>
													<?php
														$index_tr++;
													}
													?>
											</table>
										</div>
				                    </td>
				                </tr>
				                <tr>
				                    <td align='center'>
									   <div id='signatures' >
									    <table id="table_signature">
									        <tr>
									            <td align="center"><font size="3"><b>Signatures</b></font></td>
									        </tr>
									        <tr>
									            <td align="center" style="padding-left:5px">
									                <div <?php if(isset($help5)) echo $help5->inTheBalise().'style="padding-top: 1px;padding-left: 1px;position: relative;"'?>>
									                 <table style="border-collapse:collapse;border-color:#C0C0C0" border="1" width="300">
									                    <tr id="tr_<?=$index_tr; $index_tr++;?>">
									                        <td class="colgauche" style="padding-right:5px">Problème photo</td>
									                        <td align="center" width="50">
									                            <input type="checkbox"  name="signaturesEnBDD" value="PbPhoto" onclick="test_grise()">
									                        </td>
									                    </tr>
									                    <tr id="tr_<?=$index_tr; $index_tr++;?>">
									                        <td class="colgauche" style="padding-right:5px">Marque</td>
									                        <td align="center" width="50">
									                            <input type="checkbox"  name="signatures" value="marque" onclick="test_grise()"></td>
									                    </tr>
									                    <tr id="tr_<?=$index_tr; $index_tr++;?>">
									                        <td class="colgauche" style="padding-right:5px">Proposition modifiée</td>
									                        <td align="center" width="50">
									                            <input type="checkbox"  name="signatures" value="propoMod" onclick="test_grise()"></td>
									                    </tr>
									                 </table>
									               </div>
									            </td>
									        </tr>
									    </table>
									</div>
				                   </td>
				                </tr>
				                <tr>
				                    <td align="center" style="padding-left:5px">
				                     <div id='voir_mail'>
									  <div <?php if(isset($help6)) echo $help6->inTheBalise().'style="padding-top: 1px;position: relative;"'?>>
										<table id="table_mail" style="border-collapse:collapse;border-color:#C0C0C0" border="1" width="300">
										    <?php $index_voir = $index_tr; ?>
										    <tr id="tr_<?php echo $index_tr; $index_tr++;?>">
										        <td align="right" style="padding-right:5px">modif mail</td>
										        <td align="center" width="50"><input type="radio" name="voir_mail" id="voir_mail_oui" value="1" onclick="test_grise()" <? if($checkedRadioType=="modif") { echo('CHECKED'); } ?>></td>
										    </tr>
										    <?php $index_pasvoir = $index_tr; ?>
										    <tr id="tr_<?php echo $index_tr; $index_tr++;?>">
										        <td align="right" style="padding-right:5px">mail direct</td>
										        <td align="center" width="50">
										            <input type="radio" name="voir_mail" id="voir_mail_non" value="0" <?php if($checkedRadioType=="direct") { echo('CHECKED'); } ?> onclick="test_grise()">
										        </td>
										    </tr>
										</table>
									  </div>
									</div>
								  </td>
				                </tr>
				                <tr>
				                   <td align="center" style="padding-left:5px">
									<table id="option">
									    <tr>
									        <td align="center"><font size="3"><b>Options</b></font></td>
									    </tr>
									    <tr>
									        <td align="center">
									            <div <?php if(isset($help7)) echo $help7->inTheBalise().'style="padding-top: 1px;padding-left: 1px;position: relative;"'?>><table style="border-collapse:collapse;border-color:#C0C0C0" border="1" width="300">
									                <tr id="tr_<?php echo $index_tr; $index_tr++;?>">
									                    <td align="right" style="padding-right:5px">
									                        mettre à jour la date<br>(derniere modif le <?=$derniereMajContenu?>)
									                    </td>
									                    <td align="center" width="50">
									                        <input type="checkbox"  id="majDate" name="majDate" value=<?php if($no_date){echo "1";}else {echo "0";}?> <?php
									                        if(!$no_date) echo 'checked="checked"';
									                        ?>  onclick="test_grise()">
									                    </td>
									                </tr>
									            </table></div>
									        </td>
									    </tr>
									</table>
				                   </td>
				                </tr>
				            </table>
				        </td>
				    </tr>
                </table>
             </td>
           </tr>
	       <tr>
	         <td align="center"  valign="bottom" >
		      <br>
			  <div id="div_retour_fiche_societe">
				<div <?php if(isset($help8)) echo $help8->inTheBalise().'style="position: relative;width:300px;"'?>>
					<input type="button" value="Retour Fiche Societe" onclick="ouvrir_fiche('<?=$s?>','<?=$w?>')">
				</div>
			  </div>
		    </td>
	        <td align="center" valign="bottom">

                    <?php
                    // Si la société n'a ni la présence des doublons ni un manque d'information et l'action est "Validation"
                    // On affiche le bouton "Valider".
                    if(0 == $societeHasDoublon && 0 == $ficheIncomplete) {
                    ?>
                        <div <?php if(isset($help9)) echo $help9->inTheBalise().'style="position: relative;width:300px;"'?>>
                                <input type="button" value="Valider" onclick="enregistre_fiche()">
                        </div>
                    <?php
                    }
                    // Si la société contient des doublons ou manque des informations et que les modifications étaient faites par le client, l'outsourceur ou le commercial.
                    // On affiche le bouton qui permet d'envoyer un mail.
                    if( "comp" != $from_page && 'ON' != trim($profilModif))
                    {
                        ?>
                        <br>
                        <div <?php if(isset($help10)) echo $help10->inTheBalise().'style="position: relative;width:300px;"'?>>
                            <input type="button" value="Envoyer un mail" onclick="enregistre_fiche()">
                        </div>
                        <?php

                    }
                    ?>

            </td>
          </tr>
     </table>
                <input type="hidden" name="type" id="type" value="EnregistrementDefinitif">
                <input type="hidden" name="liste_param[RefFiche]" id="liste_param[RefFiche]" value="<?=$s?>">
                <input type="hidden" name="assoTech" id="assoTech" value="<?=$assoTech?>">
                <input type="hidden" name="liste_param[IdentifCom]" id="liste_param[IdentifCom]" value="<?=$assoCom?>">
                <input type="hidden" name="nbProd" id="nbProd" value="<?=$nbProd?>">
                <input type="hidden" name="nbProdAvant" id="nbProdAvant" value="<?=$nb_prod_avant?>">
                <input type="hidden" name="nbProdAbo" id="nbProdAbo" value="<?=$nbProdAbo?>">
                <input type="hidden" name="dateFinAbo" id="dateFinAbo" value="<?=$dateFinAbo?>">
                <input type="hidden" name="dateDebAbo" id="dateDebAbo" value="<?=$dateDebAbo?>">
                <input type="hidden" name="action" id="action" value="<?=$action?>">
                <input type="hidden" name="from_page" id="from_page" value="<?=$from_page?>">
                <input type="hidden" name="s" id="s" value="<?=$s?>">
                <input type="hidden" name="w" id="w" value="<?=$w?>">
                <input type="hidden" name="texte_supp" id="texte_supp" value="">
            </form>
        </center>
<?=flush()?>
<script type="text/javascript">
    //<![CDATA[
    index_voir = <?=$index_voir?>;
    index_pasvoir = <?=$index_pasvoir?>;
    afficheCacheSignature(document.getElementById('mail_modif'));
     if ('<?=$checkedRadioEmail?>' == "Aucun")
     {
    	document.getElementById('signatures').style.display = 'none';
	    document.getElementById('voir_mail').style.display = 'none';
     }
    test_grise();
    <?php
    if($no_mail && $no_mail == 1){
        ?>
        var input_no_mail = document.getElementById('mail_aucun');
        input_no_mail.checked = true;
        test_grise();
        afficheCacheSignature(input_no_mail);
        enregistre_fiche();
        <?php
    } else {
    	echo $waitSearch->cacher(false);
    	echo 'document.getElementById("form_passerelle").style.display = "block";'."\n".
    		 'document.getElementById("div_retour_fiche_societe").style.display = "block";';
    }
    ?>
    //]]>
</script>
<?php
//Fermeture du script de la zone d'aide
echo initAide(false);
?>
</body>
</html>
