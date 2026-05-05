<?php
if( !$SITE_ID && $argv[1] ) $SITE_ID = $argv[1];
if( !$SITE_NAME && $argv[2] ) $SITE_NAME = $argv[2];
if( !$TABLE && $argv[3] ) $TABLE = $argv[3];

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");

$langues = array("Fr","En","Es","De","It");
$authorized_balanced = array('b','strong','i','u','p','li','ul','p','small','center','sub','sup');
$authorized_unbalanced = array('br');

echo "ID;Langue;Balises presentes;Balises non autorisé\n";
for($i=0;$i<count($langues);$i++){
	$langue = $langues[$i];
    $q = "SELECT `ID`, `IDPTexte".$langue."` FROM `Produit` WHERE instr( `IDPTexte".$langue."` , '<' ) AND instr( `IDPTexte".$langue."` , '>' ) ";
	$r = mysql_load_balanced_query($q);
//	echo mysql_num_rows($r)." rows\n";

	while($r && list($id,$texte)=mysql_fetch_row($r)){
		if( preg_match_all("|<([^>]+)>|U",$texte,$out,PREG_PATTERN_ORDER) ){
			$balises = $out[1];
			$balises_close_tmp = array();
			$balises_open_tmp = array();
			for($j=0;$j<count($balises);$j++){
				if (mb_substr($balises[$j], 0, 1, PROJECT_CHARSET) == "/" ){
					$balises_close_tmp[] = mb_substr($balises[$j], 1, NULL, PROJECT_CHARSET);
				}
				else{
					$tmp = explode(" ",$balises[$j]);
					$tmp = $tmp[0];
					$balises_open_tmp[] = $tmp;
				}
			}
			$balises_open_tmp = array_unique($balises_open_tmp);
			$balises_close_tmp = array_unique($balises_close_tmp);
			$balises_intersect = array_intersect($balises_open_tmp, $balises_close_tmp);
			$balises_diff = array_diff($balises_open_tmp, $balises_close_tmp);

			$illegal_bal = array_diff($balises_intersect,$authorized_balanced);
			$illegal_unbal = array_diff($balises_diff,$authorized_unbalanced);

			if( ($illegal_bal && count($illegal_bal) > 0) ||
				($illegal_unbal && count($illegal_unbal) > 0)
			){
				echo $id . ";" . $langue . ";";

				echo join(",",array_merge($balises_intersect,$balises_diff)).";";
				echo join(",",array_merge($illegal_bal,$illegal_unbal)).";\n";
			}
		}
	}
}

?>
