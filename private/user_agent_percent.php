<?
include("/home/dirind/www/".$SITE_NAME."/scripts/cookies.fun.php");
?>
<html>
<head><title></title></head>
<body>
</body>
<?
if( $f==1 && !$stats ) {
	$stats = "";
	$lignes = file("../stats_".$SITE_ID."/agent_".date("Ym").".html");
	// 36 car il y a 36 de merdes avant les stats...
	for( $i=36 ; $i < count($lignes) ; $i++ ) {
		$stats .= $lignes[$i];
		if( trim($lignes[$i]) == "" ) break;
	}
	echo "Stats extrapolées à partir de <a href='https://admin.".make_fin_url()."/stats_".$SITE_ID."/agent_".date("Ym").".html'>https://admin.".make_fin_url()."/stats_".$SITE_ID."/agent_".date("Ym").".html</a><br><br>";
}
?>

<? if ( !$stats ) { ?>
<form action='/private/user_agent_percent.php' method='POST'>
Coller ici un extrait des <a href='https://admin.<?=make_fin_url()?>/stats_<?=$SITE_ID?>/agent_<?=date("Ym")?>.html' target=_blank>logs UserAgent de Webalizer</a> au format : 
<pre style='background-color:#E0E0E0;width:300px'>
402818     6.18%  Internet Explorer
29192      0.45%  Internet Explorer 5.0
12762      0.20%  Netscape
</pre>
<textarea name='stats' style='font-size:10px' cols=100 rows=20><?=$stats?></textarea><br>
<input type='submit' value='Recalculer le pourcentage sur la sélection'>
</form>
<?
}
else if($stats){
	$stats = explode("\n",$stats);
	$total_hit = 0;
	$stats_ok = array();
	for( $i=0 ; $i < count($stats) ; $i++ ) {
		if( preg_match("/^([0-9]*)[ ]*([0-9]{1,3}\.[0-9]{2}%)[ ]*(.*)$/",$stats[$i],$regs) ){
			$total_hits += $regs[1];
			unset($regs[0]);
			$stats_ok[] = $regs;
		}
	}
?>
<table border=1>
<tr><td><b>Nombre</b></td><td><b>Pourcentage</b></td><td><b>UserAgent</b></td></tr>
<?
for($i=0;$i<count($stats_ok);$i++){
	list($null, $hits, $percent, $user_agent) = $stats_ok[$i];
?>
	<tr><td><?=$hits?></td><td align=right><?="<b>".number_format($hits*100/$total_hits,2) . "%</b> (<font color='red' size=1>".$percent."</font>)"?></td><td><?=$user_agent?></td></tr>
<?
}
?>
</table>
<?}?>
</html>
