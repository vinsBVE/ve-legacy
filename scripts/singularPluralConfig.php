<?php
if (!defined('SINGULAR')) {
	define("SINGULAR", 	1);
}
if (!defined('PLURAL')) {
	define("PLURAL", 	2);
}

/* Default values, used everywhere, BUT any key can define its own array :
   Example : 	'accueil_prodvideo' 			=> $defaultArraySgPl,
				'souscat_prodvideo'				=> array("url"=>PLURAL, "pagetitle"=>SINGULAR, "breadcrumb"=>PLURAL, "hx"=>SINGULAR),
*/

$defaultArraySgPl = array("url"=>PLURAL, "pagetitle"=>SINGULAR, "breadcrumb"=>SINGULAR, "hx"=>PLURAL);

$singularPluralConfig = array(
	//video
	'accueil_prodvideo' 			=> $defaultArraySgPl,
	'souscat_prodvideo'				=> $defaultArraySgPl,
	'recherche_cat_prodvideo'		=> $defaultArraySgPl,
	'rechercheFiltre_prodvideo'		=> $defaultArraySgPl,
	'recherche_prodvideo'			=> $defaultArraySgPl,

	//soc | company
	"soc_old"						=> $defaultArraySgPl,
	"soc"							=> $defaultArraySgPl,
	"liste_soc"						=> $defaultArraySgPl,

	//product
	"standListOtherProduct"			=> array("url"=>PLURAL, "pagetitle"=>SINGULAR, "breadcrumb"=>SINGULAR, "hx"=>SINGULAR),

	"accueil"						=> $defaultArraySgPl,
	"cat_aucune"					=> $defaultArraySgPl,
	'recherche_cat'					=> $defaultArraySgPl,
	"souscat"						=> $defaultArraySgPl,

	//static
	"watch"							=> $defaultArraySgPl,
	"links"							=> $defaultArraySgPl,
	"stat2"							=> $defaultArraySgPl,

	//Search = /tab/
	'rechercheSoc'					=> $defaultArraySgPl,
	'rechercheFiltre' 				=> $defaultArraySgPl,
	'recherche' 					=> $defaultArraySgPl,
	'rechercheFiltre_kwref'			=> $defaultArraySgPl,
	'recherche_kwref'				=> $defaultArraySgPl,

	"standListOtherExhibition"		=> $defaultArraySgPl,
	"standListOtherExhibitionOld"	=> $defaultArraySgPl,

	'default'						=> $defaultArraySgPl
	);
