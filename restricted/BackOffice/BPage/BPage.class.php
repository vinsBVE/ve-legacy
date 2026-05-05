<?php
require_once(Application::getPathBeginning().'/restricted/lib/LibString.class.php');
require_once(Application::getPathBeginning().'/restricted/DivClicDroitDyn.class.php');
/**
 * BPage classes will render a whole page
 * they are called directly from an URL into a new window.
 * these classes should contains only HTML and ViewClass
 * @author mike
 */
abstract class BPage extends BackOffice{

	/**
	 * most of the interfaces got context menu in it
	 * @see registerContextMenu()
	 * @var DivClicDroitDyn[]
	 */
	private $contextMenus = array();

	private static $itemMenu = array(
        "index"              => 866,
        "FicheSociete"       => 818,
    	"PDFList"            => 822,
        "ExhibitionList"     => 1556,
        "Dealers"            => 2731
	);

	private static $itemMenuDisabled = array(
	    "PubList" => array("CLIENT","")
	);

	private static $indiceMenuPremier;

	/**
	 * this will be sent in all ajax requests
	 * @see addDefaultParameter()
	 * @var string[name=>value]
	 */
	private $defaultParameters = array();

	/**
	 * __construct() checks the right
	 */
	public function __construct() {
		if ($this->authenticate()) {
			parent::__construct();
			$this->csm->enabled = TRUE;	//disable echo
			$this->csm->registerHeadVar('HeadGlobalJsVar_selectionEmpty', Translate(2048));
			$this->csm->registerEndEval("BPageInit", '$(".buttons").button();');
			$this->includeFiles(__FILE__,false,true);
		} else {
			header("Location: /");
			exit;
		}
	}

	/**
	 * you must declare getBody() and return the content of the page
	 * @return HTML, the content that will be inserted inside the <body> node
	 */
	abstract protected function getBody();

	/**
	 * you must declare getTitle() and return the title of the page
	 * @return string
	 */
	abstract protected function getTitle();

	/**
	 * you can override getDefaultView() to load a different DefaultView for specific pages.
	 * @param HTML $html (page html)
	 */
	protected function getDefaultView($html) {
	    BackOffice::includeBFile('BView/BViewDefault.class.php');
	    $view = new BViewDefault();

        $html = $view->getHelpProduct() . $html;
		foreach ($this->contextMenus as $contextMenu) {
			$html .= $contextMenu->PrintDiv();
		}

		$html .= $view->renderContent();
        if( $command = $this->getParameter('console', TRUE) ){
			setcookie('console', $command, time() + 86400, '/');
			$_COOKIE['console'] = $command;
		}

		if (BackOffice::useConsole()) {
			$this->csm->registerStyle('console','
				.responseLog{
					border: 1px solid #DDDDDD;
					margin: 8px;
				}
				.responseLog div{
					border-bottom: 1px solid #EEEEEE;
				}
				.responseURL{
					background: #DDDDDD;
				}
				.debugTime{
					color: #EEEEEE;
					background: #992222;
				}
				.debugobj{
					padding: 8px;
					color: #222299;
				}
				.debugsql{
					padding: 4px 16px;
					color: #992222;
				}
				#debugConsole{
					color:#222222;
					background:#FEFEFE;
					display:none;
					text-align:left;
				}
			');

			//TODO export debut to a view ,resizable:false
			$this->csm->registerEndEval('console', "
				$(document).keydown(function(event){
					if( event.which == 67 && event.altKey ){
						$('#debugConsole')
							.dialog({title:'CONSOLE',modal:false,autoOpen:false,height:400,width:1000})
							.dialog('option','buttons',{
								clear:function(){
									$('#debugConsole').html(' ');
								}
							})
							.dialog('open');
					}
				});
			");
			$html .= '
				<div id="debugConsole">
					' . BackOffice::printDebug($_SERVER['REQUEST_URI']) . '
				</div>
			';
		}

		return $html;
	}

	/**
	 * registerContextMenu() adds a context menu $name
	 * @see BView::renderContextMenu()
	 * @param string $name function name
	 * @param int $size
	 * @param array(title=>action) $items
	 *
	 */
	final protected function registerContextMenu($name,$size,$items){
		$this->contextMenus[$name] = new DivClicDroitDyn($name,$size);
		foreach( $items as $title => $method ){
			$this->contextMenus[$name]->AddItem($title,$name,$method,$method);
		}
	}

	final public function getRenderedContent(){
		$this->csm->registerHeadVar('HeadGlobalJsVar_languages', Application::getAllLanguage());
		// default parameters sent in every ajax request:
		$this->addDefaultParameter('language', Application::getLanguage());
        $this->addDefaultParameter('droit', $this->getPermission());
        $this->addDefaultParameter('profil', $this->getProfil());

		if (($companyID = $this->getParameter('s', TRUE)) > 0) {
			$this->addDefaultParameter('s', (int)$companyID);
		}

                $password = $this->getParameter('w', TRUE);

		if (NULL !== $password) {
			$this->addDefaultParameter('w', $password);
		} else if ($this->isAdminLoggedIn()) { // coming from private, make sure he will access the ressources from restricted
			$this->addDefaultParameter('w', Application::getBaseW2Ai());
		}

		$this->csm->registerHeadComplement('BPage Title',
            '<title>' . Application::getSiteLabel() . ' - ' . $this->getTitle() . '</title>');

		// page + frames skeleton
		$html = $this->getDefaultView($this->getBody());
		$this->addDefaultParameter('views', implode(",", array_keys(self::$views)));
		$this->csm->registerHeadVar('defaultParameters', $this->defaultParameters);
		return $html;
	}

	/**
	 * addDefaultParameter() registers a default parameter which will be sent in the ajax request
	 * this will be included in the javascript object defaultParameters
	 * defaultParameters.$name = $value;
	 * @param string $name
	 * @param string $value
	 */
	public function addDefaultParameter($name,$value){
		if(!is_null($value))
			$this->defaultParameters[$name] = $value;
	}

	/**
	 * getParameter() returns the value of the received parameter $name
	 * it will end the script and redirect to the home page if the parameter $name has not been received, unless you set $optional = true
	 * if the parameter is optional you can provide a default value, otherwise, false will be returned
	 * @param string $name
	 * @param optional boolean $optional
	 * @param optional mixed $default
	 */
	public static function getParameter($name,$optional=false,$default=false){
		if( $parameter = self::parameter($name) ){
			return $parameter;
		}else{
			if( $optional ){
				return $default;
			}
			else{
				die("could not load parameter: ".$name);
			}
		}
	}

	/**
	 * getItemMenuEnabled
	 * Récuperer l'état (activé, désactivé), d'un élément du menu
	 * pour un type de visiteurs donné (CLIENT, ON, TRAD...)
	 * @param String $item
	 * @return false si l'élément est désactivé, sinon true
	 */
	public static function getItemMenuEnabled($item)
	{
	    if(isset(self::$itemMenuDisabled[$item])) {
	        foreach(array(self::$itemMenuDisabled[$item]) as $el) {
	            foreach($el as $droit) {
    	            if (mb_strtolower($droit, PROJECT_CHARSET) == mb_strtolower(self::getParameter("droit", true), PROJECT_CHARSET)) {
    	                return false;
    	            }
	            }
	        }
	    }
	    return true;
	}

	/**
	 * getItemMenu
	 * Gérer les elements à afficher dans le menu backoffice->restricted
	 * en fonction des droits utilisateur
	 * @param String $tablePub
	 * @return Array
	 */
	public static function getItemMenu($tablePub)
	{
	    $item = array();
	    // Récuperer les droit de l'utilisateur
	    switch (mb_strtolower(self::getParameter("droit", true), PROJECT_CHARSET)) {
	        // droit=STAG
	        case "stag" :
	            self::$indiceMenuPremier = 1;
	            $item["FicheSociete"] = self::$itemMenu["FicheSociete"];
	            $item["PDFList"] = self::$itemMenu["PDFList"];
	            break;
	        default :
	            self::$indiceMenuPremier = 0;
	            $item["index"] = self::$itemMenu["index"];
	            $item["FicheSociete"] = self::$itemMenu["FicheSociete"];
	            $item["PDFList"] = self::$itemMenu["PDFList"];
	            $item["ExhibitionList"] = self::$itemMenu["ExhibitionList"];
                $item["Dealers"] = self::$itemMenu["Dealers"];
	            break;
	    }
	    return $item;
	}

	/**
	 * getHTMLMenu
	 * Gérer la mise en forme du menu backoffice restricted et affecter
	 * les actions à effectuer au elements du menu
	 * @param unknown_type $tablePub
	 */
	public static function getHTMLMenu($pageID, $tablePub)
	{
	    $html = "";
	    // Définir la langue courante
	    $l = Application::getLanguage();
	    // Récupérer les éléments à afficher
	    $item = self::getItemMenu($tablePub);
	    $i=self::$indiceMenuPremier;
	    $html .='<ul class="navigation">';
		while(list($p,$dico)=each($item)) {
			$clef =($i == 0) ? "&nbsp;-" : "&nbsp;".$i."&nbsp;" ;
			if($p == $pageID) {
			    $html .= '<li class="menu_actif">'.Translate($dico,$l).'</li>';
			}
			else {
			    // Metter en forme les elements actifs du menu
			    if(self::getItemMenuEnabled($p)) {
                    if ( 'Dealers' == $p) {
                        $urlHelper = Application::getIocComponent('UrlHelper');
                        $siteBean = WebContextManagerImpl::getSiteBean();
                        // On force l'utilisation du tld ".com" car le certificat SSL est installé sur celui-ci uniquement.
                        $strBaseUrl = $urlHelper->getBaseUrl('secure', $siteBean, 'com', 'https');

                        if ('Dealers' == $p) {
                            $url = $strBaseUrl . '/dealers-backoffice-client/views/contacts.xhtml';
                        }

                        if (BackOffice::parameter('s')) {
                            $s = BackOffice::parameter('s');
                        } else {
                            $s = BackOffice::parameter('id');
                        }

                        if (BackOffice::parameter('s')) {
                            $w = BackOffice::parameter('w');
                        } else {
                            $w = BackOffice::parameter('w2ai');
                        }

                        if (BackOffice::isCommercial()) {
                            $getParams = array('companyId' => $s);
                        } else {
                            $getParams = array(
                                's' => $s,
                                'w' => $w
                            );
                        }

                        $getParams['lang'] = strtolower(WebContextManagerImpl::getLanguage());
                        $url .= '?' . http_build_query($getParams);

                        $onClick = '';
                    } else {
                        $url = '#';
                        $onClick = 'onclick="go_to_page(\''.$p.'\')"';
                    }

			        $html .= '<li><a '. $onClick .'" href="'. $url .'">'.Translate($dico,$l).'</a></li>';
			    }
			    // Mettre en forme les elements inactifs du menu
			    else {
			        $html .= '<li><a onclick="alert(\''.Translate(2052,$l).'\')" href="'.Translate($dico,$l).'">%s</a></li>';
			    }
			}
			$i++;
		}
		$html .='</ul>';
		return $html;
	}
}
?>
