<?php
// Configuration newrelic par application
if (TRUE === extension_loaded('newrelic')) {
    newrelic_set_appname('fo-legacy');
    newrelic_capture_params('ON');
}

/**
 * @theme
 * script de gestion des redirection + stats + cache
 * ce script est appelé par toutes les urls du site... il s'occupe de
 *  - rediriger vers le bon script
 *  - gerer les stats
 *  - gerer le cache
 *  - rediriger les url .com.mx, .co.uk et .us
 *
 * 1. on défini toutes les variables php.ini nécessaires
 * 2. on determine quel script doit etre appelé ... en utilisant un tableau de correspondance entre une regexp et une clé
 * 4. on gere tous les includes "communs" à tous les scripts
 * 5. on inclue le script utile
 * 6. on gère les stats de visite et d'histo
 */
$serverValueBefore = $_SERVER;
if (!isset($_SERVER['HTTP_USER_AGENT'])) {
    $_SERVER['HTTP_USER_AGENT'] = "";
}

//Include the static class Application ("ex-global")
include_once('./traitement_global/Application.class.php');

// Inclusion du script des permissions BUG#7645.
include_once Application::getPathBeginning() . '/scripts/Permissions/Permissions.class.php';

IOCManager::initialize();
WebContextManagerImpl::initialize();
// Si on accède à une page dans une langue étendue ici,
// On répond par une page 404 et une redirection vers la home .com
// Ce script est le "ramasse-miette" des requêtes dans les langues étendues.
// Ces requêtes ne correspondent à aucune route connue.
$contextBean = WebContextManagerImpl::getContextBean();
$siteBean = $contextBean->getSiteBean();
$siteDomainService = IOCManager::getContainerInstance()->getComponent('SiteDomainService');
if (TRUE === LanguageEnum::isExtended($contextBean->getLanguage())) {
    include_once Application::getPathBeginning() . "/scripts/cookies.fun.php";
    $urlErrorPage = "https://" . make_url_site(LanguageEnum::EN) . '/PageError.html';

    $siteDomainBean = $siteDomainService->getSiteDomainBean($siteBean, Application::getLanguage());

    // Définir le tableau des paramêtres POST
    $fields = array(
        'num' => 404,
        'isHttpStatusFunCurlCall' => 1,
        'url' => "https://" . $contextBean->getSubDom() . "." . $siteDomainBean->getBaseUrl()
    );

    Application::setHttpStatus(404);
    header("HTTP/1.0 404 Not Found");

    // Initialiser l'aspiration de la page d'erreur
    $curl_req = curl_init($urlErrorPage);
    // Définir l'option de recupération du code retourné
    curl_setopt($curl_req, CURLOPT_RETURNTRANSFER, TRUE);
    // Définir la méthode POST et le nombre d'arguments à passer
    curl_setopt($curl_req, CURLOPT_POST, TRUE);
    // Définir les parametres...
    curl_setopt($curl_req, CURLOPT_POSTFIELDS, http_build_query($fields));
    // Executer l'aspiration
    $body = curl_exec($curl_req);
    // Afficher le contenu de la page aspirée
    print $body;
    // Fermer la connexion
    curl_close($curl_req);
    die();
}

// Supprimer l'affichage du debug temporairement pour accélerer chargement ...
Application::setDebug(false);

include_once(Application::getPathBeginning() . '/restricted/lib/LibVisiteur.php');

if (true == include_once(Application::getPathBeginning() . '/lib/Bench.class.php')) {
    Bench::startTimer('globalBenchTimer');
    Bench::startMemoryBench('globalMemoryBench');
}


//Pour raison de sécurité, on autorise exceptionnellement le nettoyage de la variable serveur HTTP_USER_AGENT
//(Removing scripts and other tags from HTTP_USER_AGENT)
include_once(Application::getPathBeginning() . '/restricted/lib/LibString.class.php');
if (isset($_SERVER['HTTP_USER_AGENT'])) {
    $_SERVER['HTTP_USER_AGENT'] = LibString::removeHTML($_SERVER['HTTP_USER_AGENT']);
}

//@todo remettre ob_start();
//php config and commons includes
include_once(Application::getPathBeginning() . '/scripts/traitement_global/config_php.php');
include_once(Application::getPathBeginning() . '/scripts/cookies.fun.php');
include_once(Application::getPathBeginning() . '/scripts/Translator.php');
include_once(Application::getPathBeginning() . '/scripts/traitement_motcle.inc.php');
include_once(Application::getPathBeginning() . '/scripts/load_balancer.php');
include_once(Application::getPathBeginning() . '/scripts/Url.class.php');

include_once(Application::getPathBeginning() . '/scripts/Country.fun.php');
include_once(Application::getPathBeginning() . '/scripts/UpCountry.fun.php');
include_once(Application::getPathBeginning() . '/scripts/DownCountry.fun.php');
include_once(Application::getPathBeginning() . '/scripts/CatSousCat.fun.php');
include_once(Application::getPathBeginning() . '/scripts/traitement_global/logActionAnnonceurs.inc.php');
include_once(Application::getPathBeginning() . '/scripts/traitement_global/ClientScriptManager.class.php');
include_once(Application::getPathBeginning() . '/scripts/Validator/Validator.class.php');

include_once(Application::getPathBeginning() . '/scripts/traitement_global/EventHandler/ShutdownHandler.class.php');
include_once(Application::getPathBeginning() . '/scripts/traitement_global/EventHandler/FatalErrorObserver.class.php');
ShutdownHandler::getInstance()->start()->attach(new FatalErrorObserver());

//Si on a le my_cookies... on rend l'url propre... et avant on pose les bons cookies
//OCL.20070418 my_cookies est une sérialisation au format JSON des cookies de l'utilisateur faite en javascript dans /script/change_langue.js
if (Application::isSetRequestParameter('my_cookies')) {
    include_once(Application::getPathBeginning() . '/scripts/HTTPStatus.fun.php');
    //On récupère le string brut contenant l'info des cookies
    $cookieInfo = stripslashes(rawurldecode(Application::getRequestParameterValue('my_cookies')));
    //On décode l'objet contenu dans le string
    $cookieObject = json_decode($cookieInfo);
    //On teste qu'on a bien recu un string json et que le décodage c'est bien passé.
    //Si le test n'est pas bon, on zappe les set_cookie
    if ($cookieObject instanceof StdClass) {
        // Qu'on ait un objet ou un array, on peut faire une itération dessus.
        // On remets tous les cookies en cours pour le nouveau domaine
        foreach ($cookieObject as $key => $val) {
            if ($key == 'l') {
                $val = $lv;
            }
            LibCookies::_SetCookie($key, $val, time() + 31536000, '/');
        }
    }
    HTTPStatus(301, Application::getServerValue('SCRIPT_URL'));
}
//on essaie de créer un visiteur probablement que c'est mieux
// @popmodif OCL 02/04/2007 Nettoyage des cookies. Date d'une époque ou certains scripts
// re-écrivaient les cookies avec des variables reçues en $_GET.
$NotCook = array('s', 'kw', 'type', 'typeRech');
foreach ($NotCook as $val_cook) {
    if (isset($_COOKIE[$val_cook])) {
        unset($_COOKIE[$val_cook]);
        LibCookies::_SetCookie($val_cook, 'null', 0);
        if (isset($_POST[$val_cook]) || isset($_GET[$val_cook])) {
            $_REQUEST[$val_cook] = $_POST[$val_cook] ? $_POST[$val_cook] : $_GET[$val_cook];
        } else {
            unset($_REQUEST[$val_cook]);
        }
    }
}
Application::getNoteDebug()->Comment('<a style="cursor: pointer;" onclick="affichage(&#39;ContexteInfoDebug&#39;); return false;">__ <b>TG/contexte.php</b> __</a><div id="ContexteInfoDebug" style="display:none; margin-left: 8px;">',
                                     false, 'TG_contexte');
Application::getNoteDebug()->ServerID();

// Initialisation de l'IoC.
$IOCWebCacheContainer = NULL;
$errorManager = NULL;
try {
    $IOCWebCacheContainer = IOCManager::getContainerInstance();
    $errorManager = $IOCWebCacheContainer->getComponent('ErrorManager');
} catch (Exception $e) {
    //Impossible d'initialiser l'IOC ou les différents composants essentiels => envoi de mail()
    require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
    $to = 'dev-error-prod@virtual-expo.com';
    $subject = "[" . Application::getSiteId() . "]Erreur d'initialisation de l'IOC";
    $html = null;
    $text = "Impossible d'initialiser l'IOC ou les différents composants essentiels dans scripts/TraitementGlobal.php (Container IOC et ErrorManager) :\n
    	Exception reçue : " . $e->getMessage() . "\n
    	StackTrace : " . $e->getTraceAsString();
    $moreheader = NULL;
    $format = 'TXT';
    mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
}
if (Url::ipExterne() || Application::getContext() == 'DEV') {
    //If page needs special tracking JS code applied, insert it
}

$debugToolbar = '';
$statcoDebug = (TRUE === array_key_exists('STATCO_DEBUG', $_GET) && $_GET['STATCO_DEBUG'] == 1) && (CONTEXT != 'PROD');
$cacheLabel = "calcule";

//Le cache n'est pas présent, on calcul le rendu de la page
$html = Application::getPage()->getRenderedContent();
$keyUrl = Application::getCurrentUrlTool()->getKey();
$ajaxVisitBuilderConfigBean = $IOCWebCacheContainer->getComponent('AjaxVisitBuilderConfigBean');
$strategyList = $ajaxVisitBuilderConfigBean->getStrategyByUrlKey($keyUrl);
preg_match('#^ajax.*$#', $keyUrl, $matches);


// Newrelic, gestion du label d'url.
if (extension_loaded('newrelic')) {
    newrelic_name_transaction(Application::getCurrentUrlTool()->getKey() . "_" . $cacheLabel);
}

$debugJs = <<< EOS
<script type="text/javascript">
    statcoDebug = "false";
    function debugStatco(debugId, content) {};
    function debugStatcoH3(debugId, content) {};
</script>
EOS;

$debugCss = '';
if ($statcoDebug) {

    $debugJs = <<< EOS
<link rel="stylesheet" href="http://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="http://code.jquery.com/ui/1.8.7/jquery-ui.js"></script>
<script type="text/javascript">
    statcoDebug = "true";
    $('#clickThroughlog').click(function(){
        $('#debug-bar-info-webservice-clickthrough').toggle('fast');
        text = $(this).html();
        if (text == 'AFFICHER CLICKTHROUGH LOG') {
            text = 'CACHER CLICKTHROUGH LOG';
        } else {
            text = 'AFFICHER CLICKTHROUGH LOG';
        }
        $(this).html(text);
    });

    $('#statcolog').click(function(){
        $('#debug-bar-info-webservice').toggle('fast');
        text = $(this).html();
        if (text == 'AFFICHER STATCO LOG') {
            text = 'CACHER STATCO LOG';
        } else {
            text = 'AFFICHER STATCO LOG';
        }
        $(this).html(text);
    });

    function debugStatcoH3(debugId, content) {
        $('#'+debugId).append(content);
        $('#'+debugId+' H3').click(function(){
            $(this).next('.debug').toggle();
            $('.debug').hide();
            $(this).next('.debug').toggle();
        });
        $('#'+debugId).accordion('destroy');
        $('#'+debugId).accordion({ collapsible: true, heightStyle: 'auto' });
    };

    function debugStatco(debugId, content) {
        $('#'+debugId).append(content);
        $('#'+debugId).accordion('destroy');
        $('#'+debugId).accordion({ collapsible: true, heightStyle: 'auto' });
    }

</script>
EOS;

    $debugCss = <<< EOS
<style type="text/css">
    #debug-bar {
        background-color: #000;
        color: #FFF;
        font: 12px/1.4em Lucida Grande,Lucida Sans Unicode,sans-serif;
        height: 32px;
        left: 0;
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 2147483647;
    }

    #debug-bar-info {
        background-color: #000;
        display: block;
        height: 32px;
        font-color: #fff;
    }

    #debug-bar-info-webservice, #debug-bar-info-webservice-clickthrough {
        display: none;
    }

    #statcolog, #clickThroughlog {
        width: 160px;
        margin: 1px 1px 0;
        padding: 7px 0;

        background-color: #333;
        cursor: pointer;
        /*height: 25px;*/
    }

    #statcolog:hover, #clickThroughlog:hover {
        background-color: #555;
    }

    .debug-webservice {
        background-color: #cacaca;
        position: absolute;
        left: 0;
        top: 33px;
    }

    .debug-container {
        /*width: 100%;*/
        float: left;
        border: none;
    }

    .debug-header {
        width: 100%;
        margin: 0 0 20px;
    }
    .debug-header td {
        width: 50%;
        padding: 5px;
        font-weight: bold;
        text-align: center;
        background-color: #dadfdb;
    }

    .debug-result {
        width: 100%;
    }
    .debug-result th, .debug-result td {
        width: 33%;
        padding: 5px;
        text-align: center;
        border-right: #fff solid 1px;
    }
    .debug-result th {
        color: #fff;
        background-color: #555;
    }
    .debug-result td {
        border-color: #555;
        border-style: solid;
        border-width: 0 1px 1px;
    }

    .debug {
        display: none;
        font: normal 12px verdana;
        min-height: 300px;
    }

    td {
        text-align: left;
    }
    .chart {
        float: right;
    }
</style>
EOS;

    $html = str_replace('<body>', '<body>' . $debugToolbar, $html);
}

$debug = $debugJs . $debugCss;
$html = str_replace('</body>',
                    $debug . '<div id="eventStatco" style="display: none;">&nbsp;</div></body>',
                    $html);

echo $html;
flush();
?>
