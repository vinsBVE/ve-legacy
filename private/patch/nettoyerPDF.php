<?php
/*
 Script de nettoyage de PDF Repository
 Utilisation: php -q -f /home/dirind/www/www/private/patch/nettoyerPDF.php di www
*/


ini_set("max_execution_time","0");
if( !isset($SITE_ID) && $argv[1] ) $SITE_ID = $argv[1];
if( !isset($SITE_NAME) && $argv[2] ) $SITE_NAME = $argv[2];

include_once("/home/dirind/www/".$SITE_NAME."/scripts/cookies.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibString.class.php");

define('REPOSITORY_PATH', '/home/dirind/www/'.$SITE_NAME.'/pdf/repository_'.$SITE_ID.'/');
//define('REPOSITORY_PATH', '/home/dirind/www/'.$SITE_NAME.'/pdf/vo_'.$SITE_ID.'-old/');
//define('REPOSITORY_PATH', '/home/dirind/www/'.$SITE_NAME.'/pdf/vo_'.$SITE_ID.'/');


/*
 * Script de nettoyage de PDF Repository
 */



//PHASE 1: ON SUPPRIME TOUS LES DOSSIERS PDF QUI CORRESPONDENT A UNE SOCIETE INEXISTANTE
echo "\n".'ACTION 1 Suppression des repertoires de sociétés inexistantes en base';
//on récupère la liste des id de societes
$sql = 'SELECT ID FROM Societe;';
$rep = mysql_load_balanced_query($sql);
$tabIdSociete = array();
while($lig=mysql_fetch_assoc($rep)){$tabIdSociete[]=$lig['ID'];}
//on remplit le tableau finale allant de 0 à l'id maximum
$tabFinal = range(0, max($tabIdSociete));
//on soustrait le tableau des id existant au tableau remplit artificiellement: on obtient un tableau avec toutes les société inexistantes
//note: mauvais algo car on ne supprime pas les société inexistantes ayant un id superieur au max des id existant,
//mais il ne nécéssite pas d'acces disque pour la determination
$tabSocieteInexistantes = array_diff($tabFinal, $tabIdSociete);
$size=0;
//pour chaque société inexistante
foreach($tabSocieteInexistantes as $id){
	//on vérifie que le chemin déterminé existe et soit bel et bien un répertoire
	if(is_dir(REPOSITORY_PATH.$id.'/')){
		$size+=getSize(REPOSITORY_PATH.$id);
		echo "\nsudo -u dirind rm -rf ".REPOSITORY_PATH.$id.";";
		PHPExec::run("sudo -u dirind rm -rf ".REPOSITORY_PATH.$id, $out, $err);
	}
}
echo "\n".LibString::humanReadableFileSize($size)."\n";





//PHASE 2: Nettoyage de la racine du repository
//on récupère la liste des répertoire du répository
echo "\n".'ACTION 2 Suppression des pdf à la racine du répository';
$liste = scandir(REPOSITORY_PATH);
$fichierASupprimer = array();
$dossierSociete = array();
$size=0;
//pour chaque élément
foreach($liste as $nom){
	//si c'est un fichier à supprimer sur la racine
	if(preg_match('/^.*\.pdf$/i', $nom)){
		echo "\n sudo -u dirind rm -f ".REPOSITORY_PATH.$nom.";";
		PHPExec::run("sudo -u dirind rm -f ".REPOSITORY_PATH.$nom, $out, $err);
		$size+=filesize(REPOSITORY_PATH.$nom);
	}
	//pour la phase 3: si c'est un répertoire société, on accumule
	if(is_dir(REPOSITORY_PATH.$nom)){
		if(preg_match('/^[0-9]+$/i', $nom)){
			$dossierSociete[] = $nom;
		}
	}
}
echo "\n".LibString::humanReadableFileSize($size)."\n";




//PHASE 3: Suppression des pdf inexistants dans les repertoires societe 
echo "\n".'ACTION 3 Suppression des pdf inexistant en base dans les repertoires societe';
$size = 0;
//pour chaque repertoires société...
foreach($dossierSociete as $nom){
	$listIdPDF = array();
	//on récupère la liste des PDF de cette société
	$sql = "SELECT ID FROM PDF WHERE IDSociete = ".$nom.";";
	$rep = mysql_load_balanced_query($sql);
	while($lig=mysql_fetch_assoc($rep)){
		$listIdPDF[]=$lig['ID'];
	}
	$listeFichier = scanDir(REPOSITORY_PATH.$nom);
	//pour chaque fichier du répertoire société courant...
	foreach($listeFichier as $nomFichier){
		//si l'élément est bien un des fichiers associés au PDF
		if(preg_match('/^[0-9]+_[0-9]+[a-z]*\.(txt|pdf|jpg)$/', $nomFichier)){
			//si ce n'est pas un PDF en base
			if(	!preg_match('/([^0-9]?'.implode('[^0-9].*)|(', $listIdPDF).'[^0-9].*)/', $nomFichier)
				&& $nomFichier!='.'
				&& $nomFichier!='..'){
				//on supprime
				echo "\n sudo -u dirind rm -f ".REPOSITORY_PATH.$nom.'/'.$nomFichier.";";
				PHPExec::run("sudo -u dirind rm -f ".REPOSITORY_PATH.$nom.'/'.$nomFichier, $out, $err);
				$size+=filesize(REPOSITORY_PATH.$nom.'/'.$nomFichier);
			}
		}
	}
}
echo "\n".LibString::humanReadableFileSize($size)."\n";




//PHASE 4: Suppression des pdf dans les repertoires societe 
echo "\n".'ACTION 4 Suppression des pdf non répertoriés en base dans les repertoires societe';
$size = 0;
$listIdPDF = array();
$listSociete = array();
//on prend tous les id societe qui possèdent au moins 1 PDF Deleted
$sql = "SELECT DISTINCT IDSociete FROM PDF WHERE PDFStatus = 'Deleted';";
$rep = mysql_load_balanced_query($sql);
$tot = mysql_num_rows($rep);
$cpt = 0;
//pour chaque id societe...
while($lig=mysql_fetch_assoc($rep)){
	$cpt++;
	$listIdPDF = array();
	$couvertures = array();
	$soc = $lig['IDSociete'];
	$listeFichier = scanDir(REPOSITORY_PATH.$soc);
	//on prend tous les ID PDF de cette societe + le numero de la page de couverture
	$sql2 = "SELECT ID, IDSociete, PageCouv FROM PDF WHERE IDSociete=".$soc." AND PDFStatus = 'Deleted';";
	$rep2 = mysql_load_balanced_query($sql2);
	while($lig2=mysql_fetch_assoc($rep2)){
		$listIdPDF[] = $lig2['ID'];
		$couvertures[$lig2['ID']] = $lig2['ID'].'_'.$lig2['PageCouv'].'.jpg';
	}
	//echo "\n"."Societe ".$soc.", progression $cpt/$tot ".ceil($cpt*100/$tot)."%, ".count($listeFichier)." fichiers dans ".REPOSITORY_PATH.$soc.", ".LibString::humanReadableFileSize($size)." gagnés";	
	//pour chaque fichier du répertoire société courant
	foreach($listeFichier as $nomFichier){
		if($nomFichier!='.' || $nomFichier!='..'){
			//s'il ne s'agit pas d'une couverture
			if(in_array($nomFichier, $couvertures)){
				//echo "\ncouverture ".REPOSITORY_PATH.$soc.'/'.$nomFichier." conservée";
			}
			//s'il s'agit d'un des produits deleted
			elseif(	preg_match('/(^'.implode('[^0-9].*$)|(^', $listIdPDF).'[^0-9].*$)/', $nomFichier)){
				$size+=filesize(REPOSITORY_PATH.$soc.'/'.$nomFichier);
				echo "\nsudo -u dirind rm -f ".REPOSITORY_PATH.$soc.'/'.$nomFichier.';';
				PHPExec::run("sudo -u dirind rm -f ".REPOSITORY_PATH.$soc.'/'.$nomFichier, $out, $err);
			}
		}
	}
}
echo "\n".LibString::humanReadableFileSize($size)."\n";



function getSize($nom){
	$out = array();
	PHPExec::run('du -cb '.$nom.' | grep total', $out, $err);
	if(!$err){
		preg_match('/([0-9]+)\s*/', $out[0], $matches);
		$return = intval($matches[1]);
	}
	else{
		$return = 0;
	}
	return $return;
}
?>
