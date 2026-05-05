<?php
require_once(Application::getPathBeginning() . '/scripts/View/ViewList/AbstractViewList.class.php');

abstract class AbstractViewListResultSet extends AbstractViewList
{

    /**
     * @var string
     */
    protected $_resultSetTitle;

    /**
     * @var string
     */
    protected $_resultSetSubTitle;

    /**
     * @var string
     */
    protected $_resultSetLabel;

    /**
     * @var int
     */
    protected $_totalCountData;

    /**
     * @var string
     */
    protected $_urlKey;

    /**
     * @var array
     */
    protected $_urlParameters;

    /**
     * @var string
     */
    protected $_postFormName = false;

    /**
     * @var string
     */
    protected $_suggestedKeyword = '';

    /**
     * @var bool
     */
    protected $_isSuggestedKeywordRetrieved = false;

    /**
     * @var bool
     */
    protected $_isNoSuggestionResult = false;

    /**
     *
     * @var boolean
     */
    protected $_isApproximativeSearch = FALSE;

    /**
     * @return string
     */
    public function getHeader()
    {
        /**
         * if current result set is grabbed from searching on suggested keyword
         * change the total count to be 0 for original search string
         */
        if ($this->_isSuggestedKeywordRetrieved && !$this->_isNoSuggestionResult) {
            $this->_resultSetLabel = preg_replace("/^([0-9]+)/", 0,
                                                  $this->_resultSetLabel);
        }

        // Initialisation des variables.
        $elementKwRef = NULL;
        if ($this->_urlKey == "recherche_kwref" || $this->_urlKey == "rechercheFiltre_kwref") {
            $args = Application::getCurrentUrlTool()->getArgs();
            $elementKwRef = Application::createObject('ElementKwRef',
                                                      array($args['MotCleKWRefID'],
                    Application::getLanguage()));
        }
        $elementKwRefSoc = NULL;
        if ($this->_urlKey == "recherche_kwrefsoc") {
            $args = Application::getCurrentUrlTool()->getArgs();
            $elementKwRefSoc = Application::createObject('ElementKwRefSociete',
                                                         array($args['MotCleKWRefID'],
                    $args['LabelSocieteRefId'], Application::getLanguage()));
        }
        //get the first page link and set to <h1>
        $urlTool = Application::getCurrentUrlTool();
        $args = $urlTool->getArgs();
        unset($args['page']);
        $firstPageUrl = $urlTool->getFullUrl($urlTool->getKey(), $args);

        $return = '
			<div class="resultset-wrapper">
				<div class="resultset-header-wrapper">';

        $return .= '
					<h1 class="resultset-sub-title">';
        if (Application::getUrlBeginning() == "classified") {
            // Improvment #2565: adding iddico 1894
            $return .= Translate(2371, $this->_language) . ' - ';
        } else if ($urlTool->getKey() == "recherche_cat_prodvideo") {
            // Improvment #2565: adding iddico 1894
            $return .= Translate(1344, $this->_language) . ' - ';
        }
        // Si l'on trouve un KwRef pluriel, on l'utilise comme H1.
        $title = '';
        if (NULL !== $elementKwRef && method_exists($elementKwRef, 'getKwRefPl')) {
            $title = $elementKwRef->getKwRefPl();
        } else if (NULL !== $elementKwRefSoc) {
            $title = $elementKwRefSoc->getLabelKWRefSocPl();
        } else if (empty($title)) {
            $title = $this->_resultSetSubTitle;
        }
        $return .= LibString::fullUcFirst($title) . '</h1>';

        if (TRUE === $this->_isApproximativeSearch && 0 != $this->_totalCountData) {
            $return .= '<div class="approximative-seach-message">'
                . Application::getLabelManager()->translate('Fo_Product_Search_ApproximativeSearchNotification',
                                                            Application::getLanguage(),
                                                            Application::getContextBean()->getSiteBean()->getId())
                . '</div>';
        }

        // On récupère le code html en cas de résultat vide.
        $noResultLinks = $this->getNoResultsLinks();

        // Code temporaire à supprimer lors de la refonte graphique complète.
        // La notion de temporaire pour ce bout de code risque de devenir obsolête
        // suite aux nombreux ajouts pour un affichage valide du front
        $productsSearchPages = array(
            'recherche_cat',
            'recherche_kwref',
            'recherche_kwrefsoc',
            'rechercheFiltre_kwref',
            'recherche',
            'rechercheFiltre',
            'recherche_prodvideo',
            'rechercheFiltre_prodvideo',
            'recherche_cat_prodvideo',
        );
        if (!in_array($urlTool->getKey(), $productsSearchPages) || '' != $noResultLinks) {
            if ($this->_resultSetLabel != '') {
                $return .= '<span class="right resultset-label">' . $this->_resultSetLabel . '</span>';
            }
            // S'il n'y a aucun resultat et que nous sommes sur une page de type KWRef, on inclut les CSS
            // dont on aura besoin sur les autres pages qui ont des résultats.
            if ($urlTool->getKey() == 'recherche_kwref') {
                if ($this->_displayMode == 'tile') {
                    $this->registerCssFile('/scripts/View/ViewUnit/ViewUnitPreview/ViewUnitPreviewProduct.tpl.css');
                } else {
                    $this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailProductToggleZone.tpl.css');
                }
                $this->registerCssFile('/lib/jquery/plugins/jquery.tipTip.css');
                $this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailCompanyToolTip.tpl.css');
            }
        }

        $return .= '</div>';

        /**
         * show suggestion info, if there is any suggestion keyword
         * and there is result from searching on suggestion keyword
         */
        if ($this->_isSuggestedKeywordRetrieved && !$this->_isNoSuggestionResult) {
            $return .= $this->_getSuggestionInfoHeader();
        }

        // Si on a aucun résultats dans les pages de recherche produits, on ajoute une div "clear" pour le titre.
        // Problème de cohérence entre les interfaces, à corriger dans le projet de refonte graphique.
        if ('' != $noResultLinks && in_array($urlTool->getKey(),
                                             $productsSearchPages)) {
            $return .= '<div class="clear"></div>' . $noResultLinks;
        } else {
            $return .= $noResultLinks;
        }


        return $return;
    }

    /**
     * @return string
     */
    public function getFooter()
    {
        require_once(Application::getPathBeginning() . '/scripts/View/ViewOther/ViewPagination/ViewPaginationNumeric.class.php');
        $viewPaginationNumeric = new ViewPaginationNumeric($this->_getMaxElementToDisplayPerPage(),
                                                           $this->_totalCountData,
                                                           $this->_getFirstOffset(),
                                                           $this->_urlKey,
                                                           $this->_urlParameters,
                                                           $this->_postFormName);
        return '
					<div class="pagination-wrapper">
						' . $viewPaginationNumeric->getRenderedContent() . '
					</div>
				</div>';
    }

    /**
     * @return int
     */
    protected function _getPagesCount()
    {
        if ($this->_getMaxElementToDisplayPerPage() > 0) {
            $pagesCount = (int) ceil($this->getTotalElementCount() / $this->_getMaxElementToDisplayPerPage());
        } else {
            $pagesCount = 1;
        }


        return $pagesCount;
    }

    /**
     * @return string
     */
    protected function _getPaginationCountLabel()
    {
        return ($this->_getFirstOffset() + 1) . ' ' . Translate(1142,
                                                                $this->_language) . ' ' . ($this->_getLastOffset() + 1) . ' ' . Translate(1137,
                                                                                                                                          $this->_language) . ' ' . $this->getTotalElementCount();
    }

    /**
     * @see AbstractView::includeCSS();
     */
    protected function includeCSS()
    {
        parent::includeCSS();
        $this->registerCssFile('/scripts/View/ViewList/ViewListResultSet/AbstractViewListResultSet.tpl.css');
    }

    /**
     * @see AbstractView::includeJS();
     */
    protected function includeJS()
    {
        parent::includeJS();
        $this->registerScriptJquery();
        $this->registerScriptFile('/lib/jquery/plugins/jquery.imageSwitch.js');
    }

    /**
     * Generates the links when the page returns no result.  The links provided are for searching in other sections like
     * 	searching in News or in PDF catalogs
     *
     * @return string
     */
    private function getNoResultsLinks()
    {
        $return = '';

        if (count($this->elementData) < 1) {
            $labelManager = Application::getLabelManager();
            $contextBean = WebContextManagerImpl::getContextBean();
            $siteBean = $contextBean->getSiteBean();
            $noresultLabel = '<p class="no-result-message">' . $labelManager->translate('fo_product_search_NoResultWithFilterExplanation',
                                                                                        $contextBean->getLanguage(),
                                                                                        $siteBean->getId()) . '</p>';
            $A_args = Application::getCurrentUrlTool()->getArgs();
            if ('recherchePDF' === Application::getCurrentUrlTool()->getKey()) {
                $searchTerms = str_replace(' ', '-', trim($A_args['MotClePDF']));
            } else {
                $searchTerms = str_replace(' ', '-', trim($A_args['MotCle']));
            }

            switch (get_class($this)) {
                case 'ViewListResultSetCatalogsGroupedByCompany' :
                    //Catalogs Tab
                    $return .= '
				<div class="resultset-no-results-noborder">
                                    ' . $noresultLabel . '
					<span>&gt;&nbsp;</span><a class = "no-result-search" name = "products" href = "' . LibUrl::getBaseUrl('products') . '/tab/' . $searchTerms . '.html">' . Translate(1948,
                                                                                                                                                                         $this->_language) . '</a>
					<br/><br/>
					<span>&gt;&nbsp;</span><a class = "no-result-search" name ="news" href = "' . LibUrl::getBaseUrl('news') . '/press/tab/' . $searchTerms . '.html">' . Translate(1091,
                                                                                                                                                                      $this->_language) . '</a>
				</div>
					';
                    break;
            }
            $scriptSearch = '
				SEARCH_ENGINE.searchEngine($(".no-result-search") );
			';
            $this->registerStartEval('no-results-search', $scriptSearch);
        }
        return $return;
    }

    protected function _getSuggestionInfoHeader()
    {
        $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
        return '
			<div class="resultset-wrapper">
				<span style="color: #DF3333;">' . Translate(1033, $this->_language) . '</span>
				<br/><br/>
				<h1 class="resultset-sub-title">' . $textCleaningHelper->ucFirst(mb_strtolower($this->_suggestedKeyword, PROJECT_CHARSET)) . '</h1>
				<span class="resultset-label">' . preg_replace("/^([0-9]+)/",
                                                    $totalElements,
                                                    $this->_resultSetLabel) . '</span>
			</div>';
    }

}

?>
