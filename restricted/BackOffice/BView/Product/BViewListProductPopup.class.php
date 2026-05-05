<?php
BackOffice::includeBFile('BView/BView.class.php');
BackOffice::includeBFile('BView/Product/BViewUnitProductDetailed.class.php');
include_once Application::getPathBeginning() . '/restricted/string.inc.php';

class BViewListProductPopup extends BView {

	protected $productRenders = array();

    /**
     * Manager des libellés i18n.
     *
     * @var LabelManager
     */
    private $_labelManager;

    /**
     * Constructeur.
     *
     * @param array  $products      Liste des produits du groupe.
     * @param string $containerType Type de conteneur (mode groupe : Cf. #17621).
     * @param mixed  $containerID   Id du conteneur.
     */
	public function __construct($products, $containerType, $containerID) {
		parent::__construct();

        // On force l'affichage en groupe (Cf. #17621).
        $containerType = 'Group';

        $this->_labelManager = Application::getLabelManager();

		if ($containerID > 0) {
            $productContainer = new BClassProductContainerGroup($containerID);
		}

		foreach ($products as $product) {
			if ($productContainer > 0) {
				$order = $productContainer->getProductOrder($product->getProductID());
			} else {
				$order = 0;
			}

			$view = new BViewUnitProductDetailed($product, $containerType, $containerID, $order, TRUE);
			$this->productRenders[] = '
				<div style="width: 100%;" name="HtmlPopup_' . $product->getProductID() . '">
					' . $view->getRenderedContent() . '
				</div>
			';
		}
	}

	public function getRenderedContent()
    {
		return '
			<div class="wcol970" style="width: 1050px;">
				' . $this->getEditHelp() . '
				' . implode('', $this->productRenders) .'
				<div style="text-align : center; padding-bottom: 16px; margin-top: 12px; border-top: 2px solid #626262;">
					<div style="text-align : center; margin: 16px; color: #888888;">
						' . getSpecialCharactersExtended() . '
					</div>
					<span class="big_blue_button" onclick="saveProduct();">'.Translate(436).'</span>
				</div>
			</div>
		';
	}

	protected function getEditHelp(){
		if( BackOffice::isClient() ){
            $locale = strtolower(WebContextManagerImpl::getLanguage());
            $siteId = WebContextManagerImpl::getSiteBean()->getId();

			return '
				<table style="width: 100%; border-bottom: 2px solid #626262; margin-bottom: 32px; text-align: left;">
					<tr>
						<td style="color: #626262; font-size: 11px; padding: 16px; width: 340px;">
							' . $this->_labelManager->translate('bo_product_detail_helpStep1', $locale, $siteId) . '
							<br /><br />' .
                            $this->_labelManager->translate('bo_product_detail_helpStep2', $locale, $siteId) . '
							<br /><br />
                            <table style="width: 100%;">
								<tr>
									<td>
										' . $this->_labelManager->translate('bo_product_detail_helpProductModificationLabel', $locale, $siteId) . '
                                        <br /><br />
                                        ' . $this->_labelManager->translate('bo_product_detail_helpProductModificationDescriptionText', $locale, $siteId) . '
                                        <br />
                                        ' . $this->_labelManager->translate('bo_product_detail_helpProductModificationDescriptionMark', $locale, $siteId) . '
                                        <br />
                                        ' . $this->_labelManager->translate('bo_product_detail_helpProductModificationDescriptionLink', $locale, $siteId) . '
                                        <br />
                                        ' . $this->_labelManager->translate('bo_product_detail_helpProductModificationDescriptionVideo', $locale, $siteId) . '
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			';
		}
		return '';
	}

	public function getInfoButton($name){
		return $this->renderImage('2ai/'.$name.'-no.gif',' alt="name" style="margin: 1px;"');
	}

}
?>
