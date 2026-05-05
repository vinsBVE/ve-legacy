<?php

/*
 * @addtotheme Architecture métier
 * This class allows manipulation of 'Facture' objects. Totally based on `Facture` table.
 *
 * Un premier pas vers les bonnes pratiques de programmation...
 * Une classe métier peut se charger et s'enregistrer de la base de données. L'objet doit être autant que possible complet,
 * c'est-à-dire que tous ses membres sont renseignés. Même si on n'a pas besoin de manipuler tous les membres.
 *
 * On a une table Facture dans la base de données, il faut une classe Facture. Point barre.
 *
 */

class Facture {

    private $NumPF;
    private $RefFiche;
    private $DateCreaPF;
    private $NdeFacture;
    private $DatePropal;
    private $DateMaxPropal;
    private $DateFacture;
    private $DateFA;
    private $AFacture;
    private $ValidDirCom;
    private $DateEnvoiFacture;
    private $DatePayement;
    private $DateRapFacture;
    private $DateRapFacture_2;
    private $DateRapFacture_3;
    private $DateRapFacture_4;
    private $FacturerAgence;
    private $SociétéFact;
    private $adressefact1;
    private $adressefact2;
    private $adressefact3;
    private $VILLESFact;
    private $PaysFact;
    private $ObjetImpayer;
    private $DateDebAbon;
    private $DateFinAbon;
    private $Prix;
    private $Remise;
    private $CauseRemise;
    private $ModeDeRegl;
    private $RemarquesFactu;
    private $NomSocieteAbon;
    private $STVA;
    private $ReglePar;
    private $prestation;
    private $infodate;
    private $infofacture;
    private $infoprix;
    private $Reabon;
    private $AssoCom;
    private $EuroDolar;
    private $Language;
    private $NomContactAbon;
    private $NbProd;
    private $NbProdOffert;
    private $ZoneGeoAbo;
    private $CauseRemiseAbo;
    private $RemarqueAbo;
    private $NbAfich;
    private $EmplacePub;
    private $PrixPub;
    private $RemisePub;
    private $CauseRemisePub;
    private $RubriquePub;
    private $NumTVA;
    private $RemarquePub;
    private $DateButoir;
    private $DelaiSupplementaire;
    private $DurePropal;
    private $exportEBP;
    private $TexteAutre;
    private $PrixAutre;
    private $NonReabo;
    private $NonReaboAssoCom;
    private $DateNonReabo;
    private $RefBanque;
    private $NumCompteClient;
    private $EnvoiFactureNomContact;
    private $EnvoiFactureEMail;
    private $CASuppReabo;
    private $CASuppReaboRem;
    private $NumFactPrecedent;
    private $ConditionReglement1;
    private $ConditionReglement2;
    private $NumEcheance;
    private $MontantPaiement;
    private $FrequencePaiement;
    private $FaxCompta;

    // Pour le TU testFactureClass.php
    private $zzz_DatePayement;
    private $zzz_DateButoir;
    private $zzz_RefBanque;

    /*
     * Accesseurs membres privés
     */
    public function getDateButoir() { return($this->DateButoir); }
    public function getConditionReglement1() { return($this->ConditionReglement1); }
    public function getConditionReglement2() { return($this->ConditionReglement2); }
    public function getCASuppReaboRem() { return($this->CASuppReaboRem); }
    public function getDateDebAbon() { return($this->DateDebAbon); }
    public function getDateFinAbon() { return($this->DateFinAbon); }
    public function getReabon() { return($this->Reabon); }

    public function setRefFiche($val) { $this->RefFiche = $val; }

    /*
     * Constructeur
     */
    function __construct() {
    }

    /*
     * Renseigne l'objet avec les données issues d'une ligne de requete SQL sur certaines colonnes
     */
    public function initFactureFromUncompleteRow($row) {
        foreach(array_keys($row) as $champ) {
            $this->{$champ} = $row[$champ];
        }
    }

    /*
     * Renseigne l'objet avec les données issues d'une ligne de requete SQL sur toutes les colonnes
     */
    public function initFactureFromCompleteRow($row) {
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
     * Obtient un annonceur de la table: l'objet renseigne ses membres avec les données dans la base
     * @param $reffiche string id de la société
     * @return true on success, error string on failure
     */

    public function retrieveFacture($numPF=false) {
        if($numPF===false) {
            $numPF=$this->NumPF;
        }

        if(!$numPF) { return("RefFiche non défini"); }
        // On charge un seul objet Annonceurs
        $sql = "
                SELECT *
                FROM Facture
                INNER JOIN Facture_Multipaiement ON Facture_Multipaiement.NumPF = Facture.NumPF
                WHERE Facture.NumPF = ".$numPF." AND NumEcheance = 1
                LIMIT 1

        ";
        $res = mysql_load_balanced_query($sql);
        if($res===false) { return("ERREUR SQL: ".mysql_error()); }
        if(1!=mysql_num_rows($res)) { return("Doublons dans la table Facture");}
        $row = mysql_fetch_array($res);
        // On affecte la ligne à l'objet courant
        $this->initFactureFromUncompleteRow($row);
        return(true);
    }

    /*
     * Obtains the previous abonnement facture for this annoncer.
     * It is a facture with the annoncer's ID $this->refFiche and whose DateDebAbon is older than the one provided as param
     * @param int $refFiche annoncer's ID
     * @param string $debAbonToCompare contains the date to be compared with
     */
    public function getFacturePreviousAbo($debAbonToCompare) {
        global $SITE_LABEL;
        $sql = '
            SELECT
                *
            FROM
                ' . Application::getContextBean()->getPrefixDatabaseData() . '.Facture
            WHERE
                RefFiche='.$this->RefFiche.'
				AND ( Reabon=\'Abo\' OR Reabon=\'Réabo\' OR Reabon=\'RécupAbo\' )
				AND DateDebAbon < \''.$debAbonToCompare.'\'
			ORDER BY
				DateDebAbon DESC
			LIMIT 1
            ';
        $res = mysql_load_balanced_query($sql);
        if($res===false) { return("ERREUR SQL: ".mysql_error()); }
        if(mysql_num_rows($res)) {
        	$row = mysql_fetch_array($res);
        	$this->initFactureFromCompleteRow($row);
        	return(true);
        }
        else {
        	return(false);
        }
    }

}
?>
