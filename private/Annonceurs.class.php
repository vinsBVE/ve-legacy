<?php
/**
 * @addtotheme Architecture métier
 * This class allows manipulation of annoncers. Totally based on `Annonceurs` table.
 *
 * Un premier pas vers les bonnes pratiques de programmation...
 * Une classe métier peut se charger et s'enregistrer de la base de données. L'objet doit être autant que possible complet,
 * c'est-à-dire que tous ses membres sont renseignés. Même si on n'a pas besoin de manipuler tous les membres.
 *
 * On a une table Annonceurs dans la base de données, il faut une classe Annonceurs. Point barre.
 *
 */
class Annonceurs {

	private $ZZTS;
	/*
	 * L'ID de l'annonceur. Correspond exactement à l'ID de la société dans la table Societe
	 */
	private $RefFiche;

	private $AssoFamille;
	private $date4;
	private $PublicationWeb;
	private $ListeZoneGeo;
	private $CoeficientImportance;
	private $SocPrioritaire;
	private $NomSociete;
	private $StatuCom;
	private $AssoComFr;
	private $AssoComFidelisateur;
	private $StatuTech;
	private $AssoTech;
	private $AssoStag;
	private $Marques;
	private $ApGroupe;
	private $FabriRevend;
	private $PotentielGeo;
	private $SiteWeb;

	private $SiteWebEn;
	private $SiteWebDe;
	private $SiteWebFr;
	private $SiteWebEs;
	private $SiteWebIt;

	private $ContactActif4;
	private $MrMme4;
	private $Prenom4;
	private $Nom4;
	private $SePrononce;
	private $ConfirResCom;
	private $Fontion4;
	private $Email;
	private $MailTxtHtm;
	private $exlureMailingMail;
	private $adresse1;
	private $adresse2;
	private $adresse3;

	private $CP;
	private $Ville;
	private $RefPaysMM;
	private $Language;
	private $Telephone4;
	private $Telephone4Ext;
	private $TelPortable;
	private $DateDerTel;
	private $LigneDir4;
	private $Fax4;
	private $TelephoneStandard;
	private $EmailGeneral;
	private $RefAgenceCom;
	private $Remarque4;
	private $abandoncomOK;
	private $PWD;

	private $TexteFax;
	private $DateProchainDegrade;
	private $ContactActif5;
	private $MrMme5;
	private $Prenom5;
	private $Nom5;
	private $Fontion5;
	private $Telephone5;
	private $Telephone5Ext;
	private $LigneDir5;
	private $TelPortable5;
	private $Email5;

	private $ContactActif6;
	private $MrMme6;
	private $Prenom6;
	private $Nom6;
	private $Fontion6;
	private $Telephone6;
	private $Telephone6Ext;
	private $LigneDir6;
	private $TelPortable6;
	private $Email6;

	private $ContactPresseMrMme;
	private $ContactPressePrenom;
	private $ContactPresseNom;
	private $ContactPresseEmail;
	private $ContactPresseMailTxtHtm;
	private $ContactPresseLanguage;
	private $ContactPresseTelephone;
	private $ContactPresseMAJ;
	private $ContactTechniqueMrMme;
	private $ContactTechniquePrenom;
	private $ContactTechniqueNom;
	private $ContactTechniqueEmail;
	private $ContactTechniqueMAJ;
	private $ContactPrincipalReroutMrMme;
	private $ContactPrincipalReroutPrenom;
	private $ContactPrincipalReroutNom;
	private $ContactPrincipalReroutEmail;
	private $ContactPrincipalReroutMailTxtHtm;
	private $ContactPrincipalReroutLanguage;
	private $ContactPrincipalReroutMAJ;
	private $ContactPrincipalReroutTelephone;
	private $ContactPrincipalReroutRefPaysTel;
	private $ContactPrincipalReroutMailNBDem;
	private $ContactPrincipalReroutCopie;

	private $CptSoc;
	private $CptWeb;
	private $CptNom;
	private $CptMail;
	private $CptAssoProba;
	private $CptGroup;
	private $CptDivision;
	private $CptAsso;
	private $CptFact;

	private $NbDeDemande;
	private $NbVisiteurIdentifie;
	private $NbVisiteurIdentifStand;
	private $NbVisiteurIdentifClickThrough;
	private $NbVisiteurIdentifDemandes;
	private $NbVisibiliteGlobale;
	private $NbDeProd;
	private $NbDeWeb;
	private $NbDePresse;
	private $NbDeVideo;

	private $PresseDerniereModif;
	private $NbDeIDP;
	private $NbDeIDPTxt;
	private $IDPDerniereModif;
	private $NbDeRerout;
	private $NbDeSalon;
	private $Cat;
	private $SubCat;
	private $CatDef;
	private $SubCatDef;
	private $KWSok;
	private $DateDemande;
	private $DateVisite;
	private $DateWeb;
	private $NbDePDF;
	/**
	 * Aditionnal field
	 * This field is not in table Annonceur, but in table Country We need because TZ is not the true timeZone.
	 */
	private $TimeZone;
	/**
	 * Aditionnal field
	 * This field is not in table Annonceur, but in table Country We need for phone number
	 */
	private $IndicatifTel;
	private $TZ;

	private $StatuPDF;
	private $DateDerModifPDF;
	private $FacturePapier;
	private $NumTVA;
	private $CatDefSite;
	private $RemarqueCom;
	private $DateDerMAJduStand;
	private $DateInfoSocieteMAJ;
	private $DerniereMAJContenu;
	private $PR;
	private $LastPRUpdate;
	private $FA;
	private $DateFAVisiteur;
	private $nbDeDemTel;
	private $nbContactWithTel;

	private $ServiceImpossibleIDPLien;
	private $ServiceImpossibleIDPTexte;
	private $ServiceImpossiblePDF;
	private $ServiceImpossibleGima;
	private $ServiceImpossibleVideo;
	private $ServiceImpossibleContactUs;
	private $ServiceImpossibleOuAcheter;

	private $PagePartExpoActif;
	private $PagePartExpoValide;

	private $PagePartExpoUrlEn;
	private $PagePartExpoUrlDe;
	private $PagePartExpoUrlFr;
	private $PagePartExpoUrlIt;
	private $PagePartExpoUrlEs;

	private $PagePartExpoUrlEn2;
	private $PagePartExpoUrlFr2;
	private $PagePartExpoUrlDe2;
	private $PagePartExpoUrlEs2;
	private $PagePartExpoUrlIt2;

	private $PagePartExpoPrEn;
	private $PagePartExpoPrDe;
	private $PagePartExpoPrFr;
	private $PagePartExpoPrEs;
	private $PagePartExpoPrIt;

	private $PagePartExpoRemarque;

	private $TutoieVousvoie;
	private $NbGrandePhoto;
	private $Source;
	private $dossier;
	private $division;
	private $URLSalon;
	private $DateURLSalon;
	private $URLNews;
	private $DateURLNews;

    private $StatutsDappel;
	private $ContactRetrievalNote;
	private $resubscribeFailureReason = "";

	private $Remark;
	private $OldContactDetail;
	private $RappelActivatedDate;
	private $Outsourcer;

	private $MAJ2010;

    /*
     * Accesseurs membres privés
     */
    public function getRefFiche() {
    	return($this->RefFiche);
    }
	public function getNomSociete() {
		return($this->NomSociete);
	}
    public function getSiteWeb() {
    	return($this->SiteWeb);
    }
    public function getMrMme4() {
    	return($this->MrMme4);
    }
    public function getPrenom4() {
    	return($this->Prenom4);
    }
    public function getNom4() {
    	return($this->Nom4);
    }
    public function getFontion4() {
    	return($this->Fontion4);
    }
    public function getConfirResCom() {
    	return($this->ConfirResCom);
    }
    public function getEmail() {
    	return($this->Email);
    }
    public function getTelephone4() {
    	return($this->Telephone4);
    }
    public function getTelPortable() {
    	return($this->TelPortable);
    }
    public function getTelephoneStandard() {
    	return($this->TelephoneStandard);
    }
    public function getFax4() {
    	return($this->Fax4);
    }
    public function getEmailgeneral() {
    	return($this->EmailGeneral);
    }
    public function getCP() {
    	return($this->CP);
    }
    public function getRefPaysMM() {
    	return($this->RefPaysMM);
    }
	public function getTimeZone() {
		return($this->TimeZone);
	}
	public function getIndicatifTel() {
		return($this->IndicatifTel);
	}
    public function getTZ() {
    	return($this->TZ);
    }
    public function getLanguage() {
    	return($this->Language);
    }
    public function getAssoComFr() {
    	return($this->AssoComFr);
    }
 	public function getAssoTech() {
 		return($this->AssoTech);
 	}
    public function getCatDef() {
    	return($this->CatDef);
    }
    public function getStatutsDappel() {
    	return($this->StatutsDappel);
    }
	public function getRemark() {
		return($this->Remark);
	}
	public function getOldContactDetail() {
		return($this->OldContactDetail);
	}
	public function getRappelActivatedDate() {
		return($this->RappelActivatedDate);
	}
    public function getContactTechniqueEmail() {
    	return($this->ContactTechniqueEmail);
    }
    public function getContactTechniqueMrMme() {
    	return($this->ContactTechniqueMrMme);
    }
    public function getContactTechniquePrenom() {
		return($this->ContactTechniquePrenom);
	}
    public function getContactTechniqueNom() {
    	return($this->ContactTechniqueNom);
    }
    public function getDossier() {
    	return($this->dossier);
    }
    public function getRemarque() {
    	return($this->ContactRetrievalNote);
    }
	public function setRefFiche($val) {
		$this->RefFiche = $val;
	}
	public function setResubscribeFailureReason($val) {
		$this->resubscribeFailureReason = $val;
	}
	public function getUniqueID(){
		return $this->getRefFiche();
	}
	/*
     * Constructeur
     */
    public function __construct() {

    }

    /*
     * Renseigne l'objet avec les données issues d'une ligne de requete SQL sur certaines colonnes
     */
    public function initFromRow($row) {
    	foreach(array_keys($row) as $champ) {
    		$this->{$champ} = $row[$champ];
    	}


    }

    /*
     * Met à jour un champ de l'objet RefFiche dans la table Annonceurs et met à jour la ConfirResCom
     * @param string $field champ à mettre à jour
     * @param string $val valeur à écrire
     * @return true on success, string error message on failure
     *
     * Requete pour faire le ménage dans les dates qui ont été entrées avec l'heure
     * Voir s'il y en a
     * SELECT ConfirResCom FROM `Annonceurs` WHERE TIME(ConfirResCom)<>'00:00:00'
     * Les mettre à jour
     * UPDATE Annonceurs SET ConfirResCom = CONCAT( DATE( ConfirResCom ) , ' 00:00:00' ) WHERE TIME(ConfirResCom)<>'00:00:00'
     */
    public function updateFieldRecupContact($field,$val) {
    	$sql = "
    	           UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
    	           SET ".$field."='".addslashes($val)."' , ConfirResCom=CONCAT( DATE(NOW()) , ' 00:00:00' )
    	           WHERE RefFiche = '".$this->RefFiche."' ;
    	";
    	$res = mysql_load_balanced_query($sql);
    	if($res===false) {
    		return("ERREUR SQL: ".mysql_error());
    	} else {
    		return(true);
    	}
    }

    /*
     * Met à jour un champ de l'objet RefFiche dans la table Annonceurs sans toucher à ConfirResCom
     * @param string $field champ à mettre à jour
     * @param string $val valeur à écrire
     * @return true on success, string error message on failure
     */
    public function updateFieldRecupContactDateUntouched($field,$val) {
        $sql = "
                   UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
                   SET ".$field."='".addslashes($val)."'
                   WHERE RefFiche = '".$this->RefFiche."' ;
        ";
        $res = mysql_load_balanced_query($sql);
        if($res===false) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            return(true);
        }
    }

    /**
     * Mets à jours plusieurs champs de la table Annonceurs à partir d'un tableau associatif (champ => valeur).
     * Retourne true si la ligne a été modifier. Attention retourne false si vous faites un update avec des valeurs
     * identique à celle existante, même si la requête s'est bien passé.
     *
     * @param Array $fields - tableau associatif des champs à mettre à jour
     * @param Boolean $ConfirResCom - spécifie si ConfirmResCom doit être mis à jour où pas
     * @return Boolean
     */
	public function updateFields(array $fields, $ConfirResCom=true) {
		$update = array();
		$thisFields = array_keys(get_object_vars($this));
		foreach($fields as $field => $value) {
			// on vérifie que le champ existe avant de la rajouter à la requête
			if(in_array($field, $thisFields)) {
				if(is_null($value)){
					$update[] = '`'.$field.'`= NULL';
				}
				else{
					$update[] = '`'.$field.'`=\''.addslashes(stripslashes($value)).'\'';
				}
			}
		}
		if($ConfirResCom) {
			$update[] = '`ConfirResCom`=CONCAT(DATE(NOW()) , \' 00:00:00\')';
		}
		$updateQuery = 'UPDATE
								' . Application::getContextBean()->getPrefixDatabaseData() . '.`Annonceurs`
						SET
								'.implode(",\n\t", $update).'
						WHERE
								`RefFiche` = \''.$this->RefFiche.'\';';
		$updateResult = mysql_load_balanced_query($updateQuery);
		return mysql_affected_rows() === 1;
	}
    /**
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
    /**
     * Obtient un annonceur de la table: l'objet renseigne ses membres avec les données dans la base
     * @param $reffiche string id de la société
     * @return true on success, error string on failure
     */
    public function retrieveAnnonceur($reffiche=false) {
        if($reffiche===false) {
        	$reffiche=$this->RefFiche;
        }

        if(!$reffiche) { return("RefFiche non défini"); }
        // On charge un seul objet Annonceurs
    	$sql = "
                SELECT *
                FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
                WHERE RefFiche = '".$reffiche."'

        ";
        $res = mysql_load_balanced_query($sql);
        if($res===false) { return("ERREUR SQL: ".mysql_error()); }
        if(1!=mysql_num_rows($res)) { return("Doublons dans la table Annonceurs");}
        $row = mysql_fetch_array($res);
        // On affecte la ligne à l'objet courant
        $this->initFromRow($row);
        return(true);
    }
    /**
     * The annoncer is going offline, which means that PublicationWeb = 0 in the Annonceurs table, and its StatuCom is set to 'Retiré'
	 * Call setResubscribeFailureReason function first to set the reason of why they're not extending their subscription
	 * $this->resubscribeFailureReason (string, reason for not resubscribing)
     * and $this->RefFiche (int Annonceurs ID) need to be initialised beforehand
     */
    public function goOfflineAndRetire() {
    	$sql = "
                UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
                SET
					PublicationWeb = 0,
					StatuCom = 'Retiré',
					resubscribeFailureReason = '".$this->resubscribeFailureReason."'
                WHERE RefFiche = '".$this->RefFiche."'

        ";
        $res = mysql_load_balanced_query($sql);
        if($res===false) { return("ERREUR SQL: ".mysql_error()); }
        $this->PublicationWeb='0';
        return(true);
    }
    /**
     * An URL Salon or News has been submitted or modified by an outsourcer
     */
     public function updateURLOutsourcer($typeUrl,$val) {
     	switch($typeUrl) {
     		case 'dt_urlsalon':
				$sql = '
				       UPDATE
				           ' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs
				       SET
				           URLSalon = "'.$val.'",
				           DateURLSalon = NOW()
				       WHERE
			               RefFiche = "'.$this->RefFiche.'"

				';
     		break;
     		case 'dt_urlnews':
				$sql = '
				       UPDATE
				           ' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs
				       SET
				           URLNews = "'.$val.'",
				           DateURLNews = NOW()
				       WHERE
			               RefFiche = "'.$this->RefFiche.'"

				';
     		break;
     		default:
     			return("Wrong type");
     		break;
     	}
     	$res = mysql_load_balanced_query($sql);
     	if($res===false) { return("MYSQL error: ".$sql." => ".mysql_error());}
     	return(true);
     }
}
?>
