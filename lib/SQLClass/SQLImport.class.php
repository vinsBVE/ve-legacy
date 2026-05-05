<?php
include_once(Application::getPathBeginning().'/lib/SQLClass/SQLTable.class.php');
include_once(Application::getPathBeginning().'/private/GestionLog.class.php');

/**
 * Permet de réaliser un import SQL dans une table spécifié
 * @todo Quand on a peu de données a inserer (moins de 100 par exemple) ne pas passer par le LOAD DATA mais par un gros INSERT classique
 * @todo Revoir la convention de nommage des fichiers de cache qui est inexistante
 * @todo Un peu plus de vérification de données avant d'envoyer
 */
class SQLImport extends SQLTable{

    /**
     * Les champs
     * @var array
     */
	protected $fields = false;
	/**
	 * Tableau contenant les requetes à jouer
	 */
	protected $arrayQuery = array();
	/**
	 * La stratégie à appliquer en cas de doublon
	 * @var string
	 */
	protected $onDuplicateEntryStrategy = false;
	/**
	 * La liste des stratégies valide
	 * @var array
	 */
	protected $validStrategies = array('REPLACE', 'IGNORE');
	/**
	 * La fréquence de suppression du fichier de cache temporaire
	 */
	const CacheFileLifeTime = 'Weekly';

    /**
     * Constructeur. Appelle le constructeur de SQLTable
     */
    public function __construct($tableName = false, $BDDName = false){
        parent::__construct($tableName, $BDDName);
    }

	/**
	 * Retourne la stratégie à appliquer en cas de doublon
	 * @return string
	 */
	public function getOnDuplicateEntryStrategy(){
		if($this->onDuplicateEntryStrategy !== false){
			$onDuplicateEntryStrategy = $this->onDuplicateEntryStrategy;
		}
		else{
			$onDuplicateEntryStrategy = '';
		}
		return $onDuplicateEntryStrategy;
	}

	/**
	 * Défini la stratégie à appliquer en cas de doublon
	 * REPLACE, IGNORE ou false par défaut (pas de stratégie)
	 * @param string $strategy
	 * @return bool
	 */
	public function setOnDuplicateEntryStrategy($strategy){
		$success = false;
		if($strategy !== false){
			if(is_string($strategy)){
				$strategy = mb_strtoupper($strategy, PROJECT_CHARSET);
				if($this->isValidStrategy($strategy)){
					$this->onDuplicateEntryStrategy = $strategy;
					$success = true;
				}
			}
		}
		else{
			$this->onDuplicateEntryStrategy = false;
			$success = true;
		}
		return $success;
	}

	/**
	 * Retourne true si la stratégie donnée est valide, false sinon
	 * @param string $strategy
	 * @return bool
	 */
	protected function isValidStrategy($strategy){
		return in_array($strategy, $this->validStrategies);
	}

	/**
	 * La fonction d'importation
	 * @param array $dataArray
	 * @param array $fields
	 * @param bool $executeImport
	 */
	public function importData($dataArray, $fields, $executeImport = true){
		$importSuccessful = false;
		$this->fields = $fields;
		// Générer les requetes à l'aide des paramêtre passé en arguments
		if($this->makeQueryArray($dataArray)){
		    // Controler que l'import doit être jouer
			if($executeImport){
			    // Jouer les requetes
				if($this->processImport()){
					$importSuccessful = true;
				}
			}
			else{
				$importSuccessful = true;
			}
		}
		return $importSuccessful;
	}

	/**
	 * Génère le fichier CSV
	 * @param array $dataArray
	 */
	protected function makeQueryArray($dataArray){
		$fields = $this->fields;
		// Initialiser le type de requete à un INSERT classique
		$type = "INSERT ";
		// Verifier si une stratégie a été définit
	    if("REPLACE" == $this->getOnDuplicateEntryStrategy()) {
	        // Remplacer le INSERT par un REPLACE
		    $type = "REPLACE";
		}
		else if("IGNORE" == $this->getOnDuplicateEntryStrategy()) {
		    // Remplacer le INSERT par un INSERT INTO
		    $type .= "IGNORE";
		}
		// Mettre en forme chaque tableaux de données présent dans le tableau $dataArray
		foreach($dataArray as $array) {
		    // Contruire le début de la requete
		    $sql = $type . " INTO " .
		        $this->getBDDName() . "." .
		        $this->getTableName() .
		        "(".implode(',', $this->fields).")";
		    // Définir un indice pour détecter le debut et la fin de la mise en forme des valeurs
		    $i = 0;
		    $sql .= " VALUES (";
		    // Pour chaque valeurs de notre tableau de données
		    foreach($array as $cle => $val) {
		        // Séparer chaque valeurs par une virgule
		        if($i != 0) {
		            $sql .= ",";
		        }
		        // Insérer la valeur en cours et la Protéger contre les injections
		        $sql .= "'" . addslashes($val) . "'";
		        $i++;
		    }
		    $sql .= ");";
		    // Insérer le contenu de la variable dans le tableau de requetes à jouer
		    array_push($this->arrayQuery,$sql);
		}
		$isQueryCreated = false;
		// Controler le bon déroulement
		if(count($this->arrayQuery) > 0){
			$isQueryCreated = true;
		}
		return $isQueryCreated;
	}

	/**
	 * Lance l'importation SQL
	 * @return bool
	 */
	protected function processImport() {
	    // Jouer chaque requetes présentes dans le tableau des requetes à jouer
	    foreach($this->arrayQuery as $query) {
	        // Executer la requete et recupérer son retour
		    $result = mysql_load_balanced_query($query);
		    // Vérifier que la requete à bien fonctionnée
    		if(!$result){
    			$this->logSQLError();
    			return false;
    		}
	    }
	    return true;
	}

	/**
	 * Log SQL error for debug purpose only
	 */
	protected function logSQLError(){
		$log = new GestionLog();
		$log->init('dataImportation.log', 'Weekly', 'a');
		$log->write('Data importation failed at '.date('d/m/Y H:i:s').' : '.$this->getSQLImportRequest()."\n=> ".mysql_error()."\n\n\n");
		$log->close();
	}
}
?>
