<?php
/**
 * Donneés d'une société.
 *
 * NOTE: A terme cette classe devra être remplacée par des appels aux services VENG (CompanyService par exemple) pour remonter les données nécessaires.
 */

require_once Application::getPathBeginning().'/scripts/Element/ElementUnit/AbstractElementUnit.class.php';

class ElementCompany extends AbstractElementUnit {

	protected $_exception;
	/**
	 * @var int
	 */
	protected $_companyId = false;
	/**
	 * @var string
	 */
	protected $_companyName = false;
	/**
	 * @var string
	 */
	protected $_websiteUrl = false;
	/**
	 * @var string
	 */
	protected $_websiteLabel = false;
	/**
	 * @var int
	 */
	protected $_groupId = false;
	/**
	 * @var string
	 */
	protected $_groupName = false;
	/**
	 * @var int
	 */
	protected $_statutCom = false;
	/**
	 * @var string
	 */
	protected $_importanceLevel = false;

	/**
	 * @var ElementListCompanyProduct
	 */
	protected $_elementListCompanyProduct;
	protected $_elementListCompanyProductGroupedByKwRef;
	/**
	 * @var ElementListCompanyExhibition
	 */
	protected $_elementListCompanyExhibition;
	/**
	 * @var ElementListKWRefByCategory
	 */
	protected $_elementListKWRefByCategory;
	/**
	 * @var array
	 */
	protected  $_defaultProductData = false;
	/**
	 * @var array
	 */
	protected  $_defaultCatalogData = false;
	/**
	 * @var array
	 */
	protected  $_defaultExhibitionData = false;

	protected $_zoneGeo = "";

	protected $_cadLink = "";

	public $_refCountry = "";

	/**
	 * If Pre-filling is activated, the following 4 private attribute contain the ID of the entries in
	 * FormulaireClientLaison related to the current language.
	 */
	protected $_preFillingIDQuote;
	protected $_preFillingIDDocument;
	protected $_preFillingIDWhereToBuy;
	protected $_preFillingIDContactUs;

	public $_visitorCanPostRequest = false;

	public $_statutComOnline = false;

	public $_statutComAllowsOu = false;

	public $_statutComAllowsDoc = false;

	public $_statutComAllowsDevis = false;

	public $_statutComAllowstel = false;

	/**
	 * This contains additional information based on the values of columns LienEn, LienFr... of table Societe
	 * @var array
	 */
	protected $_additionalInfo = array();

	/**
	 * @var int
	 */
	protected $_videoCorporate = false;

    protected $_principalCategory;

	 protected $_specificRequest;
	/**
	 * @param int $id
	 * @param string $language
	 */
	public function __construct($id, $language, $exception=false){
		$this->ID = 'ElementCompany_'.$id;
		$this->_companyId = $id;
		$this->_language = $language;
		$this->_exception = $exception;
		parent::__construct();
	}

	/**
	 * @todo TO COMPLETE (use old ElementSociete as inspiration)
	 */
	public function InitElementFromBDD(){
		$valide = true;

		//INITIALISATION DES ATTRIBUTS
        $query = '
			SELECT
				s.ID															as _companyID,
				s.Nom															as _companyName,
				IF(s.DegradeLienwww=1, "", s.Web)								as _websiteUrl,
				IF(RTRIM(s.WebTag)="" OR s.WebTag IS NULL, s.Web, s.WebTag)		as _websiteLabel,
				s.IDGroup														as _groupId,
				s.Groupe										                as _groupName,
				s.StatutCom														as _statutCom,
				s.IVPN															as _importanceLevel,
				s.LienCAD														as _cadLink,
                GROUP_CONCAT(DISTINCT countryId) AS ZoneGeo,
				s.LienFr,
				s.LienEn,
				s.LienDe,
				s.LienIt,
				s.LienEs,
				s.RefPaysMM,
				a.CatDefSite,
				IF(vp.id IS NOT NULL, vp.id, v.id) AS _videoCorporate
			FROM
				Societe s
				LEFT JOIN Societe sm ON s.IDGroup = sm.ID
				INNER JOIN AvailableGeolocByCompany ON AvailableGeolocByCompany.companyId = s.ID
				INNER JOIN ' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs a ON a.RefFiche = s.ID
				LEFT JOIN videoProduit v ON v.idProduit = s.ID AND v.langue = "En" AND v.typeVideo = "corporate" AND v.statut = "1"
				LEFT JOIN videoProduit vp ON vp.idProduit = s.ID AND vp.langue = "'.$this->_language.'" AND vp.typeVideo = "corporate" AND vp.statut = "1"
			WHERE
				s.ID = "'.$this->_companyId.'"';
        $resource = mysql_load_balanced_query($query);
		$valide = $valide && $resource;

		if(is_resource($resource)){
	        $row = mysql_fetch_assoc($resource);
			if(!is_null($row['_companyID'])){
				$this->_isElementExistsInDB = true;
		        $this->_companyName = $row['_companyName'];
				// Correction incident 2344 problème de redirection 404 sur liens sans http
		        if(!preg_match('/^http[s]?:\/\/.*/',$row['_websiteUrl'])){
					$row['_websiteUrl'] = 'http://'.$row['_websiteUrl'];
				}
				if(!preg_match('/^http[s]?:\/\/.*/',$row['_websiteLabel'])){
					$row['_websiteLabel'] = 'http://'.$row['_websiteLabel'];
				}
				$this->_websiteUrl = $row['_websiteUrl'];
		        $this->_websiteLabel = $row['_websiteLabel'];
				$this->_groupId = $row['_groupId'];
		        $this->_groupName = $row['_groupName'];
		        $this->_statutCom = $row['_statutCom'];
		        $this->_importanceLevel = $row['_importanceLevel'];
				if(!empty($row['_cadLink']) && (mb_strpos($row['_cadLink'], 'http://', 0, PROJECT_CHARSET) === false)){
					$row['_cadLink'] = 'http://'.$row['_cadLink'];
				}
				$this->_cadLink = $row['_cadLink'];
				$this->ResValide = true;

				$this->_zoneGeo			= $row["ZoneGeo"];
				$this->_additionalInfo["Fr"] = $row["LienFr"];
				$this->_additionalInfo["En"] = $row["LienEn"];
				$this->_additionalInfo["De"] = $row["LienDe"];
				$this->_additionalInfo["It"] = $row["LienIt"];
				$this->_additionalInfo["Es"] = $row["LienEs"];
				$this->_refCountry =  $row["RefPaysMM"];
				$this->_principalCategory = $row["CatDefSite"];
				$this->_videoCorporate = $row['_videoCorporate'];
			}
		}
		$this->ResValide = $valide;
    }

	/**
	 * @return bool
	 */
	protected function _checkArgumentsIntegrity(){
		return (parent::_checkArgumentsIntegrity() && Validator::isValidID($this->_companyId));
	}

	/**
	 * @return string
	 */
	public function getCompanyId(){
		return $this->_companyId;
	}

	/**
	 * @return string
	 */
	public function getCompanyName(){
		return $this->_companyName;
	}

	/**
	 * @return int
	 */
	public function getGroupId(){
		return $this->_groupId;
	}

	/**
	 * @return string
	 */
	public function getGroupName(){
		return $this->_groupName;

	}

	/**
	 * @return string
	 */
	public function getWebsiteUrl(){
		return $this->_websiteUrl;
	}

	/**
	 * @return string
	 */
	public function getWebsiteLabel(){
		return $this->_websiteLabel;
	}

	/**
	 * @return int
	 */
	public function getStatutCom(){
		return $this->_statutCom;
	}

	/**
	 * @return string
	 */
	public function getImportanceLevel(){
		return $this->_importanceLevel;
	}

	/**
	 * @return string
	 */
	public function getCadLink(){
		return $this->_cadLink;
	}

	/**
	 * Conditionnal accessor of the button state, depending on request type and private / pro
     *
     * @deprecated since version refonte demande.
	 */
	public function getButtonState($reqType,$visType) {
		return FALSE;
	}

	/**
	 * Returns the value of additional information based on the given language
	 * @return string
	 */
	public function getAdditionalInfo(){
		$return = '';
		if (isset($this->_additionalInfo[$this->_language])) {
			$return = $this->_additionalInfo[$this->_language];
		}
		return $return;
	}

	/**
	 * Conditionnal accessor of the redirection link, for link type requests
	 */
	public function getLink($reqType) {
		switch($reqType) {
			case 'Devis': return($this->_linkDevis);
			case 'Doc': return($this->_linkDoc);
			case 'Ou': return($this->_linkOu);
			case 'Tel': return($this->_linkTel);
		}
	}

	/**
	 * @return int
	 */
	public function getZoneGeo(){
		return $this->_zoneGeo;
	}

	/**
	 * @return int
	 */
	public function getVideoCorporate(){
		return $this->_videoCorporate;
	}

	/*
	 * @return the id of the pre_parametered form
	 */
	public function getPreFillingID($requestType) {
		switch($requestType) {
			case 'Devis': return($this->_preFillingIDQuote); break;
			case 'Doc': return($this->_preFillingIDDocument); break;
			case 'Ou': return($this->_preFillingIDWhereToBuy); break;
			case 'Tel': return($this->_preFillingIDContactUs); break;
		}
		return(null);
	}

	/**
	 * @return int
	 */
	public function getPrincipalCategory(){
		return $this->_principalCategory;
	}

	/**
	 * @return ElementListCompanyProduct
	 */
	public function getElementListCompanyProduct(){
		if(!($this->_elementListCompanyProduct instanceof ElementListCompanyProduct) && (Permissions::getPermission('SHOW_PRODUCT', $this->_statutCom))){
			require_once Application::getPathBeginning().'/scripts/Element/ElementList/ElementListCompanyItems/ElementListCompanyProduct.class.php';
			$this->_elementListCompanyProduct = new ElementListCompanyProduct($this->_companyId, $this->_language);
			$this->ResValide &= $this->_elementListCompanyProduct->getResValide();
		}
		return $this->_elementListCompanyProduct;
	}

	/**
	 *
	 * @return ElementListCompanyProductGroupedByKwRef
	 */
	public function getElementListCompanyProductGroupedByKwRef() {
		if (!($this->_elementListCompanyProductGroupedByKwRef instanceof ElementListCompanyProductGroupedByKwRef)){
			require_once Application::getPathBeginning() . '/scripts/Element/ElementList/ElementListCompanyItems/ElementListCompanyProductGroupedByKwRef.class.php';
			$this->_elementListCompanyProductGroupedByKwRef = new ElementListCompanyProductGroupedByKwRef($this->_companyId, $this->_language, $this->_exception);
            $this->ResValide &= $this->_elementListCompanyProductGroupedByKwRef->getResValide();
		}
		return $this->_elementListCompanyProductGroupedByKwRef;
	}

	/**
	 * @return ElementListCompanyExhibition
	 */
	public function getElementListCompanyExhibition(){
		if(!($this->_elementListCompanyExhibition instanceof ElementListCompanyExhibition) && Permissions::getPermission('SHOW_SALON', $this->_statutCom)){
			require_once Application::getPathBeginning() . '/scripts/Element/ElementList/ElementListCompanyItems/ElementListCompanyExhibition.class.php';
			$this->_elementListCompanyExhibition = new ElementListCompanyExhibition($this->_companyId, $this->_language);
			$this->ResValide &= $this->_elementListCompanyExhibition->getResValide();
		}
		return $this->_elementListCompanyExhibition;
	}

	/**
	 * @return ElementListKWRefByCategory
	 */
	public function getElementListKWRefByCategory(){
		if(!($this->_elementListKWRefByCategory instanceof ElementListKWRefFromCategory)){
			require_once Application::getPathBeginning() . '/scripts/Element/ElementList/ElementListKWRefFromCategory.class.php';
			$this->_elementListKWRefByCategory = new ElementListKWRefFromCategory($this->_language, $this->_principalCategory);
			$this->ResValide &= $this->_elementListKWRefByCategory->getResValide();
		}
		return $this->_elementListKWRefByCategory;
	}

	/**
	 * @return array
	 */
	public function getDefaultProductData(){
		if($this->_defaultProductData===false){
			$elementCompanyprod = $this->getElementListCompanyProduct();
			if($elementCompanyprod){
				$dataListProduct = $elementCompanyprod->getDataList();
				if(count($dataListProduct)) {
					$tabData = array_pop($dataListProduct);

					$this->_defaultProductData = array(
						'NomSoc'	=>$this->_companyName,
						's'			=>$this->_companyId,
						'IDProduit' =>$tabData['_id']
					);
				}
			}
		}
		return $this->_defaultProductData;
	}

	/**
	 * @return array
	 */
	public function getDefaultExhibitionData(){
		if($this->_defaultExhibitionData===false){
			$elementCompanyexh = $this->getElementListCompanyExhibition();
			if($elementCompanyexh){
				$dataListExhibition = $elementCompanyexh->getDataList();
				if(count($dataListExhibition)){
					$tabData = array_shift($dataListExhibition);
					$this->_defaultExhibitionData = array(
						'NomSoc'	=>$this->_companyName,
						's'			=>$this->_companyId,
						'IDProduit'	=>$tabData['_participationId']
					);
				}
			}
		}
		return $this->_defaultExhibitionData;
	}

	protected function getSingular() {
		return false;
	}

	protected function getPlural() {
		return false;
	}

	public function getCachingReturnValue(){
		return array(
			'ElementListCompanies' => array('letter' => mb_substr(mb_strtolower($this->getCompanyName(), PROJECT_CHARSET), 0, 1, PROJECT_CHARSET), 'language' => $this->_language)
		);
	}
}
?>
