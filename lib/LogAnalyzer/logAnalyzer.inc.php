<?php
/**
 * Fichier pour l'inclusion du module LogAnalyzer dans l'environnement
 * VirtualExpo. Vérifie si on a un SITE_NAME et gère les chemins d'inclusion
 * du module en conséquence.
 * 
 * ATTENTION: si on tourne hors de l'environnent global, la sauvegarde des résultat
 * d'analyse en base de donnée ne peut pas fonctionner.
 */

// A-t-on un objet global ?
if (isset($__GLOB__) and is_a($__GLOB__, 'GlobalVar')) {
	$basedir = '/home/dirind/www/' . $__GLOB__->SITE_NAME() . '/';
}
// A-t-on une variable globale ?
elseif (isset($SITE_NAME)) {
    $basedir = '/home/dirind/www/' . $SITE_NAME . '/';
}
// On a rien: calcul à partir de l'emplacement du fichier courrant
else {
    $basedir = dirname(__FILE__) . '/../../';
}

/**
 * Répertoire de base de "l'application" virtualExpo
 */
define('APP_BASEDIR', $basedir);
unset($basedir);

/**
 * Répertoire de base des classes LogAnalyzer
 */
define('LOGA_BASEDIR', APP_BASEDIR . 'lib/LogAnalyzer/classes/');



/**
 * Inclusion de la classe LogAnalyzer
 */
require_once(LOGA_BASEDIR . 'LogAnalyzer.class.php');
?>
