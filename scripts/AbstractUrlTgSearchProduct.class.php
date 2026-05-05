<?php
require_once(__DIR__ . "/traitement_global/Application.class.php");
include_once(Application::getPathBeginning() . '/scripts/UrlTg.class.php');
include_once(Application::getPathBeginning() . '/restricted/lib/LibSearch.class.php');

require_once(Application::getPathBeginning() . '/scripts/Element/ElementList/ElementListResultSet/ElementListResultSetProduct/ElementListResultSetProductFromVeNg.class.php');
require_once(Application::getPathBeginning() . '/scripts/Page/Search/Product/AbstractPageSearchProduct.class.php');

abstract class AbstractUrlTgSearchProduct extends UrlTg
{

    /**
     * @return array
     */
    public function getArgs4log()
    {
        return array('cle_TabRecherche_Texte' => $this->args['MotCle']);
    }

    /**
     * @return string
     */
    public function getContext()
    {
        return traitement_motcle($this->args['MotCle'],
                                 Application::getLanguage());
    }

    /**
     * @see /scripts/Url#getSection()
     * @return string
     */
    public function getSection()
    {
        return 'PRODUCTS';
    }

    /**
     * @see /scripts/Url#getRenderFilename()
     * @return string
     */
    public function getRenderFilename()
    {
        $default = 'thumbnail';
        if (!Application::isSetCookieVariable('mode') and Application::getSiteId() == 'di') {
            $default = 'tile';
        }
        return $this->key . '_' . Application::getCookieValue('mode', $default);
    }

    /**
     * @param array &$args
     * @return array
     */
    public function traiteArgs(&$args)
    {
        $args['MotCle'] = str_replace('-', ' ', $args['MotCle']);
        return parent::traiteArgs($args);
    }

    /**
     * @param int $httpStatus [optional]
     * @param string $redirectionUrl [optional]
     * @return array
     */
    protected function _check($httpStatus = false, $redirectionUrl = '')
    {
        require_once(Application::getPathBeginning() . '/restricted/lib/LibUrlChecker.class.php');

        // KWRefs à rediriger en 410.
        if ($this->key == 'recherche_kwref') {
            if (Application::getSiteId() == 'ae') {
                $arrIdKWRefAe = array(136, 137, 336, 461, 473, 474, 629, 949, 1116, 1202, 1340, 1403, 1496, 1578, 1711, 1880, 2082, 2087, 2364, 2562, 2687, 2852, 3191, 3244, 3581, 3725, 3770, 3838, 3885, 4081, 4526, 4899, 5098, 5378, 5858, 6364, 6384, 6553, 7633);
                if (in_array($this->args['MotCleKWRefID'], $arrIdKWRefAe)) {
                    // Rediriger en 410 vers la home.
                    HTTPStatus(410,
                               'http://www.archiexpo.' . Application::getDomainByLanguage(true));
                }
            } elseif (Application::getSiteId() == 'ne') {
                $arrIdKWRefNe = array(389, 396, 851, 854, 867, 868, 877, 977, 1715, 1716, 1838, 2506, 2629, 2636, 2767, 11726, 16830, 17550, 18688, 19256, 19500, 19684, 19981, 20394, 20396, 21770, 21804, 22038, 22576, 22620);
                if (in_array($this->args['MotCleKWRefID'], $arrIdKWRefNe)) {
                    // Rediriger en 410 vers la home.
                    HTTPStatus(410,
                               'http://www.nauticexpo.' . Application::getDomainByLanguage(true));
                }
            }
        }


        if ($this->key == 'recherche_kwref'
                && FALSE === empty($this->args['MotCleKWRefID'])) {
            // Vérification du statut kwref générique.
            $sql = '
                SELECT
                    ID, CatGenerique,  SousCatGenerique
                FROM KWRef
                WHERE KWRef.ID = "%s"
                LIMIT 1;
            ';
            $resultSousCatExist = mysql_load_balanced_query(sprintf($sql,
                                                                      (int) $this->args['MotCleKWRefID']));

            $resultSousCatExist = mysql_fetch_assoc($resultSousCatExist);

            // On est sur un kwref générique, on redirige vers la catégorie correspondante.
            if (FALSE === empty($resultSousCatExist['CatGenerique']) && 0 == $resultSousCatExist['SousCatGenerique']) {
                $arrUrlArgs = array(
                    'Cat' => $resultSousCatExist['CatGenerique'],
                );

                $redirectionUrl = Application::getCurrentUrlTool()->getFullUrl('souscat',
                                                                               $arrUrlArgs);

                return parent::_check(301, $redirectionUrl);
            }
            // On est sur un kwref générique, on redirige vers la sous-catégorie correspondante.
            else if (FALSE === empty($resultSousCatExist['CatGenerique']) && 0 != $resultSousCatExist['SousCatGenerique']) {
                $arrUrlArgs = array(
                    'CatID' => $resultSousCatExist['CatGenerique'],
                    'Cat' => $resultSousCatExist['SousCatGenerique'],
                );

                $redirectionUrl = Application::getCurrentUrlTool()->getFullUrl('recherche_cat',
                                                                               $arrUrlArgs);

                return parent::_check(301, $redirectionUrl);
            }
        }


        // La clé "rechercheFiltre_kwref" n'est plus utilisé (elle servait à filrer une page kwref par sous-catégorie).
        // On redirige vers une url kwref sans le filtre.
        if ($this->key == 'rechercheFiltre_kwref') {
            $arrUrlArgs = array(
                'MotCleKWRefID' => $this->args['MotCleKWRefID'],
                'MotCle' => $this->args['MotCle'],
            );

            $redirectionUrl = Application::getCurrentUrlTool()->getFullUrl('recherche_kwref',
                                                                           $arrUrlArgs);

            HTTPStatus(301, $redirectionUrl);
        }

        // La clé "rechercheFiltre" n'est plus utilisé (elle servait à filrer une page /tab par sous-catégorie).
        // On redirige vers une url /tab sans le filtre.
        if ($this->key == 'rechercheFiltre') {
            $arrUrlArgs = array(
                'MotCle' => $this->args['MotCle'],
            );

            $redirectionUrl = Application::getCurrentUrlTool()->getFullUrl('recherche',
                                                                           $arrUrlArgs);

            HTTPStatus(301, $redirectionUrl);
        }

        //KwRef search case
        if ($this->key == 'recherche_kwref') {
            //Check KwRef ID (MotCleKWRefID)
            require_once(Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementKwRef.class.php');
            $elementKwRef = Application::createObject('ElementKwRef',
                                                      array($this->args['MotCleKWRefID'], Application::getLanguage()));
            $kwRefIsOk = LibUrlChecker::checkKwRef($elementKwRef, $this->args,
                                                   $this->err_msg);
            if ($kwRefIsOk) {
                $kwRefNameIsOk = LibUrlChecker::checkKwRefName($elementKwRef,
                                                               $this->args,
                                                               $this->err_msg);
                if ($kwRefNameIsOk) {
                    $httpStatus = false;
                    $redirectionUrl = '';
                } else {
                    $httpStatus = 301;
                    $this->args['MotCle'] = traitement_motcle(str_replace('-',
                                                                          ' ',
                                                                          $elementKwRef->getKwRefSing()),
                                                                          Application::getLanguage(),
                                                                          true,
                                                                          false,
                                                                          true,
                                                                          false);
                    $redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($this->key,
                                                                                   $this->args);
                }
            } else {
                require_once(Application::getPathBeginning() . '/scripts/Element/ElementList/ElementListSearch/ElementListSearchProduct/ElementListSearchIndexProduct.class.php');
                $elementSearchIndex = Application::createObject('ElementListSearchIndexProduct',
                                                                array($this->args['MotCle'], Application::getLanguage()));
                $searchIsKwRef = LibUrlChecker::checkSearchProductIsKwRef($elementSearchIndex,
                                                                          $this->args,
                                                                          $this->err_msg);
                if ($searchIsKwRef) {
                    $httpStatus = 301;
                    $this->args['MotCleKWRefID'] = $elementSearchIndex->getKwRefId();
                    $redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($this->key,
                                                                                   $this->args);
                } else {
                    $httpStatus = 410;
                    unset($this->args['MotCleKWRefID']);
                    if ($this->key == 'rechercheFiltre_kwref') {
                        $newKey = 'rechercheFiltre';
                    } else {
                        $newKey = 'recherche';
                    }
                    $redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($newKey,
                                                                                   $this->args);
                }
            }
        }
        //Standard search case (Video search is not affected)
        elseif ($this->key == 'recherche') {
            //Check search (MotCle)
            require_once(Application::getPathBeginning() . '/scripts/Element/ElementList/ElementListSearch/ElementListSearchProduct/ElementListSearchIndexProduct.class.php');
            $elementSearchIndex = Application::createObject('ElementListSearchIndexProduct',
                                                            array($this->args['MotCle'], Application::getLanguage()));
            $searchIsKwRef = LibUrlChecker::checkSearchProductIsKwRef($elementSearchIndex,
                                                                      $this->args,
                                                                      $this->err_msg);
            if ($searchIsKwRef) {
                $httpStatus = 301;
                $redirectionUrl = $elementSearchIndex->getUrlResult();
            }
        }

        /* For the empty subcat filtered result returns */
        if ($this->key == 'rechercheFiltre' || $this->key == 'rechercheFiltre_prodvideo') {
            if (!$httpStatus && empty($redirectionUrl)) {
                $resultSetExists = LibUrlChecker::checkElementListResultSetExists($this->_getElementList(),
                                                                                  $this->args,
                                                                                  $this->err_msg);
                if ($resultSetExists) {
                    $httpStatus = false;
                    $redirectionUrl = '';
                } else {
                    $httpStatus = 301;
                    $urlKey = str_replace('Filtre', '', $this->key);
                    unset($this->args['FiltreSousCat']);
                    $redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($urlKey,
                                                                                   $this->args);
                }
            }
        }

        return parent::_check($httpStatus, $redirectionUrl);
    }

    /**
     * @return instance of class ElementListxxx
     */
    abstract protected function _getElementList();

    /**
     * @return instance of class ViewListxxx
     * @param $elementListResultSetGroupedByCompany instance of class ElementListxxx
     */
    abstract protected function _getViewList($elementListResultSetGroupedByCompany);

    /**
     * get number of displayable pages
     *
     * @deprecated since version Refonte defparam.
     *
     * @return int
     */
    public function getNbElem(array $args = array())
    {
        throw new Exception('Clé d\'url non pris en compte dans le comptage des éléments lors de la construction des urls : "' . $this->key . '".');
    }

}

?>
