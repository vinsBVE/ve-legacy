<?php 

/*
 * @addtotheme Architecture métier
 * Class for AssoAnnonceursSignatureVE objects and database table management. 
 *  
 */

class AssoAnnonceursSignatureVE {
	
	/*
	 * Index vers la société (aussi appelée annonceur) (table Annonceurs ou Societe) 
	 */
	private $idAnnonceurs;
	
	/*
	 * Index vers la table SignatureVE, correspond au nom de la personne
	 */
	private $IdSignatureVE;	

	/*
	 * Constructeur.
	 * @param les paramètres initialisent les membres de l'objet
	 */
    public function __construct($idAnnonceurs,$IdSignatureVE) {
    	$this->idAnnonceurs = $idAnnonceurs;
    	$this->IdSignatureVE = $IdSignatureVE;
    }

    /*
     * L'objet s'enregistre dans la DB
     * @return TRUE on success, string with error info on failure
     */
    public function updateDb() {
    	$sql = '
    	   REPLACE INTO 
    	       AssoAnnonceursSignatureVE
    	       ( idAnnonceurs , IdSignatureVE )
    	   VALUES
    	       ( "'.$this->idAnnonceurs.'" , "'.$this->IdSignatureVE.'" )
    	
    	';
    	$res = mysql_load_balanced_query($sql);
    	if($res===false) {
    		return(mysql_error());
    	}
   	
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
    
    /*
     * Delete assoc
     * @param $annonceur string ID of the society whose association with a technician has to be deleted
     * @return true on success, string with error info on failure
     */
    public function deleteAssoc($annonceur=false) {
        
        if($annonceur) {
        	$assocAEffacer=$annonceur;
        } else {
        	$assocAEffacer=$this->idAnnonceurs;
        }
        
        $sql = '
                DELETE FROM `AssoAnnonceursSignatureVE` WHERE `AssoAnnonceursSignatureVE`.`idAnnonceurs` = '.$assocAEffacer.' ;
                ';
        $res = mysql_load_balanced_query($sql);
        if($res===false) {
        	return(mysql_error());
        }
        
        return(true);
        
    }

}








?>
