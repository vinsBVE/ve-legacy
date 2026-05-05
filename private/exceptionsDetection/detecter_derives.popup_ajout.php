<html>
	<head>
		<title>Ajout d'une dérive</title>
		<?php	include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.js.php";	?>
		<link href="/private/InterfaceAdmin.css.php" rel="StyleSheet" type="text/css">
		<style type="text/css">
			#contenu a ,#contenu td a:visited{
				color: #EFEFEF;
				text-decoration:none;
			}
			#contenu a:hover {
				color:<?= $SITE_FGCOLOR ?>;
				text-decoration: underline;
			}
		</style>
	</head>
	<body style="font-size:12px; color:#FEFEFE;">
		<center>
<?php
if( !isset($_POST['Section']) ) {
?>
			<div id="title">Créer l'entrée en base sur les 3 sites</div>
			<br><br><br>
			<form action="?" method="post" name="formAjout" id="formAjout">
				<select name="Section">
					<option value="Auto">Automatique</option>
					<option value="Manuel">Manuel</option>
				</select>
				<br><br>
				<select name="Condition">
					<option value="on">Active</option>
					<option value="of">Désactivée</option>
				</select>
				<br><br>
				<input type="submit" value="Créer une nouvelle requete" />
			</form>
<?php	}else {
		include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php";
		include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.js.php";
		echo "<script language='javascript' type='text/javascript' src='/scripts/win_utils.js'></script>\n";
		$tab = false;
		$result = false;
		$ok = true;
		$info = false;

		$ID_d = CreerRequete( $Section, $Condition );

		if( is_numeric($ID_d) ) {
			$result = array();
			$tab = array();

            foreach (SiteEnum::getAllSites() as $siteName) {
                if ($siteName === $SITE_NAME) {
                    continue;
                }

                $hostname = Application::getIocComponent('UrlHelper')->getDefaultHostForSiteName($siteName);
                $tab[$siteName] = file("https://admin." . $hostname . "/r/detecter_derives.base.php?Section=" . urlencode($Section) . "&Condition=" . urlencode($Condition) . "&id_d=" . $ID_d);
                foreach( $tab[$siteName] as $ligne ) {
					$lign = str_replace( array("Array","array","(",")","\n","\r","\t"," ","[0]","=>"), "" , $ligne);
					if( !empty($lign) && $lign ) {
						$result[$siteName][] = $lign;
					}
				}
            }

			foreach( $result as $site => $tmp ) {
				foreach( $tmp as $ligne ) {
					if( ( !is_numeric($ligne) || $ligne!=$ID_d ) && !empty($ligne) ) {
						$ok = false;
						$info.= $site." ==> ".$ligne."<br>\n";
					}
				}
			}
		}else {
			$ok = false;
			$info.= "erreur en local pas de répétition de la requete : ".$SITE_ID." ==> ".$ID_d;
		}

		if( !$ok && $info ) {
?>
			<div id="title">des erreurs sont survenus :</div>
			<div id="contenu">
			<br>
			<?= $ID_d?"Id recup local : ".$ID_d."<br>\n":"" ?>
			<br>
			<?= $info ?>
			<br>
<?php		}else {
			list( $pos , $sec ) = RecupDef( $ID_d );
?>
			<div id="title">Votre nouvel ID est : <b><?=$ID_d?></b></div>
			<div id="contenu">
				<br><br><br><br>
				<input type="button" onclick="editer(<?=$ID_d?>, '<?=$sec?>','<?=$pos?>','crea');" value="Rentrez les informations de la nouvelle requête" />
				<br><br><br><br>
<?php	}	?>
				<input type="button" onclick="automatiz(<?=$ID_d?>, 'auto');" value="Rentrer la requête SQL (développeur)" /a>
			</div>
<?php }	?>

</center>
	</body>
</html>
