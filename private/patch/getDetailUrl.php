<?php
// php -q -f /home/dirind/www/devd/private/patch/getDetailUrl.php di devd http://devd.archiexpo.com/cat/chairs-tables-writing-desks-B.html


// On regarde si on tourne en ligne de commande et on prend les arguments dans ce cas.
if (!$SITE_ID && $argv[1]) {
    $SITE_ID = $argv[1];
}
if(!$SITE_NAME && $argv[2]) {
    $SITE_NAME = $argv[2];
}

// Avant de faire quoi que ce soit d'autre, on se localise correctement (on est un moteur de recherche)
$c = 9999;

if( $argv[1] && $argv[2] ) {
    include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
    include_once("/home/dirind/www/".$SITE_NAME."/scripts/UrlTool.class.php");
    $url2check = $argv[3];
    $formatSortie = 'json';
}
else{
    $url2check = $_REQUEST['url2check'];
    $formatSortie = $_REQUEST['formatSortie'];
}

// On fait remonter la localisation dans l'objet global.
$__GLOB__->SetVar('c', $c);

if (!empty($url2check)) {

    $objUrl = new UrlTool();

    $arResult = $objUrl->getInfoFromUrl($url2check);
    // A présent $arResult contient plein d'info sur l'url on a plus qu'a afficher celle qu'on veut

    //$out .= $arResult['key'].'  ->  '.$arResult['fullUrl'].'   -   '.$arResult['script'].'   -   '.$arResult['HttpStatus'].'   -   '.$arResult['urlRedir']."\n";
}

// si il ne sagit pas d'un lancement en ligne de commande:
if( !($argv[1] && $argv[2]) && ($formatSortie != 'txt' AND $formatSortie != 'json')) {
    $htmlOut = null;

    if (isset($arResult) AND is_array($arResult) AND !empty($arResult)) {
        $htmlOutputValues = array();
        $htmlOutputValues['Url demandée'] = $url2check;
        $htmlOutputValues['Clé'] = $arResult['key'];
        $htmlOutputValues['Classe'] = $arResult['class'];
        $htmlOutputValues['Url générée'] = $arResult['fullUrl'];
        $htmlOutputValues['Script'] = $arResult['script'];
        $htmlOutputValues['HttpStatus'] = $arResult['HttpStatus'];
        $htmlOutputValues['Redirection'] = $arResult['urlRedir'];
        $htmlOutputValues['Erreur(s) détectée(s)'] = join(' | ', $arResult['err_msg']);

        $htmlOut = '<table>';
        foreach ($htmlOutputValues as $label => $value) {
            $htmlOut .= '<tr><td class="keyName">' . $label . '</td><td>' . $value . '</td></tr>';
        }
        $htmlOut .= '</table>';
    }
    if (isset($_REQUEST['additionalDump']) AND $_REQUEST['additionalDump'] == 1) {
        $htmlOut .= '<p>Dump complet des infos de l\'url</p>';
        ob_start();
        var_dump($arResult);
        $htmlOut .= ob_get_clean();
        $defaultDumpChecked = ' checked="checked"';
    }

    echo '
<html>
    <head>
        <title>Detail cle / url</title>
        <style>
            body {
                color:#FFFFFF;
                background-color:' . $SITE_BGCOLOR . '
            }
            table {
                border: solid white 2px;
                border-collapse: collapse;
            }
            td {
                border: solid white 1px;
                padding: 5px;
            }
            .keyName {
                font-weight: bold;
            }
            label {
                font-size: 12px;
                margin: 5px 5px 5px 0px;
            }
        </style>
        <script type="text/javascript">
            var currentDumpValue = false;
            function switchDump(active) {
                myCheckbox = document.getElementById("additionalDump");
                if (active) {
                    myCheckbox.disabled = false;
                    myCheckbox.checked = currentDumpValue;
                }
                else {
                    if (myCheckbox.checked) {
                        currentDumpValue = myCheckbox.checked;
                        myCheckbox.checked = false;
                    }
                    myCheckbox.disabled = true;
                }
            }
        </script>
        <link href="/scripts/global.css.php" rel="stylesheet" type="text/css">
    </head>
    <body>
        <form name="form" id="form" method="post">
            <fieldset>
                <p>
                    <label for="url2check">url à verifier</label><br/>
                    <input type="text" size="150" name="url2check" id="url2check" value="' . $url2check . '"/>
                </p>
                <p>
                    <label for="formatSortie">Format de sortie</label><br/>
                    <select name="formatSortie" id="formatSortie">
                        <option value="html" selected="selected" onclick="switchDump(true)">HTML</option>
                        <option value="txt" onclick="switchDump(false)">TXT</option>
                        <option value="json" onclick="switchDump(false)">JSON</option>
                    </select>
                </p>
                <p>
                    <label for="additionalDump">Dump complet des infos</label>
                    <input type="checkbox" name="additionalDump" id="additionalDump" value="1"' . $defaultDumpChecked . '/>
                </p>
            </fieldset>
            <p>
                <input type="submit" name="submit" />
            </p>
        </form>
        ' . $htmlOut . '
    </body>
</html>';
}
// On est dans un format de sortie "textuel"... On ne donne un résutat
// que si on a effectivement calculé quelque chose, sinon on laisse l'output vide.
else {
    if (isset($arResult) AND is_array($arResult) AND !empty($arResult)) {
        if ($formatSortie == 'txt') {
            echo $arResult["key"] . "\n";
            echo $arResult["HttpStatus"] . "\n";
            echo $arResult["urlRedir"];
        }
        elseif ($formatSortie == 'json') {
            echo json_encode($arResult);
        }
    }
}
?>
