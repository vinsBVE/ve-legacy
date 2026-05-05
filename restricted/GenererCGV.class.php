<?php
/**
 *
 * Automatic generation for the Standard Terms of Sale in directories "ae" "di" and "ne"
 * @author
 *
 */
class GenererCGV {
	/**
	 * format for 5 langauges of the 3 websites
	 * FR : CGV.pdf
	 * EN : Conditions.pdf
	 * IT : Cond-gen-vendita.pdf
	 * DE : AGB.pdf
	 * ES :Cond-gen-venta.pdf
	 * */
	private $pdfFormat;
	/**
	 * directory for each 3 websites
	 * /home/dirind/www/www/pdf/cgv/
	 * cgv_ae,  cgv_di,  cgv_ne,  cgv_me,  cgv_ag,  cgv_ar
	 * @var string dir
	 */
	private $pdfDir;
	/**
	 * error msg if no PDF is generated
	 * @var string
	 */
	private $errMsg;
	/**
	 * class constructor
	 */
	function GenererCGV(){}
	/**
	 * get the current format of the PDF in a specific language
	 * @return $this->pdfFormat;
	 */
	function getPDFFormat(){
		return $this->pdfFormat;
	}
	/**
	 * get the current directory of the specific website (di, ne, ae)
	 * @return $this->pdfDir
	 */
	function getPDFdir(){
		return $this->pdfDir;
	}
	/**
	 * get the error message when generating the pdf
	 * @return $this->errMsg
	 */
	function getErrorMsg(){
		if (!empty($this->errMsg)){
			return $this->errMsg;
		}
		else{
			return false;
		}
	}
	/**
	 * sets the format of the PDF in a specific languages
	 * @param $lang,   specific language for a specific pdf filename
	 */
	function setPDFFormat($lang){
		$pdf_name="";
		switch($lang){
			case 'Fr':
				$pdf_name = "CGV.pdf";
				break;
			case 'En':
				$pdf_name = "Conditions.pdf";
				break;
			case 'It':
				$pdf_name = "Cond-gen-vendita.pdf";
				break;
			case 'De':
				$pdf_name = "AGB.pdf";
				break;
			case 'Es':
				$pdf_name = "Cond-gen-venta.pdf";
				break;
			default:
				break;
		}
		$this->pdfFormat = $pdf_name;
	}
	/**
	 * set the directory for the specific website(di, ne, ae)
	 * if directory does not exist, create a new directory
	 * @param $site_id, specific site id for the directory of each website
	 */
	function setPDFdir($site_id){
		$pdf_dir = "/home/dirind/www/www/pdf/cgv/cgv_".$site_id."/";
		if(!file_exists($pdf_dir) || !is_dir($pdf_dir)){
			echo "mkdir($pdf_dir,0777)\n";
			mkdir($pdf_dir,0777);
			@chmod($pdf_dir,0777);
			@chown($pdf_dir,"dirind");
			@chgrp($pdf_dir,"users");
		}
		$this->pdfDir = $pdf_dir;
	}
	/**
	 * generation of PDF file
	 * instantiate the PinPDF class - library for the creation of PDF
	 * @param $lang, the language needed for the instantiation of PinPDF class
	 * @param $verbose
	 * @return true
	 */
	function generatePDFFile($lang,$site_id){
		global $SITE_NAME;
		$url = 'http://'.$SITE_NAME.'.'.make_fin_url($lang,$site_id).'/restricted/GenererCGV.php?action=display';
		$tmpName = $this->getPDFFormat();
		$tmpPath = $this->getPDFdir();
		$PinPDF = new PinPDF($lang);
		$PinPDF->addTodo($url, $tmpName, $tmpPath);
		$resultInfo = $PinPDF->curlPin();
		if(!is_array($resultInfo) || !isset($resultInfo['liste_pdf']) || ($resultInfo['liste_pdf'][0]['GENERATION'] != 'ok') || ($resultInfo['liste_pdf'][0]['COPIE'] != 'ok')) {
			$this->errMsg = "PDF not created.";
		}
		return true;
	}
	/**
	 * loading and setting of variables
	 * sets to generate the PDF
	 */
	function loadSet(){
		$languages = array("Fr","En","It","De","Es");
		$dir = array("ae","di","ne","me");

		foreach($dir as $site_id){
			$this->setPDFdir($site_id);

			foreach($languages as $lang){
	 			$this->setPDFFormat($lang);
	 			$this->generatePDFFile($lang,$site_id);
			}
		}
	}
}
?>