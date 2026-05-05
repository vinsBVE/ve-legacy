<?php
/**
 * Created on : December 10, 2010
 * ~ LJR ~
 */
	include_once(Application::getPathBeginning().'/restricted/lib/LibCache.class.php');

	//----------------------------------------------------------------------------------------------------------------------------------
	//														INITIALIZATION
	//----------------------------------------------------------------------------------------------------------------------------------
	$elementName = $_POST['elementName'];
	$constructorList = $_POST['Parameters'];
	$constructorList['language'] = (trim($constructorList['language'])=='')? true : $constructorList['language'];
    ob_start();
    // write output
    LibCache::enableLogMessage();
    LibCache::rebuildElementCache($elementName, array($constructorList), true);
    $output = ob_get_contents();
    ob_end_clean();

	//----------------------------------------------------------------------------------------------------------------------------------
	//													   SUPPORT FUNCTIONS
	//----------------------------------------------------------------------------------------------------------------------------------
	function sendHttpHeaders(){
		header('Expires: '.gmdate('D, d M Y H:i:s', (strtotime('now')+2)).' GMT');
		header('Cache-Control: public, max-age=5');
		header('Keep-Alive: timeout=2, max=100');
		header('Content-Type: text/xml; charset=' . PROJECT_CHARSET);
	}

	//----------------------------------------------------------------------------------------------------------------------------------
	//													  PRINT OUT RESPONSE
	//----------------------------------------------------------------------------------------------------------------------------------
	$response = '';
	$response .= '<?xml version="1.0" encoding="' . PROJECT_CHARSET . '"?>
<response>
	<data>
		<![CDATA[
			<htmlcontent>
				<div class="status">Done! Click here for more info.</div>
				<div class="text" style="display:none">'. nl2br($output) .'</div>
			</htmlcontent>
		]]>
	</data>
	<js>
		<endEvals>//<![CDATA[
			$("#'.$elementName.'_result .status").click(function() {$("#'.$elementName.'_result .text").slideDown("slow")});
		//]]>
		</endEvals>
	</js>
</response>
	';
	sendHttpHeaders();
	echo $response;

?>