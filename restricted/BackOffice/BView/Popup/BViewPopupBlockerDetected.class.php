<?php

BackOffice::includeBFile('BView/BView.class.php');

/**
 * Description of BViewPopupBlockerDetected
 *
 * @author xavier.garcia
 */
class BViewPopupBlockerDetected extends BView {

    /**
     * Constructeur.
     */
    public function __construct() {
       parent::__construct();
    }

    /**
     * Renvoie le contenue de la popup.
     *
     * @param type $content
     * @return type
     */
    public function getRenderedContent($content)
    {
        return "<div class='popup-alert'>$content<span class='BIcon'></span></div>";
    }
}
