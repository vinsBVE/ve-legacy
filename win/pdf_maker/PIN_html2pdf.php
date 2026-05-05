<?php
/*
* this script run on win.directindustry.com which is a windows server
* this script turns urls into pdf files using the PinPDf library
* at the end of the process, it makes an ftp copy of these pdfs to the specific directories on linux server  
* it is called by the script /private/PinPDF.class using curl
* it echoes an output which looks like xml format
* it is also possible to join all the produced pdf into a single one
*
* here are the parameters expected 
*
* 
*  SITE_LABEL 	string
*  SITE_NAME 	string
*  SITE_ID 		string
*  todo : it contains all the urls that have to be turned into pdf (+ other infos)
*		Array(
*			[0] => Array(
*					'url' => string, 			//the url (urlencoded) to be transformed in pdf
*					'dossier_win' => string,	//the directory (local) in which the pdf is built
*					'dossier_linux' => string,	//the directory (distant) in which we do the ftp copy
*					'filename' => string,		//the name we want to give to the pdf
*					'id_pdf' => string,			//the id of the pdf (it can be usefull for the script that called)
*				)
*			[1] => ...
*			)
*		
* joinData : if it is set, it contains information to join all the produced pdf into a single one
*		 Array(
*			'dossier_win' => string,	//the directory (local) in which the pdf is built
*			'dossier_linux' => string,	//the directory (distant) in which we do the ftp copy
*				'filename' => string,		//the name we want to give to the pdf
*			)
*		)
*
*
*
*/

error_reporting(0);
ob_start();
if(!function_exists('traitement_url')){
	function traitement_url($url){
		$url = strtr($url, "¥µÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ", "SOZsozYYuAAAAAAACEEEEIIIIDNOOOOOOUUUUYaaaaaaaceeeeiiiionoooooouuuuyy");
		$url = str_replace("ß","ss",$url);
		$url = str_replace("&#39;","'",$url);
		$url = preg_replace("/[^a-z0-9\-]/i"," ",$url); // On garde les A-Z a-z 0-9 et le caractere "-"
		$url = str_replace(" ","-",$url);
		$url = strtolower($url);
		$url = preg_replace("/\-+/","-",$url);
		
		$pos = strrpos($url,'-');
		if ($pos === false) {
		}
		elseif (strrpos($url,'-') == (strlen($url)-1)){
			$url = substr($url,0,strlen($url)-1);
		}
		return $url;
	}
	
	function copie_ftp($fichier_from, $fichier_to){

		$nb_res = 0;
		$res = TRUE;
		$my_ftp_context = stream_context_create(array('ftp' => array('overwrite' => TRUE)));
		if(is_file($fichier_from)){
			$handle_r = fopen($fichier_from, "r");
			$handle_w = fopen($fichier_to, "wb",false,$my_ftp_context);
			if ($handle_r && $handle_w) {
				$buffer = "";
				while (!feof($handle_r)) {
					$buffer = fgets($handle_r, 4096);
					$res = fwrite($handle_w,$buffer);
					if($res === FALSE){
						echo("Impossible d'écrire dans le fichier ($fichier_to)\n");
						break;
					}
					else{
						$nb_res += $res;
					}
				}
			}
			
			if($handle_r){
				fclose($handle_r);
			}
			if($handle_w){
				fclose($handle_w);
			}
		}
		else{
			echo($fichier_from." n'est pas un fichier ! \n");
		}
		
		if($res === FALSE){
			echo("la copie de ".$fichier_from." a ".$fichier_to." a echouee ! \n");
		}
		elseif($res === TRUE){
			echo("la copie de ".$fichier_from." a ".$fichier_to." n'a pas eu lieu! \n");
			return false;		
		}
		else{
			echo ("la copie de ".$fichier_from." a ".$fichier_to." a reussie ! \n");
			$res = $nb_res;
		}
		return $res;
	}
	
	
	function array_to_xml($array, $level=1, $id=false) {
        $xml = '';
	   // if ($level==1) {
	   //     $xml .= "<array>\n";
	   // }
		foreach ($array as $key=>$value) {
			$key = strtolower($key);
			if (is_object($value)) {$value=get_object_vars($value);}// convert object to array
			
			if (is_array($value)) {
				$multi_tags = false;
				foreach($value as $key2=>$value2) {
				 	if (is_object($value2)) {$value2=get_object_vars($value2);} // convert object to array
					if (is_array($value2)) {
						$xml .= str_repeat("\t",$level)."<$key id='$key2'>\n";
						$xml .= array_to_xml($value2, $level+1);
						$xml .= str_repeat("\t",$level)."</$key>\n";
						$multi_tags = true;
					} 
					else {
						if (trim($value2)!='') {
							if (htmlspecialchars($value2, ENT_COMPAT, PROJECT_CHARSET)!=$value2) {
								$xml .= str_repeat("\t",$level).
										"<$key2><![CDATA[$value2]]>". // changed $key to $key2... didn't work otherwise.
										"</$key2>\n";
							} else {
								$xml .= str_repeat("\t",$level).
										"<$key2>$value2</$key2>\n"; // changed $key to $key2
							}
						}
						$multi_tags = true;
					}
				}
				if (!$multi_tags and count($value)>0) {
					$xml .= str_repeat("\t",$level)."<$key>\n";
					$xml .= array_to_xml($value, $level+1);
					$xml .= str_repeat("\t",$level)."</$key>\n";
				}
		  
			 } 
			 else {
				if (trim($value)!='') {
				 	//echo "value=$value<br>";
					if (htmlspecialchars($value, ENT_COMPAT, PROJECT_CHARSET)!=$value) {
						$xml .= str_repeat("\t",$level)."<$key>".
								"<![CDATA[$value]]></$key>\n";
					} 
					else {
						$xml .= str_repeat("\t",$level).
								"<$key>$value</$key>\n";
					}
				}
			}
		}
	   //if ($level==1) {
		//    $xml .= "</array>\n";
	   // }
		return $xml;
	}

	
	
}


ini_set("max_execution_time","0");
reset($_POST);

//echo "<!-- \$_REQUEST = ".print_r($_REQUEST,true)." -->\n";
//echo "<!-- \$_POST = ".print_r($_POST,true)." -->\n";
//echo "<!-- \$_SERVER = ".print_r($_SERVER,true)." -->\n";

$SITE_LABEL = $_REQUEST["SITE_LABEL"];
$SITE_NAME = $_REQUEST["SITE_NAME"];
$SITE_ID = $_REQUEST["SITE_ID"];

$TEST = false;
if(preg_match("/dev([A-Za-z])/",$SITE_NAME,$tab)){
	$TEST = true;
}


$ftp_user = "virexp";
$ftp_pass = "PourTousLesBes0ins...";
if($TEST){
	$ftp_host = "di46.directindustry.com";
}
else{
	$ftp_host = "ftp.".strtolower($_REQUEST['SITE_LABEL']).".com";
}
$racine_linux = "ftp://".$ftp_user.":".$ftp_pass."@".$ftp_host;

	
if(isset($_REQUEST['todo'])){
	
	$todo = $_REQUEST['todo'];
	echo "ok, todo est dans \$_REQUEST son type = ".gettype($todo)."\n";
	echo "av deserialisation \$todo = ".var_dump($todo)." \n"; 
	$todo = unserialize($todo);
	if($todo === FALSE){
		echo "la deserialisation de \$todo a foiré, 2eme chance \n";
		$todo = unserialize(stripslashes($_REQUEST['todo']));
		if($todo === FALSE){
			echo "la deserialisation de \$todo a ENCORE foiré \n";
		}
	}
	echo "ap deserialisation \$todo = ".var_dump($todo)." \n"; 
}
else{
	echo "arg, todo n est pas dans \$_REQUEST \n";
	$todo = array();
}

if(isset($_REQUEST['joinData'])){
	$joinData = $_REQUEST['joinData'];
	echo "ok, joinData est dans \$_REQUEST son type = ".gettype($joinData)."\n";
	echo "av deserialisation \$joinData = ".var_dump($joinData)." \n"; 
	$joinData = unserialize($joinData);
	if($joinData === FALSE){
		echo "la deserialisation de \$joinData a foiré, 2eme chance \n";
		$joinData = unserialize(stripslashes($_REQUEST['joinData']));
		if($joinData === FALSE){
			echo "la deserialisation de \$joinData a ENCORE foiré \n";
		}
	}
	echo "ap deserialisation \$joinData = ".var_dump($joinData)." \n"; 
}
else{
	echo "arg, joinData n est pas dans \$_REQUEST \n";
	$joinData = false;
}

echo "\$todo = ".print_r($todo,true)." \n";



$pdf2join = array();
$id = $_REQUEST["SITE_ID"]."_".$_POST["s"]."_".$_POST["l"];
reset($todo);

$tabExtension = array("Fr"=>"fr", "En"=>"com","De"=>"de","Es"=>"es", "It"=>"it");
if(strpos($_SERVER['SERVER_NAME'], 'archiexpo') ){
    $siteId = 'ae';
}else if( strpos($_SERVER['SERVER_NAME'], 'nauticexpo') ){
    $siteId = 'ne';
}else if( strpos($_SERVER['SERVER_NAME'], 'medicalexpo') ){
    $siteId = 'me';
}else{
    $siteId = 'di';
}

$_info = array();

foreach($todo as $k=>$tab_info){
   		
	$objPDF = new COM("pinPDFLib.cPDF");
	$objPDF->PaperSize 	= 8;
	$objPDF->LicenseKey = "372-463-413-443-2014-PTX";
	$objPDF->Url 		= urldecode($tab_info['url']);
	$objPDF->OutputPath = urldecode($tab_info['dossier_win']).$siteId.DIRECTORY_SEPARATOR;
	$objPDF->FileName 	= urldecode($tab_info['filename']);
	
	$id_pdf = '';
	if(isset($tab_info['id_pdf']) && $tab_info['id_pdf']){
		$id_pdf = $tab_info['id_pdf'];
	}
	
	$indice = 'pdf_'.($id_pdf?$id_pdf:$k);
	//echo "\$objPDF->Url = ".$objPDF->Url."\n";
	//echo "\$objPDF->OutputPath = ".$objPDF->OutputPath."\n";
	//echo "\$objPDF->FileName = ".$objPDF->FileName."\n";
	
	if($objPDF->Process()){
		/* echo "<script language='javascript' type='text/javascript'>document.getElementById('td".$k."').style.backgroundColor='#00FF00';</script>"; */
		echo "copie_ftp(".$objPDF->OutputPath.$objPDF->FileName.", ".$racine_linux.urldecode($tab_info['dossier_linux']).$objPDF->FileName.")\n";
		if( copie_ftp($objPDF->OutputPath.$objPDF->FileName, $racine_linux.urldecode($tab_info['dossier_linux']).$objPDF->FileName) ){
			echo "copie réussie";
			$_info[] = array(
							'file_name'=>urldecode($tab_info['dossier_linux']).urldecode($tab_info['filename']),
							'generation'=>'ok',
							'copie'=>'ok',
							'id_pdf'=>$id_pdf
						);
		}
		else{
			echo "copie echouée";
			$_info[] = array(
							'file_name'=>$objPDF->OutputPath.$objPDF->FileName,
							'generation'=>'ok',
							'copie'=>'nok',
							'id_pdf'=>$id_pdf
						);
		}
	}
	else{
			$_info[] = array(
							'file_name'=>$objPDF->OutputPath.$objPDF->FileName,
							'generation'=>'nok',
							'copie'=>'nok',
							'id_pdf'=>$id_pdf
						);
		/* echo "<script language='javascript' type='text/javascript'>document.getElementById('td".$k."').style.backgroundColor='#FFB900';</script>"; */
	}
	
	if($joinData){
		$pdf2join[] = $objPDF->OutputPath.$objPDF->FileName;
	}
}

$_infoPINPDF['liste_pdf'] = $_info;

if( $pdf2join ) {
	
	require('C:\www\fpdi\fpdi.php'); 
	
	//$fichier_final=$base_dir.$nom_dossier;
	$fichier_final = urldecode($joinData['dossier_win']).$siteId.DIRECTORY_SEPARATOR.urldecode($joinData['filename']);
	$pdf =& new FPDI(); 
	
	foreach($pdf2join as $nomPage){
		$pagecount = $pdf->setSourceFile($nomPage); 
		$tplidx = $pdf->importPage(1, '/BleedBox'); 
	 
		$pdf->addPage(); 
		$pdf->useTemplate($tplidx, 5, 5,200);
	}
	if(file_exists($fichier_final)){
		unlink($fichier_final);
	}
	$pdf->Output($fichier_final);
	if(file_exists($fichier_final)){
		//echo "copie_ftp(".$fichier_final.", ".$racine_linux.urldecode($joinData['dossier_linux']).urldecode($joinData['filename']).")\n";
		if( copie_ftp($fichier_final, $racine_linux.urldecode($joinData['dossier_linux']).urldecode($joinData['filename'])) ){
			//echo "copie réussie";
			$_infoRegroupPDF['regroup_pdf'] = array(
								'file_name'=>urldecode($joinData['dossier_linux']).urldecode($joinData['filename']),
								'generation'=>'ok',
								'copie'=>'ok'
							);
		}
		else{
			//echo "copie echouée";
			$_infoRegroupPDF['regroup_pdf'] = array(
								'file_name'=>$racine_linux.urldecode($joinData['dossier_linux']).urldecode($joinData['filename']),
								'generation'=>'ok',
								'copie'=>'nok'
							);
		}
	}
	else{
		$_infoRegroupPDF['regroup_pdf'] = array(
							'file_name'=>$racine_linux.urldecode($joinData['dossier_linux']).urldecode($joinData['filename']),
							'generation'=>'nok',
							'copie'=>'nok'
						);
	}
	
	//echo "<a style='color:#FFFFFF' target='_blank' href='".$base_url.$_REQUEST["SITE_ID"]."_".$_REQUEST["s"]."/".$nom_dossier."'>".$nom_dossier." - (".round(filesize($base_dir.$nom_dossier)/1024)." ko)</a><br>\n";
}

echo "\$_infoPINPDF = ".print_r($_infoPINPDF,true)."\n";
$out = ob_get_contents();
$xml_liste_pdf = array_to_xml($_infoPINPDF);
$xml_join = array_to_xml($_infoRegroupPDF);

ob_end_clean();
echo '
<pdf_report>';
?>
<div id='liste_pdf'>
<?php echo $xml_liste_pdf;?>
</div>
<div id='regroup_pdf'>
<?php echo $xml_join;?>
</div>
<?php
echo "<div id='debug'>\n$out\n</div>";

echo '
</pdf_report>';?>
