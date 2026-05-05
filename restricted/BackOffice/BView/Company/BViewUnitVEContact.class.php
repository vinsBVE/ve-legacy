<?php
BackOffice::includeBFile('BView/BView.class.php');
/**Purpose: Creates the VE Contact View containing account executive contact and technical contact
 * 			Main Method: getRenderedContent
 */
class BViewUnitVEContact extends BView {
	protected $company;

	/**
	 * 
	 * @param $company         - Class BClassCompany
	 */
	public function __construct($company) {
		$this->ID = get_class($this);
		parent::__construct();	
		$this->company = $company;	
		$this->csm->registerHeadComplement('BViewUnitVEContact.IELower','
			<!--[if lt IE 8]>
				<style type="text/css">								
					#divContactComm, #divContactPress{	
						display:inline-block;
					}
				</style>
			<![endif]-->
		');					
	}


	public function getRenderedContent() {
		return $this->getHtml_SignatureTechnique();
	}
	
    /**
     * Returns Contact of account executive and technical 
     */
    function getHtml_SignatureTechnique(){
		global $s,$w, $SITE_ID;
        $SocieteAssoCom = $this->company->getCommercialName();
        $SocieteAssoTech = $this->company->getTechnicalName();
        $id_site = $SITE_ID;
        $width='75%';

        include_once(Application::getPathBeginning().'/restricted/FicheSociete.func.php');
        $signature_commercial = recup_signature($SocieteAssoCom,$s,$w,$_POST,$_GET,$id_site);
        $signature_technique = recup_signature($SocieteAssoTech,$s,$w,$_POST,$_GET,$id_site);

        $out = '
        		<!-- getHtml_SignatureTechnique() -->
        		<div id="VE_Sig">
        		<br/><br/>
        		<table style="padding-top: 0pt;width:'.$width.';" border="0" cellspacing="0" cellpadding="5" align="center">';

        		if($signature_commercial && $signature_technique){
        $out.= '
            		<tr>
                		<td align="left"><font color="#FFFFFF" size="2" align="left"><i>'.Translate(535).'</i></font></td>
                		<td style="width:10px;"></td>
                		<td align="left"><font color="#FFFFFF" size="2" align="left"><i>'.Translate(977).'</i></font></td>
            		</tr>
            		<tr valign="top">
                		<td align="center">
                    		<div id="divContactComm">
                        		<br/>'.$signature_commercial.'<br/><br/>
                    		</div>
                		</td>
                		<td style="width:10px"></td>
                		<td align="center">
                    		<div id="divContactPress">
                        		<br/>'.$signature_technique.'<br/><br/>
                    		</div>
                		</td>
                	</tr>';
        			}else{
       $out.= '
            		<tr>
                		<td align="center" style="background-color:#FFFFFF;">
                    		<font color="#000000" size="2">
                    		<br/>
                    		'.$signature_commercial.$signature_technique.'
                    		<br/><br/>
                   			 </font>
                		</td>
                	</tr>';
        			}
        $out.= '
        		</table>
        		<br/>
        		</div>
        		<!-- /getHtml_SignatureTechnique() -->';
        return $out;
    }
}
	
?>