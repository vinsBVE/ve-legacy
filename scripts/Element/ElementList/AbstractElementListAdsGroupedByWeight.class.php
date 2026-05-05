<?php
require_once(__DIR__ . "/../../traitement_global/Application.class.php");
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/AbstractElementList.class.php');

/**
 * Abstract class for the Ads group that inherit AbstractElementList
 *
 */
abstract class AbstractElementListAdsGroupedByWeight extends AbstractElementList {

    public function __construct(){
        $this->ID = '00';
        $this->_language = 'None';
        parent::__construct();
    }

}
?>