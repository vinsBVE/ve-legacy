<?php
/**
 * Ticket 3430
 * Script aJax appelé par http://www.directindustry.fr/restricted/listeOutSourceurs.php?interfaceAdmin=1
 * Le paramêtre outSourcersFileNUpdateInterval de la table common.GlobalParameter est mis à jour.
 */
$newPeriod = intval($_POST['new_period_choice']);
$iocContainer = IOCManager::getContainerInstance();
$globalParameterService = $iocContainer->getComponent('GlobalParameterService');
$siteId = intval(WebContextManagerImpl::getSiteCommonId());
if ($globalParameterService->updateParameter('outSourcersFileNUpdateInterval', $newPeriod, $siteId)) {
    echo 'ok';
} else { 
    echo 'ko';
}
?>
