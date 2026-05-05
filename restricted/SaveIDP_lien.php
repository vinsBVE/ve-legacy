<?php
/**
 * Sauvegarde d'elements données
 *
 */
include_once("/home/dirind/www/".$SITE_NAME."/scripts/header_global.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
include_once(Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementProduct.class.php');

$textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

if (isset($_POST['varclosed'])) {
    $closeWindow = $_POST['varclosed'];
    unset($_POST['varclosed']);
} else {
    $closeWindow = false;
}


foreach ($_POST as $k => $valuesExt) {//echo "\r\n  $k => $valuesExt";
	foreach ($valuesExt as $ext => $valuesLg){//echo "\r\n  $ext => $valuesLg";
		foreach ($valuesLg as $lg => $values){//echo "\r\n  $lg => $values";
			foreach ($values as $id => $champs){//echo "\r\n  $values as $id => $champs";
				$arguments = array($id,$lg,$ext);
				$objElem = $__GLOB__->createObject($k,$id,$arguments);

                if($champs["oold_IDPLien$lg"]!=$champs["IDPLien$lg"]){
                    if(!empty($champs["oold_IDPLien$lg"]) and empty($champs["IDPLien$lg"])){
                        $type_modif = 'SUPPRESSION';
                    }elseif(empty($champs["oold_IDPLien$lg"]) and !empty($champs["IDPLien$lg"])){
                        $type_modif = 'AJOUT';
                    }else{
                        $type_modif = 'MODIFICATION';
                    }
                    $log_profil=($profil=='CLIENT'?'CLIENT':'INTERNE');
                    logAction($s, $log_profil, 'IDP_LIEN', $id, $type_modif, $textCleaningHelper->ucFirst(mb_strtolower($type_modif, PROJECT_CHARSET)) . ' de l\'IDP lien du produit '.$id.': <code>'.$champs["IDPLien$lg"].'</code> pour la langue '.$lg, $lg);
                }
                unset($champs["oold_IDPLien$lg"]);

				/*
				 * SaveElement
				 */

				if ($ext=='Modification') {
					$ext = '';
				}

		        $sql = "UPDATE Produit".$ext." SET ID = ID";
				$modifIdp = false;
		        foreach ($champs as $nom => $val){
		            $sql .= ", ".$nom." = '".stripcslashes(quotemeta($val))."'";
					if (mb_strpos($nom, 'IDPTexte', 0, PROJECT_CHARSET)!==false)	$modifIdp =	true;
		        }
		        $sql .= " WHERE ID = '".$objElem->ID."'";

		        if(preg_match("/Modif/",$ext)){
		            $res = mysql_load_balanced_cache_query($sql);
		        }
		        else {
		            $res = mysql_load_balanced_ALL_query($sql);
		        }

				//quand on modifie un IDP (quelle que soit sa langue) on efface les traduction
				if($modifIdp){
					$sql = "UPDATE Produit
							SET 	IDPTradTexteFr = '',
									IDPTradTexteEn = '',
									IDPTradTexteDe = '',
									IDPTradTexteEs = '',
									IDPTradTexteIt = ''
							WHERE ID = '".$objElem->ID."'";
					$res = mysql_load_balanced_query($sql);
				}

		        reset($champs);
		        $langs = array("Fr","Es","It","De");
		        //modification d'un produit => on refait l'aspiration si les liens ont changés
		        foreach ($champs as $nom => $val){
		            if(preg_match("/IDPLien([A-Z]{1}[a-z]{1})/",$nom) || preg_match("/IDPTexte([A-Z]{1}[a-z]{1})/",$nom)){

		                //les idp doivent etre sauvés sur la table Produit
		                //(structure dynamique ci-dessous conservée car avant il y avait 3 tables)
		                $extension = array("");
		                foreach ($extension as $ext_table){
		                    if($ext_table != $ext){
		                        $sql = "UPDATE Produit".$ext_table." SET ID = ID";
		                        $sql .= ", ".$nom." = '".stripcslashes(quotemeta($val))."'";
		                        if($nom=="IDPTexteEn") {
		                            foreach( $langs as $lang ) {
		                                $sql.= ", IDPTradTexte".$lang."='' ";
		                            }
		                        }elseif(!empty($val) ) {
		                            $lang = mb_substr($nom, mb_strlen($nom, PROJECT_CHARSET)-2, mb_strlen($nom, PROJECT_CHARSET), PROJECT_CHARSET);
		                            $update.= ", IDPTradTexte".$lang."='' ";
		                        }
		                        $sql .= " WHERE ID = '".$objElem->ID."'";
		                    }

		                    if(preg_match("/Modif/",$ext_table)){
		                        $res = mysql_load_balanced_cache_query($sql);
		                    }
		                    else {
		                        $res = mysql_load_balanced_ALL_query($sql);
		                    }
		                }
		            }
		        }

		        $objElem->MakeCache();

		        //modifie la date de derniere_modif dans la table Societe
                $sql = "UPDATE Societe SET Derniere_Modif = NOW() WHERE ID = '".$objElem->RefSociete."'";
        		$res = mysql_load_balanced_cache_query($sql);

			}
		}
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>"/>
<head>
<title>Save IDP</title>
</head>
<body>
    <?php if ($closeWindow) : ?>
        <script type="text/javascript">
            this.close();
        </script>
    <?php else : ?>
        <script type="text/javascript">
            window.history.back();
        </script>
    <?php endif ?>
</body>
</html>
