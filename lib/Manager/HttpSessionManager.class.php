<?php
/**
 * Implementation du manager de gestion de session.
 * 
 * @author dev
 */

/**
 * Description du HttpSessionManager.
 */
class HttpSessionManager
{
    
    /**
     * Service de gestion des sessions
     *
     * @var HttpSessionService 
     */
    private $_httpSessionService;
    
    /**
     * Initialise le httpSessionManager
     * 
     * @param HttpSessionService $httpSessionService Service de gestion des sessions.
     */
    public function __construct(HttpSessionService $httpSessionService)
    {
        $this->_httpSessionService = $httpSessionService;
    }

    /**
     * Met à jour la session utilisateur.
     * 
     * @param mixed  $salt   Grain de sel pour la contruction de la session utilisateur.
     * @param string $siteId Identifiant du site courant.
     * @param string $domain Nom de domaine.
     * 
     * @return HttpSessionBean
     */
    public function updateSession(ContextBean $contextBean, $salt, $domain)
    {
        return $this->_httpSessionService->updateSession($contextBean, $salt, $domain);
    }

    /**
     * Retourne le visiteur courant en fonction du ContextBean.
     *
     * @param ContextBean $contextBean Identifiant du site.
     *
     * @return VisiteurBean
     */
    public function getVisitor(ContextBean $contextBean)
    {
        return $this->_httpSessionService->getVisitor($contextBean);
    }

}
?>
