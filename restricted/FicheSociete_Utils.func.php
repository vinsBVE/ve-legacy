<?php
include_once Application::getPathBeginning() . '/restricted/lib/PHPExec.class.php';
include_once Application::getPathBeginning() . '/restricted/FicheSociete_Requete.php';
include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';
/**
* @theme : fonction qui permet de retrouver l'extension d'une photo produit à partir de paramètres
*
* @param : $SITE_NAME : SITE_NAME
* @param : $SITE_ID : SITE_ID
* @param : $rep : répertoire ou se trouve l'image
* @param : $nom_image : nom de l'image recherchée
*
* @return string $extension = l'extension du fichier recherché
*/
function get_photo_extension($SITE_NAME,$SITE_ID,$rep,$nom_image){
    $imgPath = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/".$rep."/";
    $extension = '';
    foreach (ApplicationConst::$imgFileExt as $ext) {
        if(file_exists($imgPath.$nom_image.'.'.$ext)) {
            $extension = $ext;
            break;
        }
    }
    return $extension;
}
/**
 * @theme : fonction qui permet remplacer les passages à la lignes (nl2br ne traite pas tous les passages à la ligne)
 *
 * @param : $string: chaine à convertir
 *
 * @return string la string convertie
 */
function nl2br2($string) {
    $string = str_replace(array("\r\n", "\r", "\n"), "<br />", $string);
    return $string;
}
/**
* @theme : fonction qui permet remplacer les passages à la lignes html par &#10 pour passer à la ligne dans un alt
*
* @param : $string: chaine à convertir
*
* @return string la string convertie
*/
function br4alt($string) {
    $string = str_replace("<br />", "&#10", $string);
    return $string;
}

/**
 * Retourne vrai si les marques des produits doublons sont toutes différentes de celle du produit testé, faux sinon
 * @param $idProd id du produit testé
 * @param $marque marque du produit testé
 * @return bool
 */
function isAllDoublonMarqueDifferent($arDoublon, $idProd, $marque){
	$marque = trim(Application::stringToUpper($marque));
	if(!empty($arDoublon)){
		$isAllDifferent = true;
		foreach($arDoublon[$idProd]["ID"] as $doublonID){
			$marqueDoublon = trim(Application::stringToUpper($arDoublon[$idProd]["Marque"][$doublonID]));
			if($marqueDoublon == $marque) $isAllDifferent = false;
		}
	}
	else{
		$isAllDifferent = false;
	}
	return $isAllDifferent;
}

/**
 * Retourne vrai si les longueurs des produits doublons sont toutes différentes de celle du produit testé, faux sinon
 *
 * @param array                   $arDoublon                 Liste des produits en doublons.
 * @param integer                 $idProd                    Id du produit testé
 * @param string                  $marque                    Specs du produit testé
 * @param DuplicateProductService $duplicateProductService   Service de doublon de produits.
 * @param TypedMap                $cachedBClassProductMap    Liste des BClassProduit en cache.
 * @param TypedMap                $cachedScenarioFullBeanMap Liste des ScenarioFullBean en cache.
 * @param ContextBean             $contextBean               Contexte d'application.
 *
 * @return boolean
 */

function isAllDoublonMarqueEtSpecsDifferentes($arDoublon, $idProd, $marque, DuplicateProductService $duplicateProductService, TypedMap $cachedBClassProductMap, TypedMap $cachedScenarioFullBeanMap, ContextBean $contextBean)
{
    $marque = trim(strtoupper($marque));

    // On récupère le ScenarioFullBean du produit courant.
    $currentScenarioFullBean = _getScenarioFullBean($idProd, $duplicateProductService, $cachedBClassProductMap, $cachedScenarioFullBeanMap, $contextBean);

	if(!empty($arDoublon)){
        $isAllDifferent = true;
		foreach($arDoublon[$idProd]["ID"] as $doublonID){
            $marqueDoublon = trim(mb_strtoupper($arDoublon[$idProd]["Marque"][$doublonID], PROJECT_CHARSET));
			$marqueDoublon = trim(strtoupper($arDoublon[$idProd]["Marque"][$doublonID]));

            $compareScenarioFullBean = _getScenarioFullBean($doublonID, $duplicateProductService, $cachedBClassProductMap, $cachedScenarioFullBeanMap, $contextBean);

            // Vérification des specs.
            $hasSameSpecifications = $duplicateProductService->hasSameScenarioSpecificationUnitValue($currentScenarioFullBean, $compareScenarioFullBean);

			//Si les 2 critères sont identiques, il y a doublon
			if (($marqueDoublon == $marque && TRUE === $hasSameSpecifications)) {
				$isAllDifferent = false;
				break;
			}
		}
	}
	else{
		$isAllDifferent = false;
	}
	return $isAllDifferent;
}

function getNbPdfOfSociete($id){
	$req = "SELECT COUNT(DISTINCT IDRegroup) as nb FROM PDF WHERE IDSociete=".$id." AND PDFStatus='OK'";
	$res = mysql_load_balanced_query($req);
	$lig = mysql_fetch_assoc($res);
	if($lig) return $lig['nb'];
	return false;
}


function getNbVideoOfSociete($id){
	$q = "
			SELECT
				p.RefSociete,
				p.ID, IF ((count( v.id )>0),1,0)
			FROM
			   Produit p,
			   videoProduit v
			WHERE
			   p.ID = v.idProduit
			   AND v.statut = '1'
			   AND typeVideo='produit'
			   AND p.RefSociete='".$id."'
			   GROUP BY p.RefSociete, p.ID";
	$r = mysql_load_balanced_query($q);
	$total = 0;
	if( $r ){
		while($r && list($idsoc,$idprod,$nb)=mysql_fetch_row($r)){
			$total += 1;
		}
	}
	else{
		$total = 0;
	}
	return $total;
}


function getGetPostToHidden($redefinition=array()){
    $out="<!-- getGetPostToHidden() -->";
    foreach($_GET as $c=> $v){
		if(array_key_exists($c, $redefinition))	continue;
        if(is_array($v)){
            foreach($v as $c2=> $v2){
                $out.="<input type='hidden' name='".$c."[".$c2."]' id='".$c."[".$c2."]' value='".$v2."'>\n";
            }
        }
        else{
            $out.="<input type='hidden' name='".$c."' id='".$c."' value='".$v."'>\n";
        }
    }
    foreach($_POST as $c=> $v){
		if(array_key_exists($c, $redefinition))	continue;
        if(is_array($v)){
            foreach($v as $c2=> $v2){
                $out.="<input type='hidden' name='".$c."[".$c2."]' id='".$c."[".$c2."]' value='".$v2."'>\n";
            }
        }
        else{
            $out.="<input type='hidden' name='".$c."' id='".$c."' value='".$v."'>\n";
        }
    }
    foreach($redefinition as $c=> $v){
		if(array_key_exists($c, $redefinition))	continue;
        if(is_array($v)){
            foreach($v as $c2=> $v2){
                $out.="<input type='hidden' name='".$c."[".$c2."]' id='".$c."[".$c2."]' value='".$v2."'>\n";
            }
        }
        else{
            $out.="<input type='hidden' name='".$c."' id='".$c."' value='".$v."'>\n";
        }
    }
    return $out;
}

function getPostToUrl($premChar='&amp;', $redefinition){
	$tab = array();
    foreach($_POST as $c=> $v){
		if(array_key_exists($c, $redefinition))	continue;
        if(is_array($v)){
            foreach($v as $c2=> $v2){
                $tab[] = $c.'['.$c2.']='.$v2;
            }
        }
        else{
            $tab[] = $c.'='.$v;
        }
    }
	foreach($redefinition as $c=>$v){
        if(is_array($v)){
            foreach($v as $c2=> $v2){
                $tab[] = $c.'['.$c2.']='.$v2;
            }
        }
        else{
            $tab[] = $c.'='.$v;
        }
	}
    return $premChar.implode('&amp;', $tab);
}

function marqueDisponible($tab, $marqueTestee){
    if(is_array($tab)){
        foreach($tab as $marque){
            if(trim(mb_strtoupper($marque, PROJECT_CHARSET))==trim(mb_strtoupper($marqueTestee, PROJECT_CHARSET))) return false;
        }
    }
    return true;
}

/**
 * Récupère le ScenarioFullBean du produit courant.
 *
 * @param integer                 $productId                 Id du produit courant.
 * @param DuplicateProductService $duplicateProductService   Service de doublon de produits.
 * @param TypedMap                $cachedBClassProductMap    Liste des BClassProduit en cache.
 * @param TypedMap                $cachedScenarioFullBeanMap Liste des ScenarioFullBean en cache.
 * @param ContextBean             $contextBean               Contexte d'application.
 *
 * @return ScenarioFullBean
 */
function _getScenarioFullBean($productId, DuplicateProductService $duplicateProductService, TypedMap $cachedBClassProductMap, TypedMap $cachedScenarioFullBeanMap, ContextBean $contextBean)
{
    if (FALSE === $cachedBClassProductMap->containsKey($productId)) {
        $currentBClassProduct = new BClassProduct($productId);
        $cachedBClassProductMap->add($productId, $cachedBClassProductMap);
    }

    $currentBClassProduct = $cachedBClassProductMap->get($productId);
    $currentScenarioId = $currentBClassProduct->getScenarioId();

    if (FALSE === $cachedScenarioFullBeanMap->containsKey($currentScenarioId)) {
        $currentScenarioFullBean = $duplicateProductService->getScenarioFullBeanByScenarioId($contextBean, $currentScenarioId);
        $cachedScenarioFullBeanMap->add($currentScenarioId, $currentScenarioFullBean);
    }

    return $cachedScenarioFullBeanMap->get($currentScenarioId);
}

?>
