<?php
include_once(Application::getPathBeginning().'/scripts/Page/AbstractPageHtmlPrintable.class.php');

abstract class AbstractPagePDF extends AbstractPageHtmlPrintable {
	protected $pageHtml = false;
	protected $pdfFileName = false;
	public function getRenderedContent(){
		$htmlFileName = $this->pageHtml;
		if($this->pageHtml){
			$pdfPath = Application::getPathBeginning().'/data_'.Application::getSiteId().'/';

			require_once(Application::getPathBeginning().'/private/pdfGenerator/PdfGenerator.class.php');
			$processObject = new PdfGenerator($this->pdfFileName,array($this->pdfFileName => $htmlFileName), $pdfPath,true);
			$processObject->processSingle();
			if(!file_exists($pdfPath.$this->pdfFileName)){
				die(Translate(1017,$this->_language));
			}
			$pdfFile = fopen($pdfPath.$this->pdfFileName,'r');
			$render = '';
			if($pdfFile!==FALSE){
				while(!feof($pdfFile)){
					$render .= fread($pdfFile,1024);
				}
				fclose($pdfFile);
			}
			unlink($pdfPath.$this->pdfFileName);
			$this->sendHttpHeaders();
		}
		return $render;
	}
	protected function sendHttpHeaders(){
		header("Content-Type: application/pdf");
//		header("Content-Disposition: attachment; filename=\"".$this->pdfFileName."\";");
		flush();
	}
}