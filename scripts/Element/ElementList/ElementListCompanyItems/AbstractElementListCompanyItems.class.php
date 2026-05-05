<?php
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/AbstractElementList.class.php');
require_once(Application::getPathBeginning().'/scripts/Permissions/Permissions.class.php');
include_once(Application::getPathBeginning().'/const/application.const.php');

abstract class AbstractElementListCompanyItems extends AbstractElementList {
	/**
	 * @var int
	 */
	protected $_companyId;
        
    /**
     * @var int
     */
    protected $_archived; 

	/**
	 * @var string
	 */
    protected $_langue; 
    
	public function __construct($companyId, $language, $archived = 0){
        $this->_archived = $archived;    //from AbstractListCompanyItem
		$this->_companyId = $companyId;  //from AbstractListCompanyItem
		$this->_language = $language;	 //from AbstractListCompanyItem
		$this->ID = $companyId; 		 //testof commentaire: $ID de AbstractClass je sais pas a quoi il sert (enfin pourquoi utiliser companyId du coup)
		parent::__construct();
	}
	
	/**
	 * @return bool
	 */
	protected function _checkArgumentsIntegrity(){
		return (parent::_checkArgumentsIntegrity() && Validator::isValidID($this->_companyId));
	}
	
	public function getCachingReturnValue(){
		return '[OK]';
	}
	
}
?>