<?php
require_once(Application::getPathBeginning() . '/scripts/Element/ElementList/AbstractElementList.class.php');
require_once(Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementKwRefSociete.class.php');

/**
 * @deprecated since version Refonte recherche VENG
 */
class ElementListResultSetProductFromVeNg extends AbstractElementList
{
    /**
     * Nombre de produit à afficher dans une page.
     */

    const NB_PRODUCT_DISPLAY_PER_PAGE = 20;

    /**
     * Langue du site.
     *
     * @var string
     */
    public $_language;

    /**
     * Phrase recherché.
     *
     * @var string
     */
    private $_strSearchedSentence;

    /**
     * Id de géolocalisation courant.
     *
     * @var integer
     */
    private $_intGeolocId;

    /**
     * Nom du site (di/ae/ne/me/ag/ar).
     *
     * @var string
     */
    private $_strSiteName;

    /**
     * Liste filtres (selon legacy).
     *
     * @var array
     */
    private $_arrFilterDatas = array();

    /**
     * Offset de la page de la recherche courante.
     *
     * @var integer
     */
    private $_intPageOffset;

    /**
     * Bean de réultat de la recherche de produit.
     *
     * @var SearchProductResultSetBean
     */
    private $_searchProductResultSetBean = NULL;

    /**
     * Service de recherche VE_NG.
     *
     * @var ProductSearchQueryService
     */
    private $_productSearchQueryService = NULL;

    /**
     * Tableau associatif contenant la liste des kwrefs du tableau de résultat complet de la recherche courante.
     *
     * Le tableau est indexé par ID Kwref, et les valeurs sont le nombre d'occurence.
     *
     * @var array
     */
    private $_arrKwrefCountInFullResultSet = NULL;

    /**
     * Tableau contenant les informations des kwrefs chargé depuis la base de donnée.
     *
     * Le tableau est indéxé par ID kwref.
     *
     * @var array
     */
    private $_arrKwrefInFullResultSet = NULL;

    /**
     * Tableau contenant la liste des kwrefs précisant les kwrefs présent dans la recherche courante.
     *
     * @var array
     */
    private $_arrKwrefToNarrowTheSearch = NULL;

    /**
     * Tableau contenant la liste des kwrefs élargissant les kwref présent dans la recherche courante.
     *
     * @var array
     */
    private $_arrKwrefToWidenTheSearch = NULL;

    /**
     * Tableau associatif contenant la liste des kwrefs associés aux produits présentant dans le tableaut de résultat complet).
     *
     * De la forme : idKwref => kwref datas
     *
     * @var array
     */
    private $_arrKwrefInSearch = NULL;

    /**
     * Tableau associatif contenant la liste des sous catégorie du tableau de résultat complet de la recherche courante.
     *
     * Le tableau est indexé par ID sous catégorie, et les valeurs sont le nombre d'occurence.
     *
     * @var array
     */
    private $_arrSubCategoryCountInFullResultSet = NULL;

    /**
     * Tableau contenant les informations des sous-catégorie chargé depuis la base de donnée.
     *
     * Le tableau est indéxé par ID sous-categorie.
     *
     * @var array
     */
    private $_arrSubCategoryInFullResultSet = NULL;

    /**
     * Tableau contenant pour chaque produit les données récupérés depuis la base de données.
     *
     * @var array
     */
    private $_arrProductsDatas = array();

    /**
     * Tableau contenant les sociétés présentes dans le tableau de résultat courant.
     *
     * @var array
     */
    private $_arrCompany = array();

    /**
     * Définie si l'on a fait une recherche de type exacte.
     *
     * @var boolean
     */
    private $_boolIsExactSearch = TRUE;

    /**
     * Liste des stopwords dans la langue courante (attention chaque stopword est entouré d'espace).
     *
     * @var array
     */
    private $_arrStopwords = NULL;

    /**
     * Helper de texte.
     *
     * @var TextCleaningHelper
     */
    private $_textCleaningHelper;

    /**
     * @param string  $searchedSentence Les termes recherchés par l'utilisateur.
     * @param string  $language         La langue courante de la recherche.
     * @param integer $geolocId         L'id géolocalisation courant.
     * @param string  $strSiteName      Le nom du site.
     * @param array   $filtersData      Tableau contenant les informations de filtre.
     * @param integer $pageOffset       Offset de la page de recherche.
     */
    public function __construct($searchedSentence, $language, $geolocId, $strSiteName, $filtersData, $pageOffset)
    {
        $this->_strSearchedSentence = $searchedSentence;
        $this->_language = strtolower($language);
        $this->_intGeolocId = $geolocId;
        $this->_strSiteName = $strSiteName;

        if (NULL != $filtersData) {
            $this->_arrFilterDatas = $filtersData;
        }

        if ($pageOffset < 1) {
            $pageOffset = 1;
        }

        $this->_intPageOffset = $pageOffset;

        // Récupération du service VE_NG de requête.
        $this->_productSearchQueryService = Application::getIocComponent('ProductSearchQueryService');
        $this->_textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
    }

    public function InitElementFromBDD()
    {
        $this->initResultSet();
    }

    /**
     * Charge les données au sein de l'ElementList courante pour une recherche normale.
     *
     * @return void
     */
    public function initResultSet()
    {
        $this->_dataList = $this->_initDataListWithProductGroupedByCompany();
    }

    /**
     * Retourne la phrase de recherche saisie par l'utilisateur.
     *
     * @return string
     */
    public function getSearchedSentence()
    {
        return $this->_strSearchedSentence;
    }

    /**
     * Retourne la langue courante de la recherche.
     *
     * @return string
     */
    public function getLanguage()
    {
        return $this->_language;
    }

    /**
     * Retourne le nombre de société présente dans les résultats de la recherche.
     *
     * @return integer
     */
    public function getTotalCompanyCount()
    {
        return $this->_searchProductResultSetBean->getNbTotalCompanyMAtch();
    }

    /**
     * Retourne le nombre de produits concerné par la recherche.
     *
     * @return integer
     */
    public function getTotalProductCount()
    {
        return $this->_searchProductResultSetBean->getNbTotalProductFind();
    }

    /**
     * Retourne le numéro de la page courante.
     *
     * @return integer
     */
    public function getPageOffset()
    {
        return $this->_intPageOffset;
    }

    /**
     * Retourne le tableau contenant les filtres de données utilisé pour générer l'élementList courante.
     *
     * @return array
     */
    public function getFilterDatas()
    {
        return $this->_arrFilterDatas;
    }

    /**
     * Retourne les données d'un produit.
     *
     * @param integer $intProductId L'identifiant du produit.
     *
     * @return array|null
     */
    public function getProductDatas($intProductId)
    {
        if (FALSE === isset($this->_arrProductsDatas[$intProductId])) {
            $this->_arrProductsDatas[$intProductId] = $this->getProductFromBdd($intProductId);;
        }

        return $this->_arrProductsDatas[$intProductId];
    }

    /**
     * Retourne les données d'une société.
     *
     * @param integer $intCompanyId L'identifiant de la société.
     *
     * @return array|null
     */
    public function getCompanyDatas($intCompanyId)
    {
        if (TRUE === isset($this->_arrCompany[$intCompanyId])) {
            return $this->_arrCompany[$intCompanyId];
        } else {
            return NULL;
        }
    }

    /**
     * Retourne la plus petite longueur de produit présente dans la recherche (tableau de résultat complet).
     *
     * @return integer|float
     */
    public function getProductFilterMinValue()
    {
        $searchProductFiltersBean = $this->getSearchProductFiltersBean($this->_arrFilterDatas,
                                                                       FALSE,
                                                                       $this->_boolIsExactSearch);

        // Appel du service de recherche VE_NG.
        $intMinValue = $this->_productSearchQueryService->getMinLengthInProductList(
                Application::getCurrentUrlTool()->getKey(),
                $this->_strSearchedSentence, $this->_strSiteName,
                $this->_language, $this->_intGeolocId, $searchProductFiltersBean
        );

        return ($intMinValue / 100);
    }

    /**
     * Retourne la plus grande longueur de produit présente dans la recherche (tableau de résultat complet).
     *
     * @return integer|float
     */
    public function getProductFilterMaxValue()
    {
        $searchProductFiltersBean = $this->getSearchProductFiltersBean($this->_arrFilterDatas,
                                                                       FALSE,
                                                                       $this->_boolIsExactSearch);

        // Appel du service de recherche VE_NG.
        $intMaxValue = $this->_productSearchQueryService->getMaxLengthInProductList(
                Application::getCurrentUrlTool()->getKey(),
                $this->_strSearchedSentence, $this->_strSiteName,
                $this->_language, $this->_intGeolocId, $searchProductFiltersBean
        );

        return ($intMaxValue / 100);
    }

    /**
     * Retourne la longueur minimale de bateau actuelement sélectionné par le visiteur.
     *
     * @return integer|float|null
     */
    public function getProductFilterCurrentMinValue()
    {
        if (TRUE === isset($this->_arrFilterDatas['minProductLength'])) {
            return $this->_arrFilterDatas['minProductLength'];
        } else {
            return NULL;
        }
    }

    /**
     * Retourne la longueur maximale de bateau actuelement sélectionné par le visiteur.
     *
     * @return integer|float|null
     */
    public function getProductFilterCurrentMaxValue()
    {
        if (TRUE === isset($this->_arrFilterDatas['maxProductLength'])) {
            return $this->_arrFilterDatas['maxProductLength'];
        } else {
            return NULL;
        }
    }

    /**
     * Retourne la sous catégorie actuelement utilisé pour filter la recherche.
     *
     * Retourne NULL, si aucune sous catégorie n'est utilisé pour filtrer la recherche.
     *
     * @return array|null
     *
     * @throws Exception Si une erreur survient lors de la requête en BDD.
     * @throws Exception Si la sous catégorie n'est pas trouvé en base de données.
     */
    public function getCurrentSubCategoryData()
    {
        // Si aucune catégorie n'est spécifié.
        if (FALSE === isset($this->_arrFilterDatas['Cat']) ||
                TRUE === empty($this->_arrFilterDatas['Cat'])) {
            return NULL;
        }

        $intCurrentSubCategoryId = $this->_arrFilterDatas['Cat'];

        // Récupération des informations du KwRef.
        $strQuery = '
                SELECT
                    ID,
                    SubCatFr, SubCatEn, SubCatDe, SubCatEs, SubCatIt,
                    SubCatFrSing, SubCatEnSing, SubCatDeSing, SubCatEsSing, SubCatItSing

                FROM
                    SousCat

                WHERE
                    ID = %1$d;
            ';

        $resultHandler = mysql_load_balanced_query(sprintf($strQuery,
                                                           (integer) $intCurrentSubCategoryId));

        if ($resultHandler === FALSE) {
            throw new Exception(mysql_error());
        }

        $row = mysql_fetch_array($resultHandler, MYSQL_ASSOC);

        if (FALSE === $row) {
            return NULL;
        }

        return $row;
    }

    /**
     * Prépare les listes des kwref qui précisent les termes de la recherche courante.
     *
     * Cette méthode remplis de les attibuts _arrKwrefToNarrowTheSearch avec les $intLimit kwrefs correspondants.
     *
     * @param integer|FALSE $intLimit Le nombre maximum de kwref à charger, FALSE pour tous les charger.
     *
     * @return void
     *
     * @throws Exception Si l'entré Application::getCurrentUrlTool()->getArgs()['MotCleKWRefID'] n'est pas définie.
     */
    private function _prepareKwrefListToNarrowTheSearch($intLimit = FALSE)
    {
        // Récupération du Kwref correspondant à la recherche courante.
        $arrUrlArgs = Application::getCurrentUrlTool()->getArgs();
        if (FALSE === isset($arrUrlArgs['MotCleKWRefID']) || TRUE === empty($arrUrlArgs['MotCleKWRefID'])) {
            throw new Exception('Impossible de récupérer l\'identifiant du kwref source.');
        }

        $intKwrefSourceId = $arrUrlArgs['MotCleKWRefID'];

        $arrSourceKwrefDatas = $this->getKwrefFromDatabase($intKwrefSourceId);

        // Chargement de la liste de tous les Kwrefs et leur fréquence d'apparition dans la recherche courante.
        $this->_loadKwrefCountInFullResultSet();

        // Si on est sur une recherche kwref, on favorise les kwrefs lié au
        // kwref courant (= on favorise les kwrefs présent sur les produits
        // possédant le kwref courant).
        if ('recherche_kwref' === Application::getCurrentUrlTool()->getKey()) {
            $intNbRelatedKwref = $this->_prependRelatedKwrefCountInFullResultSet();
        } else {
            $intNbRelatedKwref = 0;
        }

        // Récupération de tous les kwrefs présent dans le tableau de résultat.
        $arrKwrefIdInCurrentFullResultSetClone = $this->_arrKwrefCountInFullResultSet;

        // Exclusion du Kwref source de la recherches.
        if (TRUE === isset($arrKwrefIdInCurrentFullResultSetClone[$intKwrefSourceId])) {
            unset($arrKwrefIdInCurrentFullResultSetClone[$intKwrefSourceId]);
        }

        // Extraction des identifiants des kwrefs.
        $arrKwrefIdInCurrentFullResultSet = array_keys($arrKwrefIdInCurrentFullResultSetClone);

        // Trie des kwrefs en fonction de leurs précisions par rapport au kwref courant.
        $this->_arrKwrefToNarrowTheSearch = array();
        $i = 0;
        foreach ($arrKwrefIdInCurrentFullResultSet as $intCurrentKwrefId) {
            $arrCurrentKwrefDatas = $this->getKwrefFromDatabase($intCurrentKwrefId);

            // Pour qu'un kwref précise la recherche courante il faut qu'il
            // contienne les termes de la recherche courante
            // ("_isSecondStringNarrowTheFirstString") et que se ne soit pas un
            // kwref lié à un produit parasite ("$i < $intNbRelatedKwref").
            if (NULL !== $arrCurrentKwrefDatas
                    && $i < $intNbRelatedKwref
                    && ( TRUE === $this->_isSecondStringNarrowTheFirstString($arrSourceKwrefDatas['plural'],
                                                                             $arrCurrentKwrefDatas['plural'])
                    || TRUE === $this->_isSecondStringNarrowTheFirstString($arrSourceKwrefDatas['singular'],
                                                                           $arrCurrentKwrefDatas['singular'])
                    || TRUE === $this->_isSecondStringNarrowTheFirstString($arrSourceKwrefDatas['plural'],
                                                                           $arrCurrentKwrefDatas['singular'])
                    || TRUE === $this->_isSecondStringNarrowTheFirstString($arrSourceKwrefDatas['singular'],
                                                                           $arrCurrentKwrefDatas['plural']))) {
                $this->_arrKwrefToNarrowTheSearch[$arrCurrentKwrefDatas['ID']] = $this->_formatKwrefToResultSetSummaryItem($arrCurrentKwrefDatas);
            }

            if (FALSE !== $intLimit
                    && count($this->_arrKwrefToNarrowTheSearch) >= $intLimit) {
                break;
            } else {
                ++$i;
            }
        }
    }



    /**
     * Détermine si la seconde chaine de caractère précise la première ou non.
     *
     * Pour que la chaine B précise la chaine A, il faut que tous les mots
     * contenus dans la chaine A soit présent dans la chaine B. On supprime des
     * deux chaines de caractères les stopwords avant de les comparer.
     *
     * @param string $strA La chaine de référence.
     * @param string $strB La chaine que l'on veut tester.
     *
     * @return boolean
     */
    private function _isSecondStringNarrowTheFirstString($strA, $strB)
    {
        if ('-' === trim($strA) || '-' === trim($strB)) {
            return FALSE;
        }

        // Chargement des stopwords.
        if (NULL == $this->_arrStopwords) {
            $strProtectedWords = trim(Translate(1141,
                                                ucfirst(strtolower($this->_language))),
                                                                   ' |');
            $arrProtectedWords = explode('|', $strProtectedWords);

            $this->_arrStopwords = $arrProtectedWords;

            // On ajoute des espaces autours de chaque stopword pour pouvoir les traiters plus simplments (on évite une requel
            foreach ($this->_arrStopwords as &$strStopword) {
                $strStopword = ' ' . $strStopword . ' ';
            }
        }

        // On remplace par des espaces certain caractères spéciaux.
        $strACleaned = str_replace(array('-', '\'', '%'), ' ', $strA);
        $strBCleaned = str_replace(array('-', '\'', '%'), ' ', $strB);

        // On supprimes les stops words des deux chaines de caractères.
        $strACleaned = str_replace($this->_arrStopwords, ' ',
                                   ' ' . mb_strtolower($strACleaned, PROJECT_CHARSET) . ' ');
        $strBCleaned = str_replace($this->_arrStopwords, ' ',
                                   ' ' . mb_strtolower($strBCleaned, PROJECT_CHARSET) . ' ');

        // Découpage des chaines traités en tableaux de mots.
        $arrAWords = explode(' ', trim($strACleaned));
        $arrBWords = explode(' ', trim($strBCleaned));

        // On recherche si tous les mots de A sont présents dans B.
        foreach ($arrAWords as $strAWord) {
            if (FALSE === empty($strAWord)
                    && FALSE === in_array($strAWord, $arrBWords)) {
                return FALSE;
            }
        }

        return TRUE;
    }

    /**
     * Retourne la liste des kwrefs présent dans le tableau de résulat qui affinent les termes de la recherche courante.
     *
     * Les Kwref sont ordonancés par nombre d'occurance dans le tableau de résultat.
     * La liste retournés est compatible avec les vues ViewListResultSetSummary.
     *
     * @param integer|FALSE $intLimit Le nombre maximum de kwref à charger, FALSE pour tous les charger.
     *
     * @return array
     */
    public function getKwrefToNarrowTheSearch($intLimit = FALSE)
    {
        if (NULL === $this->_arrKwrefToNarrowTheSearch) {
            $this->_prepareKwrefListToNarrowTheSearch();
        }

        // On récupère les $intLimit premier kwref possédant plus de 5 produits.
        $arrKwrefToNarowTheSearch = array();
        $i = 0;
        foreach ($this->_arrKwrefToNarrowTheSearch as $key => $arrKwref) {
            if ((isset($this->_arrKwrefCountInFullResultSet[$arrKwref['id']])
                    && $this->_arrKwrefCountInFullResultSet[$arrKwref['id']] >= 3)) {
                $arrKwrefToNarowTheSearch[$key] = $arrKwref;

                // On cripte les liens des kwrefs ne possédant que 3 ou 4 produits.
                if ($this->_arrKwrefCountInFullResultSet[$arrKwref['id']] < 5) {
                    $arrKwrefToNarowTheSearch[$key]['linkCrypted'] = TRUE;
                }
            }
            ++$i;
            if ($i >= $intLimit) {
                break;
            }
        }

        return $arrKwrefToNarowTheSearch;
    }

    /**
     * Retourne la liste des kwrefs présent dans le tableau de résulat qui élargissent les termes de la recherche courante.
     *
     * Les Kwref sont ordonancés par nombre d'occurance dans le tableau de résultat.
     * La liste retournés est compatible avec les vues ViewListResultSetSummary.
     *
     * @param integer $intLimit Le nombre maximum de kwref à charger, FALSE pour tous les charger.
     *
     * @return array
     */
    public function getKwrefToWidenTheSearch($intLimit = FALSE)
    {
        return array();
    }

    /**
     * Retourne la liste des kwrefs présents dans le résultat courant.
     *
     * Les Kwref sont ordonancés par nombre d'occurance dans le tableau de résultat.
     * La liste retournés est compatible avec les vues ViewListResultSetSummary.
     *
     * @param integer $intLimit Le nombre maximum de kwref à charger, FALSE pour tous les charger.
     *
     * @return array
     */
    public function getAllKwrefInSearch($intLimit = FALSE)
    {
        // Chargement de la liste de tous les Kwrefs et leur fréquence d'apparition dans la recherche courante.
        $this->_loadKwrefCountInFullResultSet();

        // Extraction des identifiants des kwrefs.
        $arrKwrefIdInCurrentFullResultSet = array_keys($this->_arrKwrefCountInFullResultSet);

        // Récurération des $intLimit premier kwref.
        $this->_arrKwrefInSearch = array();
        foreach ($arrKwrefIdInCurrentFullResultSet as $intCurrentKwrefId) {
            $arrCurrentKwrefDatas = $this->getKwrefFromDatabase($intCurrentKwrefId);

            // Si le kwref n'est pas trouvé en base, on l'ignore.
            if (NULL == $arrCurrentKwrefDatas) {
                continue;
            }

            // On exclu les kwrefs ayant un niveau de référencement trop faible (= 0).
            $this->_arrKwrefInSearch[$arrCurrentKwrefDatas['ID']] = $this->_formatKwrefToResultSetSummaryItem($arrCurrentKwrefDatas);
            if (FALSE !== $intLimit
                    && count($this->_arrKwrefInSearch) >= $intLimit) {
                break;
            }
        }

        return $this->_arrKwrefInSearch;
    }

    /**
     * Retourne la liste des kwref societe en rapport avec la recherche courante.
     *
     * Les Kwref société sont ordonancés par nombre d'occurance dans le tableau de résultat.
     * La liste retournés est compatible avec les vues ViewListResultSetSummary.
     *
     * @param integer $intLimit Le nombre maximum de kwref société à charger, FALSE pour tous les charger.
     *
     * @return array
     */
    public function getKwrefSocRelatedToTheSearch($intLimit = FALSE)
    {
        /*
         * Si on est sur le recherche kwref on ne recherche les kwrefsoc que
         * pour l'id kwref courant, sinon on les recherche pour tous les
         * idkwrefs présent dans le tableau de résultat.
         *
         * Si on recherche pour l'id kwref courrant et que l'on ne trouve pas
         * de kwrefsoc, on recherche dans tous les kwrefs du tableau du résultat.
         */

        $arrKwrefSociete = array();
        $boolLongKwrefSocLabel = TRUE;

        if (TRUE === in_array(Application::getCurrentUrlTool()->getKey(),
                              array('recherche_kwref'))) {
            $arrCurrentUrlArg = Application::getCurrentUrlTool()->getArgs();
            $intCurrentKwrefId = $arrCurrentUrlArg['MotCleKWRefID'];
            $arrKwrefId = array($intCurrentKwrefId);

            $arrKwrefSociete = $this->_getKwrefCompanyRelatedToKwrefId($arrKwrefId,
                                                                       $intLimit);
            $boolLongKwrefSocLabel = FALSE;
        }

        // Si la recherche de kwref à partir du kwref courant n'a rien donnée,
        // on recherche les kwrefs soc depuis tous les kwrefs contenanu dans le
        // tableau de résulat.
        if (0 == count($arrKwrefSociete)) {
            $arrKwrefId = array_keys($this->_arrKwrefCountInFullResultSet);
            $arrKwrefSociete = $this->_getKwrefCompanyRelatedToKwrefId($arrKwrefId,
                                                                       $intLimit);

            $boolLongKwrefSocLabel = TRUE;
        }

        // Formatage des kwrefsoc pour les rendre compatible avec la vue ViewListResultSetSummary.
        $arrKwrefCompanyFormated = array();
        foreach ($arrKwrefSociete as $arrKwrefCompanyDatas) {
            $arrKwrefCompanyFormated[] = $this->_formatKwrefCompanyToResultSetSummaryItem($arrKwrefCompanyDatas,
                                                                                          $boolLongKwrefSocLabel);
        }

        return $arrKwrefCompanyFormated;
    }

    /**
     * Retourne la liste des sous catégories présente dans la recherche courante.
     *
     * Les sous catégories sont ordonancés par nombre d'occurance dans le tableau de résultat.
     * La liste retournés est compatible avec les vues ViewListResultSetSummary.
     *
     * @param integer $intLimit Le nombre maximum de kwref société souhaité.
     *
     * @return array
     */
    public function getSubCategoryRelatedToTheSearch($intLimit = FALSE)
    {
        // On essaye de récupérer l'ID de la catégorie courante.
        if (TRUE === isset($this->_arrFilterDatas['CatID'])
                && FALSE === empty($this->_arrFilterDatas['CatID'])) {
            $strCurrentCategoryId = $this->_arrFilterDatas['CatID'];
        } else {
            $strCurrentCategoryId = NULL;
        }

        // On essaye de récupérer l'ID de la sous-catégorie courante.
        if (TRUE === isset($this->_arrFilterDatas['Cat'])
                && FALSE === empty($this->_arrFilterDatas['Cat'])) {
            $intCurrentSubCategoryId = $this->_arrFilterDatas['Cat'];
        } else {
            $intCurrentSubCategoryId = NULL;
        }

        if (NULL === $intCurrentSubCategoryId
                && NULL === $strCurrentCategoryId) {
            return array();
        }

        // Récupération des id des sous-catégories appartement au même groupe.
        $arrSubCategoryInSameGroup = $this->_getSubCategoryIdListInSameGroup($intCurrentSubCategoryId,
                                                                             $strCurrentCategoryId,
                                                                             $this->_language);

        // Chargement des $intLimit premières sous categories.
        $arrRelatedSubCategory = array();
        foreach ($arrSubCategoryInSameGroup as $intSubCategoryId) {
            $arrSubCategoryData = $this->_getSubCategoryFromDatabase($intSubCategoryId);

            $arrRelatedSubCategory[] = $this->_formatSubCategoryToResultSetSummaryItem($arrSubCategoryData);

            if (FALSE != $intLimit
                    && count($arrRelatedSubCategory) >= $intLimit) {
                break;
            }
        }

        return $arrRelatedSubCategory;
    }

    /**
     * Définie si la recherche et faite en exact ou non.
     *
     * @return booelan VRAI si une recherche exacte a été faire, Faux sinon.
     */
    public function isExactSearch()
    {
        return $this->_boolIsExactSearch;
    }

    /**
     * Retourne un tableau compatible avec la vue ViewListResultSetSummary à prtir d'un kwref.
     *
     * @param array $arrKwref
     *
     * @return array
     */
    private function _formatKwrefToResultSetSummaryItem(array $arrKwref)
    {
        $urlTool = Application::getCurrentUrlTool();
        $arrKwrefItem = array();

        // On retire les symboles § dans les kwrefs allemand.
        if ('de' == $this->_language) {
            $arrKwref['singular'] = str_replace('§', '', $arrKwref['singular']);
            $arrKwref['plural'] = str_replace('§', '', $arrKwref['plural']);
            $arrKwref['name'] = str_replace('§', '', $arrKwref['name']);
        }

        $arrKwrefItem['id'] = $arrKwref['ID'];
        $arrKwrefItem['name'] = $this->_textCleaningHelper->ucFirst($arrKwref['name']);

        // Génération de l'url du kwref.
        $arrUrlArg = array(
            'MotCle' => $arrKwref['singular'],
            'MotCleKWRefID' => (integer) $arrKwref['ID'],
        );

        $arrKwrefItem['url'] = $urlTool->getFullUrl('recherche_kwref',
                                                    $arrUrlArg);

        // Dans le cas d'un kwref avec un niveau référencement nul, on encrypte l'url.
        if (TRUE === isset($arrKwref['NivRef'])
                && $arrKwref['NivRef'] == 1) {
            $arrKwrefItem['linkCrypted'] = TRUE;
        }

        return $arrKwrefItem;
    }

    /**
     * Retourne un tableau compatible avec la vue ViewListResultSetSummary à prtir d'une sous category.
     *
     * @param array $arrSubCategory
     *
     * @return array
     */
    private function _formatSubCategoryToResultSetSummaryItem(array $arrSubCategory, $boolAddVisibleItemsCount = FALSE)
    {
        $urlTool = Application::getCurrentUrlTool();
        $arrKwrefItem = array();

        $arrKwrefItem['id'] = $arrSubCategory['ID'];

        $arrKwrefItem['name'] = $this->_textCleaningHelper->ucFirst($arrSubCategory['name']);

        $arrUrlArg = array(
            'CatID' => $arrSubCategory['parentCatId'],
            'Cat' => $arrSubCategory['ID'],
        );

        $arrKwrefItem['url'] = $urlTool->getFullUrl('recherche_cat', $arrUrlArg);

        if (TRUE === $boolAddVisibleItemsCount) {
            $arrKwrefItem['itemsCount'] = $arrSubCategory['frequence'];
        }

        return $arrKwrefItem;
    }

    /**
     * Charge la liste de tous les kwrefs appartements à l'intégralité du tableau de résultats courant.
     *
     * @return void
     */
    private function _loadKwrefCountInFullResultSet()
    {
        $searchProductFiltersBean = $this->getSearchProductFiltersBean($this->_arrFilterDatas,
                                                                       FALSE,
                                                                       $this->_boolIsExactSearch);

        $kwrefCountMap = $this->_productSearchQueryService->getKwrefListRelatedToProductList(Application::getCurrentUrlTool()->getKey(),
                                                                                             $this->_strSearchedSentence,
                                                                                             Application::getSiteId(),
                                                                                             $this->_language,
                                                                                             $this->_intGeolocId,
                                                                                             $searchProductFiltersBean);

        if (0 == $kwrefCountMap->getSize()
                && NULL != $this->_searchProductResultSetBean
                && 0 == $this->_searchProductResultSetBean->getNbTotalProductFind()
                && TRUE === in_array(Application::getCurrentUrlTool()->getKey(),
                                     array('recherche', 'recherche_prodvideo'))) {
            $searchProductFiltersBean->setDoExactSearch(FALSE);
            $kwrefCountMap = $this->_productSearchQueryService->getKwrefListRelatedToProductList(Application::getCurrentUrlTool()->getKey(),
                                                                                                 $this->_strSearchedSentence,
                                                                                                 Application::getSiteId(),
                                                                                                 $this->_language,
                                                                                                 $this->_intGeolocId,
                                                                                                 $searchProductFiltersBean);
        }

        $this->_arrKwrefCountInFullResultSet = $kwrefCountMap->toArray();
    }

    /**
     * Insére en début de la liste des kwrefs présent dans le tableau de
     * résutlat (self::_arrKwrefCountInFullResultSet) les kwrefs liées au kwref
     * courant.
     *
     * Si un des kwrefs liés été déjà présent dans le tableau de résultat, on
     * le déplace en début de tableau de liste.
     *
     * @return integer Le nombre de kwref lié au kwref courant.
     *
     * @throws Exception Si on n'est pas sur une recherche kwref.
     */
    private function _prependRelatedKwrefCountInFullResultSet()
    {
        $searchProductFiltersBean = $this->getSearchProductFiltersBean($this->_arrFilterDatas,
                                                                       FALSE,
                                                                       $this->_boolIsExactSearch);

        // On ne prend que les kwrefs relatif à la recherche courante.
        if (NULL === $searchProductFiltersBean->getKwrefFilterKwrefId()) {
            throw new Exception('Impossible d\'ajouter les kwrefs liés au kwref courant si aucun id kwref est spécifié.');
        }

        $searchProductFiltersBean->setKwrefFilterIsActive(TRUE);

        $relatedKwrefCountMap = $this->_productSearchQueryService->getKwrefListRelatedToProductList(Application::getCurrentUrlTool()->getKey(),
                                                                                                    $this->_strSearchedSentence,
                                                                                                    Application::getSiteId(),
                                                                                                    $this->_language,
                                                                                                    $this->_intGeolocId,
                                                                                                    $searchProductFiltersBean);

        $arrRelatedKwrefCountInFullResultSet = $relatedKwrefCountMap->toArray();
        $intNbRelatedKwref = count($arrRelatedKwrefCountInFullResultSet);

        if (NULL !== $this->_arrKwrefCountInFullResultSet) {
            foreach ($this->_arrKwrefCountInFullResultSet as $intKwrefId => $intKwrefCount) {
                if (FALSE === array_key_exists($intKwrefId,
                                               $arrRelatedKwrefCountInFullResultSet)) {
                    $arrRelatedKwrefCountInFullResultSet[$intKwrefId] = $intKwrefCount;
                }
            }
        }

        $this->_arrKwrefCountInFullResultSet = $arrRelatedKwrefCountInFullResultSet;

        return $intNbRelatedKwref;
    }

    /**
     * Charge un Kwref depuis la base de données.
     *
     * @param integer $intKwrefId L'identifiant du kwref à charger.
     *
     * @return array
     *
     * @throws Exception Si le kwref n'est pas trouvé.
     */
    public function getKwrefFromDatabase($intKwrefId)
    {
        // Si le kwref est déja chargé on retourne simplement ses données.
        if (TRUE === isset($this->_arrKwrefInFullResultSet[$intKwrefId])) {
            return $this->_arrKwrefInFullResultSet[$intKwrefId];
        }

        // Récupération des informations du KwRef.
        $query = '
                SELECT
                    ID,
                    %1$sPl as "plural", %1$sSing as "singular",
                    SousCatGenerique, CatGenerique,
                    NivRef%1$s as NivRef

                FROM
                    KWRef

                WHERE
                    ID = %2$d;
            ';
        $query = sprintf($query, ucfirst(strtolower($this->_language)),
                                                    (integer) $intKwrefId);
        $resultHandler = mysql_load_balanced_query($query);

        if ($resultHandler === FALSE) {
            throw new Exception(mysql_error());
        }

        $row = mysql_fetch_array($resultHandler, MYSQL_ASSOC);

        if (FALSE !== $row) {
            $row['frequence'] = $this->_arrKwrefCountInFullResultSet[$row['ID']];

            if ('-' !== $row['plural']) {
                $row['name'] = $row['plural'];
            } else {
                $row['name'] = $row['singular'];
            }

            $this->_arrKwrefInFullResultSet[$row['ID']] = $row;
        } else {
            $row = NULL;
        }

        return $row;
    }

    /**
     * Charge un Kwref depuis la base de données.
     *
     * @param integer $intSubCategoryId L'identifiant du kwref à charger.
     *
     * @return array
     *
     * @throws Exception Si le kwref n'est pas trouvé.
     */
    private function _getSubCategoryFromDatabase($intSubCategoryId)
    {
        // Si le kwref est déja chargé on retourne simplement ces données.
        if (TRUE === isset($this->_arrSubCategoryInFullResultSet[$intSubCategoryId])) {
            return $this->_arrSubCategoryInFullResultSet[$intSubCategoryId];
        }

        // Récupération des informations du KwRef.
        $query = '
                SELECT
                    sc.ID,
                    sc.SubCat%1$sSing AS "singular",
                    sc.SubCat%1$s AS "plural",
                    lcsc.RefCat AS "parentCatId"

                FROM
                    SousCat sc
                    INNER JOIN LienCatSousCat lcsc ON sc.ID = lcsc.RefSousCat

                WHERE
                    ID = %2$d;
            ';
        $query = sprintf($query, ucfirst(strtolower($this->_language)),
                                                    (integer) $intSubCategoryId);
        $resultHandler = mysql_load_balanced_query($query);

        if ($resultHandler === FALSE) {
            throw new Exception(mysql_error());
        }

        $row = mysql_fetch_array($resultHandler, MYSQL_ASSOC);

        if (FALSE !== $row) {
            $row['frequence'] = $this->_arrSubCategoryCountInFullResultSet[$row['ID']];

            if ('-' !== $row['plural']) {
                $row['name'] = $row['plural'];
            } else {
                $row['name'] = $row['singular'];
            }

            $this->_arrSubCategoryInFullResultSet[$row['ID']] = $row;
        } else {
            throw new Exception('Impossible de trouver en base la sous catégorie avec l\'ID "' . $intSubCategoryId . '".');
        }

        return $row;
    }

    /**
     * Intialise le contenu de l'ElementList en utilisant le service de recherche VE_NG.
     *
     * @return array
     */
    private function _initDataListWithProductGroupedByCompany()
    {
        // Initialisation des filtres de recherche.
        $searchProductFiltersBean = $this->getSearchProductFiltersBean($this->_arrFilterDatas,
                                                                       FALSE,
                                                                       $this->_boolIsExactSearch);

        // Appel du service de recherche VE_NG.
        $searchResultSetBean = $this->_productSearchQueryService->getProductGroupedByCompanyList(Application::getCurrentUrlTool()->getKey(),
                                                                                                 $this->_strSearchedSentence,
                                                                                                 $this->_strSiteName,
                                                                                                 $this->_language,
                                                                                                 $this->_intGeolocId,
                                                                                                 $searchProductFiltersBean,
                                                                                                 $this->_intPageOffset,
                                                                                                 ConfigProductSearchList::getNbMaxProductPerPage());

        if (0 == $searchResultSetBean->getNbTotalProductFind() && TRUE === in_array(Application::getCurrentUrlTool()->getKey(),
                                                                                    array(
                    'recherche', 'recherche_prodvideo'))) {
            $this->_boolIsExactSearch = FALSE;
            $searchProductFiltersBean->setDoExactSearch(FALSE);

            // Appel du service de recherche VE_NG.
            $searchResultSetBean = $this->_productSearchQueryService->getProductGroupedByCompanyList(Application::getCurrentUrlTool()->getKey(),
                                                                                                     $this->_strSearchedSentence,
                                                                                                     $this->_strSiteName,
                                                                                                     $this->_language,
                                                                                                     $this->_intGeolocId,
                                                                                                     $searchProductFiltersBean,
                                                                                                     $this->_intPageOffset,
                                                                                                     ConfigProductSearchList::getNbMaxProductPerPage());
        }
        unset($searchProductFiltersBean);

        // Si le résutlat ne comporte qu'une seule société, on charge plus de produit pour celle-ci.
        if (1 == $searchResultSetBean->getNbTotalCompanyMatch()
                && $searchResultSetBean->getResult() instanceof ArrayList
                && 0 != $searchResultSetBean->getResult()->getSize()) {

            // Récupération de l'id de la première société dans le tableau de résultat.
            $intCurrentCompanyId = $searchResultSetBean->getResult()->get(0)->getGroupId();

            // Génération d'un nouveau filter bean.
            $searchProductFiltersBean = $this->getSearchProductFiltersBean($this->_arrFilterDatas,
                                                                           $intCurrentCompanyId,
                                                                           $this->_boolIsExactSearch);

            // Récupération des nouveaux produits pour la première société.
            $moreProductList = $this->_productSearchQueryService->getProductGroupedByCompanyList(Application::getCurrentUrlTool()->getKey(),
                                                                                                 $this->_strSearchedSentence,
                                                                                                 $this->_strSiteName,
                                                                                                 $this->_language,
                                                                                                 $this->_intGeolocId,
                                                                                                 $searchProductFiltersBean,
                                                                                                 $this->_intPageOffset,
                                                                                                 (ConfigProductSearchList::getNbMaxProductPerPage() - $searchResultSetBean->getResult()->getSize())
            );

            // Fusion des deux listes de résultat.
            foreach ($searchResultSetBean->getResult() as $searchProductGroupedByCompanyBeanInitial) {
                foreach ($moreProductList->getResult() as $searchProductGroupedByCompanyBeanAdditionnal) {
                    if ($searchProductGroupedByCompanyBeanInitial->getGroupId() == $searchProductGroupedByCompanyBeanAdditionnal->getGroupId()) {
                        $searchProductBeanListInitial = $searchProductGroupedByCompanyBeanInitial->getSearchProductBeanList();
                        $searchProductBeanListAdditionnal = $searchProductGroupedByCompanyBeanAdditionnal->getSearchProductBeanList();

                        foreach ($searchProductBeanListAdditionnal as $searchProductBean) {
                            $searchProductBeanListInitial->add($searchProductBean);
                        };
                    }
                }
            }

            unset($searchProductFiltersBean);
        }

        $this->_searchProductResultSetBean = $searchResultSetBean;

        // Extraction des données Solr.
        $arrDataList = $this->_constructDataList($searchResultSetBean->getResult());

        return $arrDataList;
    }

    /**
     * Convertie les données VE_NG en un format plus simple à manipuler dans legacy.
     *
     * @param ArrayList $searchProductGroupedByCompanyList La liste de produits à conrvertir.
     *
     * @return array
     */
    private function _constructDataList(ArrayList $searchProductGroupedByCompanyList)
    {
        // Extraction des données Solr.
        $arrDataList = array();

        foreach ($searchProductGroupedByCompanyList as $searchProductGroupedByCompany) {
            $arrDataList[] = $searchProductGroupedByCompany;

            foreach ($searchProductGroupedByCompany->getSearchProductBeanList() as $searchProductBean) {
                $arrProduct = $this->getProductFromBdd($searchProductBean->getProductId());
                if (NULL !== $arrProduct) {
                    $this->_arrProductsDatas[$searchProductBean->getProductId()] = $arrProduct;
                }

                $arrProduct = NULL;
            }
        }

        return $arrDataList;
    }

    /**
     * Crée et configure le SearchProductFiltersBean pour paramétrer les filtres d'une recherche avec le service de recherche produit VE_NG.
     *
     * @param array   $arrFiltersData       Tableau des filtres généré par légacy.
     * @param integer $intFilterByCompanyId Si un identifiant de société est spécifié, cela active le filtre par société, FAUX pour ne pas l'activer.
     * @param boolean $boolIsExactSearch    Si VRAI, le SearchProductFiltersBean sera paramétré pour effectué une recherche en exact.
     *
     * @return SearchProductFiltersBean
     */
    public static function getSearchProductFiltersBean(array $arrFiltersData = array(), $intFilterByCompanyId = FALSE, $boolIsExactSearch = TRUE)
    {
        $searchProductFiltersBean = new SearchProductFiltersBean();

        // Convertion du filtre sous catégories.
        if (TRUE === isset($arrFiltersData['useCategoryFilter'])
                && TRUE == $arrFiltersData['useCategoryFilter']) {
            $searchProductFiltersBean->setCategoryFilterIsActive(TRUE);
            $searchProductFiltersBean->setCategoryFilterCategoryId((string) $arrFiltersData['CatID']);

            $searchProductFiltersBean->setSubCategoryFilterIsActive(TRUE);
            $searchProductFiltersBean->setSubCategoryFilterSubCategoryId((integer) $arrFiltersData['Cat']);
        }

        // Convertion du filtre de longueur NE.
        if (TRUE === isset($arrFiltersData['useFilterLengthfilter'])
                && TRUE == $arrFiltersData['useFilterLengthfilter']) {
            $searchProductFiltersBean->setLengthFilterIsActive(TRUE);

            if (TRUE === isset($arrFiltersData['minProductLength'])) {
                $searchProductFiltersBean->setLengthFilterMinLength($arrFiltersData['minProductLength'] * 100);
            }

            if (TRUE === isset($arrFiltersData['maxProductLength'])) {
                $searchProductFiltersBean->setLengthFilterMaxLength($arrFiltersData['maxProductLength'] * 100);
            }
        }

        if (TRUE === isset($arrFiltersData['useKwrefFilterId'])
                && TRUE == $arrFiltersData['useKwrefFilterId']) {
            $searchProductFiltersBean->setKwrefFilterIsActive(FALSE);
            $searchProductFiltersBean->setKwrefFilterKwrefId($arrFiltersData['kwrefId']);
        }

        if (FALSE !== $intFilterByCompanyId) {
            $searchProductFiltersBean->setCompanyFilterIsActive(TRUE);
            $searchProductFiltersBean->setCompanyFilterCompanyId($intFilterByCompanyId);
        }

        // Convertion du filtre vidéo.
        if (TRUE === isset($arrFiltersData['useOnlyProductWithVideoFilter'])
                && TRUE == $arrFiltersData['useOnlyProductWithVideoFilter']) {
            $searchProductFiltersBean->setOnlyProductWithVideoIsActive(TRUE);
        }

        if (TRUE === isset($arrFiltersData['useKwrefCompanyFilter'])
                && TRUE == $arrFiltersData['useKwrefCompanyFilter']) {
            $searchProductFiltersBean->setKwrefCompanyFilterIsActive(TRUE);
            $searchProductFiltersBean->setKwrefCompanyFilterKwrefId($arrFiltersData['kwrefId']);

            $arrCompanyId = self::_getAllCompanyIdFromLabelSocieteRefId($arrFiltersData['labelSocieteRefId']);
            $companyIdList = new ArrayList($arrCompanyId);
            $searchProductFiltersBean->setKwrefCompanyFilterCompanyIdList($companyIdList);
        }

        $searchProductFiltersBean->setDoExactSearch($boolIsExactSearch);

        return $searchProductFiltersBean;
    }

    /**
     * Charge un produit depuis la base de données d'après son ID.
     *
     * @param integer $intProductId L'id de produit à charger.
     *
     * @return array
     *
     * @throws Exception Si le produit n'est pas trouvé.
     */
    public function getProductFromBdd($intProductId)
    {
        if (FALSE === is_numeric($intProductId)) {
            throw new Exception('Le paramètre $intProductId doit être un entier : "' . $intProductId . '"');
        }

        $produtcQuery = '
                SELECT
                    p.ID,
                    p.RefSociete,
                    p.MAJ,
                    p.NewProduct,
                    p.Marque,
                    p.Longueur,
                    p.IDPTexte%2$s AS IDPTexte,
                    p.IDPTexteEn AS IDPTexteEn,
                    p.IDPTradTexte%2$s AS IDPTradTexte,
                    p.IDPTradTexteEn AS IDPTradTexteEn,

                    dlsing.content as KwSingulier,
                    dlpl.content as KwPluriel,

                    s.Nom AS CompanyName

                FROM Produit p
                    INNER JOIN ScenarioSubCat ssc on p.scenarioId = ssc.scenarioId
                    INNER JOIN DefinitionLight dlsing on dlsing.scenarioId = p.scenarioId AND dlsing.numberTypr = "S" AND language = "%2$s"
                        INNER JOIN DefinitionLight dlpl on dlpl.scenarioId = p.scenarioId AND dlpl.numberTypr = "P" AND language = "%2$s"
                    INNER JOIN Societe s ON p.RefSociete = s.ID
                    INNER JOIN SousCat sc ON ssc.subCatId = sc.ID
                    INNER JOIN LienCatSousCat lcsc ON sc.ID = lcsc.RefSousCat
                    INNER JOIN Cat c ON lcsc.RefCat = c.ID

                WHERE
                        p.ID = %1$d
                    AND (p.VisibleEnLigne = "-1" OR p.VisibleEnLigne = "1")
                    AND s.StatutCom > 0
                    AND kw.status = "valid"
                    AND kw.Status%2$s = "di|ok"
                    AND (kw.%2$sSing IS NOT NULL AND kw.%2$sSing <> "")
                    AND (sc.Visibilite = 3 OR sc.Visibilite = 7)
                    AND c.Verrouille = "0"
                    AND (c.Visibilite = 3 OR c.Visibilite = 7)

                LIMIT 1;
            ';

        $resultHandler = mysql_load_balanced_query(sprintf($produtcQuery,
                                                           (integer) $intProductId,
                                                           ucfirst(strtolower($this->_language))));

        if (FALSE === $resultHandler) {
            throw new Exception(mysql_error());
        }

        $arrProduct = mysql_fetch_assoc($resultHandler);

        if (FALSE === $arrProduct) {
            return NULL;
        }

        return $arrProduct;
    }

    /**
     * Charge la société depuis la base de données.
     *
     * @param integer $intCompanyId L'id de la société à charger.
     *
     * @return array
     *
     * @throws Exception Si la société n'est pas trouvée.
     */
    public function getCompanyFromBdd($intCompanyId)
    {
        if (FALSE === is_integer($intCompanyId)) {
            throw new Exception('Le paramètre $intCompanyId doit être un entier : "' . $intCompanyId . '"');
        }

        $companyQuery = '
                SELECT
                    ID, Nom

                FROM
                    Societe

                WHERE
                    ID = %1$d

                LIMIT 1;
            ';

        $resultHandler = mysql_load_balanced_query(sprintf($companyQuery,
                                                           (integer) $intCompanyId));

        if (FALSE === $resultHandler) {
            throw new Exception(mysql_error());
        }

        $arrCompany = mysql_fetch_assoc($resultHandler);
        if (FALSE === $arrCompany) {
            throw new Exception('Impossible de trouver la société "' . $intCompanyId . '" en base de donées.');
        }

        return $arrCompany;
    }

    /**
     * Détermine si un produit possède une vidéo.
     *
     * @param integer $intProductId L'id du produit.
     *
     * @return boolean
     *
     * @throws Exception En cas d'erreur SQL.
     */
    public function isProductHasVideo($intProductId)
    {
        $query = '
                SELECT
                    COUNT(*) AS nbVideo

                FROM videoProduit

                WHERE
                    idProduit = %1$d
                    AND (langue = "%2$s" OR langue = "En")
                    AND statut = 1
                    AND typeVideo = "produit";
            ';

        $resultHandler = mysql_load_balanced_query(sprintf($query,
                                                           (integer) $intProductId,
                                                           ucfirst(strtolower($this->_language))));

        if (FALSE === $resultHandler) {
            throw new Exception(mysql_error());
        }

        $arrCountVideo = mysql_fetch_assoc($resultHandler);

        if (FALSE === $arrCountVideo || FALSE === isset($arrCountVideo['nbVideo'])) {
            throw new Exception('Impossible de récupérer le nombre de video possédé par le produit "' . $intProductId . '" en base de données.');
        }

        return ($arrCountVideo['nbVideo'] > 0);
    }

    /**
     * Détermine si une date de nouveau produit est à considérer comme 'nouvelle'.
     *
     * @param string $strDateNewProduct
     *
     * @return boolean
     */
    public function isDateNewProduct($strDateNewProduct)
    {
        $periodService = Application::getIocComponent('PeriodService');
        $duration = $periodService->getDurationByType(Application::getContextBean(), PeriodTypeEnum::TYPE_NEW);

        $now = new DateTime();
        $newProductDateTime = DateTime::createFromFormat('Y-m-d',
                                                         $strDateNewProduct);
        $intervalIsNewDateInterval = new DateInterval(sprintf('P%dM', $duration));

        $newProductDateTime->add($intervalIsNewDateInterval);

        return ($newProductDateTime > $now);
    }

    /**
     * Retourne la liste des pages Kwref Société lié à aux kwrefs $arrKwRefsId.
     *
     * @param array   $arrKwRefsId Liste des ID des kwrefs.
     * @param integer $intLimit
     *
     * @return array Liste des KWRefs / Soc triés du bloc connexe.
     */
    private function _getKwrefCompanyRelatedToKwrefId($arrKwRefsId, $intLimit = FALSE)
    {
        $arrKWRefSoc = array();

        // Pour chaque KWRef, on charche des KWRef / Soc potentiels.
        foreach ($arrKwRefsId as $intKwrefId) {
            $strQueryTpl = '
                    SELECT kwrefsoc.*, s.IVPN

                    FROM KWRefSociete kwrefsoc
                        INNER JOIN Societe s ON kwrefsoc.LabelSocieteRefId = s.LabelSocieteRefId
                        INNER JOIN LabelSocieteRef lsr ON lsr.ID = kwrefsoc.LabelSocieteRefId

                    WHERE
                        kwrefsoc.KWRefId = %d

                    ORDER BY
                        FIELD(IVPN, \'I\', \'V\', \'P\', \'N\'),
                        lsr.Label ASC
                ';
            $strQuery = sprintf($strQueryTpl, $intKwrefId);
            $mysqlResultHandler = mysql_load_balanced_query($strQuery);

            if (FALSE === $mysqlResultHandler) {
                throw new Exception(mysql_error());
            }

            while (($arrKwrefSocDatas = mysql_fetch_assoc($mysqlResultHandler)) && count($arrKWRefSoc) < $intLimit) {
                $arrElementKwrefSocParams = array($intKwrefId, $arrKwrefSocDatas['LabelSocieteRefId'], ucfirst($this->_language));
                $elementKWRefSoc = Application::createObject('ElementKwRefSociete',
                                                             $arrElementKwrefSocParams);
                $strUrl = $elementKWRefSoc->getUrl();

                $currentKey = $intKwrefId . '_' . $arrKwrefSocDatas['LabelSocieteRefId'];
                if (false == array_key_exists($currentKey, $arrKWRefSoc)) {
                    $arrKWRefSoc[$currentKey] = array(
                        'KWRefId' => $intKwrefId,
                        'LabelSocieteRefId' => $arrKwrefSocDatas['LabelSocieteRefId'],
                        'IVPN' => $arrKwrefSocDatas['IVPN'],
                        'url' => $strUrl
                    );
                }
            }

            if (FALSE !== $intLimit
                    && count($arrKWRefSoc) >= $intLimit) {
                break;
            }
        }

        $arrKWRefSoc = array_values($arrKWRefSoc);
        return $arrKWRefSoc;
    }

    /**
     * Formate un kwref société pour être compatible avec la vue ResultSetSummary.
     *
     * @param array $arrKwrefCompanyList
     * @param boolean $kwRefInLabel
     *
     * @return array
     *
     * @throws Exception Si $arrKwrefSocDatas['KWRefId'] n'est pas spécifié ou vide.
     * @throws Exception Si $arrKwrefSocDatas['LabelSocieteRefId'] n'est pas spécifié ou vide.
     */
    private function _formatKwrefCompanyToResultSetSummaryItem(array $arrKwrefSocDatas, $kwRefInLabel = FALSE)
    {
        if (FALSE === isset($arrKwrefSocDatas['KWRefId'])
                || TRUE === empty($arrKwrefSocDatas['KWRefId'])) {
            throw new Exception('La clé "KWRefId" est obligatoire pour formater un kwref société.');
        }

        if (FALSE === isset($arrKwrefSocDatas['LabelSocieteRefId'])
                || TRUE === empty($arrKwrefSocDatas['LabelSocieteRefId'])) {
            throw new Exception('La clé "LabelSocieteRefId" est obligatoire pour formater un kwref société.');
        }

        // Récupration de l'element correspondant au kwrefsoc courrant.
        $arrElemementKwrefSocieteParams = array(
            $arrKwrefSocDatas['KWRefId'],
            $arrKwrefSocDatas['LabelSocieteRefId'],
            ucfirst($this->_language)
        );
        $elementKWRefSociete = Application::createObject('ElementKWRefSociete',
                                                         $arrElemementKwrefSocieteParams);

        // Si c'est demandé, on affiche le kwref dans le texte du kwref société,
        // sinon on affiche uniquement le label société ref.
        if (TRUE === $kwRefInLabel) {
            $name = $elementKWRefSociete->getLabelKWRefSocPl();
        } else {
            $name = $elementKWRefSociete->getLabelSocieteRef();
        }

        $arrKwrefSocResultSetSummaryItem = array(
            'id' => $arrKwrefSocDatas['KWRefId'] . '-' . $arrKwrefSocDatas['LabelSocieteRefId'],
            'name' => $name,
            'url' => $arrKwrefSocDatas['url']
        );

        return $arrKwrefSocResultSetSummaryItem;
    }

    /**
     * Retourne tous les identifiants sociétés correspondant à un id label société.
     *
     * @param integer $intLabelSocieteRefId L'id société ref.
     *
     * @return array
     *
     * @throws Exception Si $intLabelSocieteRefId est vide.
     */
    private static function _getAllCompanyIdFromLabelSocieteRefId($intLabelSocieteRefId)
    {
        if (TRUE === empty($intLabelSocieteRefId)) {
            throw new Exception('L\'id label societé ref ne peut pas être vide.');
        }

        $query = '
                SELECT ID
                FROM Societe
                WHERE LabelSocieteRefId = %d
            ';
        $query = sprintf($query, (integer) $intLabelSocieteRefId);
        $resultHandler = mysql_load_balanced_query($query);

        if ($resultHandler === FALSE) {
            throw new Exception(mysql_error());
        }

        $arrCompanyId = array();
        while ($result = mysql_fetch_array($resultHandler, MYSQL_ASSOC)) {
            $arrCompanyId[] = $result['ID'];
        }

        return $arrCompanyId;
    }

    private function _hydrateSearchProductBean(array $arrDatas)
    {
        $searchProductBean = new SearchProductBean();
        $searchProductBean->setSearchProductId($arrDatas['ID'] . '-' . $arrDatas['lang']);
        $searchProductBean->setProductId($arrDatas['ID']);
        $searchProductBean->setCompanyId($arrDatas['RefSociete']);
        $searchProductBean->setLang($arrDatas['lang']);

        return $searchProductBean;
    }

    /**
     * Retourne les sous-catégories présentes dans la catégorie $strIdCategory.
     *
     * @param string $strIdCategory L'id de la catégorie parente.
     * @param string $strLang       La langue dans laquelle on veut récupérer les intitulés des sous-catégories.
     *
     * @return array
     *
     * @throws Exception Si l'exécution de la requête SQL retourne une erreur.
     */
    private function _getAllSubCategoryAndSeparatorInCategory($strIdCategory, $strLang)
    {
        // Récupération de la liste des sous-catégories correctement ordonancée et groupée.
        $sqlGetAllSubCategoryGroupedPattern = '
                SELECT
                    SousCat.ID AS idSubCategory,
                    SousCat.SubCat%1$s AS titlePlural,
                    SousCat.SubCat%1$sSing AS titleSingular


                FROM SousCat
                    INNER JOIN LienCatSousCat ON SousCat.ID = LienCatSousCat.RefSousCat

                WHERE
                    SousCat.Visibilite = 7
                    AND LienCatSousCat.RefCat = "%2$s"

                ORDER BY LienCatSousCat.Ordre ASC;
            ';

        $sqlGetAllSubCategoryGrouped = sprintf($sqlGetAllSubCategoryGroupedPattern,
                                               ucfirst(strtolower($strLang)),
                                                                  $strIdCategory);

        $resultHandler = mysql_load_balanced_query($sqlGetAllSubCategoryGrouped);

        if ($resultHandler === FALSE) {
            throw new Exception(mysql_error());
        }

        $arrSubCategoryInCategory = array();
        while (FALSE !== $row = mysql_fetch_array($resultHandler, MYSQL_ASSOC)) {
            $arrSubCategoryInCategory[] = $row;
        }

        return $arrSubCategoryInCategory;
    }

    /**
     * Retourne les sous-catégories appartenant au même groupe que la sous-catégorie demandé.
     *
     * @param integer $intIdSubCategory L'id de la sous-catégorie pour laquelle on veux récupérer les sous-catégories voisines.
     * @param string  $strIdCategory    L'id de la catégori parente à la sous-catégorie recherché.
     * @param string  $strLang          La langue dans laquelle on veut récupérer les intitulés des sous-catégories.
     *
     * @return array Tableau des sous-catégories voisine indexé par les id des sous-catégories.
     */
    private function _getSubCategoryIdListInSameGroup($intIdSubCategory, $strIdCategory, $strLang)
    {
        // Récupération des sous-catégories appartenant à la même catégorie.
        try {
            $arrSubCategoryInMainCategory = $this->_getAllSubCategoryAndSeparatorInCategory($strIdCategory,
                                                                                            $strLang);
        } catch (Exception $e) {
            return array();
        }

        // Pour déterminer la liste des sous-catégories appartenant au même
        // groupe, il faut détecter la position des séparateurs qui entourent la
        // sous-catégorie recherché.
        //
        // Rappel de la forme de la liste des sous-catégories :
        //      - sous cat 1
        //      - sous cat 2
        //      - -----
        //      - sous cat 3
        //      - sous cat 4
        //      - sous cat 5
        //      - sous cat 6
        //      - ----------
        //      - sous cat 7
        $boolThisIsCurrentGroup = FALSE;
        $intGroupStartOffset = NULL;
        $intGroupEndOffset = NULL;
        foreach ($arrSubCategoryInMainCategory as $intOffset => $arrSubCategory) {
            if (FALSE === $boolThisIsCurrentGroup
                    && $arrSubCategory['idSubCategory'] == $intIdSubCategory) {
                $boolThisIsCurrentGroup = TRUE;
            } else if (preg_match('/\-{2,}/', $arrSubCategory['titleSingular'])) {
                if (FALSE === $boolThisIsCurrentGroup) {
                    $intGroupStartOffset = $intOffset + 1;
                } else {
                    $intGroupEndOffset = $intOffset - 1;
                    break;
                }
            }
        }

        if (NULL === $intGroupEndOffset) {
            $intGroupEndOffset = count($arrSubCategoryInMainCategory) - 1;
        }

        $arrRelatedSubCategoryTemp = array_slice($arrSubCategoryInMainCategory,
                                                 $intGroupStartOffset,
                                                 ($intGroupEndOffset - $intGroupStartOffset) + 1);
        $arrRelatedSubCategory = array();
        foreach ($arrRelatedSubCategoryTemp as $arrSubCategory) {
            if ($intIdSubCategory != $arrSubCategory['idSubCategory'])
                    $arrRelatedSubCategory[] = $arrSubCategory['idSubCategory'];
        }

        return $arrRelatedSubCategory;
    }

}

// Patch pour gérer simplement le nombre de produits dans le tableau de résultat.
// Fait le 28/06/2013 par Loic (j'assume ! enfin presque...) après validation. NE JAMAIS REPRODUIRE !

class ConfigProductSearchList{
    private static $_nbMaxProductPerPage = 20;

    public static function initialize(){
        if( TRUE === array_key_exists('nbMaxProductPerPage', $_COOKIE)){
            self::$_nbMaxProductPerPage = $_COOKIE['nbMaxProductPerPage'];
        }

        setcookie('nbMaxProductPerPage', self::$_nbMaxProductPerPage, time()+3600, '/');
    }

    public static function getNbMaxProductPerPage(){
        return self::$_nbMaxProductPerPage;
    }

}

ConfigProductSearchList::initialize();
// fin du patch.
?>
