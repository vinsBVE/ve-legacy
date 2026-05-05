<?php
/**
 * @addtotheme FicheSocieteComparaison
 * FicheSocieteComparaison/index.php :
 * Script chargé de l'affichage de l'interface de comparaison et de l'enregistrement des validations DI
 * On s'appuie surtout sur la classe ComparModifStand.
 */
global $__GLOB__;
// initialisation des variables
$s = empty($_REQUEST["s"]) ? 1 : (int)$_REQUEST["s"];
$w = empty($_REQUEST["w"]) ? '' : $_REQUEST["w"];
$droit = empty($_REQUEST["droit"]) ? '' : $_REQUEST["droit"];
// Interface de comparaison
if( !empty($s) && !empty($w) ){
    require_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/FicheSocieteComparaison/ComparModifStand.class.php");
    // instanciation de l'objet, ne fait qu'initialiser les propriétés.
    $comp = new ComparModifStand($s,$w,$droit);

    // Un fois que l'on a récupéré la liste des produits en doublon depuis le cache (en cas de rechargement de la page).
    // On le supprime au cas où il y aurait de nouvellee modifs à apporter (par ex. des specs ou des features changées depuis le scenario-backoffice).
    $duplicateProductService = $comp->getDuplicateProductService();
    $duplicateProductService->removeCachedDuplicateProductMap($s, WebContextManagerImpl::getSiteBean()->getName());

// verification login passwd
    ob_start();
    $comp->hasRight();
    $html_hasRight = ob_get_clean();
    // Gestion de la soumission du formulaire.
    if ( $_REQUEST['laction'] == "save" ) {
        // Gestion des actions valider/basculer, valider/mail, et annuler.
        $comp->action($_POST);
    }
    elseif( $_REQUEST['laction'] == "fiche_societe" ) {
        header("Location: /restricted/FicheSociete.php?s=".$s."&w=".$w."&droit=".$droit.(empty($_REQUEST['AFFICH_REPORT']) ? '' : "&AFFICH_REPORT=".$_REQUEST['AFFICH_REPORT']));
        die();
    }
    // Info de debug
    $__GLOB__->NoteDebug->Calque();
    echo $__GLOB__->NoteDebug->Wiki('comparaison_produit', 2);

    // Affichage de la page si $comp->action() ne s'est pas chargée de rediriger.
    echo $comp->getHtml();
    // Info de debug
    $__GLOB__->NoteDebug->Affiche();
}
else{
    trigger_error('impossible d\'afficher l\'interface de comparaison, pas assez de paramètres fournis', E_USER_ERROR);
}
?>
