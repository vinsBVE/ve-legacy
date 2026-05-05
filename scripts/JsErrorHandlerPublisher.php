<?php
// Nommage de la transaction.
if (TRUE === extension_loaded('newrelic')) {
    newrelic_set_appname('javascriptErrorHandler');
} else {
    die();
}

// Recuperation des params.
$message = $_GET['m'];
$url     = $_GET['u'];
$line    = $_GET['l'];
$referer = $_SERVER['HTTP_REFERER'];
$navigateur = $_SERVER['HTTP_USER_AGENT'];

// Envoi vers newrelic.
if (TRUE === extension_loaded('newrelic')) {
    newrelic_notice_error("Erreur javascript sur l'url : " . $url);
    newrelic_add_custom_parameter('Url', $url);
    newrelic_add_custom_parameter('Message', $message);
    newrelic_add_custom_parameter('Ligne', $line);
    newrelic_add_custom_parameter('Page', $referer);
    newrelic_add_custom_parameter('Navigateur', $navigateur);
}

exit;
?>