<?php

require_once (Application::getPathBeginning().'/restricted/SocieteMaisonMere.class.php');
require_once (Application::getPathBeginning().'/restricted/Contact.class.php');
require_once (Application::getPathBeginning().'/restricted/commercial.class.php');
require_once(Application::getPathBeginning().'/restricted/Degrade.func.php');
require_once(Application::getPathBeginning().'/restricted/restricted_auth.fun.php');
/**
 * Classe de gestion des sociétés
 *
 * @author Jean-François JOLY & MA
 * @version 1.0
 * @created 04-mars-2008 11:08:09
 */
class SocieteRestricted{
    /**
     * Identifiant unique d'une société
     */
    protected $ID;
    /**
     * Le nom de la société (de la table Societe)
     */
    protected $Nom;
    /**
     * Mot de passe de la société associé à son ID
     */
    protected $PWD;
    /**
     * Mot de passe de la société associé à son ID avec le MagicPass
     */
    protected $PWD_Magic;
    /**
     * StatutCom de la société (<0 = offline, >0=> online )
     */
    protected $StatutCom = 0;
     /**
     * Le commercial associé à la société
     */
    protected $AssoCom;
    /**
     * Le technicien DI associé à la société
     */
    protected $AssoTech;
    /**
     * Spécifie si le contact par defaut (contact4) est actif ou non (actif = -1, non actif = 0)
     */
    protected $ContactDefautActif;
    /**
     * Spécifie si le premier contact secondaire (contact5) est actif ou non (actif = -1, non actif = 0)
     */
    protected $ContactPrimarySecActif;
    /**
     * Spécifie si le deuxième contact secondaire (contact6) est actif ou non (actif = -1, non actif = 0)
     */
    protected $ContactSecondarySecActif;
    /**
     * Quand l'annonceur est une filiale, c'est l'id de la maison mère( équivalent de
     * AssoFamille de la table Annonceurs)
     */
    protected $IDGroup;
    /**
     * Maison mere de la societe
     */
    protected $societeMaisonMere = false;
    /**
     * Contact principal (de reroutage) de la société
     * @var Contact
     */
    protected $contactPrincipal;
	/**
     * Contact par défaut (contact4) de la société
     * @var Contact
     */
    protected $contactDefaut;
	/**
     * Contact presse de la société
     */
    protected $contactPresse;
	/**
     * Contact technique de la société
     */
    protected $contactTechnique;
	/**
     * Premier contact secondaire (contact5) de la société
     */
    protected $contactPrimarySec;
	/**
     * Contact principal (de reroutage) de la société
     */
    protected $contactSecondarySec;
	/**
	 * Tableau des contacts secondaires (de la table contact) de la société
	 */
	protected $listeContactSecondaire = false;
    /**
     * Le lien vers le site web de la société mis dans <a href>
     */
    protected $Web;
    /**
     * Site web de la société, le lien écrit entre les balises <a>
     */
    protected $WebTag;
    /**
     * Indique si la société est la maison mère -1 = true 0 = false
     */
    protected $MM = 0;
    /**
     * Code Postal de la société
     */
    protected $CP;
    /**
     * L'id du pays de la maison mère
     */
    protected $RefPaysMM = null;
    /**
     * l'url du site du client
     */
    protected $SiteWeb;
	/**
	 * Coefficient d'importance de la société synchronisée avec le champ CoeficientImportance de Annonceurs
	 */
	protected $Coef = 25;
    /**
     * Enter description here...
     */
	protected $DateClient;
	/**
	 * Dernière modif sur une société
	 */
	protected $Derniere_Modif;
	/**
	 * La date de la dernière fois qu'il y a eu une modif sur les
	 * produits(/pdfs/commpresse ?) de la société
	 */
	protected $DerniereMAJContenu;
	/**
	 * Est ce que cette société est passée par un formulaire d'abonnement (0=> pas FA
	 * 1=> FA)
	 */
	protected $FA = 0;
	/**
	 * Est ce que la société veut une facture papier ou non -1 = oui 0 = non
	 */
	protected $FacturePapier = false;
	/**
	 * Nom du groupe auquel appartient la société (null si pas en groupe)
	 */
	protected $Groupe;
	/**
	 * c'est quand on ouvre un IDPLien sur le site pour dire si oui ou non l'annonceur
	 * autorise qu'on mette notre bandeau dans la frame superieure et son site dans la
	 * frame du bas ou si on ouvre juste son site 1 = oui 0= non
	 */
	protected $IDPFrame = 1;
	/**
	 * La liste des zones pour lesquelles la société est abonnée
	 */
	protected $ListeZoneGeo;
	/**
	 * TimeZone pour PHP5 issu de la Table Country, permettant de déterminer l'heure
	 * GMT facilement
	 */
	protected $TimeZone = 0;
	/**
	 * Détermine si on vousvoie ou tutoit le correspondant de la société (utile pour
	 * les demandes entre autres)
	 */
	protected $TutoieVousvoie;
	/**
	 * ça peut être utile le jour ou on ajoute le chinois, le japonnais et
	 * l'hébreu ancien ( ça aurait du être une constante mais const ne marche
	 * que pour les scalaires => array ça marche pas)
	 */
	protected $LISTE_LANGUE=array("Fr","En","It","Es","De");
	/**
	 * Permet de savoir si on a vérifié le password ou pas
	 */
	protected $verifPass=false;
	/**
	 * Est ce qu'on est en mode commercial ou pas
	 */
	protected $isCommercialMode=false;
	/**
	 * On inclus la notion de traduction pour les fonctions retournant un
	 * résultat dans la langue courrante
	 */
	protected $languetrad="En";
/* ----------------------------------------------------------------
 *  Constructeur et destructeur
 * ----------------------------------------------------------------
 */
	/**
     * Constructeur
     */
	public function __construct(){}

	/**
	 * Destructeur
	 */
	public function __destruct(){
	    unset($this->contactDefaut);
	    unset($this->contactPresse);
	    unset($this->contactPrimarySec);
	    unset($this->contactPrincipal);
	    unset($this->contactSecondarySec);
	    unset($this->contactTechnique);
	    for($i=0;$i<count($this->listeContactSecondaire);$i++){
	        unset($this->listeContactSecondaire[$i]);
	    }
	}

/* ----------------------------------------------------------------
 *  Initialisateurs
 * ----------------------------------------------------------------
 */
	/**
	 * Initialise la société à partir de la base de données
	 *
	 * @param int $id : l'identifiant de la société
	 * @param bool $d : l'identifiant de la société
	 *
	 * @return bool : vrai si l'initialisation a réussi, faux sinon
	 */
	public function initFromBD($id){
		$SITE_ID = Application::getSiteId();
	    $initIsOk = false;
        $this->ID=$id;
        $querypart='';
        foreach($this->LISTE_LANGUE as $lg){
            $querypart.=",c1.C_".$lg."";
        }
        $this->listeContactSecondaire = array();
        $sql_query="SELECT
                        s.ID,
                        s.Nom,
                        s.PWD,
                        s.StatutCom,
                        s.AssoCom,
                        s.AssoTech,
                        s.IDGroup,
                        c1.IndicatifTel,
                        c1.TimeZone
                        $querypart
                    FROM
                        $SITE_ID.Societe s
                        LEFT JOIN common.Country c1 ON c1.ID = s.RefPaysMM
                    WHERE
                        s.ID = '$this->ID'
                   ";
        $sql_result = mysql_load_balanced_query($sql_query);
        $row_first_result = array();
        $row_first_result = mysql_fetch_array($sql_result);
        $sql_query="SELECT
                        a.ContactActif4,
                        a.ContactActif5,
                        a.ContactActif6,
                        a.MrMme4,
                        a.Nom4,
                        a.Prenom4,
                        a.Telephone4,
                        a.Email,
                        a.Language,
                        a.MailTxtHtm,
                        a.exlureMailingMail,
                        a.ContactPrincipalReroutMrMme,
                        a.ContactPrincipalReroutNom,
                        a.ContactPrincipalReroutPrenom,
                        a.ContactPrincipalReroutTelephone,
                        a.ContactPrincipalReroutEmail,
                        a.ContactPrincipalReroutRefPaysTel,
                        a.ContactPrincipalReroutLanguage,
                        a.ContactPrincipalReroutMailTxtHtm,
                        a.ContactPrincipalReroutMailNBDem,
                        a.ContactPrincipalReroutCopie,
                        a.ContactPrincipalReroutMAJ,
                        a.ContactTechniqueMrMme,
                        a.ContactTechniqueNom,
                        a.ContactTechniquePrenom,
                        a.ContactTechniqueEmail,
                        a.ContactPresseMrMme,
                        a.ContactPresseNom,
                        a.ContactPressePrenom,
                        a.ContactPresseTelephone,
                        a.ContactPresseEmail,
                        a.ContactPresseLanguage,
                        a.ContactPresseMailTxtHtm,
                        a.MrMme5,
                        a.Nom5,
                        a.Prenom5,
                        a.Telephone5,
                        a.Email5,
                        a.MrMme6,
                        a.Nom6,
                        a.Prenom6,
                        a.Telephone6,
                        a.Email6,
                        c2.IndicatifTel as ContactPrincipalReroutIndicatif,
                        c2.TimeZone as ContactPrincipalReroutTimeZone
                    FROM
                        " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs a
                        LEFT JOIN common.Country c2 ON c2.ID = a.ContactPrincipalReroutRefPaysTel
                    WHERE
                        a.RefFiche = '$this->ID'
                   ";
        $sql_result = mysql_load_balanced_query($sql_query);
        $row_second_result = array();
        $row_second_result = mysql_fetch_array($sql_result);
        $row_result = @array_merge($row_first_result,$row_second_result);
		$this->Nom = stripslashes($row_result['Nom']);
		$this->PWD = $row_result['PWD'];
		$this->PWD_Magic = makeW2aiSoc($this->PWD);
		$this->StatutCom = $row_result['StatutCom'];
		$this->AssoCom = $row_result['AssoCom'];
		$this->AssoTech = $row_result['AssoTech'];
		$this->ContactDefautActif = ($row_result['ContactActif4'] == -1) ? true : false;
		$this->ContactPrimarySecActif = ($row_result['ContactActif5'] == -1) ? true : false;
		$this->ContactSecondarySecActif = ($row_result['ContactActif6'] == -1) ? true : false;
		$this->IDGroup = $row_result['IDGroup'];
		$row_result['exlureMailingMail'] = ($row_result['exlureMailingMail'] == 0) ? false : true;
		//Création du contactPrincipal
		$arrayContact = array();
            $arrayContact["MrMme"] = $row_result['ContactPrincipalReroutMrMme'];
            $arrayContact["Nom"] = $row_result['ContactPrincipalReroutNom'];
            $arrayContact["Prenom"] = $row_result['ContactPrincipalReroutPrenom'];
            $arrayContact["Telephone"] = $row_result['ContactPrincipalReroutTelephone'];
            $arrayContact["Email"] = $row_result['ContactPrincipalReroutEmail'];
            $arrayContact["Localisation"] = $row_result['ContactPrincipalReroutRefPaysTel'];
            $arrayContact["Langue"] = $row_result['ContactPrincipalReroutLanguage'];
            $arrayContact["IndicatifTel"] = $row_result['ContactPrincipalReroutIndicatif'];
            $arrayContact["TimeZone"] = $row_result['ContactPrincipalReroutTimeZone'];
            $arrayContact["FormatMail"] = $row_result['ContactPrincipalReroutMailTxtHtm'];
            $arrayContact["NBDemande"] = $row_result['ContactPrincipalReroutMailNBDem'];
            $arrayContact["DateLastUpdate"] = $row_result['ContactPrincipalReroutMAJ'];
            $arrayContact["RefSociete"] = $this->ID;
            $arrayContact["ReroutCopie"] = $row_result['ContactPrincipalReroutCopie'];
            $this->contactPrincipal = new Contact($arrayContact,'Principal');

            //Création du contact par défaut (contact4)
            $arrayContact = array();
            $arrayContact["MrMme"] = $row_result['MrMme4'];
            $arrayContact["Nom"] = $row_result['Nom4'];
            $arrayContact["Prenom"] = $row_result['Prenom4'];
            $arrayContact["Telephone"] = $row_result['Telephone4'];
            $arrayContact["Email"] = $row_result['Email'];
            //$arrayContact["Localisation"] = $row_result['ContactPrincipalReroutRefPaysTel'];
            $arrayContact["Langue"] = $row_result['Language'];
            $arrayContact["IndicatifTel"] = $row_result['IndicatifTel'];
            $arrayContact["TimeZone"] = $row_result['TimeZone'];
            $arrayContact["FormatMail"] = $row_result['MailTxtHtm'];
            //$arrayContact["NBDemande"] = $row_result['ContactPrincipalReroutMailNBDem'];
            $arrayContact["RefSociete"] = $this->ID;
            $this->contactDefaut = new Contact($arrayContact,'Defaut');
            $this->contactDefaut->setExcluMailing($row_result['exlureMailingMail']);
            //Téléphone portable du contact principal $row_result['TelPortable'];
            //Fax du contact principal $row_result['Fax4'];

            //Création du contact technique
            $arrayContact = array();
            $arrayContact["MrMme"] = $row_result['ContactTechniqueMrMme'];
            $arrayContact["Nom"] = $row_result['ContactTechniqueNom'];
            $arrayContact["Prenom"] = $row_result['ContactTechniquePrenom'];
            //$arrayContact["Telephone"] = $row_result['Telephone4'];
            $arrayContact["Email"] = $row_result['ContactTechniqueEmail'];
            //$arrayContact["Localisation"] = $row_result['ContactPrincipalReroutRefPaysTel'];
            $arrayContact["Langue"] = $row_result['Language'];
            $arrayContact["IndicatifTel"] = $row_result['IndicatifTel'];
            $arrayContact["TimeZone"] = $row_result['TimeZone'];
            $arrayContact["FormatMail"] = $row_result['MailTxtHtm'];
            //$arrayContact["NBDemande"] = $row_result['ContactPrincipalReroutMailNBDem'];
            $arrayContact["RefSociete"] = $this->ID;
            $this->contactTechnique = new Contact($arrayContact,'Technique');

            //Création du contact presse
            $arrayContact = array();
            $arrayContact["MrMme"] = $row_result['ContactPresseMrMme'];
            $arrayContact["Nom"] = $row_result['ContactPresseNom'];
            $arrayContact["Prenom"] = $row_result['ContactPressePrenom'];
            $arrayContact["Telephone"] = $row_result['ContactPresseTelephone'];
            $arrayContact["Email"] = $row_result['ContactPresseEmail'];
            //$arrayContact["Localisation"] = $row_result['ContactPrincipalReroutRefPaysTel'];
            $arrayContact["Langue"] = $row_result['ContactPresseLanguage'];
            $arrayContact["IndicatifTel"] = $row_result['IndicatifTel'];
            $arrayContact["TimeZone"] = $row_result['TimeZone'];
            $arrayContact["FormatMail"] = $row_result['ContactPresseMailTxtHtm'];
            //$arrayContact["NBDemande"] = $row_result['ContactPrincipalReroutMailNBDem'];
            $arrayContact["RefSociete"] = $this->ID;
            $this->contactPresse = new Contact($arrayContact,'Presse');
            $this->contactPresse->setExcluMailing($row_result['exlureMailingMail']);

            //Création du premier contact secondaire (contact5)
            $arrayContact = array();
            $arrayContact["MrMme"] = $row_result['MrMme5'];
            $arrayContact["Nom"] = $row_result['Nom5'];
            $arrayContact["Prenom"] = $row_result['Prenom5'];
            $arrayContact["Telephone"] = $row_result['Telephone5'];
            $arrayContact["Email"] = $row_result['Email5'];
            //$arrayContact["Localisation"] = $row_result['ContactPrincipalReroutRefPaysTel'];
            $arrayContact["Langue"] = $row_result['Language'];
            $arrayContact["IndicatifTel"] = $row_result['IndicatifTel'];
            $arrayContact["TimeZone"] = $row_result['TimeZone'];
            $arrayContact["FormatMail"] = $row_result['MailTxtHtm'];
            //$arrayContact["NBDemande"] = $row_result['ContactPrincipalReroutMailNBDem'];
            $arrayContact["RefSociete"] = $this->ID;
            //$row_result['TelPortable5'];
            $this->contactPrimarySec = new Contact($arrayContact,'PrimarySec');
            $excluMailing = ($row_result['exlureMailingMail'] == 0) ? false : true;
            $this->contactPrimarySec->setExcluMailing($excluMailing);

		//Création du deuxième contact secondaire (contact6)
		$arrayContact = array();
		$arrayContact["MrMme"] = $row_result['MrMme6'];
		$arrayContact["Nom"] = $row_result['Nom6'];
		$arrayContact["Prenom"] = $row_result['Prenom6'];
		$arrayContact["Telephone"] = $row_result['Telephone6'];
		$arrayContact["Email"] = $row_result['Email6'];
		$arrayContact["Langue"] = $row_result['Language'];
		$arrayContact["IndicatifTel"] = $row_result['IndicatifTel'];
		$arrayContact["TimeZone"] = $row_result['TimeZone'];
		$arrayContact["FormatMail"] = $row_result['MailTxtHtm'];
		$arrayContact["RefSociete"] = $this->ID;
		$this->contactSecondarySec = new Contact($arrayContact,'SecondarySec');
		$excluMailing = ($row_result['exlureMailingMail'] == 0) ? false : true;
		$this->contactSecondarySec->setExcluMailing($excluMailing);
		$initIsOk = true;
        return $initIsOk;
	}

	/**
	 * Initialise la société à partir du tableau passé en paramètre
	 *
	 * @param array $arraySociete : les infos de la société
	 */
	public function initFromArray(array $arraySociete){
	    if(isset($arraySociete['ID'])){
            $this->ID = $arraySociete['ID'];
        }
        if(isset($arraySociete['Nom'])){
            $this->Nom = $arraySociete['Nom'];
        }
        if(isset($arraySociete['PWD'])){
            $this->PWD = $arraySociete['PWD'];
        }
	    if(isset($arraySociete['StatutCom'])){
            $this->StatutCom = $arraySociete['StatutCom'];
        }
	    if(isset($arraySociete['AssoCom'])){
            $this->AssoCom = $arraySociete['AssoCom'];
        }
	    if(isset($arraySociete['AssoTech'])){
            $this->AssoTech = $arraySociete['AssoTech'];
        }
	    if(isset($arraySociete['ContactDefautActif'])){
            if(is_bool($arraySociete['ContactDefautActif'])) $this->ContactDefautActif = $arraySociete['ContactDefautActif'];
            else $this->ContactDefautActif = ($arraySociete['ContactDefautActif'] == 0) ? false : true;
        }
	    if(isset($arraySociete['ContactPrimarySecActif'])){
	        if(is_bool($arraySociete['ContactPrimarySecActif'])) $this->ContactPrimarySecActif = $arraySociete['ContactPrimarySecActif'];
            else $this->ContactPrimarySecActif = ($arraySociete['ContactPrimarySecActif'] == 0) ? false : true;
        }
        if(isset($arraySociete['ContactSecondarySecActif'])){
            if(is_bool($arraySociete['ContactSecondarySecActif'])) $this->ContactSecondarySecActif = $arraySociete['ContactSecondarySecActif'];
            else $this->ContactSecondarySecActif = ($arraySociete['ContactSecondarySecActif'] == 0) ? false : true;
        }
	    if(isset($arraySociete['IDGroup'])){
            $this->IDGroup = $arraySociete['IDGroup'];
        }
	}

    /**
     * Initialise la liste des contacts secondaires de la société
     */
    private function initAllContactFromBD(){
        $initIsOk = false;
		$querypart='';
		foreach($this->LISTE_LANGUE as $lg){
			$querypart.=",cy.`C_".$lg."`";
		}
        $this->listeContactSecondaire = array();
        $sql_query="
                    SELECT
            		    cy.`IndicatifTel`,
                		cy.`TimeZone`
            		    ".$querypart.",
            		    co.`ID` as ID,
            		    co.`RefSociete` as RefSociete,
            		    co.`Email` as Email,
            		    co.`Nom` as Nom,
                		co.`Tel` as Telephone,
                		co.`Modif` as Modif,
                		co.`NBDem` as NBDemande,
                		co.`Langue` as Langue,
                		co.`MailFormat` as FormatMail,
                		co.`Valide` as Valide,
                		co.`RefPaysTel` as Localisation
        		    FROM
        		        Contact co
        		        LEFT JOIN common.Country cy ON cy.ID=co.RefPaysTel
        		    WHERE
        		        RefSociete='".$this->ID."';";
        $sql_result = mysql_load_balanced_query($sql_query);
        if($sql_result){
            while($row_result = mysql_fetch_array($sql_result)){
                $this->listeContactSecondaire[] = new Contact($row_result,'Contact');
            }
            $initIsOk = true;
        }
        return $initIsOk;
    }

    /**
     * Vérifie l'initialisation de la liste des contacts secondaires et la lance le cas échéant.
     */
    protected function initListeContact(){
    	if(!$this->listeContactSecondaire){
    		//Création de la liste des contacts secondaires (table contact)
            $this->initAllContactFromBD();
        }
    }

/* ----------------------------------------------------------------
 *  Les accesseurs
 * ----------------------------------------------------------------
 */
	public function getID(){
		return $this->ID;
	}

	public function getNom(){
		return $this->Nom;
	}

	public function getPWD(){
		return $this->PWD;
	}

	public function getPWDMagic(){
		return $this->PWD_Magic;
	}

	public function getStatutCom(){
		return $this->StatutCom;
	}

	public function getAssoCom(){
	   return $this->AssoCom;
    }

    public function getAssoTech(){
       return $this->AssoTech;
    }

    public function getContactDefautActif(){
       return $this->ContactDefautActif;
    }

    public function getContactPrimarySecActif(){
       return $this->ContactPrimarySecActif;
    }

    public function getContactSecondarySecActif(){
       return $this->ContactSecondarySecActif;
    }

    public function getIDGroup(){
    	return $this->IDGroup;
    }

    /**
     * Retourne le numéro de téléphone (+indicatif) du contact principal (ou par défaut le cas échéant) de la société,
     * faux sinon
     *
     */
    public function getFullTelephone(){
        $telephone = false;
        $telPrincipal = $this->contactPrincipal->getTelephone();
        if(!empty($telPrincipal) || ($telPrincipal != '')){
            $telephone = $this->contactPrincipal->getFullTelephone();
        }
        else{
            $telDefaut = $this->contactDefaut->getTelephone();
            if(!empty($telDefaut) || ($telDefaut != '')){
                $telephone = $this->contactDefaut->getFullTelephone();
            }
        }
        return $telephone;
    }

    /**
     * Retourne le mail du contact principal (ou par défaut le cas échéant) de la société,
     * faux sinon
     *
     */
    public function getMail(){
        $mail = false;
        $mailPrincipal = $this->contactPrincipal->getEmail();
        if(!empty($mailPrincipal) || ($mailPrincipal != '')){
            $mail = $this->contactPrincipal->getEmail();
        }
        else{
            $mailDefaut = $this->contactDefaut->getEmail();
            if(!empty($mailDefaut) || ($mailDefaut != '')){
                $mail = $this->contactDefaut->getEmail();
            }
        }
        return $mail;
    }

    /**
     * Retourne le logo de la société ()
     */
    public function getUrlLogo(){
        global $SITE_ID,$l;
        $urlLogo = 'https://'.make_url_site($l,'img')."/images_".$SITE_ID."/logo-p/L".$this->ID.".gif";
        return $urlLogo;
    }

/* ----------------------------------------------------------------
 *  Les modificateurs
 * ----------------------------------------------------------------
 */
	public function setID($id){
	   $this->ID = $id;
	}

	public function setNom($nom){
		$this->Nom = $nom;
	}

	public function setPWD($pwd){
		$this->PWD = $pwd;
	}

    public function setStatutCom($statutcom){
        $this->StatutCom = $statutcom;
    }

    public function setContactDefautActif($bool){
       $this->ContactDefautActif = $bool;
    }

    public function setContactPrimarySec($bool){
       $this->ContactPrimarySecActif = $bool;
    }

    public function setContactSecondarySecActif($bool){
       $this->ContactSecondarySecActif = $bool;
    }

    public function setIDGroup($idgroup){
    	$this->IDGroup = $idgroup;
    }

    /**
     * Accesseurs "simple" aux contacts de la société
     */

    /**
     * Retourne le contact principal
     */
    public function getContactPrincipal(){
        return $this->contactPrincipal;
    }

    /**
     * Retourne le contact par défaut
     * @return Contact
     */
    public function getContactDefaut(){
        return $this->contactDefaut;
    }

    /**
     * Retourne le contact presse
     */
    public function getContactPresse(){
        return $this->contactPresse;
    }

    /**
     * Retourne le contact technique
     */
    public function getContactTechnique(){
        return $this->contactTechnique;
    }

    /**
     * Retourne le premier contact secondaire (contact5)
     *
     * @return Contact
     */
    public function getContactPrimarySec(){
        return $this->contactPrimarySec;
    }

    /**
     * Retourne le deuxième contact secondaire (contact6)
     *
     * @return Contact
     */
    public function getContactSecondarySec(){
        return $this->contactSecondarySec;
    }

    /**
     * Retourne tous les contacts secondaires de la société
     *
     * @return array of Contact
     */
    public function getAllContact(){
        $this->initListeContact();
        return $this->listeContactSecondaire;
    }


    /**
     * Fonctions de gestion des contacts "à la FSProperty.php"
     */

	/**
	 * Retourne le contact principal de la société.
	 * C'est a lui qu'on envoie les demandes qui viennent d'une zone pour laquelle il n'y a pas
	 * de contact spécifique dans la table Contact.
	 *
	 * Concretement, retourne un contact "batard" qui peu être soit le contactPrincipal
	 * soit un mix du contactPrincipal et du contactDefaut
	 *
	 * <strong>Attention:</strong> Le numéro de téléphone est toujours spécifique pour ce contact,
	 * on ne prend jamais le téléphone par défaut.
	 *
	 * <strong>Attention :</strong> chez VE le contact par defaut (qu'on retourne si il n'y en a pas d'autre)
	 * est souvent appellé contact principal
	 * alors que le contact principal de reroutage est lui nommé chez VE contact par defaut
	 * Cf tickets 1801 et 1786
	 *
	 * @return Contact
	 */
	public function getContactPrincipalRerouting(){
	    $nom = $this->contactPrincipal->getNom();
	    $email = $this->contactPrincipal->getEmail();
	    //if((empty($nom) || is_null($nom) || $nom='NULL') && (empty($email) || is_null($email) || $email ='NULL')){
	    if(empty($nom) && empty($email)){
            $contact = clone $this->contactDefaut;
	        $contact->setTelephone($this->contactPrincipal->getTelephone());
	        $contact->setIndicatifTel($this->contactPrincipal->getIndicatifTel());
	        $contact->setLocalisation($this->contactPrincipal->getLocalisation());
	        $contact->setTimeZone($this->contactPrincipal->getTimeZone());
	        $contact->setReroutCopie($this->contactPrincipal->getReroutCopie());
	    }
	    else{
	        $contact = clone $this->contactPrincipal;
	        $contact->setExcluMailing($this->contactDefaut->getExcluMailing());
	    }
	    return $contact;
	}

    /**
     * Met à jour le contact principal de reroutage en vérifiant les données dans la table Annonceurs
     * @param Contact $specificInfo Informations spécifique (tel et zone)
     * @return bool
     */
	public function updateContactPrincipalRerouting(Contact $data){
		$this->contactPrincipal=$data;
        //Si le contact par défaut est différent du contact principal
        if ($this->contactPrincipalIsNotContactDefaut()){
            $contactPrincipalNull = false;
        }
        else{
            $contactPrincipalNull = true;
        }
        return $contactPrincipalNull;
	}
	/**
	 * Retourne vrai si le contact est différent du contact par défaut (même infos communes), faux sinon
	 * @return bool
	 */
	public function contactPrincipalIsNotContactDefaut(){
	    $bool = false;
        //On compare les infos communes (sauf MrMme)
	    if($this->contactPrincipal->getNom() != $this->contactDefaut->getNom()) $bool = true;
	    if($this->contactPrincipal->getPrenom() != $this->contactDefaut->getPrenom()) $bool = true;
	    if($this->contactPrincipal->getEmail() != $this->contactDefaut->getEmail()) $bool = true;
	    if($this->contactPrincipal->getFormatMail() != $this->contactDefaut->getFormatMail()) $bool = true;
	    if($this->contactPrincipal->getLangue() != $this->contactDefaut->getLangue()) $bool = true;
	    return $bool;
	}
	/**
	 * Retourne un contact "batard" qui peut être soit le contact Presse
	 * soit un mix du contact presse et du contact par défaut
	 * @return Contact
	 */
	public function getContactPresseDefaut(){
	    $nom = $this->contactPresse->getNom();
	    $email = $this->contactPresse->getEmail();
	    //if((empty($nom) || is_null($nom) || $nom='NULL') && (empty($email) || is_null($email) || $email ='NULL')){
	    if(empty($nom) && empty($email)){
            $contact = clone $this->contactDefaut;
	    }
	    else{
	        $contact = clone $this->contactPresse;
	    }
	    return $contact;
	}
	/**
     * Retourne vrai si la société est dégradée, faux sinon
     * @return bool
	 * @author Jean-François JOLY
     */
	public function isDegrade(){
		return !Permissions::getPermission('CAN_UPDATE_BACK_OFFICE', $this->StatutCom);
	}
	/**
	 * Permet de vérifier la validité du password et de setupper si on est en
	 * droit commercial
	 * @return boolean vrai si password valid, false autrement
	 * @author Jean-François JOLY
	 */
	public function verifPassword($pass){
	    $valid = false;
	    if(!empty($this->PWD) && ($this->PWD != '') && !empty($pass) && ($pass != '')){
	        if($pass==$this->PWD){
			    $this->verifPass=true;
			    $valid = true;
    		}
    		elseif($pass==$this->PWD_Magic){
    			$this->verifPass=true;
    			$this->isCommercialMode=true;
    			$valid = true;
    		}
	    }
		return $valid;
	}
	/**
	 * Dit si on est en mode commercial ou pas
	 * @return boolean true si pass magique, false autrement
	 * @author Jean-François JOLY
	 */
	public function getIsCommercialMode(){
		return $this->isCommercialMode;
	}
	/**
	 * Accesseur à la langue d'affichage
	 * @return string la langue d'affichage
	 * @author Jean-François JOLY
	 */
	public function getLangueTrad(){
		return $this->languetrad;
	}
	/**
	 * Permet de localiser l'affichage dans la langue désirée
	 * @param string $languetrad la langue dans laquelle on veut l'affichage
	 * @author Jean-François JOLY
	 */
	public function setLangueTrad($languetrad){
		$this->languetrad=$languetrad;
	}
	/**
     * Retourne le contact qui s'occupe de la zone passée en paramètre.
     * Plusieurs possiblités : on trouve un contact qui gère exactement cette
     * zone => on retourne celui là sinon on cherche un contact qui s'occupe
     * d'une zone contenant la localisation, sinon on retourne le contact
     * principal de reroutage
     * @param $localisation La localisation pour laquelle on cherche le contact
     * @param boolean $withtel est ce que le contact doit avoir un numéro de
     * téléphone ou pas
     * @return Contact Un objet contact.
	 * @author Jean-François JOLY
	 */
    public function getContactByZone($localisation,$withtel=false){
		$querypart="";
		foreach($this->LISTE_LANGUE as $lg){
			$querypart.=",cy.`C_".$lg."`";
		}
    	$stringCountryList = join(', ', UpCountry($localisation));
    	$queryTrouveContact="
					SELECT
            		    cy.`IndicatifTel`,
                		cy.`TimeZone`
            		    ".$querypart.",
            		    co.`ID` as ID,
            		    co.`RefSociete` as RefSociete,
            		    co.`Email` as Email,
            		    co.`Nom` as Nom,
                		co.`Tel` as Telephone,
                		co.`Modif` as Modif,
                		co.`NBDem` as NBDemande,
                		co.`Langue` as Langue,
                		co.`MailFormat` as FormatMail,
                		co.`Valide` as Valide,
                		co.`RefPaysTel` as Localisation
    				FROM
        		        Contact co
        		        LEFT JOIN common.Country cy ON cy.ID=co.RefPaysTel
        				JOIN AssoContactPays acp ON co.ID = acp.RefContact
						JOIN common.Country as p ON p.ID = acp.RefPays
					WHERE
						co.RefSociete = '" . $this->ID . "' AND
						co.Valide = 1 AND
						p.id IN (" . $stringCountryList . ")
						".($withtel?"AND co.`Tel` IS NOT NULL AND co.`Tel`<>''":"")."
					ORDER BY
						p.Level ASC
    				LIMIT 1;";
        $specificContactResult = mysql_load_balanced_query($queryTrouveContact);
        if ($specificContactResult && mysql_num_rows($specificContactResult) >= 1) {
			// j'ai trouvé un contact, bam c'est le gagnant
			return new Contact(mysql_fetch_array($specificContactResult),'Contact');
        }
        else {
        	// autrement je renvois le contact ou l'hybride selon le cas
			return $this->getContactPrincipalRerouting();
        }
	}
	/**
	 * va calculer l'objet commercial correspondant à la société
	 * @return Commercial l'objet commercial qui s'occupe de la société
	 */
	public function vaChercherCommercial(){
		return new commercial("assocom",$this->AssoCom);
	}
	/**
	 * Fonction concernant la fonctionnalité de demande du numéro de téléphone
	 * @return un objet contact si on en a trouvé un, false autrement
	 */
	public function getContactTel($localisation){
		//On va chercher le bon contact :
		$contactResult=$this->getContactByZone($localisation,true);
		$tel=$contactResult->getTelephone();
		if(empty($tel)){
			return false;
		}
		else{
			return $contactResult;
		}
	}
	/**
	 * Permet de savoir si la société est en statut Essai Définitif
	 * @return boolean true si elle est dans le statut, false autrement
	 */
	public function isEssaiDefinitif(){
		return ( ($this->StatutCom=='14') || ($this->StatutCom=='-14') );
	}
}
?>
