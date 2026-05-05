<?php
include_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/AbstractElementUnit.class.php');
include_once(Application::getPathBeginning().'/scripts/Validator/Validator.class.php');

class ElementCatalog extends AbstractElementUnit {

	protected $_id;
	protected $_title;
	protected $_pages;
	protected $_pageCouv;
    protected $_pdfStatus;
	protected $_idRegroup;
	protected $_companyId;
	protected $_companyName;
	protected $_pageUn;
	protected $statutPDF;

	/**
	 * @param int $idsoc : id de la societe
	 * @param string $lg : langue de recherche pour le pdf
	 */
	public function __construct($id, $language){
        $this->isCachable   = false;
        $this->_id			= $id;
        $this->_language	= $language; //from AbstractElement
		$this->ID 			= $id; //testof commentaire: $ID de AbstractClass je sais pas a quoi il sert (enfin pourquoi utiliser _id du coup ?)
		parent::__construct();
	}

	/**
	 * @return bool
	 */
	protected function _checkArgumentsIntegrity(){
		return (parent::_checkArgumentsIntegrity() && Validator::isValidID($this->_id));
	}

	/**
	 * Function to initialize the element represented by the class and get data from the database
	 * A reimplementation from AbstractClass
	 */
	function InitElementFromBDD(){
		$sql = "
			SELECT
				p.ID 						AS _id,
				p.Langue 					AS _language,
				p.Title 					AS _title,
				p.Pages 					AS _pages,
				p.PageCouv					AS _pageCover,
				p.IDRegroup					AS _idRegroup,
				p.IDSociete					AS _companyId,
                p.PDFStatus                 AS _pdfStatus,
				s.Nom						AS _companyName,
				p.PageUn					AS _pageUn,
				IF(p.PDFStatus = 'OK',1,0) 	AS _isOnline
			FROM
				PDF p
				INNER JOIN Societe s ON s.ID = p.IDSociete
			WHERE
				p.ID = '".$this->_id."';
		";
		$res = mysql_load_balanced_query($sql);
		if($res && mysql_num_rows($res)>0){
			$valide = true;
			$this->ResValide = $valide ? 1 : 0;
			$lig = mysql_fetch_assoc($res);
			$this->_isElementExistsInDB = true;
			$this->_language	= $lig['_language'];
			$this->_title		= ($lig['_title']=="" ? 'No title' :  trim($lig['_title']));
			$this->_pages		= (int)$lig['_pages'];
			$this->_pageCouv	= (int)$lig['_pageCover'];
			$this->_idRegroup	= (int)$lig['_idRegroup'];
            $this->_pdfStatus   = $lig['_pdfStatus'];
			$this->_companyId	= (int)$lig['_companyId'];
			$this->_companyName	= $lig['_companyName'];
			$this->_pageUn		= (int)$lig['_pageUn'];
			$this->_isOnline = $lig['_isOnline'];
		}
	}

	public function getId(){
		return $this->_id;
	}

	public function getPageUn(){
		return $this->_pageUn;
	}

	public function getPages(){
		return $this->_pages;
	}

	public function getCompanyId(){
		return $this->_companyId;
	}

	public function getCompanyName(){
		return $this->_companyName;
	}

	public function getPagesCover(){
		return $this->_pageCouv;
	}

	public function getTitle(){
		return $this->_title;
	}

	public function getPdfLanguage(){
		return $this->_language;
	}

    public function getPdfStatus() {
        return $this->_pdfStatus;
    }

	/**
	 * @param string $type the url key
	 * @param string $mot_recherche [optional]
	 * @param mixed $paramMarker [optional]
	 * @return string
	 */
	public function linkDetail($type, $mot_recherche = '',$paramMarker = ''){
		$urlTool = Application::getCurrentUrlTool();
		//initialisation du tableau d'arguments
		$args['IDProduit'] = $this->_id;
		$args['s'] = $this->_companyId;
		$args['MotClePDF'] = $mot_recherche;		//optionnel, si il est rempli : on met le mot cle recherché, sinon on passe sur une url sans mot clé
		if($paramMarker != ''){
			$args['page'] = $paramMarker;
		}
		return $urlTool->getFullUrl($type, $args);
	}

	/**
	 * returns the singular form of the catalog title
	 * @return string
	 */
	public function getSingular() {
		return $this->getTitle();
	}

	/**
	 * returns the plural form of the catalog title
	 * @return string
	 */
	public function getPlural() {
		return $this->getTitle();
	}

	public function getCachingReturnValue(){
		return [];
	}

}
?>
