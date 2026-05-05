<?php
/*
Exemple pour synchroniser tout à partir du répertoire 'private/':
php -q -f /home/dirind/www/devc/private/tools/synchro/synchro.php '/home/dirind/www/preprod/' 'private/' '/home/dirind/www/devc/'  '^.*\.svn$|*|^.*\.mine$|*|^.*\.php\.r.*$|*|^.*\.r[0-9]*$|*|^.*\/(cache|dico|images|video)_(di|ne|ae)$|*|^.*\/pdf$|*|^.*\/private\/phpMyAdmin.*$|*|^.*\/cache$'

ou

http://devc.directindustry.com/private/tools/synchro/synchro.php?chemAbsRef=/home/dirind/www/preprod/&chemRelRefColles=private/&chemAbsDest=/home/dirind/www/devc/&regExpCollees=^.*\.svn$|*|^.*\.mine$|*|^.*\.php\.r.*$|*|^.*\.r[0-9]*$|*|^.*\/(cache|dico|images|video)_(di|ne|ae)$|*|^.*\/pdf$|*|^.*\/private\/phpMyAdmin.*$|*|^.*\/cache$


Exemple pour synchroniser les fichiers de 'restricted/' (sans les sous-répertoires), et tout à partir du répertoire 'private/':
php -q -f /home/dirind/www/devc/private/tools/synchro/synchro.php '/home/dirind/www/preprod/' 'private/|*|restricted/.' '/home/dirind/www/devc/'  '^.*\.svn$|*|^.*\.mine$|*|^.*\.php\.r.*$|*|^.*\.r[0-9]*$|*|^.*\/(cache|dico|images|video)_(di|ne|ae)$|*|^.*\/pdf$|*|^.*\/private\/phpMyAdmin.*$|*|^.*\/cache$'

ou

http://devc.directindustry.com/private/tools/synchro/synchro.php?chemAbsRef=/home/dirind/www/preprod/&chemRelRefColles=private/|*|restricted/.&chemAbsDest=/home/dirind/www/devc/&regExpCollees=^.*\.svn$|*|^.*\.mine$|*|^.*\.php\.r.*$|*|^.*\.r[0-9]*$|*|^.*\/(cache|dico|images|video)_(di|ne|ae)$|*|^.*\/pdf$|*|^.*\/private\/phpMyAdmin.*$|*|^.*\/cache$


arguments:
[1] : chemin ABSOLU du référentiel (de la forme "/x/y/z/")
[2] : liste de chemins RELATIFS des répertoires à synchroniser (de la forme "a/b/.|*|a/c/d/") (separation: "|*|")
[3] : chemin ABSOLU de l'environnement à synchroniser
[4] : (argument optionnel) expressions rationnelles (preg): filtre négatif (sur url absolue) pour ignorer certains fichers du référentiel (separation: "|*|")

*/

//inclusions
///////////////////////////////////////////////////////////////
include_once("/home/dirind/www/".$SITE_NAME."/private/tools/synchro/synchro.inc.php");


//Initialisations
///////////////////////////////////////////////////////////////
$messageHelp = "ERREUR!

USAGE:
synchro.php <chemin_absolu_du_referentiel> <chemin_relatif_du_repertoire_a_synchroniser> <chemin_absolu_de_l'environnement_a_synchroniser> [recursivite (0 ou 1)] [expressions_rationelles_de_filtrage]

arguments:
[1] : chemin ABSOLU du referentiel (de la forme \"/x/y/z/\")
[2] : chemin RELATIF du repertoire à synchroniser (de la forme \"a/b/.|*|a/c/d/\") (separation: \"|*|\")
[3] : chemin ABSOLU de l'environnement à synchroniser (de la forme \"/u/v/w/\")
[4] : expressions rationnelles (preg): filtre negatif (sur url absolue) pour ignorer certains fichers du referentiel (separation: \"|*|\") (argument optionnel)

";
//parametres obligatoire
$reRepCourant = '^.*\.{1,2}$';

$chemAbsRef 		= $_GET['chemAbsRef'];
$chemRelRefColles	= $_GET['chemRelRefColles'];
$chemAbsDest 		= $_GET['chemAbsDest'];
$regExpCollees		= stripslashes($_GET['regExpCollees']);



//algo
///////////////////////////////////////////////////////////////
//chargement des filtres
$separateur = "|*|";
$filtres = explode($separateur,$reRepCourant.$separateur.$regExpCollees);
$filtres = array_diff($filtres, array('')); //fait sauter les cases vides du tableau
//on parcours l'arbre référant (référentiel) en testant différences entre fichiers et absences de fichiers
$arbre = array();
$tabChemRelRef = explode($separateur, $chemRelRefColles);
$tabChemRelRef = array_diff($tabChemRelRef, array(''));//fait sauter les cases vides du tableau
foreach($tabChemRelRef as $chemRelRef){
	$derniereLettre = mb_substr($chemRelRef, -1, 1, PROJECT_CHARSET);
	if($derniereLettre=='.'){
		$recursif = false;
		$chemRelRef = mb_substr($chemRelRef, 0, -1, PROJECT_CHARSET);
	}
	else{
		$recursif = true;
	}
	//echo ">>>>parcoursProfondeur($chemAbsRef, $chemRelRef, $chemAbsDest, $filtres, $recursif, $arbre, 'testeDifferenceEtAbsences');\n";
	parcoursProfondeur($chemAbsRef, $chemRelRef, $chemAbsDest, $filtres, $recursif, $arbre, 'ref2dest');
	//on parcours l'arbre référé (destination) en testant les absences (les différences, c'est déja fait)
//	echo ">>>>>parcoursProfondeur($chemAbsDest, $chemRelRef, $chemAbsRef, $filtres, $recursif, $arbre, 'testeSuppression'); \n";
	parcoursProfondeur($chemAbsDest, $chemRelRef, $chemAbsRef, $filtres, $recursif, $arbre, 'dest2ref');
	//attention les yeux: il y a une inversion: $chemAbsRef<==>$chemAbsDest !!! ça peut passer inaperçu
}
$arbre = trier($arbre);
echo arrayToXml($arbre, $filtres, array($chemAbsRef, $chemRelRefColles, $chemAbsDest, $regExpCollees));




?>
