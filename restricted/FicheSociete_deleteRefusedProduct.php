<?php
/**
 * Supprime tous les produits non éligibles sélectionnés (sans concept).
 * 
 * 
 */
require_once VE_COMMONS_CONFIG_PATH . 'enums/VeApplicationEnum.class.php';


if ( empty($s) ) {
    echo "0";
    die();
}

global $__GLOB__;

//récuperation du client vers product-ws
$productManagementService = Application::getIocComponent('ProductManagementService');

// Appel au WS java (via ProductManagementService)
$result = $productManagementService->deleteRefusedProducts(
    Application::getContextBean(), 
    $s, 
    $refusedProducts,
    VeApplicationEnum::getApplicationName(VeApplicationEnum::PHP_ADMIN)
);
if( TRUE === $result ) {
    echo "OK";
} else {
    echo "KO";
}

?>