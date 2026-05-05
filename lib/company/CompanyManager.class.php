<?php
/**
 * Classe façade avec le CompanyService.
 * 
 * @author cedric.barbero
 *
 */
class CompanyManager
{
    /**
     * Conteneur IoC du CompanyManager.
     * 
     * @var IOCCOntainer
     */
    private $_iocContainer;

    /**
     * Service Company.
     * 
     * @var CompanyService
     */
    private $_companyService;

    /**
     * Constructeur du manager.
     */
    public function __construct()
    {
        try {
            // Initialisation du container de l'IoC
            $this->_iocContainer       = IOCManager::getContainerInstance();
            $this->_companyService     = $this->_iocContainer->getComponent('CompanyService');
        } catch (Exception $e) {
            // Impossible d'initialiser l'IOC ou les différents composants essentiels => envoi de mail()
            require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
            $to      = 'dev-error-prod@virtual-expo.com';
            $subject = "[".Application::getSiteId()."]Erreur d'initialisation de l'IOC";
            $html    = null;
            $text    = "Impossible d'initialiser l'IOC ou les différents composants essentiels dans lib/company/CompanyManager.class.php (Container IOC et ErrorManager) :\n
                Exception reçue : ".$e->getMessage()."\n
                StackTrace : ".$e->getTraceAsString();
            $moreheader = NULL;
            $format     = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
            throw $e;
        }
    }

    /**
     * Retourne TRUE si le service Gima de la société est disponible, sinon retourne FALSE.
     *
     * @param integer $intCompanyId ID de la société.
     * @param string  $strSiteName  Nom du site ex: ae, me.
     *
     * @return boolean
     */
    public function hasAvailableGimaService($intCompanyId, $strSiteName)
    {
        return $this->_companyService->hasAvailableGimaService($intCompanyId, $strSiteName);
    }

}
?>
