<?php
/**
 * @addtotheme Interface IDP
 * Modification d'un IDP...
 * dans cette popup on ne presente qu'une langue (la langue sélectionnée)
 * et on ne peut modifier que la descritpion
 *
 * @param $idprod = id du produit dont on veut modifier l'idp
 * @param $lg = langue de l'idp a modifier
 *
 */
include_once Application::getPathBeginning() . "/scripts/header_global.inc.php";
include_once Application::getPathBeginning() . "/scripts/FormCreate.class.php";
include_once Application::getPathBeginning() . "/restricted/restricted_auth.fun.php";
include_once Application::getPathBeginning() . "/restricted/FicheSociete.const.php";
include_once Application::getPathBeginning() . "/restricted/OutilsDeModification.class.php";
include_once Application::getPathBeginning() . "/restricted/waitSearch.class.php";
require_once Application::getPathBeginning() . '/restricted/string.inc.php';

// On s'assure que les paramètres `idprod` et `s` provenant de l'url soient des entiers.
$idprod = (int)$idprod;
$s = (int)$s;

if(empty($profil)){
	$profil = isVeUser($w, true);
}
$w2ai = makeW2aiSoc($w);
if (!has_right($s, $w, 9999)) {
    header("Location: /");
	die("");
}

$productService = Application::getIocComponent('ProductService');
$isSocieteProductOwner = $productService->isSocieteProductOwner($__GLOB__->SITE_ID(), $idprod, $s);
if (TRUE !== $isSocieteProductOwner) {
    header("Location: /");
	die("");
}

Application::getPage()->getCSM()->registerScriptFile('/lib/jquery/jquery.js');
$waitSearch = new waitSearch(Translate(1004, $l));
//ajout, si besoin, d'un enregistrement dans la table produit dans le cas d'une modification de DI (un des 5 produits vierges de DI)
$tools = new OutilsDeModification();
$ajout = $tools->nouveauProduit($idprod, $s); 	//ajoute SI BESOIN le produit dans la table produit
$ext = "Modification";
//les bouttons
$imgBaseUrl = 'https://' . make_url_site($l, 'img') . '/images_' . $__GLOB__->SITE_ID() . '/2ai';
$boutonVisu = '<img src="' . $imgBaseUrl . '/visu-%%lg%%.gif" style="cursor:pointer;" onclick="visualiser(\'%%lg%%\');return false;" alt="Visualiser"/>';
$boutonEnregistrer = '<img src="' . $imgBaseUrl . '/save-%%lg%%.gif" onclick="soumettre();return false;" style="cursor:pointer;" alt="Enregistrer"/>';
$lesBoutons = array($boutonVisu, $boutonEnregistrer);

$droitUrl = '';
if (!empty($droit)) {
    $droitUrl = '&droit=' . $droit;
}

$formAction = 'https://' . make_url_site($l) . '/restricted/FicheSociete_SaveElement.php?s=' . $s . '&w=' . $w . '&profil=' . $profil . $droitUrl;
$formMethode = 'post';
$idForm = "FormID";

// Si on est sur une interface CLIENT ou STAG ou ON, on vérifie si le champ IDPText doit être bloqué en écriture.
$isMarseilleUser = (TRUE === BackOffice::isAdmin() && TRUE === isMarseilleUser($w));

/* @var $translationReviewService TranslationReviewService */
$translationReviewService = Application::getIocComponent('TranslationReviewService');
// On récupère le statut de relecture de toutes les langues
$productId = TypeCaster::toInteger($idprod);
$translationReviewStatusMap = $translationReviewService->findTranslationReviewStatusForLanguages(Application::getSiteId(), $productId, Application::getAllLanguage(TRUE));

$objForm = new FormCreate($idForm, $lesBoutons, $formMethode, $formAction, 'bottom', $isMarseilleUser, BackOffice::getPermission(), $translationReviewStatusMap);

if (!$lg) {
	$lg = $lg_prem;
	$langues = Application::getAllLanguage(TRUE);
	if ($lg_prem) {
            $indexPrem = array_search($lg_prem, $langues);
            unset($langues[$indexPrem]);
            array_unshift( $langues, $lg_prem );
	}

	$br = TRUE;
} else {
	$langues = array($lg);
	$br = FALSE;
}

$querySelect = '';
$queryJoin = '';
foreach (Application::getAllLanguage() as $language) {
    $tmpTable = "defLgt" . ucfirst($language) . ContentNumberTypeEnum::SINGULAR;
    $querySelect .= ", " . $tmpTable . ".content AS DefinitionLight" . ucfirst($language) . ContentNumberTypeEnum::SINGULAR;
    $queryJoin .= " LEFT JOIN DefinitionLight AS " . $tmpTable . "
        ON " . $tmpTable . ".scenarioId = Scenario.id AND " . $tmpTable . ".language = '" . ucfirst($language) . "' AND " . $tmpTable . ".numberType = '" . ContentNumberTypeEnum::SINGULAR . "'";
    $tmpTable = "defLgt" . ucfirst($language) . ContentNumberTypeEnum::PLURAL;
    $querySelect .= ", " . $tmpTable . ".content AS DefinitionLight" . ucfirst($language) . ContentNumberTypeEnum::PLURAL;
    $queryJoin .= " LEFT JOIN DefinitionLight AS " . $tmpTable . "
        ON " . $tmpTable . ".scenarioId = Scenario.id AND " . $tmpTable . ".language = '" . ucfirst($language) . "' AND " . $tmpTable . ".numberType = '" . ContentNumberTypeEnum::PLURAL . "'";
}

$query = "SELECT
		COALESCE( ModifProduitStand.Marque, Produit.Marque) AS Marque,
		Produit.IDPTexteFr,
		Produit.IDPTexteEn,
		Produit.IDPTexteEs,
		Produit.IDPTexteIt,
		Produit.IDPTexteDe,
		Produit.IDPTextePt,
		Produit.IDPTexteJa,
		Produit.IDPTexteRu,
		Produit.IDPTexteZh
        " . $querySelect . "
	FROM Produit
	LEFT JOIN ModifProduitStand
        ON ModifProduitStand.ID = Produit.ID
    LEFT JOIN Scenario
        ON Scenario.id = IF(ModifProduitStand.scenarioId, ModifProduitStand.scenarioId, Produit.scenarioId)
    " . $queryJoin . "
	WHERE
        Produit.ID = " . $idprod;

$res = mysql_load_balanced_query($query) or die(mysql_error());
$objInfo = mysql_fetch_object($res);

include_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementProduct.class.php';
foreach ($langues as $lang) {
	$objProduit = Application::createObject("ElementProduct", array($idprod,$lang));
	$prop = 'DefinitionLight' . ucfirst($lang) . ContentNumberTypeEnum::SINGULAR;
    $mot_cle = $objInfo->$prop;

    if($mot_cle && $mot_cle != '-' && $mot_cle != ''){
            $objInfo->SgPl = $mot_cle;
    } else {
        $prop = 'DefinitionLight' . ucfirst($lang) . ContentNumberTypeEnum::PLURAL;
        $objInfo->SgPl = $objInfo->$prop;
    }

    if (!empty($objInfo->Marque)) {
        $objInfo->SgPl .= '<br/>'.$objInfo->Marque;
    }

    $objProduit->idpFirstTitle = $objInfo->SgPl;
    $objProduit->droit = $droit;
    $objProduit->ext = $ext;
    $prop = 'IDPTexte' . $lang;

    // MAJ suite au bug #2321
    // Nota: la fonction encapsule simplement plus proprement la regex d'origine.
    // Elle fonctionne avec l'interface droit=on et commercial mais pas avec l'interface client.
    // J'ai pas compris pourquoi à par le fait qu'il n'y a pas de header dans l'interface droit=on
    $objProduit->idpTheDescription = replaceUnicodeToHtml($objInfo->$prop);
    $objProduit->idpChampDescription = "IDPTexte".$lang;
	$objProduit->Langue = $lang;
	$objForm->AddElement("VisuelModifOneTXT", $objProduit );
	unset($objProduit);
}
?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
	<head>
   		<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>">
    	<link rel="stylesheet" type="text/css" href="/restricted/FicheSociete_Style.css" >
    	<link rel="stylesheet" type="text/css" href="/restricted/css/idptext-rewrite.tpl.css" >
    	<style type="text/css">
    		body {
    			margin-left: 0px;
    			margin-top: 0px;
    			margin-right: 0px;
    			margin-bottom: 0px;
    			background-color: <?php echo ($w!=$w2ai||$compar?$__GLOB__->GetVar("SITE_BGCOLOR"):"#808080"); ?>
    		}
    	</style>

		<script type="text/javascript" src="/restricted/FicheSociete.js"></script>
		<script type="text/javascript" src="/scripts/win_utils.js"></script>
        <script type="text/javascript" src="/restricted/FicheSociete_ViewIDP.js"></script>
        <script type="text/javascript">
		    //<![CDATA[
		    var s = '<?=$s?>';
    	    var w = '<?=$w?>';
    	    var idprod = '<?=$idprod?>';
    	    var droit = '<?=$droit?>';
    	    var ext = 'Modification';
    	    var currentlg = '<?=$lg; ?>';
		    var langues = Array(<?= "'".join("', '",$langues)."'" ?>);
    		var longueurIDP = Array();
    		var monIDP = Array();
    		var lang = false;
    		var lg_dem = langues[0];
    		var img_url_base = 'http://<?=make_url_site($l,'img')?>/images_<?=$__GLOB__->SITE_ID()?>/2ai';
    		var view = false;

		    function nl2br(string){
			    retour = string.replace(/\n/g,'<br />');
			    return retour;
		    }

    		function soumettre(){
    			//regarde si les conditions de taille sont bien respectées (> IDP_MIN_LENGTH et < IDP_MAX_LENGTH caracteres)
    			is_ok = true;
    			// On passe lang à false pour spécifier qu'on ne veut pas la visualisation.
    			lang = false;
    			// Dans le cas ou on est sur l'interface de modif des idp texte en droit=on,
    			// on avait en visu les idp dans toutes les langues, on les enregistre tous.
    			for(i=0; i<langues.length; i++){
    				lg = langues[i];
    				monIDP[lg] =  document.getElementById("ElementProduct[<?=$ext?>]["+lg+"][<?=$idprod?>][IDPTexte"+lg+"]").value.replace(/\s*$/,"");
                    //#4643 remplacement des pseudo unicodes de la base par l'équivalent html entity
                    monIDP[lg] = monIDP[lg].replace(/%u([0-9a-zA-Z]{4})/g,function(str,p1,offset,data){return '&#'+parseInt(p1,16)+';';});
  					document.getElementById("ElementProduct[<?=$ext?>]["+lg+"][<?=$idprod?>][IDPTexte"+lg+"]").value = monIDP[lg];
    				longueurIDP[lg] = monIDP[lg].length;
        				if((longueurIDP[lg] < <?php echo IDP_MIN_LENGTH; ?> || longueurIDP[lg] > <?php echo IDP_MAX_LENGTH; ?>) && longueurIDP[lg] != 0){
        					alert("<? echo remplaceIdpLength(Translate(183, $l));?>\n<?php echo Translate(733, $l);?> "+longueurIDP[lg]);
        					document.getElementById("ElementProduct[<?=$ext?>]["+lg+"][<?=$idprod?>][IDPTexte"+lg+"]").focus();
        					return false;
        				}
    			}
    			if(is_ok){
<?php
// Primo on a besoin de l'id du champ qui contient la description à peut prêt partout
// donc on le prend dans tous les cas. On affiche aussi le waitSearch dans tous
// les cas.
?>
    			    id = 'ElementProduct[<?=$ext?>][<?=$lg?>][<?=$idprod?>][IDPTexte<?=$lg?>]';
    			    <?=$waitSearch->afficher(false)?>

    					//d'ou vient-on ?
    					if(window.opener != undefined && window.opener.window.opener != undefined) {
    						var grandPere = window.opener.window.opener;
    					}
    					var interCompar = '0';
    					if(grandPere==undefined){
    						grandPere = window.opener;
    					}
    					if(grandPere!=undefined){
    						try{
    							var urlGP = grandPere.location.toString();
    						}
    						catch(e){
    							var urlGP = window.opener.location.toString();
    						}
    						if(urlGP.indexOf('FicheSocieteComparaison')!='-1') interCompar = '1';
    					}
    					//si on vient de l'interface de comparaison
    					if(interCompar=='1'){
    						document.getElementById('<?=$idForm?>').submit();
    						for(i=0; i<langues.length; i++){
    							lg = langues[i];
    							if( bulle = window.opener.document.getElementById('bubulle_<?=$idprod?>_'+lg) ){
    								bulle.innerHTML = nl2br(monIDP[lg]);
        						}
    							if( txt = window.opener.document.getElementById('txt_<?=$idprod?>_'+lg)){
    								if(longueurIDP[lg] > 0) {
    									txt.src = img_url_base+'/txt-ok.gif';
    		    					}
    		    					else{
    		    						txt.src = img_url_base+'/txt-no.gif';
    		    					}
    							}
    						}
    					}
    					else{
    						modif_opener();
    						document.getElementById('<?=$idForm?>').submit();
    					}
    			}
    		}

    		function modif_opener() {
    			var textIdp;
    			if(window.opener != undefined) {
    				Wopen = window.opener;
    			}
    			for(i=0; i<langues.length; i++){
    				lg = langues[i];
					var change_src = img_url_base+'/txt-no.gif';
    				if(longueurIDP[lg] > 0){
    					textIdp = document.getElementById("ElementProduct[<?=$ext?>]["+lg+"][<?=$idprod?>][IDPTexte"+lg+"]").value.replace(new RegExp(/\n/g), '<br />');
    					change_src = img_url_base+'/txt-ok.gif';
    					if(window.opener != undefined) {
    						Wopen.$("#bubulle_<?=$idprod?>_"+lg).html('<div class="productIDPTxtNotice">'+textIdp+'</div>');
    					}
    				}else{
        				if(window.opener != undefined) {
    						Wopen.$("#bubulle_<?=$idprod?>_"+lg).html("");
        				}
    				}
    				if(window.opener != undefined) {
    					Wopen.$(".productText #img_txt_<?=$idprod?>_"+lg).attr('src',change_src);
						Wopen.$("li#product_<?=$idprod?> #img_txt_<?=$idprod?>_<?=Application::getLanguage()?>").attr('src',change_src);
    				}
    			}
    		}
		    //]]>
		</script>

        <?=$waitSearch->getHtmlHead()?>
		<title>IDP</title>
	</head>

	<body style="text-align:center;">
    	<?=$waitSearch->getHtmlBody()?>
        <?=$objForm->PrintForm(false, $br)?>
        <?=$waitSearch->cacher()?>
        <form action="productBackOffice.php" method="post" id="viewIDP" name="viewIDP" target="newwin">
        <input type=hidden name="currentIDP" value="" id="currentIDP">
        <input type=hidden name="idprod" value="<?=$idprod?>" >
        <input type=hidden name="s" value="<?=$s?>" >
        <input type=hidden name="ext" value="<?=$ext?>" >
        <input type=hidden name="w" value="<?=$w?>" >
        <input type=hidden name="droit" value="<?=$droit?>" >
        <input type=hidden name="l" value="<?=$l?>" >
        <input type=hidden name="popup" value="Product_Preview" >
        <input type=hidden name="lgDem" value="" id="lgDem">
        </form>
	</body>
</html>