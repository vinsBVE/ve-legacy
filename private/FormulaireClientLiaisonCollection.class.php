<?php

/*
 * @addtotheme Architecture métier
 * Classe collection d'objets Annonceurs (name says it all)
 *
 * Les classes collection sont responsables de la vie des objets qui les composent. Elles sont capable de charger et mettre à jour des listes des objets qui les composent.
 * Elles sont aussi capables de retrouver un objet selon certains paramètres parmis tous ceux qui se trouvent dans la collection.
 */
include_once("/home/dirind/www/".$SITE_NAME."/private/FormulaireClientLiaison.class.php");

/**
 * @deprecated since version refonte demande
 */
class FormulaireClientLiaisonCollection implements Iterator {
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
     * Finds the object at the index given as parameter
     * @param int index
     * @return FormulaireCLientLiaison object on success, false on failure
     */
     public function findFCL($index) {
     	if(isset($this->mList[$index])) {
     		return($this->mList[$index]);
     	} else {
     		return(false);
     	}
     }

}

?>