<?php
/**
 * Classe utilitaire pour le cache.
 *
 * @author cedric.barbero
 *
 */
class CacheManager
{
    /**
     * Conteneur IoC.
     *
     * @var IOCCOntainer
     */
    private $_iocContainer;

    /**
     * Manager de cache pour sauvegarde du registre.
     *
     * @var ObjectCacheManager
     */
    private $_objectCacheManager;

    /**
     * Constructeur du manager.
     */
    public function __construct()
    {
        try {
            // Initialisation du container de l'IoC
            $this->_iocContainer       = IOCManager::getContainerInstance();
            $this->_objectCacheManager    = $this->_iocContainer->getComponent('ObjectCacheManager')->getObjectCache();
        } catch (Exception $e) {
            // Impossible d'initialiser l'IOC ou les différents composants essentiels => envoi de mail()
            require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
            $to      = 'dev-error-prod@virtual-expo.com';
            $subject = "[".Application::getSiteId()."]Erreur d'initialisation de l'IOC";
            $html    = null;
            $text    = "Impossible d'initialiser l'IOC ou les différents composants essentiels dans lib/cache/ObjectCacheManager.class.php (Container IOC et ErrorManager) :\n
                Exception reçue : ".$e->getMessage()."\n
                StackTrace : ".$e->getTraceAsString();
            $moreheader = NULL;
            $format     = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
            throw $e;
        }
    }

    /**
     * Set la valeur d'un objet dans la mémoire du registre.
     *
     * @param string  $strKey              Cle de l'objet.
     * @param mixed   $mixedValue          La valeur de l'objet.
     * @param integer $intCacheRegistryTTL Valeur en seconde du TTL de mise en cache de la registry.
     *
     * @return void
     */
    public function setObject($strKey, $mixedValue, $intCacheRegistryTTL)
    {
        $this->_objectCacheManager->setObject($strKey, $mixedValue, $intCacheRegistryTTL);
    }

    /**
     * Renvoie la valeur d'un objet dans la mémoire du registre.
     *
     * @param string  $strKey  Cle de l'objet.
     *
     * @return mixed
     */
    public function getObject($strKey)
    {
        return $this->_objectCacheManager->getObject($strKey);
    }
}

?>
