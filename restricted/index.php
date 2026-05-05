<?php
/*
 * NOTE: ce script ne doit plus être explicitement appelé via les autres pages des FO et BO.
 * Néanmoins on conserve ce fichier dans le cas où certains clients auraient conservé l'url directe à cette interface pour faire la redirection vers la nouvelle page.
 */

require_once("/home/dirind/www/".$SITE_NAME."/scripts/traitement_global/Application.class.php");

// On redirige vers la nouvelle interface Java.
$urlHelper = Application::getIocComponent('UrlHelper');

// On force que l'anglais en cas de langue étendue.
if (TRUE === LanguageEnum::isExtended($l)) {
    $l = LanguageEnum::getDefault();
}

$baseUrl = $urlHelper->getBaseUrlForSiteLang(LanguageEnum::getDefault(), WebContextManagerImpl::getSiteId(), "secure", "https");
$url = $baseUrl . '/statsco-backoffice/views/synthesis.xhtml';
$parameters = array(
    's' => $s,
    'w' => $w,
    'lang' => $l
);

$url .= '?' . http_build_query($parameters);
HTTPStatus(301, $url);