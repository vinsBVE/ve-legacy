<?php
require_once("TableBdd.class.php");
/**
 * Classe chargée d'opérations élémentaires de selection sur la table ModifSocieteStand
 */
class ModifSocieteStand extends TableBdd{
    /**
     * Nom de la table sur laquelle la classe opère
     * @private
     * @var string
     */
    var $table = "ModifSocieteStand";
    /**
     * Constructeur
     * @public
     * @return &object
     */
    function ModifSocieteStand(){
        parent::TableBdd();
    }
    /**
     * Efface les tuples ayants tous les champs "interessant" à null
     * @public
     * @return mysql result
     */
    function deleteNullRow(){
        $query="
        DELETE FROM ".$this->table."
		WHERE 
			ModifLogo IS NULL AND 
			Web IS NULL AND 
			WebTag IS NULL AND 
			Groupe IS NULL AND 
			Nom IS NULL AND 
			LienCAD IS NULL AND 
			RemarqueSociete IS NULL AND
			LienFr IS NULL AND 
			LienEn IS NULL AND 
			LienDe IS NULL AND 
			LienEs IS NULL AND 
			LienIt IS NULL AND 
			IDPFrame IS NULL";        
        $res = mysql_load_balanced_cache_query($query);
        return $res;
    }
}
?>
