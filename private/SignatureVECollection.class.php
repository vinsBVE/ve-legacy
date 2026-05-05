<?php

/*
 * @addtotheme Architecture métier
 * Classe collection d'objets SignatureVE
 *
 * Les classes collection sont responsables de la vie des objets qui les composent.
 *
 */
include_once "/home/dirind/www/" . $SITE_NAME . "/private/SignatureVE.class.php";

class SignatureVECollection implements Iterator {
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
    function add($object) {
        $this->mList[]=$object;
    }

    /*
     * Loads a list of SignatureVE objects with Profil = 'outsourcing'
     * Objects are complete
     * @param $ID string ID de l'outsourceur lorsqu'on veut une liste avec un seul outsourceur
     * @return TRUE on success, FALSE on failure
     */
    function loadOutsourcers($ID = null) {

        $sql='
SELECT
	*
FROM
    `SignatureVE`
WHERE
    Profil = \'outsourcing\'
';
        if($ID) {
        	$sql .= "AND ID = '".$ID."'";
        }
        $res = mysql_load_balanced_query($sql);
        if($res) {
            while($row = mysql_fetch_assoc($res)) {
                $mySVE = new SignatureVE();

                $mySVE->initFromUncompleteRow($row);

                $this->add($mySVE);
            }
            return(TRUE);
        } else {
            return(FALSE);
        }
    }

}








?>
