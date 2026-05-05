<pre>
<?php
if(!$SITE_NAME){
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibTableVisite.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/GestionLog.class.php");

$base = array('di'=>'DirectIndustryDonnees', 'ae'=>'ArchiExpoDonnees', 'ne'=>'NauticExpoDonnees', 'me'=>'MedicalExpoDonnees');

$sqlHisto = '
	SELECT HistoStatuCom.*, Societe.StatutCom FROM '.$base[$SITE_ID].'.HistoStatuCom
		INNER JOIN '.$SITE_ID.'.Societe ON HistoStatuCom.RefFiche = Societe.ID
	WHERE
		HistoStatuCom.RefFiche NOT IN (1, 2, 3)
		AND
		Societe.StatutCom IN(4,-4,9,-9)
	ORDER BY RefFiche, Date DESC';
$data=  array();
$good= array();
$statutcomBySoc = array();
$res = mysql_load_balanced_query($sqlHisto);
$refTime = strtotime('2008-10-22 09:30:00');
$refTimeSoc = array();



while($row = mysql_fetch_assoc($res)){
	if(!isset($data[$row['RefFiche']])){
		$data[$row['RefFiche']] = array();
		$data2[$row['RefFiche']] = array();
		$refTimeSoc[$row['RefFiche']] = false;
		$statutcomBySoc[$row['RefFiche']] = array();
	}
	if($row['StatuCom']!='---' and $row['StatuCom']!='1ere demande' and !$refTimeSoc[$row['RefFiche']]){
		$data[$row['RefFiche']][] = $row;
		$data2[$row['RefFiche']][] = strtotime($row['Date']).' - '.$row['Date'].' - '.$row['StatuCom'].' - now:'.$row['StatutCom'].' -'.$refTimeSoc[$row['RefFiche']] ;
		$statutcomBySoc[$row['RefFiche']][] = $row['StatuCom'];
		if(strtotime($row['Date'])<$refTime){
			$refTimeSoc[$row['RefFiche']] = true;
		}
	}
}
foreach($statutcomBySoc as $IDSOC=>$statuts){
	$howmanydeg = count(preg_grep('/Dégradé/', $statuts));
	//Pas de deg
	if($howmanydeg==0){
		unset($data[$IDSOC]);
		unset($data2[$IDSOC]);
	}
	//que des deg
	elseif($howmanydeg==count($statuts)){
		$good[$IDSOC] = $refTime;
		unset($data[$IDSOC]);
		unset($data2[$IDSOC]);

	}else{
		$degrade = true;
		foreach($statuts as $i=>$statu){

			if($i<(count($statuts)-1)){
				//echo "\n".$IDSOC.'.'.$i.'/'.(count($statuts)-1)."\n";
				if(!preg_match('/Dégradé/', $statu)){
					$delta = strtotime($data[$IDSOC][$i-1]['Date'])-strtotime($data[$IDSOC][$i]['Date']);
					echo $IDSOC.'-'.strtotime($data[$IDSOC][$i-1]['Date']).'-'.strtotime($data[$IDSOC][$i]['Date'])." = ".$delta."\n";
					if($degrade and $delta>86400){
					$degrade = false;
					}
				}
			}elseif($degrade){
				$good[$IDSOC] = strtotime($data[$IDSOC][$i-1]['Date']);
				unset($data[$IDSOC]);
				unset($data2[$IDSOC]);
			}
		}
	}
}

$tmpLog = new GestionLog();
$log = new GestionLog();
$log->init('DeletedVisites/particuliers.txt', 'Permanent');
$log->write(var_export($data2, true));

foreach($good as $IDSOC=>$time){
	$tableName = LibTableVisite::getNomTableVisite($IDSOC, $SITE_ID);
	$sql = 'SELECT DateVisite, TypeVisite, MotCle, IDProduit, Visiteur, Societe, Langue, Pays, LienSortie, VideoVue, MAJ
			FROM '.$tableName.'
			WHERE DateVisite>"'.date('Y-m-d H:m:i', $time).'"
			AND TypeVisite="Pdf"
			AND Societe="'.$IDSOC.'"
			INTO OUTFILE "'.$tmpLog->generateFileFullPath('DeletedVisites/DeletedFor_'.$IDSOC.'.sql', 'Permanent').'"
			FIELDS
					TERMINATED BY ","
					ENCLOSED BY "\""
				LINES
					TERMINATED BY "\n";';
	if(mysql_load_balanced_query($sql)){
		$sql = 'DELETE FROM '.$tableName.'
				WHERE DateVisite>"'.date('Y-m-d H:m:i', $time).'"
				AND TypeVisite="Pdf"
				AND Societe="'.$IDSOC.'"';
		mysql_load_balanced_query($sql);
	}
}


?>
</pre>
