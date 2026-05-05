<?php

include("/home/dirind/www/".$SITE_NAME."/scripts/See.inc.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/fonctions_date.php");

if ($SITE_ID == "di") {
	$substr_cat_val["Fr"] = 25; // Revues industrielles en
	$substr_cat_val["En"] = 25; // Industrial Magazines in
	$substr_cat_val["Es"] = 26; // Revistas industriales en
	$substr_cat_val["De"] = 28; // Industriezeitschriften auf
	$substr_cat_val["It"] = 24; // Riviste industriali in
} elseif ($SITE_ID == "ne") {
	$substr_cat_val["Fr"] = 21; // Revues nautiques en
	$substr_cat_val["En"] = 23; // Nautical Magazines in
	$substr_cat_val["Es"] = 22; // Revistas nauticas en
	$substr_cat_val["De"] = 31; // Wassersport-Zeitschriften auf
	$substr_cat_val["It"] = 21; // Riviste nautiche in
}

// on récupère les parutions et articles (di9)
$sql = "
	SELECT
		`P`.`ID`,
		`P`.`RefRevue`,
		`P`.`DateIssue`,
		`P`.`Type`,
		`P`.`Taille`,
		`P`.`TitreRedac`,
		#`P`.`OkParu`,
		`A`.`AssoFamille`,
		`A`.`Société4`,
		`A`.`Pay4`
	FROM
		`LiensUtiles-".mb_strtoupper($SITE_ID, PROJECT_CHARSET)."-donnees`.`Parution` AS `P`
		LEFT JOIN `LiensUtiles-".mb_strtoupper($SITE_ID, PROJECT_CHARSET)."-donnees`.`AnnonceursLiensUtiles` AS `A` ON `P`.`RefRevue` = `A`.`N°4`
	WHERE
		`P`.`Type` IS NOT NULL
		AND `P`.`DateIssue` > DATE_SUB(CURDATE(), INTERVAL 530 DAY)
		AND `P`.`OkParu` = -1
		AND `A`.`TypePart` IN ('Presse - Pub', 'Presse - Rédaction', 'Presse - Internet')
	ORDER BY
		`A`.`Pay4`,
		`A`.`Société4`,
		`A`.`AssoFamille`,
		`P`.`Type`,
		`P`.`DateIssue` DESC";
//530 jours => 17 mois et demi en gros (pour ne pas afficher ceux qui sont à plus de 18 mois inclus
$resultat = mysql_force_balanced_query($sql,"SQLAdmin",$SITE_ID,"SQLREAD");

// On récupère les valeurs du champ AssoFamille et RefRevue dans Annonceur qui
// correspond à RefFiche de LienUtile pour récupérer les ID de cette table afin
// de pouvoir afficher les photos et la pop up avec les infos sur le magazine/site
// comme sur l'ancienne interface.

$liste_asso_id   = "";
$liste_ref_revue = "";
$liste_pays      = "";

while ($tab = mysql_fetch_array($resultat)) {
	if (mb_strpos($liste_asso_id, "'".$tab["AssoFamille"]."'", 0, PROJECT_CHARSET) === false) {
		$liste_asso_id .= "'".$tab["AssoFamille"]."',";
	}
	if (mb_strpos($liste_asso_id, "'".$tab["RefRevue"]."'", 0, PROJECT_CHARSET) === false) {
		$liste_ref_revue .= "'".$tab["RefRevue"]."',";
	}
	if (mb_strpos($liste_pays, "'".$tab["Pay4"]."'", 0, PROJECT_CHARSET) === false) {
		$liste_pays .= "'".$tab["Pay4"]."',";
	}
}

$liste_pays = mb_substr($liste_pays, 0, mb_strlen($liste_pays, PROJECT_CHARSET) - 1, PROJECT_CHARSET);
$sql_pays = "
	SELECT
		C_Fr,
		C_".$l."
	FROM
		common.Country
	WHERE
		C_Fr IN (".$liste_pays.")";
$res_pays = mysql_load_balanced_query($sql_pays);

$pays = array();
while ($tab = mysql_fetch_array($res_pays)) {
	$pays[$tab["C_Fr"]] = $tab["C_".$l];
}

// on replace le pointeur de $resultat au debut
mysql_data_seek($resultat, 0);

$textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
	"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
	<head>
		<link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css" />
		<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
		<script src='/scripts/div_detail.js' type='text/javascript'></script>
		<script type="text/javascript">
			function EnregistreInfo(champ, valeur) {
				pathname = '/';
				myDomain = location.hostname;
				if (myDomain) {
					myDomain = "." + myDomain.replace(/(www|di.|ne.|admin)\./,"");
				} // if
				var largeExpDate = new Date();
				largeExpDate.setTime(largeExpDate.getTime() + (60 * 24 * 3600 * 1000));
				SetCookie(champ,valeur,largeExpDate,pathname,myDomain);
			}
			function ChangeLanguage(lang) {
				EnregistreInfo("l", lang);
				window.document.location.reload();
			}
			function SetCookie(name, value) {
				var argv = SetCookie.arguments;
				var argc = SetCookie.arguments.length;
				var expires = (argc > 2) ? argv[2] : null;
				var path = (argc > 3) ? argv[3] : null;
				var domain = (argc > 4) ? argv[4] : null;
				var secure = (argc > 5) ? argv[5] : false;
				document.cookie = name + "=" + escape (value) + ((expires == null) ? "" : ("; expires=" + expires.toGMTString())) + ((path == null) ? "" : (";path=" + path)) + ((domain == null) ? "" : ("; domain=" + domain)) + ((secure == true) ? "; secure" : "");
			}
			function open_img(id){
				window.open("/restricted/press_revue.php?part="+id,"PartDetail", "directories=no, location=no, menubar=no, resizable=yes, scrollbars=yes, status=no, toolbar=no");
			}
		</script>
		<style type='text/css'>a{color:#FFFFFF;}</style>
		<title><?= $SITE_LABEL ?> ---> <?= Translate(655); ?></title>
	</head>
	<body bgcolor="<?= $SITE_BGCOLOR ?>">
		<center>
			<table border="0" width="600">
				<tr>
					<td align="center" width="150">
						<!-- DEBUT LOGO + CHANGEMENT LANGUE-->
						<table border="0" cellpadding="0" cellspacing="0">
							<tr>
								<td>
									<a href="/" target="_blank"><img alt="<?= $SITE_LABEL ?>" border="0" src="/images_<?= $SITE_ID ?>/2ai/roul-anime.gif" /><img alt="<?= $SITE_LABEL ?>" border="0" src="/images_<?= $SITE_ID ?>/2ai/logo-di.gif" /></a>
								</td>
							</tr>
							<tr>
								<td>
									<a href="/" target="_blank"><img alt="<?= $SITE_LABEL ?>" border="0" src="/images_<?= $SITE_ID ?>/2ai/tgin-s-<?=$l?>.gif" /></a>
								</td>
							</tr>
							<tr>
								<td>
									<?= SeeThisIn($l, "", "", "advertisement"); ?>
								</td>
							</tr>
						</table>
						<!-- FIN LOGO + CHANGEMENT LANGUE-->
					</td>
					<td align=center valign=middle>
						<font color="#FFFFFF" size="5">
							<b><?= Translate(655); ?></b>
						</font>
					</td>
				</tr>
				<tr>
					<td align="center" colspan="2">
						<br />
						<br />
						<br />
						<font color="#FFFFFF" size="2">
<?php

echo "							" . str_replace("<br>\r\n", "<br />\n\t\t\t\t\t\t\t", Translate(656)) . "\n";

?>						</font>
						<br />
						<br />
						<br />
						<br />
					</td>
				</tr>
			</table>
			<table bgcolor="#FFFFFF" cellpadding="5" cellspacing="1">
<?php

ob_start();

?>				<tr bgcolor="<?= $SITE_FGCOLOR?>">
					<td align="center" width="10%">
						<font color="#FFFFFF" size="2">
							<b><?= Translate(6); ?></b>
						</font>
					</td>
					<td align="center" width="23%">
						<font color="#FFFFFF" size="2">
							<b><?= Translate(619); ?></b>
						</font>
					</td>
					<td align="center" width="30%">
						<font color="#FFFFFF" size="2">
							<b><?= Translate(606); ?></b>
						</font>
					</td>
					<td align="center" width="37%">
						<font color="#FFFFFF" size="2">
							<b><?= $textCleaningHelper->ucFirst(mb_substr(Translate(313), 2, NULL, PROJECT_CHARSET)); ?></b>
						</font>
					</td>
				</tr>
<?php

$entetes = ob_get_contents();

ob_end_flush();

$old_language     = "";
$old_asso_famille = "";

$i   = 0;
$cpt = mysql_num_rows($resultat);

for ($k = 0; $k < $cpt; $k++) {

	if (mysql_data_seek($resultat, $k)) {

		$tab = mysql_fetch_assoc($resultat);

		if (($tab["Pay4"] != $old_language) && ($old_language != "")) {
				echo $entetes."\n";
		} // if

		$old_language = $tab["Pay4"];

		if (($old_asso_famille != $tab["AssoFamille"])
		//	&& ((($tab["Type"] == "Pub") && ($tab["DateIssue"] >= date("Y-m-d", time()-730*24*3600)))
		//		|| (($tab["Type"] == "Rédac") && ($tab["DateIssue"] >= date("Y-m-d", time()-365*24*3600)) && ($tab["OkParu"] == -1)))) {
			&& (($tab["Type"] == "Pub")
				|| ($tab["Type"] == "Rédac"))) {


			$old_asso_famille = $tab["AssoFamille"];

			// on utilise l'ID récupéré depuis LienUtile pour l'image (+ le lien dessus)
			// le tri n'étant pas le même, on se replace au debut à chaque itération
			$id_revue = "";

			// on utilise l'ID récupéré depuis LienUtile pour l'image (+ le lien dessus)
			// le tri n'étant pas le même, on se replace au debut à chaque itération
			$ref_revue = $tab["RefRevue"];
			$id_pub    = "";

?>				<tr bgcolor="<?= $SITE_BGCOLOR ?>">
					<td align="center">
						<font color="#FFFFFF" size="2">
							<?= $textCleaningHelper->ucFirst($pays[$tab["Pay4"]])."\n"; ?>
						</font>
					</td>
					<!-- REVUES + COUVERTURES -->
					<td>
						<table cellpadding="5" cellspacing="1" width="100%">
							<tr>
								<td align="center" width="100">
								</td>
<?php

			//on contrôle que le nom de société ne soit pas trop grand
			$soc = $societe = $tab["Société4"];
			$alt = "";

			if ((!mb_strpos($soc, " ", 0, PROJECT_CHARSET)) && (mb_strlen($soc, PROJECT_CHARSET) > 19)) {

				$societe = mb_substr($soc, 0, 15, PROJECT_CHARSET)."...";
				$alt =
					"<div id=\"div_".$id_revue."\" style=\"border: 0px none #000000; display:none; position:absolute; z-index:2;\">
						<table bgcolor=\"#ffffdd\" style=\"border-color:black; border-style:solid; border-width:1px; text-align:justify;\">
							<tr>
								<td>
									<font size=\"1\">".$soc."</font>
								</td>
							</tr>
						</table>
					</div>";

			} // if

?>								<td <?php

			if ((!mb_strpos($soc, " ", 0, PROJECT_CHARSET)) && (mb_strlen($soc, PROJECT_CHARSET) > 16)) {

?>onMouseMove=" restartDetail('div_<?=$id_revue?>', event);" onMouseOut="stopDetail('div_<?=$id_revue?>');" onMouseOver="startDetail('div_<?= $id_revue ?>', event);"<?php

			} // if

?>>
									<font color="#FFFFFF" size="2">
										<?= htmlentities($societe, ENT_COMPAT, PROJECT_CHARSET); ?>
									</font>
<?php

			if ((!mb_strpos($soc, " ", 0, PROJECT_CHARSET)) && (mb_strlen($soc, PROJECT_CHARSET) > 16)) {
				echo $alt;
			} // if

?>								</td>
							</tr>
						</table>
					</td>
					<!-- PARUTIONS -->
					<td>
<?php

			if (($tab["Type"] == "Pub") && ($old_asso_famille == $tab["AssoFamille"]) && $id_pub != "") {

?>						<table cellpadding="5" cellspacing="1" width="100%">
							<tr>
								<td align="center" width="100">
										<a href="javascript:open_img('<?= "W" . $id_pub ?>');"><img border="0" src="/images_<?=$SITE_ID?>/parution/parution-p/W<?=$id_pub?>.jpg" /></a>
								</td>
								<td align="left">
									<font color="#FFFFFF" size="2">
<?php

				//tant qu'on a des publications pour la même revue
				$type         = $tab["Type"];
				$asso_famille = $tab["AssoFamille"];

				while (($tab["Type"] == $type) && ($tab["AssoFamille"] == $asso_famille)) {
					echo "										" . $tab["Taille"] . " " . Translate(379) . " - ";
					$date = affiche_date($tab["DateIssue"]);
					echo $date . "<br />\n";
					$tab = mysql_fetch_assoc($resultat);
				} // while

?>
									</font>
								</td>
							</tr>
						</table>
<?php

			} // if

?>					</td>
					<!-- ARTICLES -->
					<td align="left">
<?php

			if (($tab["Type"] == "Rédac") && ($old_asso_famille == $tab["AssoFamille"])) {

				$type = $tab["Type"];
				$asso_famille = $tab["AssoFamille"];

				$html = "";
				//tant qu'on a des articles pour la même revue
				while(($tab["Type"] == $type) && ($tab["AssoFamille"] == $asso_famille)) {
					$date = affiche_date($tab["DateIssue"]);
					$html .= "							<tr>\n";
					$html .= "								<td align=\"center\" width=\"100\">\n";
					$html .= "									<a href=\"javascript:open_img(".$tab["ID"].")\"><img border=\"0\" src=\"/images_".$SITE_ID."/parution/parution-p/".$tab["ID"].".jpg\" /></a>\n";
					$html .= "								</td>\n";
					$html .= "								<td>\n";
					$html .= "									<font color=\"#FFFFFF\" size=\"2\">\n";
					$html .= "										<b>".$date."</b>\n";
					$html .= "										<br />\n";
					$html .= "										" . $tab["TitreRedac"]."\n";
					$html .= "									</font>\n";
					$html .= "								</td>\n";
					$html .= "							</tr>\n";
					$tab = mysql_fetch_assoc($resultat);
				} // while

				if ($html != "") {
					echo "						<table cellpadding=\"5\" cellspacing=\"1\" width=\"100%\">\n";
					echo $html;
					echo "						</table>\n";
				} // if

			} // if

?>					</td>
				</tr>
<?php

			} // if

		} // if

	} // for

?>			</table>
			<br />
			<?= Translate(376); ?>
		</center>
	</body>
</html>
