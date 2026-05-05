<?php
include_once(Application::getPathBeginning() . '/scripts/Page/AbstractPageHtml.class.php');

abstract class AbstractPageSearchProduct extends AbstractPageHtml
{
    /**
     * Nombre d'élément maximum à afficher par page.
     */

    const MAX_ELEMENT_TO_DISPLAY_PER_PAGE = 36;

    /**
     * @var string
     */
    protected $_searchedSentence = '';

    /**
     * @var int
     */
    protected $_firstOffset = 0;

    /**
     * @var array
     */
    protected $_filtersData = array();

    /**
     * Ce paramètre n'est plus utile (il n'existe plus d'affichage tile pour les
     * tableaux de résultat produit), mais certaine classes qui hétitent de
     * celle-ci s'en serve encore).
     *
     * @var string
     */
    protected $_displayMode = 'thumbnail';

    /**
     * @var string
     */
    protected $_postFormName = 'formPageSearchProduct';

    /**
     * @var string
     */
    protected $_defaultActionUrl;

    /**
     * @var string
     */
    protected $_title;

    /**
     * @var bool
     */
    protected $_filterBySubCategory = false;

    /**
     * @var string
     */
    protected $_ancestryUrl;

    /**
     * Helper de texte.
     *
     * @var TextCleaningHelper
     */
    protected $_textCleaningHelper;

    public function init()
    {
        $this->_textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

        // Nettoyage des mots clés saisie par l'utilisateur.
        $args = Application::getCurrentUrlTool()->getArgs();
        if (TRUE === isset($args['MotCle'])) {
            require_once Application::getPathBeginning() . '/restricted/lib/LibSearch.class.php';
            $this->_searchedSentence = LibSearch::processSearchedSentence($args['MotCle']);
        }

        // Récupération de l'offset de la page courante.
        if (TRUE === isset($args['page'])) {
            $this->_firstOffset = (int) $args['page'];
            unset($args['page']);
        }

        // Définition du titre de la page.
        $urlKey = Application::getCurrentUrlTool()->getKey();
        if ($urlKey === 'recherche_kwref' && isset($args['MotCleKWRefID'])) {
            require_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementKwRef.class.php';
            $elementKwRef = Application::createObject('ElementKwRef',
                                                      array($args['MotCleKWRefID'], Application::getLanguage()));
            $this->_title = $this->_textCleaningHelper->ucFirst($elementKwRef->getKwRefPl());
        } else {
            $this->_title = htmlentities($this->_textCleaningHelper->ucFirst(str_replace(array('-', '_'),
                                                             ' ',
                                                             $this->_searchedSentence)), ENT_COMPAT, PROJECT_CHARSET);
        }

        // ? utilisé ?
        $this->_defaultActionUrl = Application::getCurrentUrlTool()->getFullUrl($urlKey,
                                                                                $args);

        // Récupération des parmaètres de filtres de données.
        $this->_filtersData = self::initFilterData($args, $urlKey);

        // Mise à jour du cookie de recherche.
        LibCookies::_SetCookie('currentSearch', $this->_searchedSentence,
                               time() + 3600 * 24);

        parent::init();
    }

    /**
     * Initiase les filters datas.
     *
     * @param array  $args
     * @param string $urlKey
     *
     * @return array
     */
    public static function initFilterData(array $args = NULL, $urlKey = NULL)
    {
        $filterDatas = array();

        if (TRUE === Application::isSetRequestParameter('productFiltersData')) {
            $filterDatas = Application::getRequestParameterValue('productFiltersData');
        }

        // Ajout du filtre par catégories et sous-catégories.
        if (NULL != $urlKey
                && NULL != $args
                && TRUE === in_array($urlKey,
                                     array('recherche_cat', 'recherche_cat_prodvideo'))) {
            $filterDatas['useCategoryFilter'] = TRUE;
            $filterDatas['CatID'] = $args['CatID'];
            $filterDatas['Cat'] = $args['Cat'];
        }

        // Ajout du filtre vidéo.
        if (NULL != $urlKey
                && TRUE === in_array($urlKey, array('recherche_cat_prodvideo'))) {
            $filterDatas['useOnlyProductWithVideoFilter'] = TRUE;
        }

        // Ajout du filtre kwref.
        if (NULL != $urlKey
                && NULL != $args
                && TRUE === in_array($urlKey, array('recherche_kwref'))
                && TRUE === isset($args['MotCleKWRefID'])) {
            $filterDatas['useKwrefFilterId'] = $args['MotCleKWRefID'];
            $filterDatas['kwrefId'] = $args['MotCleKWRefID'];
        }

        // Ajout du filtre kwrefSoc.
        if (NULL != $urlKey
                && NULL != $args
                && TRUE === in_array($urlKey, array('recherche_kwrefsoc'))) {
            $filterDatas['useKwrefCompanyFilter'] = TRUE;
            $filterDatas['kwrefId'] = $args['MotCleKWRefID'];
            $filterDatas['labelSocieteRefId'] = $args['LabelSocieteRefId'];
        }

        //
        if (TRUE === Application::isSetRequestParameter('filter_subCategoryID')
                && '' != Aplication::getRequestParameterValue('filter_subCategoryID')) {
            $this->_filtersData['subCategoryID'] = Application::getRequestParameterValue('filter_subCategoryID');
        }

        return $filterDatas;
    }

    /**
     * @return string
     */
    protected function getTitle()
    {
        return htmlentities($this->_textCleaningHelper->ucFirst(str_replace(array('-', '_'), ' ',
                                                $this->_title)), ENT_COMPAT, PROJECT_CHARSET);
    }

    /**
     * Improvment #3137
     * returns block title with the visible section name
     * @param string $title
     * @return string
     */
    protected function _getSectionBlockTitle($title, $section = false)
    {
        return $title; // issue#5716-Remove all (products) (video) (news) (used equipement) labels on block titles
        //return $title.$this->_getVisibleSectionName($section);
    }

    private function getSpecialGoogleService()
    {
        $tag = '
    	    <!-- Google Code for Accueil Nauticexpo Remarketing List -->
            <script type="text/javascript">
                /* <![CDATA[ /
                var google_conversion_id = 1071055476;
                var google_conversion_language = "en";
                var google_conversion_format = "3";
                var google_conversion_color = "ffffff";
                var google_conversion_label = "q0etCPS5wwIQ9ITc_gM";
                var google_conversion_value = 0;
                / ]]> */
            </script>
            <script type="text/javascript" src="http://www.googleadservices.com/pagead/conversion.js">
            </script>
            <noscript>
                <div style="display:inline;">
                	<img height="1" width="1" style="border-style:none;" alt="" src="http://www.googleadservices.com/pagead/conversion/1071055476/?label=q0etCPS5wwIQ9ITc_gM&guid=ON&script=0"/>
                </div>
            </noscript>
	    ';
        return $tag;
    }

    /**
     *
     * @return object ElementListSearchXXX
     */
    abstract protected function _getElementListSearch();

    /**
     * @return ElementListResultSetProductXXXGroupedByCompany
     */
    abstract protected function _getElementListResultSetGroupedByCompany();

    /**
     * @param ElementListResultSetProductXXXGroupedByCompany $elementListResultSetGroupedByCompany
     * @return ViewListResultSetProductsXXXGroupedByCompany
     */
    abstract protected function _getViewListResultSetGroupedByCompany($elementListResultSetGroupedByCompany);

    /**
     * @return ViewListResultSetSummary
     */
    abstract protected function _getViewListResultSetSummaryGroupedBySubCategory($elementListSearch);

    protected function _getViewListResultSetCatalogByKwrefOrderByScore($elementListSearch, $title = '')
    {
        require_once(Application::getPathBeginning() . '/scripts/View/ViewList/ViewListResultSet/ViewListResultSetSummaryCatalogByKwrefOrderByScore.class.php');
        return new ViewListResultSetSummaryCatalogByKwrefOrderByScore($elementListSearch, $this->_language, $title);
    }

    /**
     * @param array $dataList
     * @return array
     */
    abstract protected function _getUrlDataListFilteredGroupedBySubCategory($dataList);

    /**
     * @param array $dataList
     * @return array
     */
    protected function _getUrlDataListFilteredGroupedByKwref($dataList)
    {
        $section = $this->_getSEOSectionName('PRODUCTS');
        $treatedDataList = array();
        foreach ($dataList as $data) {
            $url = "#";
            //Some Keywords have no URL yet.
            $path_exists = Application::getCurrentUrlTool()->get('recherche_kwref',
                                                                 array('MotCle' => $data['kwRefName']),
                                                                 $this->_language);
            if ($path_exists) {
                $url = Application::getCurrentUrlTool()->getFullUrl('recherche_kwref',
                                                                    array('MotCle' => $data['kwRefName']),
                                                                    $this->_language);
            }

            $treatedDataList[] = array(
                'id' => $data['kwRefID'],
                'name' => $section . $data['kwRefName'],
                'url' => $url
            );
        }
        return $treatedDataList;
    }

    /**
     * @param array $dataList
     * @return array
     */
    protected function _getUrlDataListFilteredGroupedByKwrefSociete($dataList)
    {
        $section = $this->_getSEOSectionName('PRODUCTS');
        $treatedDataList = array();
        foreach ($dataList as $data) {
            $url = "#";

            $param = array($data['KWRefId'], $data['LabelSocieteRefId'], Application::getLanguage());
            $elementKWRefSociete = Application::createObject('ElementKWRefSociete',
                                                             $param);

            $treatedDataList[] = array(
                'id' => $data['KWRefId'] . '-' . $data['LabelSocieteRefId'],
                'name' => $section . $elementKWRefSociete->getLabelSocieteRef(),
                'url' => $data['url']
            );
        }
        return $treatedDataList;
    }

}

?>
