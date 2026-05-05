<?php
/**
 * modifie l'assoTech d'une societe
 * @param idSoc id de la societe concernée
 * @param $assoTech = nouvel assoTech
 */

//modifie societe
$sql = "UPDATE Societe SET AssoTech = '".$assoTech."' WHERE ID = ".$idSoc;
$res1 = mysql_load_balanced_query($sql);

//modifie la table annonceurs
$sql = "UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs SET AssoTech = '".$assoTech."' WHERE RefFiche = ".$idSoc;
$res2 = mysql_load_balanced_query($sql);

?>
