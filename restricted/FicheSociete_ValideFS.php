<?php
ini_set("max_execution_time","0");

include_once("/home/dirind/www/".$SITE_NAME."/scripts/See.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_Requete.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_TabLangues.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_DroitDI.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/Degrade.func.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/OutilsDeModification.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/waitSearch.class.php");
include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/Items/Announcer/ItemAnnouncer.class.php');

$tools = new OutilsDeModification();
$waitSearch = new waitSearch("Enregistrement temporaire... Veuillez patienter");
global $CONTEXTE;
?>
<html>
<head>
	<?=$NoteDebug->Calque()?>
	<?=$waitSearch->getHtmlHead()?>
	<script type="text/javascript">
	   //<![CDATA[
		function hide_waitsearch(){
			if(document.layers) document.waitsearch.visibility="hidden"; //NN4
			if(document.all) document.all.waitsearch.style.visibility="hidden"; //IE
			if(!document.all && document.getElementById) document.getElementById("waitsearch").style.visibility="hidden"; //NN6
		}
	    //]]>
	</script>
	<style type="text/css">
		body{
			font-size:10;
			font-family:Arial, Helvetica, sans-serif;
			color:#FFFFFF;
			background-color:<?=$SITE_BGCOLOR?>;
		}
	</style>
</head>
<body>
	<?php
	echo $waitSearch->getHtmlBody();
	// enlève si besoin le http(s):// du lien visible de la société
	$site_web = preg_replace("/http:\/\//","",$site_web);
	$site_web = preg_replace("/https:\/\//","",$site_web);
	// Statut de la société
	$sql_recup_info = "Select StatutCom From Societe WHERE ID='$s'";
	$resultat_recup = mysql_load_balanced_cache_query($sql_recup_info);
	$rows_recup = mysql_fetch_array($resultat_recup);
	$ExStatutCom = $rows_recup["StatutCom"];
	if($Publication == 0) $NewStatutCom = -($Abonnement);
	else $NewStatutCom = $Abonnement;
	// Marques
	$tab_marques = preg_split("/\;/",$marques);
	$nb_marques = count($tab_marques);
	for($i=0;$i<$nb_marques-1;$i++) $marques_ok = $marques_ok.$tab_marques[$i]."<BR>";
	$marques_ok = $marques_ok.$tab_marques[$i];

	//ECRIT LES NOUVELLES INFO DANS LA BASE:
	if($kws_ok) $var_kws_ok = -1;
	else $var_kws_ok = 0;
	//préparation des données
	$site_web = addslashes_intel($site_web);
	$lien_visible = addslashes_intel($lien_visible);
	$Marque = addslashes_intel($Marque);
	$marques_ok = addslashes_intel($marques_ok);
	$nom_groupe = addslashes_intel($nom_groupe);
	$doc_En = addslashes_intel($doc_En);
	$doc_Fr = addslashes_intel($doc_Fr);
	$doc_De = addslashes_intel($doc_De);
	$doc_Es = addslashes_intel($doc_Es);
	$doc_It = addslashes_intel($doc_It);
	$quote_En = addslashes_intel($quote_En);
	$quote_Fr = addslashes_intel($quote_Fr);
	$quote_De = addslashes_intel($quote_De);
	$quote_Es = addslashes_intel($quote_Es);
	$quote_It = addslashes_intel($quote_It);
	$where_En = addslashes_intel($where_En);
	$where_Fr = addslashes_intel($where_Fr);
	$where_De = addslashes_intel($where_De);
	$where_Es = addslashes_intel($where_Es);
	$where_It = addslashes_intel($where_It);
	$tel_En = addslashes_intel($tel_En);
	$tel_Fr = addslashes_intel($tel_Fr);
	$tel_De = addslashes_intel($tel_De);
	$tel_Es = addslashes_intel($tel_Es);
	$tel_It = addslashes_intel($tel_It);
	$lien_En = addslashes_intel($lien_En);
	$lien_Fr = addslashes_intel($lien_Fr);
	$lien_De = addslashes_intel($lien_De);
	$lien_Es = addslashes_intel($lien_Es);
	$lien_It = addslashes_intel($lien_It);
	$pdf_En = addslashes_intel($pdf_En);
	$pdf_Fr = addslashes_intel($pdf_Fr);
	$pdf_De = addslashes_intel($pdf_De);
	$pdf_Es = addslashes_intel($pdf_Es);
	$pdf_It = addslashes_intel($pdf_It);
	$nom_ref_soc = addslashes_intel($nom_ref_soc);
	$cad = addslashes_intel($cad);
	$IDPFrame = $IDPFrame ? 1 : 0;
	$verrouillageSuggestion = $verrouillageSuggestion ? 1 : 0;
	///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$sql_insert = "	UPDATE Societe
					SET NomReferencement ='".trim($nom_ref_soc)."',
						KWS_OK			 ='$var_kws_ok'	";
	if(droit_di($droit)){
		$sql_insert.= "	, RemarqueSociete			= '$RemarqueSociete'
						, IDPFrame					= '$IDPFrame'
						, verrouillageSuggestion	= '$verrouillageSuggestion'
		";
	}
	$sql_insert.= "		, MAJ = NOW()
					WHERE ID='$s' ";

	echo "<b>MISE A JOUR DE LA TABLE SOCIETE:</b><br>".str_replace("\n",'',htmlentities($sql_insert, ENT_COMPAT, PROJECT_CHARSET))."";
	$resultat_insert = mysql_load_balanced_ALL_query($sql_insert) or die(mysql_error());
	if(!$resultat_insert) echo "la requete a échouée!!!<br>";
	echo "<br>";
	///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

	///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	//MISE A JOUR de la table ModifSocieteStand:
	//
	$champs = array();
	$champs['Web'] 		= trim($site_web);
	$champs['WebTag'] 	= trim($lien_visible);
	$champs['Nom'] 		= trim($nom_societe);
	$champs['Groupe'] 	= trim($nom_groupe);

	$champs['LienEn'] = $lien_En;
	$champs['LienDe'] = $lien_De;
	$champs['LienFr'] = $lien_Fr;
	$champs['LienEs'] = $lien_Es;
	$champs['LienIt'] = $lien_It;
	$champs['LienCAD'] = $cad;
	if( droit_di($droit) ) {
		$champs['IDPFrame'] = $IDPFrame;
	}

	$tools->majModifSocieteStand($s, $champs, $profil);
	echo "<br><br><b>CHAMPS MIS A JOUR dans ModifSocieteStand:</b><br>";
	foreach($champs as $k => $v) echo "$k = ".str_replace("\n",'',htmlentities($v, ENT_COMPAT, PROJECT_CHARSET)).",<br> ";
	echo "<br>";
	///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

	//////////////////////////////////////////////////
	//remise en ordre des variables d'ordre produit: (réétale de 10 en 10 si il y a des doublons d'ordre)
	$tabOrdreProduits = array();
	foreach ($_POST as $cle=>$val) {
		if (mb_strpos($cle, "ordre_", 0, PROJECT_CHARSET)!==false){
			$tmp = explode('_',$cle);
			$idProd = $tmp[1];
			$ordre = $_POST["ordre_".$idProd];
			if($ordre!=''){
				$tabOrdreProduits[$idProd] = $ordre;
			}
		}
	}
	asort($tabOrdreProduits);
	$ordreCorrect = 10;
	$tabOrdreProduitsDedoublonne = array();
	foreach($tabOrdreProduits as $idProd=>$ordre){
		$tabOrdreProduitsDedoublonne[$idProd] = $ordreCorrect;
		$ordreCorrect += 10;
	}
	//////////////////////////////////////////////////

	/////////////////////////////////////////////////
	//Pour chaque produit de la fiche
	echo "<br><br><b>MISE A JOUR DE LA TABLE PRODUIT</b><br>";
	$coeffVisibilite = ($_POST['StatutCom']>=0) ? 1 : -1;
	$nb_prod = count($tab_Produits);
	for($i=0;$i<$nb_prod;$i++){
		$ID_prod = $tab_Produits[$i];
			//////////////////////////////////////////////////////////////////////////////////////////
			//MISE A JOUR de la table Produit: Seulement certains champs
			//
			//récupération des données
			$visible 		= abs($_POST["visible_".$ID_prod])*$coeffVisibilite;
			$supp 			= $_POST["supp_".$ID_prod];
			$Ordre 			= $tabOrdreProduitsDedoublonne[$ID_prod];
			$Marque 		= trim($_POST["marque_".$tab_Produits[$i]]);
			if($SITE_ID == "ne") {
				$longueur 	= $_POST["longueur_".$tab_Produits[$i]];
			}
			// Si on supprime le produit courant:
			if($supp) {
				$champs = array();
				$champs['deleted'] =  '1';
				//$s déja défini
				$p = $ID_prod;
				//$profil déja défini
				//$champs défini ci-dessus
				$prodActu = $tools->majModifProduitStand($s, $p, $champs, $profil);
				echo("<b>REQUETE PRODUIT (Suppression $ID_prod!!!) </b><br>$requete_supp<br><br>");
			// Sinon : requete produit
			}
			else{
				//requete sur produit
				$requete_produit = "	UPDATE Produit
										SET VisibleEnLigne 	= '$visible',
											DateMAJ			= NOW()";
				if(droit_di($droit)) $requete_produit .= "	, Ordre	='$Ordre' ";
				if($SITE_ID == "ne"){
					$longueur=$longueur*100;
					$requete_produit .= "	,Longueur		='$longueur' ";
				}
				$requete_produit .= "	WHERE ID = '$ID_prod'";
				echo("<b>REQUETE PRODUIT ($ID_prod)</b><br>$requete_produit<br><br>");
				$res_produit = mysql_load_balanced_ALL_query($requete_produit);
			}
			///////////////////////////////////////////////////////////////////////////////////////////////////////////

	}

	/***
	 * 	Ticket 4041(Redmine #155) While button Enreg.Definitif is clicked and MAJ le is checked, DerniereMAJContenu
	 *  column in Annonceurs table have to be updated.
	 */
	if ($majDate=='1'){
	    echo "Mise à jour de la date sur " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs.DerniereMAJContenu<br>";
	    flush();
	    $itemAnnouncer = new ItemAnnouncer(array('RefFiche'=>$s));
	    $itemAnnouncer->setLastContentUpdateDate();
	    $itemAnnouncer->save();
        // Reset des champs produits.isChecked.
        $productService = Application::getIocComponent('ProductService');
        $productService->resetIsCheckedFlagsByCompanyId(TypeCaster::toInteger($s), WebContextManagerImpl::getSiteId());
	}

	flush();
	$NoteDebug->Affiche();
	?>
	<form name="retour" action="FicheSociete.php">
		<input type="hidden" name="s" value="<?=$s?>">
		<input type="hidden" name="w" value="<?=$w?>">
		<input type="hidden" name="max_produits" value="<?=$max_produits?>">
		<input type="hidden" name="droit" value="<?=$droit?>">
	</form>
	<script type="text/javascript">
		//<![CDATA[
	    hide_waitsearch();
<?php
$From = '';
if(isset($provenance) && ($provenance == 'comparaison') && ($droit == 'on')) {
	$From = '&provenance=comparaison';
}
if($type_valide == "valide"){
	if($enreg == 1){
?>
		window.location.href="http://<?=$_SERVER['HTTP_HOST']?>/restricted/FicheSociete.php?s=<?=$s?>&w=<?=$w?>&droit=<?=$droit?>&r=<?=mt_rand(0,100)?><?php echo $From ?>#<?=$ancre_fs?>";
<?php
    }
}
else{
?>
		window.location.href="FicheSociete_ValideFSCache.php?s=<?=$s?>&ancre_fs=<?=$ancre_fs?>&w=<?=$w?>&droit=<?=$droit?>&action=<?=$action?>&aspiration_idp=<?=$aspiration_idp?>&CONTEXTE=<?=$CONTEXTE?>&majDate=<?=$majDate?>&MAJ2010=<?=$MAJ2010?>";
<?php
}
?>
		//]]>
	</script>
</body>
</html>

<?php
function addslashes_intel($mot){
	$mot = stripslashes($mot);
	$mot = addslashes($mot);
	return $mot;
}
?>