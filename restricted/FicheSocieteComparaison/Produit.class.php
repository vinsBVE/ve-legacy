<?php
require_once("TableBdd.class.php");

/**
 * Classe chargée d'opérations élémentaires de selection sur la table Produit
 */
class Produit extends TableBdd{

    /**
     * Nom de la table sur laquelle la classe opère
     * @var string
     */
    var $table = "Produit";

    /**
     * Constructeur
     * @return &object
     */
    function Produit(){
        parent::TableBdd();
    }

    /**
     * Vide les idp produit pour une société donnée
     * @param integer $idSoc
     * @param array $form le formulaire posté
     * @return false en cas d'echec
     */
    function videIdp($idSoc, $form) {
        $sql = "UPDATE Produit SET ID = ID ";

        foreach ($form as $key => $val){

            if(preg_match("/vider_(.*)_(.*)/",$key,$token) && $val){
                $type = $token[1];
                $lg_modif = $token[2];

                if($type == "txt" || $type == "vider_txt"){
                    $sql .= " , IDPTexte".$lg_modif." = '' ";
                }
                else
                    $sql .= " , IDPLien".$lg_modif." = '' ";
            }

        }
        $sql .= " WHERE RefSociete = '".$idSoc."' ";
        $res = mysql_load_balanced_cache_query($sql);
        return $res;
    }

    /**
     * Retourne une liste des produit visible en ligne pour l'id societe passé en param
     * @public
     * @param string $field le nom du champ sur lequel la condition de selection opère
     * @param mixed $value la valeur du champ de selection
     * @return &object array la liste des enregistrements retournés.
     *
     * @deprecated
     */
    function &getVisibleByRefSociete($value){
        // Jointure sur ModifProduitStand pour la visibilite, ne pas afficher les produits offline
        // dans l'interface de comp sauf si ils viennent d'etre passé offline,
        // ou si ce sont des nouveaux produits
        $query = "
            SELECT p.*
            FROM Produit p
            LEFT JOIN ModifProduitStand m ON m.ID = p.ID
            WHERE p.RefSociete = '$value'
            AND (
                p.VisibleEnLigne != '0'
                OR m.VisibleEnLigne != '0'
            );";
        $res = mysql_load_balanced_cache_query($query);
        $retour = array();
        if(is_resource($res))
            while( $obj= mysql_fetch_object($res) ){$retour[$obj->ID] = $obj;}
        return $retour;
    }

    /**
     * Retourne une liste des produit triés par visibilité (0, 1, -1) et par ordre
     * pour l'id societe passé en param.
     * @public
     * @param mixed $s id de la société
     * @return &object array la liste des enregistrements retournés.
     */
    function getProdOrder($s){
        $sql = "
            SELECT p.*,
            COALESCE(m.VisibleEnLigne, p.VisibleEnLigne) as Visible,
            m.VisibleEnLigne as online
            FROM Produit p
            LEFT JOIN ModifProduitStand m ON m.ID = p.ID
            WHERE p.RefSociete = '".$s."'

            ORDER BY 	Visible='0',Visible='1',Visible='-1',Ordre ASC";
        $res = mysql_load_balanced_cache_query($sql);
        $retour = array();
        if ( is_resource($res) )
            while ( $obj= mysql_fetch_object($res) ) {
                $retour[$obj->ID] = $obj;
            }
        return $retour;
    }

}

?>
