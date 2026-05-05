<?php

class PageShowVisitorRequest {

    protected $_requestTokenId;

    public function init() {
        // Vérification des paramètres.
        if (FALSE === Application::isSetRequestParameter('token')) {
            die("No token ID");
        }

        $this->_requestTokenId = Application::getRequestParameterValue('token');
    }

    public function getRenderedContent() {
        $applicationLanguage = ucfirst(mb_strtolower(Application::getLanguage(), PROJECT_CHARSET));
        $siteName = mb_strtolower(Application::getSiteId(), PROJECT_CHARSET);
        // Ouverture en optimiste nécessaire car les "notices" générées ne sont pas catchable sur le front.
        $restResult = json_decode(@file_get_contents('http://10.80.36.11/request-management-ws/rest/request/' . $siteName . '/' . $applicationLanguage . '/VISITOR/' . $this->_requestTokenId));

        // Si aucun résultat ou impossible de décoder le JSON ou le code retour du webservice est différent de 200 on affiche un message d'erreur.
        if (NULL === $restResult OR TRUE === empty($restResult) OR 200 != $restResult->responseStatus) {
            echo Translate(2421);
            exit;
        }

        header('Content-Type: text/html; charset=utf-8');
        return $restResult->content;
    }

}

?>
