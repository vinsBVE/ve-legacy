<?php

/*
 * @addtotheme Architecture métier
 * This class allows manipulation of FormulaireClientLiaison objects. Totally based on FormulaireClientLiaison table.
 *
 * Un premier pas vers les bonnes pratiques de programmation...
 * Une classe métier peut se charger et s'enregistrer de la base de données. L'objet doit être autant que possible complet,
 * c'est-à-dire que tous ses membres sont renseignés. Même si on n'a pas besoin de manipuler tous les membres.
 *
 * On a une table Cat dans la base de données, il faut une classe Cat. Voilà...
 */
include_once "/home/dirind/www/" . $SITE_NAME . "/private/AssoFormulaireClientTypeCollection.class.php";

/**
 * @deprecated since version refonte demande.
 */
class MessageMail {

	private $Nom;
    private $Objet_Fr;
    private $Objet_En;
    private $Objet_De;
    private $Objet_Es;
    private $Objet_It;
    private $TexteHTM_Fr;
    private $TexteHTM_En;
    private $TexteHTM_De;
    private $TexteHTM_Es;
    private $TexteHTM_It;
    private $pj1_Fr;
    private $pj2_Fr;
    private $pj3_Fr;
    private $pj1_En;
    private $pj2_En;
    private $pj3_En;
    private $pj1_De;
    private $pj2_De;
    private $pj3_De;
    private $pj1_Es;
    private $pj2_Es;
    private $pj3_Es;
    private $pj1_It;
    private $pj2_It;
    private $pj3_It;
    private $Avec_AR;
    private $SignTech;



    /*
     * private members accessors
     */


    /*
     * Conditional accessors
     */
	public function getObjet($lang) {
		switch($lang) {
			case 'Fr': return($this->Objet_Fr); break;
			case 'En': return($this->Objet_En); break;
			case 'De': return($this->Objet_De); break;
			case 'Es': return($this->Objet_Es); break;
			case 'It': return($this->Objet_It); break;
		}
	}

	public function getTexteHtm($lang) {
		switch($lang) {
			case 'Fr': return($this->TexteHTM_Fr); break;
			case 'En': return($this->TexteHTM_En); break;
			case 'De': return($this->TexteHTM_De); break;
			case 'Es': return($this->TexteHTM_Es); break;
			case 'It': return($this->TexteHTM_It); break;
		}
	}
    /*
     * Constructeur
     */
	public function __construct($nom=false) {
		if($nom!==false) {
			$this->Nom=$nom;
		}
	}

	/*
	 * Object is initialised with data obtained from a row, possibly uncomplete. Characters from the column name that do not fit for attribute names
	 * are replaced with _
     * @param $row array obtained from mysql_fetch_assoc
     *
	 */
    public function initMessageMailFromRow($row) {
        foreach($row as $key => $value) {
        	$attribute = str_replace(array(" ","-"),"_",$key);
            $this->{$attribute} = $row[$key];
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

    /*
     *
     */
	public function loadMessageMail($nom=false) {
		if($nom===false) {
			$nom = $this->Nom;
		}
		$sql = "
				SELECT
					*
				FROM
					common.MessageMail
				WHERE
					MessageMail.Nom='".$nom."'
				";
        $res = mysql_load_balanced_query($sql);
        if($res===false) { return("ERREUR MYSQL: ".mysql_error()); }
        if(1!=mysql_num_rows($res)) {
        	return("ERREUR: nombre de résultats erronné pour loadMessageMail");
        }
        $row = mysql_fetch_assoc($res);
        try {
        	$this->initMessageMailFromRow($row);
        	return(true);
        }
        catch(Exception $e) {
        	return("Erreur: ".$e->getMessage());
        }

	}



}



?>