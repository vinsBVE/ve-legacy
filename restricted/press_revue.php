<?php
include_once("/home/dirind/www/".$SITE_NAME."/private/PoPImage.class.php");
?>

<html>
<head>
	<title><?= $SITE_LABEL ?></title>
</head>

<body onLoad="javascript:window.moveTo(0,0); window.resizeTo((document.getElementById('img_id').width)+30,(document.getElementById('img_id').height)+100);">
	<img id="img_id" src="/images_<?= $SITE_ID ?>/parution/parution-g/<?=$part?>.jpg"/>
</body>
</html>
