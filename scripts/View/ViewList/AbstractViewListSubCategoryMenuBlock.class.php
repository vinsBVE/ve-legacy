<?php
/**
 * Created on : March 8, 2010
 * ~ BW ~
 * => Manage display of sub-category list menu on the right of the page
 */
require_once(Application::getPathBeginning().'/scripts/View/ViewList/AbstractViewList.class.php');

abstract class AbstractViewListSubCategoryMenuBlock extends AbstractViewList {
	
	/**
	 * Sub category id for current page
	 * @var string
	 */
	protected $_currentSubCategoryId;
	/**
	 * Path to related Element class
	 * @var string
	 */
	protected $_elementScriptPath;
	/**
	 * Element class to be used
	 * @var string
	 */
	protected $_elementClassName;
	/**
	 * Parameters needed to create instance of Element class
	 * @var array
	 */
	protected $_elementArgs = array();
	/**
	 * Function to retrieve data. Function must return result ( at least ) something like :
	 * array (
	 * 			'subCategory' => array(
	 * 									'id_1' => 'xxx',
	 * 									'id_2' => 'xxx'
	 * 								  ),
	 * 			'totalSubCategory' => array(
	 * 									'id_1' => '11',
	 * 									'id_2' => '22'
	 * 								  )
	 * 		 )
	 * @var string
	 */
	protected $_functionToRetrieveData;
	/**
	 * List of sub category
	 * @var array
	 */
	protected $_subCategoryList = array();
	/**
	 * List of total count items for each sub category
	 * @var array
	 */
	protected $_totalSubCategoryList = array();
	
	
	public function __construct( $language, $currentSubCategoryId, $elementPath, $elementClassName, $elementArgs, $dataFunction ) {
		parent::__construct();
		$this->_language = $language;
		$this->_currentSubCategoryId = $currentSubCategoryId;
		$this->_elementScriptPath = $elementPath;
		$this->_elementClassName = $elementClassName;
		$this->_elementArgs = $elementArgs;
		$this->_functionToRetrieveData = $dataFunction;
	}
	
	protected function getElementData(){
		require_once(Application::getPathBeginning().$this->_elementScriptPath.$this->_elementClassName.'.class.php');
		$params = array_merge(array($this->_language),$this->_elementArgs);
		$elementClass = Application::createObject($this->_elementClassName,$params);
		
		$functionName = $this->_functionToRetrieveData;
		$this->elementData = $elementClass->$functionName();
		$this->_subCategoryList = $this->elementData['subCategory'];
		$this->_totalSubCategoryList = $this->elementData['totalSubCategory'];
	}
	
	public function getHeader(){
		return '
				<div class="sub-category-menu">';
	}
	
	public function getFooter(){
		return '
				</div>';
	}
	
	public function getBody(){
		$html = '
					<table>
						<tr>
							<td class="menu-title" colspan="2">
								<span>'.$this->_getMenuBlockTitle().'</span>
							</td>
						</tr>';
		foreach( $this->_subCategoryList as $id => $subCategory ){
			$additionalClass = '';
			if( $this->_currentSubCategoryId == $id ){
				$additionalClass = 'current';
			}
			$html .= '
						<tr class="menu-detail-line '.$additionalClass.'">
							<td class="sub-category-title">
								<a href="'.$this->_getSubCategoryURLReference($id).'">'.$subCategory.'</a>
							</td>
							<td class="sub-category-total-item">
								<span>'.$this->_totalSubCategoryList[$id].'</span>
							</td>
						</tr>';
		}
		$html .= '
					</table>';
		return $html;
	}
	
	protected function includeCSS(){
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewList/AbstractViewListSubCategoryMenuBlock.tpl.css');
	}
	
	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptFile('/lib/jquery/plugins/jquery.hoverize.js');
		$js = '
			$(".menu-detail-line").hoverize({linkSelector:"a", defaultOverCssClass:"rolloverNoBorders"});';
		$this->registerEndEval('hover-useful-link-menu', $js);
	}
	
	abstract protected function _getSubCategoryURLReference($subCategoryId);
	abstract protected function _getMenuBlockTitle();
}

?>