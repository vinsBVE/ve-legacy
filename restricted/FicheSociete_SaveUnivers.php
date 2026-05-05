<?php
/**
 * Enregistrement des univers
 *
 */
include_once Application::getPathBeginning() . '/scripts/header_global.inc.php';
include_once Application::getPathBeginning() . '/restricted/libFun.inc.php';
include_once Application::getPathBeginning() . '/restricted/lib/PHPExec.class.php';
include_once Application::getPathBeginning() . '/restricted/restricted_auth.fun.php';
include_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementProduct.class.php';
require_once Application::getPathBeginning() . '/restricted/lib/LibCache.class.php';
require_once Application::getPathBeginning() . '/restricted/string.inc.php';
include_once Application::getPathBeginning() . '/scripts/utils.fun.php';

$descText = $_POST['DescText'.$lg];
$ooldDescText = $_POST['Oold_DescText'.$lg];

if (isset($descText)) {
    $descText = html_entity_decode($descText, ENT_COMPAT , 'UTF-8');
    $descText = quotemeta($descText);
    $descText = stripcslashes($descText);
    $descText = strip_tags($descText,"<a>");

    if($ooldDescText != $descText){
    	$sql = "UPDATE GroupeCat SET Desc".$lg." = '".mysql_real_escape_string($descText)."' WHERE ID = ".$idUnivers;
    	$res = mysql_load_balanced_query($sql);
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
    <head>
    </head>
    <body>
        <script type="text/javascript">
            if(window.opener){
                window.close();
            }
        </script>
    </body>
</html>