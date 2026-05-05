<?php
require_once(Application::getPathBeginning() . '/scripts/AbstractUrlTgSearchProduct.class.php');

/**
 * Manage URL with key : recherche_kwref
 */
class UrlTgSearchProductKwRef extends AbstractUrlTgSearchProduct
{

    /**
     * @param string $key
     * @param array $args [optional]
     * @param string $l [optional]
     * @return string
     */
    public function get($key, $args = array(), $l = '')
    {
        $url = false;
        if (!Validator::isValidLanguage($l)) {
            $l = Application::getLanguage();
        }
        if (!empty($args['MotCle'])) {
            $word = traitement_motcle($args['MotCle'], $l);

            // Si on possède tous les éléments pour générer une URL kwref, on fait confiantce au donnée entrante et on génère l'url directement.
            // Sinon on recherche le kwref, et on vérifie tout.
            if (FALSE == empty($args['MotCleKWRefID'])) {
                $urlResult = $this->_generateSimpleKwrefUrl($args['MotCleKWRefID'],
                                                            $word, $l);
            } else if (FALSE === empty($args['MotCleKWRefIDByPassVerif'])) {
                $urlResult = $this->_generateSimpleKwrefUrl($args['MotCleKWRefIDByPassVerif'],
                                                            $word, $l);
            } else {
                require_once(Application::getPathBeginning() . '/scripts/Element/ElementList/ElementListSearch/ElementListSearchProduct/ElementListSearchIndexProduct.class.php');
                $elementSearchIndex = Application::createObject('ElementListSearchIndexProduct',
                                                                array($word, $l));
                $urlResult = $elementSearchIndex->getUrlResult();
            }

            if ($urlResult !== false) {
                $url = $this->_transform($urlResult, $args);
            }
        }

        return $url;
    }

    /**
     * @return string
     */
    public function getFilePathEnd()
    {
        return 'Search/Product/PageSearchProduct.class.php';
    }

    /**
     * @return array
     */
    public function getArgs()
    {
        return array('1' => 'MotCle', '2' => 'MotCleKWRefID');
    }

    /**
     * @return instance of class
     */
    protected function _getElementList()
    {
        $args = $this->args;
        require_once(Application::getPathBeginning() . '/scripts/Element/ElementList/ElementListResultSet/ElementListResultSetProduct/ElementListResultSetProductGroupedByCompany.class.php');
        return Application::createObject('ElementListResultSetProductGroupedByCompany',
                                         array(LibSearch::processSearchedSentence($args['MotCle']), Application::getLanguage(), array()));
    }

    /**
     * @return instance of class
     */
    protected function _getViewList($elementListResultSetGroupedByCompany)
    {
        $args = $this->args;
        require_once(Application::getPathBeginning() . '/scripts/View/ViewList/ViewListResultSet/ViewListResultSetProducts/ViewListResultSetProductsGroupedByCompany.class.php');
        return new ViewListResultSetProductsGroupedByCompany(LibSearch::processSearchedSentence($args['MotCle']), Application::getLanguage(), $elementListResultSetGroupedByCompany, false, 0, self::MAX_ELEMENT_TO_DISPLAY_PER_PAGE, false, false);
    }

    /**
     * Assemble manuellement une url de type kwref.
     *
     * Ne vérifie pas la cohérence des arguments de l'url.
     *
     * Patch pour désactiver l'utilisation de l'ElementListSearchIndexProduct.
     *
     * @param integer $intKwrefId
     * @param string  $strKeyword
     * @param string  $strLanguage
     *
     * @return string
     */
    private function _generateSimpleKwrefUrl($intKwrefId, $strKeyword, $strLanguage)
    {
        $strKeywordClean = traitement_url(traitement_motcle($strKeyword, $strLanguage,
                                                            true, true, false,
                                                            true, array('-', '')));

        $tabref = Application::getCurrentUrlTool()->getTabRef();

        $strUrlResult = '/' . $tabref[Application::getSiteId()][$strLanguage] . '/' . $strKeywordClean . '-' . $intKwrefId . '.html';

        return $strUrlResult;
    }

}

?>
