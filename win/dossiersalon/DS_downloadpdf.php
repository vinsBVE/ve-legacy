<?php
if( file_exists($_REQUEST["dossier"]) ){
	header("Content-Type: application/pdf");
	header("Content-Length: ".filesize($_REQUEST["dossier"]) );
	header("Content-Disposition: attachment; filename=".rawurldecode($_REQUEST["dossier"]));
	readfile($dossier);
	die("");
}
?>
<script language="javascript">window.close();</script>