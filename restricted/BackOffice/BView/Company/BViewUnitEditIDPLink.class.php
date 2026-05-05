<?php
BackOffice::includeBFile('BView/BView.class.php');
BackOffice::includeBFile('BClass/Modifiable/BClassProduct.class.php');
/**
 * Simple Edit IDPLink for Client
 *
 */
class BViewUnitEditIDPLink extends BView {
	private $product;

	var $Photo;			//product photo
	var $Titre;			//product description
	var $language;		//language
	var $ID;			//product_ID

	public function __construct($product_ID, $language){
		parent::__construct();
		$product = new BClassProduct($product_ID);

		try {
            $strSmallMainPictureUrl = LibUrl::getUrlBackOfficeProductPicture($product->getMainPicture('pp'));
        } catch (Exception $e) {
            $strSmallMainPictureUrl = $product->getNoImage('pp');
        }

		$this->Photo 		= $strSmallMainPictureUrl;
		$this->Titre 		= $product->getName($language);
		$this->language		= $language;
		$this->ID			= $product_ID;
		$this->IDPLink 		= $product->getLink($language);
		$this->csm->registerScriptFile('/restricted/BackOffice/BPage/Product/BPageProduct.js');
		$this->csm->registerStyle('bodyStyle', 'body{background-color:'.Application::getSiteBgColor().';text-align:center;}');
		$this->csm->registerEndEval('BViewUnitEditIDPLink',"
			var old_submit = document.getElementById('FormID').onsubmit;
			function Valide_modif_link(elem_to_save, product_id, language) {
				var status = 'no';
				var url = elem_to_save.value;
				if (url != '') {
					x = url.indexOf('http://', 0);
					y = url.indexOf('https://', 0);
					if (x == -1 && y == -1) {
						elem_to_save.value = 'http://' + url;
					}
					status = 'ok';
				}

				window.opener.$('.productdetail_'+product_id).each(
					function()
	    			{
						$(this).find('#img_www_'+product_id+'_'+language).attr('src','".LibUrl::getBaseUrl('img',$this->language)."/2ai/www-'
						+ status + '.gif');
						$(this).find('#idp_' + product_id + '_' + language).val(elem_to_save.value);
	    			}
				);
                varclosed = document.createElement('input');
                varclosed.setAttribute('name', 'varclosed');
                varclosed.setAttribute('type', 'hidden');
                varclosed.setAttribute('value', 'true');
                document.getElementById('FormID').appendChild(varclosed);

				document.getElementById('FormID').onsubmit = old_submit;
				document.getElementById('FormID').submit();
			}
		");
        $this->csm->registerScriptFile('/scripts/links_utils.js');
	}

	public function getRenderedContent(){
		$html = "
	<table cellspacing=\"0\" cellpadding=\"0\" style=\"width:100%;border:0px;\">
		<tr>
			<td style=\"vertical-align:top;\">
				<p style=\"text-align:center;font-face:verdana,arial,sans-serif;color:#FFFFFF;size:10px;\">".Translate(1074)."</p>
				<table style=\"width:326px;border-collapse:collapse;margin:auto;\" bordercolor=\"#111111\" cellpadding=\"3\" cellspacing=\"0\">
					<tr>
						<td style=\"width:42px;background-color:#FFFFFF;\" colspan=\"3\" rowspan=\"3\">
							".$this->renderImage($this->Photo,'style="width:42px;height:42px;"')."
						</td>
						<td style=\"width:274px;background-color:#FFFFFF;font-family:verdana,arial,sans-serif;font-size:12px;text-align:left;\" colspan=\"3\" rowspan=\"3\">".$this->Titre."</td>
					</tr>
				</table>
      			<p style=\"text-align:center;font-face:verdana,arial,sans-serif;color:#FFFFFF;size:10px;\">".Translate(1073)."</p>
	      	</td>
    	</tr>
	</table>
	<br/>
	<table style=\"background-color:#FFFFFF;width:100%;height:60px;border:0px;border-collapse: collapse;\" cellspacing=\"0\" cellpadding=\"2\">
		<tr>
			<td style=\"width:7%;\">
				".$this->renderFlag($this->language,'',true)."
			</td>
			<td style=\"width:81%;background-color:#F3F3F3;\">
        	    <input id=\"idp_".$this->ID."_".$this->language."\" style=\"color: #0000ff\" size=\"85\" value=\"".$this->IDPLink."\" name=\"ElementProduct[Modification][".$this->language."][".$this->ID."][IDPLien".$this->language."]\"/>
            	<input type=\"hidden\"   id=\"oold_idp_".$this->ID."_".$this->language."\"
                	   value=\"".$this->IDPLink."\"
             	       name=\"ElementProduct[Modification][".$this->language."][".$this->ID."][oold_IDPLien".$this->language."]\"/>
			</td>
			<td style=\"text-align:center;width:14%;vertical-align:middle;\">
				<table style=\"border:0px;\" cellpadding=\"0\" cellspacing=\"0\">
					<tr>
						<td style=\"text-align:center;vertical-align:bottom;\">
							<br/>
							".$this->renderButton16('search',' onclick="open_link(\'idp_'.$this->ID.'_'.$this->language.'\');"')."
						</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
	<div style=\"text-align:center;color:#FFFFFF;width:80%;margin-top:20px;padding:3px;border:1px solid #FFFFFF;margin-left:auto;margin-right:auto;\">" . Translate(1241) . "</div>";
		return $html;
	}

}
?>