<?php

/**
 * Page rendering abstract class
 */
abstract class AbstractPage
{

    /**
     * @var ClientScriptManager
     */
    protected $CSM = false;

    /**
     * @var RegisterLogoStats
     */
    protected $registerLogoStats = false;

    protected $_visitID = false;

    public $_visitArgs = false;

    protected $_language;

    protected $sections = false;

    private $_charset = PROJECT_CHARSET;

    /*
     * Map de contexte entre les objets Page et les objets qu'il utilise.
     *
     * @var Map
     */

    protected $_pageContextMap = NULL;

    public function __construct()
    {
        $this->_pageContextMap = new Map();
        //Do not overwrite (use init())
        $this->_language = Application::getLanguage();
    }

    public function init()
    {

    }

    public function getVisitID()
    {
        return $this->_visitID;
    }

    /**
     * @return string
     */
    abstract public function getRenderedContent();

    /**
     * Send the HTTP Headers
     */
    abstract protected function sendHttpHeaders();

    /**
     * Get the ClientScriptManager instance
     * @return ClientScriptManager
     */
    public function getClientScriptManager()
    {
        if ($this->CSM === false) {
            if (Application::isBackofficeInterface(Application::getServerValue('SCRIPT_URL'))) {
                include_once Application::getPathBeginning() . '/scripts/traitement_global/BackOfficeInterface.class.php';
                include_once Application::getPathBeginning() . '/scripts/traitement_global/ClientScriptManagerBackoffice.class.php';
                $parameters = BackofficeInterface::determineParam(Application::getServerValue('SCRIPT_URL'),
                                                                                              $_REQUEST);
                $CSM = new ClientScriptManagerBackoffice(Application::getServerValue('SCRIPT_URL'),
                                                                                     $parameters);
            } else {
                include_once Application::getPathBeginning() . '/scripts/traitement_global/ClientScriptManager.class.php';
                $CSM = new ClientScriptManager();
            }
            $this->CSM = $CSM;
        }

        return $this->CSM;
    }

    /**
     * Get the ClientScriptManager instance (Alias)
     * @return ClientScriptManager
     */
    public function getCSM()
    {
        return $this->getClientScriptManager();
    }

    /**
     * Set the ClientScriptManager instance
     * @param ClientScriptManager $CSM
     */
    public function setClientScriptManager(&$CSM)
    {
        $this->CSM = $CSM;
    }

    /**
     * Get the page charset
     * @return string
     */
    protected function getCharset()
    {
        return $this->_charset;
    }

    protected function setCharset($charset)
    {
        if (TRUE === empty($charset)) {
            throw new InvalidArgumentException('Charset vide.');
        }

        $this->_charset = $charset;
    }

    /**
     * Determine where request comes from [Product, News, Catalogue, Exhibition]
     * @param string $source
     * @return string
     */
    protected function _getRequestSource($source)
    {
        switch ($source) {
            case 'Produit' : $source = 'Product';
                break;
            case 'Press' : $source = 'News';
                break;
            case 'PDF' : $source = 'Catalogue';
                break;
        }
        return $source;
    }

    /**
     * Get appropriate database field based on type of request / clickthrough
     * @param string $type
     * @return string
     */
    protected function _getRequestTypeFieldToLog($type)
    {
        switch ($type) {
            case 'Doc' : $type = 'RequestDoc';
                break;
            case 'Devis' : $type = 'RequestQuote';
                break;
            case 'Ou' : $type = 'WhereToBuy';
                break;
            case 'Tel' : $type = 'ManufacturerContact';
                break;
            case 'LOGO' : $type = 'CTLogo';
                break;
            case 'WEBSITE' : $type = 'CTWebsite';
                break;
            case 'PRODUCT' : $type = 'CTMoreSpec';
                break;
            case 'NEWS' : $type = 'CTMoreInfo';
                break;
            case 'EXHIBITION': $type = 'CTExhibition';
                break;
        }
        return $type;
    }

    /**
     * Improvment #3137
     * Gets the hidden text for the link for SEO purpose
     * @return string
     */
    protected function _getSEOSectionName($keyPreset = false)
    {
        $sections = $this->getConstSections();
        $keySection = Application::getCurrentUrlTool()->getSection();
        if ($keyPreset) {
            $keySection = $keyPreset;
        }
        if (!$sections[$keySection]['SEO']) {
            return '';
        }
        return '<span class="' . $sections[$keySection]['SEO'] . '">' . $sections[$keySection]['NAME'] . ' - </span>';
    }

    /**
     * Improvment #3137
     * Gets the visible text for the link (for visitors)
     * @return string
     */
    protected function _getVisibleSectionName($keyPreset = false)
    {
        $sections = $this->getConstSections();
        $keySection = Application::getCurrentUrlTool()->getSection();
        if ($keyPreset) {
            $keySection = $keyPreset;
        }
        return ' (' . $sections[$keySection]['NAME'] . ')';
    }

    /**
     * Improvment #3314
     * Gets the visible text to display before, visible version of _getSEOSectionName()
     * for both SEO and Visitors purpose
     * @return string
     */
    protected function _getVisibleSEOSectionName($keyPreset = false)
    {
        $sections = $this->getConstSections();
        $keySection = Application::getCurrentUrlTool()->getSection();
        if ($keyPreset) {
            $keySection = $keyPreset;
        }
        if (!$sections[$keySection]['SEO']) {
            return '';
        }
        return $sections[$keySection]['NAME'] . ' - ';
    }

    /**
     * Improvment #3137
     * Gets a constant array of sections
     * @see /const/sections.const.php
     * @return array
     */
    private function getConstSections()
    {
        if (!is_array($this->sections)) {
            include_once(Application::getPathBeginning() . '/const/sections.const.php');
            $this->sections = $sections;
        }
        return $this->sections;
    }

}

?>