<?php
include_once (Application::getPathBeginning().'/restricted/abstractIndividu.class.php');
/**
 * @author Jean-François JOLY
 * @version 0.1 alpha experimental
 * @created 4-Mars-2008 15:19:35
 */
class Contact extends AbstractIndividu{
	/**
	 * Identifiant de la société du contact
	 */
	protected $RefSociete=null;
    /**
     * Nombre de demande transmise au contact
     */
	protected $NBDemande=0;
	/**
	 * Indique si le contact principal doit être en copie des demandes envoyées aux contacts secondaires de sa société
	 */
	protected $ReroutCopie=null;
	/**
	 * Format de mail souhaité par le contact (TXT ou HTML)
	 */
	protected $FormatMail="HTML";
	/**
	 * C'est le type de contact (Principal, Defaut, PrimarySec, SecondarySec, Presse,
	 * Technique,Contact)
	 */
	protected $Type="Contact";
	/**
	 * Date de dernière modification du contact
	 */
	protected $Modif=null;
	/**
	 * Est ce que le contact est valide ou pas ? (1 ou 0 )
	 */
	protected $Valide=1;
	/**
	 * Spécial contact par defaut : On l'exclut des mailing ou non
	 */
	protected $ExcluMailing=0;
	/**
	 * Date of most recent modification of contact entry
	 */
	protected $DateLastUpdate=null;
	/**
	 * Ce sont les types de contact valides pour l'attribut Type
	 */
	private $validType=array("Contact"=>true,"Principal"=>true,"Defaut"=>true,"Presse"=>true,"PrimarySec"=>true,"SecondarySec"=>true,"Technique"=>true);
	/**
	 * La(les) zone(s) géographique(s) dont s'occupe le contact
	 * Forme : array(array("ID","Fr","En","It","Es","De"))
	 */
	public $ZoneGeo=null;
	/**
	 * Constructeur de l'objet contact
	 * Etant donné que l'objet contact est essentiellement créer par l'objet
	 * Societe, pour le créer, on va recourrir à un tableau contenant les
	 * différents valeurs.
	 * @param array $data les informations sur notre contact
	 * @param string $type Le type du contact qu'on créé
	 * @return boolean true si le contact est valide (type ok), false si pas bon
	 */
	public function __construct(array $data,$type){
		if (isset($this->validType[$type])&& $this->validType[$type]){
			$this->Type=$type;
			parent::__construct($data);
			if(isset($data["FormatMail"])){
			    $this->FormatMail=$data["FormatMail"];
			}
			if(isset($data["NBDemande"])){
				$this->NBDemande=$data["NBDemande"];
			}
			if(isset($data["RefSociete"])){
				$this->RefSociete=$data["RefSociete"];
			}
			if(isset($data["ReroutCopie"])){
				$this->ReroutCopie=$data["ReroutCopie"];
			}
			if(isset($data["Valide"])){
			    $this->Valide=$data["Valide"];
			}
			if(isset($data["Modif"])){
			    $this->Modif=$data["Modif"];
			}
			if(isset($data["DateLastUpdate"])){
				$this->DateLastUpdate=$data["DateLastUpdate"];
			}
			$this->initZoneGeo($data);
			$this->initArrayPays($data);
		}
	}
	/**
	 * Accesseur à l'attribut FormatMail (HTML ou TXT)
	 */
	public function getFormatMail(){
	    if($this->Type=="Contact"){
	    	return $this->FormatMail;
	    }
	    else{
	    	// la magie des champs access fait par di
	    	if($this->FormatMail==0){
	    		return "HTML";
	    	}
	    	elseif($this->FormatMail==-1){
	    		return "TXT";
	    	}
	    }
	}
	/**
	 * Setup l'attribut FormatMail
	 * @param string $format le format du mail désiré (HTML ou TXT)
	 */
    public function setFormatMail($format){
	    if($this->Type=="Contact"){
	    	$this->FormatMail=$format;
	    }
	    else{
	    	if($format=="HTML"){
	    		$this->FormatMail=0;
	    	}
	    	elseif($format=="TXT"){
	    		$this->FormatMail=-1;
	    	}
	    }
	}
	/**
	 * Accesseur à l'attribut NBDemande
	 */
    public function getNBDemande(){
	    return $this->NBDemande;
	}
	/**
	 * Setup l'attribut NBDemande
	 */
    public function setNBDemande($NBDemande){
	    $this->NBDemande=$NBDemande;
	}
	/**
	 * Accesseur à l'attribut RefSociete
	 * @return int L'id de la société associée au contact
	 */
    public function getRefSociete(){
	    return $this->RefSociete;
	}
	/**
	 * Setup l'attribut RefSociete
	 * @param int $refSociete l'id de la société associée au contact
	 */
    public function setRefSociete($refSociete){
	    $this->RefSociete=$refSociete;
	}
	/**
	 * accesseur à l'attribut ReroutCopie ( 0 ou 1 ...)
	 * @return boolean si le contact veut recevoir tout ou pas
	 */
    public function getReroutCopie(){
	    if($this->ReroutCopie==1){
	    	return true;
	    }
	    else{
	    	return false;
	    }
	}
	/**
	 * Setup l'attribut ReroutCopie (surtout dans le cadre du contact principal)
	 * @param boolean $reroutCopie boolean obligatoire !
	 */
    public function setReroutCopie($reroutCopie){
        if($reroutCopie===true){
			$this->ReroutCopie=1;
		}
		else{
			$this->ReroutCopie=0;
		}
	}
	/**
	 * Accesseur à l'attribut Type
	 * @return string Le type du contact
	 */
    public function getType(){
	    return $this->Type;
	}
	/**
	 * Setup l'attribut Type (si il n'existe pas on considère que c'est un
	 * Contact)
	 * @param string $type le type du contact
	 */
    public function setType($type){
		if (isset($this->validType[$type])&& $this->validType[$type]){
	    	$this->Type=$type;
		}
		else{
			$this->Type="Contact";
		}
	}
	/**
	 * accesseur à l'attribut Valide ( 0 ou 1 ...)
	 * @return boolean si le contact est valide
	 */
    public function getValide(){
	    if($this->Valide==1){
	    	return true;
	    }
	    else{
	    	return false;
	    }
	}
	/**
	 * Setup l'attribut ReroutCopie (surtout dans le cadre du contact principal)
	 * @param boolean $reroutCopie boolean obligatoire !
	 */
    public function setValide($valide){
		if($valide===true){
			$this->Valide=1;
		}
		else{
			$this->Valide=0;
		}
	}
	/**
	 * accesseur à l'attribut ExcluMailing
	 * @return boolean si le contact par defaut est eclut de la mailing
	 */
    public function getExcluMailing(){
	    if($this->ExcluMailing==-1){
	    	return true;
	    }
	    else{
	    	return false;
	    }
	}
	/**
	 * Setup l'attribut ExcluMailing (surtout dans le cadre du contact
	 * par defaut)
	 * @param boolean $excluMailing boolean obligatoire !
	 */
    public function setExcluMailing($excluMailing){
		if($excluMailing===true){
			$this->ExcluMailing=-1;
		}
		else{
			$this->ExcluMailing=0;
		}
	}
	/**
	 * Accesseur à l'attribut Modif
	 * @return string La date de modif
	 */
    public function getModif(){
	    return $this->Modif;
	}
	/**
	 * Setup l'attribut Modif
	 * @param string $modif une date de modif
	 */
    public function setModif($modif){
	    $this->Modif=$modif;
	}
	/**
	 * Get the date of the most recent changes of a contact
	 * @return string last modification date of contact
	 */
	public function getDateLastUpdate(){
		return $this->DateLastUpdate;
	}
	/**
	 * Procédure de vérification des champs nécessaires et de leur validité
	 * @return boolean true si tout est ok, false sinon
	 * @todo Définir les règles et découper selon le type au besoin
	 */
	protected function isValidContact(){
		if(is_null($this->RefSociete)){
			$this->error.="Il manque l'ID de la société.\n";
			return false;
		}
		else{
			if($this->verifMail()){
				if($this->Type=="Principal"){    //added for issue 5697 to avoid verifTel if updating contact principal
					return true;
				}
				else if( $this->verifTel() || empty($this->Telephone) || is_null($this->Telephone) ){
					if($this->Type=="Contact" && sizeof($this->ZoneGeo)==0){
						$this->error.=Translate(1374,$this->langueTrad)."\n";
						return false;
					}
					else{
						return true;
					}
				}
				else{
					return false;
				}
			}
			else{
				$this->error.=Translate(1376,$this->langueTrad)."\n";
				return false;
			}
		}
	}
	/**
	 * permet de créér un nouveau contact exclusivement pour le cas d'un
	 * contact de type "Contact"
	 * @return boolean true si on réussit, false autrement
	 */
	public function create(){
		if($this->Type=="Contact" && $this->isValidContact()){
			if(empty($this->Nom)){
				$this->Nom=Translate(370,$this->langueTrad);
			}
	    	$query="
	    		INSERT INTO Contact(RefSociete,Email,Nom,Tel,NBDem,Langue,MailFormat,RefPaysTel)
				VALUES('".$this->RefSociete."','".$this->Email."','".addslashes(stripslashes($this->Nom))."','".$this->Telephone."','".$this->NBDemande."','".$this->Langue."','".$this->FormatMail."','".$this->Localisation."');
	    	";
    		$queryLastInsertId = "SELECT LAST_INSERT_ID() AS ID;";
        	$result = mysql_onlast_balanced_query(array($query, $queryLastInsertId));
			if(is_array($result) && $result[1]){
				$monid=mysql_fetch_array($result[1]);
            	$this->ID = $monid["ID"];
            	//maintenant faut penser à créer les associations du contact et du pays
            	$cpt=0;
				$queryassopart="";
            	foreach($this->ZoneGeo as $pays){
            		$idzone=$pays["ID"];
            		if($cpt==0){
						$queryassopart.="('".$this->ID."','".$idzone."')";
            		}
            		else{
						$queryassopart.=",('".$this->ID."','".$idzone."')";
            		}
            		$cpt++;
            	}
            	$queryasso="INSERT INTO AssoContactPays(RefContact,RefPays) VALUES ".$queryassopart.";";
            	$res=mysql_load_balanced_query($queryasso);
            	if($res){
					return true;
            	}
            	else{
					return false;
            	}
        	}
        	else{
        		return false;
        	}
		}
		else{
			return false;
		}
	}
	/**
	 * Supprime un Contact de la base ainsi que les associations
	 * concernant ce contact (Valable pour un contact de type Contact)
	 * @return boolean true si on a réussit correctement, false autrement
	 */
	public function delete(){
		if ($this->Type=="Contact" && !is_null($this->ID)){
			$query="DELETE FROM Contact WHERE ID ='".$this->ID."';";
			$res=mysql_load_balanced_query($query);
			if($res){
				// on a réussit la première, on va virer les associations
				$queryasso="DELETE FROM AssoContactPays WHERE RefContact='".$this->ID."';";
				$res2=mysql_load_balanced_query($queryasso);
				if($res2){
					return true;
				}
				else{
					return false;
				}
        	}
        	else{
        		return false;
        	}
		}
		else{
			return false;
		}
	}
	/**
	 * Permet de lancer le bon update pour enregistrer le bon contact selon son
	 * type
	 * @return boolean true si on a réussit, false autrement
	 */
	public function update($contactPrincipalNull=false){
		switch($this->Type){
			case "Contact" : return $this->updateContact();
			case "Principal" : if($contactPrincipalNull) return $this->updateContactPrincipalNull();
			                   else return $this->updateContactPrincipal();
			case "Defaut" : return $this->updateContactparDefaut();
			case "Presse" : return $this->updateContactPresse();
			case "PrimarySec" : return $this->updateContactPrimarySec();
			case "SecondarySec" : return $this->updateContactSecondarySec();
			default : return false;
		}
	}
	/**
	 * Update les informations d'un contact de type "Contact"
	 * @return boolean true si on a réussit, false autrement
	 */
	protected function updateContact(){
		// faut quand même vérifier qu'il est updatable
		if(!is_null($this->ID) && $this->isValidContact()){
			//cas particulier : quand on met pas le nom, on met automatiquement ça :
			if(empty($this->Nom)){
				$this->Nom=Translate(370,$this->langueTrad);
			}
			// ça c'est quand on gère les contact dans l'interface ajout/suppr pour éviter de remettre les valeurs par défaut
			$updateplus="";
			if(!($this->NBDem==0 && $this->Valide==1)){
				$updateplus="
					,NBDem='".$this->NBDem."',
					Valide='".$this->Valide."'
						";
			}
	    	$query="
	    		UPDATE Contact
	    		SET
					RefSociete='".$this->RefSociete."',
					Email='".$this->Email."',
					Nom='".addslashes(stripslashes($this->Nom))."',
					Tel='".$this->Telephone."',
					Modif=Now(),
					Langue='".$this->Langue."',
					MailFormat='".$this->FormatMail."',
					RefPaysTel='".$this->Localisation."'
					".$updateplus."
				WHERE ID='".$this->ID."' ;
	    	";
			$res=mysql_load_balanced_query($query);
        	if($res){
				// faut modifier aussi les association de pays : on va les supprimer et les recréer comme ça on est sur de pas se planter.
				$queryasso="DELETE FROM AssoContactPays WHERE RefContact='".$this->ID."';";
				$res2=mysql_load_balanced_query($queryasso);
				if($res2){
            		$cpt=0;
					$queryassopart="";
					foreach($this->ZoneGeo as $pays){
						$idzone=$pays["ID"];
            			if($cpt==0){
							$queryassopart.="('".$this->ID."','".$idzone."')";
            			}
            			else{
							$queryassopart.=",('".$this->ID."','".$idzone."')";
            			}
            			$cpt++;
            		}
            		$queryasso2="INSERT INTO AssoContactPays(RefContact,RefPays) VALUES ".$queryassopart.";";
            		$res3=mysql_load_balanced_query($queryasso2);
            		if($res3){
						return true;
            		}
            		else{
						return false;
            		}
				}
				else{
					$this->error.="Pb lors d'une requète, enregistrement échoué";
					return false;
				}
        	}
        	else{
				$this->error.="Pb lors d'une requète, enregistrement échoué";
        		return false;
        	}
	    }
	    else{
	    	return false;
	    }
	}
	/**
	 * Enregistre les modification concernant un contact de type "Defaut"
	 * @return boolean true si tout est ok, false autrement
	 */
	protected function updateContactparDefaut(){
		// faut quand même vérifier qu'il est updatable
		if($this->isValidContact()){
	    	$query="
	    		UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
	    		SET
					MrMme4='".$this->MrMme."',
					Nom4='".$this->Nom."',
					Prenom4='".$this->Prenom."',
					Email='".$this->Email."',
					Language='".$this->Langue."',
					MailTxtHtm='".$this->FormatMail."',
					ExlureMailingMail='".$this->ExcluMailing."',
					Telephone4='".$this->Telephone."'
				WHERE RefFiche='".$this->RefSociete."' ;
	    	";
			$res=mysql_load_balanced_query($query);
        	if($res){
        		return true;
        	}
        	else{
        		return false;
        	}
		}
		else{
			return false;
		}
	}
	/**
	 * Modifie les informations d'un contact de presse
	 * @return boolean true si tout est ok, false autrement
	 */
	protected function updateContactPresse(){
		// faut quand même vérifier qu'il est updatable
		if($this->isValidContact()){
	    	$query="
	    		UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
	    		SET
					ContactPresseMrMme='".$this->MrMme."',
					ContactPresseNom='".addslashes($this->Nom)."',
					ContactPressePrenom='".addslashes($this->Prenom)."',
					ContactPresseEmail='".$this->Email."',
					ContactPresseLanguage='".$this->Langue."',
					ContactPresseMailTxtHtm='".$this->FormatMail."',
					ContactPresseMAJ=Now(),
					ContactPresseTelephone='".$this->Telephone."'
				WHERE RefFiche='".$this->RefSociete."' ;
	    	";
			$res=mysql_load_balanced_query($query);
        	if($res){
        		return true;
        	}
        	else{
        		return false;
        	}
		}
		else{
			return false;
		}
	}
	/**
	 * Met à jour les données du contact principal de reroutage
	 * @return boolean true si tout est ok, false autrement
	 */
	protected function updateContactPrincipal(){
		// faut quand même vérifier qu'il est updatable
		if($this->isValidContact()){
	    	$query="
	    		UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
	    		SET
					ContactPrincipalReroutMrMme='".$this->MrMme."',
					ContactPrincipalReroutNom='".addslashes(stripslashes($this->Nom))."',
					ContactPrincipalReroutPrenom='".addslashes(stripslashes($this->Prenom))."',
					ContactPrincipalReroutEmail='".$this->Email."',
					ContactPrincipalReroutLanguage='".$this->Langue."',
					ContactPrincipalReroutMailTxtHtm='".$this->FormatMail."',
					ContactPrincipalReroutMAJ=Now(),
					ContactPrincipalReroutTelephone='".$this->Telephone."',
					ContactPrincipalReroutRefPaysTel='".$this->Localisation."',
					ContactPrincipalReroutMailNBDem='".$this->NBDemande."',
					ContactPrincipalReroutCopie='".$this->ReroutCopie."'
				WHERE RefFiche='".$this->RefSociete."' ;
	    	";
			$res=mysql_load_balanced_query($query);
        	if($res){
        		// @todo : changer ça
        		global $w;
        		$profil = isVeUser($w, true);
    			logAction($this->RefSociete, $profil, 'CONTACT_DEM', $this->RefSociete, 'MODIFICATION', 'Modification du contact principal: <code>'.$this->Nom.' ('.$this->Email.')</code>');
        		return true;
        	}
        	else{
        		$this->error.="Erreur de requète, mise à jour non effectuée \n";
        		return false;
        	}
		}
		else{
        	$this->error.="Le contact est invalide\n";
			return false;
		}
	}
	/**
	 * Permet de mettre les valeurs du contact principal à null dans le cas ou
	 * les données sont les mêmes que celles du contact par defaut, c'est
	 * débile mais c'est ainsi.
	 */
	protected function updateContactPrincipalNull(){
	    $query="
	    	UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
	    	SET
				ContactPrincipalReroutMrMme=NULL,
				ContactPrincipalReroutNom=NULL,
				ContactPrincipalReroutPrenom=NULL,
				ContactPrincipalReroutEmail=NULL,
				ContactPrincipalReroutLanguage='En',
				ContactPrincipalReroutMailTxtHtm='0',
				ContactPrincipalReroutMAJ=NULL,
				ContactPrincipalReroutTelephone='".$this->Telephone."',
				ContactPrincipalReroutRefPaysTel='".$this->Localisation."',
				ContactPrincipalReroutMailNBDem='".$this->NBDemande."',
				ContactPrincipalReroutCopie='".$this->ReroutCopie."'
			WHERE RefFiche='".$this->RefSociete."' ;
	    ";
		$res=mysql_load_balanced_query($query);
        if($res){
        	// @todo : changer ça
        	global $w;
        	$profil = isVeUser($w, true);
    		logAction($this->RefSociete, $profil, 'CONTACT_DEM', $this->RefSociete, 'MODIFICATION', 'Modification du contact principal: <code>'.$this->Nom.' ('.$this->Email.')</code>');
        	return true;
        }
        else{
        	$this->error.="Erreur de requète : ".$query."\n";
        	return false;
        }
	}
	/**
	 * Met à jour les données du premier contact secondaire
	 * @return boolean true si tout est ok, false autrement
	 */
	protected function updateContactPrimarySec(){
		// faut quand même vérifier qu'il est updatable
		if($this->isValidContact()){
	    	$query="
	    		UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
	    		SET
					MrMme5='".$this->MrMme."',
					Nom5='".addslashes($this->Nom)."',
					Prenom5='".addslashes($this->Prenom)."',
					Email5='".$this->Email."',
					Telephone5='".$this->Telephone."'
				WHERE RefFiche='".$this->RefSociete."' ;
	    	";
			$res=mysql_load_balanced_query($query);
        	if($res){
        		return true;
        	}
        	else{
        		return false;
        	}
		}
		else{
			return false;
		}
	}
	/**
	 * Met à jour les données du deuxième contact secondaire
	 * @return boolean true si tout est ok, false autrement
	 */
	protected function updateContactSecondarySec(){
		// faut quand même vérifier qu'il est updatable
		if($this->isValidContact()){
	    	$query="
	    		UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
	    		SET
					MrMme6='".$this->MrMme."',
					Nom6='".addslashes($this->Nom)."',
					Prenom6='".addslashes($this->Prenom)."',
					Email6='".$this->Email."',
					Telephone6='".$this->Telephone."'
				WHERE RefFiche='".$this->RefSociete."' ;
	    	";
			$res=mysql_load_balanced_query($query);
        	if($res){
        		return true;
        	}
        	else{
        		return false;
        	}
		}
		else{
			return false;
		}
	}
	/**
	 * Permet d'initialiser les zones geos dont s'occupe le contact selon si on
	 * les a ou selon son type.
	 * @param array $data un tableau qui peut contenir les infos dont on a
	 * besoin ou non ...
	 */
	protected function initZoneGeo(array $data){
		if(isset($data["ZoneGeo"]) && is_array($data["ZoneGeo"])){
			$this->ZoneGeo=$data["ZoneGeo"];
		}
		else{
			if($this->Type=="Contact" && !is_null($this->ID)){
				$querypart="";
				foreach($this->LISTE_LANGUE as $lg){
					$querypart.=",C_".$lg;
				}
				$query="SELECT C.ID as ID".$querypart."
						FROM AssoContactPays A
						LEFT JOIN common.Country C
						ON A.RefPays=C.ID
						WHERE A.RefContact=".$this->ID." ORDER BY C.Level DESC;";
				$result=mysql_load_balanced_query($query);
				$this->ZoneGeo=array();
				while($result && $databis=mysql_fetch_array($result)){
					$lignezonegeo=array();
					$lignezonegeo["ID"]=$databis["ID"];
					foreach($this->LISTE_LANGUE as $lg){
						$lignezonegeo[$lg]=$databis["C_".$lg];
					}
					$this->ZoneGeo[]=$lignezonegeo;
				}
			}
		}
	}
	/**
	 * Accesseur aux zones géographiques auxquelles le contact est rattaché
	 * @return array les zones géos
	 */
	public function getZoneGeo(){
		if(is_null($this->ZoneGeo)){
			return array();
		}
		else{
			return $this->ZoneGeo;
		}
	}
	/**
	 * Permet de définir manuellement des zones géos
	 * @param array $zonesgeo les zones geos du contact
	 */
	public function setZoneGeo(array $zonesGeo){
		$this->ZoneGeo=$zonesGeo;
	}
	/**
	 * Retourne l'intitulé du contact (civilite+prenom+nom)
	 * @return string
	 */
	public function getIntitule(){
		$intitule="";
		if(!is_null($this->MrMme) && is_numeric($this->MrMme)){
			$intitule.=$this->getGenreVisiteur()." ";
		} else {
                    	$intitule.=$this->MrMme." ";
                }
		if(!is_null($this->Prenom)){
			$intitule.=$this->Prenom." ";
		}
		if(!is_null($this->Nom)){
			$intitule.=$this->Nom;
		}
		//remove new line to avoid javascript error issue# 5728
		$intitule = str_replace("\r\n","",$intitule);
		return $intitule;
	}
	/**
	 * Permet de renvoyer l'objet sous une forme XML afin de pouvoir facilement
	 * interragir avec de l'ajax
	 * @return string la représentation en XML de l'objet
	 */
	public function getXMLView(){
		$validerefsoc="true";
		$validenom="true";
		$valideprenom="true";
		$validetel="true";
		$valideemail="true";
		$result="";
		$result.="<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
		$result.="<contact>\n";
		$result.="<ID isvalid=\"true\" value=\"" . $this->ID . "\"></ID>\n";
		$result.="<FormatMail isvalid=\"true\" value=\"" . $this->FormatMail ."\"></FormatMail>\n";
		if(is_null($this->RefSociete)){
			$validerefsoc="false";
		}
		$result.="<RefSociete isvalid=\"".$validerefsoc."\" value=\"" . $this->RefSociete . "\"></RefSociete>\n";
		$result.="<ReroutCopie isvalid=\"true\" value=\"" . $this->ReroutCopie . "\"></ReroutCopie>\n";
		$result.="<MrMme isvalid=\"true\" value=\"" . $this->MrMme . "\"></MrMme>\n";
		if(!$this->validNom){
			$validenom="false";
		}
		$result.="<Nom isvalid=\"".$validenom."\" value=\"" . $this->Nom . "\"></Nom>\n";
		if(!$this->validPrenom){
			$valideprenom="false";
		}
		$result.="<Prenom isvalid=\"".$valideprenom."\" value=\"" . $this->Prenom . "\"></Prenom>\n";
		if(!$this->validTelephone){
			$validetel="false";
		}
		$result.="<Telephone isvalid=\"".$validetel."\" value=\"" . $this->Telephone . "\"></Telephone>\n";
		if(!$this->validMail){
			$valideemail="false";
		}
		$result.="<Intitule isvalid=\"true\" value=\"" . $this->getIntitule() . "\"></Intitule>\n";
		$result.="<Email isvalid=\"".$valideemail."\" value=\"" . $this->Email . "\"></Email>\n";
		$result.="<Localisation isvalid=\"true\" value=\"" . $this->Localisation . "\"></Localisation>\n";
		$result.="<Langue isvalid=\"true\" value=\"" . $this->Langue . "\"></Langue>\n";
		// cas d'un contact "normal" : on a besoin de la liste des zones géos de rattachement
		if($this->Type=="Contact"){
			$result.="<zonegeo>\n";
			foreach($this->ZoneGeo as $unezone){
				// construction du morceaux de xml fonction de la langue
				$morcLangue="";
				foreach($this->LISTE_LANGUE as $lg){
					$morcLangue.= " ".$lg."=\"" . $unezone[$lg] . "\"";
				}
				$result.="<unezone ID=\"" . $unezone["ID"] . "\"".$morcLangue."></unezone>\n";
			}
			$result.="</zonegeo>\n";
		}
		$result.="<error><errormsg>" . $this->error . "</errormsg></error>\n";
		$result.="</contact>\n";
		return $result;
	}
}
?>
