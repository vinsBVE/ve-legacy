<?php
require_once (Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');
require_once (Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementProduct.class.php');
ini_set('max_input_time',0);

if (!isset($SITE_ID)) {

	// Initialiser l'identifiant du site.
	$SITE_ID   = $argv[1];
	// Initialiser le nom du site.
	$SITE_NAME = $argv[2];

	// Inclure.
	include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";

}
$sql = "SELECT
									id,
									idProduit,
									langue
							FROM
									videoProduit
							where
									statut = '1'
";


//run
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
	<head>
		<!--<link href="./img/favicon.ico" rel="SHORTCUT ICON">-->
		<link href="/private/admin.css.php" rel="stylesheet" type="text/css"/>
		<meta http-equiv="Content-type" content="text/html;charset=<?=PROJECT_CHARSET?>"/>
		</head>
	<body bgcolor="<?php echo $SITE_BGCOLOR; ?>">
	<h1 style="background:<?php echo $SITE_FGCOLOR;?>;"><?php echo $SITE_NAME ;?> : Detect missing thumbnail for Videos with Statut = 1</h1>
		<br/>
		<center>
			<table border="0" cellpadding="3" cellspacing="0" class="admintable">
<?php
$query = mysql_load_balanced_query($sql);
	echo '';
while( $result = mysql_fetch_assoc($query) ){

	$objProduct = Application:: createObject('ElementProduct', array($result['idProduit'],'Fr'));
	$keyword = $objProduct->getKeyword();
	$id =  $result["id"];

	$videoURL = LibUrl::getUrlVideoPicture($id,$keyword);

	if($videoURL == '' || $videoURL == false){
		$company = $objProduct->getCompanyName();
		echo '<tr><td>Company:'.$company.'</td><td>Product:'.$result['idProduit'].' Video:'. $id.'</td><td>
		<a href="'.LibUrl::getBaseUrl('admin','Fr').'/private/GestionThumbnailsVideo.php?action=voir&identifiantThumbnail='.$id.'" target="_blank">Fix</a></td></tr>';
	}



  }
 // echo '</ul>';

  ?>		</table>
		</center>
	</body>
</html>