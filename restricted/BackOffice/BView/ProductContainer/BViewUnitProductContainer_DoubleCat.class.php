<?php
require_once(Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');
BackOffice::includeBFile('BClass/Modifiable/BClassCompany.class.php');
BackOffice::includeBFile('BClass/ProductContainer/BClassProductContainer.class.php');
BackOffice::includeBFile('BView/BView.class.php');
BackOffice::includeBFile('BView/Product/BViewUnitProductThumbnail.class.php');
BackOffice::includeBFile('BView/ProductContainer/BViewUnitProductContainer.class.php');
/**
 * Doublon View
 */
class BViewUnitProductContainer_DoubleCat extends BView
{
	protected $company;
	protected $products;
	protected $doublonList;

	protected $displayBarColor;
	protected $title = '';

	public function __construct($company, $product_list, $title, $displayBarColor='green') {
		parent::__construct();
		$this->includeFiles(__FILE__,false,true);
		$this->company = $company;
		$this->products = $product_list;
		$this->title = $title;
		$this->displayBarColor = $displayBarColor;
		$this->doublonList = $doublonList;
		$this->csm->registerCssFile('/restricted/BackOffice/BView/ProductContainer/BViewListProductContainer.css');
		$this->csm->registerCssFile('/restricted/BackOffice/BView/ProductContainer/BViewUnitProductContainer.css');
		$this->csm->registerStartEval('BViewUnitProductContainer_DoubleCat','
			$(document).ready(function(){
				updateParentWindowDuplicate();
			});
		','document');
	}

	/**
	 * main method
	 */
	public function getRenderedContent() {
		if( sizeof($this->products)>0 ){
			return '
				<div id="bog_'.$this->id.'" class="product_list" >
					'.$this->getHtmlBar()
					.'<div class="bopl_content">'
						.$this->getBody()
					.'</div>
				</div>';
		}
	}

	public function getHtmlBar(){
	   return
	   		'<div class="ui-corner-all bopl_bar" style="background-color: '.$this->displayBarColor.';" >
	   			<table style="width:100%; margin-top: -2px;">
	   				<tr>
	   					<td style="text-align:left; vertical-align: middle;">
	   						'.$this->renderButton24('minus_white','class="toggle_trigger open" style="vertical-align: middle;"').'
							<span style="vertical-align: middle; font-size: 12px; font-weight: bold;color:#FFFFFF;">
							'.$this->title.'&nbsp;('.sizeof($this->products).'&nbsp;produits)
							</span>
						</td>
					</tr>
				</table>
			</div>';
	}

	public function getBody(){
		$html='
				<div class="bopl_products_container" style="width: 100%;">
					<div class="bopl_products">
						<div class="bothumbl_pack">
							<ul>
					';
		foreach($this->products as $productID){
			$product = new BViewUnitProductThumbnail(new BClassProduct($productID),'none', '0', '0');
			$product->display_HtmlAllLinkButton=false;
			$colorOfDuplicate = $this->displayBarColor;
			$duplicateValue = $this->company->getDuplicateValue($productID, $colorOfDuplicate);
			$product->additional_onclick = 'onclick="selectProductInParent('.$productID.','.$duplicateValue.',\''.$colorOfDuplicate.'\');"';
			$product->additional_html ='<input type="hidden" class="doublonList" id="productdoublonView_'.$productID.'" value="'.$colorOfDuplicate.'_'.$duplicateValue.'">';
			$html .= $product->getRenderedContent();
		}

		$html.='	    </ul>
			</div>
					</div>
				</div>
		';

		return $html;
	}


}
?>