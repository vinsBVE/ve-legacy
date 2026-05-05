<?php
include("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
if( preg_match("/(....\-..\-..),(....\-..\-..)/", $d, $bouts) ) {
	$start = $bouts[1];
	$end = $bouts[2];
}
else {
	$end = date("Y-m-d");
	$start = ($first)?($first):($end);
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
<title><?= Translate(531);?></title>
<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
<script type="text/javascript">
//<![CDATA[
function submit_and_close(){
	with(document.date_form.start){
		if( value.indexOf("-") != 4 || value.lastIndexOf("-") != 7 || value.length != 10 ) {
			return;
		}
	}
	with(document.date_form.end){
		if( value.indexOf("-") != 4 || value.lastIndexOf("-") != 7 || value.length != 10 ) {
			return;
		}
	}
	window.opener.set_date_interval(document.date_form.start.value+","+document.date_form.end.value);
	window.close();
}
//]]>
</script>
</head>
<body style="background-color:<?= $SITE_BGCOLOR ?>;margin:0px;">
<form name="date_form" method="post" action="">
	<table bgcolor="#FFFFFF" cellspacing="1" cellpadding="3" align="center" width="100%" height="100%">
		<tr bgcolor="<?= $SITE_FGCOLOR ?>">
			<td colspan="2" align="left">
				<font face="Arial,helvetica,sans-serif" size="2" color="#000000"><b><?= Translate(531) ?></b></font>
			</td>
		</tr>
		<tr bgcolor="<?= $SITE_FGCOLOR ?>">
			<td align="right">
				<font face="Arial,helvetica,sans-serif" size="1" color="#000000"><?= Translate(532) ?></font>
			</td>
			<td>
				<input type="text" size="8" name="start" style="font-family:Arial,helvetica,sans-serif;font-size:xx-small" value="<?= $start ?>">
			</td>
		</tr>
		<tr bgcolor="<?= $SITE_FGCOLOR ?>">
			<td align="right">
				<font face="Arial,helvetica,sans-serif" size="1" color="#000000"><?= Translate(533) ?></font>
			</td>
			<td>
				<input type="text" size="8" name="end" style="font-family:Arial,helvetica,sans-serif;font-size:xx-small" value="<?= $end ?>">
			</td>
		</tr>
		<tr bgcolor="<?= $SITE_FGCOLOR ?>">
			<td colspan="2" align="center">
				<input style="font-family:Arial,helvetica,sans-serif;font-size:xx-small" type="button" name="btn" value=" OK " onClick="submit_and_close()">
			</td>
		</tr>
	</table>
</form>
</body>
</html>