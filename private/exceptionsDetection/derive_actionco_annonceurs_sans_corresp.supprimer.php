<?php
// Ticket #2706 par Camille ATTIA : Supprimer les Actions co annonceurs sans correspondance.
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
$requeteSQL = "DELETE FROM `Action co` WHERE `Action co`.`Ref` = ".$_GET["id_action_co"];
$resultatSQL = mysql_load_balanced_query($requeteSQL);
?>
