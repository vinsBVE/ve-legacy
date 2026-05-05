<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewAbout/AbstractViewAbout.class.php');

class ViewInformationRequestForm extends AbstractView {

	protected $_visitor = false;
	protected $_listCat = false;

	public function __construct($l){
		$this->_language = $l;
	}

	protected function getElementData() {
		$query = "
			SELECT
				civilityId as MrMme,
				lastName as Nom,
				firstName as Prenom,
				company as Societe,
				adresse1,
				adresse2,
				adresse3,
				postalCode as CP,
				city as Ville,
				declaredCountryId as Pays,
				phoneNumber as Telephone,
				email as Email,
				businessDepartmentId as Service,
				employeePositionId as Fonction,
				businessSizeId as Effectif,
				businessSectorId as Activite,
				companyWebSite as WebSociete
			FROM
				RegistedVisitor
			WHERE
				ID = '".Application::getVisitor()->getIDV()."' ";
		$result = mysql_load_balanced_query($query);
		if ($result && mysql_num_rows($result) > 0){
			$this->_visitor =  mysql_fetch_row($result);
		}

	    require_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListUniverse/ElementListUniversesProducts.class.php');
		require_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListCategory/ElementListCategoryProducts.class.php');
	    $universesList = Application::createObject('ElementListUniversesProducts', array($this->_language));
		foreach($universesList->getDataList() as $index => $v){
			$catlist = Application::createObject('ElementListCategoryProducts', array($v['ID'], $this->_language));
			foreach($catlist->getCatListWithSplitline() as $data){
		  		$listCat[$data['ID']] = $data['title'];
		  	}
		}
		$this->_listCat = $listCat;

	}

	protected function initHtmlContent() {
            list($civility,$name,$prename,$company,$address1,$address2,$address3,$codepostal,$city,$country,$telephone,$email,$service,$function,$nbsalaries,$sector,$infosite,$webCompany) = $this->_visitor;
            if(!$country) {
			$country = Application::getCountryPrimaryName(Application::getVisitor()->getCountryId(),$this->_language);
	    }
	    if(!$service){
	    	$service = -1;
	    }
	    if(!$function){
	    	$function = -1;
	    }
		if(!$nbsalaries){
	    	$nbsalaries = -1;
	    }
		if(!$sector){
	    	$sector = -1;
	    }
		require_once(Application::getPathBeginning()."/scripts/Validator/Validator.class.php");
		new Validator();
		$html ='
			<div id="infoRequest">
			<form id="formEnvoi" method="post" action="https://'.make_url_site($this->_language,'www').'/scripts/ddp.php" name="formEnvoi" >
				<p align="center"><img src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/logo-about.gif" /></p>
	  			<p class= "intro">'.Translate(189).'</p>
	  			<div class ="interest" >
		  			<img src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/p-fleche.gif" alt="deco"/>&nbsp;<input type="checkbox" name="Presenter" value="Produit"  /> '.Translate(69).'<br/>
	      			<img src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/p-fleche.gif" alt="deco"/>&nbsp;<input type="checkbox" name="Banner" value="Pub"  /> '.Translate(66).'
	      		</div>
				<br/>
	    		<table class="form" cellspacing="0" cellpadding="4">
	    			<tr>
	    				<td class="tdtexte">&nbsp;</td>
	      				<td><span >'.translate(68) .'<img src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/p-rond.gif" class="rond" alt="deco" /> )</span></td>
					</tr>
					<tr>
						<td class="tdtexte">&nbsp;</td>
						<td width=290>
							<select size=1 name="civility">
	        					<option ';
		if ($civility == "256"){
			$html .='selected';
		}
		$html .=' value="256">'.Translate(256) .'</option>
								<option ';
		if ($civility == "320"){
			$html .='selected';
		}
	        $html .=' value="320">'.Translate(320) .'</option>
	        				</select>
	        			</td>
	    			</tr>
					<tr>
						<td class="tdtexte"><img src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/p-rond.gif" class="rond" alt="deco" /> '.Translate(110) .'</td>
						<td class="coldroite"><input name="prename" type="text"  value="'. $prename .'"/></td>
					</tr>
					<tr>
						<td class="tdtexte"><img src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/p-rond.gif" class="rond" alt="deco" />'. Translate(109) .'</td>
						<td class="coldroite"><input name="name" type="text"  value="'. $name .'"/></td>
					</tr>
					<tr>
						<td class="tdtexte"> '.Translate(120) .'</td>
						<td class="coldroite"><input name="ddp_function" type="text"  value=""/></td>
					</tr>
					<tr>
	      				<td class="tdtexte"><img src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/p-rond.gif" class="rond" alt="deco" /> '.Translate(111) .'</td>
	      				<td class="coldroite"><input name="company" type="text"  value="'.$company .'"/></td>
	    			</tr>
					<tr>
	        			<td class="tdtexte"><img src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/p-rond.gif" class="rond" alt="deco" /> '.Translate(291) .'</td>
	        			<td class="coldroite"><input name="web" type="text"  value="'.$webCompany.'"/></td>
	                </tr>
	    			<tr>
	      				<td class="tdtexte"><img src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/p-rond.gif" class="rond" alt="deco" />'.Translate(122).'</td>
	      				<td class="coldroite">
	                        <select size="1" name="cat" style="width:230px;">
	                                <option value="-1">'.Translate(105).'</option>';
		foreach ($this->_listCat  AS $id=>$catLib) {
        	if (mb_strpos($id, '-', 0, PROJECT_CHARSET)!==false)$id = '-1';
        	$html .='
	                                <option value="'.$id.'">'.$catLib.'</option>
			';
		}
		$html .='
	                        </select>
	                    </td>
	                </tr>

	    			<tr>
	      				<td class="tdtexte"><img src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/p-rond.gif" class="rond" alt="deco" /> '.Translate(112).'</td>
	      				<td class="coldroite"><input name="address1" type="text" style="width:230px;" value="'.$address1 .'"/></td>
	    			</tr>
	    			<tr>
	      				<td class="tdtexte">'.Translate(113) .'</td>
	      				<td class="coldroite"><input name="address2" type="text" style="width:230px;" value="'.$address2 .'"/></td>
	    			</tr>
	    			<tr>
	      				<td class="tdtexte">'.Translate(61) .'</td>
	      				<td class="coldroite"><input name="address3" type="text" style="width:230px;" value="'.$address3 .'"/></td>
	    			</tr>
	    			<tr>
	      				<td class="tdtexte"><img src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/p-rond.gif" class="rond" alt="deco" /> '.Translate(114) .'</td>
	      				<td class="coldroite"><input name="codepostal" type="text" style="width:230px;" value="'.$codepostal .'"/></td>
	    			</tr>
	    			<tr>
	      				<td class="tdtexte"><img src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/p-rond.gif" class="rond" alt="deco" /> '.Translate(115) .'</td>
	      				<td class="coldroite"><input name="city" type="text" style="width:230px;" value="'.$city .'"/></td>
	    			</tr>
	    			<tr>
	      				<td class="tdtexte"><img src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/p-rond.gif" class="rond" alt="deco" /> '.Translate(6) .'</td>
						<td class="coldroite">
		      				<select name="country" size="1" style="width:230px;">
		      					<option value="-1">....</option>';
		$listCountry = LibCountry::getCountryList(false,0);
		foreach($listCountry  as $id => $data){
			$html .='
							<option value="'.$data['ID'].'" ';
			if($country == $data['Text']){
				$html .='selected';
			}
			$html .=' >'.$data['Text'].' </option>';
		}
		$html .='
		      				</select>
		   				</td>
	    			</tr>
	    			<tr>
	      				<td class="tdtexte"><img src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/p-rond.gif" class="rond" alt="deco" /> '.Translate(116) .'</td>
	      				<td class="coldroite"><input NAME="telephone" TYPE="text" style="width:230px;" value="'.$telephone .'" /></td>
	    			</tr>
	                </tr>
	    			<tr>
	      				<td class="tdtexte"><img src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/p-rond.gif" class="rond" alt="deco" /> '.Translate(118) .'</td>
	      				<td class="coldroite"><input name="email" type="text" style="width:230px;" value="'.$email .'" />
							<input type="hidden" name="service" value="'.$service.'" />
							<input type="hidden" name="function" value="'.$function.'" />
							<input type="hidden" name="nbsalaries" value="'.$nbsalaries.'" />
							<input type="hidden" name="sector" value="'.$sector.'" />
	      				</td>
	    			</tr>
					<tr>
	        			<td class="tdtexte" style="height:45px;"><span style="font-size:7pt;">'.Translate(70) .'</span></td>
	        			<td class="coldroite"><input name="remark" type="text" style="width:230px;" /></td>
	      			</tr>
	    			<tr>
	      				<td class="tdtexte"><span style="font-size:7pt;">'.Translate(124) .'</span></td>
	      				<td class="coldroite">
	      					<select size="1" name="infosite" style="width:230px;">
	        					<option ';
		if (!$infosite){
			$html .='selected';
		}
		$html .=' value="-1">...</option>
	        					<option ';
		if ($infosite == 310){
			$html .='selected';
		}
		$html .='value="310">'.Translate(310) .'</option>
	        					<option ';
		if ($infosite == 311){
			$html .='selected';
		}
		$html .='value="311">'.Translate(311) .'</option>
	        					<option ';
	    if ($infosite == 312){
			$html .='selected';
		}
		$html .='value="312">'.Translate(312) .'</option>
	        					<option ';
	   	if ($infosite == 313){
			$html .='selected';
		}
		$html .='value="313">'.Translate(313) .'</option>
	        					<option ';
	    if ($infosite == 315){
			$html .='selected';
		}
		$html .='value="315">'.Translate(315) .'</option>
	        					<option ';
	    if ($infosite == 316){
			$html .='selected';
		}
		$html .='value="316">'.Translate(316) .'</option>
	        				</select>
	        			</td>
					</tr>
				</table>
				<input type="hidden" name="IDV" value="'.Application::getVisitor()->getIDV().'"/>
	    		<input type="hidden" name="l" value="'.Application::getLanguage().'"/>
	    		<input type="hidden" name="c" value="'.Application::getVisitor()->getCountryId().'"/>
	    		<br/>
				<input type="image"  src="'.LibUrl::getBaseUrl('img',$this->_language).'/2ai/send-'.Application::getLanguage().'.gif" style="border:0px;" value="'.Translate(175) .'" name="Send"/>
		</form>
		</div>

		';
		return $html;
	}

protected function includeJS(){
		parent::includeJS();
		$this->registerScriptFile('/scripts/form.js');
		$this->registerStartEval('ValideForm', '
			$("#formEnvoi").submit( function(){

		        //Validation prenom
		        if(!new Validator(document.formEnvoi.prename).isNotEmpty("' . Translate(92) . '")) return false;

		        //Validation nom
		        if(!new Validator(document.formEnvoi.name).isNotEmpty("' . Translate(91) . '"))    return false;

		        //Validation societe
		        if(!new Validator(document.formEnvoi.company).isNotEmpty("' . Translate(93) . '"))    return false;

		        //Validation web
		        var web_validator = new Validator(document.formEnvoi.web);
		        if(web_validator.isNotEmpty("' . Translate(1238) . '", ["http://", "https://"])){
		            if(!web_validator.web("' . Translate(762). '","HOME_PAGE"))  return false;
		        }else{
		            return false;
		        }

		        //Validation cat
		        if(!new Validator(document.formEnvoi.cat).isNotEmpty("' . Translate(105). '", ["-1"]))   return false;

		        //Validation adresse1
		        if(!new Validator(document.formEnvoi.address1).isNotEmpty("' . Translate(94) . '"))   return false;

		        //Validation codepostal
		        if(!new Validator(document.formEnvoi.codepostal).isNotEmpty("' . Translate(95) . '")) return false;

		        //Validation Ville
		        if(!new Validator(document.formEnvoi.city).isNotEmpty("' . Translate(96) . '"))  return false;

		        //Validation pays
		        if(!new Validator(document.formEnvoi.country).isNotEmpty("' . Translate(101) . '", ["-1"]))  return false;

		        //Validation Tel
		        if(!new Validator(document.formEnvoi.telephone).isNotEmpty("' . Translate(97) . '"))  return false;

		        //Validation Fax
		        if(!new Validator(document.formEnvoi.fax).isNotEmpty("' . Translate(98) . '"))    return false;

		        //Validation email
		        var email_validator = new Validator(document.formEnvoi.email);
		        if(email_validator.isNotEmpty("' . Translate(99) . '")){
		            if(!email_validator.email("' . Translate(100) . '", "DEFAULT_EMAIL"))  return false;
		        }else{
		            return false;
		        }

		        //Validation CheckBox
		        if(!new Validator(document.formEnvoi.Presenter).isChecked() && !new Validator(document.formEnvoi.Banner).isChecked()){
		            alert("' . Translate(371) . '");
		            return false;
		         }
	    	});
		');
	}

	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewOther/ViewAbout/ViewInformationRequestForm.tpl.css');
	}

}