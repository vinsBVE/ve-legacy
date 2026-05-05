<?php
	echo "<!--\n".$_SERVER['REQUEST_URI']."\n-->\n";
	include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php";
	if( isset($ID) && is_numeric($ID) ) {
?>
<html>
	<head>
		<title>Edition la modification d'une dérive</title>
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
		<b>Demander ou Valider la modification d'une dérive</b>
	</p>
<?php
	if( !$action ) {
		list( $Modif , $DateModif , $DateMaj , $DateCrea ) = RecupModif( $ID );
		$ReqSpe = ( $Spec>=4 );
		$ComSpe = ( in_array($Spec, array(2,6,7) ) );
		$NomSpe = (($Spec%2)==1);
?>
		<form action="?ID=<?=$ID?>&action=enreg&reload=<?=$reload?>" method="POST" id="enregCommDerive" name="enregCommDerive">
			<table cellpadding="4" cellspacing="0" border="0" width="99%" align="center" bgcolor="#DFDFDF" border="1">
				<tr>
					<td align="right">
					<?php	if($DateModif) {
								echo "Demandée le ".$DateModif."<br><br>\n";
							}
						?>
						<b>Modification :</b>
					</td>
					<td>
						<textarea id="ModifDerive" name="ModifDerive" rows="13" cols="70"><?= str_replace("<br>","\n",$Modif) ?></textarea>
					</td>
				</tr>
				<tr>
					<td colspan="3" align="center">
						<i>Si le champ est vide, la modification ne sera plus demandée, ==> statut validé</i><br><br>
						<input type="button" value="Enregistrer" onClick="this.form.submit();">
					</td>
				</tr>
			</table>
		</form>
<?php
	}
	elseif($action=="enreg") {
		echo "Spec = ".$Spec."<br>\n";
		ob_start();

        foreach (SiteEnum::getAllSites() as $siteName) {
            $hostname = Application::getIocComponent('UrlHelper')->getDefaultHostForSiteName($siteName);
            if( $siteName != $SITE_ID ) {
				if( $Spec%1==1 ) $NomDerive=-1;
				if( in_array($Spec, array(2,6,7)) ) $CommDerive=-1;
				if( $Spec>=4 ) $NomDerive=-1;
			}
			$url = "http://www." . $hostname . "/r/detecter_derives.base.php?ID=" . $ID . "&Modif=" . urlencode(stripslashes($ModifDerive));
            $out = file( $url );
			var_export($out);
        }
		$info = str_replace( array("Array","(",")","\n","\r","\t"), "" , ob_get_clean());
		if( $info ) {
			echo "<pre>".$info."</pre>";
		}

	$ModifDerive = str_replace(array("\n","\r"),array("<br>",""),$ModifDerive);
?>
	<script language="Javascript">
<?php	if( $reload=='gazet') { // on actualise que la gazette
?>		window.opener.location.reload();
<?php	}
		if($info) {
?>		setTimeout( window.close , 8000);
<?php	}else { ?>
		window.close();
<?php	}	?>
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
