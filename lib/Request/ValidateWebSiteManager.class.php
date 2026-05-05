<?php
/**
 * Classe utilitaire pour la validation du site web.
 *
 * @author samir.chtioui
 *
 */
class ValidateWebSiteManager
{
    /**
     * Conteneur IoC.
     *
     * @var IOCCOntainer
     */
    private $_iocContainer;

    /**
     * Helper.
     *
     * @var ValidateWebSiteHelper.
     */
    private $_validateWebSiteHelper;

    /**
     * Constructeur du manager.
     */
    public function __construct()
    {
        try {
            // Initialisation du container de l'IoC
            $this->_iocContainer            = IOCManager::getContainerInstance();
            $this->_validateWebSiteHelper   = $this->_iocContainer->getComponent('ValidateWebSiteHelper');


        } catch (Exception $e) {
            // Impossible d'initialiser l'IOC ou les différents composants essentiels => envoi de mail()
            require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
            $to      = 'dev-error-prod@virtual-expo.com';
            $subject = "[".Application::getSiteId()."]Erreur d'accès au composant ValidateWebSiteHelper via l'IOC";
            $html    = null;
            $text    = "Impossible d'accéder au composant ValidateWebSiteHelper dans lib/Request/validateWebSiteManager.class.php :\n
                Exception reçue : ".$e->getMessage()."\n
                StackTrace : ".$e->getTraceAsString();
            $moreheader = NULL;
            $format     = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
            throw $e;
        }
    }

    /**
     * Résolution DNS d'une adresse IP.
     *
     * @param string $strHost Le hostName ou adresse IP.
     * @param string $strType Le type de la validation.
     *
     * @return boolean.
     * @throws InvalidArgumentException Si l'un des params n'est pas correct.
     */
    public function checkDnsForWebSite($strHost, $strType)
    {
        return $this->_validateWebSiteHelper->checkDnsForWebSite($strHost, $strType);
    }

}
?>
