<?php
include_once "/home/dirind/www/www/restricted/BackOffice/BPage/BPage.class.php";
include_once "/home/dirind/www/www/restricted/restricted_auth.fun.php";
if (!isset($s)) {
    $s = BPage::getParameter('s');
}

if (!isset($w)) {
    $w = BPage::getParameter('w');
}

if (!isset($SITE_NAME)) {
    $SITE_NAME = 'www';
}

if (!isset($page_id)) {
    $page_id = preg_replace('£^.*/restricted/(.*).php£', '$1', Application::getScript());
}

include_once "/home/dirind/www/www/restricted/FicheSociete.inc.php";

if (!isset($fs)) {
    global $fs;
}

if ('stag' != mb_strtolower($droit, PROJECT_CHARSET)) {
    $contextPath = 'dealers-backoffice-client';
    $menuWebServiceConfigBean = Application::getIocComponent('MenuWebServiceConfigBean');
    $urlWebServiceMenu = $menuWebServiceConfigBean->getUrlMenuWebService();
    $paramWebService = Application::getSiteId() . '/'
            . Application::getLanguage() . '/'
            . $companyId . '/'
            . $userType . '/'
            . $appKey . '/';
    $webServiceMenuUrl = $urlWebServiceMenu . 'footer/' . $paramWebService;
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
}
?>
<?php
if ('di' == Application::getSiteId() && TRUE === BackOffice::isClient()) {
?>
<!-- Google Code for Balise de remarketing -->
<!-- Remarketing tags may not be associated with personally identifiable information or placed on pages related to sensitive categories. For instructions on adding this tag and more information on the above requirements, read the setup guide: google.com/ads/remarketingsetup -->
<script type="text/javascript">
/* <![CDATA[ */
var google_conversion_id = 1071056376;
var google_conversion_label = "qjjkCLia-QMQ-Ivc_gM";
var google_custom_params = window.google_tag_params;
var google_remarketing_only = true;
/* ]]> */
</script>
<script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
</script>
<noscript>
<div style="display:inline;">
<img height="1" width="1" style="border-style:none;" alt="" src="//googleads.g.doubleclick.net/pagead/viewthroughconversion/1071056376/?value=0&label=qjjkCLia-QMQ-Ivc_gM&guid=ON&script=0"/>
</div>
</noscript>
<?php
}
else if ('ae' == Application::getSiteId() && TRUE === BackOffice::isClient()) {
?>
<!-- Google Code for Balise de remarketing -->
<!-- Remarketing tags may not be associated with personally identifiable information or placed on pages related to sensitive categories. For instructions on adding this tag and more information on the above requirements, read the setup guide: google.com/ads/remarketingsetup -->
<script type="text/javascript">
/* <![CDATA[ */
var google_conversion_id = 1066183816;
var google_conversion_label = "52QgCOz3zgQQiNmy_AM";
var google_custom_params = window.google_tag_params;
var google_remarketing_only = true;
/* ]]> */
</script>
<script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
</script>
<noscript>
<div style="display:inline;">
<img height="1" width="1" style="border-style:none;" alt="" src="//googleads.g.doubleclick.net/pagead/viewthroughconversion/1066183816/?value=0&label=52QgCOz3zgQQiNmy_AM&guid=ON&script=0"/>
</div>
</noscript>
<?php
}
else if ('ne' == Application::getSiteId() && TRUE === BackOffice::isClient()) {
?>
<!-- Google Code for Backoffice Client -->
<!-- Remarketing tags may not be associated with personally identifiable information or placed on pages related to sensitive categories. For instructions on adding this tag and more information on the above requirements, read the setup guide: google.com/ads/remarketingsetup -->
<script type="text/javascript">
/* <![CDATA[ */
var google_conversion_id = 1071055476;
var google_conversion_label = "C6ZzCKTY3AMQ9ITc_gM";
var google_custom_params = window.google_tag_params;
var google_remarketing_only = true;
/* ]]> */
</script>
<script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
</script>
<noscript>
<div style="display:inline;">
<img height="1" width="1" style="border-style:none;" alt="" src="//googleads.g.doubleclick.net/pagead/viewthroughconversion/1071055476/?value=0&label=C6ZzCKTY3AMQ9ITc_gM&guid=ON&script=0"/>
</div>
</noscript>
<?php
}

else if ('me' == Application::getSiteId() && TRUE === BackOffice::isClient()) {
?>
<!-- Google Code for Balise de remarketing -->
<!-- Remarketing tags may not be associated with personally identifiable information or placed on pages related to sensitive categories. For instructions on adding this tag and more information on the above requirements, read the setup guide: google.com/ads/remarketingsetup -->
<script type="text/javascript">
/* <![CDATA[ */
var google_conversion_id = 1014587135;
var google_conversion_label = "CZMyCOHW_gMQ_73l4wM";
var google_custom_params = window.google_tag_params;
var google_remarketing_only = true;
/* ]]> */
</script>
<script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
</script>
<noscript>
<div style="display:inline;">
<img height="1" width="1" style="border-style:none;" alt="" src="//googleads.g.doubleclick.net/pagead/viewthroughconversion/1014587135/?value=0&label=CZMyCOHW_gMQ_73l4wM&guid=ON&script=0"/>
</div>
</noscript>
<?php
}
?>
