<?

/** recupere des infos sur une societe
*
* @param : $s = id de la societe
* @param : $info = nom du champ a recuperer
*
* @return la valeur demandée
*/


include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");

$sql = "SELECT " . $info . " FROM Societe WHERE ID = " . (int)$s;
$res = mysql_load_balanced_cache_query($sql);
list($result) = mysql_fetch_array($res);

echo $result;


?>
