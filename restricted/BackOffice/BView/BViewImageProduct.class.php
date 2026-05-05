<?php
BackOffice::includeBFile('BView/BView.class.php');

class BViewImageProduct extends BView{
	
	public $_productElements;
	
	
	public function __construct($productIDs, $language) {
		parent::__construct();
		$this->includeFiles(__FILE__,true,false); 
		$this->_productElements = $productIDs;
		$this->_language = $language;
	}
	
	public function getHeader(){
		return '
	<form id="product_image_form" name="product_image_form" method="post" action="FicheSociete_ModifKWRef.php" target="_blank">';		
	}

	public function getFooter(){
		return '
	</form>';
	}
	
	public function getBody(){ 
		$html = '<div class="products_imageList" >';
		foreach($this->_productElements as $element => $productIDs){
			$html .= '<div class="products_bycompany">';
			$html .= $this->getSubView($productIDs);  
			$html .= '</div>';
		} 
		$html .= '</div>';
		return $html;
	}

	public function getSubView($productID){ 
		return '
		<div id="product_'.$productID.'" class="productImageID" >  
				<div name="productframe_'.$productID.'" id="productframe_'.$productID.'" class="productImageFrame">
					<a href="#"><img src="https://'.make_url_site(Application::getLanguage(),'img').'/images_'.Application::getSiteId().'/photo-pp/'.$productID.'.gif" ></a>
				</div> 
		</div> ';
	}

	public function getRenderedContent(){  
		if(count($this->_productElements)>0){
			$body = $this->getBody();
			return $this->getHeader().$body.$this->getFooter();
		}else{
			return '';
		}
	}
}

?>