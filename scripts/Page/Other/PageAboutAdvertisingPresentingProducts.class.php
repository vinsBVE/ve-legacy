<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageHtml.class.php');

class PageAboutAdvertisingPresentingProducts extends AbstractPageHtml {

	protected $_language;
	protected $_presentType ='';
	protected $_ddpFunction ='';
	protected $_IDV = '';
	protected $_C ='';
	protected $_civility = '';
	protected $_name = '';
	protected $_prename = '';
	protected $_company = '';
	protected $_web ='';
	protected $_cat ='';
	protected $_address1 ='';
	protected $_address2 ='';
	protected $_address3 ='';
	protected $_codepostal ='';
	protected $_city = '';
	protected $_country ='';
	protected $_telephone ='';
	protected $_fax ='';
	protected $_email ='';
	protected $_service ='';
	protected $_function ='';
	protected $_nbsalaries ='';
	protected $_sector ='';
	protected $_infosite ='';
	protected $_remark = '';

	public function init() {
		$this->_language = Application::getLanguage();
		if(Application::isSetRequestParameter('name')){
			$_presentType = array();
			if(Application::isSetRequestParameter('Presenter')){
				$_presentType[] = 'Produit';
			}
			if(Application::isSetRequestParameter('Banner')){
				$_presentType[] = "Pub";
			}
			$this->_presentType = implode(" ", $_presentType);
			if(Application::isSetRequestParameter('civility')){
				$this->_civility = Application::getRequestParameterValue('civility');
			}
			if(Application::isSetRequestParameter('prename')){
				$this->_prename = Application::getRequestParameterValue('prename');
			}
			if(Application::isSetRequestParameter('name')){
				$this->_name = Application::getRequestParameterValue('name');
			}
			if(Application::isSetRequestParameter('ddp_function')){
				$this->_ddpFunction  = Application::getRequestParameterValue('ddp_function');
			}
			if(Application::isSetRequestParameter('company')){
				$this->_company = Application::getRequestParameterValue('company');
			}
			if(Application::isSetRequestParameter('web')){
				$this->_web = Application::getRequestParameterValue('web');
			}
			if(Application::isSetRequestParameter('cat')){
				$this->_cat = Application::getRequestParameterValue('cat');
			}
			if(Application::isSetRequestParameter('address1')){
				$this->_address1 = Application::getRequestParameterValue('address1');
			}
			if(Application::isSetRequestParameter('address2')){
				$this->_address2 = Application::getRequestParameterValue('address2');
			}
			if(Application::isSetRequestParameter('address3')){
				$this->_address3 = Application::getRequestParameterValue('address3');
			}
			if(Application::isSetRequestParameter('codepostal')){
				$this->_codepostal = Application::getRequestParameterValue('codepostal');
			}
			if(Application::isSetRequestParameter('city')){
				$this->_city = Application::getRequestParameterValue('city');
			}
			if(Application::isSetRequestParameter('country')){
				$this->_country = Application::getRequestParameterValue('country');
			}
			if(Application::isSetRequestParameter('telephone')){
				$this->_telephone = Application::getRequestParameterValue('telephone');
			}
			if(Application::isSetRequestParameter('fax')){
				$this->_fax = Application::getRequestParameterValue('fax');
			}
			if(Application::isSetRequestParameter('email')){
				$this->_email = Application::getRequestParameterValue('email');
			}
			if(Application::isSetRequestParameter('service')){
				$this->_service = Application::getRequestParameterValue('service');
			}
			if(Application::isSetRequestParameter('codepostal')){
				$this->_codepostal = Application::getRequestParameterValue('codepostal');
			}
			if(Application::isSetRequestParameter('function')){
				$this->_function = Application::getRequestParameterValue('function');
			}
			if(Application::isSetRequestParameter('nbsalaries')){
				$this->_nbsalaries = Application::getRequestParameterValue('nbsalaries');
			}
			if(Application::isSetRequestParameter('sector')){
				$this->_sector = Application::getRequestParameterValue('sector');
			}
			if(Application::isSetRequestParameter('remark')){
				$this->_remark = Application::getRequestParameterValue('remark');
			}
			if(Application::isSetRequestParameter('infosite')){
				$this->_infosite = Application::getRequestParameterValue('infosite');
			}
			if(Application::isSetRequestParameter('IDV')){
				$IDV = Application::getRequestParameterValue('IDV');
				$this->IDV = is_encoded($IDV) ? idv_decode($IDV) : $IDV;
			}
			if(Application::isSetRequestParameter('l')){
				$this->_language = Application::getRequestParameterValue('l');
			}
			if(Application::isSetRequestParameter('c')){
				$this->_c = Application::getRequestParameterValue('c');
			}
		}
		parent::init();
	}

	protected function getHtmlBody() {
	    Application::getPage()->getCSM()->registerScriptJquery();
		Application::getPage()->getCSM()->registerScriptFile(array(
'/lib/jquery/ui/ui.core.js',
'/lib/jquery/ui/ui.dialog.js',
'/lib/jquery/plugins/jquery.ui.dialog.settings.js',
));
		if(Application::isSetRequestParameter('name')){
			if (Application::getVisitor()->getCountryId()!= $this->_country) {
				LibCookies::_SetCookie("c",$this->_country,time()+31536000,"/");
			}
			if ((Application::getCookieValue('cookie_nom') != mb_strtolower($this->_name, PROJECT_CHARSET) ) || (Application::getCookieValue('cookie_mail') != mb_strtolower($this->_email, PROJECT_CHARSET))) {

				LibCookies::_SetCookie("cookie_nom", mb_strtolower($this->_name, PROJECT_CHARSET), time()+31536000, "/");
				LibCookies::_SetCookie("cookie_email", mb_strtolower($this->_email, PROJECT_CHARSET), time()+31536000, "/");

				$query = "Select ID from Visiteur where Cle = '" .remove_accents(mb_strtolower("$this->_email|$this->_name"), PROJECT_CHARSET) ."'";
				$result = mysql_load_balanced_query($query,"www");
				if ($result && mysql_num_rows($result) > 0){
					$OldID = $this->_IDV;
					list($this->_IDV) = mysql_fetch_array($result);
					if($OldID)
						mysql_load_balanced_query("Update Histo set IDVisiteur = $this->_IDV where IDVisiteur = $OldID","www");
					$this->_IDV = check_idv($this->_IDV);
				}
			}
			if(!$this->_IDV){
				$this->_IDV = gen_idv();
			}
			//replace $country by its text value;
			$this->_country = Application::getCountryPrimaryName($this->_country,$this->_language);
			$query = '
				REPLACE INTO Visiteur (
					ID,
					DateDemande,
					MrMme,
					Nom,
					Prenom,
					Societe,
					adresse1,
					adresse2,
					adresse3,
					CP,
					Ville,
					Pays,
					Telephone,
					Fax,
					Email,
					Service,
					Fonction,
					Effectif,
					Activite,
					Sondage,
					Localisation,
					Langue,
					Cle,
					WebSociete
				)VALUES(
					"'.$this->_IDV.'",
					Now(),
					"'.$this->_civility.'",
					"'.$this->_name.'",
					"'.$this->_prename.'",
					"'.$this->_company.'",
					"'.$this->_address1.'",
					"'.$this->_address2.'",
					"'.$this->_address3.'",
					"'.$this->_codepostal.'",
					"'.$this->_city.'",
					"'.addslashes($this->_country).'",
					"'.$this->_telephone.'",
					"'.$this->_fax.'",
					"'.$this->_email.'",
					"'.$this->_service.'",
					"'.$this->_function.'",
					"'.$this->_nbsalaries.'",
					"'.$this->_sector.'",
					"'.$this->_infosite.'",
					"'.$this->_c.'",
					"'.$this->_language.'",
					"'.remove_accents(mb_strtolower($this->_email . '|' . $this->_name, PROJECT_CHARSET)) .'",
					"'.$this->_web.'"
				)';
			$queryVisitorInformation = '
				REPLACE INTO `VisitorInformation` (
					`IDV`,
					`VisInfIp`,
					`VisInfUserAgent`
				) VALUES (
					'.$this->_IDV.',
					"'.sprintf('%u', ip2long( Application::getServerValue('REMOTE_ADDR'))).'",
					"'.addslashes(Application::getServerValue('HTTP_USER_AGENT')).'"
				)';

			$r = mysql_load_balanced_query($query) & mysql_load_balanced_query($queryVisitorInformation);
			if(!$r){
                require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
                $to         = _SUPPORT_ . make_fin_url();
                $subject    = 'Erreur reg Visiteur';
                $html       = $query . "\n\n<br/><br/>" . $queryVisitorInformation;
                $text       = $query . ' : ' . mysql_error();
                $moreheader = 'From: www@2ai.com';
                $format     = 'HTML';
                mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
			}
			if($this->_web==""){
				$this->_web ="www.";
			}
			$query = '
				Insert into DDPOnLine (
					Type,
					Visiteur,
					Remarque,
					Web,Fonction,
					Cat
					)Values(
					" '.$this->_presentType.'",
					"'.$this->_IDV.'",
					"'.$this->_remark.'",
					"'.$this->_web.'",
					"'.$this->_ddpFunction.'",
					"'.$this->_cat.'")';
			if (!mysql_load_balanced_query($query,"www"))
			{
                require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
                $to         = _SUPPORT_ . make_fin_url();
                $subject    = 'PB sur DemandeDossierPublication';
                $html       = null;
                $text       = $query . ' : ' . mysql_error();
                $moreheader = NULL;
                $format     = 'TXT';
                mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
			}
			require_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewAbout/ViewSendFormResponse.class.php');
			$sendFormResponse = new ViewSendFormResponse($this->_language,null,null);
			$html = $sendFormResponse ->getRenderedContent();
			return $html;

		}
		else{
			require_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewAbout/ViewInformationRequestForm.class.php');
			$informationRequestForm = new ViewInformationRequestForm($this->_language);
			$html = $informationRequestForm ->getRenderedContent();
			return $html;
		}
	}

	/**
	 * @return string
	 */
	protected function getTitle(){
		if(Application::isSetRequestParameter('name')){
			$title = Translate(140, Application::getLanguage());
		}
		else{
			$title = Translate(64);
		}
		return $title;
	}
}
?>