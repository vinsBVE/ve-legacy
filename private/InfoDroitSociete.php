<?

/** recupere des infos sur une societe
* 
* @param : $s = id de la societe
*
* @return la valeur demandée
*/


include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
if($getW2ai=='1'){
	echo $basew2ai;
}
else{
	echo makeW2aiSoc($w);
}
?>
