<?php

// Avant de faire quoi que ce soit d'autre, on se localise correctement (on est un moteur de recherche)
$url2check = false;
$arResult = false;
if(isset($_POST['url2check'])){
	$url2check = $_POST['url2check'];
}

if ($url2check) {
	$objUrl = new UrlTool();
if(!preg_match("/^http:\/\/(?<zone>(?:(?:(?:dev(?:[A-Za-z]*))|(?:(?:di|ae|ne|me|ag|ar)(?:[0-9]*)))\.)?(?:(?:img|pdf|news|admin|www|preprod|classified)\.)?)(?<domaine>[^\.]*(?:industr|nautic|archi|medical|agri|aero)[^\.]*)\.(?<extension>[^\/]*)(?<path>\/[^\?#]*)(?<queryOrAnchor>[\?#][^?#]*){0,2}$/",$url2check,$matches)){
    		$verf = false;
    		 $arResult = $objUrl->getInfoFromUrl($url2check,$verf);
    	}else{
    		$arResult = $objUrl->getInfoFromUrl($matches['path'],$verf);
    	}
}
$htmlOut = '';
if ($arResult) {
    $htmlOutputValues = array();
    $htmlOutputValues['InputUrl'] 		= $url2check;
    $htmlOutputValues['TheoricalUrl'] 	= $arResult['fullUrl'];
    $htmlOutputValues['RedirectionUrl'] = $arResult['urlRedir'];
    $htmlOutputValues['UrlKey'] 		= $arResult['key'];
    $htmlOutputValues['UrlParameters']	= $arResult['args'];
    $htmlOutputValues['UrlTokens']		= $arResult['tok'];
    $htmlOutputValues['UrlLanguage']	= $arResult['langue'];

    $htmlOutputValues['UrlStrategy'] 	= $arResult['class'];
    $htmlOutputValues['Script'] 		= $arResult['script'];
    $htmlOutputValues['HttpStatus']		= $arResult['HttpStatus'];
    $htmlOutputValues['Errors'] 		= implode("\n", $arResult['err_msg']);

    $htmlOut = '<table>';
    foreach ($htmlOutputValues as $label => $value) {
    	if(is_array($value)){
    		$value = var_export($value, true);
    	}
        $htmlOut .= '
        	<tr>
        		<td class="keyName">
        			'.$label.'
        		</td>
        		<td class="keyValue">
        			'.$value.'
        		</td>
        	</tr>
        ';
    }
    $htmlOut .= '</table>';
}
ob_start();
echo '
<html>
    <head>
        <title>Analyse UrlTool Process on a given url</title>
        <style>
        	.keyName{
        		color:#D12C40;
        		font-family: "Courier New",Courier;
        	}
        	.keyValue{
        		font-family: "Courier New",Courier;
        	}

        	</style>
    </head>
    <body>
        <form name="form" id="form" method="post">
            <fieldset>
                <p>
                    <label for="url2check">URL to analyse :</label>
                    <input type="text" size="150" name="url2check" id="url2check" value="' . $url2check . '"/>
                </p>
	            <p>
	                <input type="submit" name="submit" value="Analyze" />
	            </p>
            </fieldset>
        </form>
        ' . $htmlOut . '
    </body>
</html>';


?>