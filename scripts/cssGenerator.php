<?php
/**
 * Fichier pour la génération des feuilles de style dynamiques.
 * 
 * Ce fichier est appellé en redirection depuis une rewriteRule
 * de apache pour toutes les urls du type /un/chemin/unFichier.css.php
 * 
 * RewriteRule  ^.*\.css\.php$  /scripts/cssGenerator.php [L]
 * 
 * On instancie seulement l'objet cssGenerator avec l'url du script appellé.
 * $_SERVER['SCRIPT_URI'] ne contient que le chemin du script et pas
 * la partie GET de l'url après le point d'interrogation.
 * 
 * L'url pour appeler le script peut cependant contenir des paramètres $_GET 
 * qui peuvent être utilisés directement avec leur nom (i.e. $_GET['maVariable'] peut
 * être récupéré avec $maVariable dans le script). Attention cependant, il ne s'agit pas
 * de variables globales mais seulement de variables connues dans le contexte de la
 * méthode qui génère le css dans l'objet CssGenerator (voir CssGenerator::__construct()).
 * 
 * Toutes les variables d'environnement virtualExpo ($SITE_NAME, $SITE_BGCOLOR etc... 
 * @see VirtualExpoEnvironnement) sont aussi disponibles.
 */

//pour phpMyAdmin on laisse Traitement Global gérer les css dynamiques
//sinon on n'a pas de styles pour phpmyadmin
if(preg_match("/phpMyAdmin/i",$_SERVER["SCRIPT_URL"])){
    //on laisse traitement global faire...
    $TraitementGlobalURL = $_SERVER["SCRIPT_URL"];
    include_once(dirname(__FILE__)."/TraitementGlobal.php");
    die();
}

// On inclut la classe CssGenerator
include(dirname(__FILE__) . '/CssGenerator.class.php');

// On regarde si on a demandé le marquage de la page.
$marker = false;
if (isset($_GET['marker'])) {
    $marker = true;	
}

// On instancie un CssGenerator en lui passant l'url du script appellé
$cssGenerator = new CssGenerator($_SERVER['SCRIPT_URL'], $marker);

// On donne le résultat
$cssGenerator->render();
?>
