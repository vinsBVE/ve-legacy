<?php
/**
 * Gestionaire des services des stands.
 *
 * @author nicolas.surian
 */

/**
 * Classe façade des services ve ng de gestion du stand.
 */
class ExhibitorManager
{

    /**
     * Service de gestion des exposants.
     *
     * @var ExhibitorService
     */
    private $_exhibitorService;

    /**
     * Service de gestion des produits.
     *
     * @var ProductService
     */
    private $_productService;

    /**
     * Service des sociétés.
     *
     * @var CompanyService
     */
    private $_companyService;

    /**
     * Conteneur IoC des conseils en ligne.
     *
     * @var IOCCOntainer
     */
    private $_iocContainer;

    /**
     * Gestionnaire des erreurs.
     *
     * @var ErrorManager
     */
    private $_errorManager;

    /**
     * Récupère le logger.
     *
     * @var LoggerWrapper
     */
    private $_logger;

    /**
     * Config.
     *
     * @var ExhibitorConfigBean
     */
    private $_exhibitorConfigBean;

    /**
     * Construit une instance du gestionnaire des services du stand.
     *
     * @throws Exception En cas d'erreur d'initialisation de l'IoC.
     */
    public function __construct()
    {
        try {
            // Initialisation du container de l'IoC.
            $this->_iocContainer        = IOCManager::getContainerInstance();
            $this->_errorManager        = $this->_iocContainer->getComponent('ErrorManager');
            $this->_exhibitorService    = $this->_iocContainer->getComponent('ExhibitorService');
            $this->_productService      = $this->_iocContainer->getComponent('ProductService');
            $this->_companyService      = $this->_iocContainer->getComponent('CompanyService');
            $this->_exhibitorConfigBean = $this->_iocContainer->getComponent('ExhibitorConfigBean');
            $loggingService             = $this->_iocContainer->getComponent('LoggingService');
            $this->_logger              = $loggingService->getLogger($this->_exhibitorConfigBean->getServiceFileLoggerName());
        } catch (Exception $e) {
            // Impossible d'initialiser l'IOC ou les différents composants essentiels => envoi de mail().
            require_once '/home/dirind/www/www/scripts/mail_multipart.fun.php';
            $to      = 'dev-error-prod@virtual-expo.com';
            $subject = '[' . Application::getSiteId() . ']Erreur d\'initialisation de l\'IOC';
            $html    = NULL;
            $text    = 'Impossible d\'initialiser l\'IOC ou les différents composants essentiels dans lib/exhibitor/ExhibitorManager.php (Container IOC et ErrorManager) :\n
                Exception reçue : ' . $e->getMessage() . '\n
                StackTrace : ' . $e->getTraceAsString();
            $moreheader = NULL;
            $format     = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
            throw $e;
        }
    }

    /**
     * Retourne le logger du service.
     *
     * @return LoggerWrapper
     */
    public function getLogger()
    {
        return $this->_logger;
    }

    /**
     * Retourne les infos de base de la société.
     *
     * @param integer $companyId ID de la société.
     *
     * @return ShortCompanyBean
     * @throws Exception Si la société n'a pas été trouvée.
     */
    public function getShortCompanyBean($companyId)
    {
        try {
            // Récupération du bean des données essentielles de la société.
            $shortCompanyBean = $this->_companyService->getShortCompanyBean($companyId, Application::getSiteId(), Application::getLanguage());

            // On ajoute le protocole devant les url qui n'en aurait pas.
            // Correction incident 2344 problème de redirection 404 sur liens sans http. (reprise code popfactory sur ElementCompany).
            $shortCompanyBean->setCadLink($this->_checkUrl($shortCompanyBean->getCadLink()));
            $shortCompanyBean->setWebSiteAdress($this->_checkUrl($shortCompanyBean->getWebSiteAdress()));
            $shortCompanyBean->setWebSiteLabel($this->_checkUrl($shortCompanyBean->getWebSiteLabel()));

            return $shortCompanyBean;

        } catch (Exception $e) {
            $this->_errorManager->manageError($e, $this->_exhibitorConfigBean->getServiceFileLoggerName());
            throw $e;
        }
    }

    /**
     * Vérifie qu'il y a des produits en ligne pour la société.
     *
     * @param integer $companyId Identifiant de la société.
     *
     * @return boolean
     */
    public function hasOnlineProducts($companyId)
    {
        try {
            // On force le typage du paramètre.
            $companyId = TypeCaster::toInteger($companyId);
            $contextBean = WebContextManagerImpl::getContextBean();
            $siteName = $contextBean->getSiteBean()->getName();
            $strLanguage = $contextBean->getLanguage();

            return $this->_companyService->hasOnlineProducts($siteName, $strLanguage, $companyId);
        } catch (Exception $e) {
            $this->_errorManager->manageError($e, $this->_exhibitorConfigBean->getServiceFileLoggerName());
        }

        return FALSE;
    }

    /**
     * Vérifie s'il existe des pdf en ligne pour la société.
     *
     * @param integer $companyId Identifiant de la société.
     * @param string  $language  Langue du PDF.
     * @param integer $statusCom Statut Com de la Société.
     *
     * @return boolean.
     */
    public function hasOnlineCatalogs($companyId, $language, $statusCom)
    {
        if (FALSE !== Permissions::getPermissionOnLine('SHOW_PDF', $statusCom)) {
            try {
                return $this->_companyService->hasOnlineCatalogs($companyId, $language, Application::getSiteId());
            } catch (Exception $e) {
                $this->_errorManager->manageError($e, $this->_exhibitorConfigBean->getServiceFileLoggerName());
            }
        }

        return FALSE;
    }

    /**
     * Récupère les données nécessaires à la création de l'url vers la page salon de l'exposant.
     *
     * La map est formattée comme ceci:
     *                                        companyName     => Nom de la société,
     *                                        companyId       => Identifiant de la société,
     *                                        participationId => Identifiant de la participation au premier salon de la liste.
     *
     * @param integer $companyId Identifiant de la Société.
     * @param string  $language  Langue de la traduction du salon.
     * @param integer $statusCom Statut Com de la Société.
     *
     * @return Map Ou NULL si aucune données n'a été trouvées.
     */
    public function getExhibitionUrlDatasMap($companyId, $language, $statusCom)
    {
        if (FALSE !== Permissions::getPermissionOnLine('SHOW_SALON', $statusCom)) {
            try {
                return $this->_exhibitorService->getExhibitionUrlDatasMap($companyId,
                                                                          $language,
                                                                          Application::getSiteId()
                                                                      );
            } catch (Exception $e) {
                $this->_errorManager->manageError($e, $this->_exhibitorConfigBean->getServiceFileLoggerName());
            }
        }

        return NULL;
    }

    /**
     * Retourne un "ProductVideoShortBean" de la vidéo corporate (si elle n'existe pas dans la langue courante, on récupère celle par défaut en En).
     *
     * @param integer $companyId Identifiant de la société.
     * @param string  $strDbName Nom du site courant.
     * @param string  $language  Langue du site courant.
     *
     * @return ProductVideoShortBean Ou NULL si aucune vidéo trouvée.
     */
    public function findProductVideoShortBean($companyId, $strDbName, $language)
    {
        try {
            return $this->_companyService->findProductVideoShortBean($companyId, $strDbName, $language);
        } catch (Exception $e) {
            $this->_errorManager->manageError($e, $this->_exhibitorConfigBean->getServiceFileLoggerName());
        }

        return NULL;
    }

    /**
     * Récupère l'id du produit principal d'une société.
     *
     * @param SiteBean $siteBean     Bean du site.
     * @param integer  $intCompanyId Identifiant de la société.
     * @param string   $strLanguage  La langue dans laquelle il faut récupérer le produit.
     *
     * @return integer
     */
    public function getMainProductIdByCompanyId($siteBean, $intCompanyId, $strLanguage)
    {
        return $this->_productService->getMainProductIdByCompanyId($siteBean, $intCompanyId, $strLanguage);
    }

    /**
     * Vérifie l'url commence par "http" ou "https", sinon on la renvoie avec le protocole "http" devant.
     *
     * @param string $url Url a vérifier.
     *
     * @return string
     */
    private function _checkUrl($url)
    {
        $url = trim($url);
        if (!empty($url) && !preg_match('/^http[s]?:\/\/.*/', $url)) {
            return 'https://' . $url;
        }

        return $url;
    }

}

?>
