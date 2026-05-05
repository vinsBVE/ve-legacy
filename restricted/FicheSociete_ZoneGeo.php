<HTML>
<HEAD>
<TITLE> Modification zone Géographique </TITLE>
<STYLE type="text/CSS">

select
{
	font-family : Arial ;
	font-size : 12px ;
	width : 200px ;
}

/* élément de couleur rouge */
option.rouge
{
	color : #E7350D ;
	background-color : #FFFFFF ;
}

/* élément de couleur verte */
option.vert
{
	color : #0A9A0A ;
	background-color : #FFFFFF ;
}

body
  {
		font-size : 12;
		font-family : Arial, Helvetica, sans-serif;
		color : ;
		background-color : ;
  }
  td
  {
	    font-size : 12;
		font-family : Arial, Helvetica, sans-serif;
		color : ;
  }
  select
  {
	    font-size : 12;
		font-family : Arial, Helvetica, sans-serif;
		color : ;
  }

</STYLE>

<SCRIPT language="JavaScript">

function ajoute_pays(liste_depart,liste_arrivee)
{
	var o = new Option(documet.forms["liste"].elements[liste_depart].value,form.valeur.value);
		form.liste.options[form.liste.options.length]=o;
	document.forms["listes"].elements[liste_arrivee].add
}

function change_liste(liste,liste_arrivee)
{
	var texte_plus;

	document.forms["listes"].elements["listes_pays_out"].options.length = 0;
	texte_plus = ":IN";

	var indice = document.forms["listes"].elements[liste].selectedIndex;
	var o = new Option(document.forms["listes"].elements[liste].options[indice].text+texte_plus,document.forms["listes"].elements[liste].value);
	document.forms["listes"].elements[liste_arrivee].options[document.forms["listes"].elements[liste_arrivee].length] = o;

	liste_fils = liste_Pays[document.forms["listes"].elements[liste].value].fils
	tableau_fils = liste_fils.split("$$");

	document.forms["listes"].elements[liste_arrivee].options[document.forms["listes"].elements[liste_arrivee].length-1].style.color = "#0A9A0A";

	var nb_fils;
	nb_fils = tableau_fils.length;
	var option_fils;
	for(var i=0;i<nb_fils-1;i++)
	{
		indice = document.forms["listes"].elements["listes_pays_out"].length;
		option_fils = new Option(tableau_fils[i],i);
		document.forms["listes"].elements["listes_pays_out"].options[indice] = option_fils;
	}
}

function change_liste2(liste,liste_arrivee)
{
	var texte_plus;
	texte_plus = ":OUT";

	var indice = document.forms["listes"].elements[liste].selectedIndex;
	var o = new Option(document.forms["listes"].elements[liste].options[indice].text+texte_plus,document.forms["listes"].elements[liste].value);
	document.forms["listes"].elements[liste_arrivee].options[document.forms["listes"].elements[liste_arrivee].length] = o;
	document.forms["listes"].elements[liste_arrivee].options[document.forms["listes"].elements[liste_arrivee].length-1].style.color = "#E7350D";
}

function supprime_element()
{
	//alert(document.forms["listes"].elements["listes_pays_in"].selectedIndex);
	document.forms["listes"].elements["listes_pays_in"].options[document.forms["listes"].elements["listes_pays_in"].selectedIndex] = null;
	//list.options[list.options.selectedIndex]=null;
}

function vider_liste()
{
	document.forms["listes"].elements["listes_pays_in"].options.length = 0;
}

function recup_ID(nom_pays)
{
	nb_pays_total = tab_ind.length;
	var ID_pays;
	for(var i=0;i<nb_pays_total;i++)
	{
		var id_cours = tab_ind[i];

		if(liste_Pays[id_cours].nom == nom_pays)
		{
			ID_pays =  liste_Pays[id_cours].ID;
		}
	}
	return ID_pays;

}

function valide_saisie()
{
	var indice_deuxpts;
	var nb_pays = document.forms["listes"].elements["listes_pays_in"].length;
	var url="FicheSociete_ValideZone.php?"
	for(var i=0;i<nb_pays;i++)
	{
		nom_pays = document.forms["listes"].elements["listes_pays_in"].options[i].text;
		indice_deuxpts = nom_pays.indexOf(":");
		vrai_nom_pays = nom_pays.substr(0,indice_deuxpts);
		etat_pays = nom_pays.substr(indice_deuxpts+1,nom_pays.length);
		ID_pays = recup_ID(vrai_nom_pays);
		if(etat_pays=="IN")
		{
			url = url+"tab_Pays_select[]="+vrai_nom_pays+"&";
		}
		else
		{
			url = url+"tab_Pays_out[]="+vrai_nom_pays+"&";
		}
	}
	url=url+"s=<?=$s?>";
	//alert("url de validation: "+url);
	document.location.href=url;
}


function Pays(un_nom,un_ID,des_fils)
{
	this.nom = un_nom;
	this.ID = un_ID;
	this.fils = des_fils;
}

</SCRIPT>


</HEAD>

<?php
include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");

//FONCTION RECURSIVE DE RECHERCHE DES "SOUS-PAYS" DU GROUPE SELECTIONNE
function recherche_sousPays($Identifiant,$level,$premiere)
{
	$requete_recherche = "SELECT ID,C_Fr,Level FROM common.Country WHERE RefLevelSup='$Identifiant'";
	$resultat_recherche = mysql_load_balanced_cache_query($requete_recherche);

	static $tabID;
	static $tabCFr;
	static $tabLevel;

	if($premiere)
	{
		$tabID = array();
		$tabCFr = array();
		$tabLevel = array();
	}

	while($rows_recherche = mysql_fetch_array($resultat_recherche))
	{
		$tabID[] = $rows_recherche["ID"];
		$tabCFr[] = $rows_recherche["C_Fr"];
		$tabLevel[] = $rows_recherche["Level"];

		$test++;

		$tabCFr = recherche_sousPays($rows_recherche["ID"],$rows_recherche["Level"],false);
	}

	return $tabCFr;
}

function concat($tableau)
{
	//static $liste_concat;
	$taille = count($tableau);
	$liste_concat;
	for($i=0;$i<$taille;$i++)
	{
		$liste_concat = $liste_concat.$tableau[$i]."$$";
	}
	return $liste_concat;
}


$requete_CatPays = "SELECT ID,C_Fr,Level FROM common.Country ORDER BY Level DESC";
$resultat_CatPays = mysql_load_balanced_cache_query($requete_CatPays);

$ind_CatPays = 0;

while ($rows_CatPays = mysql_fetch_array($resultat_CatPays))
{
	$tab_IDPays[$ind_CatPays] = $rows_CatPays["ID"];
	$tab_CFrPays[$ind_CatPays] = $rows_CatPays["C_Fr"];
	$tab_LevelPays[$ind_CatPays] = $rows_CatPays["Level"];
	$ind_CatPays++;
}

$nbPays = count($tab_IDPays);
$nb_liste_out = count($tab_tousPays);

echo "<SCRIPT language=\"JavaScript\">";
echo "var liste_Pays=new Array;\n";
echo "var tab_ind = new Array;\n";
for($i=0;$i<$nbPays;$i++)
{
	$liste_fils = recherche_sousPays($tab_IDPays[$i],$tab_LevelPays[$i],true);
	$liste_ok = concat($liste_fils);
	echo "var Pays_".$tab_IDPays[$i]."= new Pays(\"".$tab_CFrPays[$i]."\",\"".$tab_IDPays[$i]."\",\"".$liste_ok."\");\n";
	echo "liste_Pays[\"$tab_IDPays[$i]\"] = Pays_$tab_IDPays[$i];\n";
	echo "tab_ind[$i] = $tab_IDPays[$i];";

}
echo "</SCRIPT>";


//PREMIERE OUVERTURE DE LA PAGE
	// RECUPERATION DE LA ZONE GEOGRAPHIQUE EN COURS
$requete_ZoneGeo = "SELECT ListeZoneGeo FROM Societe WHERE ID=" . (int)$s;
$resultat_ZoneGeo = mysql_load_balanced_cache_query($requete_ZoneGeo);
$rows_ZoneGeo = mysql_fetch_array($resultat_ZoneGeo);
$liste_ZoneGeo = $rows_ZoneGeo["ListeZoneGeo"];
//echo "liste: $liste_ZoneGeo";
$tab_res = preg_split("/;/",$liste_ZoneGeo);

$nb_occurence = count($tab_res);
//echo "nb: ".$nb_occurence;
//print_r($tab_res);
$indice = 0;
for($i=0;$i<$nb_occurence;$i++)
{
	$tab_Id[$indice] = $tab_res[$i];
	$i++;
	$tab_pays[$indice] = $tab_res[$i];
	$i++;
	$tab_etat[$indice] = $tab_res[$i];
	$indice++;
}
$nb_occ = count($tab_pays)-1;
$ind_select = 0;
$ind_out = 0;
for($i=0;$i<$nb_occ;$i++)
{
	$tab_pays[$i] = preg_replace("/\s:\sIN/","",$tab_pays[$i]);
	$tab_pays[$i] = preg_replace("/\s:\sOUT/","",$tab_pays[$i]);
	if($tab_etat[$i] == "IN")
	{
		$tab_Pays_select[$ind_select] = $tab_pays[$i];
		$ind_select++;
		//echo "$tab_pays[$i] => IN";
	}
	else if($tab_etat[$i] == "OUT")
	{
		$tab_Pays_out[$ind_out] = $tab_pays[$i];
		$ind_out++;
		//echo "$tab_pays[$i] => OUT";
	}
}
$nb_select=count($tab_Pays_select);
$nb_Paysout = count($tab_Pays_out);


?>

<BODY>
<CENTER>
<FORM name="listes" action="FicheSociete_ZoneGeo.php" method="GET">
<TABLE Border="0">
<TR>
<TD align="center" colspan="2" width="50%">Monde</TD>
<TD align="center" colspan="2" width="50%">Pays à Exclure</TD>
</TR>
<TR>
<TD align="center" colspan="2" width="50%">
<SELECT name="listes_zones" size="15" onDblClick="change_liste('listes_zones','listes_pays_in')" >
<?
for($i=0;$i<$nbPays;$i++)
{
	echo "<OPTION value=".($tab_IDPays[$i])."> $tab_CFrPays[$i] </OPTION>\n";
}
?>
</SELECT>
</TD>
<TD colspan="2" align="center" width="50%">
<SELECT color="red" name="listes_pays_out" size="15" onDblClick="change_liste2('listes_pays_out','listes_pays_in')" >
<?
$nb_tousPays = count($tab_tousPays);

for($i=0;$i<$nb_tousPays;$i++)
{
	$res = preg_replace("/[\\\]/","",$tab_tousPays[$i]);
	$tab_tousPays[$i] = $res;
	echo "<OPTION value=".($i+1)."> $res </OPTION>";
}
?>
</SELECT>
</TD>
</TR>
<TR>
<TD align="center" valign="midlle" width="33%">

</TD>
<TD colspan="2" align="center" width="33%"> Zone Géographique
</TD>
<TD width="33%">&nbsp;
</TD>
</TR>
<TR>
<TD width="33%" align="center">
<INPUT type="hidden" value="0" name="vide">
<INPUT type="button" value="Vider la liste" name="vider" onClick="vider_liste()">
</TD>
<TD align="center" colspan="2" width="33%">
<SELECT name="listes_pays_in" size="15" onDblClick="supprime_element()">
<?

for($i=0;$i<$nb_select;$i++)
{
	$res = preg_replace("/[\\\]/","",$tab_Pays_select[$i]);
	$tab_Pays_select[$i] = $res;

	echo "<OPTION class=\"vert\" value=\"".($i+1)."\"><FONT color=\"#7AA4CD\">$res:IN</FONT></OPTION>\n";
}
for($i=0;$i<$nb_Paysout;$i++)
{
	$res = preg_replace("/[\\\]/","",$tab_Pays_out[$i]);
	$tab_Pays_out[$i] = $res;
	echo "<OPTION class=\"rouge\" value=\"".($i+$nb_select+1)."\">$res:OUT</OPTION>\n";
}

?>
</SELECT>
</TD>
<TD width="33%">
</TD>
</TR>
</TABLE>
<INPUT type="hidden" name="nb_select" value="<?=$nb_select?>">
<INPUT type="hidden" name="nb_Paysout" value="<?=$nb_Paysout?>">
<?
for($i=0;$i<$nb_select;$i++)
{
	echo "<INPUT type=\"hidden\" name=\"tab_Pays_select[]\" value=\"$tab_Pays_select[$i]\">";
}
for($i=0;$i<$nb_tousPays;$i++)
{
	echo "<INPUT type=\"hidden\" name=\"tab_tousPays[]]\" value=\"$tab_tousPays[$i]\">";
}
for($i=0;$i<$nb_Paysout;$i++)
{
	echo "<INPUT type=\"hidden\" name=\"tab_Pays_out[]]\" value=\"$tab_Pays_out[$i]\">";
}
?>
<INPUT type="hidden" name="s" value="<?=$s?>">
<INPUT type="hidden" name="w" value="<?=$w?>">
</FORM>
<FORM name="validation" action="FicheSociete_ValideZone.php" method="POST">
<?
for($i=0;$i<$nb_select;$i++)
{
	echo "<INPUT type=\"hidden\" name=\"tab_Pays_select[]\" value=\"$tab_Pays_select[$i]\">";
}
for($i=0;$i<$nb_Paysout;$i++)
{
	echo "<INPUT type=\"hidden\" name=\"tab_Pays_out[]]\" value=\"$tab_Pays_out[$i]\">";
}
?>
<INPUT type="hidden" name="s" value="<?=$s?>">
<INPUT type="hidden" name="w" value="<?=$w?>">
<TABLE>
<TR>
<TD align="center">
<INPUT type="button" value="Valider" onClick="valide_saisie()">
</TD>
<TD align="center">
<INPUT type="button" value="Annuler" onClick="window.close()">
</TD>
</TR>
</TABLE>
</FORM>
</CENTER>
</BODY>
