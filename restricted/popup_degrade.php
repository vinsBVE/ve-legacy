<?php
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete.func.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
	<head>
		<meta http-equiv="Content-type" content="text/html;charset=<?=PROJECT_CHARSET?>" />
		<title><?=$nomsoc?></title>
	</head>
	<body style="padding: auto; margin: 0px; background-color: <?php echo $SITE_BGCOLOR;?>; text-align: center;">
		<div style="text-align: center; margin: 32px auto; color: #FFFFFF; border: 1px solid #FFFFFF; width: 890px;">
			<?php
			$__GLOB__->NoteDebug->Calque();
			echo getDownGraded($s,$w,null,$l,0);
			$__GLOB__->NoteDebug->Affiche();
			?>
		</div>
	</body>
</html>