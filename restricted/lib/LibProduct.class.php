<?php
require_once Application::getPathBeginning() . '/restricted/lib/LibCache.class.php';
include_once Application::getPathBeginning() . '/restricted/OutilsDeModification.class.php';

class LibProduct {
	public static function del($id) {
        // Include_once placé ici car sinon, les dépendances bancales entre scripts provoquent une fatal.
        include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';
		// On créer l'objet produit.
        $objProduct = new BClassProduct($id);
        // On supprime le produit.
        $objProduct->deleteProduct();
        unset($objProduct);
	}
    /**
     * To know if a link information product is broken or not
     * @param int $productID ID of product
     * @param string $language language of IDP link
     * @param string $link value of IDPLink to verify
     * @return bool
     */
	public static function isBrokenLinkInformationProduct($productID,$language,$link){
		$sql = " 		SELECT Lien".$language."NB 
						FROM ProdDetailBrokenLinks
				 		WHERE ProdDetailBrokenLinks.RefProduit = '".$productID."'";
	    $res = mysql_load_balanced_query($sql);
	    $rows_brokenIdp = mysql_fetch_assoc($res);
		$nbBrokenLink = intval($rows_brokenIdp["Lien".$language."NB"]);
		if($nbBrokenLink >= 5){
			$sql = "	SELECT count(1) 
						FROM BrokenLinksBlackList
	        			WHERE url = '".addslashes(stripslashes($link))."'";
			$res = mysql_load_balanced_query($sql);
			$rows_blacklist = mysql_fetch_row($res);
			$blacklist = intval($rows_blacklist[0]);
			if($blacklist > 0){
				return false;
			}
			else{
				return true;
			}
		}
		else{
			return false;
		}
    }
}
?>
