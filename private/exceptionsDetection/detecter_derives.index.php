<?php
/**
 * @addtotheme detection_derives detection des derives
 * @section __info_tech  Information techniques
 *
 * Procédure pour créer une derive :
 * - Récupérer la requète Access,
 * - Créer un fichier se basant sur le modèle des existant,
 * - Attacher une attention particulière au nom du fichier et le numero de la
 *   derive, rajouter une ligne dans detecter_derives.spec.php, lancer la pop up
 *   "Création, Modification...".
 * French : http://trac.popfactory.fr/directindustry.com/wiki/interface_detecter_derives
 * Englidh : http://redmine.pop-development.sg/wiki/ve/Exception
 *
 */
if (!$SITE_ID && $argv[1]) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/DivClicDroit.class.php");
/* -------------------------------------------------------------------------
   PARAMETRES
   ------------------------------------------------------------------------- */
ini_set("max_execution_time","0");
if ($config_test) {
	$NoteDebug->Affiche = true;
}
$langues  = array("Fr", "En", "Es", "De", "It");
$img_wait = "&nbsp;<img align='center' style='position: absolute;margin-left: -69px;margin-top: -4px;' id='wait_img' src='https://".make_url_site($l, 'img')."/images_".$SITE_ID."/2ai/wait.gif' border=0 />";
$objMenuA = new DivClicDroit("MenuTypeAuto", 420, "#545454", "solid", "1", "#6f7f6f", "itemMenuType", "itemMenuTypeOn");
$objMenuA->AddItem("Voir les informations", "voir_information", "voir_info");
$objMenuA->AddItem("Editer les informations", "editer_information", "edit_info");
$objMenuA->AddItem("Supprimer définitivement la requête", "DemandeSuppRequete", "demande_supp");
$objMenuA->AddItem("Lancer la requête", "lance_derive_auto", "lance_derivA");
$objMenuA->AddItem("Passer la requête en Manuel", "change_type_requete", "auto");
$objMenuM = new DivClicDroit("MenuTypeManuel", 420, "#545454", "solid", "1", "#6f7f6f", "itemMenuType", "itemMenuTypeOn");
$objMenuM->AddItem("Voir les informations", "voir_information_manuel", "voir_info");
$objMenuM->AddItem("Editer les informations", "editer_information", "edit_info");
$objMenuM->AddItem("Supprimer définitivement la requête ", "DemandeSuppRequete", "demande_supp");
$objMenuM->AddItem("Lancer la requête", "lance_derive_manuel", "lance_derivM");
$objMenuM->AddItem("Passer la requête en Automatique", "change_type_requete", "manuel");
/* -------------------------------------------------------------------------
   SPECIFICATIONS
   ------------------------------------------------------------------------- */
// tableau de script et info deriv a completer si on rajoute des dérives
include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.spec.php";
/* -------------------------------------------------------------------------
   AFFICHAGE DE LA PAGE
   ------------------------------------------------------------------------- */
echo '<?xml version="1.0" encoding="' . PROJECT_CHARSET . '"?>'."\n";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html>
<head>
	<title>Détecter dérives</title>
	<link rel="StyleSheet" type="text/css" href="detecter_derives.css.php" />
	<link rel="StyleSheet" type="text/css" href="/private/InterfaceAdmin.css.php" />
    <script type="text/javascript" src="/lib/jquery/jquery.js"></script>
	<script type="text/javascript" src="/scripts/win_utils.js"></script>
	<script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
	<script type="text/vbscript" src="/restricted/vbs/virtualexpo.vbs.php"></script>
<?php
include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.fun.js.php";
include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.js.php";
?>	<script type="text/javascript">
	// <![CDATA[
<?php
include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.fun.js";
include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.util.js";
?>	//]]>
	</script>

    <script type="text/javascript">
        jQuery(document).ready(function() {
            // Gestion des action manuelles.
            var modalSelector = jQuery('#modal-manual');
            modalSelector.css('display','none');

            jQuery('.link_manual').click(function(event){
                jQuery('#modal-overlay').css({
                   'display':'block',
                   'width': jQuery(document).width(),
                   'height': jQuery(document).height()
                });

                modalSelector.css({
                   'display':'block',
                   'position':'absolute',
                   'border':'solid black 2px',
                   'top':jQuery(window).scrollTop() + ( jQuery(window).width() * 0.05 ),
                   'left': jQuery(window).width() * 0.05,
                   'color':'#000',
                   'z-index':'100',
                   'width': jQuery(window).width() * 0.9,
                   'height': 'auto'
                });

                modalSelector.html('<center><a href="#" class="modal-close modal-close-style">Fermer</a></center>');
                var url = jQuery(this).attr('href');
                jQuery.ajax({ // fonction permettant de faire de l'ajax
                    type: "GET", // methode de transmission des données au fichier php
                    url: url, // url du fichier
                    timeout: 1800000,
                    dataType: 'html',
                    success: function(html){ // si l'appel a bien fonctionné
                        modalSelector.append(html);
                        modalSelector.find('table').addClass('tab_result');
                        modalSelector.find('a.modal-close').click(function(){
                            modalSelector.html('');
                            modalSelector.css('display','none');
                            jQuery('#modal-overlay').css('display','none');
                            modalSelector.find('a.modal-close').unbind('click');
                            return false;
                        });
                    },
                    error: function(jqXHR, textStatus, errorThrown){
                        alert('l\'action n\'a pas pu être chargée.');
                    }
                 });

                 return false;
            });
        });
    </script>
</head>
<body>

<div id="modal-manual"></div>
<div id="modal-overlay"></div>
<?=$objMenuA->PrintDiv();?>
<?=$objMenuM->PrintDiv();?>
	<div id="title">INTERFACE DE DETECTION DES DÉRIVES</div>
<?php
echo $NoteDebug->Wiki('interface_detecter_derives');
$NoteDebug->Calque();
?>
<center>
<a name="haut"></a>
<table cellspacing="0" cellpadding="0" border="0" style="width: 100%;background-color: <?php echo $SITE_BGCOLOR;?>">
    <tr>
        <td style="border: none;width: 33%;text-align: left;">
			<form action="/private/exceptionsDetection/detecter_derives.popup_voir.php" name="voir_requete" id="voir_requete" method="post">
				<input type="hidden" name="requete" id="requete" value="" />
				<input type="hidden" name="req_access" id="req_access" value="" />
				<input type="hidden" name="derive" id="derive" value="" />
				<input type="hidden" name="statut" id="statut" value="" />
				<input type="hidden" name="ID" id="ID" value="" />
			</form>
			<div style="padding-left: 25px;">
				<input type="button" onclick="WinListeNew = window.open('http://<?php echo make_url_site($l, 'admin'); ?>/private/exceptionsDetection/detecter_derives.news.php','Gazette_<?php echo $SITE_ID; ?>_<?php echo $SITE_NAME; ?>','menubar=no, location=no, scrollbars=yes, status=no , resizable=yes , '+centered_param(900,700)); WinListeNew.focus(); return false;" value="Création, Modification en cours et Requêtes en Attente"/>
			</div>
		</td>
<?php
// Préparation des requetes
$date_traitement = array();
$range_derive    = array();
$deriv_comm      = array();
$info_deriv      = array();
PrepaRequetes();
// Trier le tableau
foreach ($range_derive as $t => $tab ) {
	ksort($range_derive[$t]);
}
/* -------------------------------------------------------------------------
   TRAITEMENT AUTOMATIQUE
   ------------------------------------------------------------------------- */
?>
        <td style="border: none;width: 34%;text-align: center;">
			<a href="#traitement_manuel">Aller directement au traitement manuel</a>
        </td>
        <td style="border: none;width: 33%;text-align: right;">
			<input type="button" onclick="start_requete();" value=" Démarrer " id="demar_req_1"/>
			<input type="button" onclick="pause_requete();" value=" Pause " id="pause_req_1"/>
		</td>
    </tr>
</table>
<div id="inform_autorise_haut" class="autorise"></div>
<table width="100%" cellspacing="1" cellpadding="0" style="color:#000000;" id="tab_auto">
	<colgroup>
		<col width="70"/>
		<col width="40"/>
		<col width="10"/>
		<col/>
		<col width="20%"/>
	</colgroup>
	<tr id="titre">
		<th>Ordre</th>
		<th>ID</th>
		<th>&nbsp;</th>
		<th>Intitulé</th>
		<th>Date de traitement</th>
	</tr>
<?php
$ancre = 0;
$aff_ancre = false;
foreach ($range_derive['Auto'] as $i => $tab) {
	$id = $tab[0];
	$actif = $tab[1];
	$act = ($actif == 'on');
	$num = ($i % 2) + 1 ;
	if ($i % 10 == 1) {
		$aff_ancre = true;
	}
	else {
		$aff_ancre = false;
	}
	echo('
	<tr style="'.($act ? "" : "display : none;").'">
		<td id="tab_auto_'.$i.'" class="td_nb">
			<img id="sup_auto_'.$i.'" src="/images_'.$SITE_ID.'/2ai/fleche-sup.gif" class="asc" onclick=" '."change_ordre_requete('-', this);".'"/>
			<span id="ordre_auto_'.$i.'" class="ordre">'.$i.'</span>
			<img id="inf_auto_'.$i.'" src="/images_'.$SITE_ID.'/2ai/fleche-inf.gif" class="desc" onclick=" '."change_ordre_requete('+', this);".'"/>
		</td>
		<td id="idrow_'.$i.'" class="td_nb">'.$id.'</td>
		<td id="actif_'.$i.'" class="td_nb" title="'.($act?'Désa':'A').'ctiver la dérive">');
	if ($aff_ancre) {
		echo '					<a name="pos_'.$ancre.'">';
		$ancre++;
	}
	echo '<img id="img_auto_'.$i.'" style="cursor:pointer;" onclick="change_etat_requete(this);" name="'.$actif.'" src="/images_'.$SITE_ID.'/2ai/feu_'.($act ? 'vert' : 'rouge').'.jpg"/>';
	if($aff_ancre) {
		echo '</a>'."\n";
	}
	echo('
		</td>
		<td id="visu_'.$i.'" class="div_deriv'.$num.'">
			<div id="info_'.$id.'" class="'.($act ? '' : 'inactif').'">
				<a href="#'.$id.'" onclick="indique_requete('.$id.');" '.$objMenuA->AddDivMenu().' onmouseout="montre_etiquette(&#39;bubulle_'.$id.'&#39;,0);" onmousemove="montre_etiquette(&#39;bubulle_'.$id.'&#39;,1);" id="Auto_'.$id.'_'.$i.'">'.$info_deriv[$id].'</a>
			</div>
			<div id="bubulle_'.$id.'" style="display:none;" class="etiquette">
				'.$deriv_comm[$id].'
			</div>
		</td>
		<td id="stat_'.$i.'" class="div_deriv'.$num.'">
			<div style="text-align: center;" id="td_'.$id.'" class="'.($act ? '' : 'inactif').'" onmouseout="montre_etiquette(&#39;bulle_'.$id.'&#39;,0);" onmousemove="montre_etiquette(&#39;bulle_'.$id.'&#39;,1);">
				&nbsp;'.($act ? 'A' : 'Ina').'ctive&nbsp;
			</div>
			<div id="bulle_'.$id.'" style="display:none;" class="etiquette"></div>
		</td>
	</tr>');

	if (isset($param_deriv[$id])) {
		$script_deriv[$id].= $param_deriv[$id];
	}
	echo '				<script type="text/javascript">add_requete("'.$script_deriv[$id].'","'.$id.'","'.$date_traitement[$id].'","'.$actif.'");</script>'."\n";
}
?>
</table>
<div id="inform_autorise_bas" class="autorise"></div>
<?php
/* -------------------------------------------------------------------------
   TRAITEMENT MANUEL (1ère PARTIE)
   ------------------------------------------------------------------------- */
?>
<div align="right">
	<input type="button" onclick="start_requete();" value=" Démarrer " id="demar_req_2"/>
	<input type="button" onclick="pause_requete();" value=" Pause " id="pause_req_2"/>
</div>
<br/>
<form action="?" name="rafrachir" method="get">
	<input type="submit" value="Rafraichir : pour réarranger le(s) déplacée(s) et afficher les nouvelles"/>
</form>
<br/>
<h1>
	<a name="traitement_manuel" onclick="affich('tab_manuel',false);" title="Deplie/Replie les inactifs" style="cursor:pointer; text-decoration:underline; font-size:12px;">Traitement Manuel</a>
</h1>
<table id="tab_manuel" cellpadding="0" cellspacing="1" style="color : #000000;" width="100%">
	<tr>
		<th width="70">Ordre</th>
		<th width="30">ID</th>
		<th width="10">&nbsp;</th>
		<th>Intitulé</th>
	</tr>
<?php
foreach ($range_derive['Manuel'] as $i => $tab) {
	$id = $tab[0];
	$actif = $tab[1];
	$act = ($actif == 'on');
	$num = ($i % 2) + 1 ;
	if (isset($param_deriv[$id])) {
		$script_deriv[$id].= $param_deriv[$id];
	}
	echo('
	<tr style="'.($act ? "" : "display : none;").'">
		<td id="tab_manuel_'.($i).'" class="td_nb">
			<img id="sup_manuel_'.$i.'" src="/images_'.$SITE_ID.'/2ai/fleche-sup.gif" class="asc" onclick=" '."change_ordre_requete('-', this);".'" />
			<span id="ordre_manuel__'.$i.'" class="ordre">'.$i.'</span>
			<img id="inf_manuel_'.$i.'" src="/images_'.$SITE_ID.'/2ai/fleche-inf.gif" class="desc" onclick="'."change_ordre_requete('+',this);".'" />
		</td>
		<td id="idrow_'.$i.'" class="td_nb">'.$id.'</td>
		<td id="actif_'.$i.'" class="td_nb">
			<img id="img_manuel_'.$i.'" onclick="change_etat_requete(this);" style="cursor : pointer;" src="/images_'.$SITE_ID.'/2ai/feu_'.($act ? 'vert' : 'rouge').'.jpg" />
		</td>
		<td id="visu_'.$i.'" class="div_deriv'.$num.'">
			<div class="'.($act ? '' : 'inactif').'" onmouseout="montre_etiquette(&#39;bubulle_'.$id.'&#39;,0);" onmousemove="montre_etiquette(&#39;bubulle_'.$id.'&#39;,1);" id="info_'.$id.'">
				<a class="link_manual" href="'.$script_deriv[$id].'" '.(!in_array($id, $exclu_auto) ? $objMenuM->AddDivMenu() : '').' id="Manuel_'.$id.'_'.$i.'">'.$info_deriv[$id].'</a>
			</div>
			<div id="bubulle_'.$id.'" style="display:none;" class="etiquette">
				'.($config_test ? '<b style="font-size : 11px;"> id=&quot;'.$id.'&quot; </b><br/>' : '').'
				'.$deriv_comm[$id].'
			</div>
			<div id="bulle_'.$id.'" style="display:none;" class="etiquette"></div>
		</td>
	</tr>
	<script language="javascript" type="text/javascript">add_manuel("'.$actif.'");</script>');
}
?>
</table>
<br/>
<br/>
</center>
<?php
/* -------------------------------------------------------------------------
   TRAITEMENT MANUEL (2ème PARTIE)
   ------------------------------------------------------------------------- */
?>
<table id="tab_result" align="center" border="0" cellpadding="0" cellspacing="1" name="tab_result" width="90%">
	<tr>
		<th width="80">Etat</th>
		<th width="20">ID</th>
		<th>Info + Action</th>
	</tr>
<?php
$ancre = 0;
foreach ($range_derive['Auto'] as $i => $tab) {
	$id = $tab[0];
	$actif = $tab[1];
	echo('
	<tr id="tr_'.$i.'" style="'.($actif=="on" ? "" : "display : none;").'">
		<td valign="top" align="center" id="elle_'.$i.'">
			<h2>
				<a href="#pos_'.$ancre.'" name="'.$id.'" onclick="indique_requete('.$id.');"><span id="etat_result_'.$i.'"><u>'.($actif == 'on' ? 'A' : 'Ina').'ctive</u></span></a>&nbsp;
			</h2>
		</td>
		<td valign="top" align="center" id="num_'.$i.'">
			<a href="#bas_'.$id.'" title="Voir le bas des résultats">'.$id.'</a>
		</td>
		<td valign="top" id="result_'.$i.'">
			<span id="h2_'.$id.'" style="float : right; padding: 2px 15px 2px 15px; background-color : '.$SITE_FGCOLOR.';"></span>
			<a name="haut_'.$id.'"></a>
			<h2>
				<a onclick="'."aff_derive('requete_".$id."', '-1');".'" style="cursor:pointer;" title="Replie/Deplie le tableaux de résultats">&nbsp;'.$info_deriv[$id].'&nbsp;</a>
				<input type="button" value="Executer" onclick="'."lance_requete('".$id."', false, true);".'"/>
				<a href="#haut" onclick="desindique_requete('.$id.');">[ HAUT DE LA PAGE ]</a>
			</h2>
			<div id="requete_'.$id.'"></div>
			<div class="derive_info" id="bt_info_'.$id.'" style="display : none;">
				<a onclick="voir_info_requete('.$id.');" title="Avoir plus d\'info : date, requete sql et access">Information</a>
			</div>
		</td>
	</tr>');
	if ($i % 10 == 1 && $i > 5) {
		$ancre++;
	}
}
?>
</table>
<script type="text/javascript" src="/private/liste_tecos_soc.js.php"></script>
<?php
$NoteDebug->Affiche();
?>
</body>
</html>
