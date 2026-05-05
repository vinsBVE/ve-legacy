<?php
/**
 * @created 06-Dev-2010 2:32:32 PM
 *
 * This class acts as sub view for Product and News
 * To handle Thumbnail Images and Videos
 */

class ViewDetailMedia extends AbstractView
{
	protected $_id;
	protected $_title;

	// for product
	protected $_isNew;
	protected $_videoid;
    protected $_videoExt;
    protected $_dureeVideo;
    protected $_description;
	protected $_uploadDate;
	protected $_inLanguage;
	protected $_keywords;
    protected $_keywordSing;

    /**
     * Hauteur de la vidéo VO.
     *
     * @var integer
     */
    protected $_videoHeightVO;

	public function __construct($objId, $language, $title='', $keywordSing='', $isNew=false, $videoid='', $videoExt='', $videoHeightVO , $description='', $dureeVideo='', $uploadDate='', $inLanguage='', $keywords = array() ){
		// News ID or Product ID
		$this->_id = $objId;
		$this->ID = $objId; //for abstract class
		$this->_language = $language;

		$this->_title = $title;

		$this->_description = $description;
		$this->_isNew = $isNew;
		$this->_videoid = $videoid;
        $this->_videoExt = $videoExt;
        $this->_videoHeightVO = $videoHeightVO;
		$this->_dureeVideo = $dureeVideo;
		$this->_uploadDate = $uploadDate;
		$this->_inLanguage = $inLanguage;
		$this->_keywords = $keywords;
		$this->_keywordSing = $keywordSing;
	}

	protected function getElementData() {
	}

	protected function initHtmlContent(){
	}

	public function includeJS(){
	    $script = 'if($("#popUpDialogWrapper").length==0){
			    $(".stand-pictures").append("<div id=\"popUpDialogWrapper\"><ul class=\"hidden\" id=\"popUpDialog\"><li class=\"photo-media\"></li></ul></div>");
				$("#popUpDialog .photo-media").prepend($(".imgBox").find(".image-product-link").html());

				$("#popUpDialogWrapper #popUpDialog li")
					.each(function() {
						$(this).find("img:first")
							.load(function(){
									$(this).fadeIn(200);
								})
							.attr("src", $(this).find("img:first").attr("src").replace("/press-m/", "/press-p/"));
				});
			}';

		return $script;
	}

	public function generateThumbImageView($type,$photoThumbs = array(), $isLink=true , $additionalProductLabel = '')
	{
		$html = '';

		if($type=='News'){
			$html .= '
			<div class="stand-pictures">
				<div class="imgBox">
					<ul>';


		}
		if(isset($photoThumbs[0]) and $photoThumbs[0]!="") {
			$html .= '
				<li class="photo-media" >
                ';
			if($isLink && 'Products' == $type){
				$html .= '
					<a href="'.preg_replace('/photo-mg?/','photo-g',$photoThumbs[0]).'" class="image-product-link">
                        <div class="icon-zoom-stand"></div>
					';
			}
			else if($isLink && 'News' == $type){
				$html .= '

					<a href="'.preg_replace('/press-m2?/','press-g',$photoThumbs[0]).'" class="image-product-link">

					';
			}
			$html .= '
					<img src="'.$photoThumbs[0].'" alt="' . htmlentities($this->_title, ENT_COMPAT, PROJECT_CHARSET) . '" />
				';
			}

		if ($type=='Products'){
			if( '' != $additionalProductLabel){
				$html .= '<span id ="additionnalProductLabel" style="display:none;">'.$additionalProductLabel.'</span>';
			}
			if($this->_isNew){
				$icoNew = LibUrl::getNewIcoUrl($this->_language);
				$html .= '
					<img class="ico" src="'.$icoNew.'" />';
			}
		}
	 	if($isLink){
			$html .= '	</a>
			';
	 	}
	 	$html .= '
				</li>';

		return $html;
	}

	public function generateThumbVideoView($type, $videoThumbs = array())
	{
	    $html = "";
		$regexNavExcludeAutoStart = '/MSIE (6|7|8).0/i';
		$autostart = "true";
		if(preg_match($regexNavExcludeAutoStart, $_SERVER['HTTP_USER_AGENT'])) {
		    $autostart = 'false';
		}
		if($type=='Products')
		{
			foreach($videoThumbs as $i=>$video) {
				if($video!='') {
					if(preg_match('/photo-g/', $video)){
						$video = str_replace('photo-g', 'photo-p', $video);
					}
					$uploadDate = date("c", strtotime($this->_uploadDate));
					$duration = NULL;
					if(!empty($this->_dureeVideo)){
    					$tabDuration = explode(":", $this->_dureeVideo);
    					$tabDurationSec = explode(".", $tabDuration[2]);
    					// Calcul des minutes.
    					$min = 0;
    					if((integer)$tabDuration[0] > 0){
    					    $min = 60 * (integer)$tabDuration[0];
    					}
    					$min += (integer)$tabDuration[1];
    					$sec = (integer)$tabDurationSec[0];
    					$duration = "PT".$min."M".$sec."S";
					}
					$urlVr= "https://".make_url_site($this->_language,'video')."/video_".Application::getSiteId()."/videos/".LibUrl::urlTextEncode(htmlentities(strip_tags($this->_keywordSing), ENT_COMPAT, PROJECT_CHARSET))."-".$this->_videoid.".".$this->_videoExt;

					$html .= "
						<li class='video-media hidden'>
							<div class='play-icon' style='margin-top:40px;'></div>
							<div class='background-layer' style='height:100px;'></div>
							<div itemprop=\"video\" itemscope itemtype=\"http://schema.org/VideoObject\">
								<meta itemprop=\"name\" content=\"".htmlentities(strip_tags($this->_title), ENT_COMPAT, PROJECT_CHARSET)."\" />
								<meta itemprop=\"description\" content=\"".htmlentities(strip_tags($this->_description), ENT_COMPAT, PROJECT_CHARSET)."\" />
								<meta itemprop=\"thumbnailUrl\" content=\"".$video."\" />
								";
					if($duration){
					    $html .= "<meta itemprop=\"duration\" content=\"".$duration."\" />
					    		";
					}
					$debUrl = make_url_site($this->_language,'video');


                    $productVideoJwplayerParams = array('file' => $urlVr,
                                                        'html5player' => 'http://' . $debUrl . '/lib/jwplayer/players/jwplayer.html5.js',
                                                        'flashplayer' =>  'http://' . $debUrl .  '/lib/jwplayer/players/jwplayer.flash.swf',
                                                        'height' => 480,
                                                        'width' => 854,
                                                        'autostart' => $autostart);

                    $html .= '
                        <meta id="metaContentVideoSrc" itemprop="contentURL" content="' . $urlVr . '" />
                        <meta id="metaContentPlayerVideoSrc" itemprop="embedURL" content="http://' . $debUrl . '/lib/jwplayer/players/jwplayer.flash.swf" />
                        <meta itemprop="uploadDate" content="' . $uploadDate . '" />
                        <meta itemprop="inLanguage" content="' . $this->_inLanguage . '" />
                        <meta itemprop="keywords" content="' . implode(',', $this->_keywords) . '" />

                        <script type="text/javascript">
                            var productVideoJwplayerParams = ' . json_encode($productVideoJwplayerParams) . ';';

                    // Si la fiche a une vidéo produit en 360, on surcharge les params du lecteur.
                    if ($this->_videoHeightVO > 360) {
                        $vr360LocalPath = Application::getPathBeginning()
                                . '/video_'.Application::getSiteId()
                                . '/videos-360/'. $this->_videoid.'.'.$this->_videoExt;

                        // ...et que cette vidéo a bien été encodée.
                        if(is_file($vr360LocalPath)) {
                            $urlVr360 = "https://".make_url_site($this->_language,'video')."/video_".Application::getSiteId()."/videos-360/" . LibUrl::urlTextEncode(htmlentities(strip_tags($this->_keywordSing), ENT_COMPAT, PROJECT_CHARSET))."-".$this->_videoid.".".$this->_videoExt;
                            $html .= '
                            if (true == isAllMobileDevice(true)) {
                                productVideoJwplayerParams.file = "' . $urlVr360 . '";
                                productVideoJwplayerParams.height = 360;
                                productVideoJwplayerParams.width = 640;
                            }
                            ';
                        }
                    }

                    $html .= '</script>
                    </li>';
				}
			}


		}
		return $html;
	}

}
