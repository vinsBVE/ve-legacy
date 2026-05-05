<?php
/**
 * Manager pour le SSO java.
 *
 * @author simon.robert
 */

/**
 * Manager pour le SSO java.
 */
class SSOWebServiceManager
{

    /**
     * URL de base du webservice SSO.
     *
     * @var string
     */
    private $baseWebServiceUrl;

    /**
     * Constructeur
     */
    public function __construct()
    {
        $config = Application::getIocComponent('SsoWebServiceManagerConfigBean');
        $this->baseWebServiceUrl = $config->getUrl();
    }

    /**
     * Encrypte une chaîne.
     *
     * @param string $value Chaine à encrypter.
     */
    public function encrypt($value)
    {
        $url = $this->baseWebServiceUrl . '/encrypt/' .  rawurlencode($value);
        $response = json_decode(file_get_contents($url), TRUE);
        return $response['content'];
    }

    /**
     * Decrypte une chaîne.
     *
     * @param string $value Chaine à décrypter.
     */
    public function decrypt($value)
    {
        $url = $this->baseWebServiceUrl . '/decrypt/' . $value;
        // Ajout de l'url décode suite au #18923.
        $response = json_decode(rawurldecode(file_get_contents($url)), TRUE);
        return $response['content'];
    }

}

?>
