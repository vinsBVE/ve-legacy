<?php
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibDate.class.php");

$sql = '	
	SELECT 
		Facture.*,
		GROUP_CONCAT(Facture_Multipaiement.DateButoir ORDER BY NumEcheance) AS DateEcheances,
		GROUP_CONCAT(Facture_Multipaiement.MontantPaiement  ORDER BY NumEcheance) AS MontantEcheances,
		COUNT(Facture_Multipaiement.NumPF) AS Nb
	FROM 
		Facture
		INNER JOIN Facture_Multipaiement ON Facture_Multipaiement.NumPF = Facture.NumPF
	WHERE
		Facture.NdeFacture > 0

	GROUP BY
		Facture.NumPF
	HAVING 
		Nb > 1 OR Facture.FrequencePaiement>1
	ORDER BY
		Facture.NumPF';
$result = mysql_load_balanced_query($sql) or die("Impossible d'effectuer la requete: " . mysql_error());
$errors = array();
$totalRows = 0;
while($row = mysql_fetch_assoc($result)){
	$totalRows++;
	$Dates = explode(',',$row['DateEcheances']);
	$Prix =  explode(',',$row['MontantEcheances']);
	$FrequencePaiement = $row['FrequencePaiement'];
	$NumPf = $row['NumPF'];
	
	if($FrequencePaiement != count($Dates)){
		if(!isset($errors[$NumPf]))	$errors[$NumPf] = array();
		$errors[$NumPf][] = 'Différence entre Facture.FrequencePaiement ('.$FrequencePaiement.') et le nombre de lignes de FactureMultipaiement ('.count($Dates).')';
	}
		
	//Vérification de la régularité des échéances en date
	$delta=false;
	$deltaArray=array();
	$paramValid = true;
	for($nEcheance=0; $nEcheance<$FrequencePaiement; $nEcheance++){
		$date0 = $Dates[$nEcheance];
		$date1 = $Dates[$nEcheance+1];
		$deltaTMP = LibDate::getDiffBetweenDates($date0, $date1);
		$deltaArray[]=$deltaTMP;
		if(!$delta){
			$delta = $deltaTMP;
		}
		if(($nEcheance+1)<(count($Dates))){
			$paramValid &= ($deltaTMP==$delta);
		}
		$delta = $deltaTMP;
	}
	if(!$paramValid){
		if(!isset($errors[$NumPf]))	$errors[$NumPf] = array();
		$errors[$NumPf][] = 'Nombre de jours entre chaque échéances non constant ('.implode(' - ', $deltaArray).')';
	}
		
	$paramValid = true;		
	//Vérification de la régularité des échéances en prix
	$tmpMontants = $Prix;
	//On enlève le prix de la première échéance (qui peut etre différent des autres)
	unset($tmpMontants[0]);
	if(max($tmpMontants)!=min($tmpMontants)){
		if(!isset($errors[$NumPf]))	$errors[$NumPf] = array();
		$errors[$NumPf][] = 'Paiement entre chaque échéances (sauf la première) non constant';
	}
		
	$firstDate = $Dates[0];
	$lastDate = $Dates[count($Dates)-1];
		
	$paiementTotalDays = LibDate::getDiffBetweenDates($firstDate,$lastDate);
	$period = $paiementTotalDays / ($FrequencePaiement-1);
	if($period>99){
		if(!isset($errors[$NumPf]))	$errors[$NumPf] = array();
		$errors[$NumPf][] = 'Nombre de jours entre chaque échéances trop grand ('.$period.')';
	}


}

if(count($errors)){
	echo count($errors) .' invalides / '.$totalRows.' factures<br/>';
	foreach($errors as $NumPf => $errorArray){
		echo '<h3>NumPF: '.$NumPf.'</h3>';
		foreach($errorArray as $n=>$err){
			echo '&nbsp;&nbsp;&nbsp;'.$err.'<br/>';
		}
	}
}

?>
