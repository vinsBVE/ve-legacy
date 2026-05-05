<?php
include_once(Application::getPathBeginning().'/scripts/time_func.php');
include_once(Application::getPathBeginning().'/const/application.const.php');

/**
 * Classe qui gère les mèthode "basique" de récupération de nom de table / contexte de DEV / ...
 */
abstract class AbstractTable {
	/**
	 * @var string
	 */
	protected $SITE_NAME = false;
	/**
	 * @var string
	 */
	protected $SITE_ID = false;
	/**
	 * @var bool
	 */
	protected $Dev = false;
	/**
	 * @var float
	 */
	protected $start = false;
	/**
	 * Le nom de la table d'ou on récupère les données
	 * @var string
	 */
	protected $tableName = false;
	/**
	 * La table de langues
	 * @var array
	 */
	public $Langues = array();
	/**
	 * L'offset du LIMIT (debug)
	 * @var int
	 */
	const LIMIT_OFFSET = 0;
	/**
	 * Le nombre de ligne du limit (debug)
	 * @var int
	 */
	protected $LIMIT_NB = 5;
	
	/**
	 * Constructeur (protected => pour qu'un Singleton puisse hériter de cette classe)
	 */
	protected function __construct(){
		$this->start = microtime_float();
		$this->SITE_NAME = Application::getSiteName();
		$this->SITE_ID = Application::getSiteId();
		$this->Dev = (Application::getContext() == 'DEV');
		$this->Langues = Application::getAllLanguage();
	}
	
	public function __destruct(){
	    unset($this->SITE_NAME);
    	unset($this->SITE_ID);
    	unset($this->Dev);
    	unset($this->start);
    	unset($this->tableName);
    	unset($this->Langues);
    	unset($this->LIMIT_NB);
	}

	/**
	 * Modificateur du paramètre de dev
	 * @param bool $dev
	 */
	public function setDev($dev){
		if(!is_bool($dev)){
			throw new Exception("L'argument passé à la fonction ".get_class($this)."::setDev() n'est pas un booléen.");
		}
		$this->Dev = $dev;
	}
	
	/**
	 * Ascesseur du paramètre de dev
	 * @return bool
	 */
	public function getDev(){
		return $this->Dev;
	}
    
	/**
	 * Fonction qui retourne la clause de limitation des résultats
	 * @return string
	 */
	public function getSQLLimit(){
		$Limit = '';
		if($this->getDev() && $this->LIMIT_NB !== false){
			$Limit = ' LIMIT '.self::LIMIT_OFFSET.', '.$this->LIMIT_NB;
		}
		return $Limit;
	}
	
	/**
	 * Modificateur du nombre de ligne du LIMIT
	 * @param int $value
	 */
	public function setLIMIT_NB($value){
	   $this->LIMIT_NB = $value;
	}
	
	/**
	 * fonction qui permet de forcer la requête sans cache
	 * en dev uniquement
	 */
	public function getSQL_NO_CACHE(){
		$SQL_NO_CACHE = '';
		if($this->getDev()){
			$SQL_NO_CACHE = ' SQL_NO_CACHE ';
		}
		return $SQL_NO_CACHE;
	}
    
	/**
	 * Retourne le nom de la table 
	 * @param bool $clone si true, retourne le nom de la table clone (pour effectuer une maintenance sur la table source)
	 * @return string
	 */
	public function getTableName($clone = false){
		$table = $this->tableName;
		if($clone){
			$table .= 'CLONE';
		}
		return $table;
	}
}
?>
