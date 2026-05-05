
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
<title>Examples</title>
</head>
<body>
<?php
function table($files, $re = NULL) {

	echo "<table cellpadding='4'>";

	foreach($files as $key => $file) {

		if($key%2 == 0) {
			echo "<tr>";
		}

		if($re === NULL or preg_match("/" . $re . "/", $file)) {
			image($file);
		}

		if($key%2 == 1) {
			echo "</tr>";
		}


	}

	if($key%2 == 0) {
		echo "</tr>";
	}

	echo "</table>";

}

function image($file) {
	global $SITE_NAME;
	$file2 = preg_replace("/\/home\/dirind\/www\/".$SITE_NAME."/","",$file);

	echo "<td>
		<h3>".$file."</h3>
		<a href='".$file2."'><img src='".$file2."' style='border: 0px'/></a>
	</td>";
}
?>
<h2>Artichow examples</h2>
<?php
$glob = glob("/home/dirind/www/".$SITE_NAME."/scripts/artichow/examples/*.php");
print_r($glob);

table($glob, "[a-z]+\-[0-9]{3}\.php");
/*?>
<h2>Artichow.org examples</h2>
<?php
$glob = glob("site/*.php");

table($glob);
?>
<h2>Artichow tutorials</h2>
<?php
$glob = glob("tutorials/*.php");

table($glob);*/
?>
</body>

</html>
