<?php
	/* 
	 * Generate PDF
	 */

	require_once(Application::getPathBeginning()."/private/pdfGenerator/PdfGenerator.class.php");
	
	$RefFicheList = $_POST["RefFicheList"]?$_POST["RefFicheList"]:'';
	
	
	if(empty($RefFicheList))
	{
		echo "Empty list of RefFiches! No PDF file Exported";
		exit;
	}
		
 	$RefFiches = explode("|", $RefFicheList);
 	
 	$dateTime = date("Ymd_His");
 	
	$_filename = 'salon'.$dateTime.'.pdf';

	$_listUrls = array();
		
	foreach($RefFiches as $RefFiche)
	{
		$url = "https://".make_url_site()."/restricted/salon/salonGenerator.php?RefFicheList=$RefFiche";
		$_listUrls['salon'.$dateTime.$RefFiche.'.pdf'] = $url;
	}
	
	$_path = Application::getPathBeginning().'/data_'.Application::getSiteId().'/salon/pdf/';

	$pdfGenerator = new PdfGenerator($_filename, $_listUrls, $_path, true );
	$result = $pdfGenerator->process();
	
	$file = $_path.$_filename;
	//echo $file;
	if(file_exists($file))
		{
			header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header('Content-Disposition: inline; filename='.$_filename);
			header('Content-Transfer-Encoding: binary');
			header('Expires: 0');
			header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
			header('Pragma: public');
			header('Content-Length: ' . filesize($file));
			ob_clean();
			flush();
			readfile($file);
			exit;
		}
		else
		{
			echo "PDF file is not exist";
			
		}
	
?>