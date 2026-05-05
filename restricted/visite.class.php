<?php
require_once('/home/dirind/www/'.$SITE_NAME.'/restricted/visiteurPrivate.class.php');
require_once('/home/dirind/www/'.$SITE_NAME.'/restricted/SocieteRestricted.class.php');
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibTableVisite.class.php");

/**
 * Un petite classe permettant de gérer une visite d'un visiteur à une société
 */
class visite {
	/**
	 * l'objet société associé à la visite
	 */
	public $objsociete=null;
	/**
	 * L'objet visiteur associé à la visite
	 */
	public $objvisiteur=null;
	/**
	 * ID de la visite
	 */
	protected $ID=null;
	/**
	 * Date de la visite
	 */
	protected $DateVisite="";
	/**
	 * Type de la visite (Pdf/Press/Prod)
	 */
	protected $TypeVisite="";
	/**
	 * Type de la visite (Pdf/Press/Prod)
	 */
	protected $TypeVisiteValide=array('Press','Prod','Pdf');
	/**
	 * MotCle associé à la visite ? correspond apparement au nom visité dans la
	 * langue de la visite
	 */
	protected $MotCle="";
	/**
	 * ID du produit visité
	 */
	protected $IDProduit="";
	/**
	 * ID du visiteur qui a fait la visite
	 */
	protected $Visiteur=null;
	/**
	 * ID de la société qui a été visitée
	 */
	protected $Societe=null;
	/**
	 * Langue dans laquelle la visite a été faites
	 */
	protected $Langue="En";
	/**
	 * Liste des langues valides
	 */
	protected $LangueValide=array('Fr','En','De','Es','It');
	/**
	 * Sans doute le pays du visiteur
	 */
	protected $Pays="";
	/**
	 * Si le visiteur a quitté le site via un lien de sortie
	 */
	protected $LienSortie="";
	/**
	 * Si le visiteur a vue une vidéo
	 */
	protected $VideoVue="";
	/**
	 * Je ne sais pas à quoi ça correspond
	 */
	protected $MAJ="";
	/**
	 * La table ou je dois chercher/enregistrer la visite
	 */
	protected $tableVisite="";
	/**
	 * constructeur de la visite, permet de calculer la bonne table ou on va
	 * lire/enregistrer les infos
	 * On laisse quand même la possibilité de customiser l'objet sans
	 * initialisaer tout ça. Mais ce sera indispensable de le faire à la main
	 * @param int $idsoc L'ID de la société
	 */
    public function __construct($idsoc=null) {
    	global $__GLOB__;
    	if(!is_null($idsoc)){
			$this->Societe=$idsoc;
			$this->tableVisite= LibTableVisite::getNomTableVisite($this->Societe,$__GLOB__->SITE_ID());
    	}
    }
    /**
     * Permet d'initialiser la visite grâce à un tableau indexé dont les index
     * correspondent aux attributs de la classes (attributs de la table)
     * @param array $data un tableau dont les index correspondent au nom des
     * attributs de la classe
     */
    public function initFromArray($data){
    	$class = get_class($this);
    	foreach( $data as $key => $d ){
    		if( property_exists($class,$key) ){
    			$this->{$key} = $d;
    		}
    	}

    }
    /**
     * Permet d'initialiser une visite à partir de la base de données
     * @param int $idvis Id de la visite qu'on veut
     */
    public function initFromBD($idvis){
    	if(!is_null($this->Societe)){
			if(!empty($this->tableVisite)){
				$query = "  SELECT ".$this->tableVisite.".*
					  		FROM ".$this->tableVisite."
					  		WHERE ".$this->tableVisite.".ID = '".$idvis."';";
				$result=mysql_load_balanced_query($query);
				if($result && mysql_num_rows($result)==1){
					$this->initFromArray(mysql_fetch_array($result));
				}
				else{
					throw new Exception ('Requète échouée ou visite inexistante.');
				}
			}
			else{
				throw new Exception ('Table visite pas renseignée.');
			}
    	}
    	else{
    		 throw new Exception ('Avec un ID société null on va pas aller loin.');
    	}
    }

    /**
     * Va instancier l'objet visiteur associé à la visite
     *
     */
    public function createVisiteur(){
    	if(!is_null($this->Visiteur)){
    		$this->objvisiteur=new visiteurPrivate(array());
    		if(!$this->objvisiteur->initFromBD($this->Visiteur)){
				throw new Exception ('Echec de l\'initialisation de l\'objet visiteur');
    		}
    	}
    	else{
			throw new Exception ('Impossible d\'instancier un objet visiteur sans l\'ID du visiteur.');
    	}
    }
    /**
     * Va instancier l'objet société associé à la visite
     */
    public function createSociete(){
    	if(!is_null($this->Societe)){
    		$this->objsociete=new SocieteRestricted();
    		if(!$this->objsociete->initFromBD($this->Societe)){
				throw new Exception ('Echec de l\'initialisation de l\'objet societe');
    		}
    	}
    	else{
			throw new Exception ('Impossible d\'instancier un objet société sans ID de société.');
    	}
    }
    /**
     * accesseur à l'ID de la visite
     * @return int ID de la visite
     */
    public function getID(){
		return $this->ID;
    }
    /**
     * Modificateur de l'ID de la visite
     * @param int $id ID de la visite
     */
    public function setID($id){
		$this->ID=$id;
    }
    /**
     * accesseur au type de la visite (Prod,Pdf ou Presse)
     * @return string Type de la visite
     */
    public function getTypeVisite(){
		return $this->TypeVisite;
    }
    /**
     * Modificateur du type de la visite
     * @param string $type Type de la visite
     */
    public function setTypeVisite($type){
		if(in_array($type,$this->TypeVisiteValide)){
			$this->TypeVisite=$type;
		}
		else{
			throw new Exception ('visite::setTypeVisite : paramètre invalide. ('.$type.')');
		}
    }
    /**
     * accesseur a l'ID de la société associé à la visite
     * @return int ID de la société associé à la visite
     */
    public function getSociete(){
		return $this->Societe;
    }
    /**
     * Modificateur de l'ID de la société associé à la visite
     * @param int $idsoc ID de la société associé à la visite
     */
    public function setSociete($idsoc){
		$this->Societe=$idsoc;
    }
    /**
     * accesseur a l'ID du produit visité
     * @return int ID du produit visité
     */
    public function getIDProduit(){
		return $this->IDProduit;
    }
    /**
     * Modificateur de l'ID du produit visité
     * @param int $idprod ID du produit visité
     */
    public function setIDProduit($idprod){
		$this->IDProduit=$idprod;
    }
    /**
     * accesseur au MotCle
     * @return string MotCle
     */
    public function getMotCle(){
		return $this->MotCle;
    }
    /**
     * Modificateur du MotCle
     * @param string $motcle MotCle
     */
    public function setMotCle($motcle){
		$this->MotCle=$motcle;
    }
    /**
     * accesseur a la langue dans laquelle la visite a été faites
     * @return string la langue dans laquelle la visite a été faites
     */
    public function getLangue(){
		return $this->Langue;
    }
    /**
     * Modificateur de la langue dans laquelle la visite a été faites
     * @param string $langue la langue dans laquelle la visite a été faites
     */
    public function setLangue($langue){
		if(in_array($langue,$this->LangueValide)){
			$this->Langue=$langue;
		}
		else{
			throw new Exception ('visite::setLangue : paramètre invalide. ('.$langue.')');
		}
    }
    /**
     * accesseur a la date de la visite
     * @return string la date de la visite
     */
    public function getDateVisite(){
		return $this->DateVisite;
    }
    /**
     * Modificateur a la date de la visite
     * @param string $datevisite la date de la visite
     */
    public function setDateVisite($datevisite){
		$this->DateVisite=$datevisite;
    }
    /**
     * accesseur au lien de sortie
     * @return string le lien de sortie
     */
    public function getLienSortie(){
		return $this->LienSortie;
    }
    /**
     * Modificateur au lien de sortie
     * @param string $liensortie le lien de sortie
     */
    public function setLienSortie($liensortie){
		$this->LienSortie=$liensortie;
    }
}
?>
