<?php
/*
 * Créé le 23 avr. 2009 par jeff
 * Un script qui mouline les tables de visites et balances des requètes de
 * modifications de structure.
 */
if (!$SITE_ID && !$SITE_NAME && $argv[1] && $argv[2]) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	$mode=$argv[3];
	if(!in_array($mode,array('Barbarian','Normal'))){
		die('Bad mode !! Normal or Barbarian');
	}
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
	include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibTableVisite.class.php");
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/time_func.php");
}
if(isset($argv[3])){
	$mode=$argv[3];
}
else{
	$idCompany=false;
}
if(isset($argv[4])){
	if($mode=='Barbarian'){
		$depart=$argv[4];
	}
	else{
		$idCompany=$argv[4];
	}
}
else{
	$idCompany=false;
}
/**
 * @return array() an array with array('CurrentID','OldID') for all request
 */
function retrievePairVisitor($idCompany){
	$result=array();
	$sqlRequest='
		SELECT Visiteur.ID,Visiteur.IDV_Redirect FROM Demande LEFT JOIN Visiteur ON Visiteur.ID=Demande.Visiteur WHERE Demande.Societe="'.$idCompany.' GROUP BY Visiteur.ID,Visiteur.IDV_Redirect";';
	$resultRetrievePairVisitor=mysql_load_balanced_query($sqlRequest);
	while($resultRetrievePairVisitor && list($currentID,$OldID)=mysql_fetch_array($resultRetrievePairVisitor)){
		$result[]=array('currentID'=>$currentID,'OldID'=>$OldID);
	}
	return $result;
}
/**
 * @return array() an array with array('CurrentID','OldID') for all request
 */
function retrievePairVisitorForAllCompanys(){
	$result=array();
	$sqlRequest='
		SELECT Visiteur.ID,Visiteur.IDV_Redirect FROM Demande LEFT JOIN Visiteur ON Visiteur.ID=Demande.Visiteur ;';
	$resultRetrievePairVisitor=mysql_load_balanced_query($sqlRequest);
	while($resultRetrievePairVisitor && list($currentID,$OldID)=mysql_fetch_array($resultRetrievePairVisitor)){
		$result[$OldID]=array('currentID'=>$currentID,'OldID'=>$OldID);
	}
	return $result;
}
function getVisitorToUpdate($table,$myIDVs){
	$result=array();
	$sql='SELECT DISTINCT Visiteur FROM '.$table.';';
	$resultVisitorToUpdate=mysql_load_balanced_query($sql);
	while($resultVisitorToUpdate && list($IDV)=mysql_fetch_array($resultVisitorToUpdate)){
		if(isset($myIDVs[$IDV])){
			$result[]=$IDV;
		}
	}
	return $result;
}

function updateVisites($s,$new,$old){
	global $SITE_ID;
	$tableName = LibTableVisite::getNomTableVisite($s,$SITE_ID);
	$updateQuery = "
	UPDATE
		".$tableName."
	SET
		Visiteur = '".$new."'
	WHERE
		Visiteur = '".$old."' AND Societe='".$s."';";
	$r = mysql_load_balanced_query($updateQuery);
	return mysql_affected_rows();
}
function updateTableVisites($table,$new,$old){
	$updateQuery = "
	UPDATE
		".$table."
	SET
		Visiteur = '".$new."'
	WHERE
		Visiteur = '".$old."';";
	$r = mysql_load_balanced_query($updateQuery);
	return mysql_affected_rows();
}
$t0=microtime_float();
if($mode=='Normal'){
	$sql='
		SELECT ID FROM Societe ';
	if($idCompany!=false){
		$sql.='WHERE ID="'.$idCompany.'";';
	}
	else{
		$sql.=';';
	}
	$globalcpt=0;
	$resultCompanys=mysql_load_balanced_query($sql);
	while($resultCompanys && list($idCompany)=mysql_fetch_array($resultCompanys)){
		$myIDVs=retrievePairVisitor($idCompany);
		echo("Pour la compagnie ".$idCompany.", on a ".count($myIDVs)." couples d'IDVs\n");
		foreach($myIDVs as $IDV_Pair){
			$cpt=updateVisites($idCompany,$IDV_Pair['currentID'],$IDV_Pair['OldID']);
			if($cpt>0){
				$globalcpt+=$cpt;
				echo("On a remplacé l'IDV ".$IDV_Pair['OldID']." par l'IDV ".$IDV_Pair['currentID']." dans la table ".LibTableVisite::getNomTableVisite($idCompany,$SITE_ID)." ".$cpt." fois\n");
			}
		}
	}
	echo("Il y a eu ".$globalcpt." modifications\n");
}
if($mode=='Barbarian'){
	$myIDVs=retrievePairVisitorForAllCompanys();
	echo("Au total on a : ".count($myIDVs)." couples d'IDVs\n");
	$globalcpt=0;
	if(!isset($depart)){
		$depart=0;
	}
	$cpt2=0;
	for( $i=$depart; $i<10000;$i++ ){
		$t1=microtime_float();
		$DB = 'Visites_' . $SITE_ID . '_' . mb_substr($i, -1, NULL, PROJECT_CHARSET);
		$table = 'Visites_' . sprintf('%04d', $i);
		$smallcpt=0;
		$resultsToProcess=getVisitorToUpdate($DB.".".$table,$myIDVs);
		foreach($resultsToProcess as $IDV_Old){
			$cpt=updateTableVisites($DB.".".$table,$myIDVs[$IDV_Old]['currentID'],$IDV_Old);
			if($cpt>0){
				$globalcpt+=$cpt;
				$smallcpt+=$cpt;
			}
		}
		$t2=microtime_float()-$t1;
		$cpt2++;
		echo($cpt2."/10 000 - Dans la table ".$DB.".".$table.", on a mis à jour ".$smallcpt." IDVs en ".$t2."s \n");
	}
	$t2=microtime_float()-$t0;
	echo("Il y a eu ".$globalcpt." modifications en ".$t2."s \n");
}
?>
