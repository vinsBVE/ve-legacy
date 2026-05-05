<?php
require_once VE_COMMONS_CONFIG_PATH . 'enums/ContentNumberTypeEnum.class.php';
include_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/AbstractElementUnit.class.php';
include_once Application::getPathBeginning() . '/scripts/Validator/Validator.class.php';
include_once Application::getPathBeginning() . '/restricted/lib/LibProduct.class.php';

class ElementProduct extends AbstractElementUnit {

    protected $_id;
    protected $_companyId;
    protected $_model;
    protected $_newDate;
    protected $_dateCrea;
    protected $_companyName;
    protected $_length;
    protected $_subCatId;
    protected $_catId;
	protected $_linkMoreInformationProduct = FALSE;
	protected $_keyword;
	protected $_originalKeyword;
	protected $_keywordSing;
	protected $_originalKeywordSing;
	protected $_description;
	protected $_translation;
	protected $_descriptionEn;
	protected $_idKWRef;
	protected $_idVideo;
    protected $_extVideo;
	protected $_dureeVideo;
	protected $_languageVideo;
	protected $_dateCreaVideo;

	/**
	 * Hauteur de la vidéo VO.
	 *
	 * @var integer
	 */
	protected $_videoHeightVO;

	/**
	 * @var bool
	 */
	protected $_isOnline;

    /**
     * Définis si tous les éléments parents associés au du produit sont visible par un visiteur (societe, kw, sous-cat, cat).
     *
     * @var boolean
     */
    private $_isParentElementAreVisibleOnline = FALSE;

	/**
     * Constructeur.
     *
	 * @param integer $productId                 ID produit.
	 * @param string  $language                  Langue du produit.
	 */
	public function __construct($productId, $language) {
            $this->_id			= $productId;
            $this->_language	= $language;
            $this->ID 			= $productId;

            parent::__construct();
	}

	protected function _checkArgumentsIntegrity() {
		return (parent::_checkArgumentsIntegrity() && Validator::isValidID($this->_id));
	}

	/**
	 * Function to initialize the element represented by the class and get data from the database
	 * A reimplementation from AbstractClass
	 */
	public function InitElementFromBDD() {
		$valide = TRUE;
        //on recupere les infos dans la table Produit en faisant remonter de préférence une catégorie non verrouillée (ORDER BY Verrouille ASC)
        $sql = "SELECT
                    Sct.Web                                  as _companyWebsite,
                    Pdt.Marque                               as _model,
                    Pdt.NewProduct                           as _newDate,
                    Pdt.DateCrea                             as _dateCrea,
                    (Pdt.Longueur/100)                       as _length,
                    LCC.RefCat                               as _catId,
                    LCC.RefSousCat                           as _subCatId,
                    Sct.Nom                                  as _companyName,
                    Pdt.RefSociete                           as _companyId,
                    Pdt.IDPLien" . $this->_language . "      as _IDPLien,
                    Pdt.IDPLienEn                            as _IDPLienEn,
                    DLt_p.content                            as _keyword,
                    DLt_s.content                            as _keywordSing,
                    Pdt.IDPTexte" . $this->_language . "     as _description,
                    Pdt.IDPTexteEn                           as _descriptionEn,
                    Pdt.IDPTradTexte" . $this->_language . " as _translation,
                    IF (Pdt.VisibleEnLigne != '0', 1, 0)     as _isOnline,
                    (   Sct.StatutCom > 0
                        AND SCt.Visibilite IN (3,7)
                        AND Cat.Verrouille = '0'
                        AND Cat.Visibilite IN (3,7)
                    ) AS ParentElementVisible
                FROM
                    Produit Pdt
                    INNER JOIN Societe Sct           ON Sct.ID = Pdt.RefSociete
                    INNER JOIN Scenario Sno          ON Sno.id = Pdt.scenarioId
                    INNER JOIN DefinitionLight DLt_s ON Sno.id = DLt_s.scenarioId AND DLt_s.language = '" . $this->_language . "' AND DLt_s.numberType = '" . ContentNumberTypeEnum::SINGULAR . "'
                    INNER JOIN DefinitionLight DLt_p ON Sno.id = DLt_p.scenarioId AND DLt_p.language = '" . $this->_language . "' AND DLt_p.numberType = '" . ContentNumberTypeEnum::PLURAL . "'
                    LEFT JOIN ScenarioSubCat SSC     ON SSC.scenarioId = Sno.id
                    LEFT JOIN LienCatSousCat LCC     ON LCC.RefSousCat = SSC.subCatId
                    LEFT JOIN SousCat SCt            ON SCt.ID = SSC.subCatId
                    LEFT JOIN Cat                    ON Cat.ID = LCC.RefCat
                WHERE
                    Pdt.ID = '" . $this->ID . "'
                ORDER BY
                    Cat.Verrouille ASC;";

		$res = mysql_load_balanced_query($sql);
		if (is_resource($res)) {
			$lig = mysql_fetch_assoc($res);
			if (FALSE !== $lig) {
				$this->_isElementExistsInDB = TRUE;
				$this->_companyId           = $lig['_companyId'];
				$this->_model               = $lig['_model'];
				$this->_newDate             = $lig['_newDate'];
				$this->_dateCrea            = $lig['_dateCrea'];
				$this->_companyName         = $lig['_companyName'];
				$this->_length              = $lig['_length'];
				$this->_subCatId            = $lig['_subCatId'];
				$this->_catId               = $lig['_catId'];
				$this->_linkMoreInformationProduct = $this->_processLinkMoreInformationProduct($lig['_IDPLien'], $lig['_IDPLienEn'], $lig['_companyWebsite']);
				// Correction incident 2344 problème de redirection 404 sur liens sans http
				if (!empty($this->_linkMoreInformationProduct) && !preg_match('/^http[s]?:\/\/.*/', $this->_linkMoreInformationProduct)) {
					$this->_linkMoreInformationProduct = "http://".$this->_linkMoreInformationProduct;
				}
				$this->_keyword             = $this->_isEmptyWord($lig['_keyword']) ? $lig['_keywordSing'] : $lig['_keyword'];
				$this->_originalKeyword     = str_replace(array("\r\n", "\r", "\n"), "", $lig['_keyword']);
				$this->_keywordSing         = $this->_isEmptyWord($lig['_keywordSing']) ? $lig['_keyword'] : $lig['_keywordSing'];
				$this->_originalKeywordSing = str_replace(array("\r\n", "\r", "\n"), "", $lig['_keywordSing']);
				$this->_description         = str_replace(array("\r\n", "\r", "\n"), '<br>', $lig['_description']);
				$this->_translation         = str_replace(array("\r\n", "\r", "\n"), '<br>', $lig['_translation']);
				$this->_descriptionEn       = str_replace(array("\r\n", "\r", "\n"), '<br>', $lig['_descriptionEn']);
				$this->_isOnline            = $lig['_isOnline'];

                $this->_isParentElementAreVisibleOnline = (boolean) $lig['ParentElementVisible'];

				if (isset($this->_language) && !empty($this->_language)) {
					$this->_idVideo = FALSE;
					$sql = "SELECT
                                id,
                                idProduit,
                                langue,
                                dureeVO,
                                dateCrea,
                                extVR,
                                heightVO
                            FROM
                                videoProduit
                            WHERE
                                idProduit = '" . $this->ID . "'
                                AND  typeVideo = 'produit'
                                AND langue = '" . $this->_language . "'
                                AND statut = '1';";

					$res = mysql_load_balanced_query($sql);
					$valide = $valide && $res;

					if ($res && mysql_num_rows($res)>0) {
                        $lig = mysql_fetch_assoc($res);
                        $this->_idVideo = $lig['id'];
                        $this->_extVideo = $lig['extVR'];
                        $this->_dureeVideo = $lig['dureeVO'];
                        $this->_languageVideo = $this->_language;
                        $this->_dateCreaVideo = $lig['dateCrea'];
                        $this->_videoHeightVO = $lig['heightVO'];
					} elseif ('En' !== $this->_language) {
						$sql = "SELECT
                                    id,
                                    idProduit,
                                    langue,
                                    dureeVO,
                                    dateCrea,
                                    extVR,
                                    heightVO
								FROM
                                    videoProduit
								WHERE
                                    idProduit = '" . $this->ID . "'
                                    AND  typeVideo = 'produit'
                                    AND  langue = 'En'
                                    AND  statut = '1'";

						$res = mysql_load_balanced_query($sql);
						if ($res && mysql_num_rows($res) > 0) {
							$lig = mysql_fetch_assoc($res);
							$this->_idVideo         = $lig['id'];
                            $this->_extVideo        = $lig['extVR'];
							$this->_dureeVideo      = $lig['dureeVO'];
							$this->_languageVideo   = 'En';
							$this->_dateCreaVideo   = $lig['dateCrea'];
							$this->_videoHeightVO   = $lig['heightVO'];
						}
					}
				}
			}
		}
		$this->ResValide = $valide;
	}

	/**
	 * @return bool
	 */
	public function askedKeywordLanguageIsAvailable() {
		return self::keywordIsSignificant($this->_keyword);
	}

	/**
	 * @param string $kw
	 * @return bool
	 */
	private static function keywordIsSignificant($kw) {
		$kw = str_replace(array("\r\n", "\r", "\n"), "", $kw);
		return (!empty($kw) && trim($kw)!='-');
	}

	/**
	 * @return int
	 */
	public function getId() {
		return $this->_id;
	}

	/**
	 * @return int
	 */
	public function getCompanyId() {
		return $this->_companyId;
	}

	/**
	 * @return string
	 */
	public function getModel() {
		return $this->_model;
	}

	public function getNewDate() {
		return $this->_newDate;
	}

	public function getDateCrea() {
		return $this->_dateCrea;
	}

	/**
	 * @return bool
	 */
	public function getIsNew() {
        $periodService = Application::getIocComponent('PeriodService');
        $duration = $periodService->getDurationByType(Application::getContextBean(), PeriodTypeEnum::TYPE_NEW);
		$date = $this->_newDate;
		if ($date != "0000-00-00" && (strtotime($date) > strtotime($duration."months ago"))) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	/**
	 * @return string
	 */
	public function getCompanyName() {
		return $this->_companyName;
	}

	/**
	 * Return the length according to the given type. By default meter is choosen.
	 * @param string $type 'm' or 'ft'
	 * @return string
	 */
	public function getLength($type = 'm') {
		include_once(Application::getPathBeginning().'/restricted/FicheSociete_ConversionMFt.php');
		$length = $this->_length;
		if ('ft' === $type) {
			$length = convert_mft($length);
		} else {
			$length = round($length, 2);
		}
		return $length;
	}

	/**
	 * @return int
	 */
	public function getSubCatId() {
		return $this->_subCatId;
	}

	/**
	 * @return int
	 */
	public function getCatId() {
		return $this->_catId;
	}

	/**
	 * Access to LinkIDP (link with more information on product)
	 * @return mixed return a valid link : if we don't find a valid link in product's language,
	 * we return link in english language and if truly we dont find valid link, we return false.
	 * This link is processed in InitElementFromBDD for performance reasons.
	 */
	public function getLinkMoreInformationProduct() {
		return $this->_linkMoreInformationProduct;
	}

	/**
	 * process attribute _linkMoreInformationProduct
	 * @return mixed
	 */
	protected function _processLinkMoreInformationProduct($link, $linkEn, $linkCompany) {
		if (empty($link)&&empty($linkEn)) {
			if (!empty($linkCompany)) {
				return $linkCompany;
			}else {
				return FALSE;
			}
		}
		$linkInNormalLanguage=$this->_verifyLinkMoreInformationProduct($link);
		if ($linkInNormalLanguage !== FALSE) {
			return $link;
		}
		else {
			if ($this->_language!='En') {
				$linkInEnglishLanguage = $this->_verifyLinkMoreInformationProduct($linkEn, TRUE);
				if (FALSE !== $linkInEnglishLanguage) {
					return $linkEn;
				} else {
					return $linkCompany;
				}
			}
			else {
				return FALSE;
			}
		}
	}

	/**
	 * To verify if a link is valid : link must be not empty et not broken.
	 * @return boolean true if valid, else false
	 */
	protected function _verifyLinkMoreInformationProduct($link, $english = FALSE) {
		if (!empty($link) && !LibProduct::isBrokenLinkInformationProduct($this->_id,(($english == TRUE) ? 'En' : $this->_language), $link)) {
			return TRUE;
		}
		else {
			return FALSE;
		}
	}

	/**
	 * @return int
	 */
	public function getIdKWRef() {
		return $this->_idKWRef;
	}

	/**
	 * @return string
	 */
	public function getNameKWRef() {

		$return = '';
		if ($kw = $this->getKeywordSing()) {
			$return .= $kw;
		}
		if ($model = $this->getModel()) {
			$return .= ' ' . $model;
		}
		if ($companyName = $this->getCompanyName()) {
			$return .= ' ' . $companyName;
		}
		return $return;
	}

	/**
	 * @return string
	 */
	public function getDescription() {
		return $this->_description;
	}


	/**
	 * @return string
	 */
	public function getDescriptionEn() {
		return $this->_descriptionEn;
	}
	/**
	 * @return string
	 */
	public function getTranslation() {
		return $this->_translation;
	}

	/**
	 * @return int
	 */
	public function getIdVideo() {
		return $this->_idVideo;
	}

	/**
	 * @return string
	 */
	public function getExtVideo() {
		return $this->_extVideo;
	}

	/**
	 * @return string
	 */
	public function getDureeVideo() {
	    return $this->_dureeVideo;
	}

	/**
	 * @return string
	 */
	public function getLanguageVideo() {
	    return $this->_languageVideo;
	}

	/**
	 * @return string
	 */
	public function getDateCreaVideo() {
	    return $this->_dateCreaVideo;
	}

	/**
	 * @return string
	 */
	public function getKeyword() {
		$return = $this->_keyword;
		if ($this->_isEmptyWord($return)) {
			$return = $this->_keywordSing;
		}
		return $return;
	}

	/**
	 * @return string
	 */
	public function getKeywordSing() {
		$return = $this->_keywordSing;
		if ($this->_isEmptyWord($return)) {
			$return = $this->_keyword;
		}
		return $return;
	}

	/**
	 * @return string
	 */
	public function getOriginalKeyword() {
		$return = $this->_originalKeyword;
		if ($this->_isEmptyWord($return)) {
			$return = $this->_originalKeywordSing;
		}
		return $return;
	}

	/**
	 * @return string
	 */
	public function getOriginalKeywordSing() {
		$return = $this->_originalKeywordSing;
		if ($this->_isEmptyWord($return)) {
			$return = $this->_originalKeyword;
		}
		return $return;
	}

	/**
	 * Return a valid keyword (singular or plural)
	 * if $useSingularFirst = true, check singular keyword first, else check the plural first
	 * @param bool $useSingularFirst
	 * @return string
	 */
	public function getSignificantKeyword($useSingularFirst = TRUE) {
		if ($useSingularFirst) {
			//Check singular first
			if (self::keywordIsSignificant($this->getOriginalKeywordSing())) {
				$significantKeyword = $this->getOriginalKeywordSing();
			} else {
				$significantKeyword = $this->getOriginalKeyword();
			}
		} else {
			//Check plural first
			if (self::keywordIsSignificant($this->getOriginalKeyword())) {
				$significantKeyword = $this->getOriginalKeyword();
			} else {
				$significantKeyword = $this->getOriginalKeywordSing();
			}
		}
		return $significantKeyword;
	}

	public function DoCache($do_ftp_sync = FALSE, $nomReplace = FALSE) {
		parent::DoCache($do_ftp_sync, $nomReplace);
	}

	public function getSingular() {
		return $this->getSignificantKeyword(TRUE);
	}

	public function getPlural() {
		return $this->getSignificantKeyword(FALSE);
	}

	public function getCachingReturnValue() {
		$dependencies = array(
			'ElementListCompanyProduct' => array(
				array('companyId' => $this->getCompanyId(), 'language' => $this->_language)
			),
			'ElementListCompanyProductGroupedByKwRef' => array(
				array('companyId' => $this->getCompanyId(), 'language' => $this->_language)
			)
		);
		//If it's a new product, we refresh the recently added
		if ($this->getIsNew()) {
			$dependencies['ElementListRecentlyAddedProducts'] = array(
				array('language' => $this->getLanguage())
			);
		}

		return $dependencies;
	}

    /**
     *
     * @return boolean
     */
    public function isParentElementAreOnline() {
        return $this->_isParentElementAreVisibleOnline;
    }

    /**
     * Retourne la hauteur de la vidéo d'origine.
     *
     * @return integer
     */
    public function getVideoHeightVO()
    {
        return $this->_videoHeightVO;
    }
}
?>
