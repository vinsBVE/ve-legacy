<?php
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/AbstractElementList.class.php');
require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementCompany.class.php');

abstract class AbstractElementListCompanyProductGroupedBy extends AbstractElementList {

	/**
	 * @var int
	 */
	protected $_companyId;
	/**
	 * @var array
	 */
	protected $idProdList = array();

	public function __construct($companyId, $language) {
		//création de l'element societe afin de récuperer l'elementListeCompanyProduct correspondant
		$this->_companyId = $companyId;
		$this->ID = $companyId;
		$this->_language = $language;
		parent::__construct();
	}

	public function InitElementFromBDD() {
		//VisibleEnLigne = -1 also means online. due to update from Access interface
		$sql = "
				SELECT
						Produit.ID
				FROM
						Produit
				WHERE
						RefSociete = '" . $this->_companyId . "'
						AND (Produit.VisibleEnLigne = '1' OR Produit.VisibleEnLigne = '-1')
				ORDER BY
						NULL;
		";
		$res = mysql_load_balanced_query($sql);
		$valide = true && $res;
		$this->ResValide = $valide;

		if ($res) {
			$productList = array();
			while($row = mysql_fetch_assoc($res)){
				$productList[] = $row['ID'];
			}
			$this->idProdList = $productList;
		}
	}

	protected static function isValidData($lig) {
		return (
				( !empty($lig['_singularKeyword']) && ($lig['_singularKeyword'] != '-') )
				|| ( !empty($lig['_title']) && ($lig['_title'] != '-') )
		);
	}

	public function getIdProdList() {
		return $this->idProdList;
	}

	public function getCachingReturnValue() {
		return '[OK]';
	}

}
?>
