<?php
/**
* @theme Fiche Societe
*
* @param liste des ID de sousCat a modifier sous forme de tableau $sel_sousCat
*/

$langue_choisie = $_COOKIE["l"];
include("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_TabLangues.php"); 	//pour $tab_langues
include_once("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/waitSearch.class.php");
$waitSearch = new waitSearch();
include_once("/home/dirind/www/".$SITE_NAME."/scripts/RechercherRemplacer.class.php");



if (!isset($mot_recherche) || !$mot_recherche || $mot_recherche==''){
	$titre = "Modification des sous-catégories";
	$noResult = true;
	$nbOut = 0;
}
else{
	$mot_recherche = addslashes(stripslashes($mot_recherche));
	$casseSens = false;
	//toutes les sousCat like $mot_recherche
	$titre = "Modification des sous-catégories contenant ".(($exact=='on') ? ('le mot ') : (''))."\"".stripslashes($mot_recherche)."\"";

	//récupération des infos des sousCat contenant le mot
	$sql = "SELECT *
			FROM SousCat
			WHERE 0 ";

	foreach($tab_langues as $lgTmp){
		if($exact=='on'){
			$sql.="	OR CONCAT(' ', ".($casseSens ? 'BINARY' : '')." SubCat".$lgTmp.", ' ') LIKE ' ".$mot_recherche." '
					OR CONCAT(' ', ".($casseSens ? 'BINARY' : '')." SubCat".$lgTmp."Sing, ' ') LIKE ' ".$mot_recherche." ' ";
		}
		else{
			$sql.="	OR ".($casseSens ? 'BINARY' : '')." SubCat".$lgTmp." LIKE '%".$mot_recherche."%'
					OR ".($casseSens ? 'BINARY' : '')." SubCat".$lgTmp."Sing LIKE '%".$mot_recherche."%' ";
		}
	}
	echo "<!--\n" . $sql . "\n-->\n";

	$rep = mysql_load_balanced_query($sql);
	$out = '';
	$listeChamps=array();
	while($lig=mysql_fetch_assoc($rep)){
		$id = $lig['ID'];
		$Pl["Fr"] = preg_replace("/\"/","&#34;",$lig["SubCatFr"]);
		$Pl["En"] = preg_replace("/\"/","&#34;",$lig["SubCatEn"]);
		$Pl["De"] = preg_replace("/\"/","&#34;",$lig["SubCatDe"]);
		$Pl["Es"] = preg_replace("/\"/","&#34;",$lig["SubCatEs"]);
		$Pl["It"] = preg_replace("/\"/","&#34;",$lig["SubCatIt"]);
		$Sg["Fr"] = preg_replace("/\"/","&#34;",$lig["SubCatFrSing"]);
		$Sg["En"] = preg_replace("/\"/","&#34;",$lig["SubCatEnSing"]);
		$Sg["De"] = preg_replace("/\"/","&#34;",$lig["SubCatDeSing"]);
		$Sg["Es"] = preg_replace("/\"/","&#34;",$lig["SubCatEsSing"]);
		$Sg["It"] = preg_replace("/\"/","&#34;",$lig["SubCatItSing"]);
		$out.= afficheLigneKwRef($id, $Sg, $Pl);
		foreach( $tab_langues as $langue ) {
			$listeChamps[] = "SubCat".$langue."Sing_".$id;
			$listeChamps[] = "SubCat".$langue."_".$id;
		}
	}

	$nbOut = mysql_num_rows($rep);
	$noResult = true;
	if ($nbOut>0) $noResult = false;

}
$none = '';
if ($noResult){
	$none='none';
	$onLoad = '';
}
else{
	$onLoad="onload=\"actionBouton('rechercher')\"";
}

if (mb_strpos($mot_recherche, "'", 0, PROJECT_CHARSET)) {
	$valeurMot_recherche = "\"".stripslashes($mot_recherche)."\"";
}
else{
	$valeurMot_recherche = "'".stripslashes($mot_recherche)."'";
}
//echo $sql;
?>

<html>

<head>
	<title><?php echo $titre; ?></title>
	<link rel="stylesheet" href="FicheSociete_Style.css" type="text/css">
	<?php echo $waitSearch->getHtmlHead(); ?>
	<script language='Javascript'>
		var var_courante_rechercherRemplacer=0;

		function validerRecherche(){
			<?php
			if ($noResult){
				echo "chercherSousCat(document.getElementById('texte_rech_RechercherRemplacer').value);";
			}
			else{
				echo "actionBouton('rechercher');";
			}
			flush();
			?>
			return false;
		}

		function actionBouton(action){
			nouveauMot = document.getElementById('texte_rech_RechercherRemplacer').value;
			if(nouveauMot == '<?php echo $mot_recherche; ?>'){
				if(action=='rechercher'){
					rechercher(document.ModifMultiSousCat);
				}
				else if(action=='remplacer'){
					remplacer(document.ModifMultiSousCat);
				}
				else if(action=='remplacerTous'){
					remplacerTous(document.ModifMultiSousCat);
				}
			}
			else{
				chercherSousCat(nouveauMot);
			}

		}

		//fonction qui cherche un élément dans un formulaire
		function rechercher(form){

			elem=getElem_rechercherRemplacer(var_courante_rechercherRemplacer,form);
			//on ne trouve pas d'élément correspondant à la recherche
			if(var_courante_rechercherRemplacer>=1){
				elem_prec=getElem_rechercherRemplacer(var_courante_rechercherRemplacer-1,form);
				elem_prec.style.background='';
			}
			if(elem==''){
				alert('Aucun élément de correspond à votre recherche.');
				var_courante_rechercherRemplacer=0;
			}
			else{
				elem.style.background=getColor_rechercherRemplacer();
				elem.focus();
				var_courante_rechercherRemplacer++;
			}
		}


		//fonction qui remplace un élément d'un formulaire par un autre
		function remplacer(form){
			if(var_courante_rechercherRemplacer<=0) var_courante_rechercherRemplacer = 1;
			elem = getElem_rechercherRemplacer(var_courante_rechercherRemplacer-1,form);
			if(elem==''){
				alert('Aucun élément de correspond à votre recherche.');
				var_courante_rechercherRemplacer=0;
			}
			else{
				recherche = document.getElementById('texte_rech_RechercherRemplacer').value;
				remplace  = document.getElementById('texte_remp_RechercherRemplacer').value;
				elem.value = elem.value.replace(recherche, remplace);
				elem.style.background=getColor_rechercherRemplacer();
				elem.focus();
				if(var_courante_rechercherRemplacer>0){
					var_courante_rechercherRemplacer--;
				}
			}
		}

		//fonction qui remplace tous les éléments d'un formulaire par un autre
		function remplacerTous(form){
			aTester=document.getElementById('texte_rech_RechercherRemplacer').value;
			longueurATester = document.getElementById('texte_remp_RechercherRemplacer').value.length;
			aRemplasser=document.getElementById('texte_remp_RechercherRemplacer').value
			<?php
			$i=0;
			foreach($listeChamps as $champs){
				echo "
					valeurChamps = form.".$champs.".value;
					index=-1
					j=0;
					while(valeurChamps.search(aTester)>index && j<5){
						index = valeurChamps.search( aTester )+ longueurATester;
						valeurChamps = valeurChamps.replace(aTester,aRemplasser);
						form.".$champs.".style.background=getColor_rechercherRemplacer();
						form.".$champs.".focus();
						form.".$champs.".value=valeurChamps;
						j++;
					}";
				$i++;
			}
			?>
		}

		//fonction qui réinitialise la recherche
		function raz_rechercherRemplacer(form){
			if(var_courante_rechercherRemplacer>=1){
				elem_prec=getElem_rechercherRemplacer(var_courante_rechercherRemplacer-1,form);
				elem.style.background=getColor_rechercherRemplacer();
			}
			var_courante_rechercherRemplacer=0;
		}

		//fonction qui récupére l'élément à la position num, qui correspond aux critères de recherche
		function getElem_rechercherRemplacer(num,form){
			j=0;
			texteRecherche = document.getElementById('texte_rech_RechercherRemplacer').value;
			<?php
			$i=0;
			foreach($listeChamps as $champs){
				echo "
					if(form.".$champs.".value.search( texteRecherche )>=0){
						if(j==num) return form.".$champs."; j++;
					}";
				$i++;
			}
			?>
			return '';
		}


		//fonction qui récupère la couleur de surlignage choisie
		function getColor_rechercherRemplacer(){
			checkBox = document.getElementById('bgcolor_RechercherRemplacer');
			return checkBox.options[checkBox.selectedIndex].value;
		}

		function chercherSousCat(mot_recherche){
			document.location = "?mot_recherche="+mot_recherche;
		}
	</script>
</head>

<body <?php echo $onLoad; ?>>
	<?php echo $waitSearch->getHtmlBody(); ?>

	<form action="" onSubmit="return validerRecherche()">
		<div align="center" style="width:100%;">
			<h3><?php echo $titre; ?></h3>
			<br>
			<div style="border:2px solid #DDDDDD; width:600px; padding:20px;">
				<table width="100%">
					<tr>
						<td width="200px" align='right'>
							Rechercher :
						</td>
						<td>
							<input 	type="text"
									id="texte_rech_RechercherRemplacer"
									name="texte_rech_RechercherRemplacer"
									value=<?php echo $valeurMot_recherche;?>
									onBlur="raz_rechercherRemplacer(document.ModifMultiSousCat)"
									onChange="chercherSousCat(this.value)"

									size="50">
						</td>
					</tr>
				</table >
				<table width="100%" id="tableRemplacer" style="display:<?php echo $none; ?>;">
					<tr>
						<td width="200px"  align='right'>
							Remplacer par :
						</td>
						<td>
							<input 	type="text"
									id="texte_remp_RechercherRemplacer"
									name="texte_remp_RechercherRemplacer"
									value=""
									size="50">
						</td>
					</tr>
					<tr>
						<td  align='right'>
							Couleur pour le surlignage :
						</td>
						<td>
							<select id="bgcolor_RechercherRemplacer" name="bgcolor_RechercherRemplacer">
								<option value="#FFAAAA">rouge</option>
								<option value="#AAFFAA">vert</option>
								<option value="#FFFFAA">jaune</option>
							</select>
						</td>
					</tr>
				</table>
				<br><br>
				<input 	type="submit" value="Rechercher">

				<span id='divRemplacer' style="display:<?php echo $none; ?>;">
					<input	type="button"
							value="Remplacer"
							onclick="javascript:actionBouton('remplacer');">
				</span>

				<span id='divRemplacerTous' style="display:<?php echo $none; ?>;">
					<input 	type="button"
							value="Remplacer Tous"
							onclick="javascript:actionBouton('remplacerTous');">
				</span>

			</div>
		</div>
	</form>

	<br>

	<form name="ModifMultiSousCat" action="FicheSociete_ValideModifMultiSousCat.php" method="POST">
	<span class='text_gris_10'><?php echo $nbOut; ?> sous catégories trouvées</span>
		<div id='divAffichage' style="display:<?php echo $none; ?>;">

			<input type="hidden" name="type_action" value="modif">
			<input type="hidden" name="mot_recherche" value="<?php echo stripslashes($mot_recherche); ?>">
			<input type="hidden" name="urlDeRetour" value="FicheSociete_ModifMultiSousCat.php?mot_recherche=<?php echo $mot_recherche;?>">
			<table cellpadding="0" cellspacing="0" style="border:1px solid #AAAAAA">
				<col width="290">
				<col width="290">
				<col width="290">
				<col width="290">
				<col width="290">
				<tr style="background:#DDDDDD;" height="25px">
					<td align="center"><IMG src="../images_<?=$SITE_ID?>/2ai/flag-<?=$tab_langues[0]?>.gif"></td>
					<td align="center"><IMG src="../images_<?=$SITE_ID?>/2ai/flag-<?=$tab_langues[1]?>.gif"></td>
					<td align="center"><IMG src="../images_<?=$SITE_ID?>/2ai/flag-<?=$tab_langues[2]?>.gif"></td>
					<td align="center"><IMG src="../images_<?=$SITE_ID?>/2ai/flag-<?=$tab_langues[3]?>.gif"></td>
					<td align="center"><IMG src="../images_<?=$SITE_ID?>/2ai/flag-<?=$tab_langues[4]?>.gif"></td>
				</tr>
				<?
				if($nbOut>0){
					echo $out;
				}
				else{
					echo "<tr><td colspan='5' align='center' style='height:50px' valign='middle'>Aucun résultat pour \"".$mot_recherche."\"</td></tr>";
				}
				?>
				<tr style="background:#DDDDDD;" height="50px">
					<td colspan="5" align="center">
						<?php
						if($nbOut>0){
							echo "<input type='submit' value='Enregistrer'>";
						}
						else{
							echo "<input type='button' value='Fermer' onclick='javascript:window.close()'>";
						}
						?>
					</td>
				</tr>
			</table>
		</div>
	</form>
	<?php echo $waitSearch->cacher(); ?>
	<script>
		window.focus();
	</script>
</body>

</html><?





//function d'affichage
function afficheLigneKwRef($id, $Sg, $Pl){

	global $tab_langues;
	$out = '
		<tr>
			<input type="hidden" name="sel_sousCat[]" value="'.$id.'">';
	foreach( $tab_langues as $langue ) {
		$out.='
			<td style="border:1px solid #DDDDDD;">
				<div class="divChamps" align="center">
					<input 	class="text_'.$langue.'_10"
							type="text"
							name="SubCat'.$langue.'Sing_'.$id.'"
							value="'.$Sg[$langue].'"
							size="40">
					<input 	class="text_gris_10"
							type="text"
							name="SubCat'.$langue.'_'.$id.'"
							value="'.$Pl[$langue].'"
							size="40">
				</div>
			</td>
			';
	}
	$out.='
		</tr>';
	return $out;
}
?>
