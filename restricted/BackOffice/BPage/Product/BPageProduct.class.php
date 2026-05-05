<?php
require_once(Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');
include_once(Application::getPathBeginning().'/restricted/lecteurVideo.class.php');

BackOffice::includeBFile('BPage/BPage.class.php');
BackOffice::includeBFile('BClass/Modifiable/BClassCompany.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitInfoSocietySimple.class.php');
BackOffice::includeBFile('BView/Company/BViewUnitCompanyMiscellaneous.class.php');
BackOffice::includeBFile('BView/ProductContainer/BViewListProductContainer.class.php');

abstract class BPageProduct extends BPage{

	protected $companyId;
	protected $company;
	protected $companyMiscellaneousView = false;

	protected function getTitle(){
		return Translate(479);
	}

	public function __construct($companyId){
		parent::__construct();

        $labelManager = Application::getIocComponent('LabelManager');

        $userId = Application::getCookieValue('USER');

        if(NULL === $userId) {
            LibCookies::_SetCookie('USER', 'anonymous', (time() + (60 * 60 * 24 * 30)));
        }

		$this->includeFiles(__FILE__,true,true);
		// On force le typage en integer afin de se prémunir des injections sql via le paramètres `s` des urls des BO legacy.
		$this->companyId = (int)$companyId;
		$this->company = new BClassCompany($this->companyId);
		$this->lecteurVideo = new lecteurVideo('lecteurVideo');
		$this->lecteurVideo->nouvelleVideoAuthorise = true;
        $this->lecteurVideo->menuAjouter = true;
        $this->lecteurVideo->menuSupprimer = true;
		$this->csm->registerHeadVar('HeadGlobalJsVar_StatutCom', $this->company->getStatus());
		$this->csm->registerHeadVar('HeadGlobalJsVar_newImageURL', 'https://' . make_url_site(Application::getLanguage(), 'img') . '/images_' . Application::getSiteId());
		$this->csm->registerHeadVar('HeadGlobalJsVar_ImageURL', 'https://' . make_url_site(Application::getLanguage(), 'img'));
		$this->csm->registerHeadVar('HeadGlobalJsVar_confirmDeletion', Translate(685));
        $this->csm->registerHeadVar('HeadGlobalJsVar_confirmDeletionWoIDPText', Translate(713));
		$this->csm->registerHeadVar('HeadGlobalJsVar_uncompleteProduct', Translate(2065));
		$this->csm->registerHeadVar('HeadGlobalJsVar_missingProductLength', Translate(2153));
		$this->csm->registerHeadVar('HeadGlobalJsVar_groupDeletion', Translate(2032));
		$this->csm->registerHeadVar('HeadGlobalJsVar_blockSortOrderAlert', Translate(2033));
		$this->csm->registerHeadVar('HeadGlobalJsVar_popup_window', NULL);
		$this->csm->registerHeadVar('HeadGlobalJsVar_groupOnly', Translate(2049));
		$this->csm->registerHeadVar('HeadGlobalJsVar_emptyIDP', Translate(1997));
		$this->csm->registerHeadVar('HeadGlobalJsVar_lengthOutOfRange', Translate(1693));
		$this->csm->registerHeadVar('HeadGlobalJsVar_minimumDimension', ApplicationConst::IMAGE_MIN_SIZE);
		$this->csm->registerHeadVar('HeadGlobalJsVar_order', Translate(2213));
        $this->csm->registerHeadVar('HeadGlobalJsVar_productGroupRemovalNotice',
                                    $labelManager->translate('bo_products_productGroupRemovalNotice',
                                                             WebContextManagerImpl::getLanguage(),
                                                             WebContextManagerImpl::getSiteCommonId()));
        $this->csm->registerHeadVar('HeadGlobalJsVar_productInNewsletterNotice',
                $labelManager->translate('bo_products_productInNewsletterNotice',
                                                             WebContextManagerImpl::getLanguage(),
                                                             WebContextManagerImpl::getSiteCommonId()));

        $this->csm->registerHeadVar('HeadGlobalJsVar_productInNewsletter',
                $labelManager->translate('bo_product_deleteProduct_InNewsletter',
                                                             WebContextManagerImpl::getLanguage(),
                                                             WebContextManagerImpl::getSiteCommonId()));

		$this->csm->registerHeadVar(BClass::getEmptySubCat(), BClass::getEmptySubCat());// fix

		if (BackOffice::isAdmin() || BackOffice::isOutSourcer()) {
			$this->registerContextMenu("imageRightClick", 150, array(
				Translate(2054) => "preview"
				, Translate(2055) => "crop"
			));
		}

		if (!BackOffice::isClient()) {
			$this->csm->registerEndEval('BackOfficeProductPageClient', '
    			update_modification_status();
    			window.onfocus = function(){update_modification_status();}
			');
		}
		$this->csm->registerScriptFile('/restricted/js/jsonParser.js');
        $this->csm->registerScriptFile('/lib/jwplayer/jwplayer.key.js');
        $this->csm->registerScriptFile('/lib/jwplayer/jwplayer.js');
		$this->csm->registerScriptFile('/restricted/lecteurVideo.js');
		$this->csm->registerScriptFile('/scripts/json.js');
		$this->csm->registerScriptFile('/restricted/BackOffice/BView/Product/BViewUnitProduct.js');

		// Début gestion des images produits.
		$this->csm->registerCssFile('/lib/jquery/plugins/fancybox/jquery.fancybox.css');
		$this->csm->registerCssFile('/restricted/css/manageImage.tpl.css');
		$this->csm->registerCssFile('/restricted/css/ficheSociete_Preview.tpl.css');
		$this->csm->registerCssFile('/lib/jquery/plugins/shiny/css/shinyform.css');

		$this->csm->registerScriptFile('/lib/jquery/plugins/shiny/js/jquery.shinyform.js');
		$this->csm->registerScriptFile('/lib/jquery/plugins/jquery.form.js');
		$this->csm->registerScriptFile('/lib/jquery/plugins/fancybox/jquery.fancybox.js');

		$this->csm->registerScriptFile('/restricted/js/manageDialogImage.js');
		$this->csm->registerScriptFile('/restricted/js/manageDialogProductsGroups.js');
		$this->csm->registerScriptFile('/restricted/js/manageImage.js');

                $this->csm->registerScriptFile('/scripts/links_utils.js');

        $this->csm->registerScriptFile('/restricted/js/info-panel.js');
        $this->csm->registerScriptFile('/restricted/js/image-crop.js');
        $this->csm->registerHeadVar('strGlobalDefaultTextError', Translate(2421));
        $this->csm->registerHeadVar('strGlobalDefaultTextUploadError', Translate(1534));
        $this->csm->registerHeadVar('strGlobalTextSelectFile', Translate(416));
        $this->csm->registerHeadVar('strGlobalTextUpload', Translate(412));

        $this->csm->registerHeadVar('strGlobalTextBadRatio', $labelManager->translate('Bo_ManageImage_BadRatio', WebContextManagerImpl::getLanguage(), WebContextManagerImpl::getSiteCommonId()));
        $this->csm->registerHeadVar('strGlobalTextEmptyIdpLink', $labelManager->translate('Bo_ManageImage_EmptyIdpLink', WebContextManagerImpl::getLanguage(), WebContextManagerImpl::getSiteCommonId()));
        $this->csm->registerHeadVar('strGlobalTextConfirmEmptyIdpLink', $labelManager->translate('Bo_ManageImage_ConfirmEmptyIdpLink', WebContextManagerImpl::getLanguage(), WebContextManagerImpl::getSiteCommonId()));
        $this->csm->registerHeadVar('strGlobalTextCancelEmptyIdpLink', $labelManager->translate('Bo_ManageImage_CancelEmptyIdpLink', WebContextManagerImpl::getLanguage(), WebContextManagerImpl::getSiteCommonId()));
        $this->csm->registerEndEval('previewImageFancybox ', '
			$(document).ready(function(){
				$("a.fancybox-action").fancybox({
    			"overlayShow" : false,
    			"transitionIn" : "elastic",
    			"transitionOut": "elastic"
    			});
			});
		');
        // Fin gestion des images produits.

		$this->lecteurVideo->getHEAD();

		if (!empty($this->rounded_corner_div)) {
			require_once(Application::getPathBeginning() . '/restricted/nifty/divArrondie.class.php');
			$divArr = new divArrondie($this->rounded_corner_div);
			$divArr->getHtmlHead();

			$this->csm->registerEndEval('readjust_container ', '
				$(document).ready(function(){
					$(".bopl_products_container").css({padding: 0});
				});
			');
		}
		if( self::parameter('NSE') ){ //TODO remove on new search engine MIGRATION
			$this->addDefaultParameter('NSE','true');
		}

	}

    public function getHtmlHidden(){
    	return $this->getHtml_helptext(1962)
    			. $this->getHtml_helptext('bo_products_helpModel', TRUE) . $this->getHtml_helptext(2751) . '
			<div style="display:none;text-align:center;width:100px;height:100px;">
				<img src="/lib/jquery/plugins/facebox/loading.gif"/>
			</div>
		';
    }

    /**
     * helptext for the question mark image
     * @param $dico
     * @return HTML
     */
    protected function getHtml_helptext($dico, $fromNewLabelManager = FALSE)
    {
        if ($fromNewLabelManager) {
            $labelManager = Application::getIocComponent('LabelManager');
            $labelManager instanceof LabelManager;
            $contextBean = WebContextManagerImpl::getContextBean();
            $siteBean = $contextBean->getSiteBean();

            if (strlen(Translate($dico))) {
                return '
                    <div id="help' . $dico . '" style="display:none;">
                        <div style="border:1px solid #000000;background-color:#FCFCFC;padding:5px;font-family:arial;font-size:9pt;text-align:left;width:100%;">
                            ' . $labelManager->translate($dico, $contextBean->getLanguage(), $siteBean->getId()) . '
                        </div>
                    </div>
                ';
            }
        } else {
            if (mb_strlen(Translate($dico), PROJECT_CHARSET)) {
                return '
                    <div id="help' . $dico . '" style="display:none;">
                        <div style="border:1px solid #000000;background-color:#FCFCFC;padding:5px;font-family:arial;font-size:9pt;text-align:left;width:100%;">
                            ' . Translate($dico) . '
                        </div>
                    </div>
                ';
            }
        }
    }

    /**
     * Creates a frame that blocks the user from modifying the content
     * used in method block_user() in BViewUnitBackOfficeMenu.js
     */
    public function getHtml_BlockUser(){
    		return '<div id="divBloquante" style="position:absolute; left:0; top:0; width:100%; z-index:9; height:100%; display:none;"
            			onclick="testClic();">
            		</div>';
    }

    //Methods for creating view class
	/**
	 * Returns the bottom View.
	 */
	protected function getCompanyMiscellaneousView()
    {
		if (FALSE === $this->companyMiscellaneousView) {
			$this->companyMiscellaneousView = new BViewUnitCompanyMiscellaneous($this->company);
		}
		return $this->companyMiscellaneousView;
	}

	protected function getProductContainerView(){
		if (FALSE === $this->productContainerView) {
			$this->productContainerView = new BViewListProductContainer($this->company);
		}
		return $this->productContainerView;
	}

}
?>
