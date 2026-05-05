<?php
session_start();
$add = $_SESSION["previewEdit"];
session_destroy();

echo '<html>
		<title>Previsualisation</title>
		<body>' . $add . '</body>
	</html>';


?>