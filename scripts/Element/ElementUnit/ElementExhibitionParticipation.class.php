<?php
include_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/AbstractElementUnit.class.php');

class ElementExhibitionParticipation extends AbstractElementUnit{

	protected $_id=false; 						//id_participation
	protected $_title=false;
	protected $_dateStart=false;
	protected $_dateEnd=false;
	protected $_city=false;
	protected $_country=false;
	protected $_online=false;	// Status du salon
	protected $_hall=false;
	protected $_stand=false;
	protected $_exhibitionId=false;				//id salon
	protected $_companyId=false;
	protected $_companyName=false;
	protected $_text=false;
	protected $_link=false;
	protected $_confirmOK = false;

	//testof Quid de $this->ResValide ?

	public function __construct($id, $language){
        $this->_id			= $id;			//id_participation
        $this->_language	= $language;	//from AbstractElement
		$this->ID 			= $id; 			//from AbstractElement
		parent::__construct();
	}

	protected function _checkArgumentsIntegrity(){
		return (parent::_checkArgumentsIntegrity() && Validator::isValidID($this->_id));
	}

	public function InitElementFromBDD(){
		$valide = true;

		$defaultLanguage = 'En';
		$otherLangages= array( 'Fr', 'Es', 'De', 'It' );
        $sql = '
			SELECT
				s.ID						AS _exhibitionId,
				s.nom 						AS _title,
				s.dateDebut					AS _dateStart,
				s.dateFin					AS _dateEnd,
				s.ville						AS _city,
				s.online					AS _online,
				c.C_'.$this->_language.'	AS _country,
				sp.idSalonParticipation		AS _id,
				sp.hall						AS _hall,
				sp.stand					AS _stand,
				sp.refSociete				AS _companyId,
				Societe.Nom					AS _companyName,
				sp.confirmOK				AS _confirmOK,
				IF( ((s.online = -1) AND (s.dateFin >= NOW())), 1, 0) AS _isOnline
			FROM
				SalonParticipation sp
				INNER JOIN Salon s  ON s.ID = sp.idSalon
				INNER JOIN Societe ON Societe.ID = sp.refSociete
				LEFT JOIN common.Country c ON s.pays = c.ID
			WHERE
				sp.idsalonparticipation='.$this->_id.'
				;
		';
		$res = mysql_load_balanced_query($sql);
		$valide = $valide && $res;

		if(is_resource($res)){
			if($lig = mysql_fetch_assoc($res)){
				$this->_isElementExistsInDB = true;
				$this->_title= $lig['_title'];
				$this->_dateStart= $lig['_dateStart'];
				$this->_dateEnd= $lig['_dateEnd'];
				$this->_city= $lig['_city'];
                $this->_online= $lig['_online'];
				$this->_country= $lig['_country'];
				$this->_hall= $lig['_hall'];
				$this->_stand= $lig['_stand'];
				$this->_companyId= $lig['_companyId'];
				$this->_companyName= $lig['_companyName'];
				$this->_exhibitionId= $lig['_exhibitionId'];
				$this->_isOnline = $lig['_isOnline'];
				$this->_confirmOK = $lig['_confirmOK'];
				//récupération de la description
				$sql2 = '
					SELECT
						description as _text,
						langue		as _descriptionLanguage,
						lienWeb		as _link
					FROM
						Salon_Trad
					WHERE
						idSalon = '.$lig['_exhibitionId'].';
				';
				$res2 = mysql_load_balanced_query($sql2);
				$valide = $valide && $res2;

				$allLanguage=array();
				while($lig2=mysql_fetch_assoc($res2)){
					$allLanguage[$lig2['_descriptionLanguage']]=$lig2;
				}
				if(!empty($allLanguage[$this->_language]['_text'])){
					$this->_text = $allLanguage[$this->_language]['_text'];
				}
				elseif(!empty($allLanguage['En']['_text'])){
					$this->_text = $allLanguage['En']['_text'];
				}
				else{
					foreach( $otherLangages as $langue ){
						if(!$this->_text && !empty($allLanguage[$langue]['_text'])){
							$this->_text = $allLanguage[$langue]['_text'];
						}
					}
				}
				if(!empty($allLanguage[$this->_language]['_link'])){
					$this->_link = $allLanguage[$this->_language]['_link'];
				}
				elseif(!empty($allLanguage['En']['_link'])){
					$this->_link = $allLanguage['En']['_link'];
				}
				else{
					foreach( $otherLangages as $langue ){
						if(!$this->_link && !empty($allLanguage[$langue]['_link'])){
							$this->_link = $allLanguage[$langue]['_link'];
						}
					}
				}
			}
		}
		$this->ResValide = $valide;
	}

	public function getId(){
		return $this->_id;
	}

	public function getConfirmOK(){
		return $this->_confirmOK;
	}

	public function getTitle(){
		return $this->_title;
	}

	public function getDateStart(){
		return $this->_dateStart;
	}

	public function getDateEnd(){
		return $this->_dateEnd;
	}

	public function getCity(){
		return $this->_city;
	}

	public function getCountry(){
		return $this->_country;
	}

	public function getHall(){
		return $this->_hall;
	}

	public function getStand(){
		return $this->_stand;
	}

	public function getExhibitionId(){
		return $this->_exhibitionId;
	}

	public function getCompanyId(){
		return $this->_companyId;
	}

	public function getCompanyName(){
		return $this->_companyName;
	}

	public function getText(){
		return $this->_text;
	}

	public function getLink(){
		return $this->_link;
	}

	protected function getSingular() {
		return $this->getTitle();
	}

	protected function getPlural() {
		return $this->getTitle();
	}

	public function getCachingReturnValue(){
		return '[OK]';
	}

	/**
	 * Retourne le status du salon
	 * @return int
	 */
	public function getOnline(){
		return $this->_online;
	}
}
?>
