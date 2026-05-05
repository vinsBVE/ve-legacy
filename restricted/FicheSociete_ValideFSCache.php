<?php
ini_set("max_execution_time",7200);
/**
 * @addtotheme FicheSociete Fiche Societe
 * Fichier destiné à lancer l'enregistrement définitif des modifications d'un stand.
 * Ce qui consiste à :
 *  - On produit le code de la fiche comparaison et on l'enregistre.
 *  - Ce qui nous fournit les données pour l'enregistrement.
 *  - Mise à jour des tables Societe et Produit.
 *  - Nettoyage des tables ModifProduitStand et ModifSocieteStand.
 *  - Copie/Nettoyage des images produits et logo société
 *  - On fait l'aspiration avec les liens IDP pour tous les produits de la societe.
 *  - On recherche les traductions .
 *  - On recrée le cache objet société et produit, ainsi que le cache html du stand.
 *  - On va sur le site en ligne.
 *  .
 *
 * Affiche les différentes actions effectuées
 * @sa Utilise la classe FicheSocieteComparaison/EnregistreModifStand.class.php
 * @sa et la classe FicheSocieteComparaison/ComparModifStand.class.php
 */
require_once Application::getPathBeginning() . '/restricted/traceComparaison.php';
include_once Application::getPathBeginning() . '/scripts/utils.fun.php';

_traceComparaisonMessage( Application::getSiteId(), "ZZ", "Démarrage de la comparaison !!");

//formulaire de liste des modifs effectuées.
if((!$action || 3 == $action)) {
    _traceComparaisonMessage( Application::getSiteId(), "ZZZZZ", "action non définie ou égal à 3 - inclus ActionModif" . var_export($action, TRUE) );
    include Application::getPathBeginning() . '/restricted/FicheSociete_ActionModif.php';
    exit;
}

include_once Application::getPathBeginning() . '/restricted/Items/Announcer/ItemAnnouncer.class.php';
require_once Application::getPathBeginning() . '/restricted/lib/LibProduct.class.php';
/*
 * On commente la réaffectation de $l dans la langue de la societe
 * Pour ne pas perdre les cookie du domaine (VE_USER pour l'identification)
 * $l = $tools->getChampsSocieteActualise($s, 'Langue');
*/
global $__GLOB__;
// initialisation des variables
$s = (int)$_REQUEST["s"];
$w = $_REQUEST['w'];
$droit = $_REQUEST['droit'];
$droitChk = $_REQUEST['droitChk'];
if(isset($_REQUEST['majDate'])) {
    $majDate = $_REQUEST['majDate'];
}
else if(isset($_REQUEST['no_date'])) {
    $majDate = $_REQUEST['no_date'];
}
else {
    $majDate = '0';
}

_traceComparaisonMessage( Application::getSiteId(), $s, "Démarrage de la comparaison !!");

if ( empty($s) || empty($w) || empty($droit) ) {
    die("Paramètre(s) manquant(s) (id société, passwd ou type de profil), éxécution impossible.");
}

_traceComparaisonMessage( Application::getSiteId(), $s, "Après vérif params");

require_once Application::getPathBeginning() . '/restricted/FicheSocieteComparaison/ComparModifStand.class.php';
$comp = new ComparModifStand($s,$w,$droit, TRUE);
// on produit le code de la fiche comparaison pour que tout soit correctement initialisé
$codeArchive = $comp->getHtml();
// si on ne vient pas d'une validation de l'interface de comparaison.
if ( $from_page != 'comp' ) {
    // on récupère les élément valides et invalides de la fiche de comparaison pour faire une validation
    $form['invalide'] = join( ",", $comp->getInvalide());
    $form['valide'] = join( ",", $comp->getValide());
    $redirect = false; // je ne veux pas etre redirigé après le nettoyage.
    // nettoyage de la fiche comparaison comme si on avait validé depuis cette interface
    $comp->action($form, $redirect);
    // pour etre sur d'avoir les mise à jour liste de produits ect...
    $comp->getHtml();
}

// Un fois que l'on a récupéré la liste des produits en doublon depuis le cache (en cas de rechargement de la page).
// On le supprime au cas où il y aurait de nouvellee modifs à apporter (par ex. des specs ou des features changées depuis le scenario-backoffice).
$duplicateProductService = $comp->getDuplicateProductService();
$duplicateProductService->removeCachedDuplicateProductMap($s, WebContextManagerImpl::getSiteBean()->getName());
?>
<html>
<head>
    <title>Valider dans cache</title>
    <script type="text/javascript">
        //<![CDATA[
        function fermer(){
            setTimeout("hide_waitsearch();",10000);
        }

        function hide_waitsearch(){
            if(document.layers){ //NN4
                document.waitsearch.visibility="hidden";
            }
            if(document.all){ //IE
                document.all.waitsearch.style.visibility="hidden";
            }
            if(!document.all && document.getElementById){ //NN6
                document.getElementById("waitsearch").style.visibility="hidden";
            }
        }
        //]]>
    </script>
    <style>
        body{
			font-family:Verdana;
			font-size: 10px;
			color: black;
            background-color: #FAFAFA;
        }
    </style>
</head>
<body>
<?php
$__GLOB__->NoteDebug->Calque();
$__GLOB__->NoteDebug->Comment("\$_REQUEST = " . var_export($_REQUEST,TRUE));
?>
    <div id="waitsearch" style="position:absolute; left:0px; top:0px; width:100% ; height:100% ;  z-index:2; border: 0px none #000000 " >
        <table border="0" width="100%" height="100%">
            <tr>
                <td width="100%" height="100%"><p align="center" valign="middle"><small><font face="Arial" color='#0000FF'>Calcul en cours... Veuillez patienter</font></small></p>
                <p align="center"><img src="/images_<?php echo $__GLOB__->SITE_ID(); ?>/2ai/wait.gif"></td>
            </tr>
        </table>
    </div>
<?php
// une fois le code html produit on est sur d'avoir toutes les infos qu'il nous faut
// Récupération des données
$listProduit = $comp->getListeProduit();
$listModifProduit = $comp->getListeModifProduit();
$listModifSociete = $comp->getModifSociete();

_traceComparaisonMessage( Application::getSiteId(), $s, "** Modifs produits : " . var_export($listModifProduit, TRUE));
_traceComparaisonMessage( Application::getSiteId(), $s, "** Modifs societe  : " . var_export($listModifSociete, TRUE));
_traceComparaisonMessage( Application::getSiteId(), $s, "** Taille stand    : " . sizeof($listProduit));

if (TRUE ===  empty($listModifProduit) && TRUE === empty($listModifSociete) ) {
    // on va sur la fiche societe
?>
    <script type="text/javascript">
        //<![CDATA[
        hide_waitsearch();
        alert('Aucune modification à enregistrer... - Redirection sur la fiche Société');
        window.location = "http://<?=make_url_site($l)?>/restricted/FicheSociete.php?s=<?=$s?>&w=<?=$w?>&droit=<?=$droit?>";
        //]]>
    </script>
<?php
    exit;
}
require_once Application::getPathBeginning() . '/restricted/FicheSocieteComparaison/EnregistreModifStand.class.php';

// DEBUG - LOG
_traceComparaisonMessage( Application::getSiteId(), $s, "Démarrage mise à jour validation");

$objRecModif = new EnregistreModifStand();
if($__GLOB__->SITE_NAME()=='www') {
	$objRecModif->setVerbose(1);// les sorties importantes (requetes, copie de fichier)
}
else{
	$objRecModif->setVerbose(3);// Max = toutes les sorties générées
}

/**************************************\
 * MISE A JOUR DES DONNEES ANNONCEURS *
\**************************************/
/*
*  on met à jour le champs DerniereMAJContenu de la table Annonceurs de la base "$site_label.Données"
*  SI la case à cocher "mettre à jour Date" est restée cochée

Ticket #2330
Debug un peu spécial: j'ai remonté cette portion de code, et elle DOIT rester AVANT la mise à jour de société.
ie. Quand les valeurs mise à jours dans la table société sont vides (exemple quand on vide le Groupe d'une société)
le Trigger placé sur la table Annonceurs copie les valeurs de Annonceur dans Societe. Pour ne pas toucher au trigger on RE-met à jour
*/
$modif = FALSE;
$itemAnnouncer = new ItemAnnouncer(array('RefFiche'=>$s));
$itemAnnouncer = $itemAnnouncer->retrieveAnnouncer($s);
if('1' == $majDate) {
    $companyId = TypeCaster::toInteger($s);
    $itemAnnouncer->setLastContentUpdateDate();
    // Reset des champs produits.isChecked.
    $productService = Application::getIocComponent('ProductService');
    $productService->resetIsCheckedFlagsByCompanyId($companyId, WebContextManagerImpl::getSiteId());

    echo "Mise à jour de la date sur " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs.DerniereMAJContenu<br>";
    $modif= TRUE;

    // Récupération du service d'insertion des sources à synchroniser.
    $unsynchronizedCompanySourceService = Application::getIocComponent("UnsynchronizedCompanySourceService");

    if ("A outsourcer" == $itemAnnouncer->getStatuTech()) {
        $itemAnnouncer->setFolder('');
        if(0 == $itemAnnouncer->getIsOnline()) {
            $newTechnicalStatus = 'A mettre en ligne';
            $itemAnnouncer->setStatuTech($newTechnicalStatus);
            $unsynchronizedCompanySourceService->insertSource(Application::getContextBean(), $companyId, $newTechnicalStatus);
        }
        else if(-1 == $itemAnnouncer->getIsOnline()) {
            $newTechnicalStatus = '------';
            $itemAnnouncer->setStatuTech($newTechnicalStatus);
            $unsynchronizedCompanySourceService->insertSource(Application::getContextBean(), $companyId, $newTechnicalStatus);
        }
    } else {
        if ("En créa-client" == $itemAnnouncer->getStatuTech()) {
            $newTechnicalStatus = 'A mettre en ligne';
            $itemAnnouncer->setStatuTech($newTechnicalStatus);
            $unsynchronizedCompanySourceService->insertSource(Application::getContextBean(), $companyId, $newTechnicalStatus);
        }
    }
}
if('1' == $MAJ2010) {
	$itemAnnouncer->setMAJ2010("1");
	echo "MAJ full effectuée<br/>";
	$modif = TRUE;
}
else if('0' == $MAJ2010 && 'comp' != $from_page) {
	$itemAnnouncer->setMAJ2010("0");
	echo "MAJ full effectuée<br/>";
	$modif = TRUE;
}
if(TRUE === $modif) {
	$itemAnnouncer->save();
}
// DEBUG - LOG
_traceComparaisonMessage( Application::getSiteId(), $s, "Fin mise à jour annonceur");

/**********************************************\
 * VALIDATION DES MODIFICATIONS DE LA SOCIETE *
\**********************************************/
$objRecModif->validateCompanyModification($listModifSociete, $droit);

_traceComparaisonMessage( Application::getSiteId(), $s, "Fin mise à jour société (db)");
/*****************************************\
 * VALIDATION DES MODIFICATIONS PRODUITS *
\*****************************************/
try {
    $labelManager = Application::getLabelManager();
    $productManagementService = Application::getIocComponent('ProductManagementService');
    $language = Application::getLanguage();
    $siteId = WebContextManagerImpl::getSiteBean()->getId();
    foreach ( $listModifProduit AS $objProd ) {
        if ($objProd->deleted === 1) {
            $result = $productManagementService->checkProductInNewsletter(Application::getContextBean(), $objProd->ID);
            $duration = $result['newsletterCustodyDuration'];
            $replaceMap = new Map();
            // Boucle sur toutes les dates.
            foreach ($result['sendingDates'] as $value) {
                $replaceMap->add('sendingDates', $value);
            }

            // Si le produit peut être supprimé.
            if (TRUE === $result['canBeDeleted']) {
                // Valide les modifications d'un produit.
                $objRecModif->validateProductModification($objProd, $droit);
            } else {
                $replaceMap->add('newsletterCustodyDuration', $duration);
                $replaceMap->add('productId', $objProd->ID);
                $errorMessage = $labelManager->translate('bo_product_NotdeleteProduct_InNewsletter', $language, $siteId, $replaceMap);
                echo '<font size="+2">'. $errorMessage .'</font>';
            }
        } else {
            // Valide les modifications d'un produit.
            $objRecModif->validateProductModification($objProd, $droit);
        }
    }

    $duplicateMainImage = $objRecModif->getDuplicateMainImage();
    if (count($duplicateMainImage) > 0) {
        $message = "[EnregistreModifStand] Des doublons d'images principale ont été détectés dans les produits suivant de la société [$s] :\n"
            . implode(', ', $duplicateMainImage) . "\n";

            $logManager = Application::getLogManagerInstance();
            $logManager->logAndSendEmail(LogLevels::ERROR, $message);
    }

} catch (Exception $exc) {
    $message = "[EnregistreModifStand] Une erreur est survenue lors de la validatation d'un produit :\n
          Site: " . Application::getSiteId() . "\n
          Exception reçue : " . $exc->getMessage() . "\n
          StackTrace : " . $exc->getTraceAsString() . "\n";

        $logManager = Application::getLogManagerInstance();
        $logManager->logAndSendEmail(LogLevels::FATAL, $message);
    ?>
    <p>
        Une erreur est survenue à la validation d'un produit. La validation a été interrompue.
    </p>
    <p>Un email a été envoyé à l'exploitation.</p>
   <?php
}

_traceComparaisonMessage( Application::getSiteId(), $s, "Fin mise à jour produits (db)");

include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassCompany.class.php';
$ObjCompany= new BClassCompany($s);
$ObjCompany->ValidateItemAnnouncer();
$ObjCompany->logActionValidation();
unset($ObjCompany);

_traceComparaisonMessage( Application::getSiteId(), $s, " fin mise à jour ordres des sous-cats ?? (db)");

/*************************************************************\
 * SUPPRESSION DES ENTREES DANS LA TABLE : ModifSocieteStand *
\*************************************************************/
$objRecModif->cleanModifStand($s);

_traceComparaisonMessage( Application::getSiteId(), $s, "Fin cleanModifStand **** ");
/*****************************************\
 * MISE A JOUR DES VARNISH DE LA SOCIETE *
\*****************************************/
updateForceFlushFlag($s, Application::getSiteId());
/****************************\
 * REDIRECTION SUR LE STAND *
\****************************/
// on va sur le site en ligne
?>
<script type="text/javascript">
    //<![CDATA[
    hide_waitsearch();
    //]]>
    </script>
<?php
$droitChk = $_GET['droitChk'];
if($droitChk != 1){
?>
<script type="text/javascript">
    //<![CDATA[
   // window.location = "http://<?=make_url_site()?>/?s=<?=$s?>"; //&DEBUG=1  ne refait que la langue en cours donc ci dessus refait tout !
    //]]>
    setTimeout('window.location = "http://<?=make_url_site()?>/?s=<?=$s?>"',5000);
</script>
<?php
$__GLOB__->NoteDebug->Affiche();
}
else{
?>
<form name="redirect" action="/restricted/FicheSociete.php">
	<input type="hidden" name="s" value="<?=$s?>"/>
	<input type="hidden" name="w" value="<?=$w?>"/>
	<input type="hidden" name="provenance" value="comparaison"/>
	<input type="hidden" name="droit" value="on"/>
	<input type="hidden" name="majDate" value=<?=$majDate?> />
</form>
<script type="text/javascript">
//<![CDATA[
var tmp = 0;
setTimeout('document.redirect.submit()',500);
//]]>
</script>
<?php
}
?>
    </body>
</html>
