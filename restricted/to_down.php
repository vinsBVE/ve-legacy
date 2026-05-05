<?
	if(stristr($down,".."))
		die();
	header('Pragma: private');
	header('Cache-control: private, must-revalidate');
	header("content-type: application/octet-stream");
	header('Content-Disposition: attachment; filename="'.basename($down).'"');
	flush();
	readfile("/home/dirind/www/" . $SITE_NAME . "/images_" . $SITE_ID . "/" .  $down);
?>
