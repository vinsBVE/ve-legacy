<?php

/*
 * Created on 26 juin 08
 * Cron qui sauvegarde la repartition des statutTech / StatutCom par Cat pour un jour du moi donné
 *
 * Tout les 1er du moi on sauvegarde les données du mois précedent
 *
 *
 ************************************************************************************************************

	CREATE TABLE `StatsStatutComParSousCat` (
		`IDSousCat` INT UNSIGNED NOT NULL ,
		`Mois` INT UNSIGNED NOT NULL ,
		`Annee` INT UNSIGNED NOT NULL ,
		`StatutCom` VARCHAR( 255 ) NOT NULL ,
		`Nb` INT UNSIGNED NOT NULL DEFAULT '0',
		`MAJ` TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
	) ENGINE = MYISAM ;
	ALTER TABLE `StatsStatutComParSousCat` ADD PRIMARY KEY ( `IDSousCat` , `Mois` , `Annee` , `StatutCom` )  ;
	ALTER TABLE `StatsStatutComParSousCat`  COMMENT = 'Répartition des differents StatutCom par Mois' ;


	CREATE TABLE `StatsStatutTechParCat` (
		`IDCat` char(3) NOT NULL,
		`Mois` int(10) unsigned NOT NULL,
		`Annee` int(10) unsigned NOT NULL,
		`StatutTech` varchar(255) NOT NULL,
		`Nb` int(10) unsigned NOT NULL default '0',
		`MAJ` timestamp NOT NULL default CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP,
		PRIMARY KEY  (`IDCat`,`Mois`,`Annee`,`StatutTech`)
	) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='Répartition des differents StatutTech par Mois';


 ************************************************************************************************************
 *
 *
 */

error_reporting(E_ALL);

if((!isset($SITE_ID) or !$SITE_ID) and (!isset($SITE_NAME) or !$SITE_NAME) and $argv[1] and $argv[2]) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
}

//Le nom des bases
$bdd1 = $SITE_ID;
switch($SITE_ID){
	case 'di':
		$bdd2 = 'DirectIndustryDonnees';
	break;
	case 'ae':
		$bdd2 = 'ArchiExpoDonnees';
	break;
	case 'me':
		$bdd2 = 'MedicalExpoDonnees';
	break;
	case 'ne':
		$bdd2 = 'NauticExpoDonnees';
	break;
	case 'ag':
		$bdd2 = 'AgriExpoDonnees';
	break;
	case 'ar':
		$bdd2 = 'AeroExpoDonnees';
	break;
}

include("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
$mois = intval(date("m"));
$annee = intval(date("Y"));

echo '###PARAMS INPUT### $SITE_ID:'.$SITE_ID.' $SITE_NAME:'.$SITE_NAME.' $mois:'.$mois.' $annee:'.$annee."\n";
flush();
function getStatutCom() {
	global $bdd1, $bdd2;
	$data = array();
	//Les StatutCom
	$sql = '
			SELECT
				A.SubCat AS SousCatID,
				COUNT( DISTINCT A.RefFiche ) AS NB,
				A.StatuCom AS StatutCom
			FROM
				' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs A
			GROUP BY
				A.SubCat,
				A.StatuCom';
	echo $sql."\n";
	$result = mysql_load_balanced_query($sql);
	$nbresult = mysql_num_rows($result);
	echo $nbresult.' résultats'."\n";
	flush();

	if ($result and $nbresult > 0) {
		while ($row = mysql_fetch_assoc($result)) {
			$SousCatID = (int)$row['SousCatID'];
			if(!$SousCatID or is_null($SousCatID))	$SousCatID = '0';
			$StatutCom = $row['StatutCom'];
			if(!$StatutCom or is_null($StatutCom))	$StatutCom = 'Non renseigné';

			$NB = $row['NB'];
			if (!isset ($data[$SousCatID]))				$data[$SousCatID] = array ();
			if (!isset ($data[$SousCatID][$StatutCom]))	$data[$SousCatID][$StatutCom] = 0;
			$data[$SousCatID][$StatutCom] += $NB;
		}
	}else{
		$data = false;
	}
	return $data;
}



function getStatutTech(){
	global $bdd2;
	$data = array();
	//Les StatutTech
	$sql = '
		SELECT
			A.CatDefSite AS CatID1,
			A.Cat AS CatID2,
			COUNT( A.RefFiche ) AS NB,
			A.StatuTech AS StatutTech
		FROM
			' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs A
		GROUP BY
			A.Cat,
			A.CatDefSite,
			A.StatuTech
		';
	echo $sql."\n";
	$result = mysql_load_balanced_query($sql);
	$nbresult = mysql_num_rows($result);
	echo $nbresult.' résultats'."\n";
	flush();
	if ($result and $nbresult > 0) {
		while ($row = mysql_fetch_assoc($result)) {
			$CatID1 = $row['CatID1'];
			$CatID2 = $row['CatID2'];
			if((!$CatID1 or is_null($CatID1)) and (!$CatID2 or is_null($CatID2))){
				$CatID = '0';
			}else{
				if($CatID1 and $CatID2){
					$CatID = $CatID1;
				}elseif($CatID1 and !$CatID2){
					$CatID = $CatID1;
				}elseif(!$CatID1 and $CatID2){
					$CatID = $CatID2;
				}
			}

			$StatutTech = $row['StatutTech'];
			if(!$StatutTech or is_null($StatutTech))	$StatutTech = 'Non renseigné';

			$NB = $row['NB'];
			if (!isset ($data[$CatID]))					$data[$CatID] = array ();
			if (!isset ($data[$CatID][$StatutTech]))	$data[$CatID][$StatutTech] = 0;
			$data[$CatID][$StatutTech] += $NB;
		}
	}else{
		$data = false;
	}
	return $data;
}

$data = array ();
echo '## Récupération des StatutCom  #############################'."\n";
$dataStatutCom  = getStatutCom();
echo '## Récupération des StatutTech #############################'."\n";
$dataStatutTech = getStatutTech();

//On remplie la base
echo '## Remplissage des tables      #############################'."\n";

/**************************************************************************************************************
 *                         StatutCom
 *************************************************************************************************************/
//On vide les tables pour le mois en cours
echo '## Vidage de la table StatsStatutComParSousCat pour le mois courant #############################'."\n";
$sql_delete = 'DELETE FROM StatsStatutComParSousCat WHERE Mois='.$mois.' AND Annee='.$annee;
echo $sql_delete."\n";
mysql_load_balanced_query($sql_delete);

$sql_insert = 'INSERT INTO StatsStatutComParSousCat(
					IDSousCat,
					Mois,
					Annee,
					StatutCom,
					Nb
				)
				VALUES';
$sql_insert_values = array();
foreach($dataStatutCom as $ID=>$statuts){
	foreach($statuts as $statutText=> $nb){
		$sql_insert_values[]='
				(
					'.$ID.',
					'.$mois.',
					'.$annee.',
					"'.addslashes($statutText).'",
					'.$nb.'
				)';
	}
}
$sql_insert = $sql_insert.implode(', ', $sql_insert_values);
//echo $sql_insert;
mysql_load_balanced_query($sql_insert);


/**************************************************************************************************************
 *                         StatutTech
 *************************************************************************************************************/
//On vide les tables pour le mois en cours
echo '## Vidage de la table StatsStatutTechParCat pour le mois courant #############################'."\n";
$sql_delete = 'DELETE FROM StatsStatutTechParCat WHERE Mois='.$mois.' AND Annee='.$annee;
echo $sql_delete."\n";
mysql_load_balanced_query($sql_delete);

$sql_insert = 'INSERT INTO StatsStatutTechParCat(
					IDCat,
					Mois,
					Annee,
					StatutTech,
					Nb
				)
				VALUES';
$sql_insert_values = array();
foreach($dataStatutTech as $ID=>$statuts){
	foreach($statuts as $statutText=> $nb){
		$sql_insert_values[]='
				(
					"'.$ID.'",
					'.$mois.',
					'.$annee.',
					"'.addslashes($statutText).'",
					'.$nb.'
				)';
	}
}
$sql_insert = $sql_insert.implode(', ', $sql_insert_values);
//echo $sql_insert;
mysql_load_balanced_query($sql_insert);

echo '##                           FIN                         ###'."\n";

?>
