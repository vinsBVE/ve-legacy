<?php

include_once Application::getPathBeginning() . '/private/GestionLog.class.php'; // @popmodif PBL logs pour le bug
require_once Application::getPathBeginning() . '/scripts/utils.fun.php';
include_once Application::getPathBeginning() . '/restricted/lib/LibVisiteur.php';
require_once Application::getPathBeginning() . '/scripts/cookies.fun.php';
include_once Application::getPathBeginning() . "/restricted/lib/LibCookies.class.php";
include_once Application::getPathBeginning() . "/private/GestionLog.class.php";
require_once VE_COMMONS_CONFIG_PATH . "/enums/VisitorTypeEnum.class.php";

/**
 * @addtotheme Gestion du visiteur sur le site public
 * Objet pour la gestion des Visiteur (cookies, identification, enregistrement...)
 */
class Visiteur {

    /**
     * Variable d'environnement.
     * OCL 23/04/2007 ??? Utilisée par GlobalVar::CreateObject ????
     * @var string
     * @private
     */
    var $ID = "GestionVisiteur";

    /**
     * Variable d'environnement
     * OCL 23/04/2007 ??? Utilisée par GlobalVar::CreateObject ????
     * @var string
     * @private
     */
    var $Name = "AbstractVisiteur";

    /**
     * Référence à l'objet NoteDebug pour utilisation interne
     * @var NoteDebug
     * @protected
     */
    var $GLOB;

    /**
     * Informations de debugage
     * @var string
     * @protected
     */
    var $debug;

    /**
     * IDV du cookie identique à bdd si exist, se met à jour cookie puis table
     * @var int
     */
    var $IDV;

    /**
     * visitor ip (use ip2long and long2ip)
     * @var String
     */
    protected $ip = '';

    /**
     * visitor user agent details
     * @var String
     */
    protected $userAgent = '';

    /**
     * Définie si le visiteur est reconnu et si ses informations sont exploitables.
     * @var boolean
     */
    var $OK = false;

    /**
     * Tableau Visiteur selon les champs, recup bdd
     * @var mixed
     */
    var $Visiteur = false;

    /**
     * Langue du visiteur
     * @var string
     */
    var $lang;

    /**
     * Flag moteur de recherche. Contient TRUE si le visiteur est détecté comme moteur de recherche
     * @see AbstractVisiteur::checkSearchEngineSignature()
     * @var boolean
     */
    var $MOTEUR_DE_RECHERCHE = false;

    /**
     * liste des champs concernés par le formulaire
     * @var array
     */
    var $Champs = array();

    /**
     * liste des champs concernés par la verification du formulaire
     * @var array
     */
    var $ChampsOblig = array();

    /**
     * liste des tables contenant l'info IDV à mettre à jour quand changement
     * @var array
     */
    var $MajTables = array();

    /**
     * Temps de Validité des cookies (1 an par défaut)
     * @var int
     * @todo Transformer en constante de classe ? (php5)
     */
    var $Expire = 31536000;

    /**
     * Type d'identification
     * @var string
     */
    var $TypeIdentif = "N/A";

    /**
     * is new vistor
     * @var int
     */
    var $isNewVisitor = 1;

    /**
     * Pour tagger les invalides
     *
     * @var integer
     */
    var $ln_mini = 2;                   // non inclus

    /**
     *
     * @var integer
     */
    var $ln_max_mini = 3;               // nb == /sur 4

    /**
     *
     * @var array
     */
    var $max_consecutiv = array();

    /**
     *
     * @var array
     */
    var $message_invalid = array(
        "ln" => "MotCourt",
        "voyel" => "Voyelles Consécutives",
        "absvoyel" => "Aucune Voyelle",
        "conso" => "Consonnes Consécutives",
        "ponctu" => "Ponctuations",
        "Lsimil" => "Répétition De Lettres",
        "Csimil" => "Champs Similaires",
        "Csimils" => "N&#039;Importe quoi"
    );

    /**
     * ID du pays
     * @var int
     */
    var $countryId;

    /**
     * @var boolean Est ce qu'on est en mode debug ou pas
     */
    var $DebugIsOn = false;

    /**
     * @var array Les différents types d'identification possibles
     */
    var $Types = array('AboNews', 'Identification', 'Demande', 'DemTel', 'DemandeLien', 'GoToWeb');

    /**
     * @var boolean Est ce que la gestion des cookies est active ou pas ?
     */
    var $Activ;

    /*
     * temporary bad idv refresh for DI see ISS#5598
     */
    var $badidvs = array('27681303', '79280102', '131954156', '134666208', '144243968', '156960513', '175280851', '199546194', '202818729', '209919069', '217916428', '225492414', '232203645', '232980461',
        '233122225', '233488576', '241584673', '247141428', '247268999', '248041156', '248075302', '248535560', '248559431', '248726765', '248783824', '250376593', '250927871', '251069673', '251943295', '252492602',
        '252700350', '253230456', '253467109', '253718566', '254175123', '17319987', '20050244', '24232238', '63422337', '72981719', '131954156', '136190120', '137012033', '137899520', '139413849', '177357896', '180555288',
        '188691879');

    /**
     * @var string type of Visitor, by default it's pro
     */
    var $visitorType = 'pro';

    /**
     * Nom de domain ou navigue l'utilisateur.
     *
     * @var string
     */
    private $_domain;

    /**
     * Identifiant du site courant.
     *
     * @var integer
     */
    private $_currentSiteId;

    /**
     * Nom du site court.
     *
     * @var string
     */
    private $_siteName;

    /**
     * Memcached instance.
     *
     * @var string
     */
    private $_objectCache;

    /**
     * Civilité par defaut.
     */
    private static $_defaultCivility = array( 'ae' => 1,
                                    'me' => 1,
                                    'ne' => 1,
                                    'di' => 1);

    /**
     * Business sectors par defaut.
     */
    private static $_defaultBusinessSectors = array( 'ae' => 9,
                                    'me' => 16,
                                    'ne' => 11,
                                    'di' => 16);

    /**
     * Business departments par defaut.
     */
    private static $_defaultBusinessDepartments = array('ae' => 1,
                                            'di' => 12,
                                            'ne' => 3,
                                            'me' => 19);

    /**
     * Business departments par defaut.
     */
    private static $_defaultEmployeePosition = array('ae' => 1,
                                            'di' => 6,
                                            'ne' => 3,
                                            'me' => 4);

    /**
     * Business departments par defaut.
     */
    private static $_defaultBusinessSize = array(
                                    'ae' => 7,
                                    'di' => 7,
                                    'ne' => 7,
                                    'me' => 7);

    /**
     * Map des messages d'erreur.
     *
     * @var Map
     */
    private $_formErrorMessagesMap;

    /**
     * @addtotheme Gestion du visiteur sur le site public
     * Constructeur de la classe
     * @global string $DEBUG
     *
     * @param ContextBean         $contextBean         Bean de gestion du context.
     * @param HttpSessionManager  $httpSessionManager  Gestionnaire de session utilisateur.
     * @param LocalisationManager $localisationManager Gestionnaire de localisation utilisateur.
     * @param ErrorManager        $errorManager Gestionnaire erruer.
     * @param string              $ip                  Adresse ip de l'utilisateur.
     * @param integer             $siteId              Identifiant du site.
     * @param string              $domain              Nom de domaine courant
     * @param ObjectCacheManager  $objectCacheManager  Gestionnaire de cache memcached.
     * @param bollean             $CookieActiv Définit si la gestion des cookies est activée ou pas
     *
     */
    function __construct(ContextBean $contextBean, HttpSessionManager $httpSessionManager, LocalisationManager $localisationManager, ErrorManager $errorManager, $ip, $siteId, $domain, $langue, ObjectCacheManager $objectCacheManager, $CookieActiv = true)
    {
        $this->_objectCache   = $objectCacheManager->getObjectCache();
        $this->_siteName      = $contextBean->getSiteBean()->getName();
        $this->_domain        = $domain;
        $this->_currentSiteId = $siteId;
        $this->ip             = $ip;
        $this->lang           = $langue;

        $this->_formErrorMessagesMap = new Map();

        if (isset($_COOKIE['visitor'])) {
            $this->IDV        = $_COOKIE['visitor'];
        } else {
            $this->IDV        = NULL;
        }

        if (isset($_COOKIE['c'])) {
            $this->countryId = $_COOKIE['c'];
        } else {
            $this->countryId = NULL;
        }

        if (!$this->checkSearchEngine()) {
            try {
                $localisationManager->updateLocalisation($this->ip, $this->_domain, $this->lang);
                $this->countryId = $localisationManager->getCountryId();
            } catch (Exception $e) {
                $errorManager->manageError($e);
                $this->countryId = NULL;
            }
        } else {
            $this->countryId = 9999;

        }

        // Initialisation of visitor type
        $this->_initVisitorType($this->IDV);

        if (Application::getNoteDebug()->Affiche) {
            $this->DebugIsOn = true;
        }
        $this->Activ = $CookieActiv;
        $this->userAgent = addslashes(Application::getServerValue('HTTP_USER_AGENT'));

    }

    /**
     * Site id courant de l'utilisateur.
     *
     * @return integer
     */
    public function getCurrentSiteId()
    {
        return $this->_currentSiteId;
    }

    /**
     * Ip courant de l'utilisateur.
     *
     * @return string
     */
    public function getIp()
    {
        return $this->ip;
    }

    /**
     * Nom de domaine courrant.
     *
     * @return string
     */
    public function getDomain()
    {
        return $this->_domain;
    }

    /**
     * Vérifie si le visiteur est un moteur de recherche en se basant uniquement
     * sur son userAgent.
     * @reftheme detectionMoteurRecherche
     * @param sring $userAgent userAgent à utiliser pour la détection.
     *
     * @return mixed FALSE ou bien l'IDV correspondant au moteur détecté.
     *
     */
    function checkSearchEngineByUserAgent($userAgent) {
        // Valeur de retour par défaut
        $detectionResult = false;
        $engineCacheFile = Application::getPathBeginning() . '/data_' . Application::getSiteId() . '/moteurs_de_recherche_' . Application::getSiteId() . '/userAgentOnly.json';
        $cacheKey = sha1($engineCacheFile);

        $engineList = $this->_objectCache->getObject($cacheKey);
        if (NULL === $engineList) {
        $engineList = jsonDecodeFromFile($engineCacheFile, true);
            if (TRUE !== empty($engineList)) {
                $this->_objectCache->setObject($cacheKey, $engineList);
            }
        }

        if ($engineList !== false) {
            $detectionResult = array_search($userAgent, $engineList);
        } else {
            $this->debug .= '<i>Info:</i> Le fichier cache n\'existe pas (ou n\'est pas conforme)' . "\n";
        }
        // On met en forme le résultat de la détection pour le debug
        if (!$detectionResult) {
            $detectionResultText = 'le userAgent n\'a pas été reconnu';
        } else {
            $detectionResultText = 'Moteur détecté avec IDV ' . $detectionResult;
        }
        $this->debug .= "Résultat de la detection: " . $detectionResultText . "\n";
        // On retourne le résultat de la détection.
        return $detectionResult;
    }

    /**
     * Vérifie si le visiteur est un moteur de recherche d'après sa signature
     * @see AbstractVisiteur::log
     *
     * La vérification de la signature est faite à partir d'un fichier cache sérialisé en json.
     *
     * Les fichiers de cache sont indexés sur un clef correspondant aux
     * 3 dernier caratères de la signature (AbstractVisiteur::log) et contiennent
     * un array (string idv => string signature) sérialisé en json.
     *
     * Les fichiers sont construits à la demande par le script
     * /private/gen_moteurs_de_recherche.php (appellé par private/top_visiteur_traitement.php)
     *
     * @reftheme detectionMoteurRecherche
     *
     * @param string $log Signature à utiliser pour la détection
     * @return mixed FALSE ou bien l'IDV correspondant au moteur détecté.
     * @protected
     */
    function checkSearchEngineBySignature($log) {
        $this->debug .= 'Signature utilisée:' . "\n" . $log . "\n";
        // Valeur de retour par défaut
        $detectionResult = false;
        $fileKey = mb_substr($log, -3, NULL, PROJECT_CHARSET);
        $engineCacheFile = Application::getPathBeginning() . '/data_' . Application::getSiteId() . '/moteurs_de_recherche_' . Application::getSiteId() . '/' . $fileKey . '.json';
        $this->debug .= 'Fichier cache: ' . $engineCacheFile . "\n";
        // On récupère la liste des moteurs contenue dans le fichier s'il existe.
        $cacheKey = sha1($engineCacheFile);

        $engines = $this->_objectCache->getObject($cacheKey);
        if (NULL === $engines) {
        $engines = jsonDecodeFromFile($engineCacheFile, true);
            if (TRUE !== empty($engines)) {
                $this->_objectCache->setObject($cacheKey, $engines);
            }
        }

        if ($engines !== false) {
            // On récupère la valeur de l'idv correspondant au log
            // (ou FALSE si la valeur n'existe pas.
            $detectionResult = array_search($log, $engines);
        } else {
            // Si le fichier n'existe pas, on donne juste l'info en debug
            // ce n'est pas une erreur dans l'absolue mais ca peut servir
            // a debuguer.
            $this->debug .= '<i>Info:</i> Le fichier cache n\'existe pas (ou n\'est pas conforme)' . "\n";
        }
        // On met en forme le résultat de la détection pour le debug
        if (!$detectionResult) {
            $detectionResultText = 'Ce n\'est pas un moteur';
        } else {
            $detectionResultText = 'Moteur détecté avec IDV ' . $detectionResult;
        }
        $this->debug .= 'Résultat de la détection: ' . $detectionResultText . "\n\n";
        return $detectionResult;
    }

    /**
     * Vérifie si le visiteur est un moteur de recherche.
     *
     * On fait d'abord une détection en utilisant seulement le userAgent.
     * Si cette détection ne retourne rien, on en lance une autre en se basant sur la signature.
     *
     * @see AbstractVisiteur::checkSearchEngineByUserAgent()
     * @see AbstractVisiteur::checkSearchEngineBySignature()
     *
     * @reftheme detectionMoteurRecherche
     *
     * @return mixed FALSE ou bien l'IDV correspondant au moteur détecté.
     */
    function checkSearchEngine() {
        // Valeur de retour par défaut.
        $detectionResult = false;
        $this->debug .= '<strong>Détection moteur de recherche</strong>' . "\n";
        $this->debug .= '1- Détection d\'après le userAgent' . "\n";
        $detectionResult = $this->checkSearchEngineByUserAgent($_SERVER['HTTP_USER_AGENT']);
        if (!$detectionResult) {
            $this->debug .= '2- Détection d\'après la Signature' . "\n";
            $detectionResult = $this->checkSearchEngineBySignature($this->userAgent . ' - ' . $this->ip);
        }
        return $detectionResult;
    }

    /**
     * Instancie this->Visiteur
     */
    function GetVisiteur()
    {
        $sql = "SELECT
                    ID as IDV,
                    civilityId as MrMme,
                    lastName as Nom,
                    firstName as Prenom,
                    declaredCountryId as Pays,
                    company as Societe,
                    address1 as adresse1,
                    address2 as adresse2,
                    address3 as adresse3,
                    postalCode as CP,
                    city as Ville,
                    phoneNumber as Telephone,
                    email as Email,
                    companyWebSite as WebSociete,
                    noWebsite,
                    businessDepartmentId as Service,
                    employeePositionId as Fonction,
                    businessSectorId as Activite,
                    businessSizeId as Effectif,
                    visitorType as TypeVis,
                    language as Langue,
                    isInternalVisitor,
                    isBlacklisted
                FROM
                    RegisteredVisitor
                WHERE
                        ID='" . $this->IDV . "'
                LIMIT 0,1";

        $res = mysql_load_balanced_query($sql);
        $nb = @mysql_num_rows($res);

        if ($res && $nb) {
            $this->Visiteur = @mysql_fetch_assoc($res);
        } else {
            $this->Visiteur = FALSE;
        }

        return $this->Visiteur;
    }

    /**
     * @return bool
     */
    public function isSearchEngine() {
        return $this->MOTEUR_DE_RECHERCHE;
    }

    /**
     * @return bool
     */
    public function isNewVisitor() {
        return $this->isNewVisitor;
    }

    /**
     * @return int
     */
    public function getCountryId() {
        return $this->countryId;
    }

    private function generateKnownVisitorKey() {
        if (
                isset($_POST['Email'])
                && trim($_POST['Email']) != ""
                && isset($_POST['Nom'])
                && trim($_POST['Nom']) != ""
                && isset($_POST['Prenom'])
                && trim($_POST['Prenom']) != ""
        ) {
            $visitorKey = LibString::removeAccents(mb_strtolower($_POST['Email'] . "|" . $_POST['Nom'], PROJECT_CHARSET), false, false);
            return addslashes(stripslashes($visitorKey));
        }

        return false;
    }

    /**
     * When a visitor identification POST is made, it might contain a name and email that already exist in our database
     * In this function we retrieve it if thats the case and change the IDV
     */
    public function lookForKnownVisitor() {
        $visitorKey = $this->generateKnownVisitorKey();

        if ($visitorKey) {
            $currentIDV = $this->IDV;
            $sql = "SELECT
                            id
                    FROM
                            RegisteredVisitor
                    WHERE
                        LOWER(email)  = '" . addslashes(stripslashes(mb_strtolower(trim($_POST['Email']), PROJECT_CHARSET))) . "'
                    ORDER BY
                            dateLastModification ASC
                    LIMIT 1
            ";

            $res = mysql_load_balanced_query($sql);

            if ($res === false) {
                throw new Exception("lookForKnownVisitor SELECT MySQL error: " . mysql_error() . " original query: " . $sql);
            }

            if (mysql_num_rows($res)) {
                $row = mysql_fetch_array($res);
                $this->IDV = $row['id'];
                if ($this->IDV != $currentIDV) {
                    if (FALSE === empty($currentIDV)) {
                        // BUG#10071: On vérifie si l'IDV du visiteur n'est pas enregistré dans la table 'RegisteredVisitor'.
                        $query = sprintf('SELECT COUNT(id) AS total FROM RegisteredVisitor WHERE id = %d;', $currentIDV);
                        $resLink = mysql_load_balanced_query($query);
                        $countRegisteredVisitor = mysql_fetch_assoc($resLink);
                        $isRegistered = ($countRegisteredVisitor['total'] > 0);

                        // Si le visiteur n'était pas enregistré, on met à jour toutes ses visites,
                        // et on supprime l'IDV de la table 'Visitor'.
                        if (FALSE === $isRegistered) {
                        $updateVisitQuery = sprintf('UPDATE HttpVisit SET visitorId = %d WHERE visitorId = %d;', $this->IDV, $currentIDV);
                        $resLink = mysql_load_balanced_query($updateVisitQuery);
                        $deleteVisitorQuery = sprintf('DELETE from Visitor WHERE id = %d ', $currentIDV);
                        $resLink = mysql_load_balanced_query($deleteVisitorQuery);
                        } else {
                            // Si le visiteur était enregistré, on met à jour uniquement les visites de la session courante.
                            $iocManager = IOCManager::getContainerInstance();
                            $defaultHttpSessionService = $iocManager->getComponent('DefaultHttpSessionService');
                            $contextBean = WebContextManagerImpl::getContextBean();
                            $httpSessionBean = $defaultHttpSessionService->getSession($contextBean, Application::getVisitorIp());
                            $updateVisitQuery = sprintf('UPDATE HttpVisit SET visitorId = %d WHERE httpSessionId = "%s";',
                                                        $this->IDV,
                                                        mysql_real_escape_string($httpSessionBean->getId())
                                                    );
                            $resLink = mysql_load_balanced_query($updateVisitQuery);
                    }
                    }
                    LibCookies::_SetCookie("visitor", $this->IDV, time() + $this->Expire, "/");
                }

                $this->GetVisiteur();
                $this->OK = true;
            }
        }
    }

    function checkIdentificationData($data = false) {
        if (!$data) {
            $data = $this->Visiteur;
        }
        // Fichier de la gestion des messages d'erreurs sur les champs du formulaire.
        $log_entete = "\n".date('Y/m/d H:i:s')." ";
        $log_entete .= " IP : ".Application::getVisitorIp()." ";
		$log_entete .= " REFERER : ".$_SERVER['HTTP_REFERER']." ";
        $log = new GestionLog();
		$log->init('gestionDemandes/ManageRequestErrorsForms_'.date('Ymd').'.log', 'Daily', 'a+');

        $booValid = TRUE;

        /*
         * reset mandatory fields in validation based on visitor type
         * this is due to permission given in changing visitor type
         */
        if (isset($data['TypeVis']) && mb_strlen(trim($data['TypeVis']), PROJECT_CHARSET) > 1) {
            $this->_setVisitorType($data['TypeVis']);
            $this->Identification($this->TypeIdentif);
        }
        foreach ($this->ChampsOblig as $field) {
            // Champs société.
            if( 'Societe' == $field && TRUE === empty($data['Societe']) ) {
                $this->_formErrorMessagesMap->add('companyMessage', str_replace('%%Field%%', Translate(111), Translate(2605,Application::getLanguage())));
                $log->write($log_entete . "Champs : [Societe] => emptyMessageCompany \n");
                $booValid = FALSE;
            }
            else if( ('Societe' == $field) && (1 == preg_match('/[@]/', $data['Societe']) || (mb_strlen($data['Societe'], PROJECT_CHARSET) >= 5 && mb_strlen($data['Societe'], PROJECT_CHARSET) === mb_substr_count($data['Societe'], $data['Societe'][0], PROJECT_CHARSET)))) {
                $this->_formErrorMessagesMap->add('companyMessage', str_replace('%%Field%%', Translate(111), Translate(2601,Application::getLanguage())));
                $log->write($log_entete . "Champs : [Societe] => invalidMessageCompany : " . $data['Societe']. " \n");
                $booValid = FALSE;
            }

            // Champs Activite (Select).
            if( 'Activite' == $field && TRUE === empty($data['Activite']) ){
                $this->_formErrorMessagesMap->add('activiteMessage', str_replace('%%Field%%', Translate(1882), Translate(2605,Application::getLanguage())));
                $log->write($log_entete . "Champs : [Activite] => emptyMessageBusinessSector \n");
                $booValid = FALSE;
            }

            // Champs Service (Select).
            if( 'Service' == $field && TRUE === empty($data['Service']) ){
                $this->_formErrorMessagesMap->add('serviceMessage', str_replace('%%Field%%', Translate(119), Translate(2605,Application::getLanguage())));
                $log->write($log_entete . "Champs : [Service] => emptyMessageService \n");
                $booValid = FALSE;
            }

            // Champs Effectif (Select).
            if( 'Effectif' == $field && TRUE === isset($data['Effectif']) && -1 == $data['Effectif'] ){
                $this->_formErrorMessagesMap->add('effectifMessage', str_replace('%%Field%%', Translate(121), Translate(2605,Application::getLanguage())));
                $log->write($log_entete . "Champs : [Effectif] => emptyMessageNumberOfEmployees :" . $data['Effectif']. " \n");
                $booValid = FALSE;
            }

            // Champs Prenom.
            if( 'Prenom' == $field && TRUE === empty($data['Prenom'])) {
                $this->_formErrorMessagesMap->add('firstNameMessage', str_replace('%%Field%%', Translate(110), Translate(2605,Application::getLanguage())));
                $log->write($log_entete . "Champs : [Prenom] => emptyMessageFirstname \n");
                $booValid = FALSE;
            }
            else if ( ('Prenom' == $field) && (1 !== preg_match('/[a-zA-Z]+/', $data['Prenom']) || (mb_strlen($data['Prenom'], PROJECT_CHARSET) >= 4 && mb_strlen($data['Prenom'], PROJECT_CHARSET) === mb_substr_count($data['Prenom'], $data['Prenom'][0], PROJECT_CHARSET) ))) {
                $this->_formErrorMessagesMap->add('firstNameMessage', str_replace('%%Field%%', Translate(110), Translate(2601,Application::getLanguage())));
                $log->write($log_entete . "Champs : [Prenom] => invalidMessageFirstname : " . $data['Prenom']. " \n");
                $booValid = FALSE;
            }

            // Champs Nom.
            if( 'Nom' == $field && TRUE === empty($data['Nom']) ) {
                $this->_formErrorMessagesMap->add('nameMessage', str_replace('%%Field%%', Translate(109), Translate(2605,Application::getLanguage())));
                $log->write($log_entete . "Champs : [Nom] => emptyMessageName \n");
                $booValid = FALSE;
            }
            else if ( ('Nom' == $field) && (1 !== preg_match('/[a-zA-Z]+/', $data['Nom']) ||  (mb_strlen($data['Nom'], PROJECT_CHARSET) >= 4 && mb_strlen($data['Nom'], PROJECT_CHARSET) === mb_substr_count($data['Nom'], $data['Nom'][0], PROJECT_CHARSET) ))) {
                $this->_formErrorMessagesMap->add('nameMessage', str_replace('%%Field%%', Translate(109), Translate(2601,Application::getLanguage())));
                $log->write($log_entete . "Champs : [Nom] => invalidMessageName :" . $data['Nom']. " \n");
                $booValid = FALSE;
            }

            // Champs (textaria) Adresse1.
            if( 'adresse1' == $field && TRUE === empty($data['adresse1']) ){
                $this->_formErrorMessagesMap->add('adresse1Message', str_replace('%%Field%%', Translate(112), Translate(2605,Application::getLanguage())));
                $log->write($log_entete . "Champs : [adresse1] => emptyMessageAdress \n");
                $booValid = FALSE;
            }

            // Si le pays a un code postal hasZipCode == 1 Le champs CP devient obligatoire.
            if( 'CP' == $field && 1 == $data['zipCodeHidden'] && (TRUE === empty($data['CP'])) ) {
                $this->_formErrorMessagesMap->add('zipCodeMessage', str_replace('%%Field%%', Translate(114), Translate(2605,Application::getLanguage())));
                $log->write($log_entete . "Champs : [CP] => emptyMessageZipCode \n");
                $booValid = FALSE;
            }
            else if ( 'CP' == $field && 1 !== preg_match('/^[a-zA-Z0-9. -]{4,14}$/', trim($data['CP']))) {
                $this->_formErrorMessagesMap->add('zipCodeMessage', str_replace('%%Field%%', Translate(114), Translate(2601,Application::getLanguage())));
                $log->write($log_entete . "Champs : [CP] => invalidMessageZipCode : " . $data['CP'] . " \n");
                $booValid = FALSE;
            }

            // Champs Ville.
            if( 'Ville' == $field && TRUE === empty($data['Ville'])) {
                $this->_formErrorMessagesMap->add('cityMessage', str_replace('%%Field%%', Translate(115), Translate(2605,Application::getLanguage())));
                $log->write($log_entete . "Champs : [Ville] => emptyMessageCity \n");
                $booValid = FALSE;
            }
            else if ( 'Ville' == $field && 1 !== preg_match('/[a-zA-Z]+/', $data['Ville'])) {
                $this->_formErrorMessagesMap->add('cityMessage', str_replace('%%Field%%', Translate(115), Translate(2601,Application::getLanguage())));
                $log->write($log_entete . "Champs : [Ville] => invalidMessageCity :" . $data['Ville']. " \n");
                $booValid = FALSE;
            }

            // Champs Pays.
            if( 'Pays' == $field && TRUE === isset($data['Pays']) && -1 == trim($data['Pays']) ){
                $this->_formErrorMessagesMap->add('countryMessage', str_replace('%%Field%%', Translate(6), Translate(2605,Application::getLanguage())));
                $log->write($log_entete . "Champs : [Pays] => emptyMessageCountry :" . $data['Pays']. " \n");
                $booValid = FALSE;
            }

            // Champs Telephone.
            if( 'Telephone' == $field && TRUE === empty($data['Telephone']) ){
                $this->_formErrorMessagesMap->add('phoneMessage', str_replace('%%Field%%', Translate(116), Translate(2605,Application::getLanguage())));
                $log->write($log_entete . "Champs : [Telephone] => emptyMessageTelephoneNumber \n");
                $booValid = FALSE;
            }

            // Champs Email.
            if( 'Email' == $field && TRUE === empty($data['Email']) ) {
                $this->_formErrorMessagesMap->add('emailMessage', str_replace('%%Field%%', Translate(299), Translate(2605,Application::getLanguage())));
                $log->write($log_entete . "Champs : [Email] => emptyMessageEmail \n");
                $booValid = FALSE;
            }
            else if ( ('Email' == $field) && (1 !== preg_match('/^.+@.+\..+$/', trim($data['Email'])) || FALSE !== mb_strpos(trim($data['Email']), "'", 0, PROJECT_CHARSET) )){

                $this->_formErrorMessagesMap->add('emailMessage', str_replace('%%Field%%', Translate(299), Translate(2601,Application::getLanguage())));
                $log->write($log_entete . "Champs : [Email] => invalidMessageEmail :" . $data['Email']. " \n");
                $booValid = FALSE;
            }
        }
        return $booValid;

    }

    /**
     * @addtotheme Gestion du visiteur sur le site public
     * @section Identification
     * Initialisation du type d'identification va permettre de définir les
     * champs à demander lors de l'affichage du formulaire, ainsi que les champs
     * obligatoires. effectue les vérifications nécessaires si le visiteur est
     * déjà connu.
     * @param string $Type Le type d'identification demandé : conditionne les
     * champs à demander et l'obligation de les remplir (pour l'instant, les
     * valeurs possibles sont :
     * 'DemTel','DemandeLien','goToWeb','AboNews','Identification','Demande')
     * @return boolean Si le validateur est Valide ou non
     */
    /*
     * todo: passer le typeDem en parametre
     */
    function Identification($Type) {
        $this->TypeIdentif = $Type;
        switch ($this->TypeIdentif) {
            case "DemTel" :
                $this->Champs = array("MrMme","Nom","Prenom","Pays","Email","Telephone");
                $this->ChampsOblig = array("MrMme", "Nom", "Prenom", "Pays", "Email", "Telephone");
                if ((Application::getSiteId() == "di" || "me" == Application::getSiteId()) || Application::getVisitorType() == "pro") {
                    array_push($this->Champs, "Societe");
                    array_push($this->ChampsOblig, "Societe");
                }
                break;
            case "DemandeLien" :
                $this->Champs = array("MrMme","Nom","Prenom","Pays","Email","Telephone");
				$this->ChampsOblig = array("MrMme","Nom","Prenom","Pays","Email","Telephone");
				if ((Application::getSiteId() == "di" || "me" == Application::getSiteId()) || $this->getVisitorType() == "pro") {
                    array_push($this->Champs, "Societe", "Activite", "WebSociete");
                    array_push($this->ChampsOblig, "Societe");
                }
                break;
            case "GoToWeb" :
                $this->Champs = array("MrMme", "Nom", "Prenom", "Pays", "Email");
                $this->ChampsOblig = array("MrMme", "Nom", "Prenom", "Pays", "Email");
                if (((Application::getSiteId() == "di" || "me" == Application::getSiteId()) || $this->getVisitorType() == "pro")) {
                    array_push($this->Champs, "Societe");
                    array_push($this->ChampsOblig, "Societe");
                }
                break;
            case "AboNews" :
                $this->Champs = array("MrMme", "Nom", "Prenom", "Pays", "Email", 'Societe');
                $this->ChampsOblig = array("MrMme", "Nom", "Prenom", "Pays", "Email");
                if ($this->getVisitorType() == "pro") {
                   array_push($this->ChampsOblig, "Societe");
                }
                break;
            case "Identification" :
                $this->Champs = array("MrMme", "Nom", "Prenom", "Societe", "Ville", "Pays", "Service"); //"WebSociete","Fonction"
                $this->ChampsOblig = array("MrMme", "Nom", "Prenom", "Societe", "Ville", "Pays", "Service"); // "Fonction"
                $this->Width = 420;
                $this->Height = 340;
                break;
            case "Demande" :
                $this->Champs = array("MrMme", "Nom", "Prenom");
                $this->ChampsOblig = array("MrMme", "Nom", "Prenom");
                if ($this->getVisitorType() == "pro") {
                    array_push($this->Champs, "Societe","WebSociete");
                    array_push($this->ChampsOblig, "Societe");
                    array_push($this->Champs, "Activite");
                    if (Application::getSiteId() == "di" || "me" == Application::getSiteId()) {
                        array_push($this->Champs, "Service", "Effectif"); //"Fonction","Activite"
                        array_push($this->ChampsOblig, "Service", "Effectif"); //"Fonction","Activite"
                    }
                }
                array_push($this->Champs,		"adresse1","CP","Ville","Pays","Telephone"); //,"adresse2","adresse3","Fax"
                array_push($this->ChampsOblig,	"adresse1","CP","Ville","Pays","Telephone");
                array_push($this->Champs, "Email");
                array_push($this->ChampsOblig, "Email");
                array_push($this->Champs, "DernierDevis");
                break;

            case 'ModifyProfile':
                $this->Champs = array('MrMme', 'Nom', 'Prenom', 'Societe', 'WebSociete', 'adresse1', 'CP', 'Ville', 'Pays', 'Telephone', 'Email');
                if (Application::getSiteId() == "di" || "me" == Application::getSiteId()) {
                    array_push($this->Champs, 'Effectif', 'Service', 'Fonction', 'Activite');
                }
                $this->ChampsOblig = array('MrMme', 'Nom', 'Prenom', 'adresse1', 'CP', 'Ville', 'Pays', 'Telephone', 'Email');
                break;
        }

        if (is_numeric($this->IDV) && $this->IDV && $this->Activ) {
            $this->GetVisiteur();
        }
    }

    /**
     * Accessor to know fields that are required
     * @return array an array with key = name of field and value=true or false if required or not.
     */
    public function getRequiredFieldForIdentification() {
        $return = array();
        foreach ($this->Champs as $champs) {
            $return[$champs] = false;
            if (in_array($champs, $this->ChampsOblig)) {
                $return[$champs] = true;
            }
        }
        return $return;
    }

    /**
     * Accessor to know fields that are mandatory
     * @return array
     */
    public function getMandatoryFields() {
        return $this->ChampsOblig;
    }

    /**
     * Supprime les images du logo associé au visiteur
     */
    public function deleteLogoVisiteurPro() {
        require_once(Application::getPathBeginning() . "/private/DiPoPImageNe.class.php");
        $path = "/home/dirind/www/" . Application::getSiteName() . "/images_" . Application::getSiteId() . '/visiteur/logo-vo/';
        $imgObj = new DiPopImageNe($path);
        if ($imgObj->delete_images_visiteurPro($this->IDV)) {
            echo('1');
        }
    }

    /**
     * set visitor's ID
     */
    public function setIDV($value) {
        $this->IDV = $value;
    }

    /**
     * Returns the visitor's ID
     * @return int
     */
    function getIDV() {
        return $this->IDV;
    }

    /**
     * Vérifie si le visiteur est bien enregistré dans la base.
     *
     * @param integer $visitorID Identifiant du visiteur.
     *
     * @return boolean
     */
    protected function _isVisitorExistOnDatabase($visitorID) {

        $sql = "
            SELECT
                id
            FROM
                Visitor
            WHERE
                ID = " . $visitorID . ";";
            $res = mysql_load_balanced_query($sql);
        if ($res) {
            return TRUE;
        }

        return FALSE;
    }

    /**
     * Initilise le type de visiteur.
     *
     * @param integer $visitorID Identifiant du visiteur.
     *
     * @return string
     */
    protected function _initVisitorType($visitorID) {
        $cookie_or_request_idv_type = Application::getVisitorType();
        if (NULL === $cookie_or_request_idv_type) {
            if (!empty($visitorID)) {
                $this->visitorType = 'pro';
                $sql = "
    			SELECT
                    visitorType
    			FROM
                    RegisteredVisitor
    			WHERE
                    ID = '" . $visitorID . "' limit 1; ";
                $res = mysql_load_balanced_query($sql);
                if (is_resource($res) && $row = mysql_fetch_assoc($res)) {
                    $this->visitorType = $row['visitorType'];
                }

                LibCookies::_SetCookie("TypeVis", $this->visitorType, time() + 3600, "/");

            }
        } else {
            $this->visitorType = $cookie_or_request_idv_type;
            LibCookies::_SetCookie("TypeVis", $this->visitorType, time() + 3600, "/");
        }
    }

    /**
     * @param string $type : visitor type
     */
    protected function _setVisitorType($type) {
        $this->visitorType = $type;
    }

    /**
     * get visitor type
     *
     * @return string
     */
    public function getVisitorType() {
        return $this->visitorType;
    }

    /**
     * get Map des messages d'erreur du form.
     *
     * @return Map
     */
    public function getFormErrorMessagesMap() {
        return $this->_formErrorMessagesMap;
    }


    /**
     * Vider la Map des messages d'erreur du form.
     *
     */
    public function clearFormErrorMessagesMap() {
        $this->_formErrorMessagesMap = new Map();
    }

    /**
     * Get string stated fields needed for validation
     * ex: Nom, Prenom, MrMme, CITY, EMAIL, Telephone
     * Uppercase string means incomplete field, while normal writing means field is filled
     *
     * @param array $data : intial data
     * @return string
     */
    public function getIncompleteFields($data = false) {
        $return = array();
        if (!$data) {
            $data = $this->Visiteur;
        }

        foreach ($this->ChampsOblig as $field) {
            if (!isset($data[$field])) {
                $return[] = mb_strtoupper($field, PROJECT_CHARSET);
            } else {
                $fieldContent = trim($data[$field]);
                if (empty($fieldContent)) {
                    $return[] = mb_strtoupper($field, PROJECT_CHARSET);
                } else {
                    $return[] = $field;
                }
            }
        }
        $return = implode(', ', $return);
        return $return;
    }

    /**
     * Methode permettant de vérifier si le visiteur est blackliste.
     *
     * @return boolean
     */
    public function isVisitorBlacklisted() {
        return (boolean)$this->Visiteur['isBlacklisted'];
    }
}

?>
