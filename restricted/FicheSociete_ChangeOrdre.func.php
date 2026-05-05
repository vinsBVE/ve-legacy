<?php
/**
 * @addtotheme FicheSociete_changeOrdre
 * @reftheme FicheSociete
 * @sa FicheSociete_ChangeOrdre.php
 */

/**
 * Modification de l'ordre des produits
 * => Change l'ordre des tableaux d'id et d'ordre (des produits) passés en paramètres par référence
 * @param int $productIndex : index of the product that will be modified
 * @param string $sens : 'haut' ou 'bas' pour le monter ou le descendre d'un ou plusieurs cran
 * @param int $nb_ligne : nb de ligne de décalage
 * @param array $tabid : tableau contenant les ids des produits
 * @param array $tabordre : tableau contenant l'ordre des produits
 * @return true si il y a eu une modification, false sinon
 */
function change_ordre($productIndex,$sens,$nb_ligne,&$tabid,&$tabordre){
    $isChange = false;
    $nb_produits = count($tabid);
    $i=0;
    if($i == $productIndex-1){ //notre produit est le premier
        //echo 'le produit est le premier<br/>';
    	if($sens == "bas"){
    	    if(!is_null($tabordre[$i+$nb_ligne])){
    	        $tabordre[$i] = $tabordre[$i+$nb_ligne]+1;
    	        $isChange = true;
    	    }
    	}
    }
    elseif(($nb_produits-1) == $productIndex-1){ // notre produit est le dernier
        //echo 'le produit est le dernier<br/>';
    	if($sens == "haut"){
    	    if(!is_null($tabordre[$nb_produits-$nb_ligne-1])){
    	        $tabordre[$nb_produits-1] = $tabordre[$nb_produits-$nb_ligne-1]-1;
    	        $isChange = true;
    	    }
    	}
    }
    else{ //notre produit est au milieu de la liste
        //echo 'le produit est au milieu de la liste<br/>';
    	$trouve = false;
    	$i=1;
    	while($i<=$nb_produits-2 && $trouve==false){
    		if($i == $productIndex-1){
    			if($sens == "bas"){
    				if(!is_null($tabordre[$i+$nb_ligne])){
    				    $tabordre[$i] = $tabordre[$i+$nb_ligne]+1;
    				    $isChange = true;
    				}
    			}
    			else{
    				if(!is_null($tabordre[$i-$nb_ligne])){
    				    $tabordre[$i] = $tabordre[$i-$nb_ligne]-1;
    				    $isChange = true;
    				}
    			}
    			$trouve = true;
    		}
    		$i++;
    	}
    }
    //Si il y a eu des modifs, on réordonne les tableaux d'id et d'ordre
    if($isChange){
        $tab = array();
        for($i=0;$i<$nb_produits;$i++){
            $tab[$tabid[$i]] = $tabordre[$i];
        }
        asort($tab);

        $tabid = array();
        $tabordre = array();
        $i = 10;
        foreach($tab as $id => $ordre){
            $tabid[] = $id;
            $tabordre[] = $i;
            $i+=10;
        }
    }
    return $isChange;
}
?>
