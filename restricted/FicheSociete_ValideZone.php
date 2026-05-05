<HTML>
<HEAD>
<SCRIPT Language="JavaScript">

function fermer()
{
	setTimeout("hide_waitsearch();",10000);
}

function hide_waitsearch()
{
	if(document.layers)
	{							// NN4
		document.waitsearch.visibility="hidden";
	}
	if(document.all)
	{								// IE
		document.all.waitsearch.style.visibility="hidden";
	}
	if(!document.all && document.getElementById)
	{	// NN6
		document.getElementById("waitsearch").style.visibility="hidden";
	}
	//window.opener.document.location.reload();
	window.close();
}

function vide_tab_zone()
{
	tab = window.opener.document.getElementById("tab_zone");
	var taille = tab.rows.length;
	for(var i=0;i<taille;i++)
	{
		tab.deleteRow(0);
	}
}

function insert_ligne_zone(num_enr,label)
{
	tab = window.opener.document.getElementById("tab_zone");


	ligne = tab.insertRow();
	taille = tab.rows.length;
	ligne.id = "zone_"+taille;
	cellule = ligne.insertCell();
	cellule.valign="top";
	cellule.align="left";
	cellule.innerHTML = "- "+label;

}

</SCRIPT>
<STYLE>
body
  {
		font-size : 10;
		font-family : Arial, Helvetica, sans-serif;
		color : ;
		background-color : ;
  }
</STYLE>
</HEAD>
<?php

$nb_in = count($tab_Pays_select);
$nb_out = count($tab_Pays_out);

//REHCERCHE SI Pays_pere est père de Pays_enfant
function est_Pere($Pays_pere,$Pays_enfant,$test)
{
	static $contient;
	$contient = $test;

	$ID_pere = recherche_ID($Pays_pere);
	$tab_fils2 = recherche_fils($ID_pere);
	$nb_fils_dupere = count($tab_fils2);

	for($i=0;$i<$nb_fils_dupere;$i++)
	{

		$Pays_enfant_tmp = stripslashes($Pays_enfant);
		if($tab_fils2[$i]==$Pays_enfant_tmp)
		{
			$contient++;
		}
		$contient = est_Pere($tab_fils2[$i],$Pays_enfant,$contient);
	}
	return $contient;
}

function recherche_ID($pays)
{
	if(!preg_match("/\\\'/",$pays))
	{
		$res = preg_replace("/[\']/","\\\'",$pays);
	}
	else
	{
		$res = $pays;
	}
	$sql_rechercheID = "SELECT ID FROM common.Country WHERE C_Fr='$res'";
	$resultat_rechercheID = mysql_load_balanced_cache_query($sql_rechercheID);
	$rows_rechercheID = mysql_fetch_array($resultat_rechercheID);
	$chercheID = $rows_rechercheID["ID"];

	return $chercheID;
}

function recherche_frere($Identifiant)
{
	$sql_IDPere = "SELECT RefLevelSup FROM common.Country WHERE ID='$Identifiant'";
	$resultat_IDPere = mysql_load_balanced_cache_query($sql_IDPere);
	$rows_IDPere = mysql_fetch_array($resultat_IDPere);
	$IDPere = $rows_IDPere["RefLevelSup"];

	$sql_frere = "SELECT ID FROM common.Country WHERE RefLevelSup='$IDPere' AND Country.ID!='$Identifiant'";
	$resultat_frere = mysql_load_balanced_cache_query($sql_frere);
	while($rows_frere = mysql_fetch_array($resultat_frere))
	{
		$liste_frere[] = $rows_frere["ID"];
	}
	return $liste_frere;
}

function recherche_levelSup($Identifiant,$max)
{
	global $nb_in;
	global $tab_Pays_select;

	static $tabCFr;

	$requete_levelSup = "SELECT C_Fr,RefLevelSup,Level FROM common.Country WHERE ID='$Identifiant' AND Country.Level<'$max'";
	$resultat_levelSup = mysql_load_balanced_cache_query($requete_levelSup);
	$rows_levelSup = mysql_fetch_array($resultat_levelSup);
	if($rows_levelSup)
	{
		$tabCFr[] = $rows_levelSup["C_Fr"];

		if($rows_levelSup["RefLevelSup"]!=0)
		{
			$tabCFr = recherche_levelSup($rows_levelSup["RefLevelSup"],$max);
		}
	}

	return $tabCFr;
}

function recherche_fils($IDpays)
{
	$requete_recherche = "SELECT ID,C_Fr,Level FROM common.Country WHERE RefLevelSup='$IDpays'";
	$resultat_recherche = mysql_load_balanced_cache_query($requete_recherche);

	static $tabID;
	static $tabLevel;

	while($rows_recherche = mysql_fetch_array($resultat_recherche))
	{
		$tabID[] = $rows_recherche["ID"];
		$tab_fils2[] = $rows_recherche["C_Fr"];
		$tabLevel[] = $rows_recherche["Level"];

		//$tab_fils2 = recherche_fils($rows_recherche["ID"]);
	}

	return $tab_fils2;
}

function recherche_fils_direct($IDpays,$indice)
{
	$requete_recherche = "SELECT ID,C_Fr,Level FROM common.Country WHERE RefLevelSup='$IDpays'";
	$resultat_recherche = mysql_load_balanced_cache_query($requete_recherche);

	static $tabID;
	static $tabLevel;

	while($rows_recherche = mysql_fetch_array($resultat_recherche))
	{
		$tabID[$indice] = $rows_recherche["ID"];
		$tab_fils[$indice] = $rows_recherche["C_Fr"];
		$tabLevel[$indice] = $rows_recherche["Level"];

		$indice++;

		$test++;
	}

	return $tab_fils;
}

//SI PAS DE PAYS OUT: ON INSERE TOUTES LES ENTREES SIMPLEMENT DANS LA TABLE AssoSocietePays et dans la table SocieteMODIF
if($nb_out==0)
{
	//SUPPRESSION DE TOUTES LES ANCIENNES ENTREES DANS LA TABLE POUR LA SOCIETE S
	$sql_delete = "DELETE FROM AssoSocietePaysModif WHERE RefSociete='$s'";
	$resultat_delete = mysql_load_balanced_cache_query($sql_delete);

	?>
	<SCRIPT language="Javascript">
	vide_tab_zone();
	</SCRIPT>
	<?php

	$requete_sql = "UPDATE Societe SET ListeZoneGeo='";


	for($i=0;$i<$nb_in;$i++){
		$sql_info ="SELECT * FROM common.Country WHERE C_Fr='$tab_Pays_select[$i]'";
		$resultat_info = mysql_load_balanced_cache_query($sql_info);
		$rows_info = mysql_fetch_array($resultat_info);

		$info_ID = $rows_info["ID"];

		$sql_insertion = "INSERT INTO AssoSocietePaysModif (RefSociete,RefPays,MAJ) VALUES ('$s','$info_ID',NOW(NULL))";
		$resultat_insertion = mysql_load_balanced_cache_query($sql_insertion);

		?>
		<SCRIPT language="Javascript">
		insert_ligne_zone(<?=$i?>,"<?=$tab_Pays_select[$i]?>");
		</SCRIPT>
		<?php


		$ID = recherche_ID($tab_Pays_select[$i]);
		$requete_sql = $requete_sql."$ID;$tab_Pays_select[$i] : IN;IN;";
	}
	$requete_sql = $requete_sql."' WHERE ID='$s'";
	$res_sql = mysql_load_balanced_cache_query($requete_sql);

}
else
{
	//GESTION EN CAS DE PRESENCE DE OUT
	for($i=0;$i<$nb_out;$i++)
	{
		$sql_ID_Pays_out = "SELECT ID,RefLevelSup FROM common.Country WHERE C_Fr='$tab_Pays_out[$i]'";
		$resultat_ID_Pays_out = mysql_load_balanced_cache_query($sql_ID_Pays_out);
		$rows_ID_Pays_out = mysql_fetch_array($resultat_ID_Pays_out);
		$ID_Pays_out = $rows_ID_Pays_out["ID"];
		$refLevelSup_Pays_out = $rows_ID_Pays_out["RefLevelSup"];

		$tab_result_frere = recherche_frere($ID_Pays_out);
		$nb_frere = count($tab_result_frere);

		$max_level = 0;

		for($t=0;$t<$nb_in;$t++)
		{
			$contient = 0;
			$contient = est_pere($tab_Pays_select[$t],$tab_Pays_out[$i],0);
			if($contient > 0)
			{
				$ID = recherche_ID($tab_Pays_select[$t]);
				$sql_level_pere = "SELECT Level FROM common.Country WHERE ID='$ID'";
				$resultat_level = mysql_load_balanced_cache_query($sql_level_pere);
				$rows_level = mysql_fetch_array($resultat_level);
				$level_pere = $rows_level["Level"];
				if($level_pere > $max_level)
				{
					$max_level = $level_pere;
				}
			}
		}


		$max_level++;
	 	//RECHERCHE DE TOUS LES PERE DES PAYS OUT JUSQU'A UN CERTAIN LEVEL'
		$tab_pere = recherche_levelSup($refLevelSup_Pays_out,$max_level);
		$nb_pere = count($tab_pere);

		for($j=0;$j<$nb_pere;$j++){

			//RECHERCHE DES FILS DIRECTS POUR CHACUN DES PERES
			$ID = recherche_Id($tab_pere[$j]);
			$tab_fils3 = recherche_fils_direct($ID,0);
			$nb_fils_direct = count($tab_fils3);

			for($k=0;$k<$nb_fils_direct;$k++){
				$tab_out_tmp = stripslashes($tab_Pays_out[$i]);
				$contient = est_pere($tab_fils3[$k],$tab_Pays_out[$i],0);
				if($contient > 0 || $tab_fils3[$k]==$tab_out_tmp){
					$tab_pays_supprime[] = $tab_fils3[$k];
				}
				else{
					$tab_a_saisir[] = $tab_fils3[$k];
				}
			}
		}

		//AJOUT DANS TABLEAU A SAISIR DE TOUS LES PAYS QUI N''ONT PAS DE FILS OUT
		for($l=0;$l<$nb_in;$l++){
			$pays_out_tmp = stripslashes($tab_Pays_out[$i]);
			$contient = est_pere($tab_Pays_select[$l],$pays_out_tmp,0);
			if($contient == 0 ){
				$tab_a_saisir[] = $tab_Pays_select[$l];
			}
			else{
				$tab_pays_supprime[] = $tab_Pays_select[$l];
			}
		}
	}

	//SUPPRESSION DES ANCIENS ELEMENTS DE LA TABLE POUR CETTE SOCIETE
	$sql_delete = "DELETE FROM AssoSocietePaysModif WHERE RefSociete='$s'";
	$resultat_delete = mysql_load_balanced_cache_query($sql_delete);

	?>
	<SCRIPT language="Javascript">
	vide_tab_zone();
	</SCRIPT>
	<?

	//SAISIE DES NOUVELLES INFORMATIONS DANS LA TABLE Del_AssoSocietePays
	$nb_asaisir = count($tab_a_saisir);
	$nb_pays_supprime = count($tab_pays_supprime);

	for($i=0;$i<$nb_asaisir;$i++){
		$contenu = 0;
		for($j=0;$j<$nb_pays_supprime;$j++){
			if($tab_a_saisir[$i] == $tab_pays_supprime[$j]){
				$contenu = 1;
			}
		}
		if($contenu == 0){
			$ID = recherche_ID($tab_a_saisir[$i]);
			$sql_insert = "INSERT INTO AssoSocietePaysModif (RefSociete,RefPays,MAJ) VALUES('$s','$ID',NOW(NULL))";
			$resultat_insert = mysql_load_balanced_cache_query($sql_insert);

			?>
			<SCRIPT language="Javascript">
			insert_ligne_zone(<?=$i?>,"<?=$tab_a_saisir[$i]?>");
			</SCRIPT>
			<?

		}
	}

	$requete_sql = "UPDATE Societe SET ListeZoneGeo='";
	for($i=0;$i<$nb_in;$i++){
		$ID = recherche_ID($tab_Pays_select[$i]);
		$requete_sql = $requete_sql."$ID;$tab_Pays_select[$i] : IN;IN;";
	}
	for($i=0;$i<$nb_out;$i++){
		$ID = recherche_ID($tab_Pays_out[$i]);
		$requete_sql = $requete_sql."$ID;$tab_Pays_out[$i] : OUT;OUT;";
	}
	$requete_sql = $requete_sql."' WHERE ID='$s'";
	$resultat = mysql_load_balanced_cache_query($requete_sql);

}

?>
<BODY>
<div id="waitsearch" style="position:absolute; left:0px; top:0px; width:100% ; height:100% ;  z-index:2; border: 0px none #000000 " >
<table border="0" width="100%" height="100%">
  <tr>
    <td width="100%" height="100%"><p align="center" valign="middle"><small><font face="Arial" color='#0000FF'>Calcul en cours... Veuillez patienter</font></small></p>
    <p align="center"><img src="http://<?= make_url_site($l, 'img') ?>/images_<?=$SITE_ID?>/2ai/wait.gif"></td>
  </tr>
</table>
</div>


</BODY>
<SCRIPT>
hide_waitsearch();
</SCRIPT>
</HTML>
