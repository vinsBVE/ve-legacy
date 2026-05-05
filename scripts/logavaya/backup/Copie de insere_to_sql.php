<?php

// Désactiver le rapport d'erreurs
error_reporting(E_ALL ^ E_NOTICE);

mysql_connect("sql.directindustry.com", "dieu", "ueid") or
die("Impossible de se connecter : " . mysql_error());
mysql_select_db("DirectIndustryDonnees");

$file = getopt('f') ;
echo ("Ouverture de " . $argv[1] ) ;
$handle = @fopen($argv[1], "r");
if ($handle) {
    while (!feof($handle)) {
        $buffer = fgets($handle, 4096);
	$buffer2 = str_replace ( "'", "''", $buffer) ;

	list($ville, $num_1, $num_2, $type_appel, $date_1, $date_2, $num_appele, $code_destination , $destination, $duree, $montant, $num_appelant ) = split(";", $buffer2, 12 );
	$date = $date_1 . " " . $date_2 ;

	$sql = "insert into appels (type_appel, date_appel, numero_appele, code_destination, pays, duree, montant, numero_appelant) values (" ;
	$sql .= "'$type_appel'," ;
	$sql .= "'$date_1',";

	if ( $type_appel == "O" )
		$sql .= "'$num_appele'," ;
	else
		$sql .= "'" . "334861348" . mb_substr(trim($num_appele), -2, NULL, PROJECT_CHARSET)  . "'," ;

	$sql .= "'$code_destination'," ;
	$sql .= "'$destination'," ;
	$sql .= "$duree," ;
	$sql .= "'$montant'," ;

	if ( $type_appel == "O" )
		$sql .= "'" . "334861348" . mb_substr(trim($num_appelant), -2, NULL, PROJECT_CHARSET)  . "');" ;
	else
		$sql .= "'" . trim ($num_appelant)  . "');" ;

        echo ("sql = $sql\n");

	$result = mysql_query ($sql);
    }
    fclose($handle);
}


mysql_free_result($result);


?>
