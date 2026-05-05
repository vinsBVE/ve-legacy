<?php

/*
 * @addtotheme Architecture métier
 * This class allows manipulation of SignatureVE objects. Totally based on SignatureVE table.
 * 
 */

class SignatureVE {

    private $ID;
    private $Profil;
    private $En;
    private $Fr;
    private $De;
    private $Es;
    private $It;
    private $NbActionCoMax;
    private $ChargeDI;
    private $ChargeNE;
    private $ChargeAE;
    private $ChargeME;
    private $ChargeAG;
    private $ChargeAR;
    private $email;
    private $SignatureDetailHTM;
    private $NomComplet;
    private $Fonction;
    private $Telephone;
    private $Fax;
    private $TechResp1;
    private $TechResp2;
    private $MaxNbCard;
    private $MaxNbTry;
    private $IsAnActiveUser;
    
    	
	/*
     * Accesseurs membres privés
     */
    public function getID() { return($this->ID); }
    public function getChargeDI() { return($this->ChargeDI); }
    public function getChargeNE() { return($this->ChargeNE); }
    public function getChargeAE() { return($this->ChargeAE); }
    public function getChargeME() { return($this->ChargeME); }
    public function getChargeAG() { return($this->ChargeAG); }
    public function getChargeAR() { return($this->ChargeAR); }
    
    /*
     * Constructeur
     */
    public function __construct() {
        
    }
    
    /*
     * Renseigne l'objet avec les données issues d'une ligne de requete SQL sur certaines colonnes et non pas sur toutes.
     * L'objet obtenu ne sera pas nécessairement complet, cela dépend de la requête
     */
    public function initFromUncompleteRow($row) {
    
        foreach(array_keys($row) as $champ) {
            $this->{$champ} = $row[$champ];
        }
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
