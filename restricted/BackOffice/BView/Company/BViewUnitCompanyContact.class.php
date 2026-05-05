<?php
BackOffice::includeBFile('BView/BView.class.php');
/**Purpose: Creates the Comapny Contact View containing Company contact personnel
 * 			Main Method: getRenderedContent
 */
class BViewUnitCompanyContact extends BView {
	protected $company;

	/**
	 *
	 * @param $company         - Class BClassCompany
	 */
	public function __construct($company) {
		$this->ID = get_class($this);
		parent::__construct();
		$this->company = $company;
		$possibleMr = array();
		$possibleMme = array();
		foreach(Application::getAllLanguage() as $aLanguage){
			$possibleMr[] = Translate(320, $aLanguage);
			$possibleMme[] = Translate(256, $aLanguage);
		}
		$this->csm->registerHeadVar('HeadGlobalJsVar_possibleMr',$possibleMr);
		$this->csm->registerHeadVar('HeadGlobalJsVar_possibleMme',$possibleMme);
		$this->csm->registerStartEval('BViewUnitCompanyContact','
			function validate_contact() {
				//getting contact fields
				var contactFields = new Object();
				contactFields.mrMme = document.getElementById("mrMmeModif");
				contactFields.prenom = document.getElementById("prenomModif");
				contactFields.nom = document.getElementById("nomModif");
				contactFields.email = document.getElementById("mailModif");
				//creating ajax objects
				var contactInfo = new Object();
				contactInfo.idSociete = defaultParameters.s;
				contactInfo.passSociete = defaultParameters.w;
				contactInfo.mrMme = contactFields.mrMme.options[contactFields.mrMme.selectedIndex].value;
				contactInfo.prenom = contactFields.prenom.value;
				contactInfo.nom = contactFields.nom.value;
				contactInfo.email = contactFields.email.value;
				var parameters = {contactInfo : toJsonString(contactInfo)};// json encode

				var updateUrl = "FicheSociete_majContactModif.php";

				var callback = function(response) {
					if (feedback_animation) {
						feedback_animation(\'mailModif\', true);
					}
				};
				get("Product-updateContact", parameters, callback, null, false);
			}
		');
	}

	public function getRenderedContent() {
		return $this->getHtml_ValiderModification();
	}

    function getHtml_SalutationOption($mrMme){
    	// Construction d'une liste déroulante Mr/Mme localisée
    	// On est obligé de récupérere toutes les valeurs possible dans
    	// toutes les langues car la valeur est stockée textuellement dans le
    	// champs de la table access. Il faut donc comparer à toute
    	// les valeurs possibles pour savoir lequel est le bon.

    	$html ='';
   		foreach (array(320, 256) as $mrMmeIdDico) {
        	$possibleMrMmeValues = array();
        	foreach (Application::getAllLanguage() as $aLanguage) {
            	$possibleMrMmeValues[] = Translate($mrMmeIdDico, $aLanguage);
            }
            $mrMmeValue = Translate($mrMmeIdDico);
            $html.='<option value="' . $mrMmeValue . '"';
            if (in_array($mrMme, $possibleMrMmeValues)) {
            	$html.=' selected="selected"';
            }
            $html.= ">" . $mrMmeValue . '</option>' . "\n";
         }

         return $html;

    }

    /**
     * Returns html code allowing the customer to validate changes
     *
     * @return string (code html)
     */
    function getHtml_ValiderModification(){

    	global $s, $w;
        $langue             = Application::getLanguage();
        $technicalContactInfo = $this->company->getTechnicalContactInfo();

        $mrMmeModif         = $technicalContactInfo['MrMme'];
        $prenomModif        = $technicalContactInfo['Prenom'];
        $nomModif           = $technicalContactInfo['Nom'];
        $mailModif          = $technicalContactInfo['Email'];

        $StatutCom_societe  = $this->company->getStatus();
        $interface_di       = isVeUser($this->w);
        $larg_tab			= "100%";

        // Pre-calculation of some html property depending on the status degraded or not
        if (Permissions::getPermission('CAN_UPDATE_BACK_OFFICE', $StatutCom_societe) or isVeUser($this->w)) {
           $defaultDisabled = '';
           $modifFicheOnBlurAction = ' onChange="validate_contact()"';
        }
        else {
            $defaultDisabled = ' disabled="disabled"';
            $modifFicheOnBlurAction = '';
        }
		$misc = new BViewUnitCompanyMiscellaneous($this->company);
        $html='
        		<!-- getHtml_ValiderModification() -->
        			<table style="border: 1px solid #808080" cellpadding="2" cellspacing="0" width="'.$larg_tab.'">
            			<tr>
                			<td colspan="2" align="center"><br>
                    			<font color="#808080">'.Translate(673,$langue).'</font><br><br>
                    		</td>
            			</tr>
            			<tr>
                 			<td align="right">
                     			&nbsp;&nbsp;
                 			</td>
                 			<td align="left">
                     			<select size="1" name="mrMmeModif" id="mrMmeModif" '.$modifFicheOnBlurAction.$defaultDisabled.' >
                            '.$this->getHtml_SalutationOption($mrMmeModif).'
                     			</select>
                 			</td>
            			</tr>
            			<tr>
                 			<td align="right" width="45%">
                     			'.Translate(110, $langue).'&nbsp;&nbsp;
                 			</td>
                 			<td align="left">
                     			<input  type="text"
                             		name="prenomModif"
                             		id="prenomModif"
                             		value="'.$prenomModif.'"
                             		size="25"
                             		'.$modifFicheOnBlurAction.$defaultDisabled.'
                     			>
                 			</td>
            			</tr>
            			<tr>
                 			<td align="right">
                     			'.Translate(109, $langue).'&nbsp;&nbsp;
                 			</td>
                 			<td align="left">
                     			<input  type="text"
                             		name="nomModif"
                             		id="nomModif"
                             		value="'.$nomModif.'"
                             		size="25"
                             		'.$modifFicheOnBlurAction.$defaultDisabled.'
                     			>
                 			</td>
            			</tr>
            			<tr>
                 			<td align="right">
                     			'.Translate(299, $langue).'&nbsp;&nbsp;
                 			</td>
                 			<td align="left">
                     			<input  type="text"
                             		name="mailModif"
                             		id="mailModif"
                             		value="'.$mailModif.'"
                             		size="30"
                             		'.$modifFicheOnBlurAction.$defaultDisabled.'
                     			>
                 			</td>
            			</tr>
            			<tr>
            			    <td style="padding:8px;" colspan="2" align="center">
                     			'.$misc->getValidate_Modification_Button().'
                    		</td>
            			</tr>
            			<tr>
                			<td style="padding:8px;" colspan="2" align="center">
                     			'.$misc->getCancelChangesButton().'
                    		</td>
            			</tr>
        			</table>
       				 <br />
       			 <!-- /getHtml_ValiderModification() -->';

                 return $html;
  	}


}

?>
