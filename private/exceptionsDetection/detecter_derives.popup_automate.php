<?php
	echo "<!--\n".$_SERVER['REQUEST_URI']."\n-->\n";
	include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php";
	if( isset($ID) && is_numeric($ID) ) {
?>
<html>
	<head>
		<title>Edition d'une dérive selon le prototype</title>
		<style type="text/css">
			body { font-size : 12px;	font-family : Arial, Helvetica, sans-serif;	color : ;	background-color : ; }
			td { font-size : 12; font-family : Arial, Helvetica, sans-serif; color : ; }
		</style>
		<script type="text/javascript" language="javascript">
			<? include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.util.js"; ?>
		</script>
	</head>
	<body link="#0000FF" alink="#FF0000" vlink="#800080">
	<center>
	<p>
		<b>Edition d'une requete SQL par un developpeur</b>
	</p>
<?php
	if( !$action ) {
		list( $requete , $champs ) = AutoInfo( $ID );
?>
		<form action="?ID=<?=$ID?>&action=enreg&reload=<?=$reload?>" method="POST" id="enregCommDerive" name="enregCommDerive">
			<table cellpadding="4" cellspacing="0" border="0" width="99%" align="center" bgcolor="#DFDFDF" border="1">
				<tr>
					<td align="right">
						<b>Requete (sql) :</b>
					</td>
					<td>
						<textarea id="RequeteDerive" name="RequeteDerive" rows="13" cols="70"><?= str_replace("<br>","\n",$requete) ?></textarea>
					</td>
				</tr>
				<tr>
					<td align="right">
						<b>Liste des Champs à afficher</b>
						<br><i style="font-size:10px;"">séparé par des ; </i>
					</td>
					<td>
						<input id="ChampDerive" name="ChampDerive" value="<?= $champs ?>" size="90" maxlength="128">
					</td>
				</tr>
				<tr>
					<td colspan="3" align="center">
						<input type="button" value="Enregistrer" onClick="this.form.submit();">
					</td>
				</tr>
			</table>
		</form>
<?php
	}
	elseif($action=="enreg") {
	    var_export($_POST);
		$RequeteDerive = urlencode( stripslashes($RequeteDerive));
		$ChampDerive = urlencode( stripslashes($ChampDerive));
		$info = faireEnregMulti( array("ID"=>$ID,"RequeteDerive"=>$RequeteDerive, "ChampDerive"=>$ChampDerive ) );
		if( $info ) {
			echo "<div align='left'><pre>".$info."</pre></div>\n";
		}
		flush();

		list( $ord , $sect ) = RecupDef( $ID );
?>

	<script language="Javascript">
<?php	if( $reload!="gazet" ) {	?>
			window.opener.DoEdit(<?= $ID ?>,'<?= $sect ?>',<?= $ord ?>, 'of');
<?php	}else {	?>
			window.opener.location.reload();
<?php	}
    if($config_test) {  ?>if(confirm("Developpeur , voulez vous passez au popup suivant (les infos) ou vérifier les resultats ci contre ?")) { <?php } ?>
		window.close();
<?php  if($config_test) {  ?>} <?php } ?>
	</script>
<?php } ?>
</center>
</body>
</html>
<?php	}else { ?>
	<center>Pas de ID dérive : '<?= $ID ?>'</center>
	<script type="text/javascript" language="javascript">
		setTimeout( window.close , 5000);
	</script>
<?php	}	?>
