<?php
/** 
* @theme Fiche Societe
* Donne l'etat de la fiche societe :
*	 - 1 pour le client bloquée 
*	 - 2 pour des modifs coté stag ou client
*	 - 0 si aucune modif
* @param : $s : id de la societe a tester
*
* utilisation en mode XMLHttp pour connaitre l'etat d'une fiche
*/
include_once("/home/dirind/www/".$SITE_NAME."/restricted/societe.inc.php");
echo getEtatSociete($s);
?>
