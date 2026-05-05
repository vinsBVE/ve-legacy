<?PHP

function fixEncoding($in_str){
  $cur_encoding = mb_detect_encoding($in_str) ;
  if($cur_encoding == "UTF-8" && mb_check_encoding($in_str,"UTF-8"))
    return $in_str;
  else
    return utf8_encode($in_str);
}

/**
*
* this class is the client side application which turn urls into pdf files using PINPDF library
* the transformation is done on win.directindustry.com
*
*/

class PinPDF {

	/**
	*	array : list of urls and other informations to build pdfs with
	*/
	var $listeTodo = array();

	/**
	*	false or array : informations to join the pdfs which are to be built into a single one
	*/
	var $joinData;

	/**
	*	string : the directory in which we build the pdf in win.directindustry.com
	*/
	var $defaultWinRepository = 'C:\www\pdf_maker\pdf\\';

	/**
	*	string : the script that does the transformation
	*/
	var $scriptWin;

	/**
	*	string : do echo ?
	*/
	var $verbose;



	function PinPDF($l){
		$this->joinData=false;
		$this->verbose=false;
		$this->scriptWin= 'http://win.'.make_fin_url().'/pdf_maker/Pin_html2pdf.php';
	}
	/**
	*	changing the win script name to use the CutyCapt generator
	*	Development #1958
	*	http://cutycapt.sourceforge.net/
	*/
	function setCutyCapt(){
		$this->scriptWin= 'http://win.'.make_fin_url().'/pdf_maker/Pin_PDF_CutyCapt.php';
	}

	function setVerbose($v){
		if(!$v){
			echo "verbose off\n";
			$this->verbose = false;
		}
		else{
			echo "verbose on\n";
			$this->verbose = true;
		}
	}

	function getVerbose(){
		return $this->verbose;
	}

	function verbose($toEcho,$htmlComment=true){

		if($this->getVerbose()){
			if($htmlComment) echo "<!-- \n";
			echo $toEcho;
			if($htmlComment) echo "--> \n";
			return true;
		}
		return false;
	}

	/**
	*
	* Add a line into $this->listeTodo
	* @param url string, 			the url to be transformed in pdf
	* @param filename string,		the name we want to give to the pdf
	* @param dossierLinux string,	the directory (distant) in which we do the ftp copy
	* @param dossierWin string,		the directory (local) in which the pdf is built
	* @param id_pdf string,			the id of the pdf (it can be usefull for the script that called)
	*
	*/
	function addTodo($url,$filename,$dossierLinux,$dossierWin='',$id_pdf=''){
		if($dossierWin==''){
			$dossierWin = $this->defaultWinRepository;
		}

		$structure = array(
						'url'=>urlencode($url),
						'filename'=>urlencode($filename),
						'dossier_linux'=>urlencode($dossierLinux),
						'dossier_win'=>urlencode($dossierWin),
						'id_pdf'=>$id_pdf
						);
		$this->listeTodo[] = $structure;
	}

	/**
	*
	* Add a line into $this->listeTodo
	* @param fileName string,		the name we want to give to the pdf
	* @param dossierLinux string,	the directory (distant) in which we do the ftp copy
	* @param dossierWin string,		the directory (local) in which the pdf is built
	*
	*/
	function fillJoin($fileName,$dossierLinux,$dossierWin=''){
		if($dossierWin==''){
			$dossierWin = $this->defaultWinRepository;
		}

		$this->joinData = array(
						'filename'=>urlencode($fileName),
						'dossier_linux'=>urlencode($dossierLinux),
						'dossier_win'=>urlencode($dossierWin)
						);
	}


	/**
	*
	* do a curl call to the script that build the pdfs
	* @return false if it failed
	*         array (containing informations on built pdfs) if succeed
	*/
	function curlPin(){

		global $SITE_NAME, $SITE_LABEL, $SITE_ID;
if(empty($SITE_NAME))$SITE_NAME = Application::getSiteName();
if(empty($SITE_LABEL))$SITE_LABEL = Application::getSiteLabel();
if(empty($SITE_ID))$SITE_ID = Application::getSiteId();
		$curl=curl_init($this->scriptWin);
		$ok = curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
		if(!$ok) $this->verbose("erreur lors du setting de CURLOPT_RETURNTRANSFER");
		$ok = curl_setopt($curl, CURLOPT_FOLLOWLOCATION, TRUE);
		if(!$ok) $this->verbose("erreur lors du setting de CURLOPT_FOLLOWLOCATION");

		$data = array(
			'SITE_NAME' => $SITE_NAME,
			'SITE_LABEL' => $SITE_LABEL,
			'SITE_ID' 	=> $SITE_ID,
			'todo' => serialize($this->listeTodo),
			'joinData' => serialize($this->joinData)
		);

		$this->verbose("\$data = " . var_export($data,true));


		$ok = curl_setopt($curl, CURLOPT_POST, 1);
		if(!$ok) $this->verbose("erreur lors du setting de CURLOPT_POST");
		$ok = curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
		if(!$ok) $this->verbose("erreur lors du setting de CURLOPT_POSTFIELDS");
		$source = curl_exec($curl);
		if ($source){
				$tpsreponse=curl_getinfo($curl,CURLINFO_TOTAL_TIME);
				$tailledoc=curl_getinfo($curl,CURLINFO_SIZE_DOWNLOAD);
				$httpStatus=curl_getinfo($curl,CURLINFO_HTTP_CODE);
				$urlRelle=curl_getinfo($curl,CURLINFO_EFFECTIVE_URL);

				$infoCurl = 'curl ok
				$tpsreponse = '.$tpsreponse.'
				$tailledoc = '.$tailledoc.'
				$httpStatus = '.$httpStatus.'
				$urlRelle = '.$urlRelle.'
				$source = '.$source.'
				';
				$this->verbose($infoCurl);
				$PDFInfos = $this->xml2array($source);

				curl_close($curl);
				return $PDFInfos;
		}
		else{
			$this->verbose("curl nok");
			curl_close($curl);
			return false;
		}
	}

	/**
	*
	* turn an xml string into an array
	* @param xmlData (string) xml formated
	* @return array
	*
	*/
	function xml2array($xmlData){
		$xml_parser = xml_parser_create();

		xml_parse_into_struct($xml_parser, $xmlData, $vals, $index);
		xml_parser_free($xml_parser);

		$params = array();
		$level = array();
		foreach ($vals as $xml_elem) {
			if ($xml_elem['type'] == 'open') {
				if (array_key_exists('attributes',$xml_elem)) {
					list($level[$xml_elem['level']]/*,$extra*/) = array_values($xml_elem['attributes']);
				}
				else{
					$level[$xml_elem['level']] = $xml_elem['tag'];
				}
			}
			if ($xml_elem['type'] == 'complete') {
				$start_level = 1;
				$php_stmt = '$params';
				while($start_level < $xml_elem['level']) {
				  $php_stmt .= '[$level['.$start_level.']]';
				  $start_level++;
				}
				$php_stmt .= '[$xml_elem[\'tag\']] = $xml_elem[\'value\'];';
				eval($php_stmt);
			}
		}

		$this->verbose("xml2array : \$xmlData = $xmlData\n");
		$this->verbose("xml2array : \$params = " . var_export($params,true));

		return $params['PDF_REPORT'];

	}

}
?>