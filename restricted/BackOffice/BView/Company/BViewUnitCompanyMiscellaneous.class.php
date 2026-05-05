<?php
BackOffice::includeBFile('BView/BView.class.php');

include_once(Application::getPathBeginning().'/restricted/Degrade.func.php');
/**Purpose: To create the funtionaility at the bottom of the Droit on interface
 *  -renders the bottom portion of Technical interface(including BViewUnitKWRefManagement and BViewUnitCompanyInfoSheet)
  	-handles the html code for
  		1.Vider les IDP de tous les produits -> function getHtml_ClearIdp
  		2.Listing des définitions / cat	  -> function getHtml_DefinitionsProduits
  		3.Liens CAD							 -> function getHtml_CadLink
  		4.Code HTML VirtualExpo				 -> function getHtml_CodeHtmlDi
  		5.Special characters				 -> function getHtml_specialChar
  		6.cancel validation				  -> function getHtml_CancelModification
 */

class BViewUnitCompanyMiscellaneous extends BView {

	protected $company;

	/**
	 *
	 * @param $company		 - Class BClassCompany
	 */
	public function __construct($company) {
		$this->ID = get_class($this);
		parent::__construct();
		$this->includeFiles(__FILE__,false,true);
		$this->company = $company;
		$this->csm->registerScriptFile('/restricted/BackOffice/BView/Company/BViewUnitFloatingBar.js');
	}


	public function getRenderedContent() {
		$toDisplay = array('getHtml_ClearIdp','getHtml_DefinitionsProduits','getHtml_ManagementKWRef','getHtml_CadLink', 'getHtml_CodeHtmlDi','getHtml_CompanyInfo');
        $html = '';
		foreach($toDisplay as $method){
			$html.='<div style="border-bottom: 1px solid grey;"></div><br />'.$this->{$method}().'<br />';
		}
		return $html;
	}

	/**
	 * Returns html code to clear all idp type (txt or www) and language
	 */
	public function getHtml_ClearIdp(){
		$flags='';
		$emptyTXT='';
		$emptyWWW='';
		foreach($this->getOrderedLanguages(TRUE) as $lg){
			$flags.='
							<td>'.$this->renderFlag($lg,'',true).'</td>';
			$emptyTXT.='
							<td><input type="checkbox" name="clearIDPs" id="IDPTexte_'.$lg.'" /></td>';
			$emptyWWW.='
							<td><input type="checkbox" name="clearIDPs" id="IDPLien_'.$lg.'"/></td>';
		}
		$out='
		<!-- getHtml_ClearIdp() -->
		<br />
		<a class="titre" name="vider_idp">'.Translate(1997).'</a>
		<br />
		<br />
		<div '.BView::getHelpZoneBalise('droiton', 'infoszonevideidp').'>
		<table>
			<tr>
				<td>'.Translate(1997).'</td>
				<td>
					<table id="clear_idp_checkboxes" border="1" style="border-collapse:collapse;border-color:#F0F0F0" >
						<tr>
							<td></td>'.$flags.'
						</tr>
						<tr>
							<td>'.$this->renderImage('2ai/txt-ok.gif').'</td>'.$emptyTXT.'
						</tr>
						<tr>
							<td>'.$this->renderImage('2ai/www-ok.gif').'</td>'.$emptyWWW.'
						</tr>
					</table>
				</td>
				<td><input type="button" onclick="clear_idp();" value="'.Translate(1998).'"/></td>
			</tr>
		</table>
		</div>
		<!-- /getHtml_ClearIdp() -->';
		return $out;
	}

	/**
	 * Returns html code allowing access the pop-up definitions categorized
	 */
	public function getHtml_DefinitionsProduits(){
		$out='
		<!-- getHtml_DefinitionsProduits() -->
		<br />
		<div class="titre">'.Translate(1999).'</div>
		<br />
		<div '.BView::getHelpZoneBalise('droiton', 'infoslistedefinitionflag').'>
		<table colspadding="0" cellspacing="0" border="0">
			<tr>';
		foreach ($this->getOrderedLanguages() as $language ){
			$url = 'FicheSociete_ListingCat.php?s=' . $this->company->getCompanyID() . '&langue='.$language;
			$out.='
				<td>
					'.$this->renderFlag($language, 'onclick="window.open(\''.$url.'\')"').'
				</td>';
		}
		$out.='
			</tr>
		</table>
		</div>
		<!-- /getHtml_DefinitionsProduits() -->';
		return $out;
	}

	/**
	 * Return Html code for keyword position in google
	 */
	public function getHtml_ManagementKWRef(){
		BackOffice::includeBFile('BView/Company/BViewUnitKWRefManagement.class.php');
		$kwMangement = new BViewUnitKWRefManagement($this->company);
		return $kwMangement->getRenderedContent();
	}

	/**
	 * Returns html code representing the link CAD associated with the client
	 * @param $includeTitle - to include title or not
	 */
	public function getHtml_CadLink($includeTitle = true){
		$lienCAD = htmlentities(stripslashes($this->company->getCADLink()), ENT_COMPAT, PROJECT_CHARSET);
		if($includeTitle)
			$title = '<div class="titre">'.Translate(2000).'</div><br /> ';
		else
			$title = '';

		$html = '
			<!-- getHtml_CadLink() -->
			<div '.BView::getHelpZoneBalise('droiton', 'infoslienimgcad').'>
			<div>
				'.$title.'
				'.$this->renderImage('2ai/lien-cad.gif').'
				<input type="text" name="company_CADLink" id="company_CADLink" size="90" onkeypress="keypress_enter(event, this);" onblur="set_data(this);" value="'.$lienCAD.'" />
				'.$this->renderButton16('search',' onClick="open_link(\'company_CADLink\');"').'
			</div>
			</div>
			<!-- /getHtml_CadLink() -->
			';

		return $html;

	}


	/**
	 * Get html with html code injected by DI
	 */
	public function getHtml_CodeHtmlDi(){
		$html ='
		<!-- getHtml_CodeHtmlDi() -->
		<div class="titre">'.Translate(2003).'</div><br />
		<div '.BView::getHelpZoneBalise('droiton', 'infoszonecodehtmlve').'>
		<div>
		<table border="0">
			<tr>
				<td colspan="3" align="center">
					<font color="#C0C0CA"><i>' . getSpecialCharacters() . '</i></font>
				</td>
			</tr>
			<tr>
				<td colspan="3" align="center">
				<font color="#C0C0CA"><i>&lt;a href=http://www.xxxx.com target=_blank&gt;www.xxxx.com&lt;/a&gt;</i></font>
				</td>
			</tr>';
		foreach ($this->getOrderedLanguages() as $language ){
			$html.='
			<tr>
				<td style="text-align:center;width:24px;">
					'.$this->renderFlag($language,'',true).'
				</td>
				<td align="left">
					<textarea cols="110" rows="5" onkeypress="keypress_enter(event, this, true);" onblur="set_data(this, \''.$language.'\');" id="vehtmlcode_'.$language.'" name="company_VEHTMLCode" class="text_'.$language.'">
						' . html_entity_decode($this->company->getVEHTMLCode($language), ENT_COMPAT, PROJECT_CHARSET) . '
					</textarea>
				</td>
			</tr>';
			}
		$html.='
		</table>
		</div>
		</div>
		<!-- /getHtml_CodeHtmlDi() -->';

		return $html;

	}

	public function getHtml_CompanyInfo(){
		BackOffice::includeBFile('BView/Company/BViewUnitCompanyInfoSheet.class.php');
		$info = new BViewUnitCompanyInfoSheet($this->company);
		return $info->getRenderedContent();
	}

	public function getHtml_linkFormat(){
		return '
			<div style="color:#C0C0CA; font-style: italic;">
				&lt;a href=http://www.xxxx.com target=_blank&gt;www.xxxx.com&lt;/a&gt;
			</div>
		';
	}

	/**
	 * Returns html code allowing the customer to cancel changes
	 */
	public function getHtml_CancelModification(){
		$html = '
			<div style="width: 100%;padding-top: 8px;padding-bottom:8px; background-color:#FFFFFF; border:1px solid #C0C0C0; text-align: center; ">
				<div style="color: #808080; padding: 8px;">
					'.Translate(673).'
				</div>';
		if( !BackOffice::isOutSourcer() ){
			$html .= '
				<div style="padding: 8px;">
					'.$this->getValidate_Modification_Button().'
				</div>
				<div style="padding: 8px;">
					'.$this->getCancelChangesButton().'
				</div>
			';
		}
		return $html.'
			</div>
		';
	}

	public function getCancelChangesButton(){
		return '<a class="blue_button" href="'."javascript: frameMessage('confirm','".Translate(734)."',function(){cancelChanges();});".'">'.Translate(734).'</a>';
	}

	/**
	 * Returns html code customer to confirm finished modification
	 */
	public function getValidate_Modification_Button(){

		$onclick = "javascript:prior_to_saveCompanyInfo(3);";

		if(BackOffice::isClient() || BackOffice::isCommercial()){
			$onclick = "javascript:checkMandatoryField(3);";
		}

		$html = '
				<a class="blue_button" onclick="'.$onclick.'">'.Translate(720).'</a>
		';

		return $html;
	}

}

?>
