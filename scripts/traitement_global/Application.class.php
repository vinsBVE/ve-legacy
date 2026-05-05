<?php
require_once '/home/dirind/www/www/ve_ng/ve-commons/configs/environment.inc.php';

if ('PROD' !== CONTEXT) {
    define('MINIMUM_ALLOWED_LOG_LEVEL', 'DEBUG');
} else {
    define('MINIMUM_ALLOWED_LOG_LEVEL', 'ERROR');
}

// Require globaux.
require_once VE_COMMONS_PATH . 'core/util/collections/TypedArrayList.class.php';
require_once VE_COMMONS_PATH . 'core/util/collections/TypedMap.class.php';
require_once VE_COMMONS_PATH . 'core/util/validators/ParametersValidator.class.php';
require_once VE_COMMONS_PATH . 'core/util/type/TypeCaster.class.php';
require_once VE_COMMONS_PATH . 'core/util/views/TreeModel.class.php';
require_once VE_COMMONS_PATH . 'core/context/WebContextManagerImpl.class.php';
require_once VE_COMMONS_PATH . 'core/context/BatchContextManagerImpl.class.php';
require_once VE_COMMONS_PATH . 'core/ioc/IOCManager.class.php';

require_once '/home/dirind/www/www/lib/image/ImageProcessingManager.class.php';
require_once '/home/dirind/www/www/lib/LogManager/LogManager.class.php';
require_once '/home/dirind/www/www/lib/company/CompanyManager.class.php';
require_once '/home/dirind/www/www/lib/element/ElementManager.class.php';
require_once '/home/dirind/www/www/lib/kwref/KwrefPositionManager.class.php';
require_once '/home/dirind/www/www/lib/Request/ValidateWebSiteManager.class.php';
require_once '/home/dirind/www/www/lib/Request/ValidateEmailAddressManager.class.php';
include_once '/home/dirind/www/www/const/application.const.php';

/**
 * @addtotheme Application
 * Static class witch regroup :
 * - all the global variables
 * - all objects linked to the current page execution
 * - all objects created by the createObject() method
 */
class Application
{

    //Site main global constants
    private static   $_siteCommonId = array('di' => 1, 'ae' => 2, 'ne' => 3, 'me' => 4, 'ag' => 6, 'ar' => 7);
	protected static $siteId;					//$SITE_ID
	protected static $siteName;					//$SITE_NAME
	//VE environment global constants (+ color)
	protected static $isVeEnvironmentConstsInitialised = FALSE;
	protected static $siteLabel; 				//$SITE_LABEL
	protected static $emptyCatId;				//$CAT_AUCUNE
	protected static $siteBgColor;				//$SITE_BGCOLOR
	protected static $siteFgColor; 				//$SITE_FGCOLOR
	protected static $siteLnkColor; 			//$SITE_LNKCOLOR
	protected static $siteLnkHover;				//$SITE_LNKHOVER
	protected static $siteGray;					//$SITE_GRAY
	protected static $siteLightGray;			//$SITE_LIGHTGRAY
	protected static $siteDarkGray;				//$SITE_DARKGRAY
	//Others global constants
	protected static $context; 					//$CONTEXT
	protected static $language = NULL;			//$l
	protected static $isSearchEngine = NULL;	//$MOTEUR_DE_RECHERCHE
	protected static $_enableSolrSearch = TRUE; //Activation recherche Solr
	protected static $isNewVisitor = NULL;		//$je_suis_nouveau
	protected static $scriptUri = NULL; 		//$SCRIPT_URI L'URI qui a été fourni pour accéder à cette page
	protected static $queryString = NULL; 		//$QUERY_STRING La chaîne de requête, si elle existe, qui est utilisée pour accéder à la page.
	protected static $hostName = NULL; 			//$HOSTNAME
	protected static $sqlServerName = NULL;		//Nom du serveur sql cible
	protected static $debug = NULL; 			//$DEBUG
	protected static $requestType = NULL; 		//$TypeDem
	protected static $testConfig = NULL; 		//$config_test
	protected static $databaseContext = NULL;	//$CONTEXTE_BDD
	protected static $doProcess = NULL;			//$traitement
	protected static $visitorType = NULL; 		//$TypeVis
	protected static $showReport = FALSE; 		//$AFFICH_REPORT
	protected static $visitsProducts = FALSE;	//$produits_visites
	protected static $script = FALSE; 			//$script
	protected static $countryNameList = array();//$country name array
	protected static $catSousCatToLog = '';		//$catSousCatToLog
	protected static $onDelete = FALSE;			//$onDelete
	//Linked objects
	protected static $page = FALSE;
	protected static $visitor = FALSE;			//$_VISITOR
	protected static $noteDebug = FALSE;		//$NoteDebug
	protected static $currentUrlTool = FALSE;	//$objUrl
	protected static $queryTest = FALSE;		//$objAnalyseRequete
	//Created objects
	protected static $createdObjects = array();
	protected static $createdObjectsCount = array();
	protected static $areAllCreatedObjectsValid = TRUE;
	protected static $debugObject = array();
	//Url global contants
	protected static $isUrlConstsInitialised = FALSE;
	protected static $urlBeginning; 			//$DEBUT_URL
	protected static $urlMiddle; 				//$MILIEU_URL
	protected static $urlEnd; 					//$FIN_URL
	protected static $realUrlBeginning; 		//$VRAI_DEBUT
	protected static $validUrlBeginning; 		//$DEBUT_URL_PROD
	protected static $productCompaniesDeprecatedList = FALSE;
	protected static $cachableClasses = FALSE;
	protected static $elementListGeoAreaByCompany = FALSE;
	public static $tableIndex = array();
	protected static $isCron = FALSE;			//boolean $isCron
	private static $_bddState = TRUE;			//boolean $_bddState
	private static $_httpStatus = FALSE;		//boolean $_httpStatus   The "custom" httpStatus returned (FALSE = 200)
    private static $_imageProcessingManager = NULL; // Manager des images.
    private static $_logManager = NULL; // Manager des logs.
    private static $_companyManager = NULL; // Manager des sociétés.
    private static $_kwrefPositionManager = NULL; // Manager des kwrefs positions.
    private static $_validateWebSiteManager = NULL; // Manager de la validation de site web.
    private static $_validateEmailAddressManager = NULL; // Manager de la validation de l'adresse email.
    private static $_cacheManager = NULL; // Manager de cache registre.
    private static $_labelManager = NULL; // Manager de gestion des traductions.
    private static $_httpClientManager = NULL; // Manager de gestion des clients Http.
    private static $_elementManager = NULL; // Manager de gestion des éléments.
    private static $_objectCache = NULL;

    /**
     * Définit l'ip du visiteur.
     *
     * @var string
     */
    private static $_visitorIp = NULL;

	/**
	 * Application is a static class and it must not be instanciated
	 */
	protected function __construct()
    {

    }


	/*
	 * Function returning the ElementListGeoAreaByCompany
	 */
	public static function filterDataListOnCountry($sourceDatalist, $VisitorCountryId, $sourceDataListFirstLevelCompanyKeyName = FALSE)
    {
		if (!self::$elementListGeoAreaByCompany)
        {
			include_once self::getPathBeginning() . '/scripts/Element/ElementList/ElementListGeoAreaByCompany.class.php';
			self::$elementListGeoAreaByCompany = new ElementListGeoAreaByCompany();
		}

		return self::$elementListGeoAreaByCompany->filterDataList($sourceDatalist, $VisitorCountryId, $sourceDataListFirstLevelCompanyKeyName);
	}


	/**
	 * @param string $siteId
	 */
	public static function setSiteId($siteId)
    {
		$isSet = FALSE;
		if (in_array($siteId, array('di', 'ne', 'ae', 'me', 'ag', 'ar'))) {
			self::$siteId = $siteId;
			$isSet = TRUE;
		} else {
			self::$siteId = FALSE;
			$isSet = FALSE;
		}
		return $isSet;
	}

	/**
	 * @param string $siteLabel
	 */
	public static function setSiteLabel($siteLabel)
    {
		$isSet = FALSE;
		if (in_array($siteLabel, array('ArchiExpo', 'DirectIndustry', 'NauticExpo', 'MedicalExpo', 'AgriExpo', 'AeroExpo'))) {
			self::$siteLabel = $siteLabel;
			$isSet = TRUE;
		} else {
			self::$siteLabel = FALSE;
			$isSet = FALSE;
		}
		return $isSet;
	}


	/**
	 * stringToUpper
	 * Convert string with somes special characters
	 * in string to upper
	 * @param string $string
	 */
	public static function stringToUpper($string) {
        $string = str_replace(
            ApplicationConst::$arraySpecialCharactersToLower,
            ApplicationConst::$arraySpecialCharactersToUpper,
            $string
       );
        return mb_strtoupper($string, PROJECT_CHARSET);
    }

	/**
	 * stringToUpper
	 * Convert string with somes special characters
	 * in string to upper
	 * @param string $string
	 */
    public static function stringToLower($string) {
        $string = str_replace(
            ApplicationConst::$arraySpecialCharactersToUpper,
            ApplicationConst::$arraySpecialCharactersToLower,
            $string
       );
        return mb_strtolower($string, PROJECT_CHARSET);
    }

	public static function setSqlServerName($sql_server) {
		if ($sql_server != self::$sqlServerName) {
			if (is_numeric($sql_server)) {
				$sql_server = self::getSiteId().$sql_server.".".self::getSiteLabel().".com";
			}
			else if (mb_strpos($sql_server, ".", 0, PROJECT_CHARSET) === FALSE) {
				$sql_server = $sql_server.".".self::getSiteLabel().".com";
			}
			self::$sqlServerName = $sql_server;
		}
	}

	public static function getSqlServerName() {
		if (!self::$sqlServerName) {
			self::setSqlServerName("sql");
		}
		return self::$sqlServerName;
	}

	/**
	 * @return string Retourne un des ids suivants : ne, me, di, ae, ag, ar.
	 */
	public static function getSiteId()
    {
		if (NULL === self::$siteId) {
            self::$siteId = WebContextManagerImpl::getSiteId();
		}

		return self::$siteId;
	}

    public static function getSiteCommonId()
    {
        $legacyId = self::getSiteId();
        return self::$_siteCommonId[$legacyId];
    }

	/**
	 * @param string $siteName
	 * @return bool
	 */
	public static function setSiteName($siteName)
    {
		if ($siteName == 'www' || preg_match('/dev[a-z]/', $siteName) > 0) {
			self::$siteName = $siteName;
			$isSet = TRUE;
		} else {
			self::$siteName = FALSE;
			$isSet = FALSE;
		}
		return $isSet;
	}

	/**
	 * @param string $catSousCatToLog
	 */
	public static function setCatSousCatToLog($catSousCatToLog)
    {
		self::$catSousCatToLog = $catSousCatToLog;
	}

	/**
	 * @return string
	 */
	public static function getCatSousCatToLog()
    {
		return self::$catSousCatToLog;
	}

	/**
	 * @param bool $onDelete
	 */
	public static function setOnDelete($onDelete)
    {
		self::$onDelete = $onDelete;
	}

	/**
	 * @return bool
	 */
	public static function getOnDelete()
    {
		return self::$onDelete;
	}

	/**
     * @deprecated Attention, cette méthode retourne en fait le sous-domaine !
     *
	 * @return string
	 */
	public static function getSiteName()
    {
        if (NULL === self::$siteName) {
			if (self::isSetServerVariable('HTTP_HOST')) {
				$httpHost = self::getServerValue('HTTP_HOST');
				list($urlBeginning, $urlMiddle, $urlEnd) = self::splitHost($httpHost);
				$splitedUrlBeginning = explode('.', $urlBeginning);
				if (count($splitedUrlBeginning) > 1 && $urlBeginning != 'src.img') {
				   $urlBeginning = $splitedUrlBeginning[0];
				}
				if (preg_match('/www|'.self::getSiteId().'[0-9]{1,2}|admin|pdf|news|classified|worker|src/', $urlBeginning)) {
	    			self::$siteName = 'www';
	    		} else {
	    			self::$siteName = $urlBeginning;
	    		}
			}
		}
		return self::$siteName;
	}

	/**
	 * @return string
	 */
	public static function getPathBeginning()
    {
		return '/home/dirind/www/www';
	}

	/**
	 * Initialise the VirtualExpoEnvironment global constants
	 */
	protected static function initVeEnvironmentConsts()
    {
		if (self::$isVeEnvironmentConstsInitialised === FALSE) {
			$veEnvironmentConstsBySiteId = array();
			require_once self::getPathBeginning() . '/const/veEnvironment.const.php';
			self::$siteLabel     = $veEnvironmentConstsBySiteId[self::getSiteId()]['SITE_LABEL'];
			self::$emptyCatId    = $veEnvironmentConstsBySiteId[self::getSiteId()]['CAT_AUCUNE'];
			self::$siteBgColor   = $veEnvironmentConstsBySiteId[self::getSiteId()]['SITE_BGCOLOR'];
			self::$siteFgColor   = $veEnvironmentConstsBySiteId[self::getSiteId()]['SITE_FGCOLOR'];
			self::$siteLnkColor  = $veEnvironmentConstsBySiteId[self::getSiteId()]['SITE_LNKCOLOR'];
			self::$siteLnkHover  = $veEnvironmentConstsBySiteId[self::getSiteId()]['SITE_LNKHOVER'];
			self::$siteGray      = $veEnvironmentConstsBySiteId[self::getSiteId()]['SITE_GRAY'];
			self::$siteLightGray = $veEnvironmentConstsBySiteId[self::getSiteId()]['SITE_LIGHTGRAY'];
			self::$siteDarkGray  = $veEnvironmentConstsBySiteId[self::getSiteId()]['SITE_DARKGRAY'];
			self::$isVeEnvironmentConstsInitialised = TRUE;
		}
	}

	/**
	 * @return string
	 */
	public static function getSiteLabel()
    {
		self::initVeEnvironmentConsts();
		return self::$siteLabel;
	}

	/**
	 * @return string
	 */
	public static function getEmptyCatId()
    {
		self::initVeEnvironmentConsts();
		return self::$emptyCatId;
	}

	/**
	 * @return string
	 */
	public static function getSiteBgColor()
    {
		self::initVeEnvironmentConsts();
		return self::$siteBgColor;
	}

	/**
	 * @return string
	 */
	public static function getSiteFgColor()
    {
		self::initVeEnvironmentConsts();
		return self::$siteFgColor;
	}

	/**
	 * @return string
	 */
	public static function getSiteLnkColor()
    {
		self::initVeEnvironmentConsts();
		return self::$siteLnkColor;
	}

	/**
	 * @return string
	 */
	public static function getSiteLnkHover()
    {
		self::initVeEnvironmentConsts();
		return self::$siteLnkHover;
	}

	/**
	 * @return string
	 */
	public static function getSiteGray()
    {
		self::initVeEnvironmentConsts();
		return self::$siteGray;
	}

	/**
	 * @return string
	 */
	public static function getSiteLightGray()
    {
		self::initVeEnvironmentConsts();
		return self::$siteLightGray;
	}

	/**
	 * @return string
	 */
	public static function getSiteDarkGray()
    {
		self::initVeEnvironmentConsts();
		return self::$siteDarkGray;
	}

	/**
	 * @return string
	 */
	public static function getContext()
    {
		if (NULL === self::$context) {
		    $context = getenv('CONTEXT');
		    if (!empty($context)) {
		        self::$context = $context;
		    } else {
		        self::$context = 'PROD';
		    }
		}
		return self::$context;
	}

    /**
     * @return string
     */
    public static function getLanguage()
    {
        if (NULL === self::$language) {
            // Anglais par défaut.
            self::$language = 'En';

            if(self::getRequestParameterValue("l") !== NULL) {
                // Si le paramètre d'url "l" est renseigné, on l'utilise.
                self::$language = self::getRequestParameterValue("l");

            } elseif(self::isSetCookieVariable("l") && TRUE === self::isBackoffice()) {
                // Si le cookie "l" est renseigné, on l'utilise.
                self::$language = self::getCookieValue("l");

            } elseif (self::isSetServerVariable('HTTP_HOST')) {
                // Si on est en contexte WEB.
                self::$language = WebContextManagerImpl::getLanguage();
            }
        }
        return self::$language;
    }

	/**
	 * @return string
	 */
	public static function getHostName()
    {
		if (NULL === self::$hostName) {
			include_once self::getPathBeginning() . '/restricted/lib/PHPExec.class.php';
			$hostName = trim(PHPExec::run('hostname', $output, $return_var));
			self::$hostName = $hostName;
		}
		return self::$hostName;
	}

	/**
	 * @return string
	 */
	public static function getScriptUri()
    {
		if (NULL === self::$scriptUri) {
			self::$scriptUri = self::getServerValue('SCRIPT_URI');
		}
		return self::$scriptUri;
	}

	/**
	 * @return string
	 */
	public static function getQueryString()
    {
		if (NULL === self::$queryString) {
			self::$queryString = self::getServerValue('QUERY_STRING');
		}
		return self::$queryString;
	}

	public static function setDebug($value)
    {
		self::$debug = $value;
	}

	/**
	 * @return string
	 */
	public static function getDebug()
    {
	    if (NULL == self::$debug || (self::$debug === FALSE)) {
			self::$debug = FALSE;
			include_once Application::getPathBeginning(). '/restricted/lib/LibVisiteur.php';
			if (self::isSetRequestParameter('DEBUG') && LibVisiteur::isRestrictedVisitor()) {
				if (self::getRequestParameterValue('DEBUG') == 1) {
					self::$debug = TRUE;
				}
			}
		}
		return self::$debug;
	}

	/**
	 * @return string
	 */
	public static function getRequestType()
    {
		if (NULL === self::$requestType) {
			self::$requestType = self::getRequestParameterValue('TypeDem');
		}
		return self::$requestType;
	}

        /**
         *
         * @param type $key
         */
        public static function getViewedContentTypeByKey($key)
        {
            $defaultVisitTrackingService = self::getIocComponent('DefaultVisitTrackingService');
            $viewedContentTypeBean       = $defaultVisitTrackingService->getViewedContentTypeByKey(self::getContextBean(), $key);
            if (FALSE === ($viewedContentTypeBean instanceof ViewedContentTypeBean)) {
                throw new InformationSystemException(__CLASS__, __FUNCTION__, sprintf('Impossible de trouver le ViewContentType liée à la cle "%s"', $key));
            }

            return (int) $viewedContentTypeBean->getId();
        }

	/**
	 * tronquerChaineDeCaractere
	 * Récupere les n premier caractère d'une chaine grace à la limite
	 * fournit par le parametre longueur
	 * @param string $chaine
	 * @param integer $longueur
	 */
	public static function tronquerChaineDeCaratere($chaine, $longueur)
	{
	    if (mb_strlen($chaine, PROJECT_CHARSET)>=$longueur) {
                // Met la portion de chaine dans $chaine
                $chaine = mb_substr($chaine, 0, $longueur, PROJECT_CHARSET);
                // position du dernier espace
                $espace = mb_strrpos($chaine, " ", 0, PROJECT_CHARSET);
                // test si il ya un espace
                if ($espace) {
                    // si ya 1 espace, coupe de nouveau la chaine
                    $chaine = mb_substr($chaine, 0, $espace, PROJECT_CHARSET);
                }
                // Ajoute ... à la chaine
                $chaine .= '...';
            }

	    return $chaine;
	}

	/**
	 * @return string
	 */
	public static function getVisitorType()
    {
		//@todo put in Visiteur class ?
		if (NULL === self::$visitorType) {
			$visitorType = NULL;
			if (self::getSiteId() != 'di' && 'me' != self::getSiteId()) {
				if (self::isSetRequestParameter('TypeVis')) {
                    $visitorType = self::getRequestParameterValue('TypeVis');
				} elseif (self::isSetCookieVariable('TypeVis')) {
                    $visitorType = self::getCookieValue('TypeVis');
				}
			} else {
                $visitorType = self::getCookieValue('TypeVis');
            }

			self::$visitorType = $visitorType;
		}
		return self::$visitorType;
	}

	/**
	 * @return bool
	 */
	public static function isSearchEngine()
    {
        if (NULL === self::$isSearchEngine) {
            if (self::isSetRequestParameter('MDR')) {
                self::$isSearchEngine = TRUE;
            } else {
                self::$isSearchEngine = self::getVisitor()->isSearchEngine();
            }
        }

        return self::$isSearchEngine;
	}

	/**
	 * Retourne l'état de la recherche Solr
	 * @return bool
	 */
	public static function getStatusSolrSearch()
    {
		return self::$_enableSolrSearch;
	}

	/**
	 * Active ou désactive la recherche Solr
	 * @param bool
	 * @return bool
	 */
	public static function setStatusSolrSearch($bool = FALSE)
    {
		if (is_bool($bool)) {
			self::$_enableSolrSearch = $bool;
			return TRUE;
		} else {
			return FALSE;
		}
	}
	/**
	 * @return bool
	 */
	public static function isNewVisitor()
    {
		if (NULL === self::$isNewVisitor) {
			self::$isNewVisitor = self::getVisitor()->isNewVisitor();
		}
		return self::$isNewVisitor;
	}

	/**
	 * @return string
	 */
	public static function getShowReport()
    {
		if (self::$showReport === FALSE) {
			self::$showReport = NULL;
			if (self::getContext() != 'DEV') {
				if (self::isSetRequestParameter('AFFICH_REPORT')) {
					self::$showReport = self::getRequestParameterValue('AFFICH_REPORT');
				}
			} else {

				if (!self::isSetRequestParameter('AFFICH_REPORT')) {
					self::$showReport = 'NoteDebug';
				} else {
					self::$showReport = self::getRequestParameterValue('AFFICH_REPORT');
				}
			}
		}
		return self::$showReport;
	}

	public static function getCachePath()
    {
		return Application::getPathBeginning().'/cache_'.Application::getSiteId();
	}

	public static function getCachableClasses()
    {
		//list not saved yet
		if (!self::$cachableClasses) {
			$list = scandir(Application::getCachePath());
			foreach ($list as $i=>$item) {
				if ((mb_substr($item, 0, 4, PROJECT_CHARSET)=='View' or mb_substr($item, 0, 7, PROJECT_CHARSET)=='Element' or $item=='HabilleTexteRevival' or $item=='MostConsultedCatalog')) {
					$cachableClassesArray[$item]=$item;
				}
			}
			self::$cachableClasses = $cachableClassesArray;
		}
		return self::$cachableClasses;
	}

	/**
	 * @return bool
	 */
	public static function isTestConfig()
    {
		if (NULL === self::$testConfig) {
			self::$testConfig = TRUE;
			if (self::getContext() != 'DEV') {
				if (preg_match("/62\.147\.173\.58/", self::getVisitorIp()) != '1') {
					self::$testConfig = FALSE;
				}
			}
		}
		return self::$testConfig;
	}

	/**
	 * @return array
	 */
	public static function getVisitsProducts()
    {
		if (self::$visitsProducts === FALSE) {
			self::$visitsProducts = NULL;
			if (self::isSetRequestParameter('produits_visites')) {
				self::$visitsProducts = explode(',', self::getRequestParameterValue('produits_visites'));
			}
		}
		return self::$visitsProducts;
	}

	/**
	 * @return string
	 */
	public static function getDatabaseContext()
    {
		if (NULL === self::$databaseContext) {
			$script = self::getCurrentUrlTool()->getScript();
			if ($script === FALSE) {
                            $script = self::getCurrentUrlTool()->getRequestUrl();
			}
			preg_match_all("/\//", $script, $tok);
			$nbSlash = count($tok[0]);
			self::$databaseContext = 'ADMIN';
			if (preg_match('/\/scripts/', $script) || $nbSlash == 1) {
				self::$databaseContext = 'WWW';
			}
		}
		return self::$databaseContext;
	}

	/**
	 * @return string
	 */
	public static function getScript()
    {
            if (FALSE === self::$script) {
                $script = self::getCurrentUrlTool()->getScript();
                if (FALSE === $script) {
                    $script = self::getUrl();
                }
                self::$script = $script;
            }
            return self::$script;
	}

	/**
	 * @return bool
	 */
	public static function doProcess()
    {
        if (NULL === self::$doProcess) {
            self::$doProcess = TRUE;
            if (FALSE === self::getCurrentUrlTool()->getScript()) {
                self::$doProcess = FALSE;
            } else {
                $scriptPath = self::getPathBeginning() . '/'.self::getScript();
                if (!file_exists($scriptPath)) {
                    self::$doProcess = TRUE;
                }
            }
        }
        return self::$doProcess;
	}

	/**
	 * @return string
	 */
	public static function getUrl()
    {
		return self::getCurrentUrlTool()->getRequestUrl();
	}

	/**
	 * @return string
	 */
	public static function getScriptPath()
    {
            $scriptPath = FALSE;
            if (self::getScript()) {
                $scriptPath = self::getPathBeginning().self::getScript();
            }

            return $scriptPath;
	}

    /**
     * @return array
     */
    public static function getAllLanguage($withExtendedLanguage = FALSE)
    {
        if (!class_exists('ApplicationConst'))
        {
            include_once self::getPathBeginning() . '/const/application.const.php';
        }

        $languageList = ApplicationConst::$LangArray;
        if (TRUE === $withExtendedLanguage) {
            foreach (LanguageEnum::getExtendedLanguages() as $extendedLanguage) {
                $languageList[] = ucfirst($extendedLanguage);
            }
        }

        return $languageList;
    }

    public static function getOrderedLanguages($withExtendedLanguage = FALSE)
    {
        $languages = Application::getAllLanguage($withExtendedLanguage);
        array_unshift($languages, Application::getLanguage());
        return array_values(array_unique($languages));
    }

	/**
	 * @return string
	 */
	public static function getBaseW2Ai()
    {
		if (!class_exists('PasswordConst'))
        {
			include_once self::getPathBeginning() . '/const/password.const.php';
		}

		return PasswordConst::$basew2ai;
	}

	/**
	 * @return string
	 */
	public static function getWOutSourcing()
    {
		if (!class_exists('PasswordConst')) {
			include_once self::getPathBeginning() . '/const/password.const.php';
		}
		return PasswordConst::$wOutSourcing;
	}



	/**
	 * @return string
	 */
	public static function getLogPath()
    {
		if (!class_exists('ApplicationConst')) {
			include_once self::getPathBeginning() . '/const/application.const.php';
		}
		return ApplicationConst::$logPath;
	}

	/**
	 * @return string
	 */
	public static function getTmpPath()
    {
		if (!class_exists('ApplicationConst')) {
			include_once self::getPathBeginning() . '/const/application.const.php';
		}
		return ApplicationConst::$tmpPath;
	}

	/**
     * Retourne le tld corresonsdant à la langue courante.
     *
     * @param mixed $useCurrentLanguage La langue à utiliser.
     *  = TRUE will return the current language
     *  = string will return the language described by the string
     *  = empty/FALSE will return the whole array
     *
     * @deprecated since version 2.x.x (cf. HostsService).
     *
     * @return array
     */
    public static function getDomainByLanguage($useCurrentLanguage = FALSE)
    {
        if (FALSE === class_exists('ApplicationConst')) {
            include_once self::getPathBeginning() . '/const/application.const.php';
        }

        if ($useCurrentLanguage === TRUE) {
            return ApplicationConst::$domainByLanguage[Application::getLanguage()];
        } else if (is_string($useCurrentLanguage)) {
            return ApplicationConst::$domainByLanguage[$useCurrentLanguage];
        }

        return ApplicationConst::$domainByLanguage;
    }

    /**
      * Retourne correspondance langue => tld.
     *
     * @deprecated since version 2.x.x (cf. HostsService).
     *
     * @return array
     */
    public static function getLanguageByExtension()
    {
        if (!class_exists('ApplicationConst')) {
            include_once self::getPathBeginning() . '/const/application.const.php';
        }

        return ApplicationConst::$languageByExtension;
    }

	/**
	 * @return array
	 */
	public static function getElementViewLinks()
    {
		$elementViewLinks = FALSE;
		include_once self::getPathBeginning() . '/const/elementViewLinks.const.php';
		return $elementViewLinks;
	}

	/**
	 * Unique instances accessors
	 */

	/**
	 * @return AbstractPage
	 */
	public static function getPage()
    {
        if (FALSE === self::$page) {
			$pageClassPath = self::getCurrentUrlTool()->getPageClassPath();
            if (is_file($pageClassPath)) {
				include_once $pageClassPath;
				$className = self::getCurrentUrlTool()->getPageClassName();
				if (class_exists($className)) {
					self::$page = new $className;
					self::$page->init();
				}
			}
			if (FALSE === self::$page) {
				self::executeRedirection();
			}
		}
		return self::$page;
	}

        /**
         * Retourne le nom de domain courant de l'utilisateur.
         *
         * @return string
         */
        public static function getDomain() {
            // On récupère le contextBean en mode WEB ou CRON.
            $contextBean = self::getContextBean();
            return $contextBean->getDomain() . "." . $contextBean->getTld();
        }

        /**
         * Retourne le label manager.
         *
         * @return LabelManager
         */
        public static function getLabelManager()
        {
            if (NULL === self::$_labelManager) {
                self::$_labelManager  = self::getIocComponent('LabelManager');
            }
            return self::$_labelManager;
        }


        /**
         * Retourne le HttpClientManager.
         *
         * @return HttpClientManager
         */
        public static function getHttpClientManager()
        {
            if (NULL === self::$_httpClientManager) {
                self::$_httpClientManager  = self::getIocComponent('HttpClientManager');
            }
            return self::$_httpClientManager;
        }

        /**
         * Retourne un composant de cache.
         *
         * @return Mixed
         */
        public static function getObjectCache()
        {
            if (NULL === self::$_objectCache) {
                $objectCacheManager = Application::getIocComponent('DataContainerMemcached');
                self::$_objectCache = $objectCacheManager->getObjectCache();
            }

            return self::$_objectCache;
        }

        /**
         * Retourne un composant de L'ioc.
         *
         * @param string $componentsName Nom du composent demander.
         *
         * @return Mixed
         */
        public static function getIocComponent($componentsName)
        {
            $IOCWebCacheContainer = IOCManager::getContainerInstance();
            return $IOCWebCacheContainer->getComponent($componentsName);
        }

        /**
         * Retourne le visiteur courant.
         *
         * @return Visiteur
         */
        public static function getVisitor() {
            if (FALSE === self::$visitor) {
                include_once self::getPathBeginning() . '/scripts/Visiteur.class.php';
                include_once self::getPathBeginning() . '/lib/Manager/HttpSessionManager.class.php';
                include_once self::getPathBeginning() . '/lib/Manager/LocalisationManager.class.php';
                $IOCWebCacheContainer   = IOCManager::getContainerInstance();
                $httpSessionService     = $IOCWebCacheContainer->getComponent('DefaultHttpSessionService');
                $locationService        = $IOCWebCacheContainer->getComponent('LocationService');
                $cookieHelper           = $IOCWebCacheContainer->getComponent('CookieHelper');
                $countryService         = $IOCWebCacheContainer->getComponent('CountryService');
                $errorManager           = $IOCWebCacheContainer->getComponent('ErrorManager');
                $dataContainerMemcached = $IOCWebCacheContainer->getComponent('DataContainerMemcached');
                $httpSessionManager     = new HttpSessionManager($httpSessionService);
                $localisationManager    = new LocalisationManager($locationService, $cookieHelper, $countryService);

                $ip     = self::getVisitorIp();
                $siteId = self::getSiteCommonId();
                $domain = self::getDomain();

                self::$visitor = new Visiteur(self::getContextBean(), $httpSessionManager, $localisationManager, $errorManager,  $ip, $siteId, $domain, self::getLanguage(), $dataContainerMemcached);
            }

            return self::$visitor;
        }

	/**
	 * @return NoteDebug
	 */
	public static function getNoteDebug()
    {
        if (self::$noteDebug === FALSE) {
            include_once self::getPathBeginning() . '/private/patch/Note.class.php';
            include_once self::getPathBeginning() . '/scripts/cookies.fun.php';
            $do = (self::getShowReport() == 'NoteDebug' && !self::isSetRequestParameter('__PDF__'));
            self::$noteDebug = new NoteDebug(make_fin_url(self::getLanguage(), self::getSiteId()), self::getSiteId(), $do);
            self::$noteDebug->AffWiki = ((self::$noteDebug->AffWiki || self::getShowReport() == 'NoteDebug' || mb_strpos(self::getServerValue('REQUEST_URI'), "/private/", 0, PROJECT_CHARSET) !== FALSE) && !self::isSetRequestParameter('__PDF__'));
        }
        return self::$noteDebug;
	}

	/**
	 * @return UrlTool
	 */
	public static function getCurrentUrlTool()
    {
        if (self::$currentUrlTool === FALSE) {
            include_once self::getPathBeginning() . '/scripts/UrlTool.class.php';
            self::$currentUrlTool = new UrlTool();
            self::$currentUrlTool->replace_url();
            self::$currentUrlTool->init();
        }
        return self::$currentUrlTool;
	}

    /**
     * Retourne un viewedContentBean via le type de source et l'identifiant de l'element.
     *
     * @param string $sourceType Type de source.
     *
     * @return integer
     */
    public static function getElementTypeIdBySourceType($sourceType)
    {
        switch (TRUE)
        {
            case 'PDF' == $sourceType:
                    $elementTypeId = Application::getViewedContentTypeByKey('catalog');
                break;
            case 'Press' == $sourceType:
                    $elementTypeId = Application::getViewedContentTypeByKey('news');
                break;
            case 'Produit' == $sourceType:
                    $elementTypeId = Application::getViewedContentTypeByKey('product');
                break;
            case 'Salon' == $sourceType:
                    $elementTypeId = Application::getViewedContentTypeByKey('exhibition');
                break;
            default:
                throw new InformationSystemException(__CLASS__, __FUNCTION__,sprintf('Impossible de traiter le source type "%s"', $sourceType));

        }

        return $elementTypeId;
    }

    /**
     * Retourne un viewedContentBean via le type de source et l'identifiant de l'element.
     *
     * @param string  $sourceType Type de source.
     * @param integer $sourceId   Identifiant de l'element.
     *
     * @return ViewedContentBean;
     */
    public function getViewedContentIdBySourceTypeSourceId($sourceType, $sourceId)
    {
        $elementTypeId = self::getElementTypeIdBySourceType($sourceType);
        return self::getViewedContentId($elementTypeId, (int)$sourceId);
    }

    /**
     * Retourne l'identifiant du contenu vue.
     *
     * @param integer $element   Type Type de source.
     * @param integer $elementId Identifiant de l'element.
     *
     * return integer
     */
    public static function getViewedContentId($elementType, $elementId)
    {
        try {
            $defaultVisitTrackingService = self::getIocComponent('DefaultVisitTrackingService');
            $viewedContentBean = $defaultVisitTrackingService->getOrCreateViewedContent(self::getContextBean(), $elementId, $elementType);
            return $viewedContentBean;
        } catch (Exception $e) {
            $errorManager = self::getIocComponent('ErrorManager');
            $errorManager->manageError($e);
        }


        return NULL;
    }

    /**
     * Retourne identifiant du type de page courante.
     *
     * return integer
     */
    public static function getCurrentPageTypeId($key = NULL)
    {
        if (NULL === $key) {
            $key = self::getCurrentUrlTool()->getKey();
        }

        $defaultVisitTrackingService = self::getIocComponent('DefaultVisitTrackingService');
        $pageTypeBean                = $defaultVisitTrackingService->getPageTypeByKey(self::getContextBean(), $key);
        return $pageTypeBean->getId();
    }

	/**
	 * @return TestRequete
	 */
	public static function getQueryTest()
    {
		if (self::$queryTest === FALSE) {
			include_once self::getPathBeginning() . '/lib/AbstractBDD/class/TestRequete.class.php';
			self::$queryTest = new TestRequete();
		}
		return self::$queryTest;
	}

	/**
	 * Return TRUE if the given parameter is set in $_FILES, $_POST or $_GET global array, else FALSE
	 * @param string $name the parameter name
	 * @return bool
	 */
	public static function isSetRequestParameter($name)
    {
		return NULL !== self::getRequestParameterValue($name, NULL);
	}

	/**
	 * Returns value from $_FILES, $_POST, $_GET (in this priority order) indexed by key $name. Returns $default if no key $name exists.
	 * @param string $name the parameter name
	 * @param mixed $default [optional] the default value
	 * @return mixed
	 */
	public static function getRequestParameterValue($name, $default = NULL)
    {
		$value = $default;
		// Priority order => FILES > POST > GET.
		if (isset($_GET[$name])) {
			$value = $_GET[$name];
		}
		if (isset($_POST[$name])) {
			$value = $_POST[$name];
		}
		if (isset($_FILES[$name])) {
			$value = $_FILES[$name];
		}
		return $value;
	}

	/**
	 * Return TRUE if the given variable is set in $_SERVER global array, else FALSE
	 * @param string $name the variable name
	 * @return bool
	 */
	public static function isSetServerVariable($name)
    {
		return NULL !== self::getServerValue($name, NULL);
	}

	/**
	 * Returns value from $_SERVER indexed by key $name. Returns $default if no key $name exists.
	 * @param string $name the parameter name
	 * @param mixed $default [optional] the default value
	 * @return mixed
	 */
	public static function getServerValue($name, $default = NULL)
    {
		$value = $default;
		if (isset($_SERVER[$name])) {
			$value = $_SERVER[$name];
		}
		return $value;
	}

	/**
	 * Return TRUE if the given variable is set in $_COOKIE global array, else FALSE
	 * @param string $name the variable name
	 * @return bool
	 */
	public static function isSetCookieVariable($name)
    {
		return NULL !== (self::getCookieValue($name, NULL));
	}

	/**
	 * Returns value from $_COOKIE indexed by key $name. Returns $default if no key $name exists.
	 * @param string $name the parameter name
	 * @param mixed $default [optional] the default value
	 * @return mixed
	 */
	public static function getCookieValue($name, $default = NULL)
    {
		$value = $default;
		if (isset($_COOKIE[$name])) {
			$value = $_COOKIE[$name];
		}
		return $value;
	}


	/**
	 * Created objects methods
	 */

	/**
	 * Create the object if it doesn't exists and return a reference on it
	 * @param string $className The class name to instanciate
	 * @param array $args The class constructor arguments list
	 * @return Object
	 */
	public static function &createObject($className, $args)
    {
		$id = '';
		self::getCreationId($args, $id);
	    //Object creation if it doesn't already exist
		if (!isset(self::$createdObjects[$className][$id])) {
			$parameters = self::_linearizeArguments($args);
	        //Create new object
			eval('$newObject = new '.$className.'('.$parameters.');');
	        self::$createdObjects[$className][$id] = $newObject;
	        if ($newObject instanceof AbstractElement) {
	        	self::$areAllCreatedObjectsValid = self::$areAllCreatedObjectsValid && $newObject->getResValide();
	        }
			//Incrémentation du nombre d'occurence de l'objet
			$countKey = $className.'§§'.$id.'§§'.$parameters;
			if (isset(self::$createdObjectsCount[$countKey])) {
	            self::$createdObjectsCount[$countKey]++;
	        } else {
	            self::$createdObjectsCount[$countKey] = 1;
	        }
	    }
		return self::$createdObjects[$className][$id];
	}

	/**
	 * Generate parameters list to use as string in eval function
	 * @param array $args
	 * @return string
	 */
	protected static function _linearizeArguments($args)
    {
		//@todo refactor this part + add unit test
        $parameters = '';
        if (is_array($args)) {
        	if (count($args) > 0) {
	        	$indice = 0;
	            foreach ($args as $arg) {
	                if (is_array($arg)) {
	                    $param_tmp = 'array(';
	                    foreach ($arg as $k => $v) {
	                        if (is_array($v)) {
	                            $param_tmp .= '"'.$k.'" => array(';
	                            foreach ($v as $cle => $val) {
	                                $param_tmp .= '"'.$cle.'" => '.var_export($val, TRUE).', ';
	                            }
	                            $param_tmp .= '), ';
	                        } else {
	                            //$param_tmp .= '"'.$k.'" => "'.$v.'", ';
								$param_tmp .= '"'.$k.'" => '.var_export($v, TRUE).', ';
	                        }
	                    }
	                    $param_tmp .= ')';
	                } else {
	                	//$param_tmp = '"'.$arg.'"';
	                    $param_tmp = var_export($arg, TRUE);
	                }
	                if ($indice > 0) {
	                    $parameters .= ','.$param_tmp;
	                } else {
	                    $parameters .= $param_tmp;
	                }
	                $indice++;
	            }
			} else {
				$parameters = 'array()';
			}
        }
		return $parameters;
	}

	/**
	 * Return an ID based on the arguments list given
	 * Used to make sure that the same object is not created more than once
	 * @param array $args Arguments list used to create a new Object
	 * @param string $id
	 */
	protected static function getCreationId($args, &$id)
    {
		if (is_array($args)) {
			foreach ($args as $arg) {
				if (!is_array($arg)) {
					if (mb_strlen($id, PROJECT_CHARSET) > 0) {
						$id .= '-';
					}
					$id .= $arg;
				} else {
					self::getCreationId($arg, $id);
				}
			}
		}
	}

	/**
	 * @return array
	 */
	public static function getCreatedObjects()
    {
		return self::$createdObjects;
	}

	/**
	 * @return array
	 */
	public static function getCreatedObjectsCount()
    {
		return self::$createdObjectsCount;
	}

	public static function resetAllCreatedObjects()
    {
		self::$createdObjects = array();
		self::$createdObjectsCount = array();
		self::$areAllCreatedObjectsValid = TRUE;
	}

	/**
	 * Return TRUE if all the created objects are valid, else FALSE
	 * @return bool
	 */
	public static function areAllCreatedObjectsValid()
    {
		return self::$areAllCreatedObjectsValid;
	}

	public static function addDebugObject($row)
    {
		self::$debugObject[] = $row;
	}
	public static function getDebugObject()
    {
		return self::$debugObject;
	}
	/**
	 * @param string $script
	 * @return bool
	 */
	public static function isBackofficeInterface($script)
    {
        $isBackoffice = TRUE;
        if (!empty($script) and !preg_match('/(\/r(estricted)?\/)|(\/p(rivate)?\/)|(\/tests\/)|(\/trad\/)/', $script)) {
          $isBackoffice = FALSE;
        }
        return $isBackoffice;
	}

	/**
	 * Execute the page redirection
	 */
	protected static function executeRedirection()
    {
		include_once self::getPathBeginning() . '/scripts/HTTPStatus.fun.php';
		//en fonction de la demande du client on redirige vers accueil, ou news ou pdf
		$url = 'https://'.make_url_site(self::getLanguage()).'/';
		if (self::getUrlBeginning() == 'news') {
			$url = 'https://'.make_url_site(self::getLanguage(),'news').'/';
		}
		elseif (self::getUrlBeginning() == 'pdf') {
			$url = 'https://'.make_url_site(self::getLanguage(),'pdf').'/';
		}
		//on redirige avec une 301
		HTTPStatus(301, $url);
	}


	/**
	 * Country Name methods
	 */

	/**
	 * @param int $countryId
	 * @param string $language
	 * @param string $arrayNameBeginning
	 * @return string
	 */
	protected static function getCountryNameFromArray($countryId, $language, $arrayNameBeginning)
    {
		if (!$countryId) {
			$countryId = 8318;
		}

		if (!array_key_exists($arrayNameBeginning, self::$countryNameList)) {
			include self::getPathBeginning() . '/data_' . self::getSiteId() . '/country_name.inc.php';
			foreach (ApplicationConst::$LangArray as $lang) {
				$variableName = $arrayNameBeginning.$lang;
				self::$countryNameList[$arrayNameBeginning][$lang] = $$variableName;
			}
		}

		if (is_array(self::$countryNameList[$arrayNameBeginning]) && array_key_exists($language, self::$countryNameList[$arrayNameBeginning]) && array_key_exists($countryId, self::$countryNameList[$arrayNameBeginning][$language])) {
			return stripslashes(self::$countryNameList[$arrayNameBeginning][$language][$countryId]);
		}
		else {
			return FALSE;
		}
	}

	/**
	 * @param int $countryId
	 * @param string $language
	 * @return string
	 */
	public static function getCountryPrimaryName($countryId, $language)
    {
		return self::getCountryNameFromArray($countryId, $language, 'country_name_');
	}

	/**
	 * @param int $countryId
	 * @param string $language
	 * @return string
	 */
	public static function getCountrySecondaryName($countryId, $language)
    {
		return self::getCountryNameFromArray($countryId, $language, 'country_name2_');
	}

	/**
	 * @param string $countryName
	 * @param string $language
	 * @return int
	 */
	public static function getCountryId($countryName, $language)
    {
		if (!$countryName) {
			$countryName = 'International';
		}
		include self::getPathBeginning() . '/data_' . self::getSiteId() . '/country_name.inc.php';
		$variableName = 'country_name_'.$language;
		$countryNameArray = $$variableName;
		$countryIdArray = array_flip($countryNameArray);
		$countryId = $countryIdArray[$countryName];
		return $countryId;
	}

	public static function getCountryIdByCode($code, $region = FALSE)
    {
		include self::getPathBeginning() . '/data_' . self::getSiteId() . '/country_name.inc.php';

		if (!isset($country_code[$code]) || !isset($country_code[$code][$region])) {
			return '8318';
		}
		if ($region) {
			return $country_code[$code][$region]; // we must go deeperrrr : exception.
		}
		return $country_code[$code];

	}

	/**
	 * Initialise the VirtualExpoEnvironment global constants
	 */
	protected static function initUrlConsts()
    {
		if (self::$isUrlConstsInitialised === FALSE) {
			if (self::isSetServerVariable('HTTP_HOST')) {
				$httpHost = self::getServerValue('HTTP_HOST');
				$splitedHttpHost = explode('.', $httpHost);
			    $realUrlBeginning = $splitedHttpHost[0];
				list($urlBeginning, $urlMiddle, $urlEnd) = self::splitHost($httpHost);
				$splitedUrlBeginning = explode('.', $urlBeginning);
				if (count($splitedUrlBeginning) > 2 && $urlBeginning != 'src.img') {
				   $urlBeginning = $splitedUrlBeginning[1];
				} else {
					$urlBeginning = $splitedUrlBeginning[0];
				}
				self::$urlBeginning 	 = $urlBeginning;
				self::$urlMiddle 		 = $urlMiddle;
				self::$urlEnd 			 = $urlEnd;
				self::$realUrlBeginning  = $realUrlBeginning;
				self::$validUrlBeginning = array('www', 'news', 'pdf', 'classified', 'my');
				self::$isUrlConstsInitialised = TRUE;
			}
		}
	}

	/**
	 * @param string $host
	 * @return string
	 */
	public static function splitHost($host)
    {
		$host = mb_strtolower($host, PROJECT_CHARSET);
        preg_match("/((((dev([A-Za-z]*))(\.(pdf|news|admin|www|classified))?)|src\.img|img|pdf|news|admin|www|preprod|classified)\.)?((di|ae|ne|me|ag|ar)([0-9]*)\.)?([^\.]*(directind|nautic|archie|medical|agri|aero)[^\.]*)\.(.*)/", $host, $splitedHost);
		$beginning = $splitedHost[1];
		if (empty($beginning)) {
			$beginning = 'www.';
		}
		switch($splitedHost[12]) {
			case 'directind' :
				$middle = 'directindustry'; break;
			case 'nautic' :
				$middle = 'nauticexpo'; break;
			case 'archie' :
				$middle = 'archiexpo'; break;
			case 'medical' :
				$middle = 'medicalexpo'; break;
			case 'agri' :
				$middle = 'agriexpo'; break;
			case 'aero' :
				$middle = 'aeroexpo'; break;
		}
		$extensionList = array('es', 'fr', 'de', 'it', 'online');
		if (in_array($splitedHost[13], $extensionList)) {
			$end = $splitedHost[13];
		} else {
			$end = 'com';
		}
		return array($beginning, $middle, $end);
	}

	/**
	 * @return string
	 */
	public static function getUrlBeginning()
    {
		self::initUrlConsts();
		return self::$urlBeginning;
	}

	/**
	 * @return string
	 */
	public static function getUrlMiddle()
    {
		self::initUrlConsts();
		return self::$urlMiddle;
	}

	/**
	 * @return string
	 */
	public static function getUrlEnd()
    {
		self::initUrlConsts();
		return self::$urlEnd;
	}

	/**
	 * @return string
	 */
	public static function getRealUrlBeginning()
    {
		self::initUrlConsts();
		return self::$realUrlBeginning;
	}

	/**
	 * @return string
	 */
	public static function getValidUrlBeginning()
    {
		self::initUrlConsts();
		return self::$validUrlBeginning;
	}

	public static function configTables($table, $baseConfigFile)
    {
		if (array_key_exists($table,self::$tableIndex) === FALSE && is_file($baseConfigFile)) {
			include($baseConfigFile);

			if (isset($tabConfig)) {
    			self::$tableIndex[$table] = $tabConfig;
            }
            else {
                self::$tableIndex[$table] = '';
            }
		}
	}

	/**
	 * @param boolean $isCron
	 */
	public static function setIsCron($isCron)
    {
		self::$isCron = $isCron;
	}

	/**
	 * @return boolean
	 */
	public static function getIsCron()
    {
		return self::$isCron;
	}

	/**
	 * returns the current state of the database connection from TestRequete
	 * @return boolean
	 */
	public static function getBDDState()
    {
		return self::$_bddState;
	}

	/**
	 * returns the http status code currently return if it has been setted by code (301,404,503,...)
	 * If there's no need to send a "special" http status (!=200) the returned value is FALSE
	 * @return mixed FALSE|interger
	 */
	public static function getHttpStatus()
    {
		return self::$_httpStatus;
	}
	/**
	 * Save the currently sended httpStatus
	 * @param Int $status
	 */
	public static function setHttpStatus($status)
    {
		self::$_httpStatus = $status;
	}

	/**
	 * sets the current state of the database connection from TestRequete
	 */
	public static function setBDDState($state)
    {
		self::$_bddState = self::$_bddState && $state;
	}

	public static function missingFileAlert($filename)
	{
	    $backtrace = debug_backtrace();
	    if (is_array($backtrace))
	    {
	        $debug_back_trace = implode("\n", $backtrace);
	    } else {
	        $debug_back_trace = '';
	    }

        require_once '/home/dirind/www/www/scripts/mail_multipart.fun.php';
        $to         = _SUPPORT_MAIL_;
        $subject    = 'Tentative d\'inclusion d\'un fichier manquant sur ' . self::getContext();
        $html       = NULL;
        $text       = 'Le fichier "' . $file_name . '" a voulu être ajouté, mais n\'est pas présent sur le disque.' . "\n\n" .
                        'Stack Trace : ' . "\n\n" . $debug_back_trace;
        $moreheader = NULL;
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
	}

	/**
	 * Retourne une instance du ImageProcessingManager
	 * @return ImageProcessingManager
	 */
	public static function getImageProcessingManagerInstance()
	{
	    if (NULL === self::$_imageProcessingManager) {
	         self::$_imageProcessingManager = new ImageProcessingManager();
	    }

	    return self::$_imageProcessingManager;
	}

	/**
	 * Retourne une instance du LogManager
	 * @return LogManager
	 */
	public static function getLogManagerInstance()
	{
	    if (NULL === self::$_logManager) {
	         self::$_logManager = new LogManager();
	    }

	    return self::$_logManager;
	}

	/**
	 * Retourne une instance du CompanyManager
	 * @return CompanyManager
	 */
	public static function getCompanyManagerInstance()
	{
	    if (NULL === self::$_companyManager) {
	         self::$_companyManager = new CompanyManager();
	    }

	    return self::$_companyManager;
	}

	/**
	 * Retourne une instance du ElementManager
	 * @return ElementManager
	 */
	public static function getElementManagerInstance()
	{
	    if (NULL === self::$_elementManager) {
	         self::$_elementManager = new ElementManager();
	    }

	    return self::$_elementManager;
	}

    /**
     * Retourne la liste des sociétés de test pour le site donné
     * @param string $site
     * @return array
     */
    public static function getListeSocieteTest($site)
    {
        $allTestCompanyIdBySite = array();
        include self::getPathBeginning() . '/const/testCompany.const.php';
        return $allTestCompanyIdBySite[$site];
    }

    /**
     * Retourne la condition SQL permettant d'exclure les sociétés de test des résultats de la requête
     * @param string $site
     * @param string $champ (par défaut ID de la)
     * @return string
     */
    public static function getSQLExclusionSocieteTest($site, $champ = 'ID')
    {
        $sql = $champ.' NOT IN ('.implode(',', self::getListeSocieteTest($site)).')';
        return $sql;
    }

    /**
     * Retourne une instance du KwrefPositionManager
     * @return KwrefPositionManager
     */
    public static function getKwrefPositionManagerInstance()
    {
        if (NULL === self::$_kwrefPositionManager) {
             self::$_kwrefPositionManager = new KwrefPositionManager();
        }

        return self::$_kwrefPositionManager;
    }

    /**
     * Retourne une instance du ValidateWebSiteManager
     * @return ValidateWebSiteManager
     */
    public static function getValidateWebSiteManagerInstance()
    {
        if (NULL === self::$_validateWebSiteManager) {
             self::$_validateWebSiteManager = new ValidateWebSiteManager();
        }

        return self::$_validateWebSiteManager;
    }

    /**
     * Retourne une instance du ValidateEmailAddressManager
     * @return ValidateEmailAddressManager
     */
    public static function getValidateEmailAddressManagerInstance()
    {
        if (NULL === self::$_validateEmailAddressManager) {
             self::$_validateEmailAddressManager = new ValidateEmailAddressManager();
        }

        return self::$_validateEmailAddressManager;
    }

    /**
     * Retourne une instance du CacheManager
     * @return CacheManager
     */
    public static function getCacheManagerInstance()
    {
        if (NULL === self::$_cacheManager) {
             self::$_cacheManager = new CacheManager();
        }

        return self::$_cacheManager;
    }

    /**
     * Retourne le contextBean de l'application.
     *
     * @return ContextBean
     */
    public static function getContextBean() {
        if (TRUE === self::getIsCron()) {
            return BatchContextManagerImpl::getContextBean(self::getSiteId());
        }

        return WebContextManagerImpl::getContextBean();
    }

    /**
     * Récupère l'ip du visiteur courant.
     *
     * @return string
     */
    public static function getVisitorIp()
    {
        if (NULL === self::$_visitorIp) {
            // Deux cas possibles : ou si c'est un cache Varnish, on utilise son header X-forwarded-for pour déterminer le cookie "c" sur lequel
            // Varnish s'appuirea pour les requêtes ultérieures.
            if (function_exists('getallheaders')) {
                $requestHeadersArray = getallheaders();
            } else {
                $requestHeadersArray = array();
            }
            if (TRUE === array_key_exists('X-Forwarded-For', $requestHeadersArray)
                    && 1 === preg_match('~^([\d\.]+) *(,|$)~', $requestHeadersArray['X-Forwarded-For'], $m)) {
                self::$_visitorIp = $m[1];
            } else {
                // Sinon si le visiteur nous contacte directement : on utilise son IP.
                self::$_visitorIp = self::getServerValue('REMOTE_ADDR');
            }
        }

        return self::$_visitorIp;
    }

    /**
     * Retourne l'url courante.
     *
     * @param strinf $lang Langue courante.
     *
     * @return string
     */
    public static function getCurrentUrl($lang)
    {
        $currentUrlTool = Application::getCurrentUrlTool();
        $urKey = $currentUrlTool->getKey();
        $urlArgs = $currentUrlTool->getArgs();
        return $currentUrlTool->getFullUrl($urKey, $urlArgs, $lang);
    }

    /**
     * Retourne TRUE si on est dans un contexte de BO.
     *
     * @return boolean
     */
    public static function isBackoffice()
    {
        if (TRUE === self::getIsCron()) {
            return FALSE;
        }

        return WebContextManagerImpl::isBackoffice();
    }

}
?>
