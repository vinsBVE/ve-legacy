<?php

/*
 * @addtotheme Architecture métier
 * This class allows manipulation of categories. Totally based on Cat table.
 *
 * Un premier pas vers les bonnes pratiques de programmation...
 * Une classe métier peut se charger et s'enregistrer de la base de données. L'objet doit être autant que possible complet,
 * c'est-à-dire que tous ses membres sont renseignés. Même si on n'a pas besoin de manipuler tous les membres.
 *
 * On a une table Cat dans la base de données, il faut une classe Cat. Voilà...
 *
 */

class Cat {
	/*
	 * identifiant unique, string
	 */
    private $ID = "";
    /*
     * Nom du techos associé, string
     */
    private $AssoTech = "";
    /*
     * Nom de la categorie en français, string
     */
    private $CatFr = "";
    private $CatEn = "";
    private $CatDe = "";
    private $CatEs = "";
    private $CatIt = "";

    private $Ordre = 0;
    /*
     * Date de mise à jour, timestamp
     */
    private $MAJ = 0 ;
    /*
     * Nom de la categorie au singulier en français, string
     */
    private $CatFrSing = "";
    private $CatEnSing = "";
    private $CatDeSing = "";
    private $CatEsSing = "";
    private $CatItSing = "";
    /*
     * Est-elle verrouillee? 1 = oui, 0 = non
     */
    private $Verrouille = 0;

    private $indice_appart = 0;

    private $DescriptionTechnique = "";

    private $GroupeCatVoisine = NULL ;

    /*
     * Signale si la categorie est OK pour apparaitre sur la homepage
     */
    private $OKHomePage = 1;

    /*
     * Indice de visibilité
     */
    private $Visibilite = 7;

    private $IDGroupe = NULL ;
    /*
     * Index vers la table SignatureVE, correspond à l'outsourceur par défaut associé à cette catégorie.
     * Les sociétés n'ayant pas d'outsourceur veront leur champs IdSignatureVE automatiquement affecté par la valeur de ce champ
     * de la categorie CatDefSite de la table Annonceur
     */
    private $IdSignatureVEParDefaut = NULL ;

    /*
     * Accesseurs membres privés
     */
    function getID() { return($this->ID); }
    function getIdSignatureVEParDefaut() { return($this->IdSignatureVEParDefaut); }
    function getCatFr() { return($this->CatFr); }
    function getCatEn() { return($this->CatEn); }
    function getCatDe() { return($this->CatDe); }
    function getCatEs() { return($this->CatEs); }
    function getCatIt() { return($this->CatIt); }

    /*
     * Constructeur
     */
	public function __construct() {

	}

	/*
	 * Complète l'objet avec les données issues d'une ligne de requete SQL sur toutes les colonnes
	 */
    public function initFromRow($row) {
    	$this->ID = $row['ID'];
    	$this->AssoTech = $row['AssoTech'];

        $this->CatFr = $row['CatFr'];
        $this->CatEn = $row['CatEn'];
        $this->CatDe = $row['CatDe'];
        $this->CatEs = $row['CatEs'];
        $this->CatIt = $row['CatIt'];

        $this->Ordre = $row['Ordre'];

        $this->MAJ = $row['MAJ'];

        $this->CatFrSing = $row['CatFrSing'];
        $this->CatEnSing = $row['CatEnSing'];
        $this->CatDeSing = $row['CatDeSing'];
        $this->CatEsSing = $row['CatEsSing'];
        $this->CatItSing = $row['CatItSing'];

        $this->Verrouille = $row['Verrouille'];

        $this->indice_appart = $row['indice_appart'];

        $this->DescriptionTechnique = $row['DescriptionTechnique'];

        $this->GroupeCatVoisine = $row['GroupeCatVoisine'];

        $this->OKHomePage = $row['OKHomePage'];

        $this->Visibilite = $row['Visibilite'];

        $this->IDGroupe = $row['IDGroupe'];

        $this->IdSignatureVEParDefaut = $row['IdSignatureVEParDefaut'];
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

}



?>
