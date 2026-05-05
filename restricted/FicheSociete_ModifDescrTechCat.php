<?php

/**
 * Script destiné a afficher la pop up d'édition d'un commentaire sur un élément, catégorie, sous catégorie,....
 *
 */

$page="Catégories";
$langue_choisie = $_COOKIE["l"];
$action = $_GET["action"];
$idcat = $_GET["idcat"];
$type_cat = $_GET["type_cat"];
$id2type = array('Cat' => 'cat', 'SousCat' => 'sscat');
$todo = isset($_REQUEST['todo']) ? $_REQUEST['todo'] : 'close';

include_once(Application::getPathBeginning()."/restricted/FicheSociete_DroitDI.php");

if(strtolower($type_cat)=="cat"){
	$sql = "SELECT
				Cat.AssoTech,
				Cat.CatFr,
				Cat.DescriptionTechnique
	       FROM
	       		Cat
	       WHERE
	       		Cat.ID = '".$idcat."'";
	$cat = 'CatFr';
}
elseif(strtolower($type_cat)=="souscat"){
	$sql = "SELECT
				Cat.AssoTech,
				SousCat.SubCatFr,
				SousCat.DescriptionTechnique
		   FROM
		   		SousCat,
		   		Cat,
		   		LienCatSousCat
		   WHERE
		   		SousCat.ID = '".$idcat."'
		   		AND SousCat.ID = LienCatSousCat.RefSousCat
		   		AND LienCatSousCat.RefCat=Cat.ID";
	$cat = 'SubCatFr';
}
$res = mysql_load_balanced_cache_query($sql);
$result = mysql_fetch_array($res);
?>
<html>
<head>
	<title><?=Application::getSiteLabel()?></title>
	<style>
	    body {
	        font-size : 12px;
	        font-family : Arial, Helvetica, sans-serif;
	        color : ;
	        background-color : ;
	    }
	    td {
	        font-size : xx-small;
	        font-family : Arial, Helvetica, sans-serif;
	        color : ;
	    }
	</style>
	<script type="text/javascript" src="/restricted/ckeditor/ckeditor.js"></script>
<?php
	if($action=="modif") {
		Application::getPage()->getCSM()->registerHeadVar('HeadGlobalJsVar_squareImg', 'https://'.make_url_site(Application::getLanguage()).'/images_'.Application::getSiteId().'/helpzone/carre.png');
?>
	<script type="text/javascript" src="/restricted/FicheSociete_ModifDescrTechCat.js"></script>
<?php
	}
?>
</head>
<body link="#0000FF" alink="#FF0000" vlink="#800080" <?php if($action=="modif") echo 'onload="initCKeditor();"'; ?> >
<?php
$NoteDebug->Calque();
echo $NoteDebug->Wiki('info_aide_en_ligne', 2);
?>
	<center>
		<p><b>Description Technique</b> : <?=$result[$cat]?> (<i><?=$result["AssoTech"]?></i>)</p>
	<?php
	if($action=="modif") {
	?>
		<form action="FicheSociete_ModifDescrTechCat.php?droit=<?=$droit?>&action=enreg&idcat=<?=$idcat?>&type_cat=<?=$type_cat?>" method="POST" id="enregDescrTechCat" onsubmit="window.opener.refresh();" >
            <textarea id="descr_tech" name="descr_tech" rows="48" cols="110">
			<?php
				$currentDesc = $result["DescriptionTechnique"];
				if(strtolower($type_cat)=="cat"){
					$file = Application::getPathBeginning()."/restricted/FicheSociete_descrTechCatDefaut.html";
				}
				elseif(strtolower($type_cat)=="souscat"){
					$file = Application::getPathBeginning()."/restricted/FicheSociete_descrTechSousCatDefaut.html";
				}
				if(file_exists($file)){
					$defaultDesc = file_get_contents($file);
					if($showDefaultDesc == "on"){
						echo $defaultDesc;
					}
				}
				echo $currentDesc;
			?>
            </textarea>
			<br>
			<input id="fermer" type="button" value="Enregistrer" onClick="this.form.action += '&amp;todo=close'; this.form.submit();" />
		</form>
		<form action="" method="POST" id="viewDefaultDescr">
			<?php
			if($showDefaultDesc == "on"){
			?>
				<input type="hidden" name="showDefaultDesc" value="off" />
				<input type="button" value="Cacher Tableau par défaut" onClick="this.form.submit();" />
			<?php
			}
			else{
			?>
				<input type="hidden" name="showDefaultDesc" value="on" />
			<?php
			}
			?>
		</form>
	<?
	}
	elseif($action=="enreg") {
		$text = $_POST["descr_tech"];
		//on met a jour la description technique de la table $type_cat (= Cat ou SousCat)
		$update = "UPDATE ".$type_cat." SET DescriptionTechnique = '".str_replace("<br>", "\n", addslashes(stripslashes($text)))."' WHERE ID ='".$idcat."'";
		$rupdate = mysql_load_balanced_ALL_query($update);
	?>
		<script language="Javascript">
			<?php
			if($todo == 'close') { ?>
				window.location.href = window.location.href.replace(/action=enreg/, "action=modif")
			<?php } elseif($todo == 'visual') { ?>
			windowObject = window.open('http://<?php echo make_url_site($l) ?>/restricted/detailComment.php?type=<?php echo $id2type[$type_cat] ?>&id=<?php echo $idcat ?>', 'DetailComment', 'status=no,toolbar=no,location=no,menubar=no,scrollbars=yes,resizable=yes');
			if(windowObject == null) {
				document.write('<center><button onclick="window.location.href = window.location.href.replace(/action=enreg/, \'action=modif\')">Revenir à l\'éditeur</button><br/>Les modifications ont quand même étaient enregistrées.</center>');
				alert('vous devez autoriser les popup sur ce site');
			}else{
				window.location.href = window.location.href.replace(/action=enreg/, "action=modif");
			}
			<?php } ?>
		</script>
	<? } ?>

	</center>
<?php
$NoteDebug->Affiche();
?>
</body>
</html>
