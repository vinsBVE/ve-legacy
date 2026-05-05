<?php
/**
 * Classe utilitaire pour la gestion des positions kwrefs chez ranks api.
 *
 * @author samir.chtioui
 *
 */
class KwrefPositionManager
{
    /**
     * Conteneur IoC du KwrefPositionManager.
     *
     * @var IOCCOntainer
     */
    private $_iocContainer;
    
    /**
     * Service de la gestion des positions.
     *
     * @var kwrefPositionService
     */
    private $_kwrefPositionService;

    /**
     * Constructeur du manager.
     */
    public function __construct()
    {
        try {
            // Initialisation du container de l'IoC
            $this->_iocContainer            = IOCManager::getContainerInstance();
            $this->_kwrefPositionService    = $this->_iocContainer->getComponent('KwrefPositionService');
            
                        
        } catch (Exception $e) {
            // Impossible d'initialiser l'IOC ou les différents composants essentiels => envoi de mail()
            require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
            $to      = 'dev-error-prod@virtual-expo.com';
            $subject = "[".Application::getSiteId()."]Erreur d'initialisation de l'IOC";
            $html    = null;
            $text    = "Impossible d'initialiser l'IOC ou les différents composants essentiels dans lib/kwref/KwrefPositionManager.class.php (Container IOC) :\n
                Exception reçue : ".$e->getMessage()."\n
                StackTrace : ".$e->getTraceAsString();
            $moreheader = NULL;
            $format     = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
            throw $e;
        }
    }
    
    /**
     * Récupérer le bean kwrefPosition.
     *
     * @param SiteBean $siteBean    Le Bean du site.
     * @param integer  $intKwrefId  Identifiant du kwref.
     *
     * @return TypedMap
     * @throws InformationSystemException Erreur lors de la récupération.
     */
    public function getListKwrefPositionBean(SiteBean $siteBean, $intKwrefId)
    {
        return $this->_kwrefPositionService->getListKwrefPositionBean($siteBean, $intKwrefId);
    }
    
    /**
     * Trier le tableau par la valeur 'pos' pour chaque langue
     * 
     * @param array  $array
     * @param string $key
     * 
     * @return void
     */
    public function arrSortByPos(&$array, $key) 
    {
        $sorter = array();
        $tab = array();
        reset($array);
        
        foreach ($array as $keys => $value) {
            $sorter[$keys] = $value[$key];
        }
        
        asort($sorter);
        
        foreach ($sorter as $keys => $value) {
            $tab[$keys]=$array[$keys];
        }
        
        $array = $tab;
    }    
}
?>
