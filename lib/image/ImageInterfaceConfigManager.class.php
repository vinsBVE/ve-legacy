<?php
/**
 * Classe utilitaire pour les interfaces images.
 * 
 * @author cedric.barbero
 *
 */
class ImageInterfaceConfigManager
{
    /**
     * Conteneur IoC du ImageManager.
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
     * Bean de config des interfaces images.
     * 
     * @var ImageInterfaceConfigBean
     */
    private $_config;

    /**
     * Constructeur du manager.
     */
    public function __construct()
    {
        try {
            // Initialisation du container de l'IoC
            $this->_iocContainer       = IOCManager::getContainerInstance();
            $this->_errorManager       = $this->_iocContainer->getComponent('ErrorManager');
            $this->_config             = $this->_iocContainer->getComponent('ImageInterfaceConfigBean');
        } catch (Exception $e) {
            // Impossible d'initialiser l'IOC ou les différents composants essentiels => envoi de mail()
            require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
            $to      = 'dev-error-prod@virtual-expo.com';
            $subject = "[".Application::getSiteId()."]Erreur d'initialisation de l'IOC";
            $html    = null;
            $text    = "Impossible d'initialiser l'IOC ou les différents composants essentiels dans lib/image/ImageInterfaceConfig (Container IOC et ErrorManager) :\n
                Exception reçue : ".$e->getMessage()."\n
                StackTrace : ".$e->getTraceAsString();
            $moreheader = NULL;
            $format     = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
            throw $e;
        }
    }
    
    /**
     * Retourne les formats d'images à afficher dans une interface en fonction de la taille.
     *
     * @param string $strBusinessTypeName Le nom du BusinessType d'image ex : 'product', 'kwref'.
     * @param string $strInterfaceName    Le nom du l'interface ex : 'crop', 'preview'.
     * @param string $strSize             La taille souhaité ex : 'large', 'small'.
     *
     * @return array
     */
    public function getDisplayImageInformationsBySize($strBusinessTypeName, $strInterfaceName, $strSize)
    {
        return $this->_config->getDisplayImageInformationsBySize($strBusinessTypeName, $strInterfaceName, $strSize);
    }
}
?>
