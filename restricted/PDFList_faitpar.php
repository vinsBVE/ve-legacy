<?
include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");

if( !has_right($s,$w,1) ) 
{
	echo "0";
	die();
}
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");

$sql = "Update PDF SET ".$ch."='".$val."' WHERE ID='".$ref."'";
echo mysql_load_balanced_query($sql) ? '1' : '0';

?>