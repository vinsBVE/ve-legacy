<?php
include_once "/home/dirind/www/" . Application::getSiteName() . "/scripts/See.inc.php";
include_once "/home/dirind/www/" . Application::getSiteName() . "/restricted/BackOffice/BPage/BPage.class.php";
require_once VE_COMMONS_PATH . 'configs/enums/UserTypeEnum.class.php';
require_once VE_COMMONS_PATH . 'configs/enums/AppKeyMenuEnum.class.php';

if (!isset($page_id)) {
    $page_id = preg_replace('£^.*/restricted/(.*).php£', '$1', Application::getScript());
}

// Appel au webservice Java ApplicationMenu.
$urlArgs = Application::getCurrentUrlTool()->getArgs();
$companyId = (int)$urlArgs['s'];
$typePermission = BackOffice::getPermission();
// Type de user (STAG, CLIENT, ON, COMMERCIAL).
$userType = UserTypeEnum::getUserTypeForLegacy($typePermission);
$appKey = AppKeyMenuEnum::getAppKeyByPageId($page_id);
$isCommercial = 'false';
if (TRUE === BackOffice::isCommercial()) {
    $isCommercial = 'true';
}
$contextPath = 'dealers-backoffice-client';
$menuWebServiceConfigBean = Application::getIocComponent('MenuWebServiceConfigBean');
$urlWebServiceMenu = $menuWebServiceConfigBean->getUrlMenuWebService();
$paramWebService = Application::getSiteId() . '/'
        . Application::getLanguage() . '/'
        . $companyId . '/'
        . $userType . '/'
        . $companyId . '/'
        . $appKey . '/'
        . $isCommercial;
$webServiceMenuUrl = $urlWebServiceMenu . 'header/' . $paramWebService;
$httpClientManager = Application::getIocComponent('HttpClientManager');

try {
    $httpClientResponse = $httpClientManager->doRequest($webServiceMenuUrl, Zend_Http_Client::GET);

    if (200 !== $httpClientResponse->getStatus()) {
        throw new Exception('Impossible de charger le webService : ' . $webServiceMenuUrl);
    }

    echo $httpClientResponse->getContent();
} catch (Exception $e) {
    $arrParams = array('url' => $webServiceMenuUrl, 'response' => $httpClientResponse);
    throw new RestRequestResultException(
    __CLASS__, __METHOD__, 'Une erreur est survenu dans la réponse du WS: ' . var_export($arrParams, TRUE) . " \n", $e
    );
}
?>
<?php if (stripos(Application::getServerValue('HTTP_USER_AGENT'), 'MSIE 6.0')) { ?>
    <div class="user-message">
        <div class="warning">
            <?= Translate(2367, Application::getLanguage()) ?>
        </div>
    </div>
<?php
}

$labelManager = Application::getLabelManager();
$customerNotificationMessage = $labelManager->translate('bo_customer_notification', Application::getLanguage(),
                                                        Application::getSiteCommonId());

if (TRUE === ParametersValidator::isNotEmpty($customerNotificationMessage)) { ?>
        <div class="user-message">
            <div class="warning">
                <?= $customerNotificationMessage ?>
            </div>
        </div>
<?php }?>
