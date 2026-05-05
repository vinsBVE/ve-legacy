<?php
include_once Application::getPathBeginning() . '/scripts/Page/AbstractPage.class.php';
include_once Application::getPathBeginning() . '/scripts/View/ViewOther/ViewHeader.class.php';
include_once Application::getPathBeginning() . '/scripts/View/ViewOther/ViewFooter.class.php';
require_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementHeaderCountItem.class.php';
require_once Application::getPathBeginning() . '/lib/dfp/DfpPubListManager.class.php';
require_once Application::getPathBeginning() . '/restricted/lib/LibCountry.class.php';

/**
 * Page rendering abstract class
 */
abstract class AbstractPageHtml extends AbstractPage {
	/**
	 * @var string
	 */
	protected $cacheFileName = false;
	/**
	 * @var string
	 */
	protected $catSousCatToLog = false;
	/**
	 * @var string
	 */
	protected $headerDescription = false;
	/**
	 * @var string
	 */
	protected $headerKeywords = false;
	/**
	 * @var string
	 */
	protected $headerRobotsCommands = false;
	/**
	 * @var string
	 */
	protected $headerImageUrl = false;
	/**
	 * @var string
	 */
	protected $headerThumbnailUrl = false;
	/**
	 * @var string
	 */
	protected $headerVideoUrl = false;
	/**
	 * @var array
	 */
	protected $httpHeaders = array();

	/**
	 * ViewHeader::TAB_* const. For tab highlightment.
	 *
	 * @var int
	 */
	protected $_currentGlobalTab = null;

	/**
	 * Définit l'instance du compteur des rubriques
	 *
	 * @var ElementHeaderCountItem
	 */
	protected $_countItemsElement;

    /**
     * Définit si la page doit rendre l'affichage "preview" (sans le fil d'ariane ni le moteur de recherche)
     *
     * @var boolean
     */
    protected $_isPreview = false;

    /**
     * Définit les titres des liens media sociaux du header (IDDICO) et du footer.
     *
     * @var string
     */
    const FACEBOOK_IDDICO    = 2230;
    const FACEBOOK_TITLE     = 'Facebook';
    const GOOGLE_PLUS_IDDICO = 2471;
    const GOOGLE_PLUS_TITLE  = 'Google+';
    const TWITTER_IDDICO     = 2231;
    const TWITTER_TITLE      = 'Twitter';

    /**
     * Tableau de configuration des médias sociaux du header (par site).
     *
     * @var array
     */
    public static $_liensMediaSociaux = array(
        'di' => array( 'fb' => array('url'     => 'http://www.facebook.com/DirectIndustry',
                                     'title'   => self::FACEBOOK_TITLE,
                                     'iddico'  => self::FACEBOOK_IDDICO,
                                     'class'   => 'facebook',
                                     'display' => TRUE
                        ),
                       'tw' => array('url'     => 'http://www.twitter.com/directindustry',
                                     'title'   => self::TWITTER_TITLE,
                                     'iddico'  => self::TWITTER_IDDICO,
                                     'class'   => 'twitter',
                                     'display' => TRUE
                        ),
                        'g+' => array('url'     => 'https://plus.google.com/105961935424462842058',
                                      'title'   => self::GOOGLE_PLUS_TITLE,
                                      'iddico'  => self::GOOGLE_PLUS_IDDICO,
                                      'class'   => 'googleplus',
                                      'display' => FALSE
                        )
        ),
        'ae' => array( 'fb' => array('url'     => 'http://www.facebook.com/ArchiExpo',
                                     'title'   => self::FACEBOOK_TITLE,
                                     'iddico'  => self::FACEBOOK_IDDICO,
                                     'class'   => 'facebook',
                                     'display' => TRUE
                        ),
                       'tw' => array('url' => 'http://www.twitter.com/archiexponews',
                                     'title'   => self::TWITTER_TITLE,
                                     'iddico'  => self::TWITTER_IDDICO,
                                     'class'   => 'twitter',
                                     'display' => TRUE
                        ),
                       'g+' => array('url'     => 'https://plus.google.com/+archiexpo',
                                     'title'   => self::GOOGLE_PLUS_TITLE,
                                     'iddico'  => self::GOOGLE_PLUS_IDDICO,
                                     'class'   => 'googleplus',
                                     'display' => TRUE
                        )
        ),
        'ne' => array( 'fb' => array('url'     => 'http://www.facebook.com/NauticExpo',
                                     'title'   => self::FACEBOOK_TITLE,
                                     'iddico'  => self::FACEBOOK_IDDICO,
                                     'class'   => 'facebook',
                                     'display' => TRUE
                       ),
                       'tw' => array('url'     => 'http://www.twitter.com/nauticexponews',
                                     'title'   => self::TWITTER_TITLE,
                                     'iddico'  => self::TWITTER_IDDICO,
                                     'class'   => 'twitter',
                                     'display' => TRUE
                       ),
                       'g+' => array('url'     => 'https://plus.google.com/110947091942005352785',
                                     'title'   => self::GOOGLE_PLUS_TITLE,
                                     'iddico'  => self::GOOGLE_PLUS_IDDICO,
                                     'class'   => 'googleplus',
                                     'display' => FALSE
                       )
        ),
        'me' => array( 'fb' => array('url'     => 'http://www.facebook.com/MedicalExpo',
                                     'title'   => self::FACEBOOK_TITLE,
                                     'iddico'  => self::FACEBOOK_IDDICO,
                                     'class'   => 'facebook',
                                     'display' => TRUE
                       ),
                       'tw' => array('url'     => 'http://www.twitter.com/medicalexponews',
                                     'title'   => self::TWITTER_TITLE,
                                     'iddico'  => self::TWITTER_IDDICO,
                                     'class'   => 'twitter',
                                     'display' => TRUE
                       ),
                       'g+' => array('url'     => '',
                                     'title'   => self::GOOGLE_PLUS_TITLE,
                                     'iddico'  => self::GOOGLE_PLUS_IDDICO,
                                     'class'   => 'googleplus',
                                     'display' => FALSE
                       )
        ),
        'ag' => array( 'fb' => array('url'     => 'http://www.facebook.com/AgriExpo',
                                     'title'   => self::FACEBOOK_TITLE,
                                     'iddico'  => self::FACEBOOK_IDDICO,
                                     'class'   => 'facebook',
                                     'display' => TRUE
                       ),
                       'tw' => array('url'     => 'http://www.twitter.com/agriexponews',
                                     'title'   => self::TWITTER_TITLE,
                                     'iddico'  => self::TWITTER_IDDICO,
                                     'class'   => 'twitter',
                                     'display' => TRUE
                       ),
                       'g+' => array('url'     => '',
                                     'title'   => self::GOOGLE_PLUS_TITLE,
                                     'iddico'  => self::GOOGLE_PLUS_IDDICO,
                                     'class'   => 'googleplus',
                                     'display' => FALSE
                       )
        ),
        'ar' => array( 'fb' => array('url'     => 'http://www.facebook.com/AeroExpo',
                                     'title'   => self::FACEBOOK_TITLE,
                                     'iddico'  => self::FACEBOOK_IDDICO,
                                     'class'   => 'facebook',
                                     'display' => TRUE
                       ),
                       'tw' => array('url'     => 'http://www.twitter.com/aeroexponews',
                                     'title'   => self::TWITTER_TITLE,
                                     'iddico'  => self::TWITTER_IDDICO,
                                     'class'   => 'twitter',
                                     'display' => TRUE
                       ),
                       'g+' => array('url'     => '',
                                     'title'   => self::GOOGLE_PLUS_TITLE,
                                     'iddico'  => self::GOOGLE_PLUS_IDDICO,
                                     'class'   => 'googleplus',
                                     'display' => FALSE
                       )
        )
        // TODONP
    );

	/**
	 * Définit l'instant du DfpPubListManager
	 *
	 * @var DfpPubListManager
	 */
	protected $_dfpPubListManager;

    /**
     * UrlHelper veng.
     *
     * @var UrlHelper
     */
    private $_urlHelper;

    public final function __construct()
    {
		//Do not overwrite (use init())
		parent::__construct();
        $this->_urlHelper = Application::getIocComponent('UrlHelper');
	}

	public function init()
    {
        // on récupère les valeurs des rubriques à afficher
        $this->_countItemsElement = new ElementHeaderCountItem(Application::getLanguage());

        //Declare a default console object
        $this->getCSM()->registerScriptFile('/lib/jquery/plugins/defaultConsoleObject.js');
        $this->getCSM()->registerScriptFile('/lib/PageInfo.js');

        // On traque les personnes provenant d'un tableau de résultat produit
        // afin de sauvegarder dans un cookie si on est sur une page stand.
        $moreProductHistory = json_decode(Application::getCookieValue('search_product_history',
                                                                      NULL));

        $curentHost = mb_strtolower(
            Application::getSiteName()
            . '.' . Application::getSiteLabel()
            . '.' . Application::getDomainByLanguage(Application::getLanguage())
            , PROJECT_CHARSET
        );

        // Si le visiteur arrive sur la page stand depuis un tableau de résultat
        // produit, on met à jour le cookie pour signaler au tableau de résultat
        // produit que le visiteur viens de passer sur un stand.
        // Dans tous les autres cas on détruis le cookie qui devient inutile.
        if (NULL !== $moreProductHistory
                && 'standListOtherProduct' == Application::getCurrentUrlTool()->getKey()) {
            $moreProductHistory->previousPageIsStand = TRUE;

            setcookie('search_product_history',
                      json_encode($moreProductHistory), time() + 3600, '/',
                                  $curentHost);
        } else if (false == in_array(Application::getCurrentUrlTool()->getKey(), array('recherche', 'recherche_kwref'))) {
            setcookie('search_product_history', '', time() - 1000, '/',
                      $curentHost);
        }
    }

	/**
	 * Get the page rendering
	 * @return string
	 */
	public function getRenderedContent()
    {
        // Initialisation du gestionnaire de pub.
        $this->_dfpPubListManager = new DfpPubListManager();

		$this->getCommonJs();
        $this->getRegisterRequestSourceJs();
		$render = false;

		//getFullHtmlBody() must be called BEFORE getHtmlHead()
		$body = $this->getFullHtmlBody();
		$head = $this->getHtmlHead();
		$render = $head.$body;
        $this->sendHttpHeaders();

		return $render;
	}

	/**
	 * Get the full HTML body
	 * @return string
	 */
	protected function getFullHtmlBody()
    {
		$this->getCSM()->registerCssFile('/scripts/Page/AbstractPageHtml.tpl.css');
		//getHtmlXXX MUST be called BEFORE the CSM renders

        // initialisation du fil d'ariane.
        $breadCrumb = "";
        if(FALSE === $this->_isPreview) {
            $webTrackingConfigBean = Application::getIocComponent('WebTrackingConfigBean');
            $siteBean = WebContextManagerImpl::getSiteBean();
            $gaParameters = $webTrackingConfigBean->getGoogleTagManager($siteBean->getName())->get('noscript');
            // récupère le fil d'ariane.
            $breadCrumb = $this->getBreadcrumbs();
            $body = $gaParameters . "\n" .
            $this->getHtmlBodyTop() . "\n" .
            '<div id="MainWrapper">' . "\n" .
                '<div id="Main">' . "\n" .
                    '<div id="Center">' .
                        $breadCrumb . "\n" .
                        $this->getHtmlBody() .
                    '</div>' . "\n" .
                '</div>' . "\n" .
            '</div>
            <div class="clear"></div>' . "\n" .
            $this->getHtmlBodyBottom() . "\n" ;
        } else {
            $body = '';
            $body .= $this->getHtmlBodyTop().
                        '<div id="Center">'.$this->getHtmlBody().'</div>'.
                        $this->getHtmlBodyBottom() .
                    '</div>';
        }

		if(Application::getContext() == 'DEV'){
			include_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewDebug.class.php');
			$viewDebug = new ViewDebug();
			$htmlDebug = $viewDebug->getRenderedContent();
		}
		$baliseBody = '<body>';

		$fullBody =
		$baliseBody.$this->getCSM()->renderStartEvals()."\n"
		.$body."\n"
		;
		if(Application::getContext() == 'DEV'){
		    $fullBody .= '<div>
				Memory bench = '.Bench::getMemoryBench('globalMemoryBench').' octets	|	Timer = '.Bench::getTimer('globalBenchTimer').' s
			</div>';
			$fullBody .= $htmlDebug;
		}

        $fullBody .= $this->getCSM()->renderEndEvals() . "\n";
        if ((!Application::isSetRequestParameter('setcache') || Application::getRequestParameterValue('setcache') != 1)) {
            //tag des pages pour google (savoir quelle page est demandée, et quel jour elle a été crawlée)
            $fullBody .= '
                            <div style="display:none;"> ' . str_replace('_', '-',
                                                                                                   Application::getCurrentUrlTool()->getKey()) . ' ' . Application::getUrlBeginning() . ' ' . Application::getSiteId() . ' ' . Application::getLanguage() . ' ' . date('Y-m-W-d') . '</div>';
        }

        if (TRUE === $this->_pageContextMap->containsKey('endBodyHtmlContent')) {
            $fullBody .= $this->_pageContextMap->get('endBodyHtmlContent');
        }

        if (TRUE === $this->_pageContextMap->containsKey('endBodyHtmlContentHeaderStand')) {
            $fullBody .= $this->_pageContextMap->get('endBodyHtmlContentHeaderStand');
        }
        $fullBody .= "<form name=\"redirectionForm\" method=\"post\" action=\"\"></form>" . '
                            <div id="gg_analytics"></div>';

        // Tag cedexis.
        $fullBody .= $this->_getCedexisRadarTag();

        $fullBody .='<titi></titi>';
        $fullBody .='</body>
                </html>';
        return $fullBody;
    }

    /**
     * Contruit le header de la page.
     *
     * @return string
     */
    protected function getHtmlBodyTop()
    {
        $lang = Application::getLanguage();
        $currentTab = $this->getCurrentGlobalTab();

        $data = array('tab' => $currentTab,
                      'liensMediaSociaux' => self::$_liensMediaSociaux[Application::getSiteId()]);

        $iocContainer = IOCManager::getContainerInstance();
        $labelManager = $iocContainer->getComponent('LabelManager');
        $emagService = $iocContainer->getComponent('EmagService');
        $header = new ViewHeader($labelManager,
                                 $emagService,
                                 'myHeaderId',
                                 Application::getLanguage(),
                                 $data,
                                 $this->_dfpPubListManager,
                                 $this->_countItemsElement
                             );

        return $header->getRenderedContent();
	}

	/**
	 * @todo
	 * @return string
	 */
	protected abstract function getHtmlBody();

	/**
	 * Get the body bottom
	 * @return string
	 */
	protected function getHtmlBodyBottom()
    {
		$this->getCSM()->registerScriptFile('/scripts/win_utils.js');
		$this->getGoogleAnalytics();

		$htmlBodyBottom = false;
		$footer = Application::createObject('ViewFooter', array(Application::getLanguage()));
		$footer->setCountItemsElement($this->_countItemsElement);
		$footer->setLiensMediaSociaux(self::$_liensMediaSociaux[Application::getSiteId()]);
		$htmlBodyBottom = $footer->getRenderedContent();
		return $htmlBodyBottom;
	}

	/**
	 * Get the HTML head
	 * @return string
	 */
	protected function getHtmlHead(){
        $webTrackingConfigBean = Application::getIocComponent('WebTrackingConfigBean');
        $siteBean = WebContextManagerImpl::getSiteBean();
        $gaParameters = $webTrackingConfigBean->getGoogleTagManager($siteBean->getName())->get('script');

		require_once(Application::getPathBeginning().'/restricted/lib/LibString.class.php');
		$htmlHead = $this->getDoctype() . '<html lang="' . strtolower(Application::getLanguage()) . '">
                        <head>'.
                        $gaParameters . '
                        <title>'.LibString::removeHTML(LibString::br2Space($this->getTitle())).$this->getPage().'</title>
                        <meta http-equiv="Content-Type" content="text/html; charset='.$this->getCharset().'"/>
                        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
                        <meta name="Description" content="'.LibString::removeHTML(str_replace('"', "&#34;", stripslashes($this->getDescription()))).'"/>
                        <meta name="keywords" lang="' . Application::getLanguage() . '" content="'.$this->getKeyWords().'"/>
                        <meta name="google-site-verification" content="'.$this->getGoogleMetaTag().'"/>
                        <meta name="msvalidate.01" content="F472B803DDA436F369C88CFBD3582F98" />
                        <meta name="viewport" content="width=device-width,initial-scale=1" />';

        if($this->getRobotsCommands() !== false){
                    $htmlHead .= '<meta name="Robots" content="'.$this->getRobotsCommands().'"/>';
		}
		if($this->getCanonicalUrl()){
                    $htmlHead .= '<link rel="canonical" href="'.$this->getCanonicalUrl().'" />';
		}
		if($this->getImageUrl() !== false){
		$htmlHead .= '
		<link rel="image_src" type="image/jpeg" href="'.$this->getImageUrl().'"/>';
		}
		if($this->getThumbnailUrl() !== false){
		$htmlHead .= '
		<link rel="thumbnail" type="image/jpeg" href="'.$this->getThumbnailUrl().'"/>';
		}
		if($this->getVideoUrl() !== false){
		$htmlHead .= '
		<link rel="video_src" href="'.$this->getVideoUrl().'"/>';
		}
		$htmlHead .= '
		<link rel="icon" type="image/x-icon" href="'.$this->getFavIconPath().'"/>
        <link rel="apple-touch-icon" sizes="144x144" href="/apple-touch-icon.png" />';

		if($this->getPagePrev()){
			$htmlHead .= '
		<link rel="prev" href="'.$this->getPagePrev().'"/>';
		}
		if($this->getPageNext()){
			$htmlHead .= '
		<link rel="next" href="'.$this->getPageNext().'"/>';
		}

        // Ecriture des link hreflang des autres sites.
        // Cf. https://support.google.com/webmasters/answer/189077?hl=fr
        $contextBean = WebContextManagerImpl::getContextBean();
        $currentUrlTool = Application::getCurrentUrlTool();
        $trueContexte = $currentUrlTool->getKey();
        foreach($contextBean->getLanguagesList() as $strCurrentLanguage) {
            // Si on est sur la langue courante on ne fait rien.
            $ucfirstCurrentLanguage = ucfirst($strCurrentLanguage);
            $url = Application::getCurrentUrl($ucfirstCurrentLanguage);

            if ($trueContexte === 'standListOtherExhibition') {
                $url = str_replace($currentUrlTool->getExhibitionsRef($this->_language), $currentUrlTool->getExhibitionsRef($ucfirstCurrentLanguage), $url);
            }

            $htmlHead .= '<link rel="alternate" hreflang="' . $strCurrentLanguage . '" href="' . $url . '" />';
        }
		//Render CSM (les css en premier)
		$htmlHead .= $this->getCSM()->renderCssFiles();
		$htmlHead .= $this->getCSM()->renderStyles();

		// ajout des scripts js
		$htmlHead .= $this->getCSM()->renderHeadVars();
		$htmlHead .= $this->getCSM()->renderScriptFiles();
		$htmlHead .= $this->getCSM()->renderHeadVarsRow();
		$htmlHead .= $this->getCSM()->renderHeadEvals();
        // ajout du script Js de google adservice (pour la pub)
		$htmlHead .= '<script type="text/javascript">
			var googletag = googletag || {};
            googletag.cmd = googletag.cmd || [];
             $(document).ready(function () {
                (function() {
                    var gads = document.createElement(\'script\');
                    gads.async = true;
                    gads.type = \'text/javascript\';
                    gads.src = \'https://www.googletagservices.com/tag/js/gpt.js\';
                    var node = document.getElementsByTagName(\'script\')[0];
                    node.parentNode.insertBefore(gads, node);
                })();
            });
        ';

        $parametersTemplate = '.setTargeting(%s, %s)';
        $parametersString = '';

        //
        require_once VE_COMMONS_PATH . 'library/Zend/Json/Encoder.php';
        $params = $this->_dfpPubListManager->getParams();
        foreach ($params as $paramName => $paramValue) {
            $paramValueEncoded = Zend_Json_Encoder::encode($paramValue);
            $paramNameEncoded = Zend_Json_Encoder::encode($paramName);
            $parametersString .= sprintf($parametersTemplate, $paramNameEncoded, $paramValueEncoded);
        }

        $defineSlotTemplate = 'googletag.defineSlot("%s/%s", [1920, 330], "%s").addService(googletag.pubads())%s;' . "\n";
        $defineSlotString = '';
        $pubBlocsName = $this->_dfpPubListManager->getPubBlocsName();
        $networkKey = $this->_dfpPubListManager->getNetworkKey(Application::getSiteId());
        foreach($pubBlocsName as $blocName){
            $defineSlotString .= sprintf($defineSlotTemplate, $networkKey, $blocName, $blocName, $parametersString);
        }

        $configBannerJavascript = 'googletag.cmd.push(function() {' . "\n";
        $configBannerJavascript .= $defineSlotString;
        $configBannerJavascript .= 'googletag.pubads().enableSingleRequest();' . "\n";
        $configBannerJavascript .= 'googletag.enableServices();' . "\n";
        $configBannerJavascript .= '});' . "\n";

        $htmlHead .= $configBannerJavascript;
        $htmlHead .= '
                HeadGlobalJsVar_viewedPageId = null;
                HeadGlobalJsVar_statcoReady = false;
                HeadGlobalJsVar_statcoReadyEvent = "statcoReady";
    		</script>';

		$htmlHead .= '
	</head>';
		return $htmlHead;
	}

	public function getGoogleAnalytics(){
			$googleAnalyticsParameters = array(
				'di' => array('En' => 'UA-637256-1',  'Fr' => 'UA-637256-2',  'De' => 'UA-637256-3',  'Es' => 'UA-637256-4',  'It' => 'UA-637256-5'),
				'ne' => array('En' => 'UA-2200450-1', 'Fr' => 'UA-2200450-2', 'De' => 'UA-2200450-3', 'Es' => 'UA-2200450-4', 'It' => 'UA-2200450-5'),
				'me' => array('En' => 'UA-26317294-1', 'Fr' => 'UA-26317294-4', 'De' => 'UA-26317294-2', 'Es' => 'UA-26317294-3', 'It' => 'UA-26317294-5'),
				'ae' => array('En' => 'UA-2200553-1', 'Fr' => 'UA-2200553-2', 'De' => 'UA-2200553-3', 'Es' => 'UA-2200553-4', 'It' => 'UA-2200553-5'),
				'ag' => array('En' => 'UA-2200553-1', 'Fr' => 'UA-2200553-2', 'De' => 'UA-2200553-3', 'Es' => 'UA-2200553-4', 'It' => 'UA-2200553-5'),
				'ar' => array('En' => 'UA-2200553-1', 'Fr' => 'UA-2200553-2', 'De' => 'UA-2200553-3', 'Es' => 'UA-2200553-4', 'It' => 'UA-2200553-5')
                // TODONP
			);

			$paralledUrlParameter = implode('_', $this->_getParalleledUrlParameter(Application::getCurrentUrlTool()->getArgs()));
			$paralledUrlParameter = preg_replace('/([^a-zA-Z0-9_]+)/', '_', $paralledUrlParameter);

			//Register Google Analytics Javascript
			$google_analytics_js = '
				var _gaq = _gaq || [];
			    _gaq.push(["_setAccount", "'.$googleAnalyticsParameters[Application::getSiteId()][$this->_language].'"]);
			    _gaq.push(["_setDomainName", ".'.make_fin_url($this->_language, Application::getSiteId()).'"]);
			    _gaq.push(["_setCustomVar", 1, "'.get_class($this).'", "'.$paralledUrlParameter.'", 3]);
			    _gaq.push(["_trackPageview"]);
			    (function() {
			    	var ga = document.createElement("script");
			    	ga.type = "text/javascript";
			    	ga.async = true;
			    	ga.src = ("https:" == document.location.protocol ? "https://" : "http://") + "stats.g.doubleclick.net/dc.js";
			    	var s = document.getElementsByTagName("script")[0]; s.parentNode.insertBefore(ga, s);
				})();
			';
			$this->getCSM()->registerHeadEval('googleAnalytics', $google_analytics_js);
	}

	protected function _getParalleledUrlParameter( $urlParameters = array() ){
        if(FALSE === is_array($urlParameters)) {
            // Pas de paramètres : on retourne un tableau vide.
            return array();
        }

        $urlParametersValue = array();
		foreach ($urlParameters as $value) {
            if (TRUE === is_array($value)) {
                $urlParametersValue += $this->_getParalleledUrlParameter($value);
            } else {
                $urlParametersValue[] = $value;
            }
        }
		if(!isset($urlParametersValue)){
            $urlParametersValue = array();
        }
        return $urlParametersValue;
    }

	/**
	 * Get the page doctype
	 * @return string
	 */
	protected function getDoctype(){
        return '<!DOCTYPE html>' . "\n";
	}

	/**
	 * Get the page title
	 * @return string
	 */
	protected function getTitle(){
		return Translate(146);
	}

	protected function getPage(){
		$args = Application::getCurrentUrlTool()->getArgs();
		$key = Application::getCurrentUrlTool()->getKey();
		if(isset($args['page']) && $args['page']>1 && $key!='pageCatalogAdobePdf' && $key!='pageCatalog'){
			return " - " . mb_strtolower(Translate(379), PROJECT_CHARSET) . " " . $args['page'];
		}
		return "";
	}
	/**
	 * Get the page description
	 * @return string
	 */
	protected function getDescription(){
		$domainByLanguage = Application::getDomainByLanguage();
		if($this->headerDescription !== false){
			$headerDescription = $this->headerDescription.' - '.Application::getSiteLabel().'.'.$domainByLanguage[Application::getLanguage()];
		}
		else{
			$headerDescription = Application::getSiteLabel().'.'.$domainByLanguage[Application::getLanguage()].' - '.Translate(544);
		}
		return $headerDescription;
	}

	/**
	 * Get the keywords content (meta)
	 * @return string
	 */
	protected function getKeyWords(){
		if($this->headerKeywords !== false){
			$headerKeywords = $this->headerKeywords;
		}
		else{
			$headerKeywords = Translate(543);
		}
		return $headerKeywords;
	}

	/**
	 * Get the robots commands (meta)
	 * @return string
	 */
	protected function getRobotsCommands(){
		$headerRobotsCommands = false;
		$currentUrl = Application::getCurrentUrlTool()->getRequestUrl();
		if(preg_match("/\/tab\//i",$currentUrl)){
			$headerRobotsCommands = "NOINDEX, FOLLOW";
		}
		if($this->headerRobotsCommands !== false){
			if(preg_match("/no(index|archive|follow)/i", $this->headerRobotsCommands)){
				$headerRobotsCommands = $this->headerRobotsCommands;
			}
		}
		return $headerRobotsCommands;
	}


	/**
	 * Get the icon path
	 * @return string
	 */
	protected function getFavIconPath(){
		return '/favicon.ico';
	}

	protected function getCommonJs(){
		//Hrefizer
		$this->getCSM()->registerScriptFile('/lib/jquery/plugins/jquery.hrefizer.js');
		$this->getCSM()->registerStartEval('hrefizer', '$.hrefizer();');
	}
	/**
	 * Get the google meta tag content
	 * @return string
	 */
	protected function getGoogleMetaTag(){
		//Google validation meta tags
		$googleValidationMetaTags =
			array(
				'di' => array(
                                    'En' => 'BasKh_kNpj_QKHlG0XODdRlJZkH_mBnMZtB8U5Fwjdw',
                                    'De' => 'IvF5I6BXpmq6iiJQKjmxmCp-gmbNEKIjJLXHMooeBVM',
                                    'Fr' => '--7hf3t-Cv1jqpxzbSt0lLfiAi7KxrquE-DklCoNfCY',
                                    'It' => '0E67mC8fSEUBQmtFJADsP5Iy1cYh-rFLM0ggE8cwfUk',
                                    'Es' => '7iX7x0EoHKDg0EJ_BmD2M7EogtvHRXKAVuBIwDNcV9U'
				),
				'ne' => array(
                                    'En' => 'ZB3YZP5b_mcAKqgKet_wIiz_xOWeTK72yvGP57Dy2nE',
                                    'De' => 'rgeexcskx-eGulEDSz8TSlvI2TrU9DeG6fPeMq8PgcA',
                                    'Fr' => '3ZgBYHpCqJ7GO_lWA2_a-lGxcF2JXq9zxYzC3x6arNs',
                                    'It' => 'iKM0-HRj-hoPWHfSHQ1Yx-vARuSV5kCbewud4kXs6Y8',
                                    'Es' => 'XCD1xSwKpRJYAIt82p0TqwDdefrRMd8cXebxo6KEL4U'
				),
				'me' => array(
				    'En' => 'z7UiFf3cG9iAAm1-AkXCIIG7VwKf7KFqAUJ3AF5jTfM',
                                    'De' => 'YkBodfD6_g2zNVNFqj387Ud0cYn5GNVaJcczuzVkt9Q',
                                    'Fr' => 'W2sFFMT66Tu2NYWn1uBFWoian0S96JbEzRBA3c5AZhc',
                                    'It' => 'CqWr1KAYizFT5_6e3lcBxTEG2bMeW7swF4S7YrdfGuo',
                                    'Es' => 'NumFZSOvn1_tjJaTmlbqOry29IxrrjWsUJ83zCSdWwI'
				),
				'ae' => array(
                                    'En' => 'Ea1Zl9LLWK5AaOo1V5hQqEGfxPr69130E37hmlKG3Aw',
                                    'De' => 'Ct18EzYMDD6WqhZCDT332SE0W6EGssRqA0DoUVXNZZg',
                                    'Fr' => 'OOlcYOOCK2FIzpVKAOXLzDXQFroPyiQWyrHcnYEYvO4',
                                    'It' => 'inHnbp1HswkArAeZjs3UbLHrG--SLtCXboX2OaZDsMM',
                                    'Es' => 'y4VErh7TbwcBp6Fu66G9FZKNt4IRp7n3pbzkmPIX1l0'
				),
				'ag' => array(
                                    'En' => 'Ea1Zl9LLWK5AaOo1V5hQqEGfxPr69130E37hmlKG3Aw',
                                    'De' => 'Ct18EzYMDD6WqhZCDT332SE0W6EGssRqA0DoUVXNZZg',
                                    'Fr' => 'OOlcYOOCK2FIzpVKAOXLzDXQFroPyiQWyrHcnYEYvO4',
                                    'It' => 'inHnbp1HswkArAeZjs3UbLHrG--SLtCXboX2OaZDsMM',
                                    'Es' => 'y4VErh7TbwcBp6Fu66G9FZKNt4IRp7n3pbzkmPIX1l0'
				),
				'ar' => array(
                                    'En' => 'Ea1Zl9LLWK5AaOo1V5hQqEGfxPr69130E37hmlKG3Aw',
                                    'De' => 'Ct18EzYMDD6WqhZCDT332SE0W6EGssRqA0DoUVXNZZg',
                                    'Fr' => 'OOlcYOOCK2FIzpVKAOXLzDXQFroPyiQWyrHcnYEYvO4',
                                    'It' => 'inHnbp1HswkArAeZjs3UbLHrG--SLtCXboX2OaZDsMM',
                                    'Es' => 'y4VErh7TbwcBp6Fu66G9FZKNt4IRp7n3pbzkmPIX1l0'
				)
                // TODONP
		);

		return $googleValidationMetaTags[Application::getSiteId()][Application::getLanguage()];
	}

	/**
	 * thumbnail image for resultset
	 * @return string
	 */
	protected function getImageUrl(){
		return $this->headerImageUrl;
	}

	/**
	 * thumbnail image for video
	 * @return string
	 */
	protected function getThumbnailUrl(){
		return $this->headerThumbnailUrl;
	}

	/**
	 * @todo
	 * @return
	 */
	protected function getVideoUrl(){
		return $this->headerVideoUrl;
	}


	/**
	 * @see ViewHeader::TAB_* constants.
	 *
	 * @return int
	 */
	protected function getCurrentGlobalTab() {
		if(is_null($this->_currentGlobalTab)) {
			$currentUrl = Application::getCurrentUrlTool()->getFullRequestUrl();
			$urlKey = Application::getCurrentUrlTool()->getKey();
			$url = make_url_site(Application::getLanguage(), 'www');
			$urlEnd = make_fin_url(Application::getLanguage());

			if(preg_match('#/video/#', $currentUrl)) {
				$this->_currentGlobalTab = ViewHeader::TAB_VIDEOS;
			}
			elseif(preg_match('/pdf.'.$urlEnd.'/', $currentUrl)) {
				$this->_currentGlobalTab = ViewHeader::TAB_CATALOGS;
			}
			elseif(preg_match('/classified.'.$urlEnd.'/', $currentUrl)) {
				$this->_currentGlobalTab = ViewHeader::TAB_ADS;
			}
			elseif(preg_match('/'.$url.'\/soc-/', $currentUrl) || preg_match('/'.$url.'\/soc\//', $currentUrl)) {
				$this->_currentGlobalTab = ViewHeader::TAB_COMPANY;
			}
			elseif(preg_match('/about[a-zA-Z]*/', $urlKey)) {
				$this->_currentGlobalTab = ViewHeader::TAB_ABOUT;
			}
			else {
				$this->_currentGlobalTab = ViewHeader::TAB_PRODUCTS;
			}
		}
		return $this->_currentGlobalTab;
	}

	/**
	 * CACHE METHODS
	 */

	/**
	 * Get the cache file path
	 * @return string
	 */
	public function getCacheFilePath(){
		$lowerCacheFilePath = false;
		if($this->getCacheFileName() !== false){
			$lowerCacheFilePath = '/home/dirind/www/'.Application::getSiteName().'/cache_'.Application::getSiteId().'/HTML/'.Application::getLanguage().'/'.$this->getCacheFileName();
		}
		return $lowerCacheFilePath;
	}

	/**
	 * Get the cache file name
	 * @return string
	 */
	public function getCacheFileName(){
		if($this->cacheFileName === false){
			//Récupération du nom de la page html selon la zone geo du visiteur
			if(file_exists($this->getCountryLinkCacheFilePath())){
				$tab_cache_html = NULL;
				include_once($this->getCountryLinkCacheFilePath());
				if(is_array($tab_cache_html)){
					foreach($tab_cache_html as $fileName => $geographicalAreas){
						$geographicalAreas = preg_split("/,/", $geographicalAreas);
						$fullArea = array();
						foreach($geographicalAreas as $country){
							$fullArea[] = $country;
						}
						$fullArea = array_unique($fullArea);
						if(in_array(Application::getVisitor()->getCountryId(), $fullArea)){
							$this->cacheFileName = $fileName;
							break;
						}
					}
				}
			}
		}
		return $this->cacheFileName;
	}

	/**
	 * Return true if requested URL is valid, otherwise return false
	 * @return bool
	 */
	protected function isValidRequestedUrl(){
		$validRequestedUrl = false;
		if(Application::getContext() == 'DEV'){
			if(Application::getServerValue('REQUEST_URI') == Application::getServerValue('SCRIPT_URL').'?USE_CACHE_HTML=1'){
				$validRequestedUrl = true;
			}
		}
		else{
			if(Application::getServerValue('REQUEST_URI') == Application::getServerValue('SCRIPT_URL')){
				$validRequestedUrl = true;
			}
		}
		return $validRequestedUrl;
	}

	/**
	 * Return true if the cache file exists, else false
	 * @return bool
	 */
	protected function hasCacheFile(){
		return file_exists($this->getCacheFilePath());
	}

	/**
	 * Delete the cache file. Return true on sucess, else false
	 * @return bool
	 */
	protected function deleteCacheFile(){
		$deleteSuccessful = false;
		if($this->hasCacheFile()){
			$deleteSuccessful = unlink($this->getCacheFilePath());
		}
		return $deleteSuccessful;
	}

	/**
	 * Get the countries links cache file path
	 * @return string
	 */
	public function getCountryLinkCacheFilePath(){
		return '/home/dirind/www/'.Application::getSiteName().'/cache_'.Application::getSiteId().'/CacheHTML/'.Application::getLanguage().'/'.$this->getCountryLinkCacheFileName();
	}

	/**
	 * Get the countries links cache file name
	 * @return string
	 */
	public function getCountryLinkCacheFileName(){
		return '§§'.Application::getCurrentUrlTool()->getKey().'§§'.str_replace("/","§§", Application::getUrl()).'.inc.php';
	}

	/**
	 * Return true if the countries links cache file exists, else false
	 * @return bool
	 */
	public function hasCountryLinkCacheFile(){
		return file_exists($this->getCountryLinkCacheFilePath());
	}

	/**
	 * Save the given string in the cache file. Return true on success, else false.
	 * @param string $render
	 * @return bool
	 */
	protected function saveCache($render){
            $saveSuccessful = false;
            $resource = fopen($this->getCacheFilePath(), 'w');
            if(is_resource($resource)){
                $cacheContent = '<!-- CSC:'.$this->getCatSousCatToLog().' -->'.$render;
                $saveSuccessful = fwrite($resource, $cacheContent);
            }

            fclose($resource);
            return $saveSuccessful;
	}


	/**
	 * OTHERS METHODS
	 */

	/**
	 * Return false if the URL contains diXX, neXX or aeXX, else true
	 * @return bool
	 */
	protected function isSubDomainValidForCache(){
		$subDomainValidForCache = true;
		if(preg_match("/".Application::getSiteId()."[0-9]+\./", Application::getServerValue('HTTP_HOST') !== false)){
			$subDomainValidForCache = false;
		}
		return $subDomainValidForCache;
	}

	public function getCatSousCatToLog(){
		return $this->catSousCatToLog;
	}

	public function setCatSousCatToLog($value){
		$this->catSousCatToLog = $value;
	}

	/**
	 * Send the HTTP Headers
	 */
	protected function sendHttpHeaders(){
		if(Application::getCurrentUrlTool()->getKey() != 'favicon'){
                    // aucun cache client  sinon bug localisation (entre autre)!!
                    header('Expires: '.gmdate('D, d M Y H:i:s', (strtotime('now')+2)).' GMT');
                    // HTTP/1.1 - form post sans bloquer go(-1)
                    header('Cache-Control: public, max-age=5');
                    header('Keep-Alive: timeout=2, max=100');
		}
		switch(Application::getCurrentUrlTool()->getKey()){
			case 'sitemap' :
				header('Content-Type: text/xml; charset=' . PROJECT_CHARSET);
				break;
			case 'xml' :
				header('Content-Type: text/xml; charset=' . PROJECT_CHARSET);
				break;
			case 'favicon' :
				header('Content-Type: image/x-icon');
				break;
			default :
				header('Content-Type: text/html; charset=' . PROJECT_CHARSET);
				break;
		}
		foreach($this->httpHeaders as $name => $value){
			header($name.': '.$value);
		}
	}

	/**
	 * @param string $name
	 * @param string $value
	 */
	protected function registerHttpHeader($name, $value){
		$this->httpHeaders[$name] = $value;
	}


	/**
	 * @todo
	 * A DEPLACER SUR LA PAGE "NE" CORRESPONDANTE dans $this->canBeCached()
	 */
	protected function isSetSizeSelector(){
		$isSet = false;
		if(Application::getSiteId() == 'ne'){
			$strategie = Application::getCurrentUrlTool()->getStrategyByKey(Application::getCurrentUrlTool()->getKey());
			if (mb_strtolower(get_class($strategie), PROJECT_CHARSET) == strtolower('UrlTgRecherche')) {
				if(Application::isSetRequestParameter('taillemin')){
					$taillemin = Application::getRequestParameterValue('taillemin');
					if(isset($taillemin['longueur']) && $taillemin['longueur']){
						$isSet = true;
					}
				}
				if(Application::isSetRequestParameter('taillemax')){
					$taillemax = Application::getRequestParameterValue('taillemax');
					if(isset($taillemax['longueur']) && $taillemax['longueur']){
						$isSet = true;
					}
				}
			}
		}
		return $isSet;
	}

	/**
	 * register javascript that will call ajax to insert data into table 'LogRequest'
	 * log all the request and click through resources ( buttons and links )
	 * when page is completely loaded
	 */
	protected function getRegisterRequestSourceJs(){
	}

	/**
	 * url of duplicate page
	 * @return string
	 */
	public function getCanonicalUrl(){
		return false;
	}

	/**
	 * returns the image url for Facebook
	 * @return string
	 */
	protected function getPageImageUrl(){
		return false;
	}

	/**
	 * returns l'url de la page precedente si pagination
	 * @return string
	 */
	public function getPagePrev(){
		$url = false;
		$args = Application::getCurrentUrlTool()->getArgs();
		$urlKey = Application::getCurrentUrlTool()->getKey();
		if (isset ($args['page'])){
			$args['page'] = $args['page'] - 1 ;
			$url = Application::getCurrentUrlTool()->getFullUrl($urlKey, $args);
		}
		return $url;
	}

	/**
	 * returns l'url de la page suivante si pagination
	 * @return string
	 */
	public function getPageNext(){
		$url = false;
		$args = Application::getCurrentUrlTool()->getArgs();
		$urlKey = Application::getCurrentUrlTool()->getKey();
		if (!isset($args['page'])) {
			$args['page'] =  1 ;

		}
		$nbPage = Application::getCurrentUrlTool()->strategy->getNbElem();
		if (2 <= $nbPage && $args['page'] < $nbPage) {
			$args['page'] = $args['page'] + 1 ;
			$url = Application::getCurrentUrlTool()->getFullUrl($urlKey, $args);
		}
		return $url;
	}

    /**
     * Récupère le fil d'ariane
     *
     * @desc copie de la méthode ViewHeader::getBreadcrumbs()
     *
     * @return string
     */
    public function getBreadcrumbs() {
        require_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewOtherBreadCrumb.class.php');
        $breadCrumb= Application::createObject('ViewOtherBreadCrumb', array(Application::getLanguage(), Application::getCurrentUrlTool()->getKey(), Application::getCurrentUrlTool()->getArgs()));
        return $breadCrumb->getRenderedContent();
    }

    /**
     * Construit les données OpenGraph pour les media sociaux.
     *
     * @param string $title       Meta og:title.
     * @param string $description Meta og:description.
     * @param string $url         Meta og:url
     * @param string $image       Meta og:image.
     * @param string $type        Meta og:type.
     */
    private function _buildOpenGraphDatas($title, $description, $url, $image = NULL, $type = 'website')
    {
        $strImageMetaTag = '';
        if (NULL !== $image) {
            $strImageMetaTag = $this->_buildMetaOpenGraphTag('image', $image);
        }

        return sprintf('%s
                        %s
                        %s
                        %s
                        %s
                        %s',
                        $this->_buildMetaOpenGraphTag('title', $title),
                        $this->_buildMetaOpenGraphTag('description', $description),
                        $this->_buildMetaOpenGraphTag('url', $url),
                        $strImageMetaTag,
                        $this->_buildMetaOpenGraphTag('type', $type),
                        $this->_buildMetaOpenGraphTag('site_name', Application::getSiteLabel())
        );
    }

    /**
     * Construit une balise meta des données OpenGraph.
     *
     * @param string $property Propriété de la balise.
     * @param string $content  Contenu de la balise.
     *
     * @return string
     */
    private function _buildMetaOpenGraphTag($property, $content)
    {
        return sprintf('<meta property="og:%s" content="%s" />', $property, htmlentities($content, ENT_COMPAT, PROJECT_CHARSET));
    }

    /**
     * Methode qui renvoi le radar cedexis.
     *
     * @return string
     */
    private function _getCedexisRadarTag()
    {
        $cedexisTag = "        <!-- Radar Cedexis -->
        <script type='text/javascript'>
            (function(w, d) { var a = function() { var a = d.createElement('script'); a.type = 'text/javascript';
                    a.async = 'async'; a.src = '//' + ((w.location.protocol === 'https:') ? 's3.amazonaws.com/cdx-radar/' :
                        'radar.cedexis.com/') + '01-10977-radar10.min.js'; d.body.appendChild(a); };
                if (w.addEventListener) { w.addEventListener('load', a, false); }
                else if (w.attachEvent) { w.attachEvent('onload', a); }
            }(window, document));
        </script>";
        return $cedexisTag;
    }
}
?>
