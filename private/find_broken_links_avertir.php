<?php
if($argv[1] && !$SITE_ID) $SITE_ID = $argv[1];
if($argv[2] && !$SITE_NAME) $SITE_NAME = $argv[2];

ini_set("max_execution_time","0");
if( $_POST["params"] ) parse_str($_POST["params"]);

include("/home/dirind/www/".$SITE_NAME."/private/find_broken_links_avertir.fun.php");

for($i=0;$i<$cpt;$i++){
	$p_id = "p".$i;
	$l_id = "l".$i;
	$s_id = "s".$i;

	$idsocietes[ $$s_id ] = $$s_id;
	$idproduits[ $$s_id ][] = $$p_id;
	$liens_casses[ $$p_id ] = $$l_id;
}

echo "<pre>";
    while (list($k, $v) = each($idsocietes)) {
        send_mail($k, $idproduits[$k], $liens_casses, $table);
    }
echo "</pre>";
?>

<html><head><body><a href="javascript:window.close();"><font face="Arial,helvetica,sans-serif" color="#0000FF" size="2"><b>[Fermer la fenêtre]</b></font></a></body></html>
