<?php
include_once(Application::getPathBeginning().'/scripts/Page/AbstractPage.class.php');

/**
 * Page rendering abstract class
 */
abstract class AbstractPageHtmlPrintable extends AbstractPage{

	/**
	 * @var array
	 */
	protected $httpHeaders = array();

	public final function __construct(){
		//Do not overwrite (use init())
		parent::__construct();
	}

	public function init(){
		//Declare a default console object
		$this->getCSM()->registerScriptFile('/lib/jquery/plugins/defaultConsoleObject.js');
	}

	/**
	 * Get the page rendering
	 * @return string
	 */
	public function getRenderedContent(){
		//$this->getCommonJs();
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
	protected function getFullHtmlBody(){
		$this->getCSM()->registerCssFile('/scripts/Page/AbstractPageHtmlPrintable.tpl.css');
		//getHtmlXXX MUST be called BEFORE the CSM renders
		$body = '<div id="Center">'.$this->getHtmlBody().'</div>';
		$fullBody = '
	<body>
		<div id="MainWrapper">'."\n"
		.$body."\n"
		.'</div>'."\n".'
	</body>
</html>';
		return $fullBody;
	}

	/**
	 * @todo
	 * @return string
	 */
	protected abstract function getHtmlBody();

	/**
	 * Get the HTML head
	 * @return string
	 */
	protected function getHtmlHead(){
		require_once(Application::getPathBeginning().'/restricted/lib/LibString.class.php');

		$htmlHead = '<?xml version="1.0" encoding="' . mb_strtoupper($this->getCharset(), PROJECT_CHARSET) . '"?>'.
$this->getDoctype().'
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="' . mb_strtolower(Application::getLanguage(), PROJECT_CHARSET).'" lang="'.strtolower(Application::getLanguage()).'">
	<head>
		<title>' . LibString::removeHTML(LibString::br2Space(html_entity_decode($this->getTitle(), ENT_COMPAT, PROJECT_CHARSET))) . '</title>
		<meta http-equiv="Content-Type" content="text/html; charset=' . $this->getCharset() . '"/>
		<meta http-equiv="Content-Language" content="' . Application::getLanguage() . '"/>
		<meta http-equiv="Cache-Control" content="no-cache"/>
		<meta http-equiv="Pragma" content="no-cache"/>
		<meta http-equiv="Expires" content="-1"/>
		<link rel="shortcut icon" type="image/x-icon" href="' . $this->getFavIconPath() . '"/>';
		//Render CSM
		$htmlHead .= $this->getCSM()->renderHeadVars();
		$htmlHead .= $this->getCSM()->renderHeadVarsRow();
		$htmlHead .= $this->getCSM()->renderCssFiles();
		$htmlHead .= $this->getCSM()->renderStyles();
		$htmlHead .= $this->getCSM()->renderScriptFiles();
		$htmlHead .= $this->getCSM()->renderHeadEvals();
		$htmlHead .= '
	</head>';
		return $htmlHead;
	}

	/**
	 * Get the page doctype
	 * @return string
	 */
	protected function getDoctype(){
		$doctype = "\n".'<!DOCTYPE html
     PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
     "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
		';
		return $doctype;
	}

	/**
	 * Get the page title
	 * @return string
	 */
	protected function getTitle(){
		return '';
	}

	/**
	 * Get the icon path
	 * @return string
	 */
	protected function getFavIconPath(){
		return '/favicon.ico';
	}

	/**
	 * Send the HTTP Headers
	 */
	protected function sendHttpHeaders(){
		header('Content-Type: text/html; charset=' . PROJECT_CHARSET);
	}
}

?>