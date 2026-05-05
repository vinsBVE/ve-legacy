<?php

/*
 * @addtotheme Architecture métier
 * Classe collection d'objets SocieteMetier
 *
 * Les classes collection sont responsables de la vie des objets qui les composent. Elles sont capable de charger et mettre à jour des listes des objets qui les composent.
 * Elles sont aussi capables de retrouver un objet selon certains paramètres parmis tous ceux qui se trouvent dans la collection.
 */
include_once("/home/dirind/www/".$SITE_NAME."/private/SocieteMetier.class.php");

class SocieteMetierCollection implements Iterator {
    /*
     * Position of iterator used by Iterator
     */
    private $position=0;

    /*
     * List of objects of this collection
     */
    private $mList=array();

    /*
     * Thereafter are declared all abstract methods for Iterator
     */
    function current() { return($this->mList[$this->position]); }
    function key() { return($this->position); }
    function next() { ++$this->position; }
    function rewind() { $this->position=0; }
    function valid() { return(isset($this->mList[$this->position])); }

    /*
     * Adds an object to this collection
     */
    private function add($object) {
        $this->mList[]=$object;
    }

    /*
     * Retourne le nombre d'objets de la collection
     */
    public function countSMC() {
    	return(count($this->mList));
    }

    /*
     * Charge depuis la BDD les Societes dont LinkAnalysed='0' et au moins un lien click-through est activé, ou bien juste la société demandée si $soc!=false
     */
    public function retrieveSMNeedingAnalysis($soc=false) {

        $sql="
            SELECT
                *
            FROM
                Societe
            WHERE
            ";
        if($soc!==false) {
        	$sql.=" ID=".$soc;
        } else {
        	$sql.="
                LinkAnalysed = '0'";
        }

        $res = mysql_load_balanced_query($sql);
        if($res===false) { return("ERREUR MYSQL: ".mysql_error()); }
        while($row = mysql_fetch_assoc($res)) {
            $mySM = new SocieteMetier();
            $mySM->initSocieteMetierFromCompleteRow($row);
            $this->add($mySM);
        }

        return(true);
    }

}


?>
