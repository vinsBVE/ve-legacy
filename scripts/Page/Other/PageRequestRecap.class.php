<?php
require_once Application::getPathBeginning() . '/scripts/Page/AbstractPageHtml.class.php';
require_once Application::getPathBeginning() . '/scripts/secure_cookie.fun.php';
require_once Application::getPathBeginning() . '/scripts/utils.fun.php';
require_once Application::getPathBeginning() . '/restricted/visiteurPrivate.class.php';
require_once Application::getPathBeginning() . '/scripts/View/ViewList/ViewListRequestRecap.class.php';

class PageRequestRecap extends AbstractPageHtml {

    /**
     * current language interface
     * @var string
     */
    protected $_language;

    /**
     * action to be done
     * @var string
     */
    protected $_action;

    /**
     * ID of Visitor
     * @var int
     */
    protected $_visitorId;

    /**
     * Data to be passed to View class
     * @var array
     */
    protected $_dataTobePassed = array();

    /**
     * Data of visitor
     * @var array
     */
    protected $_dataVisitor = array();

    /**
     * @var string
     */
    protected $_aff = '';

    /**
     * @var string
     */
    protected $_message = '';

    /**
     * clause order by
     * @var string
     */
    protected $_orderBy = 'requestDate';

    /**
     * order by behaviour
     * @var string
     */
    protected $_order = 'desc';

    /**
     * @var int
     */
    protected $_page = 1;

    /**
     * @var int
     */
    protected $_byPage = 20;

    public function init() {
        // on utilise le mode d'affichage en "preview"
        $this->_isPreview = true;
        $this->_language = Application::getLanguage();
        $this->_action = Application::getRequestParameterValue('todo');

        $this->_setVisitorIdByPassedIDV();
        $this->_initDataTobePassed($isValidVisitor, $this->_dataVisitor);
        if (!$isValidVisitor) {
            $this->_aff = 'demander_coord';
            if ($this->_action == 'find_idv') {
                $this->_message = '<font>' . Translate(457) . '</font>';
            }
        }
        if (Application::isSetRequestParameter('orderby')) {
            $this->_orderBy = Application::getRequestParameterValue('orderby');
        }
        if (Application::isSetRequestParameter('order')) {
            $this->_order = Application::getRequestParameterValue('order');
        }
        if (Application::isSetRequestParameter('page')) {
            $this->_page = Application::getRequestParameterValue('page');
        }
        if (Application::isSetRequestParameter('by_page')) {
            $this->_byPage = Application::getRequestParameterValue('by_page');
        }

        $this->_getActionBehaviour();
        $this->_completingDataTobePassed();
        parent::init();
    }

    protected function _setVisitorIdByPassedIDV() {
        $this->_visitorId = Application::getVisitor()->getIDV();
        if (Application::isSetRequestParameter('bypass_idv')) {
            $this->_visitorId = Application::getRequestParameterValue('bypass_idv');
            if (is_encoded($this->_visitorId)) {
                $this->_visitorId = idv_decode($this->_visitorId);
            }
            $this->_dataTobePassed['bypass_idv'] = $this->_visitorId;
        }
        if ($this->_action == 'find_idv' && Application::isSetRequestParameter('firstname') && Application::isSetRequestParameter('name') && Application::isSetRequestParameter('email')) {
            $firstname = Application::getRequestParameterValue('firstname');
            $name = Application::getRequestParameterValue('name');
            $email = Application::getRequestParameterValue('email');
            LibCookies::_SetCookie("cookie_nom", mb_strtolower($name, PROJECT_CHARSET), time() + 31536000, "/");
            LibCookies::_SetCookie("cookie_email", mb_strtolower($email, PROJECT_CHARSET), time() + 31536000, "/");
            // Creation of visitor's MAJ detail
            $sql = "SELECT
                            id
                    FROM
                            RegisteredVisitor
                    WHERE
                        LOWER(email)  = '" . addslashes(stripslashes(mb_strtolower($email, PROJECT_CHARSET))) . "'
                    AND
                        LOWER(lastName)    = '" . addslashes(stripslashes(mb_strtolower($name, PROJECT_CHARSET))) . "'
                    AND
                        LOWER(firstName) = '" . addslashes(stripslashes(mb_strtolower($firstname, PROJECT_CHARSET))) . "'
                    ORDER BY
                            dateLastModification ASC
                    LIMIT 1";
            $result = mysql_load_balanced_query($sql);

            if ($result && mysql_num_rows($result) > 0) {
                list($visitorId) = mysql_fetch_row($result);
                $this->_visitorId = check_idv($visitorId);
            }
        }
    }

    protected function _initDataTobePassed(& $isValidVisitor, $dataVisitor) {
        $isValidVisitor = false;
        if ($this->_visitorId) {
            $this->_dataTobePassed['IDV'] = $this->_visitorId;

            $visitorInfo = new visiteurPrivate(array());
            $isValidVisitor = $visitorInfo->initFromBD($this->_visitorId);
            if ($isValidVisitor) {
                $this->_dataTobePassed['l'] = $visitorInfo->getLangue();
                $this->_dataTobePassed['c'] = $visitorInfo->getLocalisation();
                $this->_dataTobePassed['MrMme'] = $visitorInfo->getGenreVisiteur();
                $this->_dataTobePassed['Prenom'] = $visitorInfo->getPrenom();
                $this->_dataTobePassed['Nom'] = $visitorInfo->getNom();
                $this->_dataTobePassed['Societe'] = $visitorInfo->getSociete();
                $this->_dataTobePassed['adresse1'] = $visitorInfo->getAdresse1();
                $this->_dataTobePassed['CP'] = $visitorInfo->getCP();
                $this->_dataTobePassed['Ville'] = $visitorInfo->getVille();
                $this->_dataTobePassed['Pays'] = $visitorInfo->getPays();
                $this->_dataTobePassed['Telephone'] = $visitorInfo->getTelephone();
                $this->_dataTobePassed['Email'] = $visitorInfo->getEmail();
                $this->_dataTobePassed['Service'] = $visitorInfo->getNomService();
                $this->_dataTobePassed['Effectif'] = $visitorInfo->getNomEffectif();
                $this->_dataTobePassed['fonction'] = $visitorInfo->getNomFonction();
                $this->_dataTobePassed['secteur'] = $visitorInfo->getNomActivite();

                $dataVisitor = array_merge($dataVisitor, $this->_dataTobePassed);

                $this->_dataTobePassed['adresse2'] = $visitorInfo->getAdresse2();
                $this->_dataTobePassed['adresse3'] = $visitorInfo->getAdresse3();
                $this->_dataTobePassed['Fax'] = $visitorInfo->getFax();
            }
        }
    }

    protected function _getActionBehaviour() {
        switch ($this->_action) {
            case 'to_send_back' :
                if (Application::isSetRequestParameter('token')) {
                    $tokenId = Application::getRequestParameterValue('token');

                    $sql = '
                        UPDATE
                            Request
                        SET
                            status = "TO_SEND_BACK"
                        WHERE
                            status = "SENDED"
                            AND tokenId = \'' . mysql_real_escape_string($tokenId) . '\'';

                    $result = mysql_load_balanced_query($sql);

                    if ($result) {
                        header('Expires: ' . gmdate('D, d M Y H:i:s', (strtotime('now') + 2)) . ' GMT');
                        header('Cache-Control: public, max-age=5');
                        header('Keep-Alive: timeout=2, max=100');
                        header('Content-Type: text/plain; charset=utf-8');
                        header("access-control-allow-origin: *");
                        echo json_encode(array());
                        exit;
                    } else {
                        throw new Exception('Une erreur est survenue lors de la mise à jour de la demande au token [' . $tokenId . ']');
                    }
                }
                break;
        }
    }

    protected function _completingDataTobePassed() {
        $this->_dataTobePassed['aff'] = $this->_aff;
        $this->_dataTobePassed['message'] = $this->_message;
        $this->_dataTobePassed['orderBy'] = $this->_orderBy;
        $this->_dataTobePassed['order'] = $this->_order;
        $this->_dataTobePassed['page'] = $this->_page;
        $this->_dataTobePassed['byPage'] = $this->_byPage;
    }

    protected function getHtmlBodyTop() {
        return '';
    }

    protected function getHtmlBodyBottom() {
        return '';
    }

    protected function getHtmlBody() {
        $viewRequestRecap = new ViewListRequestRecap($this->_language, $this->_dataTobePassed);
        return $viewRequestRecap->getRenderedContent();
    }

}

?>
