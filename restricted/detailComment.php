<?php
$comment = "<b>Des éléments sont manquants et ne permettent pas d'afficher le detail</b>";
$scriptHead = '';
$brokenLink = false;

if( isset($type) && isset($id) ) {
    include_once("/home/dirind/www/".$SITE_NAME."/restricted/CommentTool.class.php");
    include_once("/home/dirind/www/".$SITE_NAME."/restricted/simuleTitle.class.php");
    
    //si aucune langue n'est définie pour l'interface, on prend Fr par défaut
    if(isset($_REQUEST['langue_interface'])) {
    	$langueInterface=$_REQUEST['langue_interface'];
    } else {
    	$langueInterface="Fr";
    }
    $objComment = new CommentTool($langueInterface);
    $comment = $objComment->getCommentContent($id, $type);
    
    // Si on passe un idBrokenLink
    // on cherche le liens cassé dans le contenu et on l'encadre de rouge
    $brokenLink = isset($_GET['idBrokenLink']) && $_GET['idBrokenLink'];
	if($brokenLink) {
		$objSimuleTitle = new simuleTitle();
		$scriptHead = $objSimuleTitle->getJavascript();
		
		$idBrokenLinksArray = $_GET['idBrokenLink'];
		if(!is_array($idBrokenLinksArray)) $idBrokenLinksArray = array($idBrokenLinksArray);
		
		$sql = 'SELECT * FROM EtiquetteBrokenLinks WHERE ID IN ('.implode(', ', $idBrokenLinksArray).')';
		$results = mysql_load_balanced_query($sql);
		if($results) {
			$unslashed = array('\\', '^', '$', '.', '[', ']', '|', '(', ')', '*', '+', '-', '?<', '?=', '?>', '?:', '?');
			$slashed   = array('\\\\', '\^', '\$', '\.', '\[', '\]', '\|', '\(', '\)', '\*', '\+', '\-', '?\<', '?\=', '?\>', '?\:', '\?');
			$url = array();
			while($result = mysql_fetch_object($results)) {
				$url[] = str_replace($unslashed, $slashed, $result->Url);
			}
			$url = '('.implode('|', $url).')';
			
			if($result->LinkType == 'picture') {
				$preg = array('pattern' => '#(<img[^>]*'.$url.'[^>]*>)#U', 'replace' => '<span id="BrokenLink" style="border: 2px solid red; padding: 2px;" '.$objSimuleTitle->getMouseFunctions($result->Reason).'>$1</span>');
			} else {
				$preg = array('pattern' => '#(<a[^>]*'.$url.'.*</a>)#U', 'replace' => '<span id="BrokenLink" style="border: 2px solid red; padding: 2px;" '.$objSimuleTitle->getMouseFunctions($result->Reason).'>$1</span>');
			}
			$comment = preg_replace($preg['pattern'], $preg['replace'], $comment);
		}
	}
}
?>
<html>
<head>
<title>
<?=$SITE_LABEL?>
</title>
<link rel="stylesheet" href="/scripts/global.css" type="text/css">
<?php echo $scriptHead; ?>
</head>
<body>
<?php if($brokenLink) echo $objSimuleTitle->getDiv(); ?>
<center>
<?php echo $comment; ?>
</center>
<br />
<div style="margin:auto; text-align:center">
	<img src="http://<?=make_url_site($l,'img')?>/images_<?=$SITE_ID?>/2ai/close-<?=$l?>.gif" onClick="javascript:window.close();"/>
</div>

</body>
</html>
