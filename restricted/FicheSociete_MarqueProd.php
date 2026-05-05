<?php
/**
* @addToTheme FicheSociete
* @section PopUpFicheSociete
* <strong>PopUp 'Choix de la marque'</strong> Ce popUp est appellé
*	- en Window.open lorsque l'on clique sur le champs marque de la fiche société (en droit stagiaire, commercial ou client)
*	- en inclusion lors du choix d'une définition (kw) pour un produit
*	.
* @param : $id_prod = id du produit pour lequel on change la marque
* @param : $alerteDoublon :valeur (null quand on vient de la FicheSociete, '1' quand ce script est inclus dans ValideKW)
*/
include_once("/home/dirind/www/".$SITE_NAME."/const/input.const.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
if( !has_right($s,$w,5) ) {
	header("Location: /");
	die("");
}
$langue_choisie = $_COOKIE["l"];

include_once("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FSProperty.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete.const.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/OutilsDeModification.class.php");
$tools = new OutilsDeModification();
include_once("/home/dirind/www/".$SITE_NAME."/restricted/nifty/divArrondie.class.php");
$divArr = new divArrondie(array('principale'));
$divArr->setDegrade('principale', true);

if($provenance=='FicheSociete_ValideKW'){
	$marqueActuelle = $tools->getChampsProduitActualise($id_prod, 'Marque');
}
else{
	$marqueActuelle = '';
}

/*
NOTE SUR LA GESTION DES MARQUES: Ticket 1998
- interface client :
    - insertion : saisir en majuscule uniquement (sauf pour DI, qui a la libre insertion)
    - modification : permettre de saisir des minuscules
- Interfaces internes (stagiaire et commericale) : on peut insérer des minuscules
*/
$conditionMinuscule = (	$provenance=='FicheSociete_ValideKW' && $SITE_ID!='di');

//lorsque l'on vient directement (ie.  pas par FicheSociete_ValideKW.php) on a pas $tab
if (!$tab){
	$tab = array();
	has_doublon($s, $tab, false); //$tab modifié par référence
}

?>
<HTML>
<HEAD>
	<TITLE>
		<?=$SITE_LABEL?>
	</TITLE>
	<LINK rel="stylesheet" href="FicheSociete_Style.css" type="text/css">
	<script language="Javascript" src="/restricted/FicheSociete.js"></script>
	<script language="Javascript" src="/restricted/string.js"></script>
	<script language="javascript" src="/scripts/win_utils.js"></script>
	<?
	include_once("/home/dirind/www/".$SITE_NAME."/restricted/ajax.js.php");
    echo $divArr->getHtmlHead();
	?>
	<script>
		//initialisation
		fenetre = window.opener;
		marque_vide = 0;
		<?php
		//php->js de detecteDoublon
		if ($provenance=='FicheSociete_ValideKW'){
		?>
			dd = true;
		<?php
		}
		else{
		?>
			dd = false;
		<?php
		}
		?>

		function upperMarque(){
			//on met tout en majuscule
			<?php
			if($conditionMinuscule) {
			?>
			document.getElementById("marque").value = document.getElementById("marque").value.toUpperCase();
			<?php
			}
			?>
			return true;
		}

		function valide_marque(){
			//////////////////////////////////////////////////////////////////////////////////////////////////////
			//est-ce-que la marque entrée est  différente de toutes les autres marques de ce kw ?
			var marque = trim(document.getElementById("marque").value);
			<?php
			$tabMarqueDoublon = array();
			if($tab){
				foreach($tab[$id_prod] as $k=>$t) {
					if ($t){
						$tabMarqueDoublon[] = ''.trim(str_replace('\"','§§guille§§',addslashes($t)));
					}
					else{
						$tabMarqueDoublon[] = ' ';
					}
				}
				if(count($tabMarqueDoublon)>0){
					$strArray = '"'.str_replace('§§guille§§','\"',implode('", "',$tabMarqueDoublon)).'"';
				}
				else{
					$strArray ='';
				}
			}
			?>
			tabMarques = new Array(<?=$strArray?>);
			identique = false;
			for(i=0; i<tabMarques.length; i++){	//todo: un parcours partiel
				if(trim(tabMarques[i]).toUpperCase()==trim(marque).toUpperCase()) {
					identique = true;
				}
			}
			//////////////////////////////////////////////////////////////////////////////////////////////////////

			//////////////////////////////////////////////////////////////////////////////////////////////////////
			//oui
			if (!identique){
				if (!dd) fenetre.document.getElementById("text_marque_<?=$id_prod?>").innerHTML = "<i><?=Translate(714,$langue_choisie)?></i>";
				marque_tmp_old  = document.getElementById("marque").value;

				// Change for issue 2334
				marque_tmp = marque_tmp_old.replace("%u2013", "-");

				if(marque_vide == 1){
					//on met tout en majuscule
					<?php
					if($conditionMinuscule) {
					?>
					marque_tmp = marque_tmp.toUpperCase();
					<?php
					}
					?>
				}
				if (!dd) {
					if(document.getElementById("marque").value.length > 0){
						fenetre.document.getElementById("marque_<?=$id_prod?>").size = document.getElementById("marque").value.length+5;
					}
					fenetre.document.getElementById("marque_<?=$id_prod?>").value = marque_tmp;
				}

				var url = "FicheSociete_EnregistreInfo.php?type=Marque&val="+escape(marque_tmp).replace(/\+/g,'\%2B')+"&p=<?=$id_prod?>&s=<?=$s?>&w=<?=$w?>&profil=<?=$profil?>"
				sjaxIt(url);

				<?php
				if ($provenance!='FicheSociete_ValideKW'){
				?>
				window.close();
				<?php
				}
				else{
				?>
				document.getElementById('suggest_kw').submit();
				<?php
				}
				?>


			}
			//////////////////////////////////////////////////////////////////////////////////////////////////////
			//non, il y a une marque identique
			else{
				alert("<?=str_replace(array("\r","\n"),array("","\\n"),  Translate(1263,$langue_choisie))?>");
			}
		}

		function est_vide_marque(){
			if (!dd){
				try{
					champ_marque = fenetre.document.getElementById("marque_<?=$id_prod?>");
					document.getElementById("marque").value = champ_marque.value;
				}catch(e){};

				if(document.getElementById("marque").value.length > 0){
					marque_vide = 0;
				}
				else{
					marque_vide = 1;
				}
			}
		}
	</SCRIPT>
</HEAD>

<BODY onLoad="est_vide_marque();" bgcolor="<?php echo $SITE_BGCOLOR;?>">
	<input type='hidden' id='premierChargement' value='0'>
	<script>
		//si le script est inclus dans ValideKW
		//mémorisation de la taille actuelle de la fenetre
		//(attention apparement, il faut utiliser offsetWidth JUSTE APRES body
		memW = document.body.offsetWidth;
		memH = document.body.offsetHeight;
		window.width = 100;
	</script>
	<table cellpadding="5" cellspacing="0" style="border-collapse:collapse; width:100%; height:100%">
		<TR>
			<TD align="center" valign="middle" height="100%">
			<div id="principale" align="center" style="padding:10px;" >
				<?php
				if ($provenance=='FicheSociete_ValideKW'){?>
					<div style="background:#FFEEEE; border:#FF0000 1px solid; color:red; width:80%;margin-top:100px;margin-bottom:50px;">
						<?=Translate(726,$langue_choisie)?>
					</div>
					<br><br>
<?php
				}
?>
				<?=Translate(717,$langue_choisie)?><br><br>
				<INPUT type="text" value="<?=$marqueActuelle?>" size="<?=MARQUE_SIZE?>" name="marque" id="marque" maxlength="<?=MAX_MARQUE_COUNT?>" >
				<INPUT type="button" value="<?=Translate(436,$langue_choisie)?>" onClick="upperMarque(); valide_marque()">
				<?php
			if ($provenance=='FicheSociete_ValideKW'){?>
						<br><br>
					<div style="width:80%;margin-top:100px;margin-bottom:200px;">
                    </div>
<?php
			}
?>
			</div>
			</TD>
		</TR>
	</table>
	<script language="javascript">document.getElementById('marque').focus();</script>
</BODY>
</HTML>
