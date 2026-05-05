<?php

include_once(Application::getPathBeginning().'/restricted/abstractIndividu.class.php');

/**
 * L'objectif de cette classe est d'offrir un objet permettant de faire différentes
 * opérations simples concernant un visiteur sans devoir modifier des tonnes de script
 * à chaque fois
 *
 */
class visiteurPrivate extends AbstractIndividu {
	/**
	 * @var date date de dernière demande
	 */
	protected $DateDemande=null;
	/**
	 * @var string(100) Le nom de la société du visiteur
	 */
	protected $Societe=null;
	/**
	 * @var string(255) Le site web de la société du visiteur
	 */
	protected $WebSociete=null;
	/**
	 * @var string(100) Première ligne d'adresse du visiteur
	 */
	protected $adresse1="";
	/**
	 * @var string(100) Deuxième ligne d'adresse du visiteur
	 */
	protected $adresse2="";
	/**
	 * @var string(100) Troisième ligne d'adresse du visiteur
	 */
	protected $adresse3="";
	/**
	 * @var string(10) Le code postal de notre visiteur
	 */
	protected $CP="";
	/**
	 * @var string(100) Ville du visiteur
	 */
	protected $Ville="";
	/**
	 * @var string(100) Pays du visiteur  Ne sert strictement à rien
	 */
	protected $Pays="";
	/**
	 * @var string(20) Numéro de Fax brut sans indicatif
	 */
	protected $Fax=null;
	/**
	 * @var string(100) Email du visiteur
	 */
	protected $Email='';
	/**
	 * @var string(100) Service de l'entreprise du visiteur dans lequel il travaille
	 */
	protected $Service=null;
	/**
	 * @var string(100) Fonction du visiteur au sein de l'entreprise
	 */
	protected $Fonction=null;
	/**
	 * @var string(100) Effectif de l'entreprise du visiteur
	 */
	protected $Effectif=null;
	/**
	 * @var string(100) Activité de l'entreprise du visiteur
	 */
	protected $Activite=null;
	/**
	 * @var string(50) je ne sais pas encore
	 */
	protected $Sondage;
	/**
	 * @var boolean int(tiny) est ce que le visteur est exclu ?
	 */
	protected $Exclusion=false;
	/**
	 * @var string(date) ???
	 */
	protected $DateMailing='2001-01-01';
	/**
	 * @var boolean int(tiny) Donne t'il son autorisation d'être sur la mailing
	 */
	protected $MailingAllow=true;
	/**
	 * @var string(date(timestamp)) Date de mise à jour des infos, automatique lors d'une requète d'update
	 */
	protected $MAJ=null;
	/**
	 * @var string(text) Le dernier devis effectué
	 */
	protected $DernierDevis=null;
	/**
	 * @var string(200) ???
	 */
	protected $Cle=null;

	/**
	 * @var string(date(timestamp)) La première visite faites par notre ami visiteur
	 */
	protected $DatePremiereVisite='0000-00-00 00:00:00';
	/**
	 * @var string(1) Le status de crédibilité du visiteur
	 * Par défaut c'est v => visiteur ok ?
	 * Si 0 => ?? semble être majoritaire
	 * Si 1 => Visiteur pas valide
	 */
	protected $status=null;
	/**
	 * @var string(tinytext ?) => raison du status, en particulier
	 */
	protected $PrecisionStatus=null;
	/**
	 * Objet ListeDeDemandes correspondant à la liste des demandes effectuées
	 * par le visiteur, initialisé par la méthode calculListeDeDemandes
	 */
	protected $listeDeDemandes=null;
	/**
	 * Idéalement, modifié par la fonction isValidForInitVisiteur, pour ne pas
	 * se refaire des tonnes de tests à chaque fois.
	 */
	protected $validUser=true;
	public $m_Demande;

        /**
         * Ip.
         */
	protected $ip;

        /**
         * User agent.
         */
	protected $userAgent;

    /**
     * Détermine si c'est un interne ou pas.
     *
     * @var boolean
     */
    protected $isInternalVisitor;

/* ----------------------------------------------------------------
 * Constructeur & destructeur
 * ----------------------------------------------------------------
 */
	/**
	 * Constructeur de l'objet Visiteur
	 * Par commodité, le constructeur de l'objet Visiteur utilise un
	 * tableau contenant les différentes valeurs permettant de
	 * déterminer les attributs du visiteur (typiquement, le résultat
	 * d'une requète). Les indexs déterminants les attributs correspondent aux
	 * noms dans la table Visiteur
	 * @param array $data les informations sur notre contact
	 */
	public function __construct(array $data){
		parent::__construct($data);
		if(isset($data["DateDemande"])){
			$this->DateDemande=$data["DateDemande"];
		}
                if(isset($data["Societe"])){
			$this->Societe=$data["Societe"];
		}
		if(isset($data["WebSociete"])){
			$this->WebSociete=$data["WebSociete"];
		}
		if(isset($data["adresse1"])){
			$this->adresse1=$data["adresse1"];
		}
		if(isset($data["adresse2"])){
			$this->adresse2=$data["adresse2"];
		}
		if(isset($data["adresse3"])){
			$this->adresse3=$data["adresse3"];
		}
		if(isset($data["CP"])){
			$this->CP=$data["CP"];
		}
		if(isset($data["Ville"])){
			$this->Ville=$data["Ville"];
		}
		if(isset($data["Pays"])){
			$this->Pays=$data["Pays"];
		}
		if(isset($data["Fax"])){
			$this->Fax=$data["Fax"];
		}
		if(isset($data["Email"])){
			$this->Email=$data["Email"];
		}
		if(isset($data["Service"])){
			$this->Service=$data["Service"];
		}
        if(isset($data["Activite"])){
			$this->Activite=$data["Activite"];
		}
		if(isset($data["Fonction"])){
			$this->Fonction=$data["Fonction"];
		}
		if(isset($data["Effectif"])){
			$this->Effectif=$data["Effectif"];
		}
		if(isset($data["Sondage"])){
			$this->Sondage=$data["Sondage"];
		}
		if(isset($data["Exclusion"])){
			$this->Exclusion=$data["Exclusion"];
		}
		if(isset($data["DateMailing"])){
			$this->DateMailing=$data["DateMailing"];
		}
		if(isset($data["MailingAllow"])){
			$this->MailingAllow=$data["MailingAllow"];
		}
		if(isset($data["MAJ"])){
			$this->MAJ=$data["MAJ"];
		}
		if(isset($data["DernierDevis"])){
			$this->DernierDevis=$data["DernierDevis"];
		}
		if(isset($data["Cle"])){
			$this->Cle=$data["Cle"];
		}
		if(isset($data['VisInfIp'])) {
			if(preg_match('/^[0-9]{1,3}(\.[0-9]{1,3}){3}$/', $data['VisInfIp'])) {
				$this->ip = $data['VisInfIp'];
			}
			else {
				$this->ip = long2ip($data['VisInfIp']);
			}
		}
		if(isset($data['VisInfUserAgent'])) {
			$this->userAgent = $data['VisInfUserAgent'];
		}
		if(isset($data["DatePremiereVisite"])){
			$this->DatePremiereVisite=$data["DatePremiereVisite"];
		}
		if(isset($data["status"])){
			$this->status=$data["status"];
		}
		if(isset($data["PrecisionStatus"])){
			$this->PrecisionStatus=$data["PrecisionStatus"];
		}
        if(isset($data["isInternalVisitor"])){
			$this->isInternalVisitor= (boolean)$data["isInternalVisitor"];
		}

		$this->initArrayPays($data);
    }
	/**
	 * Destructeur de l'objet, on détruit tous les attributs. Pas de traitements
	 * particuliers pour l'instant
	 */
    public function __destruct(){
    	parent::__destruct();
    	unset($this->Activite);
    	unset($this->adresse1);
    	unset($this->adresse2);
    	unset($this->adresse3);
    	unset($this->Cle);
    	unset($this->CP);
    	unset($this->DateDemande);
    	unset($this->DateMailing);
    	unset($this->DatePremiereVisite);
    	unset($this->DernierDevis);
    	unset($this->Effectif);
    	unset($this->Exclusion);
    	unset($this->Fax);
    	unset($this->Email);
    	unset($this->Fonction);
    	unset($this->listeDeDemande);
        unset($this->ip);
        unset($this->userAgent);
    	unset($this->m_Demande);
    	unset($this->MailingAllow);
    	unset($this->MAJ);
    	unset($this->Pays);
    	unset($this->PrecisionStatus);
    	unset($this->Service);
    	unset($this->Sondage);
    	unset($this->status);
    	unset($this->validUser);
    	unset($this->Ville);
    	unset($this->WebSociete);
        unset($this->Societe);
        unset($this->isInternalVisitor);
    }
    /**
     * setup $status
     */
/* ----------------------------------------------------------------
 * Les accesseurs et modificateurs
 * ----------------------------------------------------------------
 */
    public function setStatus($status){
    	$this->status=$status;
    }
    /**
     * Accesseur à $status
     */
    public function getStatus(){
    	return $this->status;
    }
    /**
     * setup $Activite
     */
    public function setActivite($activite){
    	$this->Activite=$activite;
    }
    /**
     * Accesseur à $Activite
     */
    public function getActivite(){
    	return $this->Activite;
    }
    /**
     * setup adresse1
     */
    public function setAdresse1($adresse1){
    	$this->adresse1=$adresse1;
    }
    /**
     * Accesseur à adresse1
     */
    public function getAdresse1(){
    	return $this->adresse1;
    }
    /**
     * setup adresse2
     */
    public function setAdresse2($adresse2){
    	$this->adresse2=$adresse2;
    }
    /**
     * Accesseur à adresse2
     */
    public function getAdresse2(){
    	return $this->adresse2;
    }
    /**
     * setup adresse3
     */
    public function setAdresse3($adresse3){
    	$this->adresse3=$adresse3;
    }
    /**
     * Accesseur à adresse3
     */
    public function getAdresse3(){
    	return $this->adresse3;
    }
    /**
     * setup $Cle
     */
    public function setCle($cle){
    	$this->Cle=$cle;
    }
    /**
     * Accesseur à $Cle
     */
    public function getCle(){
    	return $this->Cle;
    }
    /**
     * setup CP
     */
    public function setCP($cp){
    	$this->CP=$cp;
    }
    /**
     * Accesseur à CP
     */
    public function getCP(){
    	return $this->CP;
    }

    /**
     * setup $DateMailing
     */
    public function setDateMailing($datemailing){
    	$this->DateMailing=$datemailing;
    }
    /**
     * Accesseur à $DateMailing
     */
    public function getDateMailing(){
    	return $this->DateMailing;
    }
    /**
     * setup $DatePremiereVisite
     */
    public function setDatePremiereVisite($datepremierevisite){
    	$this->DatePremiereVisite=$datepremierevisite;
    }
    /**
     * Accesseur à $DatePremiereVisite
     */
    public function getDatePremiereVisite(){
    	return $this->DatePremiereVisite;
    }

    /**
     * setup $Effectif
     */
    public function setEffectif($effectif){
    	$this->Effectif=$effectif;
    }
    /**
     * Accesseur à $Effectif
     */
    public function getEffectif(){
    	return $this->Effectif;
    }
    /**
     * setup $Exclusion
     */
    public function setExclusion($exclusion){
    	$this->Exclusion=$exclusion;
    }
    /**
     * Accesseur à $Exclusion
     */
    public function getExclusion(){
    	return $this->Exclusion;
    }
    /**
     * setup $Fax
     */
    public function setFax($fax){
    	$this->Fax=$fax;
    }
    /**
     * Accesseur à $Fax
     */
    public function getFax(){
    	return $this->Fax;
    }
    /**
     * setup $Email
     */
    public function setEmail($Email){
    	$this->Email=$Email;
    }
    /**
     * Accesseur à $Email
     */
    public function getEmail(){
    	return $this->Email;
    }
    /**
     * setup $Fonction
     */
    public function setFonction($fonction){
    	$this->Fonction=$fonction;
    }
    /**
     * Accesseur à $Fonction
     */
    public function getFonction(){
    	return $this->Fonction;
    }
	/**
	 * Sets the ip attribute
	 * @param String $ip - valid ip address
	 */
	public function setIp($ip) {
		if(preg_match('/[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}', $ip)) {
			$this->ip = $ip;
		}
	}
	/**
	 * Gets the visitor's ip
	 * @return String
	 */
	public function getIp() {
		return $this->ip;
	}
	/**
	 * Sets the visitor's user agent information
	 * @param String $userAgent
	 */
	public function setUserAgent($userAgent) {
		$this->userAgent = $userAgent;
	}
	/**
	 * Gets the visitor's user agent information
	 * @return
	 */
	public function getUserAgent() {
		return $this->userAgent;
	}
    /**
     * setup $MailingAllow
     */
    public function setMailingAllow($mailingallow){
    	$this->MailingAllow=$mailingallow;
    }
    /**
     * Accesseur à $MailingAllow
     */
    public function getMailingAllow(){
    	return $this->MailingAllow;
    }
    /**
     * setup $MAJ
     */
    public function setMAJ($maj){
    	$this->MAJ=$maj;
    }
    /**
     * Accesseur à $MAJ
     */
    public function getMAJ(){
    	return $this->MAJ;
    }
    /**
     * setup $Pays
     */
    public function setPays($pays){
    	$this->Pays=$pays;
    }
    /**
     * Accesseur à $Pays
     */
    public function getPays(){
    	return $this->Pays;
    }
    /**
     * setup $PrecisionStatus
     */
    public function setPrecisionStatus($precisionstatus){
    	$this->PrecisionStatus=$precisionstatus;
    }
    /**
     * Accesseur à $PrecisionStatus
     */
    public function getPrecisionStatus(){
    	return $this->PrecisionStatus;
    }
    /**
     * setup $Service
     */
    public function setService($service){
    	$this->Service=$service;
    }
    /**
     * Accesseur à $Service
     */
    public function getService(){
    	return $this->Service;
    }
    /**
     * setup $Societe
     */
    public function setSociete($societe){
    	$this->Societe=$societe;
    }
    /**
     * Accesseur à $Societe
     */
    public function getSociete(){
    	return $this->Societe;
    }
    /**
     * setup $Sondage
     */
    public function setSondage($sondage){
    	$this->Sondage=$sondage;
    }
    /**
     * Accesseur à $Sondage
     */
    public function getSondage(){
    	return $this->Sondage;
    }
    /**
     * setup $Ville
     */
    public function setVille($ville){
    	$this->Ville=$ville;
    }
    /**
     * Accesseur à $Ville
     */
    public function getVille(){
    	return $this->Ville;
    }

    /**
     * Assigne si c'est un visiteur interne.
     */
    public function setIsInternalVisitor($isInternalVisitor){
    	$this->isInternalVisitor=$isInternalVisitor;
    }

    /**
     * Retourne si c'est un visiteur interne;
     */
    public function isInternalVisitor(){
    	return $this->isInternalVisitor;
    }

    /**
     * setup $WebSociete
     */
    public function setWebSociete($websociete){
    	$this->WebSociete=$websociete;
    }
    /**
     * Accesseur à $WebSociete
     */
    public function getWebSociete(){
    	return $this->WebSociete;
    }
/* ----------------------------------------------------------------
 * Les méthodes métiers
 * ----------------------------------------------------------------
 */
	/**
	 * Permet d'initialiser un visiteur via la base de données grâce à son id
	 * @param int $idv L'id d'un visiteur
	 * @return boolean true si visiteur valide, false autrement
	 */
	public function initFromBD($idv){
		$querypart="";
		foreach($this->LISTE_LANGUE as $lg){
			$querypart.=",C_".$lg;
		}
		$query="SELECT
                    V.id as ID,
                    civilityId as MrMme,
                    lastName as Nom,
                    firstName as Prenom,
                    declaredCountryId as Pays,
                    declaredCountryId as Localisation,
                    company as Societe,
                    companyWebSite as WebSociete,
                    address1 as adresse1,
                    address2 as adresse2,
                    address3 as adresse3,
                    postalCode as CP,
                    city as Ville,
                    phoneNumber as Telephone,
                    email as Email,
                    businessDepartmentId as Service,
                    employeePositionId as Fonction,
                    businessSectorId as Activite,
                    businessSizeId as Effectif,
                    visitorType as TypeVis,
                    language as Langue,
                    C.IndicatifTel".$querypart.",
                    C.TimeZone,
                    isInternalVisitor
            FROM RegisteredVisitor as V
            LEFT JOIN common.Country as C ON V.declaredCountryId=C.ID
            WHERE V.id=".$idv.";";

		$result = mysql_load_balanced_query($query,Application::getSqlServerName());

		if($result && $data=mysql_fetch_assoc($result)){
            $this->__construct($data);
            return true;
		} else {
            return FALSE;
		}
	}

	/**
	 * Vérifie si le visiteur est toujours en ligne sur le site
	 * @return boolean vrai si en ligne, faux sinon
	 */
	public function isOnline(){
                $query = "SELECT
                            HS.id
                          FROM HttpVisit as HV
                          INNER JOIN HttpSession HS
                            ON HS.id = HV.httpSessionId
                                AND HV.visitorId = ". $this->ID.";";
		$res=mysql_load_balanced_query($query);
		if($res && $online=mysql_fetch_array($res)){
			if(FALSE === empty($online[0])){
                            return true;
			} else {
                            return false;
			}
		}
		else{
                    return false;
		}
	}
	/**
	 * compte le nombre de demandes faites par ce visiteur
	 * @return int le nombre de demandes effectuées par un visiteur
	 */
	public function countDemandes(){
		$query="SELECT COUNT(*)
                            FROM Request
                            WHERE registeredVisitorId='".$this->ID."';";
		$res=mysql_load_balanced_query($query);
		if($res && $online=mysql_fetch_array($res)){
                    return (int)$online[0];
		} else {
                    return 0;
		}
	}
	/**
	 * Permet d'accéder à la liste des demandes faites par le visiteur
	 * @return ListeDemande Un objet Liste de demandes
	 */
	public function getListeDemandes(){
		return $this->listeDeDemandes;
	}
	/**
	 * Permet d'instancier l'objet ListeDeDemandes correspondant au visiteur. Le
	 * résultat est placé dans l'attribut $this->listeDeDemandes
	 * @return boolean true si on a réussit l'opération, false si pas de
	 * demandes ou échec de création
     *
     * @deprecated
	 */
	public function calculeListeDeDemandes(){
        return false;
	}
	/**
	 * Retourne l'intitulé du contact (civilite+prenom+nom)
	 * @return string
	 */
	public function getIntitule($monsieurMadame = true){
		$intitule="";
		if(!is_null($this->MrMme) && $monsieurMadame){
                    $intitule.=$this->getGenreVisiteur()." ";
		}
		if(!is_null($this->Prenom)){
                    $intitule.=$this->Prenom." ";
		}
		if(!is_null($this->Nom)){
                    $intitule.=$this->Nom;
		}
		return $intitule;
	}




	public function getXMLView(){

	}
	/**
	 * Renvoit l'adresse formatée en HTML (forme courante rue <br/> CP
	 * Ville<br/> Pays en italique), on passe en HTML à l'ancienne pour les emails lus avec Lotus Notes
	 * @return string l'adresse formatée en HTML
	 */
	public function toStr_Adresse(){
		$result = '';
		if( !empty($this->adresse1)){
			$result .= $this->adresse1.'<br>';
		}
		if( !empty($this->adresse2)){
			$result .= $this->adresse2.'<br>';
		}
		if( !empty($this->adresse3)){
			$result .= $this->adresse3.'<br>';
		}
		if( !empty($this->CP) || !empty($this->Ville)){
			$result .= $this->CP.' '.$this->Ville.'<br>';
		}
		if( $this->getNomPays()){
			$result .= $this->getNomPays();
		}
		return $result;
	}
	/**
	 * Lance l'update de la table visiteur juste pour l'exclusion (utilisé dans
	 * l'interface des demandes par un script ajax)
	 * @return boolean true si on réussit, false si on échoue
	 */
	public function appliqueExclusion(){
	    $sql_query="UPDATE Visiteur
                            SET Exclusion = '".$this->Exclusion."'
	                WHERE ID = '".$this->ID."';";
	    $sql_result = mysql_load_balanced_query($sql_query);
	    if($sql_result){
			return true;
	    }
	    else{
	    	return false;
	    }
	}
    /**
     * Traduit l'attribut $Activite
     */
    public function getNomActivite($langue = NULL){

        if (NULL === $langue) {
            $langue = $this->langueTrad;
        }

        if (!empty($this->Activite)){
                $queryBusinessSectors = "SELECT
                        `BusinessSectors`.`id`,
                        `BusinessSectors`.`labelKey`
                        FROM `BusinessSectors` where id = " . $this->Activite . "; ";
            $results = mysql_load_balanced_query($queryBusinessSectors);
            if (FALSE === $results) {
                throw new InformationSystemException(__CLASS__, __FUNCTION__, 'Impossible de charger la lister des BusinessSectors');
            }

            $activite = NULL;
            while ($businessSectors = mysql_fetch_assoc($results)) {
                $activite = Application::getLabelManager()->translate($businessSectors['labelKey'], $langue,  Application::getSiteCommonId());
            }
            return $activite;
        }
        else{
            return "";
        }
    }
    /**
     * Traduit l'attribut $Service
     */
    public function getNomService($langue = NULL){

        if (NULL === $langue) {
            $langue = $this->langueTrad;
        }

        if ($this->Service!="-1" && is_numeric($this->Service)){
            $queryBusinessDepartments = "SELECT
                `BusinessDepartments`.`id`,
                `BusinessDepartments`.`labelKey`
                FROM `BusinessDepartments` WHERE id =" . $this->Service . "; ";
            $results = mysql_load_balanced_query($queryBusinessDepartments);
            if (FALSE === $results) {
                throw new InformationSystemException(__CLASS__, __FUNCTION__, 'Impossible de charger la lister des BusinessDepartments');
            }

            $service = NULL;
            $serviceEn = NULL;
            while ($businessDepartments = mysql_fetch_assoc($results)) {
                $service = Application::getLabelManager()->translate($businessDepartments['labelKey'], $langue, Application::getSiteCommonId());
            }

            return $service;
        } else {
            return "";
        }
    }

    public function getNomFonction($langue = NULL){
        if (NULL === $langue) {
            $langue = $this->langueTrad;
        }

        if (NULL != $this->Fonction && $this->Fonction!="-1" && $this->Fonction!=-1){
            $queryEmployeePosition = "SELECT
                    `EmployeePosition`.`id`,
                    `EmployeePosition`.`labelKey`
                    FROM `EmployeePosition` where id =" . $this->Fonction . "; ";
            $results = mysql_load_balanced_query($queryEmployeePosition);
            if (FALSE === $results) {
                throw new InformationSystemException(__CLASS__, __FUNCTION__, 'Impossible de charger la lister des EmployeePositions');
            }

            $fonction = NULL;
            while ($employeePosition = mysql_fetch_assoc($results)) {
                $fonction = Application::getLabelManager()->translate($employeePosition['labelKey'], $langue, Application::getSiteCommonId());
            }
            return $fonction;
        } else {
            return "";
        }
    }

    /**
     * Traduit l'attribut $Effectif
     */
    public function getNomEffectif()
    {
        if (TRUE === empty($this->Effectif) || $this->Effectif == "-1" || $this->Effectif == -1){
            return "";
        }

        $queryBusinessSize = "SELECT
                `BusinessSize`.`id`,
                `BusinessSize`.`size`
             FROM `BusinessSize` where id = " . $this->Effectif;
        $results = mysql_load_balanced_query($queryBusinessSize);
        if (FALSE === $results) {
            throw new InformationSystemException(__CLASS__, __FUNCTION__, 'Impossible de charger la lister des BusinessSize');
        }

        $effectif = NULL;
        while ($businessSize = mysql_fetch_assoc($results)) {
            $effectif   = $businessSize['size'];
        }

        return $effectif;
    }


    public function getLangue(){
    	return $this->Langue;
    }
}
?>
