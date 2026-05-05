<?php

include_once(Application::getPathBeginning() . '/scripts/UrlTgOngletPdf.class.php');

/**
 * Manage URL with key :
 * 		pageCatalog
 * 		pageCatalogAdobePdf
 * 		pdfCatalogSearch
 */
class UrlTgPdf extends UrlTgOngletPdf
{

    /**
     * @return string
     */
    public function getFilePathEnd()
    {
        $script = 'PageCatalogViewer.class.php';
        return $script;
    }

    /**
     * @return array
     */
    public function getArgs()
    {
        // Cette fonction ne doit plus être appelée.
        return false;
    }

    /**
     * @return array
     */
    public function getArgs4log()
    {
        return array(
            'cle_Societe_ID' => $this->args['s'],
            'cle_TabRecherche_Texte' => (isset($this->args['MotClePDF']) ? $this->args['MotClePDF'] : $this->args['NomProduit']),
            'cle_PDF_ID' => $this->args['IDProduit']
        );
    }

    /**
     * @see UrlTgOngletPdf::get() => inherited to add the IDProductManagement
     */
    public function get($key, $args = array(), $l = '')
    {
        $url = false;
        $args = $this->_applyPatchOnArgs($args);

        if (empty($l)) {
            $l = Application::getLanguage();
        }

        if (isset($args['IDProduit'])) {
            require_once(Application::getPathBeginning() . '/scripts/Element/ElementUnit/' . $this->_getElementUnitClassName() . '.class.php');
            $elementUnit = Application::createObject($this->_getElementUnitClassName(), array($args['IDProduit'], $l));

            if ($elementUnit->getCompanyId()) {
                $args['s'] = $elementUnit->getCompanyId();
            }

            if (!isset($args['NomProduit'])) {
                $args['NomProduit'] = $this->_getElementUnitTitleInCount($elementUnit, $key);
            }

            if (!isset($args['language'])) {
                $args['language'] = $elementUnit->getLanguage();
            }
        }

        if (!isset($args['NomSociete']) && isset($args['s'])) {
            $elementCompany = Application::createObject('ElementCompany', array($args['s'], $l));
            $args['NomSociete'] = $elementCompany->getCompanyName();
        }

        $url = $this->_buildUrl($key, $args, $l);
        return $url;
    }

    /**
     * @param string $key
     * @param array $args
     * @param string $l
     * @return string
     */
    protected function _buildUrl($key, $args, $l)
    {
        if(!isset($args['NomProduit'])) {
            return "";
        }

        if ("pageCatalog" == $key) {
            $args["bypass"] = true;
        }

        if (mb_strtolower($args['language'], PROJECT_CHARSET) == 'en' && mb_strtolower(Application::getLanguage(), PROJECT_CHARSET) != 'en') {
            $prefix = '/pdf-en/';
        } else {
            $prefix = '/pdf/';
        }

        $url = $this->_transform($prefix . traitement_url(traitement_motcle($args['NomSociete'], $l)) . '/' . traitement_url(traitement_motcle($args['NomProduit'], $args['language'])) . '/' . $args['s'] . '-' . $args['IDProduit'] . '.html', $args);
        return $url;
    }

    /**
     * @param int $httpStatus [optional]
     * @param string $redirectionUrl [optional]
     * @return array
     */
    protected function _check($httpStatus = false, $redirectionUrl = '')
    {
        if ($this->key == 'pdfCatalogSearch' || $this->key == 'pdfCatalogSearchKWRef') {
            $this->_checkCompanyOnly = true;
            $this->_checkCompanyName = false;
        }
        if (TRUE === array_key_exists('page', $this->args) && intval($this->getNbElem()) < intval($this->args["page"])) {
            $args = $this->args;
            unset($args["page"]);
            $redirectionUrl = $this->_buildUrl($this->key, $args, Application::getLanguage());
            $httpStatus = 410;
        }
        return parent::_check($httpStatus, $redirectionUrl);
    }

    /**
     * get max pages allowed
     * @return int
     */
    public function getNbElem($ar_args = array())
    {
        if (empty($ar_args)) {
            $ar_args = $this->args;
        }
        require_once (Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementCatalog.class.php');
        $elementObj = Application::createObject('ElementCatalog', array($ar_args['IDProduit'], Application::getLanguage()));
        if ("Deleted" === $elementObj->getPdfStatus()) {
            require_once(Application::getPathBeginning() . '/scripts/HTTPStatus.fun.php');
            $args = $this->args;
            unset($args["page"]);
            $redirectionUrl = 'https://' . make_url_site(Application::getLanguage(), 'pdf') .
                    '/pdf/' . str_replace(' ', '-', mb_strtolower($elementObj->getCompanyName(), PROJECT_CHARSET)) .
                    '-' . $elementObj->getCompanyId() . ".html";
            $httpStatus = 410;
            HTTPStatus($httpStatus, $redirectionUrl);
        }
        return $elementObj->getPages();
    }

}

?>
