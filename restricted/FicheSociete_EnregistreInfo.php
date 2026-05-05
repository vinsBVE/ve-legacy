<?php
/**
* @theme Fiche Societe
* Enregistrement des données des champs de texte de la fiche societe
* automatiquement a la saisie dans la table ModifProduitStand
*
* @param : $type: nom du champ à enregistrer
* @param : $val : nouvelle valeur du champ!
* @param : $droit
* @param : $id : id du produit ou de la societe selon la table a modifier
*
*/
BackOffice::includeBFile('BClass/Modifiable/BClassProduct.class.php');
include "/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/OutilsDeModification.class.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/string.inc.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/restricted_auth.fun.php";

if( !has_right($s,$w,9999) ) {
	header("Location: /");
	die("");
}

$champs[$type] = htmlentities($val, ENT_COMPAT, PROJECT_CHARSET);
if (!$tool){
	$tools = new OutilsDeModification();
}
// Lorsque l'on vient de l'interface de comparaison, il faut l'indiquer a OutilsDeModification pour ne pas mettre la date de modif a jour
if (!empty( $droit ) && strtolower($droit)==='comp') {
	$profil = 'comp';
}

if (!$profil) {
	$profil = 'ON';
}

$prodActu = $tools->majModifProduitStand($s, $p, $champs, $profil);

// Si on a changé le champ 'Marque', on invalide le cache des doublons.
if ('Marque' == $type && 1 == $prodActu) {
    /* @var $duplicateProductService DuplicateProductService */
    $duplicateProductService = Application::getIocComponent('DuplicateProductService');
    $intCompanyId = TypeCaster::toInteger($s);
    $duplicateProductService->removeCachedDuplicateProductMap($intCompanyId, WebContextManagerImpl::getSiteBean()->getName());
}

if ('Ref' == $type && 1 == $prodActu) {
    $productRefToUpdate = $champs[$type]; 
    
    $siteName = WebContextManagerImpl::getContextBean()->getSiteBean()->getName();                                            
    $referenceAssoService = Application::getIocComponent('ReferenceAssociationService');
    $currentProductRef = $referenceAssoService->getReferenceListByProductId($p, $siteName);
    $productModification = Application::getIocComponent('ProductModificationService');

    $productModification->manageProductModification(Application::getContextBean(), TypeCaster::toInteger($s), $productRefToUpdate, $p,$scenarioId);

    $logMessage = "Liste des références avant : {$currentProductRef} / après : {$productRefToUpdate}";
                        
    // Log the action
    logAction($s, 'INTERNE', 'REF_PRODUCT', $p, 'MODIFICATION', $logMessage);
}

echo $prodActu;

?>