<?php
/**
 *
 * Selection d'une zone geographique avec exclusion possible de sous-parties..
 *
 */
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include("/home/dirind/www/".$SITE_NAME."/private/calcDownCountry.fun.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/Country.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/helpZone/helpZoneAffichage.class.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
	<title>Modification zone Géographique</title>
	<link type="text/css" rel="stylesheet" href="/restricted/FicheSociete_Style.css" />
	<style type="text/css">
	body{
		background-color:<?=$SITE_BGCOLOR?>;
		text-align:center;
	}
	table div{
		margin:auto;
	}
	.button_col{
		background-color:<?=$SITE_FGCOLOR?>;
		border:1px solid white;
		color:<?=$SITE_BGCOLOR?>;
		font-weight:bold
	}
	</style>
	<script type="text/javascript">
	//<![CDATA[
	function change_liste(liste,liste_arrivee){
		var texte_plus;
		document.getElementById("listes_pays_out").options.length = 0;
		texte_plus = ":IN";
		var indice = document.getElementById(liste).selectedIndex;
		var o = new Option(document.getElementById(liste).options[indice].text+texte_plus,document.getElementById(liste).value);
		document.getElementById(liste_arrivee).options[document.getElementById(liste_arrivee).length] = o;
		liste_fils = liste_Pays[document.getElementById(liste).value].fils
		tableau_fils = liste_fils.split("$$");
		document.getElementById(liste_arrivee).options[document.getElementById(liste_arrivee).length-1].style.color = "#0A9A0A";
		var nb_fils;
		nb_fils = tableau_fils.length;
		var option_fils;
		var reg = new RegExp("§§","g");
		for(var i=0;i<nb_fils-1;i++){
			decoupe_fils = tableau_fils[i].split(reg);
			id_fils = decoupe_fils[0];
			nom_fils = decoupe_fils[1];
			indice = document.getElementById("listes_pays_out").length;
			option_fils = new Option(nom_fils,id_fils);
			document.getElementById("listes_pays_out").options[indice] = option_fils;
		}
	}
	function change_liste2(liste,liste_arrivee){
		var texte_plus;
		texte_plus = ":OUT";
		var indice = document.getElementById(liste).selectedIndex;
		var o = new Option(document.getElementById(liste).options[indice].text+texte_plus,document.getElementById(liste).value);
		document.getElementById(liste_arrivee).options[document.getElementById(liste_arrivee).length] = o;
		document.getElementById(liste_arrivee).options[document.getElementById(liste_arrivee).length-1].style.color="#E7350D";
	}
	function supprime_element(liste){
		liste.options[liste.selectedIndex] = null;
	}
	function vider_liste(id){
		document.getElementById(id).options.length = 0;
	}
	function recup_ID(nom_pays){
		nb_pays_total = tab_ind.length;
		var ID_pays;
		for(var i=0;i<nb_pays_total;i++){
			var id_cours = tab_ind[i];
			if(liste_Pays[id_cours].nom == nom_pays){
				ID_pays =  liste_Pays[id_cours].ID;
			}
		}
		return ID_pays;
	}
	function valide_saisie(){
		var indice_deuxpts;
		var nb_pays = document.getElementById("listes_pays_in").length;
		var url = "";
		var url_pays = "";
		for(var i=0;i<nb_pays;i++){
			nom_pays = document.getElementById("listes_pays_in").options[i].text;
			id_pays = document.getElementById("listes_pays_in").options[i].value;
			indice_deuxpts = nom_pays.indexOf(":");
			vrai_nom_pays = nom_pays.substr(0,indice_deuxpts);
			etat_pays = nom_pays.substr(indice_deuxpts+1,nom_pays.length);
			if(etat_pays=="IN"){
				url = url+"IN:"+id_pays+"§§";
				url_pays = url_pays+"IN:"+vrai_nom_pays+"§§";
			}
			else{
				url = url+"OUT:"+id_pays+"§§";
				url_pays = url_pays+"OUT:"+vrai_nom_pays+"§§";
			}
		}
		window.opener.document.getElementById("liste_zone_bascule").value = url;
		window.opener.document.getElementById("liste_pays_bascule").value = url_pays;
		window.opener.affiche_zone('<?=$SITE_BGCOLOR?>');
		window.close();
	}
	function Pays(un_nom,un_ID,des_fils){
		this.nom = un_nom;
		this.ID = un_ID;
		this.fils = des_fils;
	}
	//]]>
	</script>
<?php
//FONCTION RECURSIVE DE RECHERCHE DES "SOUS-PAYS" DU GROUPE SELECTIONNE
function recherche_sousPays($Identifiant,$level,$premiere){
	$requete_recherche = "SELECT ID,C_Fr,Level FROM common.Country WHERE RefLevelSup='$Identifiant'";
	$resultat_recherche = mysql_load_balanced_cache_query($requete_recherche);
	static $tabID;
	static $tabCFr;
	static $tabLevel;
	if($premiere){
		$tabID = array();
		$tabCFr = array();
		$tabLevel = array();
	}
	while($rows_recherche = mysql_fetch_array($resultat_recherche)){
		$tabID[] = $rows_recherche["ID"];
		$tabCFr[] = $rows_recherche["C_Fr"];
		$tabLevel[] = $rows_recherche["Level"];
		$tabCFr = recherche_sousPays($rows_recherche["ID"],$rows_recherche["Level"],false);
	}
	return $tabCFr;
}
function concat($tableau,$nom){
	//static $liste_concat;
	$taille = count($tableau);
	$liste_concat="";
	for($i=0;$i<$taille;$i++){
		$liste_concat = $liste_concat.$tableau[$i]."§§".$nom[$tableau[$i]]."$$";
	}
	return $liste_concat;
}
$requete_CatPays = "SELECT ID,C_Fr,Level FROM common.Country ORDER BY Level DESC";
$resultat_CatPays = mysql_load_balanced_cache_query($requete_CatPays);
$ind_CatPays = 0;
while ($rows_CatPays = mysql_fetch_array($resultat_CatPays)){
	$tab_IDPays[$ind_CatPays] = $rows_CatPays["ID"];
	$tab_CFrPays[$ind_CatPays] = $rows_CatPays["C_Fr"];
	$tab_LevelPays[$ind_CatPays] = $rows_CatPays["Level"];
	$ind_CatPays++;
}
$nbPays = count($tab_IDPays);
$nb_liste_out = count($tab_tousPays);
echo('
	<script type="text/javascript">
	var liste_Pays=new Array;
	var tab_ind = new Array;');
for($i=0;$i<$nbPays;$i++) {
    $liste_fils=array();
	if($tab_LevelPays[$i]>0){
        $liste_fils = DownCountry($tab_IDPays[$i],$tab_LevelPays[$i]);
    	//on enleve le premier element car c'est le pere (dans downcountry le premier fils d'un pays est lui meme)
    	array_shift($liste_fils);
	}
	foreach ($liste_fils as $idfils){
		$liste_nomfils[$idfils] = getCountryName($idfils,"Fr");
	}
	$liste_ok = concat($liste_fils,$liste_nomfils);
	echo ('
	var Pays_'.$tab_IDPays[$i].'= new Pays("'.$tab_CFrPays[$i].'","'.$tab_IDPays[$i].'","'.$liste_ok.'");
	liste_Pays[\''.$tab_IDPays[$i].'\'] = Pays_'.$tab_IDPays[$i].';
	tab_ind['.$i.'] = '.$tab_IDPays[$i].';');
}
echo('
	</script>
');
//Ajout du javascript pour afficher l'aide
echo(jsAide());
?>
</head>
<body>
<?php
// affichage du bouton activer / désactiver l'aide
echo helpZoneAffichage::getHtmlBoutonsOnOff();
// déclaration des aides sur les cellules du bandeau haut de recherche
$help1=new helpZoneAffichage("zonegeo","monde","1px solid red");
$help2=new helpZoneAffichage("zonegeo","zonegeog","1px solid red");
$help3=new helpZoneAffichage("zonegeo","paysaexclu","1px solid red");
$help4=new helpZoneAffichage("zonegeo","btvider","2px solid red");
?>
<br>
<form id="listes" action="FicheSociete_ZoneGeo.php" method="get">
	<table style="border:0px;width:100%;">
		<tr>
			<td style="width:33%;color:#FFFFFF;">Monde</td>
			<td style="width:34%;color:#FFFFFF;">&nbsp;</td>
			<td style="width:33%;color:#FFFFFF;">Pays à Exclure</td>
		</tr>
		<tr>
			<td>
				<?php if (isset ($help1)) echo '<div '.$help1->InTheBalise().'style="width:200px;"'.' >';?>
				<select name="listes_zones" id="listes_zones" size="15" ondblclick="change_liste('listes_zones','listes_pays_in')" class="select_zone">
				<?php if (isset ($help1)) echo '</div >'; ?>
<?php
for($i=0;$i<$nbPays;$i++){
	echo('
					<option value="'.($tab_IDPays[$i]).'"> '.$tab_CFrPays[$i].' </option>');
}
?>
				</select>
			</td>
			<td style="color:#FFFFFF;">&nbsp;</td>
			<td>
				<?php if (isset ($help3)) echo '<div '.$help3->InTheBalise().'style="width:200px;"'.' >';?>
				<select name="listes_pays_out" id="listes_pays_out" size="15" ondblclick="change_liste2('listes_pays_out','listes_pays_in');"  class="select_zone">
				<?php if (isset ($help3)) echo '</div >'; ?>
<?php
$paysout=false;
$nb_tousPays = count($tab_tousPays);
for($i=0;$i<$nb_tousPays;$i++){
	$res = preg_replace("/[\\\]/","",$tab_tousPays[$i]);
	$tab_tousPays[$i] = $res;
	$paysout=true;
	echo('
					<option value="'.($i+1).'"> '.$res.' </option>');
}
if($paysout==false){
	echo('
					<option>---</option>');
}
?>
				</select>
			</td>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td style="color:#FFFFFF;">Zone Géographique</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td colspan="3">
				<?php if (isset ($help2)) echo '<div '.$help2->InTheBalise().'style="width:200px;"'.' >';?>
				<select name="listes_pays_in" id="listes_pays_in" size="15" ondblclick="supprime_element(this)" class="select_zone">
				<?php if (isset ($help2)) echo '</div >'; ?>
<?php
$paysin=false;
for($i=0;$i<$nb_select;$i++){
	$paysin=true;
	$res = preg_replace("/[\\\]/","",$tab_Pays_select[$i]);
	$tab_Pays_select[$i] = $res;
	echo('
					<option class="vert" value="'.($i+1).'">'.$res.':IN</option>');
}
for($i=0;$i<$nb_Paysout;$i++){
	$paysin=true;
	$res = preg_replace("/[\\\]/","",$tab_Pays_out[$i]);
	$tab_Pays_out[$i] = $res;
	echo('
					<option class="rouge" value="'.($i+$nb_select+1).'">'.$res.':OUT</option>');
}
// juste pour être conforme en xhtml => pas de select sans option
if($paysin==false){
	echo('
					<option>---</option>');
}
?>
				</select>
			</td>
		</tr>
	</table>
	<div>
		<input type="hidden" name="nb_select" value="<?=$nb_select?>" />
		<input type="hidden" name="nb_Paysout" value="<?=$nb_Paysout?>" />
<?php
for($i=0;$i<$nb_select;$i++){
	echo('
		<input type="hidden" name="tab_Pays_select[]" value="'.$tab_Pays_select[$i].'" />');
}
for($i=0;$i<$nb_tousPays;$i++){
	echo('
		<input type="hidden" name="tab_tousPays[]" value="'.$tab_tousPays[$i].'" />');
}
for($i=0;$i<$nb_Paysout;$i++){
	echo('
		<input type="hidden" name="tab_Pays_out[]" value="'.$tab_Pays_out[$i].'" />');
}
?>
		<input type="hidden" name="s" value="<?=$s?>" />
		<input type="hidden" name="w" value="<?=$w?>" />
	</div>
</form>
<form id="validation" action="FicheSociete_ValideZone.php" method="post">
	<table style="width:35%;"><tr><td>
<?php
for($i=0;$i<$nb_select;$i++){
	echo('
		<input type="hidden" name="tab_Pays_select[]" value="'.$tab_Pays_select[$i].'" />');
}
for($i=0;$i<$nb_Paysout;$i++){
	echo('
		<input type="hidden" name="tab_Pays_out[]" value="'.$tab_Pays_out[$i].'" />');
}
?>
		<input type="hidden" name="s" value="<?=$s?>" />
		<input type="hidden" name="w" value="<?=$w?>" />
		<input type="button" value="Valider" onclick="valide_saisie()" class="button_col"/>
		</td><td>
		<input type="button" value="Annuler" onclick="window.close()" class="button_col" style="margin-left:5px;"/>
		</td><td >
		<?php if (isset ($help4)) echo '<div '.$help4->InTheBalise().' >';?>
		<input type="button" value="Vider la liste" name="vider" onclick="vider_liste('listes_pays_in');" class="button_col" style="margin-right:0px;" />
		<input type="hidden" value="0" name="vide" />
		<?php if (isset ($help4)) echo '</div >'; ?>
		</td></tr></table>


</form>
<?php
$result='
<script type="text/javascript">';
if($paysin==false){
	$result.='
vider_liste(\'listes_pays_in\');';
}
if($paysout==false){
	$result.='
vider_liste(\'listes_pays_out\');';
}
$result.='
</script>';
if($paysout==false || $paysin==false){
	echo($result);
}
//Fermeture du script de la zone d'aide
echo(initAide(false));
?>
</body>
</html>
