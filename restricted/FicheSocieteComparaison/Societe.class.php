<?php
require_once("TableBdd.class.php");

/**
 * Classe chargée d'opérations élémentaires de selection sur la table Societe
 */
class Societe extends TableBdd{
    
    /**
     * Nom de la table sur laquelle la classe opère
     * @private
     * @var string
     */
    var $table = "Societe";

    /**
     * Constructeur
     * @public
     * @return &object
     */
    function Societe(){
        parent::TableBdd();
    }
}

?>
