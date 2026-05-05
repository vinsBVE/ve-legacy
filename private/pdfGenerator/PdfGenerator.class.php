<?php

/**
 * 	Generic PDF Generator class that generates the PDF(s) to the given $_path
 *  from the pages of $_listUrls
 */
Class PdfGenerator{

	protected $_filename;
	protected $_listUrls;
	protected $_path;
	protected $_setCutyCapt; //to set the CutyCapt generating


	/**
     * Class constructor
     * @param bool $setAboutWin : to set the CutyCapt generating
     */
	public function __construct($filename, $listUrls, $path, $setCutyCapt = false){
 		$this->_filename = $filename;
		$this->_listUrls = $listUrls;
		$this->_path	 = $path;
		$this->_setCutyCapt  = $setCutyCapt;
	}

	/**
	 * Generates the PDF file(s)
	 */
	public function process(){
		include_once(Application::getPathBeginning().'/private/PinPDF.class.php');
		$pathTodo = ''; // empty string as there is no need to make copies from the win server

		$PinPDF = new PinPDF('None');
		$verbose = Application::getRequestParameterValue('verbose');
		if(Application::getContext()=="DEV" && isset($verbose))	$PinPDF->setVerbose(true);
		/*
		 * To set the CutyCapt generating on
		 */
		if($this->_setCutyCapt){
			$PinPDF->setCutyCapt();
		}

       	foreach($this->_listUrls as $filenames => $urls){
     		$PinPDF->addTodo($urls, $filenames, $pathTodo);
     	}

     	$PinPDF->fillJoin($this->_filename, $this->_path);
     	$generated = $PinPDF->curlPin();

     	if(!is_array($generated) || !isset($generated['regroup_pdf']) || in_array('nok', $generated['regroup_pdf'])){
			$this->sendAlertMail($generated['regroup_pdf']);
		}
	}
	public function processSingle(){
		include_once(Application::getPathBeginning().'/private/PinPDF.class.php');
		$pathTodo = ''; // empty string as there is no need to make copies from the win server

		$PinPDF = new PinPDF('None');
		$verbose = Application::getRequestParameterValue('verbose');
		if(Application::getContext()=="DEV" && isset($verbose))	$PinPDF->setVerbose(true);
		/*
		 * To set the CutyCapt generating on
		 */
		if($this->_setCutyCapt){
			$PinPDF->setCutyCapt();
		}

       	foreach($this->_listUrls as $filenames => $urls){
     		$PinPDF->addTodo($urls, $filenames, $this->_path);
     	}

     	$generated = $PinPDF->curlPin();
     	if(!is_array($generated) || in_array('nok', $generated)){
			$this->sendAlertMail("erreur");
		}
	}

	/**
	 * Sends an alert mail
	 */
	protected function sendAlertMail($generated){
		if($generated['GENERATION'] != 'ok'){
			$info = $this->_filename." is not generated in the win server!\n";
		}
		else{
			$info = $this->_filename." is not copied from the win server!\n";
		}
		$to = "technical@".make_fin_url().", isabelle.lecomte@".make_fin_url();
		$subject = 	"WARNING : ".$this->_filename." PdfGenerator CRON job failed";
		$content = 	"WARNING : ".$this->_filename." PdfGenerator CRON job is failed and ".$this->_filename." may not be created\n\n".
					"Generating Information : \n\n".$info."\n\n".
					"Information Array : \n" . var_export($generated,true) . "\n";
		$moreheader = "From:PdfGenerator_".$this->_filename."@".make_fin_url()."\n";

        require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
		if(mail_htmltxt($to, $subject, '', $content, $moreheader) === false){
			echo "\n".$info."\nSending alert mail to ".$to." failed\n";
		}
		else{
			echo "\n".$info."\nAlert mail sent\n";
		}
	}
}

?>