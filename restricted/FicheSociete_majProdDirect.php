<?php
/**
* Actualise la table Produit en fonction des données transmises ($p $champs ([nomChamps]=>ValeurChamps))
*
 */
include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassCompany.class.php';

if ($s && $p && $champs){
    //si le tableau des champs a insérer n'est pas vide
    if(count($champs)>0){
        $listeChamps="";
    	foreach ($champs as $c => $v) {
            if ($c === 'NewProduct') {
                $company = new BClassCompany((int) $s);
                $ivpn = $company->getIVPNStatus();
                $productHelper = Application::getIocComponent('ProductHelper');
                $productService = Application::getIocComponent('ProductService');
                $productBean = $productService->getProductBean($p, Application::getSiteId());
                $newDateParsed = new DateTime("0000-00-00");
                if (!empty($v)) {
                    $newDateParsed = new DateTime($v);
                }
                // Appel du helper qui renvoi l'étoilage.
                $starRanks = $productHelper->getStarRanks($ivpn, $productBean, Application::getContextBean(), $newDateParsed);
                $listeChamps .= " `starRank` = '" . $starRanks . "',";
            }
            $listeChamps .= " `" . $c . "` = '" . $v . "',";
        }
        $listeChamps = mb_substr($listeChamps, 0, -1, PROJECT_CHARSET);
    	$sql = "UPDATE Produit
    			SET ".$listeChamps."
    			WHERE ID = '".$p."'";
    	//echo $sql;
    	echo 1;
    	mysql_load_balanced_query($sql);
    }
}?>
