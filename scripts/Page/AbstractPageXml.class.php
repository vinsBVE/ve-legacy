<?php
include_once(Application::getPathBeginning().'/scripts/Page/AbstractPage.class.php');

abstract class AbstractPageXml extends AbstractPage {
	
	/**
	 * @return string
	 */
	public function getRenderedContent(){
		$render = '<?xml version="1.0" encoding="'.$this->getCharset().'"?>'.$this->_getXmlBody();
		$this->sendHttpHeaders();
		return $render;
	}

	/**
	 * @return string
	 */
	protected function _getXmlBody(){
		$xmlBody = '
<response>
	'.$this->_getDataTag().'
	'.$this->_getJsTag().'
</response>';
		return $xmlBody;
	}
	
	/**
	 * @return string
	 */
	protected function _getDataTag(){
		return '<data>'.$this->_encodeXmlData($this->_getDataTagContent()).'</data>';
	}
	
	/**
	 * @return string
	 */
	protected function _getDataTagContent(){
		return '';
	}
	
	/**
	 * @return string
	 */
	protected function _getJsTag(){
		$CSM = Application::getPage()->getCSM();
		
		$_headVars = $CSM->renderHeadVars(false);
		$_headVarsRow = $CSM->renderHeadVarsRow(false);
		$_headEvals = $CSM->renderHeadEvals(false);
		$_startEvals = $CSM->renderStartEvals(false, true, true);
		$_endEvals = $CSM->renderEndEvals(false, true, true);
		
		$html='';
		$return = array();
		if(!empty($_headVars)){
			$return['headVars'] = $_headVars;
		}
		if(!empty($_headVarsRow)){
			$return['headVarsRow'] = $_headVarsRow;
		}
		if(!empty($_headEvals)){
			$return['headEvals'] = $_headEvals;
		}
		if(!empty($_startEvals)){
			$return['startEvals'] = $_startEvals;
		}
		if(!empty($_endEvals)){
			$return['endEvals'] = $_endEvals;
		}
		
		if(count($return)>0){
			$html.='<js>'."\n";
			foreach($return as $type=>$content){
				$html.='  <'.$type.'>'.$content.'</'.$type.'>';
			}
			$html.='</js>'."\n";
		}
		return $html;
	}
	
	/**
	 * @param string $data
	 * @return string
	 */
	protected function _encodeXmlData($data){
		if(!empty($data)){
			$data = '<![CDATA['.$data.']]>';
		}
		return $data;
	}
	
	/**
	 * Send the HTTP Headers;
	 */
	protected function sendHttpHeaders(){
		header('Expires: '.gmdate('D, d M Y H:i:s', (strtotime('now')+2)).' GMT');
		header('Cache-Control: public, max-age=5');
		header('Keep-Alive: timeout=2, max=100');
		header('Content-Type: text/xml; charset='.$this->getCharset());
		if( Application::isSetServerVariable('HTTP_ORIGIN') && preg_match('/http:\/\/translate\.google(.*)/', Application::getServerValue('HTTP_ORIGIN')) ){
			header('Access-Control-Allow-Origin: '.Application::getServerValue('HTTP_ORIGIN'));
			header('Access-Control-Allow-Credentials: true');
			header('Access-Control-Allow-Method: PROPFIND, PROPPATCH, COPY, MOVE, DELETE, MKCOL, LOCK, UNLOCK, PUT, GETLIB, VERSION-CONTROL, CHECKIN, CHECKOUT, UNCHECKOUT, REPORT, UPDATE, CANCELUPLOAD, HEAD, OPTIONS, GET, POST');
			header('Access-Control-Allow-Headers: Content-Type, Depth, User-Agent, X-File-Size, X-Requested-With, If-Modified-Since, X-File-Name, Cache-Control');
			header('Access-Control-Max-Age: 1728000');
		}
	}
	
}
?>