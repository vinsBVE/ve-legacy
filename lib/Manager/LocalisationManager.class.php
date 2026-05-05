<?php
/**
 * Gestionnaire de localisation.
 *
 * @author dev
 */

/**
 * Description of Vitisitor.
 */
class LocalisationManager
{

    /**
     * Initialisation du plugin.
     *
     * @param LocationService $locationService Service de gestion de la localisation.
     * @param CookieHelper    $cookieHelper    Helper de gestion des cookies.
     * @param CountryService  $countryService  Service de gestion des pays.
     */
    public function __construct(LocationService $locationService, CookieHelper $cookieHelper, CountryService $countryService)
    {
        $this->_locationService = $locationService;
        $this->_cookieHelper    = $cookieHelper;
        $this->_countryService  = $countryService;
    }

    /**
     * Met à jour la localisation de l'utilisateur.
     *
     * @param string      $ip          Adresse ip de l'utilisateur.
     * @param string      $domain      Domaine de l'utilisateur.
     * @param string      $langue      Langue courante de l'utilisateur.
     */
    public function updateLocalisation($ip, $domain, $langue)
    {
        $country = $this->_cookieHelper->getCountryIdCookie();
        if (NULL !== $country && '8318' !== $country) {
            return;
        }

        try {
            $shortCountryBean = $this->_locationService->getShortCountryBeanByIp($ip, 'Fr');
            $currentCoutryId  = $shortCountryBean->getId();
        } catch (Exception $e) {
            $currentCoutryId = NULL;
        }

        $this->_cookieHelper->setCountryIdCookie($currentCoutryId, $domain);
    }

    /**
     * Retourn identifiant du country courant.
     *
     * @return integer
     */
    public function getCountryId()
    {
        return $this->_cookieHelper->getCountryIdCookie();
    }
}

?>
