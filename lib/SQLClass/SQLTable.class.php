<?php
include_once(Application::getPathBeginning().'/lib/SQLClass/AbstractTable.class.php');
include_once(Application::getPathBeginning().'/scripts/load_balancer.php');

/**
 * Classe de manipulation d'une table de la base de données
 * Donne accès à des méthodes sur la table donnée (analyse, ...)
 */
class SQLTable extends AbstractTable{
    /**
     * Le nom de la table
     * @var string
     */
 	protected $tableName = false;
	/**
	 * Le nom de la BDD de la table
	 * @var string
	 */
 	protected $BDDName = false;
 	/**
 	 * Le SQL de structure de la table
 	 * @var string
 	 */
 	protected $structure = false;
 	/**
 	 * Les indexs et leurs cardinalités
 	 * @var array
 	 */
 	protected $indexes = false;
 	/**
 	 * Les champs de la table
 	 * @var array
 	 */
 	protected $fields = false;
 	
 	/**
 	 * Constructeur de la classe
 	 * Si les paramètres ne sont pas spécifiés on débouche sur une exception
 	 * @param $tableName
 	 * @param $BDDName
 	 */
    public function __construct($tableName = false, $BDDName = false) {
    	parent::__construct();
    	if(!$this->tableName){
			if(!$tableName or empty($tableName)){
				throw new Exception('Veuillez specifier un nom de table');
			}
			else{
				$this->tableName = $tableName;
			}
    	}
    	if(!$this->BDDName){
			if(!$BDDName or empty($BDDName)){
				throw new Exception('Veuillez specifier un nom de base de donnée');
			}
			else{
				$this->BDDName = $BDDName;
			}
    	}
    }
    
    /**
     * Destructeur
     */
    public function __destruct(){
        parent::__destruct();
        unset($this->tableName);
        unset($this->BDDName);
        unset($this->structure);
        unset($this->indexes);
        unset($this->fields);
    }
    
 	/**
 	 * Retourne le nom de la BDD pour la construction de la requête
 	 * @return string
 	 */
	public function getBDDName(){
		return $this->BDDName;
	}
    
	/**
	 * Retourne le dump de structure de la table
	 * @return array
	 */
	protected function getDumpStructure(){
		if(!$this->structure){
			$sql = 'SHOW CREATE TABLE '.$this->getTableName();
			$ressource = mysql_load_balanced_query($sql);
			if($ressource and $row = mysql_fetch_assoc($ressource)){
				$this->structure = $row['Create Table'];
			}
		}
		return $this->structure;
	}
    
	/**
	 * Retourne un tableau contenant la liste des champs de la table
	 * (en clef: le nom du champ, en valeur: les propriétés du champ)
	 * @return array
	 */
	public function getFields(){
		if(!$this->fields){
			$sqlFields = 'SHOW COLUMNS FROM '.$this->getTableName();
			$ressourceFields = mysql_load_balanced_query($sqlFields);
			if($ressourceFields){
				while($field = mysql_fetch_assoc($ressourceFields)){
					$this->fields[$field['Field']] = $field;
				}
			}
		}
		return $this->fields;
	}
    
	/**
	 * Créé une table jumelle au niveau de la structure mais vide de données
	 * @return bool
	 */
	protected function createCloneTable(){
		$sourceTableStructure = $this->getDumpStructure();
		$cloneTable = $this->getTableName(true);
		$cloneTableStructure = str_replace('CREATE TABLE `'.$this->getTableName().'`', 'CREATE TABLE `'.$cloneTable.'`', $sourceTableStructure);
		return mysql_load_balanced_query($cloneTableStructure);
	}
	
	/**
	 * Retourne les index d'une table
	 * @param bool $force
	 * @return array
	 */
	public function getIndexes($force = false){
		if(!$this->indexes or $force){
			$sqlIndex = 'SHOW INDEX FROM '.$this->getTableName();
			$ressourceIndex = mysql_load_balanced_query($sqlIndex);
			if($ressourceIndex){
				while($indexData = mysql_fetch_assoc($ressourceIndex)){
					$Key_name = $indexData['Key_name'];
					if(!isset($this->indexes[$Key_name])){
						$this->indexes[$Key_name] = array();
					}
					$this->indexes[$Key_name][] = $indexData;
				}
			}
		}
		return $this->indexes;
	}
	
	/**
	 * Retourne la valeur de l'autoincrement
	 * @return int
	 */
	public function getAutoIncrement(){
		$autoincrement = false;
		$sqlStatus = 'SHOW TABLE STATUS WHERE Name="'.$this->getTableName().'"';
		$ressource = mysql_load_balanced_query($sqlStatus);
		if($ressource and $row = mysql_fetch_assoc($ressource)){
			$autoincrement = $row['Auto_increment'];
		}
		else{
			$autoincrement = -1;
		}
		return $autoincrement;
	}
	
	/**
	 * Retourne les propriétés de l'index primaire de la table
	 * @return string
	 */
	public function getPrimaryIndex(){
		$indexes = $this->getIndexes();
		$unique = false;
		if(isset($indexes['PRIMARY'])){
			$unique = $indexes['PRIMARY'][0];
		}
		return $unique;
	}
	
	/**
	 * fonction qui s'occupe de la maintenance de la table
	 * cette maintenance ne se fera que si la table est a champ primaire unique auto-incrémenté
	 * 	1 - On créé un clone de la table sans données (en cas d'activité durant la maintenance)
	 *  2 - On inverse les noms de table, rendant la table a reparer "inactive"
	 * 	3 - On fait un analyze si $wantAnalyze==true
	 *  4 - On remet les tables en place
	 *  5 - On insert dans la grosse table (réparée) les données inserées dans le clone
	 *  6 - On supprime la table clone
	 * @param boolean $wanAnalyse si on veut faire un analyze sur la table ou pas
	 * @param boolean $rotatedTableName Force le nom de la table "rotationnée"
	 * @param boolean $maintenanceRequest Requete supplémentaire à effectuer une fois la rotation faite
	 * 
	 * ex: le delete sur Visibilité
	 * 
	 * $dateexpiration=date("Y-m-d",strtotime("now -3 day"));	//J-3
	 * $objSQLTable=new SQLTable("Visibilite",$SITE_ID);
	 * $objSQLTable->doMaintenance(false, 'VisibiliteRotated', 'DELETE FROM VisibiliteRotated WHERE VisibiliteRotated.Date<"'.$dateexpiration.'"')
	 * 
	 */
	public function doMaintenance($wantAnalyze=false, $rotatedTableName=false, $maintenanceRequest=false){
		
		//On vérifie d'abord que la table a un champ primaire autoincrémenté
		$autoincrement = $this->getAutoIncrement();
		if($autoincrement>0){
			$table = $this->getTableName();
			$tableClone = $this->getTableName(true);
			if($rotatedTableName!=false){
				$table2Analyse = $rotatedTableName;
			}
			else{
				$table2Analyse = $table.'2Analyse';
			}
			$table2Add = $table.'2Add';
			
			//On crée un clone de la table vide
			if($this->createCloneTable()){
				//On renomme les tables pour mettre le clone a la place de la table source
				$sqlRename = 'RENAME TABLE 
								'.$table.' TO '.$table2Analyse.',
								'.$tableClone.' TO '.$table;
				if(mysql_load_balanced_query($sqlRename)){
					//Si on a une requete de maintenance à faire
					if($maintenanceRequest!=false){
						mysql_load_balanced_query($maintenanceRequest);
					}
					//Si on veut faire un analyse
					if($wantAnalyze==true){
						//Analyse de la table source
						$this->analyseTable($table2Analyse);
					}
					
					//On renomme les tables pour remettre la table source (optimisée) en place
					$sqlRename = 'RENAME TABLE 
									'.$table.' TO '.$table2Add.',
									'.$table2Analyse.' TO '.$table;
					mysql_load_balanced_query($sqlRename);
					
					//On récupère tous les noms de champs excepté la clef primaire
					$fields = $this->getFields();
					$primary = $this->getPrimaryIndex();
					unset($fields[$primary['Column_name']]);
					$fieldsSelect = '`'.implode('`, `', array_keys($fields)).'`';
					
					//On insert les éventuelles données ajouté pendant le traitement
					$sqlInsert = '
						INSERT INTO '.$table.' ('.$fieldsSelect.')
						SELECT '.$fieldsSelect.' FROM '.$table2Add;
					mysql_load_balanced_query($sqlInsert);	
					//On supprime la table d'ajout
					mysql_load_balanced_query('DROP TABLE '.$table2Add);
				}
				else{
					//Si la rotation n'a pas réussie, on vire la table temporaire
					mysql_load_balanced_query('DROP TABLE '.$tableClone);
				}
			}
		}
		elseif($autoincrement == -1){
			throw new Exception('Erreur à la récupération de l\'autoincrément');
		}
		else{
			throw new Exception('La maintenance ne peut s\'effectuer que sur des tables a clef primaire autoincrémentée');
		}
	}
    
	/**
	 * fonction de désactivation des clef primaire (pour faire des gros inserts plus vite)
	 * @return bool
	 */
	protected function disableIndexKeys(){
		$ressource = mysql_load_balanced_query('ALTER TABLE '.$this->getBDDName().'.'.$this->getTableName().' DISABLE KEYS');
		return $ressource;
	}
	
	/**
	 * fonction d'activation des clef primaire (pour faire des gros inserts plus vite)
	 * @return bool
	 */
	protected function enableIndexKeys(){
		$ressource = mysql_load_balanced_query('ALTER TABLE '.$this->getBDDName().'.'.$this->getTableName().' ENABLE KEYS');
		return $ressource;
	}
	
	/**
	 * Lance un "ANALYZE" sur la table
	 * @param string $table
	 * @param string $bdd
	 * @return bool
	 */
	protected function analyseTable($table = false, $bdd = false){
		if(!$bdd){
			$bdd = $this->getBDDName();
		}
		if(!$table){
			$table = $this->getTableName();
		}
		$sql = 'ANALYZE TABLE '.$bdd.'.'.$table;
		$ressource = mysql_load_balanced_query($sql);
		
		return $ressource;
	}
}
?>
