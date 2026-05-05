<?php
include_once(Application::getPathBeginning().'/restricted/Degrade.func.php');
class commercial {
	/**
	 * L'ID => un string (le nom du commercial)
	 */
	protected $ID="Default";
	/**
	 * Permet de savoir si c'est plutot un tech, un commercial, un stagiaire
	 */
	protected $Profil="technique";
	/**
	 * s'occupe des anglais ?
	 */
	protected $En=false;
	/**
	 * s'occupe des français ?
	 */
	protected $Fr=false;
	/**
	 * s'occupe des allemands ?
	 */
	protected $De=false;
	/**
	 * s'occupe des espagnols ?
	 */
	protected $Es=false;
	/**
	 * s'occupe des italiens ?
	 */
	protected $It=false;
	/**
	 * utilité inconnue
	 */
	protected $NbActionCoMax=100;
	/**
	 * utilité inconnue
	 */
	protected $ChargeDI=0;
	/**
	 * utilité inconnue
	 */
	protected $ChargeAE=0;
	/**
	 * utilité inconnue
	 */
	protected $ChargeNE=0;
	/**
	 * Le mail du commercial
	 */
	protected $email='info@§?web-com?§';
	/**
	 * La signature du commercial
	 */
	protected $SignatureDetailHTM='Customer Department<br/><a href="mailto:info@§?web-com?§">info@§?web-com?§</a>';
	/**
	 * Son nom complet
	 */
	protected $NomComplet="";
	/**
	 * Sa fonction en anglais, exemple : account executive
	 */
	protected $Fonction="Customer Department";
	/**
	 * Son numéro de téléphone
	 */
	protected $Telephone="";
	/**
	 * AssoCom's fax number
	 */
	protected $Fax="";
	/**
	 * Le tech responsable de lui si y en a un
	 */
	protected $TechResp1=null;
	/**
	 * un autre tech responsable de lui si y en a un
	 */
	protected $TechResp2=null;
	/**
	 * Permet d'instancier le commercial associé à la société, on peut utiliser
	 * deux méthodes, soit directement via leur ID (le champs assocom de la
	 * société) ou via l'id d'une société
	 * @param string $methode La méthode d'initialisation ("assocom" ou "idsoc")
	 * @param mixed $param Soit l'id de la société, soit l'id du commercial
	 * (string)
	 */
    public function __construct($methode,$param) {
    	if($methode=="assocom"){
    		$this->initFromBDWithAssoCom($param);
    	}
    	else if($methode=="idsoc"){
    		$this->initFromBDWithSoc($param);
    	}
    }
    /**
     * Initialisation du commercial via l'id de la société dont il s'occupe
     * @param string $assocom l'id du commercial
     */
    private function initFromBDWithSoc($idsoc){
    	$query="SELECT S1.*
    			FROM common.SignatureVE S1, Societe S2
    			WHERE S2.AssoCom=S1.ID AND S2.ID='".$idsoc."';";
    	$result = mysql_load_balanced_query($query);
    	if($result && $row=mysql_fetch_array($result)){
    		$this->initFromArray($row);
    	}
    }
    /**
     * Initialisation du commercial via son ID
     * @param string $assocom l'id du commercial
     */
    private function initFromBDWithAssoCom($assocom) {
    	$query="SELECT S1.*
    			FROM common.SignatureVE S1
    			WHERE S1.ID='".$assocom."';";
    	$result = mysql_load_balanced_query($query);
    	if($result && $row=mysql_fetch_array($result)){
    		$this->initFromArray($row);
    	}
    }
    /**
     * Permet d'initialiser l'objet avec le résultat d'une requète
     * @param array $queryresult l'array de resultat d'initialisation
     */
    private function initFromArray($row){
    	if(isset($row["ID"])){
    		$this->ID=$row["ID"];
    	}
    	if(isset($row["Profil"])){
    		$this->Profil=$row["Profil"];
    	}
    	if(isset($row["Fr"]) && $row["Fr"]==1){
    		$this->Fr=true;
    	}
    	if(isset($row["En"]) && $row["En"]==1){
    		$this->En=true;
    	}
    	if(isset($row["De"]) && $row["De"]==1){
    		$this->De=true;
    	}
    	if(isset($row["Es"]) && $row["Es"]==1){
    		$this->Es=true;
    	}
    	if(isset($row["It"]) && $row["It"]==1){
    		$this->It=true;
    	}
    	if(isset($row["NbActionCoMax"])){
    		$this->NbActionCoMax=$row["NbActionCoMax"];
    	}
    	if(isset($row["ChargeDI"])){
    		$this->ChargeDI=$row["ChargeDI"];
    	}
    	if(isset($row["ChargeNE"])){
    		$this->ChargeNE=$row["ChargeNE"];
    	}
    	if(isset($row["ChargeAE"])){
    		$this->ChargeAE=$row["ChargeAE"];
    	}
    	if(isset($row["email"])){
    		$this->email=$row["email"];
    	}
    	if(isset($row["SignatureDetailHTM"])){
    		$this->SignatureDetailHTM = $row["BOSignatureDetailHTM"];
    	}
    	if(isset($row["NomComplet"])){
    		$this->NomComplet=$row["NomComplet"];
    	}
    	if(isset($row["Fonction"])){
    		$this->Fonction=$row["Fonction"];
    	}
    	if(isset($row["Telephone"])){
    		$this->Telephone=$row["Telephone"];
    	}
        if(isset($row["Fax"])){
    		$this->Fax=$row["Fax"];
    	}
    	if(isset($row["TechResp1"])){
    		$this->TechResp1=$row["TechResp1"];
    	}
    	if(isset($row["TechResp2"])){
    		$this->TechResp2=$row["TechResp2"];
    	}
    	if(isset($row["AssoCom"])){
    		$this->AssoCom = $row["AssoCom"];
    	}
    }
    /**
     * Permet de générer le magnifique bloc de dégradé avec signature dont on se
     * sert partout
     * @param string $siteid le site id
     * @param string $langue la langue dans laquelle on veut la signature
     * @param int $idsoc L'id de la société
     * @param string $nomSoc le nom de la société
     * @return string le code XHTML a ajouter
     */
    public function genereSignatureWithDegrade($siteid,$langue,$idsoc,$nomSoc,$pwdSoc=false){
		return showDownGraded($idsoc,$pwdSoc,$nomSoc,$langue,$this->AssoCom);
    }

    /**
     * Permet de générer le magnifique bloc de signature dont on se sert partout
     * @param string $siteid le site id
     * @param string $langue la langue dans laquelle on veut la signature
     * @return string le code XHTML a ajouter
     */
    public function genereSignature($siteid,$langue){
		$email_commercial = str_replace("§?web-com?§",make_fin_url("En",$siteid),$this->email);
		$signature_commercial = str_replace("§?ParaMin?§",$siteid,$this->SignatureDetailHTM);
		$signature_commercial = str_replace("§?web-com?§",make_fin_url("En",$siteid),$signature_commercial);
		$signature_commercial = str_replace("§?web?§",make_fin_url($langue,$siteid),$signature_commercial);
    	return "<br><br>" . Translate(535, $langue) . "<br><br>" . $signature_commercial;

    }
    /**
     * Permet de récuppérer un morceau de l'email du commercial...
     * @return string le morceau de mail avant le @
     */
    public function getFirstPartEmail(){
    	return str_replace('@' . make_fin_url(), '', $this->email);
    }
    /**
     * accesseur à l'ID du commercial
     * @return string ID du commercial
     */
    public function getID(){
    	return $this->ID;
    }
    /**
     * Modificateur de l'ID du commercial
     * @param string $id ID du commercial
     */
    public function setID($id){
    	$this->ID=$id;
    }
    /**
     * accesseur à l'adresse email du commercial décodée
     * @param string $siteid le site id
     * @return string email du commercial décodé
     */
    public function getTrueEmail($siteid){
    	return str_replace("§?web-com?§",make_fin_url("En",$siteid),$this->email);
    }
    /**
     * to get Assocom's Telephone number
     * @return string Telephone
     */
    public function getTelephone(){
    	return str_replace("."," ",$this->Telephone);
    }
    /**
     * to get Assocom's Fax number
     * @return string Fax
     */
    public function getFax(){
    	return str_replace("."," ",$this->Fax);
    }

}
?>
