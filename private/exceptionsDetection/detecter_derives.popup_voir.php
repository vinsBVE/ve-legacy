<?php
	include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php";
	include_once("geshi/geshi.php");
	// on recupere les infos
	list( $Pos , $Type ) = RecupDef( $ID );
	list( $Titre , $Commentaire , $bdd_access , $spec ) = RecupInfos( $ID );
	list( $AutomRq , $AutomCh ) = AutoInfo( $ID );
	$req_access = stripslashes(stripslashes($req_access));
	$requete = stripslashes(stripslashes($requete));
	$ReqSpec = ( $spec>=4 );
	$ComSpec = ( in_array($spec,array(2,6,7)) );
	$NomSpec = ( ($spec%2)==1 );
	// on traite les provenances pour les infos par defaut
	$requete = $requete?$requete:'';
	$req_access = !$bdd_access||$bdd_acess==' '||$bdd_access=='&nbsp;'?($req_access?$req_access:''):$bdd_access;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
	<head>
	<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>"/>
	<title>Informations : <?= stripslashes(str_replace( array('</a>','</A>'),'',$derive) ) ?></title>
	<style type="text/css">
		body{
			font-size:14pt;
		}
		table{
			font-size:12pt;
		}
		td {
			border: 1px solid <?= $SITE_FGCOLOR ?>;
			text-align:right;
		}
		a { font-weight:bold; color: <?= $SITE_FGCOLOR ?>;}
		#td_acs,#td_mysql{
			font-family:verdana,arial,sans-serif;
			font-size:10pt;
			width:700px;
		}
	</style>
	<script type="text/javascript" src="/scripts/win_utils.js"></script>
	<script type="text/javascript">
<?
	include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.util.js";
?>
	</script>
<?
	include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.js.php";
?>
	</head>
	<body style="background-color:<?= $SITE_BGCOLOR ?>;text-align:center;">
		<table style="background-color:#DFDFDF;" cellpadding="4" cellspacing="0">
			<tr>
				<td style="width:160px;">Nom de la requête : <?=$NomSpec?'<br/><span style="font-style:italic;font-size:10px">Spécifique '.$SITE_ID.'</span>':''?></td>
				<td style="width:700px;font-weight:bold;text-align:left;" id="td_intit"><?= stripslashes($Titre) ?></td>
			</tr>
			<tr>
				<td style="width:160px;">Statut : </td>
				<td style="width:700px;text-align:left;"><?= stripslashes($statut) ?></td>
			</tr>
			<tr>
				<td style="width:160px;">Commentaire : <?=$NomSpec?'<br/><i style="font-size:10px">Spécifique '.$SITE_ID.'</i>':''?></td>
				<td style="width:700px;text-align:left;" id="td_com"><?= str_replace("\n","<br>",stripslashes($Commentaire) ) ?></td>
			</tr>
			<tr>
				<td style="width:160px;" valign="top">Requête SQL : <br><i style="font-size:10px">Récupérée depuis la dérive en temps réel</i></td>
				<td style="width:700px;text-align:left;" id="td_mysql">
<?
				$geshi = new GeSHi(str_replace(array("<br>","<br/>","<br />"),"\n",stripslashes($requete)), 'sql');
echo("<!-- ".$requete." -->");
				$geshi->set_header_type(GESHI_HEADER_NONE);
				$geshi->set_tab_width(700);
				echo($geshi->parse_code());
?>
				</td>
			</tr>
			<tr>
				<td style="width:160px;" valign="top">Requete Access : <?=$NomSpec?'<br/><span style="font-style:italic;font-size:10px">Spécifique '.$SITE_ID.'</span>':''?></td>
				<td style="width:700px;text-align:left;" id="td_acs">
<?
				$geshi = new GeSHi(stripslashes($req_access), 'sql');
				$geshi->set_header_type(GESHI_HEADER_NONE);
				$geshi->set_tab_width(700);
				echo($geshi->parse_code());
?>
				</td>
			</tr>
			<tr>
				<td style="text-align:center;" colspan="2">
					<a href="#" onclick="editer(<?=$ID?>,'<?=$Type?>',<?=$Pos?>, true);return false;" style="margin-right:55px;">Editer les informations</a>
					<a href="#" onclick="window.opener.focus(); window.close();" style="margin-right:55px;">Fermer la fenêtre</a>
<?
	if($AutomRq && $AutomCh) {
?>
					<a href="#" onclick="automatiz(<?=$ID?>, false);" style="margin-left:55px;">Modifier en SQL (developpeur)</a>
<?
	}
?>
				</td>
			</tr>
		</table>
	</body>
</html>
