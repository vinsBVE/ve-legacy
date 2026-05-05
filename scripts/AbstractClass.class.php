<?php
require_once(__DIR__ . "/traitement_global/Application.class.php");

require_once(Application::getPathBeginning().'/restricted/lib/LibPath.class.php');

/**
 * @section AbstractClass
 * Superclass of all the views and data elements
 * manages cache
 * - see if caching for the element
 * - see if cache file exists
 * - created the cache if necessary
 */
abstract class AbstractClass {
	/**
	 * element identifier
	 * @var int
	 */
	public $ID;
	/**
	 * @var string
	 */
	public $_language;
	/**
	 * Refers to whether the cache folder exists,
	 * if $isCachable is a true, it does not necessarily mean that the object is cached, just that its cache directory exists
	 */
	protected $isCachable = -1;

	/**
	 * Flag indicating if the initialization from the base went well
	 * @var boolean
	 */
	public $ResValide=true;

	/**
	 * Timer that defines how many minutes more system has to wait before it connects to the database
	 * @var integer
	 */
	protected $connectDBTimer = false;

	/**
	 * Time data loaded from Cache or cache is created based on database
	 */
	protected $_dateCrea = '';

	/**
	 * Type of creation, from Cache or Database
	 */
	public $typeCrea = '';

	public function AbstractClass() {
		$init_from_cache = false;

		if ($this->isCachable() && $this->isCached()) {
			//check if data from cache is valid
			$init_from_cache = $this->InitFromCacheDataOK();
		}

		if (FALSE === $init_from_cache) {
			$this->load_data_from_database();
			$this->createCache();
			$this->_dateCrea = date('Y-m-d H:i:s');
		}

		// add infos for debugging
		$this->addDebugInfo();
		if (!Application::getBDDState() && $this->connectDBTimer > 0) {
			$url = 'NO_URL';
			if(isset($_SERVER['REQUEST_URI'])){
				$url = ' - URL: '.$_SERVER['REQUEST_URI'];
			}
			HTTPStatus(503, false, $this->connectDBTimer);
			include_once Application::getPathBeginning() . '/private/GestionLog.class.php';
			$fp = new GestionLog();
			$fp->init('503_invalid_cacheFile.' . date('Ymd') . '.log', 'Daily', 'a');
			$fp->write($this->_language . ' - ' . get_class($this) . '[' . $this->ID . '] connectDBTimer:(' . $this->connectDBTimer . ') ' . $url, TRUE);
			$fp->close();
		}
	}

	/**
	 * Destruction of all the class variables
	 */
	public function _destructeur(){	}

	/**
	 * a function that takes care of database-connect-timer and caching
	 * it checks if database is up and if data is valid
	 */
	private function load_data_from_database() {
		// database is down
		if(Application::getBDDState()) {

			// data taken from the database is valid and has to be cached
			if($this->InitFromBDDDataOK()) {
				// reset connect database timer
				$this->resetConnectDBTimer();
			}
			else {
				// set connect database timer
				$this->setConnectDBTimer();
			}
		}
		else {
			// set connect database timer
			$this->setConnectDBTimer();
		}

	}

	/**
	 * Function to initialize the element represented by the class from the database
	 * A reimplement in subclasses.
	 * @abstract
	 */
	abstract function InitElementFromBDD();

	/**
	 * checks if the class is cachable
	 * returns boolean
	 */
	private function isCachable(){
	    if($this->isCachable==-1){
	        $this->isCachable = false;
	        $class_name = get_class($this);
	        /** On autorise le cache que sur les classes de type View, Element, HabilleTexteRevival, MostConsultedCatalog */
	        if ((mb_substr($class_name, 0, 7, PROJECT_CHARSET)=='Element' || $class_name=='HabilleTexteRevival' || $class_name=='MostConsultedCatalog')) {
                if (is_dir(Application::getCachePath() . "/" . $class_name)) {
                    $this->isCachable = true;
                }
	        }
	    }
	    return $this->isCachable;
	}

	/**
	 * checks if cache file already exists
	 * returns boolean
	 */
	private function isCached() {
		return (@filesize($this->getCacheFilePath()) > 0 && !Application::getDebug());
	}

	/**
	 * Initialisation de l'element de la base et verification de l'integrite des donnees
	 * @return : Bool Verification de l'integrite des donnees
	 */
	private function InitFromBDDDataOK() {
		//Init the instance from the database
		//empty dataList before being filled with new data
		if(isset($this->_dataList)){
			$this->_dataList = array();
		}
		$this->InitElementFromBDD();

		$this->typeCrea = 'BDD';
		return ($this->checkDataIntegrity());
	}

	/**
	 * function that initialize Element attributes from cache file
	 * returns boolean whether:
	 * - cache data are valid, and;
	 * - rebuild time (if exists) is passed
	 */
	private function InitFromCacheDataOK() {
		//The cache file exists and is valid => loading from cache
		$this->InitElementFromCache();
		$this->typeCrea = 'OBJ';
		return ($this->checkDataIntegrity() && $this->isCacheDelayTimeUp());
	}

	/**
	 * function that determine and sets the time when the system is allowed to recreate a cache
	 */
	private function setConnectDBTimer() {
		if($this->connectDBTimer==false)
		$this->connectDBTimer = 5;
		elseif($this->connectDBTimer == 5)
		$this->connectDBTimer = 10;
		elseif($this->connectDBTimer == 10)
		$this->connectDBTimer = 15;

	}

	/**
	 * resets the timer to false
	 */
	private function resetConnectDBTimer() {

		$this->connectDBTimer = false;
	}

	/**
	 * returns the cache file path
	 */
	private function getCacheFilePath(){
		return Application::getCachePath() . '/' . get_class($this) . '/' . $this->getLanguage() . '/' . LibPath::getSousRepWithId($this->ID) . '/' . $this->ID . '.' . $this->_typeFile;
	}

	/**
	 * Retrieving data by unserializing cache file
	 */
	private function InitElementFromCache(){
        $objectFromCacheFile = unserialize(file_get_contents($this->getCacheFilePath()));

        if(!$objectFromCacheFile){
			$this->createCache();
		} else {
			foreach ($objectFromCacheFile as $test=>$val) {
				if (NULL !== $val) {
					$this->{$test} = $val;
				}
			}
			unset($objectFromCacheFile);
		}
	}

	/**
	 * Fill the cache file with the serialized instance attributes array
	 */
	private function createCache($nomReplace = FALSE) {
		if (!($this->isCachable() || $nomReplace)) {
			return FALSE;
		}

		if (!empty($this->ID) && !preg_match("/" . Application::getSiteId() . "[0-9]{1,2}/", Application::getRealUrlBeginning())) {

			//testof extension table rajouté car defini dans les fils de l'ancien système
			if (!isset($this->ExtensionTable) || $this->ExtensionTable == "") {
				//The temporary class name (for rotation)
				if ($nomReplace) {
					$nomClasseTmp = $nomReplace;
				} else {
					$nomClasseTmp = get_class($this);
				}

				$sousRep 		= LibPath::getSousRepWithId($this->ID);
				$baseDir 		= Application::getCachePath() . '/' . $nomClasseTmp . '/' . $this->getLanguage() . '/' . $sousRep . '/';
				$fichierCache 	= $baseDir.$this->ID . "." . $this->_typeFile;
				$fichierCacheTmp = $fichierCache . ".tmp";

				//If the one characters sub folders doesn't exists
				if(!is_dir($baseDir) and is_dir(Application::getCachePath().'/'.$nomClasseTmp)) {
					$parent = preg_replace('~(.*/)[^/]+/$~', '\1', $baseDir);
					//If parent level doesn't exist
					if(!is_dir($parent)){
						mkdir($parent, 0777, TRUE);
						@chmod($parent, 0777);
					}

					mkdir($baseDir,0777, TRUE);
					@chmod($baseDir, 0777);
				}

				//Clonning the instance to save the attibutes
				$objTemp = clone $this;

				//optionnal inherited function to clean object and save cache space
				unset($objTemp->ResValide);
				unset($objTemp->_typeFile);

				//on ecrit dans un fichier temporaire
				$serializedObject = serialize($objTemp);
				if(file_put_contents($fichierCacheTmp, $serializedObject)){
					@chmod($fichierCacheTmp, 0666);

					//when the tmp cache file is created, rotation
					if(file_exists($fichierCacheTmp)) {
					    $test = exec("mv -f '" . escapeshellcmd($fichierCacheTmp) . "' '" . escapeshellcmd($fichierCache) . "'", $retour, $value);
					}
				}

				unset($objTemp);
			}
		}
	}

	/**
	 * determines the language
	 */
	protected function getLanguage() {
		if (mb_strlen($this->_language, PROJECT_CHARSET) != 2 && mb_strlen($this->_language, PROJECT_CHARSET) != "None") {
			$this->_language = 'En';
		}
		return $this->_language;
	}

	/**
	 * gets the value of ResValide attribute
	 */
	public function getResValide() {
		if (!isset($this->ResValide)) {
			$retour = 1;
		} else {
			$retour = $this->ResValide;
		}
		return $retour;
	}

	/**
	 * The function called a recovery and the creation of a cache
	 * whose purpose is to verify that the data are correct
	 * for example, a product element must have its valid attribute RefSociete
	 * Here is the attribute check ResValide
	 */
	public function checkDataIntegrity() {
		return $this->getResValide();
	}

	/**
	 * checks if file cache's timer is up ( returns true is the rebuild date is not reached yet = we have to wait)
	 */

	private function isCacheDelayTimeUp() {
		// timer is not set at all
		if (!$this->connectDBTimer){
			// timer is set and time is up
			return TRUE;
		} else {
			// connectDBTimer is set, so it means that the cache file is corrupted
			//is it time to retry to rfresh the cache?
			if ((filemtime($this->getCacheFilePath()) + ($this->connectDBTimer*60)) > time()) {
				return TRUE;
			}
		}
		return FALSE;
	}

	private function addDebugInfo() {
		// add infos for debugging
		if (Application::getContext() == 'DEV' && Application::getDebug()) {
			$NomClasse = get_class($this);
			$classBackTrace = debug_backtrace();
			$className = $classParent = $title = $classStatus = '';
			$instanceLine = $instanceFile = '';
			$instanceArgs = array();
			foreach($classBackTrace as $class => $content){
				// ignore non class or AbstractClass or AbstractElement
				if(!isset($content['class']) /*|| preg_match('¤Abstract(Element|Class)¤',$content['class'])*/){
					continue;
				}
				// while instanceof $NomClasse
				if(isset($content['object']) && get_class($content['object'])==$NomClasse){
					$instanceLine = $content['line'];
					$instanceFile = preg_replace('¤/home/dirind/www/dev[^/]+/¤','',htmlspecialchars($content['file'],ENT_NOQUOTES, PROJECT_CHARSET));
					$instanceArgs = $content['args'];
				}
				else
				{
					// case of createObject
					if ($content['function']=='createObject') {
						$instanceLine = $content['line'];
						$instanceFile = preg_replace('¤/home/dirind/www/dev[^/]+/¤','',htmlspecialchars($content['file'],ENT_NOQUOTES, PROJECT_CHARSET));
						$className = 'createObject(';
						$instanceArgs = $content['args'];
					} else {
						$className = 'new ' . $NomClasse.'(';
					}
					// build var display
					$vars = array();
					foreach($instanceArgs as $var){
						$vars[] = LogManager::colorObject($var);
					}
					$className .= implode(', ',$vars).')';
					// build status
					if ($this->isCachable() && $this->isCached()) {
						$classStatus = '<a href="/private/dumpCache.php?cachefile=' . $this->getCacheFilePath().'" title="'.$this->getCacheFilePath().'">dump cache</a>';
					} else {
						$classStatus = 'no cache';
					}
					// leave loop
					break;
				}
			}
			// build tooltip
			$title = 'Parent: '.$instanceFile
			.'<br/>line: '.$instanceLine
			.'<br/>create from: '.$this->typeCrea.', date: '.$this->_dateCrea
			;
			// build row to display
			$row = '<span class="toTipTip" title="'.htmlentities($title, ENT_COMPAT, PROJECT_CHARSET).'">'.$className."</span> -> ".$classStatus;
			// record row in display list
			Application::addDebugObject($row);
		} //context = dev
	}

	public function MakeCache($do_ftp_sync=true,$nomReplace=false){

		//empty dataList before being filled with new data
		if (isset($this->_dataList)) {
			$this->_dataList = array();
		}

		//Init the instance from the database
		$this->InitElementFromBDD();

		//Checking the data integrity before writing the cache
		if ($this->checkDataIntegrity() and Application::getBDDState()) {
			$this->createCache($nomReplace);
		}
	}
}
?>
