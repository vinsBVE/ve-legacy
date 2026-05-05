<?php
/**
 * Liste des variables / constantes de ce template:
 * 	- PAGE_TITLE
 *  - $SITE_LABEL
 * 	- $SITE_ID
 *  - $divHeader
 * 	- $divMenu
 *  - $divMain
 * 	- $divFooter
 */
error_reporting(E_ALL ^ E_NOTICE);

if(!defined(PAGE_TITLE)){
    define('PAGE_TITLE', "$SITE_LABEL - log mail2db");
}

/**
 * Fonction destinée à colorer la ligne de log a afficher
 *
 * Du coté mail2db on tag le debut du message pour pouvoir le mettre en valeur
 * code : -!- erreur grave
 * 		-*- à noter
 * 		^^ résultat
 * 		^^! mauvais résultat
 * 		_ pas important
 * @param $tmp string la ligne de log a formatter
 * @param $i integer numéro correspondant au lancement du cron (toutes les heures)
 * @param $ar_link arrary by reference tableau de liens pour naviguer dans la page de log en log
 * @return string la chaine formattée en html
 */
function colorize($tmp, $filename, &$i, &$ar_link){

    if (mb_strpos($tmp, '############################## NOUVEAU TRAITEMENT:', 0, PROJECT_CHARSET)!==false){
        $i++;
        //$tmp = "<h2><a id=\"new_$i\" href=\"#top\">$tmp</a></h2>";
        $tmp = "<h2 style=\"color:red;\">$tmp</h2>";
        $ar_link[] = "<a href=\"?kellog=$i&logfile=$filename\" >Traitement N° $i de log</a>";
    }
    if (mb_strpos($tmp, "--\tMail:", 0, PROJECT_CHARSET)!==false)$tmp = "<span style=\"color:orange; font-size:medium\">$tmp</span>";
    if (mb_strpos($tmp, "-!-", 0, PROJECT_CHARSET)!==false)$tmp = "<span style=\"color:red; font-size:large\">$tmp</span>";
    if (mb_strpos($tmp, "^^", 0, PROJECT_CHARSET)!==false)$tmp = "<span style=\"color:green; font-size:medium\">$tmp</span>";
    elseif (mb_strpos($tmp, "^^!", 0, PROJECT_CHARSET)!==false)$tmp = "<span style=\"color:red; font-size:medium\">$tmp</span>";
    elseif (mb_strpos($tmp, "_", 0, PROJECT_CHARSET)===0)$tmp = "<span style=\"color:LightGray; font-size:small\">$tmp</span>";
    return $tmp;
}

include ("/home/dirind/www/".$__GLOB__->SITE_NAME()."/private/MailVE.class.php");
MailVE::initParam(array());


// Selection du fichier de log à afficher
if(isset($_REQUEST["logfile"])){
    //$test = MailVE::$BASE_LOG_PATH.$_REQUEST["logfile"];
    $test = $_REQUEST["logfile"];
}
else{
    //$test = MailVE::$BASE_LOG_PATH.MailVE::$LOG_FILE;
    $test = MailVE::$LOG_FILE;
}

// Construction du select des log dispo
$logFiles = MailVE::getLogFilesAvailable();
$select = "";
foreach($logFiles AS $typ=>$byDate){
    $select .= "<optgroup label=\"$typ\">";
    foreach($byDate AS $dat => $filename){
        if (mb_strpos($test, $filename, 0, PROJECT_CHARSET)!==false){
            $selected = " selected=\"selected\" ";
        }
        else{
            $selected = '';
        }
        //$select .= "<option value=\"".MailVE::$BASE_LOG_PATH.$filename."\"$selected>$filename</option>";
        $select .= "<option value=\"".$filename."\"$selected>$filename</option>";
    }
    $select .= "</optgroup>";
}
if(!empty($select)){
    $select = "<select name=\"logfile\" onChange=\"$('form').submit();\">".$select."</select>";
}

// Récupération et coloration du log selectionné
if(file_exists(MailVE::$BASE_LOG_PATH.$test)){
    $log = '';
    $ar_link= array();
    $ar_link[] = "<a id=\"top\" >Liens vers les logs de chaque lancement (cron toutes les heures)</a>";
    $i = 0;
    $fp = @fopen(MailVE::$BASE_LOG_PATH.$test,'r');
    while (!feof($fp)){
        $tmp = fgets($fp, 4096);
        //$log .= colorize($tmp, $i, $ar_link);
        $arLog[$i][] = colorize($tmp, $test, $i, $ar_link);
    }
    if(isset($_REQUEST['kellog'])){
        $log = implode("\n", $arLog[$_REQUEST['kellog']]);
    }
}
else{
    $log="impossible de trouver le fichier ".MailVE::$BASE_LOG_PATH.$test;
}

if(empty($log))$log = implode("\n", array_pop($arLog));

// --------- Variables à afficher dans la page
$divMain = nl2br($log);

if(is_array($ar_link))
    $divMenu = implode("\n<br />\n", $ar_link);

$divHeader = "Fichier affiché : ".str_replace(MailVE::$BASE_LOG_PATH,'',$test)."<br /><br />$select<br /><hr />";
// ---------

echo '<?xml version="1.0" encoding="' . PROJECT_CHARSET . '"?>';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//FR"
    "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" xml:lang="fr">
    <head>
        <title><?php echo PAGE_TITLE;?></title>
        <meta http-equiv="content-type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
        <meta http-equiv="Content-Style-Type" content="text/css" />
        <meta http-equiv="Content-Script-Type" content="text/javascript" />
        <style type="text/css" media="all" title="CSS Globale VE">
            /* <![CDATA[ */
            @import url(/scripts/global.css.php);
            @import url(/lib/scriptaculous/scriptaculous.css);
            /* ]]> */
        </style>
        <script src="/lib/scriptaculous/lib/prototype.js" type="text/javascript"></script>
        <script src="/lib/scriptaculous/src/scriptaculous.js" type="text/javascript"></script>
    </head>
    <body>
        <div id="content">
            <!--
                <div id="waitsearch" style="display:block">
                    <img src="http://<?php echo make_url_site('En','img');?>/images_<?php echo $SITE_ID;?>/2ai/wait.gif" alt="wait please" />
                </div>
            -->
            <form id="form" action="/private/showLogMail2db.php" method="post">

                <div id="header">
                    <h1><?php echo PAGE_TITLE;?></h1>
                    <?php echo $divHeader;?>
                </div><!-- /header -->

                <div id="menu">
                    <?php echo $divMenu;?>
                </div><!-- /menu -->

                <div id="main">
                    <?php echo $divMain;?>



                </div><!-- /main -->

                <div id="footer">
                    <?php echo $divFooter;?>
                </div><!-- /footer -->
            </form>
        </div>

      <script type="text/javascript" >
        //$('waitsearch').style.display = "none";
      </script>
    </body>
</html>
