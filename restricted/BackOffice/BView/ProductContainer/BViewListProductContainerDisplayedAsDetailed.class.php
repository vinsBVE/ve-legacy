<?php
BackOffice::includeBFile('BView/ProductContainer/BViewListProductContainerDisplayedAs.class.php');
BackOffice::includeBFile('BView/Product/BViewUnitProductDetailed.class.php');
/**
 * List Products in Detail mode
 *
 */
class BViewListProductContainerDisplayedAsDetailed extends BViewListProductContainerDisplayedAs {
	
	protected $category_or_group_id;
	protected $view;//SubCat or Group
	
	public function __construct($cat,$productContainer,$view, $numericOrAlphabeticOrder=BViewListProductContainerDisplayedAs::Numeric) {
		parent::__construct($productContainer, $numericOrAlphabeticOrder);
		$this->ID = get_class($this);
		$this->category_or_group_id = $cat;
		$this->view = $view;
	}
	
	public function getRenderedContent(){
		$html = '<div class="bodetail_pack container'.$this->category_or_group_id.'" id="bodetail_pack'.$this->category_or_group_id.'">';
		$length = count($this->productList);
		$counter = 0;	
		foreach($this->productList as $product_id=>$productInfo){		
			$productView = new BViewUnitProductDetailed($productInfo,$this->view,$this->category_or_group_id, $this->productContainer->getProductOrder($product_id));
			
			if($length == 1){
				$productView->firstProduct=true;
				$productView->lastProduct=true;
		    } else	if($counter == 0) {
				$productView->firstProduct=true;
    		} else if ($counter == $length - 1) {
				$productView->lastProduct=true;
    		}
  			
			$html .= '
				<div class="product_detail" id="product_'.$product_id.'">
					'.$productView->getRenderedContent()
					.$this->getFooter($product_id).'
				</div>
			';
					
			$counter++;
		}
		return $html.'
				</div>
		';
	}
	
	/**
	 * Display for add Products at the bottom of the product detail
	 */
	public function getFooter($product_id){
		if( $this->category_or_group_id	!= BClass::getEmptySubCat() ){
			return '
				<div class="addBar">
					<span class="blue_button" onclick="addProduct(\''.$this->category_or_group_id.'\',\''.($this->productContainer->getProductOrder($product_id)+1).'\');">
						'.Translate(1963).' '.Translate(1456).'
					</span>
				</div>
			';
		}
		return '';
	}
	
	
}
?>