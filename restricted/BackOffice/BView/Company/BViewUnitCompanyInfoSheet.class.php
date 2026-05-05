<?php
BackOffice::includeBFile('BView/BView.class.php');
/**Purpose: Creates the Company Info sheet View
 * 			Main Method: getRenderedContent
 */

class BViewUnitCompanyInfoSheet extends BView
{
	protected $company;

	/**
	 *
	 * @param $company         - Class BClassCompany
	 */
	public function __construct($company)
    {
		$this->ID = get_class($this);
		parent::__construct();
		$this->company = $company;
	}

	public function getRenderedContent() {
		return $this->getHtml_InfoSheet();
	}

	public function getHtmlCheck($flag){
		if($flag)
        	return "CHECKED";
        else
        	return "";
	}
    /**
     * Returns html presenting general information on the record (contact, trade association, etc. ...)
     */
    function getHtml_InfoSheet(){
		$mainContact = $this->company->getMainContactInfo();
		$newsContact = $this->company->getNewsContactInfo();
		$exc_mail    = $this->company->getNoNewsMail();
        $comm 		 = $this->company->getCommercialName();
        $coef                   = $this->company->getRating();
        $modif                  = $this->company->getLastModificationDate();
        $IDPFrame               = $this->company->getFrame();
        $verrouillageSuggestion = $this->company->getIsLockedSuggestion();
        if(($exc_mail==0))
        	$exc_html = "NON";
        else
        	$exc_html = "OUI";

        $html = '
        <!-- getHtml_InfoSheet() -->
        <div class="titre">'.Translate(1996,Application::getLanguage()).'</div><br />
        <div style="width:60%;position:relative;">
        <div '.BView::getHelpZoneBalise('droiton', 'infosficheglobal').'>
        <table border="0" style="width:100%;">
            <tr>
                <td style="text-align:center;width:100%;">
                    <table border="1" style="border-collapse:collapse;border-color:#000000;width:100%;">
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">'.Translate(2012,Application::getLanguage()).'&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;'.$mainContact['FullName'].'</font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">'.Translate(299,Application::getLanguage()).'&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;'.$mainContact['Email'].'</font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">'.Translate(493,Application::getLanguage()).'&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;'.$mainContact['MailFormat'].'</font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">'.Translate(2013,Application::getLanguage()).'&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;'.$exc_html.'</font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">'.Translate(116,Application::getLanguage()).'&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;'.$newsContact['Telephone'].'</font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">'.Translate(2014,Application::getLanguage()).'&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;'.$comm.'</font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">'.Translate(2015,Application::getLanguage()).'&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;'.$coef.'</font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">'.Translate(2016,Application::getLanguage()).'&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;'.$modif.'</font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info">
                                <font size="2">'.Translate(2018,Application::getLanguage()).' '.Application::getSiteId().'&nbsp;</font>
                            </td>
                            <td style="width:40%;text-align:left;">
                                <div '.BView::getHelpZoneBalise('droiton', 'infosajoutframe', array('position'=>'relative')).'>
                                &nbsp;&nbsp;<input type="checkbox" value="1" id="IDPFrame" name="company_Frame" '.$this->getHtmlCheck($IDPFrame).' onclick="set_data_checkbox(this);"/>
                                 </div>
                            </td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info">
                               '.Translate(2019,Application::getLanguage()).'&nbsp;
                            </td>
                            <td style="width:40%;text-align:left;">
                                &nbsp;&nbsp;<input type="checkbox" value="1" id="verrouillageSuggestion" name="company_IsLockedSuggestion" '.$this->getHtmlCheck($verrouillageSuggestion).' onclick="set_data_checkbox(this);"/>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        </div>
        </div>
        <!-- /getHtml_InfoSheet() -->
        ';

        return $html;
    }


}

?>