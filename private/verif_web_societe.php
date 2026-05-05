<?php
	if( !$SITE_ID && $argv[1] ) $SITE_ID = $argv[1];
	if( !$SITE_NAME && $argv[2] ) $SITE_NAME = $argv[2];

	include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
	$q = "SELECT ID, WebSociete FROM `Visiteur` WHERE `WebSociete` != '' ";
	echo $q."\n";
	$web_http = array();
	$web_www = array();
	$web_sans_www = array();
	$email = array();
	$autres = array();

	$r = mysql_load_balanced_query($q);
	$total=mysql_num_rows($r);
	echo "total:".$total."\n";
	$cpt=0;
	while($r && list($id,$websociete)=mysql_fetch_row($r)){
		if( stristr($websociete,"http://") ){// web http
			$web_http[$id]=$websociete;
		}
		else if( stristr($websociete,"www.") ){ // web www
			$web_www[$id]=$websociete;
		}
		else if( stristr($websociete,"@") ){ // email ?
			$email[$id]=$websociete;
			$qq = "update Visiteur set WebSociete='' where ID='".$id."' limit 1";
			$rr = mysql_load_balanced_query($qq);
		}
		else if( preg_match("/(.*)\.([a-z]{2,4})/i",$websociete) &&  !strstr($websociete, " ")){ // web sans http
			$web_sans_www[$id]=$websociete;
		}
		else{ // autres
			$autres[$id]=$websociete;
			$qq = "update Visiteur set WebSociete='' where ID='".$id."' limit 1";
			$rr = mysql_load_balanced_query($qq);
		}
		//echo $cpt++."/".$total."\n";
	}

	echo "web_http     = ".round(count($web_http)*100 / $total)."%\n"; //." - ".join(",",$web_http)."\n";
	echo "web_www      = ".round(count($web_www)*100 / $total)."%\n"; //." - ".join(",",$web_www)."\n";
	echo "web_sans_www = ".round(count($web_sans_www)*100 / $total)."%\n"; //." - ".join(",",$web_sans_www)."\n";
	echo "email        = ".round(count($email)*100 / $total)."%\n"; //." - ".join(",",$email)."\n";
	echo "autres       = ".round(count($autres)*100 / $total)."%\n"; //." - ".join(",",$autres)."\n";

	echo "EMAIL *** EMAIL *** EMAIL *** EMAIL\n";
	var_export($email);
	echo "\n";

	echo "AUTRES *** AUTRES *** AUTRES *** AUTRES\n";
    var_export($autres);
	echo "\n";
?>