<?php
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
if( isset($ID) && is_numeric($ID) ) {
?>
<html>
<head>
<title>Edition des informations d'une requête</title>
<style type="text/css">
body {
	font-size : 12px;
	font-family : Arial, Helvetica, sans-serif;
	text-align:center;
}
div,table{
	margin:auto;
}
td {
	font-size : 12;
	font-family : Arial, Helvetica, sans-serif;
}
</style>
<script type="text/javascript">
<?php
include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.util.js";
?>
</script>
</head>
<body link="#0000FF" alink="#FF0000" vlink="#800080">
	<center>
	<p style="font-weight:bold;">
		Editer les informations d'une requete
	</p>
<?php
	if( !$action ) {
		list( $Nom, $Comm, $ReqAcs, $Spec, $siModif ) = RecupInfos( $ID );
		$ReqSpe = ( $Spec>=4 );
		$ComSpe = ( in_array($Spec, array(2,6,7) ) );
		$NomSpe = (($Spec%2)==1);
?>
		<form action="?ID=<?=$ID?>&action=enreg&reload=<?=$reload?>&pos=<?=$pos?>&type=<?=$type?>" method="POST" id="enregCommDerive" name="enregCommDerive">
			<table cellpadding="4" cellspacing="0" border="0" width="100%" align="center" bgcolor="#DFDFDF" border="1">
				<tr>
					<td colspan="2">
						<input type="checkbox" name="modifDemande" value="1" <?=$siModif?'checked':''?>><span style="position:relative; top:-3px;"> Demande une modification</span>
					</td>
				</tr>
				<tr>
					<td width="100" align="right" valign="top">
						<b>Intitulé : </b>
						<br>
<?php
/*
						 <span style="font-size:10px; top:-4px;">Spécifique <?=$SITE_ID?> </span>
						 <input type="checkbox" name="NomSpecific" onclick="AlertSpec(this);" value="1" <?= $NomSpe?'checked':'' ?>>
*/
?>
					</td>
					<td>
						<input type="text" name="NomDerive" value="<?= str_replace('"',"&#34;",stripslashes($Nom) ) ?>" size="92" maxlength="195" >
					</td>
				</tr>
				<tr>
					<td align="right" valign="top">
						<b>Commentaire :</b>
						<br/><br/>
<?php
/*
						 <span style="font-size:10px; top:-4px;">Spécifique <?=$SITE_ID?> </span>
						 <input type="checkbox" name="ComSpecific" onclick="AlertSpec(this);" value="2" <?= $ComSpe?'checked':'' ?> style="visibility:hidden;">
*/
?>
						<br><br>
					</td>
					<td>
						<textarea id="CommDerive" name="CommDerive" rows="13" cols="70"><?= str_replace("<br>","\n",stripslashes($Comm) ) ?></textarea>
					</td>
				</tr>
				<tr>
					<td align="right" valign="top">
						<b>Requete Access :</b>
						<br><br>
<?php
/*
						 <span style="font-size:10px; top:-4px;">Spécifique <?=$SITE_ID?> </span>
						 <input type="checkbox" name="ReqSpecific" onclick="AlertSpec(this);" value="4" <?= $ReqSpe?'checked':'' ?> style="visibility:hidden;">
*/
?>
						<br><br>
					</td>
					<td>
						<textarea id="ReqAcs" name="ReqAcs" rows="13" cols="70"><?= str_replace("<br>","\n",stripslashes($ReqAcs) ) ?></textarea>
					</td>
				</tr>
				<tr>
					<td colspan="3" align="center">
						<input type="button" value="Enregistrer" onClick="this.form.submit();">
						<br>&nbsp;
					</td>
				</tr>
			</table>
		</form>
<?php
	}
	elseif($action=="enreg") {
		$Spec = $NomSpecific+$ComSpecific+$ReqSpecific;
		$MemoNom = $NomDerive;
		$MemoCom = $CommDerive;
		$MemoAcs = $ReqAcs;
		list( $pos , $type ) = RecupDef($ID);
		echo "Spec = ".$Spec."<br>\n";
		ob_start();

        foreach (SiteEnum::getAllSites() as $siteName) {
            if( $siteName != $SITE_ID ) {
				if($Spec & 1){
					$NomDerive=-1;
				}
				else{
					$NomDerive = $MemoNom;
				}
				if($Spec & 2){
					$CommDerive=-1;
				}
				else{
					$CommDerive = $MemoCom;
				}
				if($Spec & 4){
					$ReqAcs=-1;
				}
				else{
					$ReqAcs = $MemoAcs;
				}
			}
			else {
				$NomDerive = $MemoNom;
				$CommDerive = $MemoCom;
				$ReqAcs = $MemoAcs;
			}

            $hostname = Application::getIocComponent('UrlHelper')->getDefaultHostForSiteName($siteName);
            $url = "https://" . $SITE_NAME . "." . $hostname . "/restricted/detecter_derives.base.php?ID=" . $ID . "&NomDerive=" . rawurlencode(stripslashes($NomDerive)) . "&CommDerive=" . rawurlencode(stripslashes($CommDerive)) . "&ReqAcs=" . rawurlencode(stripslashes($ReqAcs)) . "&Spec=" . $Spec . "&modifDemande=" . $modifDemande;
            $out = file( $url );
            var_export($out);
        }
		$info = str_replace( array("Array","(",")","\n","\r","\t","[0]","=>","1"," "), "" , ob_get_clean());
		if( $info ) {
			echo "<pre>".$info."</pre>";
		}
	$MemoCom = str_replace(array("\n","\r"),array("<br>",""),$MemoCom);
	$MemoNom = str_replace(array("\n","\r",'"'),array("<br>","","&#34;"),$MemoNom);
	$MemoAcs = str_replace(array("\n","\r"),array("<br>",""),$MemoAcs);
?>
	<script type="text/javascript">
		win2 = false;
<?php
		if( $reload!='of' && $reload!="auto" && $reload!="crea") {
			if( $reload!='gazet') {
?>
		win = window.opener.window.opener;
		if( win == undefined) {
			win = window.opener;
		}
		else {
			win2 = window.opener;
		}
<?php
			}
			else {
?>
		win = window.opener;
<?php
			}
?>
		win.document.getElementById('bubulle_<?=$ID?>').innerHTML = '<?= $MemoCom ?>';
		win.document.getElementById('bulle_<?=$ID?>').innerHTML = '<?= $MemoAcs ?>';
		try {
			win.document.getElementById('<?=$type?>_<?=$ID?>_<?=$pos?>').innerHTML = '<?= $MemoNom ?>';
		} catch(e) {}
		if( win2 ) {
			win2.document.getElementById('td_com').innerHTML = '<?= $MemoCom ?>';
			win2.document.getElementById('td_acs').innerHTML = '<?= $MemoAcs ?>';
			win2.document.getElementById('td_intit').innerHTML = '<?= $MemoNom ?>';
		}
<?php
		}
		if( $reload=='on' ) {
?>
		win.document.getElementById('voir_requete').submit();
<?php
		}
		elseif( $reload=='gazet') {
		// reload de la gazette (en cas de création ou de modif)
?>
		window.opener.location.reload();
<?php
		}
		elseif( $reload=="auto" || $reload=="crea" ) {
?>
		window.opener.window.opener.location.reload();
<?php
		}
		if( !$info ) {
			if($reload=='of' || $reload=="auto" || $reload=='crea') {
?>
		window.opener.close();
<?php
		}
?>
		window.close();
<?php
		}
?>
	</script>
<?php
	}
?>
</center>
</body>
</html>
<?php
}
else {
?>
	<center>Pas de ID dérive : '<?= $ID ?>'</center>
	<script type="text/javascript">
		setTimeout( "window.close();" , 2500);
	</script>
<?php
}
?>
