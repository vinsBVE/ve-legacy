<?php
/**
 * Classe utilitaire pour les conseils en ligne.
 *
 * @author nicolas.surian
 * @version $Id$
 *
 */
class OnlineAdviceManager
{

    /**
     * Définit le pattern de base des url du module conseil en ligne du BO.
     *
     * @var string
     */
    private static $_backofficeUrlPattern = 'http://backoffice.%s.%s/onlineadvice/';

    /**
     * Définit la base de l'url du backoffice.
     *
     * @var string
     */
    private $_backofficeUrl;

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
     * Config des conseils en ligne.
     *
     * @var OnlineAdviceConfigBean
     */
    private $_onlineAdviceConfigBean;

    /**
     * Services des conseils en ligne.
     *
     * @var OnlineAdviceService
     */
    private $_onlineAdviceService;

    /**
     * Instance du FileHelper.
     *
     * @var FileHelper
     */
    private $_fileHelper;

    /**
     * Constructeur du manager.
     */
    public function __construct()
    {
        try {
            // Initialisation du container de l'IoC
            $this->_iocContainer           = IOCManager::getContainerInstance();
            $this->_errorManager           = $this->_iocContainer->getComponent('ErrorManager');
            $this->_onlineAdviceConfigBean = $this->_iocContainer->getComponent('OnlineAdviceConfigBean');
            $this->_onlineAdviceService    = $this->_iocContainer->getComponent('OnlineAdviceService');
            $this->_fileHelper             = $this->_iocContainer->getComponent('FileHelper');
        } catch (Exception $e) {
            // Impossible d'initialiser l'IOC ou les différents composants essentiels => envoi de mail()
            require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
            $to      = 'dev-error-prod@virtual-expo.com';
            $subject = "[".Application::getSiteId()."]Erreur d'initialisation de l'IOC";
            $html    = null;
            $text    = "Impossible d'initialiser l'IOC ou les différents composants essentiels dans lib/onlineadvice/OnlineAdviceManager.php (Container IOC et ErrorManager) :\n
                Exception reçue : ".$e->getMessage()."\n
                StackTrace : ".$e->getTraceAsString();
            $moreheader = NULL;
            $format     = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
            throw $e;
        }

        $this->_backofficeUrl = sprintf(self::$_backofficeUrlPattern,
            Application::getSiteLabel(),
            Application::getDomainByLanguage(TRUE)
        );

    }

    /**
     * Récupère un conseil en ligne pour le kwref, le site et la langue en cours.
     *
     * @param integer $kwRefId Identifiant du kwref courant.
     *
     * @return OnlineAdviceBean
     */
    public function getOnlineAdvice($kwRefId)
    {
        try {
            $kwRefId = TypeCaster::toInteger($kwRefId);
            $siteName         = Application::getSiteId();
            $lang             = mb_strtolower(Application::getLanguage(), PROJECT_CHARSET);
            $onlineAdviceBean = $this->_onlineAdviceService->getAdvice($kwRefId, $siteName, $lang);

            if (TRUE === $onlineAdviceBean->getOnline()) {
                return $onlineAdviceBean;
            } else {
                return NULL;
            }
        } catch (Exception $e) {
            // En cas d'exception, probablement dû au cache objet (CF. ticket #4612) qui sert une page kwref dont l'objet a été supprimé de la bdd.
            // On l'intercepte et on renvoi NULL pour ne pas casser le rendu de la page.
            $this->_errorManager->manageError($e, OnlineAdviceConfigBean::SERVICE_LOGGER_CHANNEL);
            return NULL;
        }
    }

    /**
     * Renvoie l'url du formulaire d'edition du conseil en ligne.
     *
     * @param integer $kwRefId Identifiant du KwRef.
     * @param string  $lg      Langue du KwRef.
     *
     * @return string
     */
    public function getOnlineAdviceEditUrl($kwRefId, $lg) {
        return sprintf(
            '%sedit/kwRef/%s/lg/%s',
            $this->_backofficeUrl,
            $kwRefId, mb_strtolower($lg, PROJECT_CHARSET)
        );
    }

    /**
     * Renvoie l'url de l'interface de pré-visualisation du conseil en ligne.
     *
     * @param integer $kwRefId Identifiant du KwRef.
     * @param string  $lg      Langue du KwRef.
     *
     * @return string
     */
    public function getOnlineAdvicePreviewUrl($kwRefId, $lg) {
        return sprintf(
            '%spreview/kwRef/%s/lg/%s',
            $this->_backofficeUrl,
            $kwRefId, mb_strtolower($lg, PROJECT_CHARSET)
        );
    }

    /**
     * Renvoie l'url du formulaire de traduction du conseil en ligne.
     *
     * @param integer $kwRefId  Identifiant du KwRef.
     * @param string  $sourceLg Langue source du conseil à traduire.
     * @param string  $targetLg Langue cible du conseil à traduire.
     *
     * @return string
     */
    public function getOnlineAdviceTranslateUrl($kwRefId, $sourceLg, $targetLg) {
        return sprintf(
            '%stranslate/kwRef/%s/sourceLg/%s/targetLg/%s',
            $this->_backofficeUrl,
            $kwRefId, mb_strtolower($sourceLg, PROJECT_CHARSET), mb_strtolower($targetLg, PROJECT_CHARSET)
        );
    }

    /**
     * Retourne la liste des options de langue pour les conseils en ligne.
     *
     * @param string $langSelected Langue sélectionnée.
     *
     * @return string
     */
    public function renderCelLanguageOptions($langSelected) {
        $frSelected = 'fr' == $langSelected ? ' selected="selected"' : '';
        $enSelected = 'en' == $langSelected ? ' selected="selected"' : '';
        $deSelected = 'de' == $langSelected ? ' selected="selected"' : '';
        $esSelected = 'es' == $langSelected ? ' selected="selected"' : '';
        $itSelected = 'it' == $langSelected ? ' selected="selected"' : '';
        return <<<EOF
<option value=""></option>
<option value="fr"$frSelected>Fr</option>
<option value="en"$enSelected>En</option>
<option value="de"$deSelected>De</option>
<option value="es"$esSelected>Es</option>
<option value="it"$itSelected>It</option>
EOF;
    }

    /**
     * Retourne un collection de status indéxés par la langue du conseil en ligne.
     *
     * @param integer $kwRefId  Identifiant du kwRef.
     * @param string  $siteName Nom du site courant.
     *
     * @return Map
     */
    public function getAllOnlineAdviceStatusForKwref($kwRefId, $siteName)
    {
        try {
            $kwRefId = TypeCaster::toInteger($kwRefId);
            return $this->_onlineAdviceService->getAllAdviceStatusForKwRef($kwRefId, $siteName);
        } catch (Exception $e) {
            $this->_errorManager->manageError($e, OnlineAdviceConfigBean::SERVICE_LOGGER_CHANNEL);
        }
        return new Map();
    }

    /**
     * Supprime les conseils en ligne du kwref courant ainsi que tous les enregistrements associés.
     *
     * @param integer $kwRefId  Identifiant du kwRef courant.
     * @param string  $siteName Nom du site courant.
     *
     * @return void
     */
    public function deleteOnlineAdviceForKwref($kwRefId, $siteName)
    {
        try {
            $kwRefId = TypeCaster::toInteger($kwRefId);
            $this->_onlineAdviceService->deleteAllForKwref($kwRefId, $siteName);
        } catch (Exception $e) {
            $this->_errorManager->manageError($e, OnlineAdviceConfigBean::SERVICE_LOGGER_CHANNEL);
        }
    }

    /**
     * Construit et renvoie l'url de l'image du kwref.
     *
     * @param integer $kwRefId
     *
     * @return string
     */
    public function getKwRefImageUrl($kwRefId)
    {
        $baseImageUrl = sprintf(
            'http://%s/images_%s%s',
            make_url_site(Application::getLanguage(),'img'),
            Application::getSiteId(),
            $this->_onlineAdviceConfigBean->getKwRefImageFrontFolder()
        );
        $fullImageUrl = $this->_fileHelper->buildUrlWithSubDirectory(
            $kwRefId,
            $baseImageUrl,
            $this->_onlineAdviceConfigBean->getKwRefImageNbOfSubDir()
        );
        return $fullImageUrl . $kwRefId . $this->_onlineAdviceConfigBean->getKwRefImageConvertExtension();
    }

    /**
     * Méthode qui récupère les libellé des sections en fonction du type de CEL.
     *
     * @param OnlineAdviceBean $onlineAdviceBean CEL courant.
     *
     * @return Map
     */
    public function getSectionLabels(OnlineAdviceBean $onlineAdviceBean)
    {
        // Récupération et traduction des libellés affichés.
        $onlineAdviceType = mb_strtolower($onlineAdviceBean->getKwRef()->getType(), PROJECT_CHARSET);
        $strLang = WebContextManagerImpl::getLanguage();

        $applicationIdDico = $this->_onlineAdviceConfigBean->getSectionLabelIDDico($onlineAdviceType, OnlineAdviceConfigBean::LABEL_KEY_APPLICATION);
        $applicationLabel = Translate($applicationIdDico, $strLang);

        $bibliographyIdDico = $this->_onlineAdviceConfigBean->getSectionLabelIDDico($onlineAdviceType, OnlineAdviceConfigBean::LABEL_KEY_BIBLIOGRAPHY);
        $bibliographyLabel = Translate($bibliographyIdDico, $strLang);

        $howToChooseIdDico = $this->_onlineAdviceConfigBean->getSectionLabelIDDico($onlineAdviceType, OnlineAdviceConfigBean::LABEL_KEY_HOW_TO_CHOOSE);
        $howToChooseLabel = Translate($howToChooseIdDico, $strLang);

        $tabIdDico = $this->_onlineAdviceConfigBean->getSectionLabelIDDico($onlineAdviceType, OnlineAdviceConfigBean::LABEL_KEY_TAB);
        $tabLabel = Translate($tabIdDico, $strLang);

        $technologiesIdDico = $this->_onlineAdviceConfigBean->getSectionLabelIDDico($onlineAdviceType, OnlineAdviceConfigBean::LABEL_KEY_TECHNOLOGIES);
        $technologiesLabel = Translate($technologiesIdDico, $strLang);

        $advantagesIdDico = $this->_onlineAdviceConfigBean->getSectionLabelIDDico($onlineAdviceType, OnlineAdviceConfigBean::LABEL_KEY_ADVANTAGES);
        $advantagesLabel = Translate($advantagesIdDico, $strLang);

        $disadvantagesIdDico = $this->_onlineAdviceConfigBean->getSectionLabelIDDico($onlineAdviceType, OnlineAdviceConfigBean::LABEL_KEY_DISADVANTAGES);
        $disadvantagesLabel = Translate($disadvantagesIdDico, $strLang);

        $sectionLabelsMap = new Map();
        $sectionLabelsMap->add(OnlineAdviceConfigBean::LABEL_KEY_ADVANTAGES, $advantagesLabel);
        $sectionLabelsMap->add(OnlineAdviceConfigBean::LABEL_KEY_APPLICATION, $applicationLabel);
        $sectionLabelsMap->add(OnlineAdviceConfigBean::LABEL_KEY_BIBLIOGRAPHY, $bibliographyLabel);
        $sectionLabelsMap->add(OnlineAdviceConfigBean::LABEL_KEY_DISADVANTAGES, $disadvantagesLabel);
        $sectionLabelsMap->add(OnlineAdviceConfigBean::LABEL_KEY_HOW_TO_CHOOSE, $howToChooseLabel);
        $sectionLabelsMap->add(OnlineAdviceConfigBean::LABEL_KEY_TAB, $tabLabel);
        $sectionLabelsMap->add(OnlineAdviceConfigBean::LABEL_KEY_TECHNOLOGIES, $technologiesLabel);
        return $sectionLabelsMap;
    }

    /**
     * Cherche s'il existe au moins un conseil en ligne source pour un KwRef dans un site donné.
     *
     * @param integer $kwRefId  Identifiant du kwRef courant.
     * @param integer $siteName Nom du site courant.
     *
     * @return boolean
     */
    public function hasAdviceForKwref($kwRefId, $siteName)
    {
        $kwRefId = TypeCaster::toInteger($kwRefId);
        ParametersValidator::assertStringAndNotEmpty($siteName);

        return $this->_onlineAdviceService->hasAdviceForKwref($kwRefId, $siteName);
    }
}
?>
