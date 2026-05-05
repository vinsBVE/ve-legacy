<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="fr" lang="fr">
    <head>
        <title>Vidage des liens salons</title>
    </head>
    <body>
<?php
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
ini_set("max_execution_time","0");
if( $_POST["params"] ){
	parse_str($_POST["params"]);
}
for($i=0;$i<$cpt;$i++){
	$p_id = "p".$i;
	$l_id = "l".$i;
	$lg = explode(",",$$l_id);
	for($j=0;$j<count($lg);$j++){
		$query_update = "UPDATE Salon_Trad set `lien".$lg[$j]."` = NULL where `idSalon_Trad`='". $$p_id . "'";
		$result_update = mysql_load_balanced_query($query_update);
		echo("<!--".$query_update."-->");
		echo($$p_id . "-  Lien".$lg[$j]." a été vidé<br>");
	}
}
?>
        <a href="#" onclick="window.opener.location.reload(); window.close();">
            <strong style="font-face: Arial,helvetica,sans-serif; color: #0000FF;">[Fermer la fenêtre]</strong>
        </a>
    </body>
</html>
