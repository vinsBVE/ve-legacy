<?php

/*
 * @addtotheme Architecture métier
 * 
 * Un premier pas vers les bonnes pratiques de programmation... 
 * Une classe métier peut se charger et s'enregistrer de la base de données. L'objet doit être autant que possible complet,
 * c'est-à-dire que tous ses membres sont renseignés. Même si on n'a pas besoin de manipuler tous les membres.
 * On a une table AssoFormulaireClientType dans la base, il faut une classe métier 'AssoFormulaireClientType', point barre
 *  
 */

class AssoFormulaireClientType {
    
    private $ID;
    private $RefFormulaire;
    private $TypeFormulaire;
    private $Actif;
    
    /*
     * Accesseurs membres privés
     */
    public function setRefFormulaire($val) { $this->RefFormulaire=$val; }
    public function setTypeFormulaire($val) { $this->TypeFormulaire=$val; }
    public function setActif($val) { $this->Actif=$val; }
    
    /*
     * Constructeur
     */
    public function __construct() {
        
    }
    
    
    public function insertAFCT() {
        $sql = "
                INSERT INTO AssoFormulaireClientType
                    (
                        RefFormulaire,
                        TypeFormulaire,
                        Actif
                    )
                VALUES
                    (
                        ".$this->RefFormulaire.",
                        '".$this->TypeFormulaire."',
                        '".$this->Actif."'
                    )
                ";
        $res = mysql_load_balanced_query($sql);
        if($res===false) { return("ERREUR MYSQL: ".mysql_error()); }
        return(true);
    }
    
    /*
     * Obtient les membres de la classe
     * @return array Un tableau contenant les noms des membres de la classe
     */
    public function getMembers() {
        $tab = array();
        foreach($this as $key => $value) {
            $tab[] = $key;
        }
        return($tab);
    }
    
    
}



?>
