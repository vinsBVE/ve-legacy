<?php
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");

if( $todo == "valider" && ($catpart_fr || $catpart_en || $catpart_es || $catpart_de || $catpart_it ) ) {
	die("<script language='javascript'>window.close();window.opener.document.location.reload();</script>");
}
?>