<?php
require_once(Application::getPathBeginning() . '/scripts/Element/ElementUnit/AbstractElementUnit.class.php');

class ElementKwRefSociete extends AbstractElementUnit
{

    /**
     * ID du kwref.
     *
     * @var integer
     */
    protected $_kwRefId;

    /**
     * ID du kwref
     * @var int
     */
    private $_labelSocieteRefId;

    /**
     * Label de Societe
     *
     * @var string
     */
    private $_labelSocieteRef;

    /**
     *
     * @var string
     */
    private $_url;

    /**
     * Singulier du mot-clé dans la langue de la présentation
     * @var string
     */
    private $_kwRefSg;

    /**
     * Pluriel du mot-clé dans la langue de la présentation
     * @var string
     */
    private $_kwRefPl;

    /**
     * ID de la Cat provenant de KWRef.CatGenerique
     * @var string
     */
    protected $_categoryId;

    /**
     * ID de la SousCat provenant de KWRef.SousCatGenerique
     * @var int
     */
    protected $_subCategoryId;

    /**
     * @param int $kwRefId
     * @param int $labelSocieteRefId
     * @param string $language
     */
    public function __construct($kwRefId, $labelSocieteRefId, $language)
    {
        $this->_kwRefId = (integer) $kwRefId;
        $this->_labelSocieteRefId = (integer) $labelSocieteRefId;
        $this->_language = $language;
        $this->ID = $this->_kwRefId;

        parent::__construct();
    }

    public function checkDataIntegrity()
    {
        return ($this->getKwRefSing() != ''
                && $this->getKwRefPl() != ''
                && $this->getLabelSocieteRef() != ''
                && parent::checkDataIntegrity());
    }

    public function InitElementFromBDD()
    {
        $this->_isOnline = FALSE;
        $valide = true;

        $queryTpl = 'SELECT KWRefId, LabelSocieteRefId
            FROM %s.KWRefSociete
            WHERE
                LabelSocieteRefId = %d
                AND KWRefId = %d
                AND active = 1';
        $query = sprintf($queryTpl, Application::getSiteId(),
                         (integer) $this->_labelSocieteRefId,
                         (integer) $this->_kwRefId);
        $resource = mysql_load_balanced_query($query);
        $valide = $valide && $resource;

        // Si le couple KWRef / Soc est elligible (table KWRefSociete), on initialise l'objet.
        if (is_resource($resource) && mysql_num_rows($resource) > 0) {
            $this->_isOnline = TRUE;
            $queryTpl = 'SELECT Label
                FROM %s.LabelSocieteRef
                WHERE ID = %d';
            $query = sprintf($queryTpl, Application::getSiteId(),
                             (integer) $this->_labelSocieteRefId);
            $resource = mysql_load_balanced_query($query);
            $valide = $valide && $resource;

            if (is_resource($resource) && mysql_num_rows($resource) > 0) {
                $valide = $valide && $resource;
                if ($row = mysql_fetch_array($resource)) {
                    $this->_isElementExistsInDB = true;
                    $this->_labelSocieteRef = $row['Label'];
                }
            }

            // On charge les infos du KWRef.
            $query = '
				SELECT
					REPLACE(KWRef.' . $this->_language . 'Sing, "§", "") AS KwRefSg,
					REPLACE(KWRef.' . $this->_language . 'Pl,   "§", "") AS KwRefPl,
		        	KWRef.CatGenerique 								 AS CategoryId,
					KWRef.SousCatGenerique 							 AS SubCategoryId
		        FROM
					KWRef
		        WHERE
					KWRef.ID = "' . $this->_kwRefId . '"
			';
            $resource = mysql_load_balanced_query($query);

            if (is_resource($resource)) {
                if ($row = mysql_fetch_assoc($resource)) {
                    $this->_kwRefSg = $row['KwRefSg'];
                    $this->_kwRefPl = $row['KwRefPl'];
                    $this->_categoryId = $row['CategoryId'];
                    $this->_subCategoryId = $row['SubCategoryId'];
                }
            }
        }
    }

    /**
     * @return integer
     */
    public function getLabelSocieteRefId()
    {
        return $this->_labelSocieteRefId;
    }

    /**
     * @return string
     */
    public function getLabelSocieteRef()
    {
        return $this->_labelSocieteRef;
    }

    /**
     * @return int
     */
    public function getKwRefId()
    {
        return $this->_kwRefId;
    }

    public function getKwRefSing()
    {
        $return = $this->_kwRefSg;
        if ($this->_isEmptyWord($return)) {
            $return = $this->_kwRefPl;
        }
        return $return;
    }

    public function getKwRefPl()
    {
        $return = $this->_kwRefPl;
        if ($this->_isEmptyWord($return)) {
            $return = $this->_kwRefSg;
        }
        return $return;
    }

    /**
     * Génère l'url d'accès à la page kwref société assoicé.
     *
     * @param boolean $force Force la génération de l'url.
     *
     * @return string
     */
    public function getUrl($force = false)
    {
        if (null === $this->_url
                || true === $force) {
            $this->BuildUrl();
        }

        return $this->_url;
    }

    /**
     * Renvoie le label d'un couple KWRef / Soc. Ce label est inversé pour l'anglais seulement.
     */
    public function getLabelKWRefSoc()
    {
        if ('En' === $this->_language) {
            $label = $this->getLabelSocieteRef() . ' ' . $this->getKwRefSing();
        } else {
            $label = $this->getKwRefSing() . ' ' . $this->getLabelSocieteRef();
        }
        return $label;
    }

    /**
     * Renvoie le label d'un couple KWRef / Soc au pluriel. Ce label est inversé pour l'anglais seulement.
     */
    public function getLabelKWRefSocPl()
    {
        if ('En' === $this->_language) {
            $label = $this->getLabelSocieteRef() . ' ' . $this->getKwRefPl();
        } else {
            $label = $this->getKwRefPl() . ' ' . $this->getLabelSocieteRef();
        }
        return $label;
    }

    public function BuildUrl()
    {
        if (!empty($this->_kwRefId) && !empty($this->_labelSocieteRefId) && TRUE === $this->_isOnline) {
            $args = array();
            $args['MotCleKWRefID'] = $this->getKwRefId();
            $args['LabelSocieteRefId'] = $this->getLabelSocieteRefId();
            $args['MotCle'] = traitement_url(traitement_motcle($this->getLabelKWRefSoc(),
                                                               $this->_language,
                                                               true, true, true,
                                                               true,
                                                               array('-', '')));
            $this->_url = Application::getCurrentUrlTool()->getFullUrl('recherche_kwrefsoc',
                                                                       $args,
                                                                       $this->_language);

            if (!empty($this->_categoryId) && !empty($this->_subCategoryId)) {
                if ($this->_categoryId == Application::getEmptyCatId()) {
                    $this->_url = '/';
                }
            }
        }

        return $this->_url;
    }

    /**
     *
     * Renvoit tous les ElementKwRefSociete liés à un KWRef.
     *
     * @param integer $kwRefId
     *
     * @return array Tableau d'ids ElementKwRefSociete liés au KWRef en param.
     */
    public static function getKWRefSocByKWRefId($kwRefId, $l)
    {
        $arrKWRefSocIds = array();

        $queryTpl = 'SELECT KWRefId, LabelSocieteRefId
		        FROM  %s.KWRefSociete
		        WHERE KWRefId = %d';
        $query = sprintf($queryTpl, Application::getSiteId(), (integer) $kwRefId);
        $resource = mysql_load_balanced_query($query);
        if (is_resource($resource) && mysql_num_rows($resource) > 0) {
            while ($row = mysql_fetch_assoc($resource)) {
                if (!empty($row['KWRefId']) && !empty($row['LabelSocieteRefId'])) {
                    $param = array((integer) $row['KWRefId'], (integer) $row['LabelSocieteRefId'], $l);
                    $arrKWRefSocIds[] = Application::createObject('ElementKwRefSociete',
                                                                  $param);
                }
            }
        }
        return $arrKWRefSocIds;
    }

    /**
     *
     * Renvoit tous les ElementKwRefSociete liés au label d'une Société donnée.
     *
     * @param integer $companyId
     *
     * @return array Tableau d'ids ElementKwRefSociete liés à la société en param.
     */
    public static function getKWRefSocByCompanyId($companyId, $l)
    {
        $arrKWRefSoc = array();

        $queryTpl = 'SELECT KWRS.KWRefId, KWRS.LabelSocieteRefId
		        FROM %1$s.Societe AS S
		        INNER JOIN %1$s.KWRefSociete AS KWRS ON KWRS.LabelSocieteRefId = S.LabelSocieteRefId
		        WHERE S.ID = %2$d';
        $query = sprintf($queryTpl, Application::getSiteId(),
                         (integer) $companyId);
        $resource = mysql_load_balanced_query($query);
        if (is_resource($resource) && mysql_num_rows($resource) > 0) {
            while ($row = mysql_fetch_assoc($resource)) {
                if (!empty($row['KWRefId']) && !empty($row['LabelSocieteRefId'])) {
                    $param = array((integer) $row['KWRefId'], (integer) $row['LabelSocieteRefId'], $l);
                    $arrKWRefSoc[] = Application::createObject('ElementKwRefSociete',
                                                               $param);
                }
            }
        }
        return $arrKWRefSoc;
    }

    public static function getLabelSocieteRefIdByLabel($labelSoc)
    {
        // On souhaite rechercher ce Label sans prendre en compte la casse ni les accents.
        $label = strtr($labelSoc, 'ÚÛÜÝàáâãäæçèéêëîïñòóôõöøùúûüÿ',
                       '_____________________________');
        $queryTpl = 'SELECT ID, Label
    		        FROM %s.LabelSocieteRef
    		        WHERE Label LIKE \'%s\'';
        $query = sprintf($queryTpl, Application::getSiteId(), $label);
        $resource = mysql_load_balanced_query($query);
        if (is_resource($resource) && mysql_num_rows($resource) > 0) {
            while ($row = mysql_fetch_assoc($resource)) {
                if (LibString::removeAccents(mb_strtolower($row['Label'], PROJECT_CHARSET)) === LibString::removeAccents(mb_strtolower($labelSoc, PROJECT_CHARSET))) {
                    return $row['ID'];
                }
            }
        }
        return FALSE;
    }

    protected function getPlural()
    {
        return $this->getLabelKWRefSoc();
    }

    protected function getSingular()
    {
        return $this->getLabelKWRefSocPl();
    }

}

?>
