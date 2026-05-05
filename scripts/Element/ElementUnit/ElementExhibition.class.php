<?php
include_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/AbstractElementUnit.class.php');
include_once(Application::getPathBeginning().'/scripts/Validator/Validator.class.php');

class ElementExhibition extends AbstractElementUnit{

	protected $_id=false;
	protected $_companyId=false;
	protected $_name=false;
	protected $_geographicalArea=false;
	protected $_updateDate=false;
	protected $_beginDate=false;
	protected $_endDate=false;
	protected $_catId=false;
	protected $_country=false;
	protected $_city=false;
	protected $_groupId=false;
	protected $_hasLogo=false;
	protected $_countryName=array();
	protected $_webLink=false;
	protected $_description=false;
	protected $_descriptionLanguage=false;

	/**
	 * @param int $id
	 * @param string $language
	 */
	public function __construct($id, $language){
        $this->_id			= $id;
        $this->_language	= $language;	//from AbstractElement
		$this->ID 			= $id; 			//from AbstractElement
		parent::__construct();
	}

	/**
	 * @return bool
	 */
	protected function _checkArgumentsIntegrity(){
		return (parent::_checkArgumentsIntegrity() && Validator::isValidID($this->_id));
	}

	public function InitElementFromBDD(){
		$valide = true;
		$defaultLanguage = 'En';
		$otherLangages= array( 'Fr', 'Es', 'De', 'It' );
        $sql = '
			SELECT 	S.ID,
					S.refFiche				 AS _companyId,
					S.nom 					 AS _name,
					IF(S.online = -1, 1, 0)  AS _isOnline,
					S.zoneGeo				 AS _geographicalArea,
					S.MAJ 					 AS _updateDate,
					S.dateDebut				 AS _beginDate,
					S.dateFin				 AS _endDate,
					S.idCatSalon			 AS _catId,
					S.pays					 AS _country,
					S.ville					 AS _city,
					S.idGroup 				 AS _groupId,
					S.logoExists			 AS _hasLogo,
					C.C_Fr,
					C.C_En,
					C.C_Es,
					C.C_It,
					C.C_De
			FROM
				Salon S
				INNER JOIN Salon_Trad ST ON ST.idSalon = S.ID
				LEFT JOIN common.Country C ON C.ID=S.pays
			WHERE
				S.ID='.$this->_id.';
		';
		$res = mysql_load_balanced_query($sql);
		$valide = $valide && $res;

		if(is_resource($res)){
			if($lig = mysql_fetch_assoc($res)){
				$this->_isElementExistsInDB = true;
				$this->_companyId 		 = $lig['_companyId'];
				$this->_name 			 = $lig['_name'];
				$this->_isOnline 		 = $lig['_isOnline'];
				$this->_geographicalArea = $lig['_geographicalArea'];
				$this->_updateDate 		 = $lig['_updateDate'];
				$this->_beginDate 		 = $lig['_beginDate'];
				$this->_endDate 		 = $lig['_endDate'];
				$this->_catId 			 = $lig['_catId'];
				$this->_country 		 = $lig['_country'];
				$this->_city 			 = $lig['_city'];
				$this->_groupId 		 = $lig['_groupId'];
				$this->_hasLogo			 = $lig['_hasLogo'];
				$this->_countryName		 = array('Fr'=>$lig['C_Fr'],'En'=>$lig['C_En'],'It'=>$lig['C_It'],'De'=>$lig['C_De'],'Es'=>$lig['C_Es']);
				$sql = '
					SELECT 	lienWeb			as _webLink,
							description		as _description,
							langue			as _descriptionLanguage
					FROM Salon_Trad
					WHERE
						idSalon = '.$this->_id.';
				';
				$res = mysql_load_balanced_query($sql);
				$allLanguage=array();
				if( $res){
					while($lig=mysql_fetch_assoc($res)){
						$allLanguage[$lig['_descriptionLanguage']]=$lig;
					}
					if(!empty($allLanguage[$this->_language]['_webLink'])){
						$this->_webLink = $allLanguage[$this->_language]['_webLink'];
					}
					elseif(!empty($allLanguage['En']['_webLink'])){
						$this->_webLink = $allLanguage['En']['_webLink'];
					}
					else{
						foreach( $otherLangages as $langue ){
							if(!$this->_webLink && !empty($allLanguage[$langue]['_webLink'])){
								$this->_webLink = $allLanguage[$langue]['_webLink'];
							}
						}
					}
					if(!empty($allLanguage[$this->_language]['_description'])){
						$this->_description = $allLanguage[$this->_language]['_description'];
					}
					elseif(!empty($allLanguage['En']['_description'])){
						$this->_description = $allLanguage['En']['_description'];
					}
					else{
						foreach( $otherLangages as $langue ){
							if( !$this->_description && !empty($allLanguage[$langue]['_description'])){
								$this->_description = $allLanguage[$langue]['_description'];
							}
						}
					}
					if(!empty($allLanguage[$this->_language]['_descriptionLanguage'])){
						$this->_descriptionLanguage = $allLanguage[$this->_language]['_descriptionLanguage'];
					}
					elseif(!empty($allLanguage['En']['_descriptionLanguage'])){
						$this->_descriptionLanguage = $allLanguage['En']['_descriptionLanguage'];
					}
					else{
						foreach( $otherLangages as $langue ){
							if( !$this->_descriptionLanguage && !empty($allLanguage[$langue]['_descriptionLanguage'])){
								$this->_descriptionLanguage = $allLanguage[$langue]['_descriptionLanguage'];
							}
						}
					}
				}
				else{
					throw new Exception("Aucune description de salon pour l'id de salon '".$this->_id."' et pour les langues '".$this->_language."/".$defaultLanguage."'");
				}
			}
		}
		$valide = $valide && $res;
		$this->ResValide = $valide ? 1 : 0;
	}

	public function getId(){
		return $this->_id;
	}

	public function getCompanyId(){
		return $this->_companyId;
	}

	public function getName(){
		return $this->_name;
	}

	public function getGeographicalArea(){
		return $this->_geographicalArea;
	}

	public function getUpdateDate(){
		return $this->_updateDate;
	}

	public function getBeginDate(){
		return $this->_beginDate;
	}

	public function getEndDate(){
		return $this->_endDate;
	}

	public function getCatId(){
		return $this->_catId;
	}

	public function getCountry(){
		return $this->_country;
	}

	public function getCity(){
		return $this->_city;
	}

	public function getGroupId(){
		return $this->_groupId;
	}

	public function getHasLogo(){
		return $this->_hasLogo;
	}

	public function getCountryName(){
		return $this->_countryName;
	}

	public function getWebLink(){
		return $this->_webLink;
	}

	public function getDescription(){
		return $this->_description;
	}

	public function getDescriptionLanguage(){
		return $this->_descriptionLanguage;
	}

	public function hasLogo(){
		return $this->_hasLogo;
	}

	protected function getSingular() {
		return false;
	}

	protected function getPlural() {
		return false;
	}


	public function getCachingReturnValue(){
		return array(
			'ElementListCompanyExhibition' => array(array('companyId' => $this->getCompanyId(), 'language' => $this->_language))
		);
	}

}
?>