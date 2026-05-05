<?php
/**
 * Classe utilitaire pour la validation de l'adresse email.
 *
 * @author samir.chtioui
 *
 */
class ValidateEmailAddressManager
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
     * @var ValidateEmailAddressHelper.
     */
    private $_validateEmailAddressHelper;

    /**
     * Constructeur du manager.
     */
    public function __construct()
    {
        try {
            // Initialisation du container de l'IoC
            $this->_iocContainer            = IOCManager::getContainerInstance();
            $this->_validateEmailAddressHelper   = $this->_iocContainer->getComponent('ValidateEmailAddressHelper');


        } catch (Exception $e) {
            // Impossible d'initialiser l'IOC ou les différents composants essentiels => envoi de mail()
            require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
            $to      = 'dev-error-prod@virtual-expo.com';
            $subject = "[".Application::getSiteId()."]Erreur d'accès au composant ValidateEmailAddressHelper via l'IOC";
            $html    = null;
            $text    = "Impossible d'accéder au composant validateEmailAddressManager dans lib/Request/validateEmailAddressManager.class.php (Container IOC) :\n
                Exception reçue : ".$e->getMessage()."\n
                StackTrace : ".$e->getTraceAsString();
            $moreheader = NULL;
            $format     = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
            throw $e;
        }
    }

    /**
     * Contact du serveur distant avec une vérification que l'adresse email existe chez eux.
     *
     * @param string $strEmailAddress L'adresse email à vérifier.
     *
     * @return boolean.
     * @throws InvalidArgumentException Si le param n'est pas correct.
     */
    public function checkSmtpForEmailServer($strEmailAddress)
    {
        return $this->_validateEmailAddressHelper->checkSmtpForEmailServer($strEmailAddress);
    }

}
?>
