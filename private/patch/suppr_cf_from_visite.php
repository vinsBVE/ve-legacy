<?php
	if( !$SITE_ID && $argv[1] ){
		$SITE_ID = $argv[1];
	}
	if( !$SITE_NAME && $argv[2] ){
		$SITE_NAME = $argv[2];
	}
	include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
	include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibTableVisite.class.php");
	for($i=0;$i<10000;$i++){
		$table_visite = LibTableVisite::getNomTableVisite($i, $SITE_ID);
		$q = "SELECT ID,LienSortie FROM ".$table_visite." WHERE instr(LienSortie,'cf.') ";
		$r = mysql_load_balanced_query($q);
		while($r && $d=mysql_fetch_assoc($r)){
			$tmp = explode("\n",$d["LienSortie"]);
			$liensortie = array();
			for( $j=0 ; $j < count($tmp) ; $j++){
				if(!preg_match("/cf.*/",$tmp[$j],$regs)){
					$liensortie[] = $tmp[$j];
				}
			}
			$qq = "UPDATE ".$table_visite." SET LienSortie='".join("\n",$liensortie)."' WHERE ID='".$d["ID"]."' LIMIT 1";
			echo $qq."\n";
			$rr = mysql_load_balanced_query($qq);
		}
	}
?>