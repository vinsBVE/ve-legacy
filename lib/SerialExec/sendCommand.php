<?php
/**
 * envoi une commande a serial exec
 */

include_once("/home/dirind/www/".$SITE_NAME."/lib/SerialExec/ConnexionSerialExec.class.php");

include_once("/home/dirind/www/".$SITE_NAME."/lib/SerialExec/ConnexionSerialExec.class.php");

$objConnexion = new ConnexionSerialExec();
$retour = $objConnexion->sendAdminCommand($_GET["cmd"]);
$objConnexion->closeConnexion("admin");

echo nl2br($retour);

?>