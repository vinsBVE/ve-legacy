<?php

/**
 * Gestionaire des services des éléments.
 *
 * @author cedric.barbero
 */

/**
 * Classe façade des services ve ng de gestion des éléments.
 */
class ElementManager {

    /**
     * Service de gestion des pdf.
     *
     * @var PdfService
     */
    private $_pdfService;

    /**
     * Conteneur IoC des conseils en ligne.
     *
     * @var IOCCOntainer
     */
    private $_iocContainer;

    /**
     * Construit une instance du gestionnaire des services du stand.
     *
     * @throws Exception En cas d'erreur d'initialisation de l'IoC.
     */
    public function __construct() {
        try {
            // Initialisation du container de l'IoC.
            $this->_iocContainer = IOCManager::getContainerInstance();
            $this->_pdfService = $this->_iocContainer->getComponent('PDFService');
        } catch (Exception $e) {
            // Impossible d'initialiser l'IOC ou les différents composants essentiels => envoi de mail().
            require_once Application::getPathBeginning() . '/scripts/mail_multipart.fun.php';
            $to = 'dev-error-prod@virtual-expo.com';
            $subject = '[' . Application::getSiteId() . ']Erreur d\'initialisation de l\'IOC';
            $html = NULL;
            $text = 'Impossible d\'initialiser l\'IOC ou les différents composants essentiels dans lib/element/ElementMangage.class.php (Container IOC et ErrorManager) :\n
                Exception reçue : ' . $e->getMessage() . '\n
                StackTrace : ' . $e->getTraceAsString();
            $moreheader = NULL;
            $format = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
            throw $e;
        }
    }

    /**
     * Retourne le Bean d'un PDF.
     *
     * @param string  $siteName Le site.
     * @param integer $pdfId    ID du PDF.
     *
     * @return PDFBean Le bean du PDF.
     */
    public function getPdfBeanById($siteName, $pdfId) {
        return $this->_pdfService->getPdfBeanById($siteName, $pdfId);
    }

}

?>
