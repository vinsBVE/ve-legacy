<?php

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");

$query_soc = "select ID, NbClic from StatWeb order by ID";
$result_soc = mysql_load_balanced_query($query_soc, "sql");
while($result_soc && $data_soc = mysql_fetch_array($result_soc) ){	
	echo "Avant " . $data_soc["ID"] . "\t\t" . $data_soc["NbClic"] . "\n" ;
	$query_prod = "select sum(StatProd.NBAff) as somme from StatProd, Produit where StatProd.ID=Produit.ID and Produit.RefSociete=". $data_soc["ID"] ." group by Produit.RefSociete ";
	$result_prod = mysql_load_balanced_query($query_prod, "sql");
	if($result_prod && $data_prod = mysql_fetch_array($result_prod) ) {
		$total += $data_prod["somme"];
	}

	$inc = round(0.32*$total);
	$nvx_total = $data_soc["NbClic"] + $inc ;

	$query =  "update StatWeb set NbClic=".$nvx_total." where ID=".$data_soc["ID"] ." ";
	$result = mysql_load_balanced_query($query, "sql");

	echo "Après " . $data_soc["ID"] . "\t\t" . $nvx_total . " (".$total." et ".$inc.") \n\n" ;
	$total=0;
}
?>
