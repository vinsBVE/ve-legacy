<?php
/** 
* @theme Fiche Societe
* recuperation des dates de modif et de validation des fiches
* pour listing des fiches a valider dans comparaison
* 
* @param : $idsoc = id de la societe 
* @param : $ext_table = extension de table ou agir (vide , Modif, ModifClient
*
*/
include_once("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
if ($action == "DEBLOQUE"){ 
    //on debloque le client en mettant le profil correspondant a chaque entrée
    //dans les tables ModifProduitStand et ModifSocieteStand a client
    $query ="UPDATE ModifSocieteStand SET profil = 'CLIENT' WHERE ID = '$s';";
    $str = $query; 
    $res = mysql_load_balanced_cache_query($query);
    if($res){
        $query ="UPDATE ModifProduitStand SET profil = 'CLIENT' WHERE RefSociete = '$s';";
        $res = mysql_load_balanced_cache_query($query);
    }
    if($res){
        echo "1";
    }
    else{
        echo "0";
    }
}
