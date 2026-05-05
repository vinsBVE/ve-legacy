<?php
require_once (Application::getPathBeginning().'/scripts/View/ViewOther/ViewDetail/AbstractViewDetail.class.php');
require_once (Application::getPathBeginning().'/scripts/View/ViewOther/ViewCompanyRequestButtons.class.php');
require_once (Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementProduct.class.php');
require_once (Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');
require_once (Application::getPathBeginning().'/scripts/View/ViewOther/ViewClickThrough.class.php');
require_once (Application::getPathBeginning().'/scripts/View/ViewOther/ViewDetail/ViewDetailMedia.class.php');
require_once (Application::getPathBeginning().'/scripts/SingularPluralAccess.class.php');

class ViewDetailProduct extends AbstractViewDetail {

	public $_id;
	public $_language;
	public $_companyId;
	public $_model;
	public $_isNew;
	public $_videoId;
	public $_dureeVideo;
	public $_dateCreaVideo;
	public $_languageVideo;
	public $_companyName;
	public $_length;
	public $_subCatId;
	public $_catId;
	public $_keyword;
	public $_keywordSing;
	public $_langDem;
	public $_hasVideo = false;
	public $nbPicture = 0;
	public $langObj;
	protected $_askedKeywordLanguageIsAvailable;
	protected $_onGoogleTranslate;
	protected $_linkMoreInformationProduct = false;

    /**
     * Hauteur de la vidéo VO.
     *
     * @var integer
     */
    protected $_videoHeightVO;

    /**
     * Bean des données de la société du produit.
     *
     * @var ShortCompanyBean
     */
    protected $_shortCompanyBean;

    /**
     * Map des images du produit.
     *
     * @var TypedMap
     */
    private $_productImageBeanMap;

    /**
     * Helper de texte.
     *
     * @var TextCleaningHelper
     */
    private $_textCleaningHelper;

	public function __construct($id, $language, ShortCompanyBean $shortCompanyBean = NULL, TypedMap $productImageBeanMap = NULL)
	{
		$this->_id = $id;
		$this->ID = $id; //for abstract class
		$this->_language = $language;

        // Si on a définit un bean de société (Front) on l'enregistre, sinon c'est que c'est la view back qui étend de celle-ci.
        $this->_shortCompanyBean     = $shortCompanyBean;
        $this->_productImageBeanMap  = $productImageBeanMap;
        $this->_textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
	}

	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData(){
		if($this->_langDem){
			$this->langObj = $this->_langDem;
		}
		else{
			$this->langObj = $this->_language;
		}
		$objProduct = Application:: createObject('ElementProduct', array($this->_id, $this->langObj));

		$this->_keyword = $objProduct->getTitleByForm(SingularPluralAccess::getForm('HX', Application::getCurrentUrlTool()->getKey()));
		$this->_companyId = $objProduct->getCompanyId();
		$this->_model = $objProduct->getModel();
		$this->_isNew = $objProduct->getIsNew();
		$this->_companyName = $objProduct->getCompanyName();
		if(Application::getSiteId() == 'ne' && $objProduct->getLength() != 0){
			$this->_length = $objProduct->getLength().'m <img src="'.LibUrl::getLengthIcoUrl($this->_language).'" alt="" /> '.$objProduct->getLength($type = 'ft').'ft';
		}
		$this->_subCatId = $objProduct->getSubCatId();
		$this->_catId = $objProduct->getCatId();
		$this->_title = $objProduct->getNameKWRef();
		$this->_keywordSing = $objProduct->getKeywordSing();
		$this->_description = $objProduct->getDescription();
		$this->_translation = $objProduct->getTranslation();
		$this->_videoId = $objProduct->getIdVideo();
        $this->_videoExt = $objProduct->getExtVideo();
		$this->_dureeVideo = $objProduct->getDureeVideo();
		$this->_dateCreaVideo = $objProduct->getDateCreaVideo();
		$this->_languageVideo = $objProduct->getLanguageVideo();
		$this->_askedKeywordLanguageIsAvailable = $objProduct->askedKeywordLanguageIsAvailable();
		$this->_descriptionEn = $objProduct->getDescriptionEn();
		$this->_linkMoreInformationProduct = $objProduct->getLinkMoreInformationProduct();
		$this->_videoHeightVO = $objProduct->getVideoHeightVO();

		parent::getElementData();
	}
	/**
	 * initialize attribute htmlcontent
	 */
	public function initHtmlContent($getCT=true) {

		/*
		 * Translation handling see #1458
		 */
		// Initialization : JS version into #description
		#2643 - fix js error, when our website is translated by Google Translate
		$scriptJS = '
		$("#product-description-JS").html("'.addslashes($this->_descriptionJS).'");';
		if($this->_onGoogleTranslate && !$this->_buttonJS){
			$scriptJS = '
			var description_noJS = "";
			$(".product-description-noJS").each(function(){
				description_noJS += $(this).text();
			});
			$("#product-description-JS").html(description_noJS);';
		}
		else{
		}

		$scriptJS .= '
			$(".product-description-noJS").addClass("hidden");
            // Script qui permet de descendre le block de texte en bas de la photo tout en gardant le bon flux html pour le ref.
            var h = $("#ViewDetailProductSize").height();
            $("#ViewDetailProduct").css("padding-bottom", h + 20);
            $("#ViewDetailProductSize").css("position", "absolute");

		';

		if($this->_buttonJS) {
			$scriptJS .= '
				var labelToggleTranslation = "'.addslashes(Translate(1935, $this->_language)).'";


				$("#toggleTrad").click(	function(){
					var tmp = $("#product-description-JS").html();
					var description_noJS = "";
					$(".product-description-noJS").each(function(){
						description_noJS += $(this).html();
					});

					$("#product-description-JS").html(description_noJS);
					$(".product-description-noJS").html(tmp);

					var labelToggleTmp = $("#toggleTradTxt").html();
					$("#toggleTradTxt").html(labelToggleTranslation);
					labelToggleTranslation = labelToggleTmp;

                    // On recalcule la taille du padding.
                    var h = $("#ViewDetailProductSize").height();
                    $("#ViewDetailProduct").css("padding-bottom", h + 20);
				});
			';
		}
		else{
			$scriptJS .= '
				$("#toggleTrad").hide();
			';
		}
		$this->registerEndEval('IDP-translation-management', $scriptJS);
		$header = $this->_textCleaningHelper->ucFirst(stripslashes($this->_keyword))."<br />";
		if($this->_model != ''){
			$header .='<span>'.$this->_model.'</span>';
		}

		// Creation du header.
		$header .='
		<span class="alternateCompany">
			' . $this->_companyName . '
		</span>';

		// Creation du bouton JS de google trad.
		$googleTradButton = '';
        if( $this->_buttonJS ) {
            $googleTradButton = '<div class="toggleTrad small-button" id="toggleTrad">
                                      <span class="fond" id="toggleTradTxt">' . Translate(1092) . '</span>
                                  </div>';
        }

        // Creation du bouton 'more info' sans clickthrough si on est en mode back.
        $moreInfosButton = '';
        if (FALSE !== $this->_linkMoreInformationProduct && FALSE === $getCT) {
            $moreInfosButton = '<a href="'.$this->_linkMoreInformationProduct.'" class="hidden">' . Translate(52, $this->_language) . '</a>';
        }

        // Creation du bouton "clickThrough" + "shareButtons" si nécessaire.
        $clickThroughButton = '';
        $strSocialMediaButtonsRender = '';
        if (TRUE === $getCT) {
            if (NULL === $this->_shortCompanyBean) {
                throw new Exception('L\'objet "ShortCompanyBean" ne doit pas être NULL.');
            }
            $viewMoreInfoClickThrough = new ViewClickThrough($this->_shortCompanyBean, $this->_language, 'PRODUCT', 'Produit', $this->_id);
            $clickThroughButton = '  <div class="more-spec-link">' . $viewMoreInfoClickThrough->getRenderedContent() . '</div>';
        }

        // Génération de la liste des media.
        $mediaView       = new ViewDetailMedia($this->_id, $this->_language, $this->_title, '', FALSE, $this->_videoId ,$this->_videoExt, $this->_videoHeightVO , $this->_descriptionNoJS, $this->_dureeVideo, $this->_dateCreaVideo, $this->_languageVideo, array());
        $videoThumbs     = $this->getVideoThumbUrl();
        $this->_hasVideo = count($videoThumbs)>0;

        try {
            $photoThumbs = $this->getMainPictureUrl('mg');
        } catch (Exception $e) {
            $photoThumbs = LibUrl::getNoImageFileUrl('mg');
        }

        $strMediaBoxPattern = '<div class="imgBox%s">
                                   <ul>
                                       %s
                                       %s
                                   </ul>

                               </div>';

        $additionalThumbProductLabel = '<strong>' . $this->_textCleaningHelper->ucFirst($this->_keywordSing).'</strong>';
		if($this->_model != ''){
			$additionalThumbProductLabel .= ' - '.$this->_model;
		}
		if($this->_length != ''){
			$additionalThumbProductLabel .= ' '.$this->_length;
		}

        $classNoViewer = '';
        if( FALSE === $this->_hasVideo && TRUE === (NULL !== $this->_productImageBeanMap && 2 > $this->_productImageBeanMap->count()) ){
            try {
                $siteBean = Application::getContextBean()->getSiteBean();
                $imageBean = Application::getImageProcessingManagerInstance()->getMainImageBeanByElementId($siteBean, $this->_id, ApplicationConst::BUSINESS_TYPE_NAME_PRODUCT, 'g');
                if (FALSE === Application::getImageProcessingManagerInstance()->hasCorrectSize($imageBean)){
                    $classNoViewer = ' no-viewer';
                }
            } catch (Exception $e) {
                // Si on n'a pas d'image, on ne fait rien car c'est le service d'image qui log l'exception.
                // Ceci pour éviter des "Uncaught exception" dans les log.
            }
        }
        $strMediaBox = sprintf($strMediaBoxPattern,
                               $classNoViewer,
                               $mediaView->generateThumbImageView('Products', $photoThumbs, TRUE,$additionalThumbProductLabel),
                               $mediaView->generateThumbVideoView('Products', $videoThumbs)
                           );

        // Code temporaire pour ne pas affecter l'affichage de l'image sur les news.
        $icoNewImg = '';
        if ($this->_isNew) {
            $icoNewImg = '<div class="ico-new-big"></div>';
        }

        // Définit les propriété du zoom par défaut.
        $strZoomProperties = ' id="media_photo" class="show-media"';


        $imageProductPattern = '<table id="product-picture">
                                    <tr>
                                        <td%3$s>
                                            %1$s
                                            %2$s
                                        </td>
                                    </tr>
                                </table>';

        $imageProduct = sprintf($imageProductPattern,
                                $strMediaBox,
                                $icoNewImg,
                                $strZoomProperties
                            );


        // Bouttons de demande.
        $preview = new ViewCompanyRequestButtons($this->_companyId, $this->_language, array('_sourceType'=>'Produit', '_sourceID'=>$this->_id,'_sourceName'=>trim($this->_keyword)." ".$this->_model));
        $requestButtons = '<div class="stand-actions">
                              <div class="stand-actions-title"><strong>' . Translate(2465) . '</strong></div>'
                              . $preview->getRenderedContent() .
                           '</div>';

        // Création du la liste des thumb.
        $thumbList = $this->_generateThumbList();

        $strLengthWrapper = '';
        if($this->_length != ''){
            $strLengthWrapper ='<span class="product-length-wrapper">- '.$this->_length.'</span>';
        }

        // Ecriture du template html.
        $html = '
        <div id="ViewDetailProduct" class="main-div">
            <div id="ViewDetailProductSize">
                <h1 class="product-header">%1$s%9$s</h1>
                <div class="product-description">
                    <div id="cadre-description">
                        <span class="product-description-noJS">%10$s</span>
                        <div id="product-description-JS" class="description"></div>
                        <div> %2$s  %4$s</div>
                    </div>
                        %3$s
               </div>
            </div>
            <div id="stand-product-media">
                <div class="stand-pictures">
                    %6$s
                    %8$s
                </div>
                <div class="stand-media-links">
                    %7$s
                    %5$s
                </div>
                <div class="clear"></div>
            </div>
        </div>';

        return sprintf($html,
                       $header,
                       $googleTradButton,
                       $moreInfosButton,
                       $clickThroughButton,
                       $strSocialMediaButtonsRender,
                       $imageProduct,
                       $requestButtons,
                       $thumbList,
                       $strLengthWrapper,
                       $this->_descriptionNoJS
                    );
    }

	public function getDescriptionNoJS()
	{
	    return $this->_descriptionNoJS;
	}
	/**
	 * return an unique ID for each visual
	 */
	public function getUniqueID() {
	}

	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptFile('/lib/jquery/plugins/jquery.mousewheel.js');
		$this->registerScriptFile('/lib/jquery/plugins/jquery.imageSwitch.js');
		$this->registerScriptFile('/lib/jquery/plugins/gzoom.js');
		$this->registerScriptFile('/lib/jquery/plugins/jquery.actual.js');
		$this->registerScriptFile('/lib/jquery/plugins/jquery.touchwipe.1.1.1.js');
		$this->registerScriptFile('/lib/jquery/plugins/jquery.caroufredsel.js');
		$this->registerScriptFile('/lib/jquery/plugins/jquery.imagesloaded.js');
		$this->registerScriptFile('/lib/jwplayer/jwplayer.js');
		$this->registerScriptFile('/lib/jquery/plugins/viewerProduct.js');

		$script = '
		var requiredMajorVersion = 7;
		var requiredMinorVersion = 0;
		var requiredRevision = 0;
		var hasRequestedVersion = DetectFlashVer(requiredMajorVersion, requiredMinorVersion, requiredRevision);
		if(hasRequestedVersion == false){
			$("#showMessage").val("1");
		}
		';

		$this->registerEndEval('ViewProductVideos', $script);

		if(isset($_SERVER["HTTP_REFERER"])&&preg_match("/\.google\.(.+)&tbs=vid/i",$_SERVER["HTTP_REFERER"])){
			$js= '$("#media_video").click();';
		}
		else{
			$js= 'if(window.location.hash =="#video"){
                                    $("#media_video").click();
				}';
		}
        if(!isset($_SERVER["HTTP_X_REQUESTED_WITH"]) ||  $_SERVER["HTTP_X_REQUESTED_WITH"] !== 'XMLHttpRequest')
        {
            $this->registerEndEval('enableLoadVideoDirectlyIfFromVideoLink', $js);
        }

		//change  g(product) to m format
		$js = '$("image-product-link > img").imageSwitch("m");';
		$this->registerEndEval("change-image-product-link-ads",$js);

		$this->registerHeadVar('companyId', $this->_companyId);
		$this->registerHeadVar('videoId', $this->_videoId);

		$this->registerHeadVar('lastVisiteId', Application::getPage()->getVisitID());

        // Définit les params GA à envoyer.
        $productVideoTrackingTitle = $this->_companyName . ' - ' . $this->_keywordSing . ' - ' . $this->_model;
        $this->registerHeadVar('HeadGlobalJsVar_productVideoTrackingTitle', $productVideoTrackingTitle);
	}

	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
                $this->registerCssFile('/scripts/View/form.tpl.css');
		$this->registerCssFile('/scripts/View/button.tpl.css');
		$this->registerCssFile('/scripts/View/scrollbar.tpl.css');
		$this->registerCssFile('/scripts/View/ViewOther/ViewDetail/ViewDetailProduct.tpl.css');
		$this->registerCssFile('/scripts/View/ViewOther/ViewDetail/ViewDetailProductMedia.tpl.css');
		$this->registerCssFile('/scripts/View/ViewOther/ViewDetail/viewerProduct.tpl.css');
	}

	private function getMainPictureUrl($size='g'){
		$image = LibUrl::getFrontMainProductPictureUrl($this->_id, $size, $this->_keyword);
		if($image=='' or empty($image)) {
			return array();
		}
		else if(is_array($image) and !empty($image)) {
			return $image;
		}
		return array($image);
	}

	private function getVideoThumbUrl(){
		$video = LibUrl::getUrlVideoPicture($this->_videoId, $this->_keyword);
		if($video=='' or empty($video)) {
			//we have video but no thumbnail so replace with a fake photo thumbnail
			if($this->_videoId) $video = LibUrl::getFrontMainProductPictureUrl($this->_id, 'g', $this->_keyword);
			else return array();

		}
		else if(is_array($video) and !empty($video)) {
			return $video;
		}
		return array($video);
	}

    /**
     * Construit la liste des autres images du produit à voir.
     *
     * @return string
     */
    private function _generateThumbList()
    {
        // Initialisation de la liste.
        $strListThumb = '';

        // On récupère la liste des images.
        $imagePcList = NULL;
        if (NULL !== $this->_productImageBeanMap) {
            // On récupère la liste des thumb produits.
            $imagePcList = $this->_productImageBeanMap->get('pc');
        }

        $strVideoImageUrl = NULL;
        // Si on a une vidéo ou une liste de thumbnail.
        if ($imagePcList instanceof TypedArrayList && $imagePcList->getSize() > 0) {
            $intCpt       = 0;
			$hideTumbnail = FALSE;

            // Si on a une liste de thumbnail.
            foreach ($imagePcList as $imageBean) {
                // On saute l'image principale.
                if (1 === $imageBean->getOrder()) {
                    $intCpt++;
                    continue;
                }

                // On cache les thumbnails en trop, mais on les laisse dans le dom pour la visionneuse.
                if ($intCpt >= (ApplicationConst::PRODUCT_STAND_MAX_THUMBNAIL + 1)) {
                    $hideTumbnail = TRUE;
                }

                // Récupérer l'url de l'image ici avec la stratégie.
                $intCpt++;

                $strImageUrl   = LibUrl::buildFrontProductPictureUrl($imageBean, $this->_keyword);
                $strListThumb .= $this->_generateThumbLine($strImageUrl, $imageBean->getId() . '_photo', 'show-media', 'thumbnail-image image-thumbnail' . $intCpt, $hideTumbnail);
            }
        }

        // Si une vidéo est présente.
        if (FALSE !== $this->_videoId) {
            $strVideoImageUrl = LibUrl::getUrlIconVideoStand($this->_language);
            $strListThumb .= $this->_generateThumbLine($strVideoImageUrl, 'media_video', 'show-media video');
        }

        if ('' != $strListThumb) {
            $strListThumb = '<ul id="product-stand-thumb">' . $strListThumb . '</ul>';
        }

        return $strListThumb;
    }

    /**
     * Construit une ligne des thumbnail.
     *
     * @param string  $strImageUrl  Url de l'image.
     * @param string  $strLiClass   Classe css de la balise "li".
     * @param string  $strAClass    Classe css de la balise "a".
     * @param boolean $hideTumbnail Définit si on affiche le thumb ou pas.
     *
     * @return string
     */
    private function _generateThumbLine($strImageUrl, $strId, $strLiClass = NULL, $strAClass = NULL, $hideTumbnail = FALSE) {
        $boolIsVideo     = (FALSE !== mb_strpos($strLiClass, 'video', 0, PROJECT_CHARSET));
        $strPlayIcon     = '';
        $strDisplayStyle = '';

        if (NULL !== $strLiClass) {
            $strLiClass = ' class="' . $strLiClass . '"';
        }
        if (NULL !== $strAClass) {
            $strAClass = ' class="' . $strAClass . '"';
        }

        if (TRUE === $hideTumbnail) {
            $strDisplayStyle = ' style="display:none;"';
        }

        $strHtml = '<li id="' . $strId . '"' . $strLiClass . $strDisplayStyle . '>';

        // Si on est sur une icone image, on ajoute le lien.
        if (FALSE === $boolIsVideo) {
            $strHtml .= '<a href="' . str_replace('photo-pc', 'photo-g', $strImageUrl) . '"' . $strAClass . '>';
        }
         $strHtml .= '<img src="' . $strImageUrl . '" width="60" height="60" alt="' . $this->_title . '" />' . $strPlayIcon;

        if (FALSE === $boolIsVideo) {
            $strHtml .= '</a>';
        }
        $strHtml .= '</li>';

        return $strHtml;
    }

}
?>
