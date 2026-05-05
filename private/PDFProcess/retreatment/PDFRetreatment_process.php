<?php
error_reporting(0XFFFF ^ E_STRICT);
/**
 * Becarefull this script can be dangereous for CPU and RAM loading.
 */
$sourceID = Application::getRequestParameterValue('sourceID');
if (isset($sourceID) && is_numeric($sourceID)) {
	$sourceID = (int)$sourceID;
} else {
	die("No PDF id\n");
}
$start    = Application::isSetRequestParameter('start');
$kill     = Application::isSetRequestParameter('kill');
$copy     = Application::isSetRequestParameter('copy');
$density  = (int)Application::getRequestParameterValue('density', NULL);
if ($density == 0) {
	$density = 100;
}

require_once Application::getPathBeginning().'/private/PDFProcess/retreatment/PDFRetreatment.class.php';
$density = min(300, $density);
try {
	$pdf_retreament = new PDFRetreatment($sourceID, $density);

	if ($kill) {
		print $pdf_retreament->kill();
	} elseif ($copy) {
		print $pdf_retreament->eraseVO();
	} elseif ($start) {
		print $pdf_retreament->retreat();
		flush();
	} else {
		$pdf_retreament->displayPDF();
	}
} catch (Exception $e) {
	print $e->getMessage();
	if (Application::getContext() === 'DEV') {
		print '<pre>'.$e->getTraceAsString().'</pre>';
	}
}