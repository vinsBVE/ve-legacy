<?php
/**
 * Librairie de fonctions pour les interfaces de détection des liens cassés
 */

// Réglage des variables globales dont on a besoin au cas ou on soit
// appelé en cron et inclusion des dépendances.
if ($argv[1] && !$SITE_ID) {
    $SITE_ID = $argv[1];
}
if ($argv[2] && !$SITE_NAME) {
    $SITE_NAME = $argv[2];
	include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/cookies.fun.php");
require_once('/home/dirind/www/'.$SITE_NAME.'/private/BrokenLinksSection.class.php');
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");

/**
 * Titre pour les interfaces de liens cassés
 */
define('INTERFACE_TITLE', 'Détection des liens cassés et images manquantes');

/**
 * Sous-titre pour l'interface liens cassés "Homepage / Demandes / IDP"
 */
define('INTERFACE_SUBTITLE_HDIP', 'Homepage / Demandes / IDP');

/**
 * Sous-titre pour l'interface liens cassés "Images / Liens utiles"
 */
define('INTERFACE_SUBTITLE_ILU', 'Images / Liens utiles');

/**
 * Nombre d'echec autorisé sur les vérifs
 * avant que les liens ne soit considérés cassés.
 */
define('MAX_FAIL', 5);

/**
 * Nombre de mois pendant lesquels sont ignorées les urls blacklistées
 */
define('IGNORE_NB_MONTH', 6);
//define('IGNORE_NB_SEC', 10); //pour tester

/**
 * Variable globale définissant les langues (ne peut pas être une constante car array).
 * @name $langues
 * @global array $GLOBALS['langues']
 */
$GLOBALS['langues'] = array("Fr","En","Es","De","It");

/**
 * retourne un morceau de html d'entête pour l'interface de détection
 * des liens cassés.
 *
 * @param string $interface L'interface pour laquelle on veut un header (hdi ou ipl)
 * @parama $bHelpzone true:active false:inactive
 * @return string Le code html
 */
function getInterfaceHead($interface, $bHelpzone=false) {
	global $SITE_BGCOLOR,$SITE_ID;
    switch ($interface) {
        case 'hdip':
            $subtitle = INTERFACE_SUBTITLE_HDIP;
            $switch = '(aller à <a href="find_broken_links.php">' . INTERFACE_SUBTITLE_ILU . '</a>)';
            break;

        case 'ilu':
            $subtitle = INTERFACE_SUBTITLE_ILU;
            $switch = '(aller à <a href="find_broken_links_tech.php">' . INTERFACE_SUBTITLE_HDIP . '</a>)';
            break;

        default:
            die('je ne connais pas cette interface: ' . $interface . ' ' .  __FILE__ . ' ' . __LINE__);
            break;
    }
	$imgDir = "https://".make_url_site($l,'img')."/images_".$SITE_ID."/";
    $retour = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  <head>
    <title>' . INTERFACE_TITLE . '</title>
    <meta http-equiv="Content-Type" content="text/html; charset=' . PROJECT_CHARSET . '" />
    <meta http-equiv="imagetoolbar" content="false" />
    <script type="text/javascript">
    	var HeadGlobalJsVar_defaultImgDir = "'.$imgDir.'";
    </script>
    <script src="/scripts/json.js" type="text/javascript">
    </script>
    <script src="/scripts/win_utils.js" type="text/javascript"></script>
    <script src="/private/find_broken_links.js" type="text/javascript"></script>
	<script type="text/javascript" src="/lib/calendar/calendar.js"></script>
	<script type="text/javascript" src="/lib/calendar/lang/calendar-fr.js"></script>
	<script type="text/javascript" src="/lib/calendar/calendar-setup.js"></script>
    <link href="/private/find_broken_links.css.php" rel="stylesheet" type="text/css" />
	<style type="text/css">@import url(/private/statsVE/css/calendar-win2k-1.css);</style>
	<style type="text/css">
	#popupdemodif , #ladivhelp { color: black; }
	</style>
	<script type="text/javascript" src="/private/brokenLinksCalendarScripts.js"></script>';

    if ($bHelpzone)
    {
		//Ajout du javascript pour afficher l'aide
		$retour .= jsAide();
    }

  $retour .= '</head>
  <body>';
  ob_start();
	global $__GLOB__;

    $__GLOB__->NoteDebug->Calque();
    $__GLOB__->NoteDebug->Wiki('interface_liens_casses', 2);
	$retour .= ob_get_clean();

    if ($bHelpzone){
		// affichage du bouton activer / désactiver l'aide
		$retour .= '<div style="position:relative;float:left;margin-top:20px;margin-left:10px;width:40px;">';
		$retour .= "<input type=\"image\" src=\"../images_".$__GLOB__->tabGlobals["SITE_ID"]."/2ai/picto_aide_open.gif\" value=\"afficher l'aide\" onclick=\"afficherBulles();\" alt=\"Activer l'aide\" title=\"Activer l'aide\">\n";
		$retour .= "<input type=\"image\" src=\"../images_".$__GLOB__->tabGlobals["SITE_ID"]."/2ai/picto_aide_close.gif\" value=\"cacher l'aide\" onclick=\"cacherBulles()\" alt=\"Fermer l'aide\" title=\"Fermer l'aide\">";
		$retour .= '</div>';
    }

    $retour.='
	<h1>
        ' . INTERFACE_TITLE . '
        <span>' . $subtitle . '</span>
        <span class="switch">' . $switch . '</span>
    </h1>
    <form name="find_broken_links_form" method="post">
      <input type="hidden" name="params" value="" />
    </form>';

    return $retour;
}

/**
 * Retourne un morceau de html pour afficher une liste déroulante des
 * tecos
 *
 * @param string $tecosid Identifiant (nom) du tecos actuellement sélectionné
 * @return string Le code html
 */
function getTecosSelectForm($tecosid) {
    // On sélectionne tous les tecos qui existent dans la table SignatureVE pour
    // les sociétés OnLine
    $tecosSelectQuery = "
    SELECT DISTINCT
        s.AssoTech as ID
    FROM
        Societe s
        LEFT JOIN
        common.SignatureVE sig
            ON s.Assotech = sig.ID
     WHERE
        sig.ID IS NOT NULL
        AND
        s.StatutCom > 0";
    $tecosResult = mysql_load_balanced_query($tecosSelectQuery);
    $options = array();
    while($aTecos = mysql_fetch_object($tecosResult)) {
        $selected = null;
        if (mb_strtolower($tecosid, PROJECT_CHARSET) == mb_strtolower($aTecos->ID, PROJECT_CHARSET)) {
            $selected = ' selected="selected"';
        }
        $options[] = '<option value="' . $aTecos->ID .'"' . $selected . '>' . $aTecos->ID . '</option>';
    }

    return '
    <form action="/private/find_broken_links_tech.php" method="get" id="assoTechSelectForm">
        <label for="idtech">AssoTech</label>
        <select id="idtech" name="idtech" onchange="this.form.submit()">
            <option value="tous">Tous</option>
            ' . implode("\n            ",$options) . '
        </select>
    </form>';
}

/**
 * Retourne un bout de html constituant un menu pour la navigation
 * dans l'interface Images / Liens Utiles (ILU).
 *
 * @return string Le code html
 */
function getIluNavMenu() {
    return '
        <div id="topMenu">
            Soc (<a href="#soc_img">#img</a>)
            |
            Part (<a href="#part_img">#img</a> <a href="#part_url">#url</a>)
        </div>
        ';
}

/**
 * Retourne un bout de html constituant un menu pour la navigation
 * dans l'interface Homepage / Demandes / IDP / Presse (HDIP).
 *
 * @return string Le code html
 */
function getHdipNavMenu() {
    return '
        <div id="topMenu">
            Homepage (<a href="#home_url">#url</a>)
            |
            Idp (<a href="#idp_url">#url</a>)
        </div>
        ';
}

/**
 * Retourne la cloture de la page html pour l'interface de liens cassés.
 * @param $bHelpZone true: Acivte false:inactive
 * @return string
 */

function getInterfaceFoot( $bHelpZone=false ) {
    global $__GLOB__;
    $retour = '';
    if(is_object($__GLOB__->NoteDebug))
        $retour .= $__GLOB__->NoteDebug->Affiche();

	if ($bHelpZone)
	{
		//Fermeture du script de la zone d'aide
		$retour .= initAide(false);
	}

    $retour.='</body>
</html>';
    return $retour;
}

/**
 * Met des information de debug sql en commentaire dans la page html
 * si on la demandé en mettant sqlDebug=1 en GET dans l'url
 *
 * @param string $query La requête à afficher et pour laquelle on veut l'erreur éventuelle.
 */
function sqlDebug($query) {
    if (isset($_GET['sqlDebug']) and $_GET['sqlDebug'] == 1) {
         echo '<!--', "\n",  $query, "\n\n", 'Erreur: ', mysql_error(), "\n", '----------', "\n", '-->', "\n";
    }
}

/**
 * Tests an url and returns if it is ok or broken, with information on the kind of error found
 * @return String "ok", "Malformed URL", "Unknown protocol" ...
 */
function test_url($url){
    global $verbose;
    $max_time = 180;
    $url = trim($url);
    $diese = mb_strpos($url, "#", 0, PROJECT_CHARSET); // curl gere bof les # dans les urls, alors mieux vaut les enlever
    if( $diese !== false ){
        $url = mb_substr($url, 0, $diese, PROJECT_CHARSET);
    }
    // Si l'url est vide, on retourne OK.
    if ($url=="http://" || $url=="") {
        $r = "ok";
    }
    else {
        $tmp = parse_url($url);
        // Est-ce que ca ressemble bien à une url le bouzin qu'on nous a transmis ?
        if (!$tmp) {
            $r = "Malformed URL";
        }
        else {
            // Est-ce qu'on connait le protocole ?
            if ($tmp["scheme"] && ($tmp["scheme"]!="http") && ($tmp["scheme"]!="https")){
                $r = "Unknown protocol";
            }
            else {
                // On vérifie que l'url n'est pas blacklistée. Si elle l'est, on retourne ok
                $verifyBlackListQuery = 'SELECT count(*) AS nb FROM BrokenLinksBlackList WHERE url = "' . addslashes(stripslashes($url)) . '"';
                $verifyBlackListResult = mysql_load_balanced_query($verifyBlackListQuery);
                $urlOccurence = mysql_fetch_object($verifyBlackListResult);
                if ($urlOccurence->nb > 0) {
                    if ($verbose) {
                    	echo "URL Blacklistée: je ne checke rien et je retourne ok\n";
                    }
                    $r = "ok";
                }
                else {
                    // Si on a pas de protocole en tête, on dit que c'est du http
                    if (!$tmp["scheme"]){
                        $url = "http://".$url;
                    }
                    // encodage des urls car des clients mettent des ulrs avec des espaces et autant IE que FF gere bien ca...
                    // donc j'essaie de reproduire le meme fonctionnement
                    if( $tmp["query"] && preg_match("/\=/",$tmp["query"])){
                        if( $verbose ) {
                            echo "->".$url."\n";
                        }
                        $vars = array();
                        $qs = array();
                        parse_str($tmp["query"],$vars);
                        reset($vars);
                        while( list($k,$v)=each($vars) ){
                            if(is_string($v)) {
                                $qs[] = $k."=".rawurlencode($v);
                            }
                        }
                        if($qs){
                            $url = str_replace($tmp["query"],join("&",$qs),$url);
                        }
                        if( $verbose ) echo "<-".$url."\n";
                    }
                    // Commande curl pour la vérification.
                    $curl_cmd = 'curl --globoff -k --cookie-jar /dev/null --user-agent "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/79.0.3945.88 Safari/537.36" --connect-timeout 0 --max-time '. $max_time .
                    ' --silent  --write-out "%{http_code};' .
                    '%{num_redirects};%{time_total};%{size_download}\n" --max-redirs 5 --location  --output /dev/null --header "Accept: text/html, text/plain, text/sgml, */*;q=0.01" --header "Accept-Encoding: gzip, compress" --header "Accept-Language: en"'.' --url "'.str_replace(array('$',' '),array('\$','%20'),$url).'"';
                    if( $verbose ) echo "\n CMD CURL : ".$curl_cmd." \n";
                    $out = array();
                    $err = "";
                    PHPExec::run($curl_cmd,$out,$err);
                    list($http_code,$num_redirects, $time_total, $size_download) = explode(";",$out[0]);
                    switch($http_code){
                        case "200":
                        	// Ticket #3450: si une page fait moins de 1000 octets on la considère comme une erreur
                            if($size_download>50){
                                $r = "ok";
                            }
                            else{
                                $r = "File Size Error";
                            }
                            break;
                        case "404":	$r = "File Not Found"; break;
                        case "000":
                            if( $time_total > $max_time ){
                                $r = "Time Out (".$time_total."s)";
                            }
                            else{
                                $r = "Host Not Found";
                            }
                            break;
                        default: $r = "Error (".$http_code.")"; break;
                    }
				}
			}
		}
	}
    if( $verbose && ($r != "ok") ){
        echo "\n".$url."=".$r."\n";
    }
    return $r;
}
?>
