<?php
include_once(Application::getPathBeginning().'/scripts/View/AbstractView.class.php');

class ViewTest extends AbstractView {
	
	protected $idSoc;
	protected $idPdf;
	
	public function __construct($paramList){
		$this->idSoc = $paramList['idSoc'];
		$this->idPdf = $paramList['idPdf'];
		parent::__construct($paramList);
	}
	
	public function initHtmlContent(){
		$js = '
		function showPdf(){
			alert("'.$this->idPdf.'");
		}';
		Application::getPage()->getCSM()->registerStartEval('showPdf', $js);
		$html = '
		This is a test on Soc '.$this->idSoc.'<br/>
		<a href="#" onclick="showPdf();">show PDF</a>
		';
		return $html;
	}
	
	public function getElementData(){
	    return true;
	}
	
	public function getUniqueID(){
	    return true;
	}
}
?>