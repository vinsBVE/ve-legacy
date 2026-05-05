<?php
/**
 * @addtotheme Interface outsourceurs
 *
 * Popup permettant d'associer à chacune des Cat un Outsourceur par défaut.
 *
 * Pour l'occasion, on ajoute une colonne IdSignatureVEParDefaut à la table Cat qui contiendra un Id d'outsourceur qui peut être null.
 *
 * ALTER TABLE `Cat` ADD `IdSignatureVEParDefaut` VARCHAR( 50 ) NULL ;
 */

include_once("/home/dirind/www/".$SITE_NAME."/restricted/listeOutSourceurs.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_Requete.php");


//Récupération des groupes
$resultat_groupe_cat = recup_groupe();
while($rows_groupe_cat = mysql_fetch_array($resultat_groupe_cat)){
    $tabGroupes[$rows_groupe_cat['ID']]['Nom'] = $rows_groupe_cat['GroupeFr'];
}
//Récupérations des catégories
$resultat_cat = recup_categories(false,2);
while($rows_cat = mysql_fetch_array($resultat_cat)){
    $tabGroupes[$rows_cat["IDGroupe"]]['Cat'][$rows_cat["ID"]]['Nom'] = $rows_cat["CatFr"];
    $tabGroupes[$rows_cat["IDGroupe"]]['Cat'][$rows_cat["ID"]]['Verrouille'] = $rows_cat["Verrouille"];
}

//Récupération des outsourceurs par defaut
$listeOutsourceurs=getListeOutsourceur();

//Récupération des outsourceurs associés aux catégories, et on stoque le tout dans le tableau créé précédement

$sql = 'SELECT
			ID,
			IDGroupe,
			IdSignatureVEParDefaut,
			IdSignatureVESecondaire
		FROM ' .
            $SITE_ID.'.Cat
		WHERE
			Visibilite & 2 > 0 ';


$res = mysql_load_balanced_query($sql);
if($res===FALSE) {
	echo("Echec de la requête:<br/>".$sql."<br/>mysql_error(): ".mysql_error()."<br/>");
} else {
	while($ligne = mysql_fetch_assoc($res) ) {
		$tabGroupes[$ligne['IDGroupe']]['Cat'][$ligne['ID']]['outsourceurParDefaut']=$ligne['IdSignatureVEParDefaut'];
		$tabGroupes[$ligne['IDGroupe']]['Cat'][$ligne['ID']]['outsourceurSecondaire']=$ligne['IdSignatureVESecondaire'];
	}
}

//Création de la table
$html='
		<div style="position: absolute">
			'.$NoteDebug->Wikifepachier('interface_OutsourceursParDefaut').'
		</div>
		<center><span style="font-size: 16px"><b>Outsourceurs par défaut</b></span></center><br/>
		<div style="text-align:center;">
		<table style="text-align:left;display:inline-table; font-family:Verdana,Arial,Helvetica,sans-serif;font-size:10px;border:1px solid #AAAAAA; border-collapse:collapse; padding:6px;" cellspacing="1">
		<tr style="text-align:center; background:#CCCCCC; font-size:12px; ">
			<td><label>Catégorie</label></td>
			<td><label>Outsourceur<br/>par défaut</label></td>
			<td><label>Outsourceur<br/>secondaire</label></td>
		</tr>';

foreach($tabGroupes as $myGroupe){
	if(count($myGroupe['Cat'])>0){

		$html.='
			<tr><td colspan="3" style="text-align: center"><b>'.$myGroupe['Nom'].'</b></td></tr>';
		foreach($myGroupe['Cat'] as $idCat => $myCat) {
			if (mb_strpos("xx".$idCat, "-", 0, PROJECT_CHARSET) === false) {
				$style= $myCat['Verrouille'] ? ' style="background-color:#F9D0B5"' : '';
				$title= $myCat['Verrouille'] ? ' title="Catégorie vérrouillée (Off-Line)"' : '';
			    $html.='
			<tr >
				<td '.$style.$title.'>'.$myCat['Nom'].'</td>
				<td '.$style.'>
					<select name="'.$idCat.'" size="1" onchange="changeOutsourceur(this)">';

			     if($myCat['outsourceurParDefaut']==NULL) {
			         $html.='
					 	<option value="NULL" selected="selected">----</option>';
			     }
				 else{
                     $html.='
					 	<option value="NULL">----</option>';
			     }

			     foreach($listeOutsourceurs as $outsourceur){
			     	if($myCat['outsourceurParDefaut']==$outsourceur){
                       $html.='
						<option value="'.$outsourceur.'" selected="selected" >'.$outsourceur.'</option>';
			     	}
					else{
			     	   $html.='
						<option value="'.$outsourceur.'">'.$outsourceur.'</option>';
			     	}
			     }

			     $html.='
					</select>
				</td>
				<td '.$style.'>
					<select name="'.$idCat.'" size="1" class="secondary_outsourcer_select">';

			     if($myCat['outsourceurSecondaire']==NULL) {
			         $html.='
					 	<option value="NULL" selected="selected">----</option>';
			     }
				 else{
                     $html.='
					 	<option value="NULL">----</option>';
			     }

			     foreach($listeOutsourceurs as $outsourceur){
			     	if($myCat['outsourceurSecondaire']==$outsourceur){
                       $html.='
						<option value="'.$outsourceur.'" selected="selected" >'.$outsourceur.'</option>';
			     	}
					else{
			     	   $html.='
						<option value="'.$outsourceur.'">'.$outsourceur.'</option>';
			     	}
			     }

			     $html.='
					</select>
				</td>
			</tr>';
			}
		}
		$html.='
			<tr><td>&nbsp;</td><td>&nbsp;</td></tr>';
	}
}
$html.='</table>
</div>';

echo '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="'.$l.'" xml:lang="'.$l.'">
<head>
	<title>Catégories / Outsourceurs par défaut</title>
	<meta http-equiv="Content-Type" content="text/html; charset=' . PROJECT_CHARSET . '"/>
	<link href="listeOutSourceurs.css" rel="stylesheet" type="text/css"/>
    <script type="text/javascript" src="../lib/jquery/releases/jquery.core/jquery-1.4.4.js"></script>
	<script type="text/javascript" src="XmlHttpGen.js"></script>
	<script type="text/javascript" src="OutSourceursParDefaut.js"></script>
</head>
<body>
	<div id="divPrincipale">
		'.$html.'
	</div>
</body>
</html>';
