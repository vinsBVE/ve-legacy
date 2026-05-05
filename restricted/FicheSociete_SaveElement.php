<?php
/**
 * @addtotheme Interface IDP
 * Enregistrement des idp
 *
 */
include_once Application::getPathBeginning() . '/scripts/header_global.inc.php';
include_once Application::getPathBeginning() . '/restricted/libFun.inc.php';
include_once Application::getPathBeginning() . '/restricted/lib/PHPExec.class.php';
include_once Application::getPathBeginning() . '/restricted/restricted_auth.fun.php';
include_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementProduct.class.php';
require_once Application::getPathBeginning() . '/restricted/string.inc.php';
include_once Application::getPathBeginning() . '/scripts/utils.fun.php';
require_once Application::getPathBeginning() . '/restricted/lib/LibString.class.php';
require_once Application::getPathBeginning() . '/restricted/FicheSocieteComparaison/Produit.class.php';

if (!hasOneRight($droit)) {
	if (!has_right($s,$w,9999)) {
		header("Location: /");
		die("");
	}
}

// Récupération du service de gestion des produits.
$productService = Application::getIocComponent('ProductService');

/* @var $textCleaningHelper TextCleaningHelper */
$textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

// MAP des descriptions modifiées pour le WS des translation-review-ws.
$modifiedDescriptions = [];
$deletedDescriptions = [];
$productId = NULL;

// Initialisation du statut de modification de l'IDPText EN.
$modifIdpEn = FALSE;

foreach ($_POST as $k => $valuesExt) {
    if(is_array($valuesExt)){
        foreach ($valuesExt as $ext => $valuesLg){
            foreach ($valuesLg as $lg => $values){
                foreach ($values as $id => $champs){
                    $arguments = array($id,$lg,'',$droit);
                    $objElem = $__GLOB__->createObject($k, $id . $lg, $arguments);

                    // On va récupérer les informations originale du produit (CF. #15223).
                    /* @var $productBean ProductBean */
                    $productBean = $productService->getProductBean($objElem->getId(), Application::getSiteId());
                    $productId = $productBean->getId();

                    if(isset($champs["IDPTexte" . $lg])){
                        $champs["IDPTexte" . $lg] = preg_replace("/<+[^<>]*>+/", "", $champs["IDPTexte" . $lg]);
                        // Remplacer les tabulations par un tiret #60969.
                        $champs["IDPTexte" . $lg] = preg_replace("/\t/", " - ", $champs["IDPTexte" . $lg]);
                        $champs["IDPTexte" . $lg] = $textCleaningHelper->removeNonAlphanumericChar($champs["IDPTexte" . $lg], TRUE);

                        if($champs["oold_IDPTexte$lg"]!=$champs["IDPTexte" . $lg]){
                            // Si c'est le texte EN qui a été modifié.
                            if (LanguageEnum::EN === strtolower($lg)) {
                                // On passe le flag de modification à TRUE pour vider les trads auto.
                                $modifIdpEn = TRUE;
                            }

                            if(!empty($champs["oold_IDPTexte$lg"]) and empty($champs["IDPTexte" . $lg])){
                                $type_modif = 'SUPPRESSION';

                                // Dans ce cas on stocke l'info de suppression pour changer un éventuel statut de relecture à "refused".
                                array_push($deletedDescriptions, $lg);
                            } else if(empty($champs["oold_IDPTexte$lg"]) and !empty($champs["IDPTexte" . $lg])){
                                $type_modif = 'AJOUT';

                                // Dans ce cas on stocke l'info de modification pour supprimer les éventuels données dans le modèle des TranslationReview.
                                array_push($modifiedDescriptions, $lg);
                            } else {
                                $type_modif = 'MODIFICATION';

                                // Dans ce cas on stocke l'info de modification pour supprimer les éventuels données dans le modèle des TranslationReview.
                                array_push($modifiedDescriptions, $lg);
                            }
                            $log_profil=($profil=='CLIENT'?'CLIENT':'INTERNE');

                            logAction($s, $log_profil, 'IDP_TEXT', $id, $type_modif, ucfirst(strtolower($type_modif)).' de l\'IDP Text: <code>'.$champs["IDPTexte" . $lg].'</code> pour la langue '.$lg, $lg);
                        }
                        unset($champs["oold_IDPTexte$lg"]);
                        echo ('champs : '.$champs["IDPTexte" . $lg]);
                    }

                    if($champs["oold_IDPLien$lg"]!=$champs["IDPLien$lg"]){
                        if(!empty($champs["oold_IDPLien$lg"]) and empty($champs["IDPLien$lg"])){
                            $type_modif = 'SUPPRESSION';
                        }elseif(empty($champs["oold_IDPLien$lg"]) and !empty($champs["IDPLien$lg"])){
                            $type_modif = 'AJOUT';
                        }else{
                            $type_modif = 'MODIFICATION';
                        }
                        $log_profil=($profil=='CLIENT'?'CLIENT':'INTERNE');
                        logAction($s, $log_profil, 'IDP_LIEN', $id, $type_modif, ucfirst(strtolower($type_modif)).' de l\'IDP_Lien: <code>'.$champs["IDPLien$lg"].'</code> pour la langue '.$lg, $lg);
                    }
                    unset($champs["oold_IDPLien$lg"]);

                    /*
                     * @popmodif PBL 29/01/2009 Blindage et traçage du bug
                     */
                    $champsKeys=array_keys($champs);
                    foreach($champsKeys as $myKey) {
                    	$result=explode("IDP",$myKey);
                    	if($result[0]=="oold_") { //si malgré les unset, il reste ce type de champ, alors on dump des infos pertinentes dans un email et on unset le bon champs
                            $maildump="";
                    		if(isset($_POST["origine"])) {
                    		  $maildump.="Origine: ".$_POST["origine"]."\n";
                    		}
                    		if(isset($_SERVER["HTTP_REFERER"])) {
                    			$maildump.="HTTP_REFERER: ".$_SERVER["HTTP_REFERER"]."\n";
                    		}
                    		if(isset($_COOKIE["IDV"])) {
                                $maildump.="IDV: ".$_COOKIE["IDV"]."\n";
                    		}
                            $maildump.="Element: ".$k."\n";
                            $maildump.="Extension: ".$ext."\n";
                            $maildump.="Langue: ".$lg."\n";
                            $maildump.="Societe: ".$s."\n";
                            $maildump.="Liste des champs\n";
                    		ob_start();
                            $maildump.=ob_get_contents();
                       		ob_end_clean();
                    		unset($champs[$myKey]);
                    	}
                    }
					/*
					 * SaveElement
					 */

					if ($ext=='Modification') {
						$ext = '';
					}

			        $sql = "UPDATE Produit" . $ext . " SET ID = ID";
			        foreach ($champs as $nom => $val){
                        $IDPTexteLang = mysql_real_escape_string(html_entity_decode($val, ENT_COMPAT , PROJECT_CHARSET));
                        if( $nom === "IDPTexteEn") {
                            $IDPTexteEN = $IDPTexteLang;
                        }
			            $sql .= ", ".$nom." = '".$IDPTexteLang."'";
			        }
			        $sql .= " WHERE ID = '".$objElem->ID."'";

			        if (preg_match("/Modif/", $ext)) {
			            $res = mysql_load_balanced_query($sql);
			        } else {
			            $res = mysql_load_balanced_query($sql);
			        }

                    // Lorsque la version anglaise d'un idptext est réécrite ou modifiée dans droit=ON|COMMERCIAL|CLIENT.
                    // Alors on doit passer les flags isEnVeContent=1 et notToRewrite=1
                    $originalIdpTextEn = mysql_real_escape_string($productBean->getIdpTexteEn());
                    if (FALSE === BackOffice::isOutSourcer()
                        && 'En' == $lg
                        && TRUE === $res
                        && 'MODIFICATION' === $type_modif
                        && $IDPTexteEN != $originalIdpTextEn) {
                        $productBean = $productService->lockIDPTexteEnRewrite($productBean, Application::getSiteId());
                    }

                    // Quand on modifie l'IDP en anglais (langue native pour les trads auto),
                    // On efface toutes les traduction auto.
                    if ($modifIdpEn) {
                        $sql = "UPDATE Produit
                                SET     IDPTradTexteFr = '',
                                        IDPTradTexteEn = '',
                                        IDPTradTexteDe = '',
                                        IDPTradTexteEs = '',
                                        IDPTradTexteIt = '',
                                        IDPTradTextePt = '',
                                        IDPTradTexteJa = '',
                                        IDPTradTexteRu = '',
                                        IDPTradTexteZh = ''
                                WHERE ID = '".$objElem->ID."'";
                        $res = mysql_load_balanced_query($sql);
                    }

			        reset($champs);
			        $langs = Application::getAllLanguage(TRUE);
			        //modification d'un produit => on refait l'aspiration si les liens ont changés
			        foreach ($champs as $nom => $val){
			            if (preg_match("/IDPLien([A-Z]{1}[a-z]{1})/", $nom) || preg_match("/IDPTexte([A-Z]{1}[a-z]{1})/", $nom)) {

			                //les idp doivent etre sauvés sur la table Produit
			                //(structure dynamique ci-dessous conservée car avant il y avait 3 tables)
			                $extension = array("");
			                foreach ($extension as $ext_table) {
			                    if ($ext_table != $ext) {
			                        $sql = "UPDATE Produit" . $ext_table . " SET ID = ID";
			                        $sql .= ", " . $nom . " = '" . mysql_real_escape_string($val) . "'";
			                        if ($nom == "IDPTexteEn") {
			                            foreach ($langs as $lang) {
			                                $sql .= ", IDPTradTexte" . $lang . "='' ";
			                            }
			                        } elseif(!empty($val)) {
			                            $lang = mb_substr($nom, mb_strlen($nom, PROJECT_CHARSET)-2, mb_strlen($nom, PROJECT_CHARSET), PROJECT_CHARSET);
			                            $update.= ", IDPTradTexte".$lang."='' ";
			                        }
			                        $sql .= " WHERE ID = '".$objElem->ID."'";
			                    }

			                    if(preg_match("/Modif/",$ext_table)){
			                        $res = mysql_load_balanced_query($sql);
			                    } else {
			                        $res = mysql_load_balanced_query($sql);
			                    }
			                }
			            }
			        }

			        $objElem->MakeCache();
			        $refSociete = $objElem->getCompanyId();
			        //modifie la date de derniere_modif dans la table Societe
	                $sql = "UPDATE Societe SET Derniere_Modif = NOW() WHERE ID = '" . $s . "'";
	        		$res = mysql_load_balanced_query($sql);
                }
            }
        }
    }
}

/* @var $translationReviewService TranslationReviewService */
$translationReviewService = Application::getIocComponent('TranslationReviewService');

// Si il y a des descriptions modifiée, on appelle le WS pour supprimer les données des translation review
if (count($modifiedDescriptions) > 0) {
    $translationReviewService->deleteTranslationReviewForLanguages(Application::getSiteId(), $productId, $modifiedDescriptions);
}

// S'il y a des descriptions supprimées, on appelle le WS de changement de statut.
if (count($deletedDescriptions) > 0) {
    $translationReviewService->updateRefusedTranslationReviewForLanguages(Application::getSiteId(), $productId, $deletedDescriptions);
}

// Si l'idp text EN a été modifié on supprime tous les statuts "refused".
if (TRUE === $modifIdpEn) {
    $translationReviewService->deleteRefusedTranslation(Application::getSiteId(), $productId);
}

// A la fin de l'update des IDPTrad, on met a jour le flag forçant le flush des varnish.
updateForceFlushFlag($s, Application::getSiteId());
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
    <head>
    </head>
    <body>
        <script type="text/javascript">
            if (window.opener) {
                window.close();
            }
        </script>
    </body>
</html>
