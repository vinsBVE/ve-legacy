<?php
/**
 * Classe de popup ajax.
 */

include_once Application::getPathBeginning() . '/restricted/BackOffice/BAjax/BAjax.class.php';
require_once VE_COMMONS_CONFIG_PATH . "enums/TldEnum.class.php";
require_once APPLICATION_PATH . 'beans/configBeans/PopupBlockerConfigBean.class.php';

/**
 * class BAjaxPopup.
 *
 * @author xavier.garcia
 */
class BAjaxPopup extends BAjax {

    /**
     * Renvoie le contenu de la popup du detecteur de bloqueur de popup.
     */
    protected function contentBlockerDetected() {

        $s = (int)$this->getParameter('s');
        $w = $this->getParameter('w');
        $droit = $this->getParameter('droit');
        $dico = $this->getParameter('dico');

        $translation = $this->getTranslation($dico, array('Zendesk' => $this->getZendeskPopupUrl($s, $w, $droit)));

        BackOffice::includeBFile('BView/Popup/BViewPopupBlockerDetected.class.php');
        $view = new BViewPopupBlockerDetected();

        $this->sendXML($view->getRenderedContent($translation));
    }

    /**
     * Renvoie la traduction avec les token remplacés.
     *
     * @param string $dico Dico.
     * @param array $replacement Tableau de remplacement.
     * @return type
     */
    protected function getTranslation($dico, array $replacement) {
        $labelManager = Application::getIocComponent('LabelManager');
        $contextBean = WebContextManagerImpl::getContextBean();
        $siteBean = $contextBean->getSiteBean();

        $replaceMap = new Map();
        foreach ($replacement as $key => $value) {
            $replaceMap->add($key, $value);
        }

        $content =  $labelManager->translate($dico, $contextBean->getLanguage(), $siteBean->getId(), $replaceMap);

        return $content;
    }

    /**
     * Renvoie l'url zendesk du popup blocker.
     *
     * @param int $s Societe.
     * @param string $w w.
     * @param string $droit Droit.
     * @return string
     */
    protected function getZendeskPopupUrl($s, $w, $droit) {
        $contextBean = $contextBean = WebContextManagerImpl::getContextBean();
        $site = $contextBean->getSiteBean()->getName();
        $upperSite = strtoupper($site);
        $label = $contextBean->getSiteBean()->getLabel();
        $tld = TldEnum::getDefaultTld($site);

        $popupBlockerConfig = new PopupBlockerConfigBean('popupBlockerConfig.ini');
        return $popupBlockerConfig->getUrlPopupBlockerZendesk(strtolower($contextBean->getLanguage()));
    }

}
