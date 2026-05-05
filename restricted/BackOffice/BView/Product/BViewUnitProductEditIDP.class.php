<?php
BackOffice::includeBFile('BView/BView.class.php');
BackOffice::includeBFile('BClass/Modifiable/BClassProduct.class.php');
include_once(Application::getPathBeginning().'/restricted/FicheSociete.const.php');

/**
 * create the edit idp view for searchInterface after
 * suggestKW or on click of keyword by non-admin profile
 *
 */
class BViewUnitProductEditIDP extends BView {

    /**
     * Objet Produit.
     *
     * @var BClassProduct
     */
    private $bclassProduct;
	private $language;
	public $keyword = '';//for displaying the definition

    /**
     * Gestionnaire des labels i18n.
     *
     * @var LabelManager
     */
    private $_labelManager;

	public function __construct($bclassProduct, $language) {
		parent::__construct();
		$this->bclassProduct = $bclassProduct;
		$this->language = $language;
		$this->includeFiles(__FILE__,false,true);
		$this->csm->registerScriptFile('/restricted/BackOffice/BPage/Product/BPageProduct.js');
		$alert_text = (remplaceIdpLength(Translate(183, $language))." ".Translate(733, $language));
		$this->csm->registerHeadVar('HeadGlobalJsVar_checkLengthAlert', $alert_text) ;
		$this->csm->registerHeadVar('HeadGlobalJsVar_minIDPTextLength', IDP_MIN_LENGTH) ;
		$this->csm->registerHeadVar('HeadGlobalJsVar_maxIDPTextLength', IDP_MAX_LENGTH) ;
        $this->_labelManager = Application::getIocComponent('LabelManager');
	}

	public function getHtml_Top(){
		try {
            $strRenderHtmlProductImage = $this->renderProductImage($this->bclassProduct->getMainPicture('p'));
        } catch (Exception $e) {
            $strRenderHtmlProductImage = $this->renderDefaultProductImage($this->bclassProduct->getNoImage('p'));
        }

		return '
			<table border="0" style="font-family:Verdana;font-size:9pt;width:100%;color:black;">
           		<tr>
                	<td style="text-align:center;">'.Translate(1072,$this->language).'</td>
            	</tr>
            	<tr>
                	<td>
                		<div align="center">
	                    	<table border="0" style="font-family:Verdana;font-size:9pt;color:#000000;">
	                        	<tr>
	                        		<td style="font-weight:bold;text-align:center;">'.$this->keyword.'</td>
	                        	</tr>
	                    		<tr>
	                          		<td style="text-align:center;">'.$strRenderHtmlProductImage.'</td>
	                        	</tr>
	                    	</table>
                    	</div>
                	</td>
            	</tr>
            	<tr>
                	<td style="text-align:center;">
                    	<br/><br/>
                    		'.Translate(1071,$this->language).'
                    	<br/>
                	</td>
            	</tr>
        	</table>';
	}

	public function getHtml_EditIDPLink(){
		return '
			<table style="width:650px;height:32px;font-family:Verdana;font-size:9pt;text-align:center;vertical-align:middle;"
				<tr>
            		<td style="text-align:center;">
                	<span style="font-weight:bold;">1 - '.Translate(27,$this->language).'</span>&nbsp;&nbsp;'.$this->renderFlag($this->language,'',true).'<br/>
                	<br/>
                	'.Translate(1027,$this->language).'
            		</td>
        		</tr>
        		 <tr>
                 	<td style="text-align:center;vertical-align:center;color:black;">
                            <input 	id="link_'.$this->language.'"
                                    onblur=""
                                    value="'.$this->bclassProduct->getLink($this->language).'"
                                    size="80"
                                    maxlength="255"/>
							'.$this->renderButton16('search',' onclick="open_link(\'content #link_'.$this->language.'\');"').'
                        </td>
                    </tr>
        	</table>
        	';
	}

	public function getEditIDPText(){
        $additionnalWarning = '';
        $idpTextTextarea = '<textarea cols="80" rows="17" name="idpText" id="idpText_'.$this->language.'" onBlur="">'.$this->bclassProduct->getText($this->language).'</textarea>';
        if (TRUE === $this->bclassProduct->isIDPTextLocked($this->language)) {
            $permission = $this->getPermission();
            $messageKey = 'bo_idptext_alert_veContent';
            if ('CLIENT' === $permission || 'STAG' === $permission) {
                $messageKey = 'bo_idptext_modify_rewrittenWarning';
            }

            $siteBean = WebContextManagerImpl::getSiteBean();
            $warning = $this->_labelManager->translate($messageKey,
                                                       WebContextManagerImpl::getLanguage(),
                                                       $siteBean->getId());
            $additionnalWarning = '<div class="warning search-definition">' . $warning . '</div>';

            if ('STAG' === $permission) {
                $idpTextTextarea = '<div class="locked-textarea" id="idpText_'.$this->language.'">
                                        <textarea disabled="disabled" cols="80" rows="17" name="idpText" id="idpText_'.$this->language.'" onBlur="">' .
                                            $this->bclassProduct->getText($this->language) . '
                                        </textarea>
                                        <div class="locked-textarea-overlay"></div>
                                    </div>';
            }
        }

        $html = '
			<table style="width:100%;font-family:Verdana;font-size:9pt;color:black;" border="0">
        		<tr>
            		<td style="text-align:center;">
                		<span style="font-weight:bold;">2 - '.Translate(1070,$this->language).'</span>&nbsp;&nbsp;'.$this->renderFlag($this->language,'',true).'<br/><br/>
                		<span style="font-size:small;">'.remplaceIdpLength(Translate(183,$this->language)).'</span>
            		</td>
        		</tr>
        		<tr>
            		<td style="text-align:center;">
                		<table style="text-align:center;font-family:Verdana;font-size:9pt;border-color:#111111;margin-left:auto;margin-right:auto;" cellpadding="0" cellspacing="0">
                    		<tr>
                   		     	<td>
                    	        	<table style="font-family:Verdana;font-size:9pt;border-color:#111111;height:260px;" cellspacing="0" cellpadding="0">
                    	            	<tr>
                    	                	<td style="text-align:middle;height:292px;">
                     		                   	' . $additionnalWarning . $idpTextTextarea . '
                    	                	</td>
                   		             	</tr>
                   		         	</table>
                   		     	</td>
                  		  	</tr>
                		</table>
            		</td>
        		</tr>
    		</table>
		';

        return $html;
	}

	public function getRenderedContent(){
		//#content is to set reference to the visible content
		$domObjectForText = "$('#content #idpText_$this->language')[0]";
		$domObjectForLink = "$('#content #link_$this->language')[0]";
		return $this->getHtml_Top()
				.'<br/>'
				.$this->getHtml_EditIDPLink()
				.'<br/>'
				.$this->getEditIDPText()
				.'<div style="text-align:center;">
					<button class="buttons" style="margin: 16px;"
				 		onclick="saveIDP('.$this->bclassProduct->getProductID().', \''.$this->language.'\', '.$domObjectForText.', '.$domObjectForLink.')">'.Translate(436).'
				 	</button>
				 </div>';
	}


}
?>