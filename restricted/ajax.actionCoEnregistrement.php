<?php
/**
* Passerelle de communication serveurs DI - serveur marseille - cote DI
* La construction de l'url appelante de ce script à lieu dans FicheSociete_ActionModif.php [avec FicheSociete_ValideFSCache.php comme referer] et est effectuée en JS.
* (pour la liste complète des params pouvant etre fourni a ce script Cf aussi ligne action co Profil INTERNE , ACTION CO, type AJOUT, ... )
*
* @param liste des parametres du formulaire de ActionModif
* @param $s = id de la societe
* @param $user : utilisateur de la fiche
* @param $assoCom : Commercial associé a la fiche
* @param $histo_op : historique des operations effectuées (ou plutot ki de STAG CLIENT Et DI a touché a la fiche depuis le dernier enregistrement définitif
* @param $mail (aucun, doublon, incomplet...) provient du formulaire "form_passerelle" dans FicheSociete_ActionModif.php
* @param $liste_check "form_passerelle"
* @param $histo_op exemple "STAG;;2008-04-30%2009:04:13" "form_passerelle"
* @param $comment_perso "form_passerelle"
* @param $nbProd "form_passerelle"
* @param $nbProdAvant "form_passerelle"
* @param $nbProdAbo "form_passerelle"
* @param $dateFinAbo "form_passerelle"
* @param $dateDebAbo "form_passerelle"
*
*/
include_once "/home/dirind/www/".$SITE_NAME."/restricted/FSProperty.php";
include_once "/home/dirind/www/".$SITE_NAME."/restricted/FicheSocieteComparaison/ComparModifStand.class.php";
$sql = "Select AssoCom From Societe Where ID='".$s."' ";
$rr = mysql_load_balanced_query($sql);
list($assoCom) = mysql_fetch_array($rr);
//on ne met la ligne dans action co que si pas de doublon ou d'incomplet
if($mail != "Doublons" && $mail != "incomplet"){
    //on construit les données qu'on va mettre dans le champ Comentaires!
    $indice = 0;
    $commentaire = "Modifications effectuées: ";
    //on decoupe le param histo_op pour savoir qui a fait quoi quand
    $decoupe_val = preg_split("/;;/",$histo_op);
    if ($decoupe_val) {
        $ki = $decoupe_val[0];
        $kan = $decoupe_val[1];
        if($ki){
            if($ki == "DI"){
                $vrai_ki = " en INTERNE";
                $titre_ki .= " TECOS ";
            }
            elseif ($ki=="CLIENT"){
                $vrai_ki = " selon CLIENT";
                $titre_ki .= " CLIENT ";
            }
            elseif ($ki=="STAG"){
                $vrai_ki = " selon STAGIAIRE";
                $titre_ki .= " STAGIAIRE ";
            }
            elseif ($ki == "COMMERCIAL"){
                $vrai_ki = " selon COMMERCIAL";
                $titre_ki .= " COMMERCIAL";
            }
        }
    }
    if(!$liste_check){
    	$liste_check = array();
    }
    $modif_nb = false;
    foreach ($liste_check as $key=>$val) {
		if ($indice != 0){
			$commentaire .= ", ";
		}
        switch ($key){
            case "check_logo":
                $commentaire .= "Logo ";
                break;
            case "check_photo":
                $commentaire .= "Photos ";
                break;
            case "check_docdev":
                $commentaire .= "Documentation ou Devis ou Où acheter ";
                break;
            case "check_def":
                $commentaire .= "Definitions ";
                break;
            case "check_marque":
                $commentaire .= "Marques ";
                break;
            case "check_ajout":
                $commentaire .= "Ajout produits ";
                $modif_nb = true;
                break;
            case "check_supp":
                $commentaire .= "Suppression produits ";
                $modif_nb = true;
                break;
            case "check_idp":
                $commentaire .= "Modif IDP ";
                break;
            default:
                break;
        }
        $indice ++;
    }
    if(!$user){
    	$user = $_COOKIE['VE_USER'];
    }
    if($modif_nb){
    	$commentaire .= " (passage de ".$nbProdAvant." à ".$nbProd." Produits) ";
    }
    $commentaire .= " - validées par ".$user." le ".date("d/m/Y");
    if($comment_perso){
    	$commentaire .= "§§§   ". $comment_perso;
    }
    if($passe_online){
    	$commentaire = $user." le ".$vrai_kan.", création".$vrai_ki.", ".$nbProd." produits  ".$comment_perso;
    }
    logAction($s, 'INTERNE', 'ACTION_CO', $s, 'AJOUT', $commentaire);
	$invalides = explode(",",$invalide);
    $prod_nil = array();
    $soc_nil = array();
    $arNvp = array(); // tableau d'ids des nouveaux produits
    $recalculOrdre = FALSE;
	$commentaire = 'Invalidations : ';
	if(!$echoes_on){
		ob_start();
	}
	ComparModifStand::analyse_invalides($s, $invalides, $prod_nil, $soc_nil, $arNvp, $recalculOrdre, $commentaire);
	if(!$echoes_on){
		ob_end_clean();
	}
    if(isDepasseAbo($s,$nbProd-1)!==false){
        echo "1";
    }
    else{
        echo "0";
    }
}
?>
