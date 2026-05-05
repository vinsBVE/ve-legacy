<?php
if(!isset($idSite)){
    $idSite = Application::getSiteId();
}

include_once Application::getPathBeginning() . '/scripts/cookies.fun.php';

require_once VE_COMMONS_PATH . 'core/ioc/IOCManager.class.php';
$IOCWebCacheContainer   = IOCManager::getContainerInstance();
$databaseConfigBean = $IOCWebCacheContainer->getComponent('DatabaseConfigBean');
$connectionParams = $databaseConfigBean->getConnectionParams('front_'.$idSite);

$tabServeurs["SQLSite"] = $connectionParams['write'];
$tabServeurs["SQLAdmin"] = $connectionParams['write'];
?>
