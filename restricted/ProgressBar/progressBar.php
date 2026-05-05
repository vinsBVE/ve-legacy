<?php
/**
 * Page HTML utilisé dans l'iframe de la barre de progression
 */
$baseUrl = 'https://'.make_url_site($l);
$baseUrlProgressBar = $baseUrl.'/restricted/ProgressBar';
$baseUrlImg = 'https://'.make_url_site($l,'img').'/images_'.$SITE_ID.'/2ai';

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?=strtolower($l)?>" lang="<?=strtolower($l)?>">
<head>
    <title>Barre de progression</title>
    <meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>"/>
    <link rel="stylesheet" type="text/css" href="<?=$baseUrlProgressBar?>/progressBarIn.css"></link>
    <script type="text/javascript" src="<?=$baseUrl?>/scripts/item_id.js"></script>
    <script type="text/javascript" src="<?=$baseUrl?>/scripts/win_utils.js"></script>
	<script type="text/javascript" src="<?=$baseUrl?>/restricted/XmlHttpGen.js"></script>
	<script type="text/javascript" src="<?=$baseUrlProgressBar?>/progressBarEvent.class.js"></script>
	<script type="text/javascript">
        //<![CDATA[
	    function initProgressBar(){
            oProgressBarEvent = new ProgressBarEvent('<?=$baseUrlProgressBar?>');
            oProgressBarEvent.setSuccessMessage('<?=addslashes(Translate('1356', $l))?>');
            oProgressBarEvent.setFailureMessage('<?=addslashes(Translate('1534', $l))?>');
        }
        //]]>
    </script>
</head>
<body onload="initProgressBar();">
    <div id="progressBarCadre">
        <div id="progressBarText"><?=Translate('1004', $l)?></div>
            <img src="<?=$baseUrlImg?>/wait24trans.gif" alt="0%"/>
     </div>
</body>
</html>
