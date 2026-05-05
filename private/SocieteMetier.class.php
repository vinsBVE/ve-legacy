<?php

/*
 * @addtotheme Architecture métier
 *
 * Un premier pas vers les bonnes pratiques de programmation...
 * Une classe métier peut se charger et s'enregistrer de la base de données. L'objet doit être autant que possible complet,
 * c'est-à-dire que tous ses membres sont renseignés. Même si on n'a pas besoin de manipuler tous les membres.
 * On a une table Societe dans la base, il faut une classe métier 'Societe', point barre
 *
 */

class SocieteMetier {

    private $ID;
    private $Nom;
    private $AdresseOLD;
    private $Web;
    private $WebTag;
    private $Groupe;
    private $MarqueOLD;
    private $Lien;
    private $Coef;
    private $MAJ;
    private $IDGroup;
    private $MM;
    private $Langue;
    private $PWD;
    private $RefPaysMM;
    private $ExclusifPro;
    private $NbProdMaxClient;
    private $LienFr;
    private $LienEn;
    private $LienDe;
    private $LienIt;
    private $LienEs;
    private $AssoCom;
    private $AssoTech;
    private $LienCAD;
    private $StatutCom;
    private $MAJCache;
    private $DegradeLienwww;
    private $DegradeReroutage;
    private $DegradeInfoProd;
    private $DegradeComPresse;
    private $ListeZoneGeo;
    private $NomReferencement;
    private $KWS_OK;
    private $DateClient;
    private $IDPFrame;
    private $Derniere_Modif;
    private $RemarqueSociete;
    private $verrouillageSuggestion;
    private $LinkAnalysed;

    /*
     * Accesseurs membres privés
     */
    public function getID() { return($this->ID); }
    public function getPWD() { return($this->PWD); }

    /*
     * Constructeur
     */
    public function __construct() {

    }

    /*
     * Complète l'objet avec les données issues d'une ligne de requete SQL sur toutes les colonnes, voire d'autre données
     * @param $row array obtained from mysql_fetch_assoc
     *
     */
    public function initSocieteMetierFromCompleteRow($row) {
        foreach($this as $key => $value) {
            $this->{$key} = $row[$key];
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
     * Charge un objet Societe d'après son ID
     * @param int $id id de la societe
     */
    public function chargeSociete($id) {
    	$sql = '
                SELECT
                    *
                FROM
                    Societe
                WHERE
                    ID='.$id.' ;
                ';
        $res = mysql_load_balanced_query($sql);
        if($res===false) { return("ERREUR MYSQL: ".mysql_error()); }
        if(1!=mysql_num_rows($res)) {
        	return("ERREUR: nombre de résultats erronné pour chargeSociete");
        }
        $row = mysql_fetch_assoc($res);
        $this->initSocieteMetierFromCompleteRow($row);
        return(true);
    }

    /*
     * Signale que l'analyse a été effectuée
     */
    public function analyseEffectuee() {
    	$sql="
                UPDATE
                    Societe
                SET
                    LinkAnalysed='1'
                WHERE
                    ID='".$this->ID."' ;
            ";
        $res = mysql_load_balanced_query($sql);
        if($res===false) { return("ERREUR MYSQL: ".mysql_error()); }
        return(true);
    }

}

?>
