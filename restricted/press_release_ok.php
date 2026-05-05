<?php
include("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
?>
<html>
<head>
<title><?= str_replace('%%NomSociete%%', '', Translate(454)) ?></title>

</head>
<body bgcolor='<?=$SITE_BGCOLOR?>'>
<center>
<br><br>
<img src='/images_<?=$SITE_ID?>/2ai/logo.gif' border=0 alt=''>
<br><br><br>
<font face='arial,helvetica,sans-serif' size=2 color='#FFFFFF'><?= Translate(649) ?></font>
<br><br><br><br><br>
<a href='javascript:window.close();' style="color: #FFF";>
<?= Translate(437)?>
</a>
<br>
<?= Translate(376);?>
</center>
</body>
</html>