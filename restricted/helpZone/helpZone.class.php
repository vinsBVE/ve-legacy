<?php
/**
 * Classe simple permettant de gérer les appels à la base de données
 * Permet d'interroger la base pour :
 * - Savoir si elle existe
 * - Calculer le message d'aide à afficher
 * - Effectuer la requète pour modifier le message d'aide
 * - Effectuer la requète pour créer un nouvel enregistrement
 *
 */
class helpZone {
	var $ecranaide;
	var $idaide;
	var $texteaide;
	var $wikiaide; //wiki '?' link, can be null, 60 max /*changes*/
    /**
     * Constructeur de la classe
     * @param string $ecranaide correspond à l'écran ou se trouve l'aide
     * @param string $idaide Le nom de l'aide sur la page
     */
    function helpZone($ecranaide,$idaide) {
    	$this->ecranaide=$ecranaide;
    	$this->idaide=$idaide;
    }
    /**
     * Permet de calculer le texte d'aide et éventuellement effectuer des traitements
     * remplit la variable $texteaide
     *
     */
    function calculerAide(){
    	if ($this->existeAide()){
    		$requete="SELECT texteaide, wikiaide FROM Aide WHERE (idaide=\"".$this->idaide."\" AND ecranaide=\"".$this->ecranaide."\")";
    		$result=mysql_load_balanced_cache_query($requete);
    		if ($result){
    			$this->texteaide=mysql_result($result,0,0);
    			$this->wikiaide=mysql_result($result,0,1);/*changes*/
    		}
    		else{
    			$this->texteaide="Erreur lors de la requête : ".mysql_error();
    			$this->wikiaide="Erreur lors de la requête : ".mysql_error();/*changes*/
    		}
    	}
    	else{
    		$this->texteaide="vide";
    		$this->wikiaide="null";/*changes*/
    	}
    }
    /**
     * Permet de modifier une zone d'aide
     * @param string $newtexte Le nouveau texte de remplacement
     * @return boolean retourne faux si l'update se passe mal vrai sinon
     */
    function modifierAide($newtexte,$newwiki/*changes*/){
		$requete="UPDATE Aide SET texteaide=\"". mysql_real_escape_string($newtexte)."\", wikiaide=\"".$newwiki./*changes*/"\" WHERE (idaide=\"".$this->idaide."\" AND ecranaide=\"".$this->ecranaide."\")";
    	$result=mysql_load_balanced_cache_query($requete);
    	return $result;
    }
    /**
     * Permet de créer une zone d'aide qui n'existe pas encore
     * @param string $newtexte Le nouveau texte
     * @return boolean retourne faux si l'insert se passe mal vrai sinon
     */
    function creerAide($newtexte){
		$requete="INSERT INTO Aide(ecranaide,idaide,texteaide) VALUES(\"".$this->ecranaide."\",\"".$this->idaide."\", \"".mysql_real_escape_string($newtexte)."\")";
    	$result=mysql_load_balanced_cache_query($requete);
    	return $result;
    }
    /**
     * Permet de savoir si il existe un texte correspondant à (ecran/id) dans la base
     * @return boolean vrai si on trouve un enregistrement, faux sinon
     */
    function existeAide(){
    	$requete="SELECT COUNT(idaide) FROM Aide WHERE (idaide=\"".$this->idaide."\" AND ecranaide=\"".$this->ecranaide."\")";
    	$result=mysql_load_balanced_cache_query($requete);
    	if ($result){
    		$nbresult=mysql_result($result,0);
    		if ($nbresult==0){
    			return false;
    		}
    		else{
    			return true;
    		}
    	}
    	else{
    		die("Erreur(existe) lors de la connexion à la base : ".mysql_error()."la requète était :".$requete);
    	}
    }
    /**
     * Accesseur au texte d'aide normalement précalculer par calculerAide()
     * @return string Texte d'aide correspondant à l'id+ecran
     */
    function getTexteAide(){
    	return $this->texteaide;
    }

    function getWikiAide()	/*changes*/
    {
    	return $this->wikiaide;
    }						/*changes*/
}
?>
