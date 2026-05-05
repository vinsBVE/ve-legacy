<?php
if($argv[1] && $argv[2]) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
}

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");

function addzero($v){
	return ($v<10)?("0".$v):($v);
}

function trouver_date_premiere_visite( $v ){
	global $histo_old,$histo_ref;

	reset($histo_old);
	while (list($key,$val) = each($histo_old) ){
		if($key <= $histo_ref) {
			$query_new_old = "select Date from ".$val." where IDVisiteur=". $v . " limit 1";
			$result_new_old = mysql_load_balanced_query($query_new_old, "www");
///			echo $val . "\n";
			if($result_new_old && mysql_num_rows($result_new_old)==1) {
				$data_new_old = mysql_fetch_array($result_new_old);
				return $data_new_old["Date"];
			}
		}
	}
	return -1;
}

$mois = ($argv[3])?($argv[3]):(date("m"));
$annee = ($argv[4])?($argv[4]):(date("Y"));
$idmin = ($argv[5])?($argv[5]):(0);
$idmax = ($argv[6])?($argv[6]):(10000);

$table_histo = "Histo";
$table_histo.= $annee."".$mois;

// la premier table Histo est pour le mois 11 de 2001
if( $annee < 2001 ) $table_histo = "";
if( $annee == 2001 && $mois < 11 ) $table_histo = ""; 

$histo_ref = $annee . $mois;

$histo_old = array();
$histo_old["200111"] = "Histo200111";
$histo_old["200112"] = "Histo200112";

// table histo de l'annee passé
for($i = (date("Y")-1) ; $i > 2001 ; $i--){
	for($j=1;$j<=12;$j++){
		$histo_old["".$i.addzero($j)] = "Histo".$i.addzero($j);
	}
}

for($m=1;$m<=date("m");$m++){
	$histo_old["".date("Y").addzero($m)] = "Histo".date("Y").addzero($m);
}

if(!$table_histo) die("Impossible d'afficher des resultats pour une date inférieure au 11/2001\n");
else echo "[J'utilise la table histo: ".$table_histo." ]\n";

$query_type = "select Visiteur.ID from Visiteur where (ID >= $idmin) and (ID <= $idmax) and DatePremiereVisite = '00000000000000' order by Visiteur.ID ";
echo $query_type . "\n";
$result_type = mysql_load_balanced_query($query_type, "www");

$total = 0;
if($result_type) $total = mysql_num_rows($result_type);
echo "=> $total \n";
sleep(1);

$cpt=0;
$good=0;
$bad=0;

while($result_type && $data_type=mysql_fetch_array($result_type) ){
	// reduce the number of progression dump...
	if( $cpt % 10000 == 0  ) {
		echo (number_format($cpt*100/$total,1))."%\n";
	}
	$cpt++;

	$date_premiere_visite = trouver_date_premiere_visite($data_type["ID"]) ;

	if($date_premiere_visite != -1) {
		$qq  = "update Visiteur set DatePremiereVisite = '$date_premiere_visite' where ID='".$data_type["ID"]."' ";
		$rr = mysql_load_balanced_query($qq, "www");
		$good++;
	}
	else {
		$bad++;
	}
}

echo "Sur $total visiteurs traites : $good profils mis a jour et $bad echec\n";

?>
