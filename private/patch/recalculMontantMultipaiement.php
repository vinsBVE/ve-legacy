<?php
/*
 * Created on 11 juin 2009
 *
 * To change the template for this generated file go to
 * Window - Preferences - PHPeclipse - PHP - Code Templates
 *
 *Script qui recalcul les montants de factures à 0
 *
 */
 
 $sql = '
SELECT
	F.FrequencePaiement,
	F.PaysFact,
	F.Prix,
        F.TauxTVA,
	F.Remise,
	F.PrixPub,
	F.RemisePub,
	F.PrixAutre,
	FM.*
FROM
	Facture F
	INNER JOIN Facture_Multipaiement FM ON FM.NumPF = F.NumPF
WHERE F.FrequencePaiement=1 AND FM.MontantPaiement=0
ORDER BY
	FM.NumPF, FM.NumEcheance
';
$multi = array();
$update = array();
$res = mysql_load_balanced_query($sql);
while($row=mysql_fetch_assoc($res)){
	if($row['NumEcheance']==1){
		$prix = (($row['Prix'] * (100 - $row['Remise']) / 100) + ($row['PrixPub'] * (100 - $row['RemisePub']) / 100) + $row['PrixAutre']);
		if($row['PaysFact']=='France'){
			$prix = ($prix * (1 + $row['TauxTVA']));
		}
		$prix = round($prix, 2);
		if($prix>0)		$update[$row['NumPF']] = $prix;
	}else{
		$multi[$row['NumPF']];
	}
}

foreach($update as $numPF=>$prix){

	$sql = 'UPDATE Facture_Multipaiement SET MontantPaiement="'.$prix.'" WHERE NumPF="'.$numPF.'" LIMIT 1';
	mysql_load_balanced_query($sql);
} 
 
 var_export($update);
 var_export($multi);
 
 
 
?>
