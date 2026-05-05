<?
/** 
* @theme Fiche Societe Client
*
* Message interface bloquée
* @param id_trad = id du message a afficher !!
*
*/

//au depart cette interface n'etait utilisée que pour id_trad = 718 (sans utilisation du param...) donc s'il n'y est pas on remet celui la...
include_once("/home/dirind/www/".$SITE_NAME."/restricted/nifty/divArrondie.class.php");
$divArr = new divArrondie(array('principale'));
$divArr->setDegrade('principale', true);

if(!$id_trad) $id_trad = 718;
$langue_choisie = $_COOKIE["l"];
?>
<HTML>
	<HEAD>
		<TITLE>
		<?=$SITE_LABEL?>
		</TITLE>
		<?php
		echo $divArr->getHtmlHead();
		?>
		<LINK rel="stylesheet" href="FicheSociete_Style.css" type="text/css"> 
	</HEAD>
	<BODY bgcolor="<?php echo $SITE_BGCOLOR;?>"  style="margin:0px;">
	<table width="100%" ><tr height="150px"><td align="center" valign="middle">
		<div id="principale" style="margin:20px; padding:20px;" >
			<?=Translate($id_trad,$langue_choisie)?>
		</div>	
	</td></tr></table>
	</BODY>
</HTML>
