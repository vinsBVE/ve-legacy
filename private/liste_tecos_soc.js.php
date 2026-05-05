<?
	header('Content-type: text/javascript');

	if(!$SITE_ID && $argv[1]){
		$SITE_ID =  $argv[1];
	}
	if(!$SITE_NAME && $argv[2]){
		$SITE_NAME =  $argv[2];
	}
	error_reporting(E_ALL);
	include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
	$sql = "SELECT ID, AssoTech FROM Societe WHERE 1";
	//echo "\$sql = $sql<br>\n";
	echo "var AssoTec=new Array();\n";

	$r = mysql_load_balanced_query($sql);
	if($r){
		while( list( $idsoc, $tecos) = mysql_fetch_array($r)){
			echo "AssoTec[$idsoc] = '$tecos';\n";
		}
	}
?>