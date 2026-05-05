<?php

/*
 * @addtotheme Architecture métier
 * Classe collection d'objets Cat (il s'agit des catégories)
 *
 * Un premier pas vers les bonnes pratiques de programmation...
 * Les classes collection sont responsables de la vie des objets qui les composent.
 *
 */
include_once("/home/dirind/www/".$SITE_NAME."/private/Cat.class.php");

class CatCollection implements Iterator {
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
     * Adds a category to this collection
     */
    function add($oCat) {
        $this->mList[]=$oCat;
    }

    /*
     * Loads the full list of categories.
     * Hé oui, on manipule des objets complets (tous les champs renseignés), ca servira toujours à quelqu'un
     * @return TRUE on success, FALSE on failure
     */
    function loadAllCategories() {

    	$sql='
SELECT
    `ID`,
    `AssoTech`,
    `CatFr`,
    `Ordre`,
    `MAJ`,
    `CatEn`,
    `CatDe`,
    `CatEs`,
    `CatIt`,
    `CatFrSing`,
    `CatEnSing`,
    `CatDeSing`,
    `CatEsSing`,
    `CatItSing`,
    `Verrouille`,
    `indice_appart`,
    `DescriptionTechnique`,
    `GroupeCatVoisine`,
    `OKHomePage`,
    `Visibilite`,
    `IDGroupe`,
    `IdSignatureVEParDefaut`
FROM
    `Cat`
';
    	$res = mysql_load_balanced_query($sql);
    	if($res) {
    		while($row = mysql_fetch_assoc($res)) {
                $myCat = new Cat();

                $myCat->initFromRow($row);

                $this->add($myCat);
    		}
    		return(TRUE);
    	} else {
    		return(FALSE);
    	}
    }

    /*
     * Retrouve une Cat dans la liste selon son ID
     * @param $pID string ID de la Cat a retrouver
     * @return object Cat on success, NULL on failure
     */
    public function findOnID($pID) {
    	foreach($this->mList as $myCat) {
    		if( $pID == $myCat->getID() ) {
    			return($myCat);
    		}
    	}
    	return(NULL);
    }
    /*
     * Find category according to its name in a specific language
     * @param $pName string text of the name of the Cat to obtain
     * @param $pLg string language of the first parameter
     * @return Cat object, NULL if not found
     */
    public function findCatAccordingToName($pName,$pLg) {
    	foreach($this->mList as $myCat) {
    		switch($pLg) {
    			case "Fr":
    				if($myCat->getCatFr() == $pName) { return($myCat); }
    				break;
                case "En":
                    if($myCat->getCatEn() == $pName) { return($myCat); }
                	break;
                case "De":
                    if($myCat->getCatDe() == $pName) { return($myCat); }
                	break;
                case "Es":
                    if($myCat->getCatEs() == $pName) { return($myCat); }
                	break;
                case "It":
                    if($myCat->getCatIt() == $pName) { return($myCat); }
                	break;
    		}
    	}

    	return(NULL);
    }

}








?>
