<?php

require_once (Application::getPathBeginning().'/restricted/SocieteRestricted.class.php');

/**
 * Classe de gestion des maisons mères des groupes
 * 
 * @author MA
 * @version 1.0
 * @created 04-mars-2008 11:08:09
 */
class SocieteMaisonMere extends SocieteRestricted {

	/**
	 * Liste des filiales de la maison mèr
	 * @var array
	 */
    protected $listeFiliale = false;

    /**
     * Constructeur
     */
	public function __construct(){}

	/**
	 * Destructeur
	 */
	public function __destruct(){}

	/**
	 * Initialise la liste des filiales
	 * @return bool
	 */
	protected function initAllFilialeFromBD(){
		$initIsOk = false;
        $this->listeFiliale = array();
        $sql_query="
                SELECT  
                    ID
                FROM 
                    Societe
                WHERE 
                    IDGroup = '$this->ID'
                    AND ID != '$this->ID';";
        $sql_result = mysql_load_balanced_query($sql_query);
        if($sql_result){
            $i=0;
        	while($row_result = mysql_fetch_array($sql_result)){
                $this->listeFiliale[$i] = new SocieteRestricted();
                $this->listeFiliale[$i]->initFromBD($row_result['ID']);
                $i++;
            }
            $initIsOk = true;
        }
        return $initIsOk;
	}
	
    /**
     * Vérifie l'initialisation de la liste des filiales et la lance le cas échéant.
     */
    protected function initListeFiliale(){
        if(!$this->listeFiliale){
            //Création de la liste des contacts secondaires (table contact)
            $this->initAllFilialeFromBD();
        }
    }
    
    public function getContactSecondaireGroupeByZone($timeZone){
    	$this->initListeFiliale();
    	$contactFind = false;
    	for($i=0;!$contactFind && ($i<count($this->listeFiliale));$i++){
            $contactFind = $this->listeFiliale[$i]->getContactSecondaireByZone($timeZone);
        }
        return $contactFind;
    }
	
}
?>
