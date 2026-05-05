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
 *
 */

include_once("/home/dirind/www/".Application::getSiteName()."/private/AssoFormulaireClientTypeCollection.class.php");

/**
 * @deprecated since version refonte demande.
 */
class FormulaireClientLiaison {

    private $ID;
    private $IDSociete;
    private $UrlFormulaire;
    private $NomFormulaire;
    private $LangueFormulaire;
    private $CivMonsieur;
    private $CivMadame;
    private $PaysLangue;
    private $DateVerif;
    private $FormExists;
    private $FormError;
    private $AnalysComment;
    private $AnalysCommentDate;

    /*
     * Accesseurs membres privés
     */
    public function getID() { return($this->ID); }
    public function getIDSociete() { return($this->IDSociete); }
    public function getUrlFormulaire() { return($this->UrlFormulaire); }
    public function getAnalysComment() { return($this->AnalysComment); }
    public function getAnalysCommentDate() { return($this->AnalysCommentDate); }
    public function getFormExists() { return($this->FormExists); }
    public function getFormError() { return($this->FormError); }


    /*
     * Constructeur
     */
	public function __construct($id=false) {
		if($id!==false) {
			$this->ID=$id;
		}
	}

	/*
	 * Complète l'objet avec les données issues d'une ligne de requete SQL sur toutes les colonnes, voire d'autre données
     * @param $row array obtained from mysql_fetch_assoc
     *
	 */
    public function initFCLFromCompleteRow($row) {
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
     * Charge un objet selon l'UrlFormulaire et le numero de societe
     * @return TRUE si on trouve un résultat et on le charge, FALSE si aucun résultat, STRING error msg en cas d'échec
     */
    public function chargeFCLSelonLienEtSocID($lien,$id) {
        //Le LIKE utilise % et _ comme codes spéciaux, hors j'ai besoin du BINARY .. LIKE .. pour comparer en tenant compte de la casse
        $lien=str_replace("_","\_",$lien);
        $lien=str_replace("%","\%",$lien);
    	$sql = "
                SELECT
                    *
                FROM
                    FormulaireClientLiaison
                WHERE
                    BINARY UrlFormulaire LIKE '".addslashes($lien)."' AND IDSociete=".$id." ;
                ";
        $res = mysql_load_balanced_query($sql);
        if($res===false) { return("ERREUR MYSQL: ".mysql_error()); }
        $nbRows = mysql_num_rows($res);
        if($nbRows>1) { return("ERREUR LOGIQUE: plusieurs FCL pour un même lien et IdSoc'"); }
        if($nbRows==0) { return(false); }
        //Un seul résultat: on le charge
        $row = mysql_fetch_assoc($res);
        $this->initFCLFromCompleteRow($row);
        return(true);

    }

    /*
     * Charge un objet selon son ID.
     * Fonction de base.
     * @param int $id ID de l'objet FormulaireClientLiaison à charger
     */
    public function chargeFCLSelonID($id) {
        $sql = "
                SELECT
                    *
                FROM
                    FormulaireClientLiaison
                WHERE
                    ID=".$id." ;
                ";
        $res = mysql_load_balanced_query($sql);
        if($res===false) { return("ERREUR MYSQL: ".mysql_error()); }
        $nbRows = mysql_num_rows($res);
        if($nbRows>1) { return("ERREUR LOGIQUE: plusieurs FCL pour un même ID'"); }
        if($nbRows==0) { return(false); }
        //Un seul résultat: on le charge
        $row = mysql_fetch_assoc($res);
        $this->initFCLFromCompleteRow($row);
        return(true);
    }

    /*
     * Met à jour le champ FormExists dans l'objet et dans la ligne correspondante de la DB
     */
    public function majFormExists($maj,$framesDetected) {
        $this->FormExists = $maj;
        $sql="
                UPDATE
                    FormulaireClientLiaison
                SET
                    FormExists='".$this->FormExists."'
				";
		if($framesDetected) {
			$sql .= "
					,AnalysComment='Frames detected'
					,AnalysCommentDate=NOW()
				";
		}
		$sql .= "
                WHERE
                    ID=".$this->ID." ;
                ";
        $res = mysql_load_balanced_query($sql);
        if($res===false) { return("ERREUR MYSQL: ".mysql_error()); }
        return(true);
    }

    /*
     * Crée un nouvel objet
     */
    public function createNewFCL($lien,$socid,$formExists,$framesDetected) {
        $this->UrlFormulaire = $lien;
        $this->IDSociete = $socid;
        $this->FormExists = $formExists;
        //Requete d'insertion
        $sql = "
                INSERT INTO FormulaireClientLiaison
                    (
                        IDSociete,
                        UrlFormulaire,
                        NomFormulaire,
                        LangueFormulaire,
                        FormExists
			";
		if($framesDetected) {
			$sql .= "
						,AnalysComment
						,AnalysCommentDate
			";
		}
		$sql .= "
                    )
                    VALUES
                    (
                        ".$this->IDSociete.",
                        '".addslashes($this->UrlFormulaire)."',
                        '',
                        '',
                        '".$this->FormExists."'
			";
		if($framesDetected) {
			$sql .= "
						,'Frames detected'
						,NOW()
			";
		}
		$sql .= "
                    )";

        //Reccupération de l'ID généré
        $sqlLastInsertID = "SELECT LAST_INSERT_ID() AS ID;";

        $resultTab = mysql_onlast_balanced_query(array($sql, $sqlLastInsertID));
        if($resultTab[0]===false || $resultTab[1]===false) { return("ERREUR MYSQL: ".mysql_error()); }
        $row = mysql_fetch_assoc($resultTab[1]);
        $this->ID=$row["ID"];

        return(true);

    }

    /*
     * Signale que le formulaire est en erreur
     * @param $idForm int id du formulaire, s'il n'est pas fourni on prend celui de l'objet courant
     * @return true on success, string error message on failure
     */
    public function formulaireEnErreur($idForm=false) {
    	if($idForm===false) {
    		$idForm = $this->ID;
    	} else {
    		$this->ID=$idForm;
    	}

        $sql = "
                    UPDATE
                        ".$GLOBALS["SITE_ID"].".FormulaireClientLiaison
                    SET
                        FormError='1'
                    WHERE
                        ID=".$idForm." ;
                ";
        $res = mysql_load_balanced_query($sql);
        if($res===false) { return("ERREUR MYSQL: ".mysql_error()); }
        $this->FormError='1';
        return(true);
    }

    /*
     * Signale que l'erreur a été corrigée et que le statut du formulaire est maintenant 'normal'
     * @param $idForm int id du formulaire, s'il n'est pas fourni on prend celui de l'objet courant
     * @return true on success, string error message on failure
     */
    public function formulaireErreurAucune($idForm=false) {
        if($idForm===false) {
            $idForm = $this->ID;
        } else {
            $this->ID=$idForm;
        }

        $sql = "
                    UPDATE
                        ".$GLOBALS["SITE_ID"].".FormulaireClientLiaison
                    SET
                        FormError='0'
                    WHERE
                        ID=".$idForm." ;
                ";
        $res = mysql_load_balanced_query($sql);
        if($res===false) { return("ERREUR MYSQL: ".mysql_error()); }
        $this->FormError='0';
        return(true);
    }

    /*
     * Sets a pre-filled form object as active or inactive.
     * FormulaireClientLiaison contains a composition of AssoFormulaireClientType objects. Their life and death depends on the life and death of theur mother object.
     * Due to this, a collection of AssoFormulaireClientType objects belonging to the FormulaireClientLiaison object has to be asked for activation or desactivation.
     * @param $activation '0' or '1'
     * @return true on success, string error message on failure
     */
    public function modifyFormActivation($activation) {
    	$myAFCTColl = new AssoFormulaireClientTypeCollection();
    	return($myAFCTColl->activateOrDesactivate($this->ID,$activation));
    }

}



?>
