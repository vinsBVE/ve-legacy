<?php
require_once(Application::getPathBeginning().'/restricted/lib/LibString.class.php');
require_once(Application::getPathBeginning().'/scripts/Validator/Validator.class.php');

/**
 * /!\ Warning : this class doesn't take the place of UrlTool.
 *
 * LibUrl class is used for url manipulation.
 */
class LibUrl
{

    /**
     * Gestion des extensions des Catalogs.
     *
     * @var array
     */
    static private $_catalogExtension = array('' => '', 'b' => 'b', 'p' => 'p', 'm' => 'm', 'mg' => 'mg');


    /**
     * Gestion des extensions.
     *
     * @var array
     */
    static private $_sizeTestExtension = array('pp' => 'pp', 'p' => 'p', 'm' => 'm', 'g' => 'g' , 'vo' => 'vo', 'm2' => 'm2', 'mg' => 'mg', 'pc' => 'pc');

    /**
	 * Return an unreadable url for google, use those urls with the jquery plugin "hrefizer"
	 * @param string $url
	 */
	public static function getJsUrl($url){
		//replace the url reconizables characters + the "&"
		$url = str_replace('&amp;', '&', $url);
		$url = str_replace(array('&', '.', '/'), array('$', '@', '|'), $url);
		//Spliting the string in groups of 3 characters and reverse the groups order
		$splittedArray = array_reverse(str_split($url, 3));

                foreach ($splittedArray as $k => $s) {
                    $splittedArray[$k] = rawurlencode($s);
                }

		//Recompose the string
		$url = implode('!', $splittedArray);

		return $url;
	}

	/**
	 * Returns traited string for url inclusion.
	 * @param string $url - The text to include in url
	 * @return string
	 * @static
	 * @access public
	 */
	public static function urlTextEncode($str) {
		$str = stripslashes($str);
		$str = LibString::removeAccents($str, false, false);
		$str = preg_replace(array('/ß/', '/&nbsp;/', '/[^a-z0-9§-]+/i', '/§/', '/[\s-]+/'), array('ss', '', ' ', '', '-'), $str);
		$str = mb_strtolower(trim($str, '-'), PROJECT_CHARSET);
		return $str;
	}

	/**
	 * Returns the base of url.
	 * @see make_url_site()
	 * @param string $type
	 * @param string $lang
	 * @return string
	 */
	public static function getBaseUrl($type = 'www', $lang = null) {
		if(!Validator::isValidLanguage($lang)) {
			$lang = Application::getLanguage();
		}
		$url = 'https://' . make_url_site($lang, $type);
		if($type == 'img') {
			$url .= '/images_'.Application::getSiteId();
		}
		return $url;
	}

    /**
	 * Return the base of url of Subdomain img.
	 * @see make_url_site()
	 * @param string $lang
	 * @return string
	 */
	public static function getBaseUrlVeNg($lang = null) {
		if(!Validator::isValidLanguage($lang)) {
			$lang = Application::getLanguage();
		}

        return 'https://'.make_url_site($lang, 'img') . '/media/ps/images/';
	}

	/**
	 * @return string
	 */
	public static function getCurrentBaseUrl(){
		return self::getBaseUrl(Application::getUrlBeginning(), Application::getLanguage());
	}

	/**
	 * @param string $size
	 * @return bool
	 */
	public static function sizeTest($size){
		if (FALSE === isset(self::$_sizeTestExtension[$size])) {
			throw new Exception("Image size unknown");
		}

		return true;
	}

	/**
	 * @param string $size
	 * @param int $companyId
	 * @param string $companyName
	 * @return string
	 */
	public static function getUrlCompanyLogo($size, $companyId){
		self::sizeTest($size);
		$dirPhoto = "https://".make_url_site(Application::getLanguage(),"img")."/images_".Application::getSiteId()."/logo-".$size."/";
       	// Traiter le nom de la société comme une URL et l'ajouter au nom de l'image.
        $urlPhoto = $dirPhoto."L".$companyId.".gif";
        return $urlPhoto;
	}

	/**
	 * @param string $size [optional]
	 * @return string
	 */
	public static function getUrlSiteLogo($size='-big'){
		if(!in_array($size, array('', '-big'))) throw new Exception("Image size unknow");
		$dirPhoto = "https://".make_url_site(Application::getLanguage(),"img")."/images_".Application::getSiteId()."/2ai/catalog-search".$size.".gif";
        return $dirPhoto;
	}

	/**
	 * @param int $companyId
	 * @param string $companyName
	 * @param string $cibleAff
	 * @param string $langue [optional]
	 * @return string
	 */
	public static function getUrlVignetteSponsor($companyId, $companyName, $cibleAff, $langue='En'){
		$f = '/home/dirind/www/' . Application::getSiteName() . '/images_' . Application::getSiteId() . '/vignette/' . $langue . '/' . $cibleAff;
		if (is_file($f) && !is_dir($f)){
			$cible_aff = $langue . '/' . traitement_url($companyName) . '-V' . $companyId . '-' . $cibleAff;
		}
		elseif($langue != 'En') {
			$cible_aff = 'En/' . traitement_url($companyName) . '-V' . $companyId . '-' . $cibleAff;
		}
		$urlVignette = 'https://' . make_url_site(Application::getLanguage(),'img') . '/images_' . Application::getSiteId() . '/vignette/' . $cible_aff;
		return $urlVignette;
	}

	/**
	 * @param string $size
	 * @param int $newsId
	 * @param string $newsTitle
	 * @return string
	 */
	public static function getUrlPressPicture($size, $newsId, $newsTitle){
		self::sizeTest($size);
		$ext= array('g'=>'jpg', 'm'=>'jpg', 'p'=>'jpg', 'pp'=>'gif','m2'=>'jpg');
		$si = Application::getSiteId();
		$l  = Application::getLanguage();

        return "https://".make_url_site($l,"img")."/images_".$si."/press-".$size."/".traitement_url($newsTitle)."-P".$newsId.".".$ext[$size];
	}

	/**
	 * @param string $size
	 * @param int $exhibitionId
	 * @param string $exhibitionTitle
	 * @return string
	 */
	public static function getUrlExhibitionPicture($size, $exhibitionId, $exhibitionTitle) {
		self::sizeTest($size);
		$si = Application::getSiteId();
		$l  = Application::getLanguage();
		$url = Application::getPathBeginning().'/images_'.$si.'/salon/salon-'.$size.'/W' . $exhibitionId . '.gif';
		if(file_exists($url)){
			$return = 'https://'.make_url_site($l,'img').'/images_'.$si.'/salon/salon-'.$size.'/'.traitement_url($exhibitionTitle).'-W'. $exhibitionId .'.gif';
		}
		else {
			$return = 'https://'.make_url_site($l,'img').'/images_'.$si.'/default_di.gif';
		}
		return $return;
    }

	/**
	 * @param ImageBean $imageBean
	 * @return string
	 */
	public static function getUrlBackOfficeProductPicture(ImageBean $imageBean){
        $url = 'https://' . make_url_site(Application::getLanguage() , 'img') . $imageBean->getMediaRepositoryRelativePath() . $imageBean->getFilePath() . '?r=' . time();

        return $url;
	}

	/**
	 * @param int $productId
	 * @param string $keyword
	 * @return string
	 */
	public static function getUrlVideoPicture($productId, $keyword){
		$si = Application::getSiteId();
		$l  = Application::getLanguage();

        $url = Application::getPathBeginning().'/video_'.$si.'/video-thb/'.$productId.'.jpg';
		$return = "";
        if(is_file($url)){
            $return = "https://".make_url_site($l,"video")."/video_".$si."/video-thb/".traitement_url($keyword)."-".$productId.'.jpg';
        }
        return $return;
	}

	/**
	 * @param string $size
	 * @param int $_companyId
	 * @param int $_catalogId
	 * @param string $_catalogName
	 * @param int $_pageId
	 * @return string
	 */
	public static function getUrlCatalogPicture($size, $_companyId, $_catalogId, $_catalogName, $_pageId){
		if (FALSE === isset(self::$_catalogExtension[$size])) {
			throw new Exception("Image size unknow");
		}
		$si = Application::getSiteId();
		$l  = Application::getLanguage();
        if (FALSE === class_exists('LibCataloguePDF')) {
            include_once(Application::getPathBeginning()."/restricted/lib/LibCataloguePDF.class.php");
        }

        // On ne retourne une url que si le fichier existe effectivement.
		//http://img.nauticexpo.com/pdf/repository_ne/20255/rustler-36-4490_1b.jpg
        $filePath = LibCataloguePDF::getFilesDir($_catalogId, $_companyId).'/'.$_catalogId.'_'.$_pageId.$size.'.jpg';
		$return = "";
        if(is_file($filePath)){
			// Traiter le titre du communiqué de presse comme une URL et l'ajouter au nom de l'image.
			if(empty($_catalogName)){
				$uri = 'pdf/repository_'.$si.'/'.$_companyId.'/'.$_catalogId.'_'.$_pageId.$size.'.jpg';
			}
			else{
				$uri = 'pdf/repository_'.$si.'/'.$_companyId.'/'.traitement_url($_catalogName).'-'.$_catalogId.'_'.$_pageId.$size.'.jpg';
			}

			$domain = "https://".make_url_site($l,"img");
			$return = $domain.'/'.$uri;
        }
        return $return;
	}

		/**
	 * @param string $size
	 * @param int $_companyId
	 * @param int $_catalogId
	 * @param string $_catalogName
	 * @param int $_pageId
	 * @return string
	 */
	public static function getUrlCatalogPdf($_companyId, $_catalogId, $_pageId){
		$url = '/pdf/repository_'.Application::getSiteId().'/'.$_companyId.'/'.$_catalogId.'_'.$_pageId.'.pdf';
		return is_file(Application::getPathBeginning().$url) ? 'https://'.make_url_site(Application::getLanguage(),"pdf").$url : false;
	}

	/**
	 * @param string $id
	 * @return string
	 */
	public static function getUrlCatPicture($id){
		return self::getBaseUrl('img', Application::getLanguage()).'/cat/'.$id.'.jpg';
	}

	/**
	 * @param int $id
	 * @return string
	 */
	public static function getUrlSubCatPicture($id){
		return self::getUrlCatPicture($id);
	}

	/**
	 * @param string $size
	 * @param int $id
	 * @param int $num
	 * @param string $title [optional]
	 * @return string / null
	 */
	public static function getUrlAdPicture($size, $id, $num, $title = ''){
		$url = null;
		$path = Application::getPathBeginning().'/images_'.Application::getSiteId().'/annonces-'.$size.'/'.$id.'_'.$num.'.jpg';

        include_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementAds.class.php');
		$element = Application::createObject('ElementAds',array($id,Application::getLanguage()));
		$element->getCountImages();

		if($element->getCountImages() >= $num){
			if(Application::getContext()=='DEV'){ //temporary hack of missing rewrite rule
				$url = 'https://'.make_url_site(Application::getLanguage(),"www").'/images_'.Application::getSiteId().'/annonces-'.$size.'/'.$id.'_'.$num.'.jpg';
			}
			else{
				$urlTitle = self::urlTextEncode(trim($title));
				if(mb_strlen($urlTitle, PROJECT_CHARSET)>0)	$urlTitle .= '-';
				$url = self::getBaseUrl('img', Application::getLanguage()).'/annonces-'.$size.'/'.$urlTitle.$id.'_'.$num.'.jpg';
			}
		}
		return $url;
	}

	/**
	 * @param string $size
	 * @param int $idv
	 * @param string $title [optional]
	 * @return string / null
	 */
	public static function getUrlVisitorLogo($size, $idv, $title = ''){
		$url = null;
		$path = Application::getPathBeginning().'/images_'.Application::getSiteId().'/visiteur/logo-'.$size.'/'.$idv.'.gif';
		if(is_file($path)){
			if(Application::getContext()=='DEV'){ //temporary hack of missing rewrite rule
				$url = 'https://'.make_url_site(Application::getLanguage(),"www").'/images_'.Application::getSiteId().'/visiteur/logo-'.$size.'/'.$idv.'.gif';
			}
			else{
				$urlTitle = self::urlTextEncode(trim($title));
				if(mb_strlen($urlTitle, PROJECT_CHARSET) > 0){
					$urlTitle .= '-';
				}
				$url = self::getBaseUrl('img', Application::getLanguage()).'/visiteur/logo-'.$size.'/'.$urlTitle.$idv.'.gif';
			}
		}
		return $url;
	}

	/**
	 * @param string $size
	 * @param string $id
	 * @return string
	 */
	public static function getUrlUsefullLinkPicture($size,$id){
		$url = self::getBaseUrl('img', Application::getLanguage()).'/parution/parution-'.$size.'/W'.$id.'.gif';
		return $url;
	}

	/**
	 * @param string $size [optional]
	 * @return string
	 */
	public function getDefaultImgUrl($size = ''){
		$url = self::getBaseUrl('img', Application::getLanguage()).'/2ai/no-photo-'.Application::getLanguage();
		if($size != '' && $size != 'pp'){
			$url .= '-b';
		}
		$url .= '.gif';
		return $url;
	}

	/**
	 * Retourne lien vers le nouveau backoffice.
	 *
	 * @param string $typeBo     : Type de backoffice (lite ou normal).
	 * @param string $controller : Controller à appeler dans le backoffice
	 * @param string $action     : Action à appeler dans le backoffice.
	 * @param array  $params     : Paramètres à passer dans l'url.
	 * @return string
	 */
	public static function getUrlToVeNg($typeBo, $controller, $action, $params = array()){
	    $url = 'https://'.make_url_site(Application::getLanguage(),$typeBo);
	    $url .= '/'.$controller.'/'.$action;
	    if(!empty($params)) {
	        foreach ($params as $param => $value) {
                if (null != $value) {
                    $url.= '/'.$param.'/'.rawurlencode($value);
                }
	        }
	    }
		return $url;
	}

	/**
	 * Retourne le lien vers le fichier static.
	 *
	 * @param string $strStaticFile URI du fichier à appeler en static.
	 *
	 * @return string.
	 */
    public static function getUrlStaticFile($strStaticFile)
    {
        return 'https://'.make_url_site(Application::getLanguage(),'static') . $strStaticFile;
    }

    /**
     * Retourne le chemin relatif vers la "no-image" en fonction de la taille demandée.
     *
     * @param string $strSize  Taille de la no-image.
     * @param string $language Langue courante.
     *
     * @return string
     */
    public static function getNoImageFileUrl($strSize, $language = NULL)
    {
        $strNoImageFilePathPattern = self::getBaseUrl('img', $language) . '/layout/no-images/no-image-%s.gif';
        return sprintf($strNoImageFilePathPattern, $strSize);
    }

    /**
     * Retourne l'url des icones de longueur (ne).
     *
     * @param string $language Langue courante.
     *
     * @return string
     */
    public static function getLengthIcoUrl($language)
    {
        return self::getBaseUrl('img',$language) . '/layout/ico_length.png';
    }

    /**
     * Retourne l'url de l'icone vidéo.
     *
     * @param string $language Langue courante.
     *
     * @return string
     */
    public static function getVideoIcoUrl($language)
    {
        return self::getBaseUrl('img', $language) . '/layout/ico_video.png';
    }

    /**
     * Retourne l'url de l'icone nouveau produit.
     *
     * @param string $language Langue courante.
     *
     * @return string
     */
    public static function getNewIcoUrl($language)
    {
        return self::getBaseUrl('img', $language) . '/layout/ico_new.png';
    }

    /**
     * Retourne l'url de l'icone nouveau produit grande.
     *
     * @param string $language Langue courante.
     *
     * @return string
     */
    public static function getNewIcoBigUrl($language)
    {
        return self::getBaseUrl('img', $language) . '/layout/ico_new_big.png';
    }

    /**
     * Retourne l'url du picto video pour le stand.
     *
     * @param string $language Langue courante.
     *
     * @return string
     */
    public static function getUrlIconVideoStand($language)
    {
        return self::getBaseUrl('img', $language) . '/layout/icon-video-stand.png';
    }

    /**
     * Retourne l'url du picto video corporate pour le stand.
     *
     * @param string $language Langue courante.
     *
     * @return string
     */
    public static function getUrlIconVideoCorporate($language)
    {
        return self::getBaseUrl('img', $language) . '/new-graphics/stand/video-icon.gif';
    }

    /**
     * Retourne l'url du picto video corporate pour le stand.
     *
     * @param string $language Langue courante.
     *
     * @return string
     */
    public static function getUrlBigIconVideoCorporate($language)
    {
        return self::getBaseUrlVeNg($language) . '/common/stand/video-icon.gif';
    }

    /**
     * Retourne l'url du picto zoom pour le stand.
     *
     * @param string $language Langue courante.
     *
     * @return string
     */
    public static function getUrlIconZoomStand($language)
    {
        return self::getBaseUrl('img', $language) . '/layout/icon-zoom-stand.png';
    }

    /**
     * Récupère l'url de l'image principale d'un produit pour le front.
     *
     * @param integer $intElementId  Identifiant de l'élément (prod, news...).
     * @param string  $strFormatName Format de l'image (vo, g, m, p...).
     * @param string  $strKeyword    Mot cle de l'image (kw produit...).
     *
     * @return string
     */
    public static function getFrontMainProductPictureUrl($intElementId, $strFormatName, $strKeyword)
    {
        try {
            $siteBean = Application::getContextBean()->getSiteBean();
            $imageProcessingManager = Application::getImageProcessingManagerInstance();
            $imageBean              = $imageProcessingManager->getMainImageBeanByElementId($siteBean,
                                                                                           $intElementId, ApplicationConst::BUSINESS_TYPE_NAME_PRODUCT,
                                                                                           $strFormatName
                                                                                       );

            return self::buildFrontProductPictureUrl($imageBean, $strKeyword);
        } catch (FunctionalException $e) {
            // Si le bean n'existe en base, on renvoie une image blanche et une 404.
            return self::getNoImageFileUrl($strFormatName);
        }
    }

    /**
     * Construit l'url front d'une image à partir de son bean.
     *
     * @param ImageBean $imageBean  Bean de l'image courante.
     * @param string    $strKeyword Mot clé de l'image (kw produit...).
     *
     * @return string
     */
    public static function buildFrontProductPictureUrl(ImageBean $imageBean, $strKeyword)
    {
        // La pattern du nom de l'image est la suivante: {kw}-{idsoc}-{idimg}{ext}
        $strPatternUrl = 'https://%s%sphoto-%s/%s-%d-%d%s';
        return sprintf($strPatternUrl,
                       make_url_site(Application::getLanguage(), 'img'),
                       $imageBean->getMediaRepositoryRelativePath(),
                       $imageBean->getFormatName(),
                       traitement_url($strKeyword),
                       $imageBean->getCompanyId(),
                       $imageBean->getId(),
                       $imageBean->getExtension()
                   );
    }

    /**
     * Récupère l'url de l'image principale d'un produit pour le back.
     *
     * @param integer $intElementId  Identifiant de l'élément.
     * @param string  $strFormatName Format de l'image (vo, g, m, p...).
     *
     * @return string
     */
    public static function getBackMainProductPictureUrl($intElementId, $strFormatName)
    {
        try {
            $siteBean = Application::getContextBean()->getSiteBean();
            $imageProcessingManager = Application::getImageProcessingManagerInstance();
            $imageBean              = $imageProcessingManager->getMainImageBeanByElementId($siteBean,
                                                                                           $intElementId,
                                                                                           ApplicationConst::BUSINESS_TYPE_NAME_PRODUCT,
                                                                                           $strFormatName
                                                                                       );
            return self::getUrlBackOfficeProductPicture($imageBean);
        } catch (FunctionalException $e) {
            // Si le bean n'existe en base, on renvoie une image blanche et une 404.
            return self::getNoImageFileUrl($strFormatName);
        }
    }

    /**
     * Retourne l'url de l'image de chargement ajax.
     *
     * @param string $language Langue du site courant.
     *
     * @return string
     */
    public static function getAjaxLoaderUrl($language = NULL)
    {
        return self::getBaseUrl('img', $language) . '/2ai/wait.gif';
    }

    /**
     * Retourne l'url du picto CAD pour le stand.
     *
     * @param string $language Langue courante.
     *
     * @return string
     */
    public static function getUrlIconCAD($language)
    {
        return self::getBaseUrlVeNg($language) . '/common/stand/cad-icon.gif';
    }

    /**
     * Retourne l'url de l'image univers pour la page des abo newsletter.
     *
     * @param integer $universeId ID de l'univers.
     * @param string  $language   Langue courante.
     *
     * @return string
     */
    public static function getUniverseImageUrl($universeId, $language = NULL)
    {
        if (NULL === $universeId) {
            return NULL;
        }

        return self::getBaseUrl('img', $language) . '/universe/subscription-form/' . $universeId . '.jpg';
    }

    /**
     * Retourne l'url pour accèder à l'administration de l'onglet société
     *
     * @param string $login
     * @param string $password
     * @param string $language
     *
     * @return string
     */
    public static function getAdminCompanyUrl($login, $password, $language){
        if(FALSE !== mb_strpos($password, 'TiNo', 0, PROJECT_CHARSET)){
		$password = mb_substr($password, 0, mb_strpos($password,'TiNo', 0, PROJECT_CHARSET), NULL, PROJECT_CHARSET);
	}

        $url = make_url_site($l = '', $type_prefixe = 'secure');
        $url .= '/company-tab-backoffice/views/company-tab.xhtml?s=%s&w=%s&lang=%s';
        $url = sprintf($url, $login, $password, strtolower($language) );

        return 'https://' . $url;
    }

    /**
     * Retourne l'url de l'onglet société.
     *
     * @param int    $companyId   ID de la companie.
     * @param string $companyName Nom de la companie.
     * @param string $language    Langue courante.
     *
     * @return string
     */
    public static function getUrlCompanyDetail($companyId, $companyName, $language)
    {
        $urlHelper = Application::getIocComponent('UrlHelper');
        return self::getBaseUrl('www', $language) . '/soc/' . $urlHelper->treatStringForUrl($companyName,$language) . '-' . $companyId . '.html';
    }

    /**
     * Construit et retourne l'url du stand projet ou trends.
     *
     * @param integer $companyId   Id de la société.
     * @param string  $companyName Nom de la société.
     * @param boolean $isProject   Définit si c'est un projet ou trends.
     * @param string  $language    Langue courante.
     *
     * @return string
     */
    public static function getUrlProjectsTrendsStand($companyId, $companyName, $isProject, $language)
    {
        $urlHelper = Application::getIocComponent('UrlHelper');
        $subdomain = "trends";
        if (TRUE === $isProject) {
            $subdomain = "projects";
        }

        return self::getBaseUrl($subdomain, $language) . '/list/' . $urlHelper->treatStringForUrl($companyName, $language) . '-' . $companyId . '.html';
    }
}

?>
