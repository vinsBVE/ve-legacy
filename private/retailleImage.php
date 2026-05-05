<?php
include_once("/home/dirind/www/".$SITE_NAME."/restricted/libFun.inc.php");

if ($retailleImageSoc && preg_match("/[0-9]+/",$retailleImageSoc)){
	$paramTaille = array();
	if ($retailleImageG == '1') $paramTaille[] = 'g';
	if ($retailleImageP == '1') $paramTaille[] = 'p';
	if ($retailleImagePP == '1') $paramTaille[] = 'pp';
	if (count($paramTaille)>0){
		$cmd = "php -q -f /home/dirind/www/".$SITE_NAME."/private/patch/retailleImageProduitParSociete.php '".$SITE_ID."' '".$SITE_NAME."' 'nolimit' '".implode(",",$paramTaille)."' 'all' '=' '".$retailleImageSoc."' | grep 'Retaille ->'";
		echo "<b>COMMANDE:</b><br>$cmd<br><br>";flush();

		exec($cmd,$out,$err);
		
		echo "<b>SORTIE:</b>";
		echo var_dump($out)."<br>";
		echo "<b>ERREURS:</b><br>$err<br>";				
	}
} 
else{
	?>
	<script>alert('Erreur: Société invalide (<?=$retailleImageSoc?>)');</script>
	<?
}
?>
<script>
alert('retour à l\'admin');
document.location = "/private/admin.php";
</script>
