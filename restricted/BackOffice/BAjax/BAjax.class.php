<?php
require_once(Application::getPathBeginning().'/restricted/restricted_auth.fun.php');
require_once(Application::getPathBeginning().'/restricted/string.inc.php');

/**
 * BAjax classes provides responses to ajax
 * they are called from javascript
 * they can send back TEXT or XML with headers
 * these classes should contains only BusinessClass and ViewClass
 * they use business classes to write data to the database
 * @author mike
 */
abstract class BAjax extends BackOffice{

	/**
	 * __construct() will check the rights and load the csm
	 */
	final public function __construct(){
		if( !$this->authenticate() ){
			$this->sendError("Invalid User or Password");
		}
		parent::__construct();
		$this->csm->enabled = true;	//disable echo
	}

	/**
	 * sendResponse()  executes the method $action and sends the ajax response
	 * note that this function will end the script!
	 * @param string $action
	 */
	public function sendResponse($action){
		try{
			$this->$action();
		}catch( Exception $e ){
			$this->sendError('Exception '.$e->getMessage());
		}
		exit; // prevent the CSM to write a page inside the  ajax response
	}

	/**
	 * sendTEXT() sends a response to the get() JS function
	 * @param string $text
	 */
	protected function sendTEXT($text){
		$this->sendXML($text,false);
	}

	/**
	 * sendXML() sends an XML response
	 * this will render all the JS evaluations and CSS inline style from the loaded views
	 * @param string $html HTML
	 * @param boolean $useViews
	 */
	protected function sendXML($html,$useViews=true){
		header('Expires: '.gmdate('D, d M Y H:i:s', (strtotime('now')+2)).' GMT');
		header('Cache-Control: public, max-age=5');
		header('Keep-Alive: timeout=2, max=100');
		header('Content-Type: text/xml; charset='.$this->getCharset());
		$response = $this->writeXMLNode('html', $html);
		if( $useViews ){
			$js = '';
			$css = '';
			if( count($newViews = array_diff(array_keys(self::$views),explode(',',$this->getParameter('views')))) > 0 ){
				$this->setHeader('newViews',implode(',',$newViews));
			}
			foreach( $newViews as $view ){ // we add the files first (definitions)
				foreach( self::$views[$view] as $type => $name){ // type = js / css
					$$type .= file_get_contents('/home/dirind/www/'.Application::getSiteName().$name);
				}
			}
			$js .= $this->csm->renderHeadVars(false, false)
				.$this->csm->renderHeadVarsRow(false);
			$css .= $this->csm->renderStyles();
			if( $css ){
				$response .= $this->writeXMLNode('css',$css);
			}
			if( $js ){
				$response .= $this->writeXMLNode('js',$js);
			}
			if (mb_strlen($_startEvals = $this->csm->renderStartEvals(false,false,true), PROJECT_CHARSET) > 0 ){
				$response .= $this->writeXMLNode('startEvals',$_startEvals);
			}
			if (mb_strlen($_endEvals = $this->csm->renderEndEvals(false,false,true), PROJECT_CHARSET) > 0 ){
				$response .= $this->writeXMLNode('endEvals',$_endEvals);
			}
		}
		if( BackOffice::useConsole() && count(BackOffice::$debugs) ){
			$posts = array();
			foreach( array_merge($_POST,$_GET) as $name => $value ){
				$posts[] = $name.'='.$value;
			}
			$url = ' AJAX ('.implode(' &',$posts).')';
			$response .= $this->writeXMLNode('debug',escape(BackOffice::printDebug($url)));
		}
		die('<?xml version="1.0" encoding="'.$this->getCharset().'"?><response>'.$response.'</response>'); // do not break this line
	}

	protected function writeXMLNode($name,$content){
		return '<'.$name.'><![CDATA['.$content.']]></'.$name.'>';
	}

	/**
	 * getParameter() returns the value of the received parameter $name
	 * it will end the script and send an error if the parameter $name has not been received, unless you set $optional = true
	 * if the parameter is optional you can provide a default value, otherwise, false will be returned
	 * @param string $name
	 * @param optional boolean $optional
	 * @param optional mixed $default
	 */
	protected function getParameter($name,$optional=false,$default=false){
		if( Application::isSetRequestParameter($name) ){
			return Application::getRequestParameterValue($name);
		}else{
			if( $optional ){
				return $default;
			}
			else{
				$this->sendError("Parameter '".$name."' is not set!");
			}
		}
	}

	/**
	 * setHeader() sets the HTTP header $name to be sent
	 * @param string $name
	 * @param string $value
	 */
	protected function setHeader($name,$value){
		header($name.": ".str_replace("\n",' ',$value));
	}

	/**
	 * sendNotice() will tell the page to display the message $text in the text frame
	 * @param string $text
	 */
	protected function sendNotice($text){
		header('Content-Type: text/html; charset='.$this->getCharset());
		$this->setHeader('NOTICE','notice');
		die($text);
	}

	/**
	 * sendFrame() will open the $content inside a frame
	 * @param string $title (you must fill this)
	 * @param HTML $content
	 */
	protected function sendFrame($title,$content){
		header('Content-Type: text/html; charset='.$this->getCharset());
		$this->setHeader('FRAME',$title);
		$this->sendXML($content);
	}

	/**
	 * sendError() stops the script, displays an error on a text frame
	 * @param string $text
	 */
	protected function sendError($text){
		header('Content-Type: text/html; charset='.$this->getCharset());
		$this->setHeader('ERROR','error');
		die($text);//.debug_print_backtrace() TODO debug support
	}

	private function getCharset(){
		return PROJECT_CHARSET;
	}

}
?>