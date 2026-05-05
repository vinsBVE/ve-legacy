<?php
require_once VE_COMMONS_PATH . 'core/ioc/IOCManager.class.php';
$IOCWebCacheContainer   = IOCManager::getContainerInstance();
$databaseConfigBean = $IOCWebCacheContainer->getComponent('DatabaseConfigBean');
$connectionParams = $databaseConfigBean->getConnectionParams('front_common');

// Attention à l'ordre : le MASTER, puis les éventuels SLAVES ...
$db_hosts = array($connectionParams['write']);
$db_cache = array($connectionParams['write']);
$db_di9 = array($connectionParams['write']);
$db_mail = array('mail.directindustry.com'); // Base postfix
?>
