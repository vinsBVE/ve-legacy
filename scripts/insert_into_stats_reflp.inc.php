<?
if( ! $_INSERT_INTO_STATS_REFLP_INCLUDED_ ) {
	$_INSERT_INTO_STATS_REFLP_INCLUDED_ = true;

//include_once("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
$q = "INSERT INTO `StatsRefLp` ( `Uri` , `Referer` , `Date` , `l` , `c` , `IDV` , `reflp` , `UserAgent` , `IP` ) VALUES ('".$_SERVER['REQUEST_URI']."', '".$_SERVER['HTTP_REFERER']."', now(), '".$GLOBALS["l"]."', '".$GLOBALS["c"]."', '".$GLOBALS["IDV"]."', '".$_REQUEST["reflp"]."', '".$_SERVER['HTTP_USER_AGENT']."', '".$_SERVER['REMOTE_ADDR']."' ) ";
$r = mysql_load_balanced_query($q);


} // if( ! $_INSERT_INTO_STATS_REFLP_INCLUDED_ )
?>
