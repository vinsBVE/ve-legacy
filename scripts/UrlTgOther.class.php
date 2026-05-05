<?php
require_once(Application::getPathBeginning().'/scripts/UrlTg.class.php');

/**
 * Manage simple URLs
 */
class UrlTgOther extends UrlTg {

    /**
     * @param string $key
     * @param array $args [optional]
     * @param string $l [optional]
     * return string
     */
    public function get($key, $args = array(), $l = ''){
		if(empty($l)){
			$l = Application::getLanguage();
		}
        switch($key){
            // On conserve cette clé pour la construction vers la nouvelle route JAVA.
            case 'watch':
                return $this->_transform('/mailing/subscribe.html', $args);
            case 'xml':
                return $this->objUrl->url;
			case 'sitemap':
				return '/sitemap.xml';
            default :
                return false;
        }
    }

    /**
     * @theme retourne le chemin du script traitant l'url
     * @return string
     */
    public function getScript(){
        $ar_scripts = array(
			"sitemap_index"  				=> "Other/PageOtherSitemapIndex.class.php",
			"sitemap"  						=> "Other/PageOtherSitemap.class.php",
			"Captcha" 						=> "Other/Captcha/PageCaptcha.class.php",
	        "PresentingProducts" 			=> "Other/PageAboutAdvertisingPresentingProducts.class.php",
        	"CGV"							=> "Other/PageOtherCGV.class.php",
        	"CGVPDF"						=> "Other/PageOtherCGVPDF.class.php",
        	"CGVHTML"						=> "Other/PageOtherCGVHTML.class.php",
	        "Demande" 						=> "/scripts/Demande.php",
	        "DemandeTypeVis" 				=> "/scripts/DemandeTypeVis.php",
	        "DemandeOk" 					=> "/scripts/DemandeOK.php",
	        "DemandeOkTel" 					=> "/scripts/DemandeOKTel.php",
	        "DemandeDossierPublication" 	=> "/scripts/DemandeDossierPublication.php",
	        "sniffedFormPrefilling" 		=> "Other/PageSniffedFormPrefilling.class.php",
			"ScamHelp" 						=> "Other/PageOtherAvoidScamHelp.class.php",
	        "RequestRecap" 					=> "Other/PageRequestRecap.class.php",
	        "ShowRequest"					=> "Page/Other/PageShowVisitorRequest.class.php",
	        "localisation" 					=> "/scripts/Loc.php",
	        "getStatImg"						=> "/Other/PageOtherGetStatImg.class.php"
        );
        return isset($ar_scripts[$this->objUrl->getKey()]) ? $ar_scripts[$this->objUrl->getKey()] : false;
    }

	/**
	 * @return string
	 */
    public function getFilePathEnd()
    {
        $ar_scripts = array(
			"sitemap_index"  		=>  "Other/PageOtherSitemapIndex.class.php",
			"sitemap"  				=> 	"Other/PageOtherSitemap.class.php",
			"CGV"					=>	"Other/PageOtherCGV.class.php",
			"CGVPDF"				=>	"Other/PageOtherCGVPDF.class.php",
			"CGVHTML"				=>	"Other/PageOtherCGVHTML.class.php",
	        "PresentingProducts" 	=> 	"Other/PageAboutAdvertisingPresentingProducts.class.php",
	        "sniffedFormPrefilling" =>  "Other/PageSniffedFormPrefilling.class.php",
			"Captcha"				=>	"Other/Captcha/PageCaptcha.class.php",
	        "ScamHelp" 				=>  "Other/PageOtherAvoidScamHelp.class.php",
	        "RequestRecap" 			=>  "Other/PageRequestRecap.class.php",
	        "ShowRequest"			=>  "Other/PageShowVisitorRequest.class.php",
        	"robots"				=>	"Other/PageOtherRobots.class.php",
        	"crossdomain"			=> 	"Other/PageXmlOtherCrossDomain.class.php",
			'xml'					=>	"PageEmptyDefault.class.php",
			"getStatImg"			=> 	"/Other/PageOtherGetStatImg.class.php",
        );
        return isset($ar_scripts[$this->objUrl->getKey()]) ? $ar_scripts[$this->objUrl->getKey()] : false;
    }

    /**
     * @param string $key
     * @return string
     */
    public function getPrefix($key){
        $prefix = 'www';
        switch($key){
			case 'sitemap' :
			case 'sitemap_index' :
            	$prefix = $this->_determineUrlPrefix();
                break;
            case 'xml' :
            	$prefix = $this->_determineUrlPrefix();
            	break;
            case 'robots' :
            case 'Demande' :
            case 'DemandeOkTel' :
            case 'DemandeOk' :
            case 'DemandeTypeVis' :
				$prefix = $this->_determineUrlPrefix();
                break;
            default :
                $prefix = 'www';
                break;
        }
        return $prefix;
    }

	/**
	 * @return string
	 */
	protected function _determineUrlPrefix(){
		if(Application::isSetServerVariable('HTTP_HOST')){
			$host = Application::getServerValue('HTTP_HOST');
			$finUrl = make_fin_url(Application::getLanguage(), Application::getSiteId());
			$findZoneRegexp = '/^(?:[^\.]*\.)?([^\.]*)\.' . $finUrl . '$/';
			preg_match($findZoneRegexp, $host, $tokens);
			if(isset($tokens[1])){
				$zone = $tokens[1];
				if(in_array($zone, array('admin', 'www', 'pdf', 'news', 'img', 'video', 'classified'))){
					$prefix = $zone;
				}
				else{
					$prefix = 'www';
				}
			}
		}
		return $prefix;
	}

    /**
     * @return string
     */
    public function getContext(){
        $ar_context = array(
	        'PresentingProducts' 		=> '2ai',
	        'Demande' 					=> '2ai',
	        'DemandeTypeVis' 			=> '2ai',
	        'DemandeOk' 				=> '2ai',
	        'DemandeOkTel' 				=> '2ai',
	        'DemandeDossierPublication' => '2ai',
	        'sniffedFormPrefilling' 	=> '2ai',
	        'localisation' 				=> 'Localisation',
        );
        return isset($ar_context[$this->objUrl->getKey()]) ? $ar_context[$this->objUrl->getKey()] : false;
    }
}
?>