<?php
/**
 * Fichier destiné à afficher la page d'accueil de l'admin.
 * Cette page est constituée en iframe afin de pouvoir afficher une des interfaces d'admin en conservant
 * le menu gris du dessus.
 * CADRE PRINCIPAL.
 */
include_once(Application::getPathBeginning() . '/restricted/lib/LibUrl.class.php');

$pageTitle = Application::getSiteLabel() . " Admin Index";
$debUrl = LibUrl::getBaseUrl('www', $l);
$adminIndex = $CONTEXT == 'DEV' ? $debUrl . "/private/admin_index.php" : LibUrl::getBaseUrl('admin', $l) . "/private/admin_index.php";
/*
 * Afin de ne pas avoir de problème de permission refusées en javascript
 * x-site-scripting
 */
if ($CONTEXT == 'DEV' && strstr($_SERVER['SCRIPT_URI'], '.www.') === false) {
    $url = $debUrl . $_SERVER['REQUEST_URI'];
    header("Location: $url"); /* Redirect browser */
    /* Make sure that code below does not get executed when we redirect. */
    exit;
}

// Authentification temporaire nécessaire pour l'utilsation du backoffice.
require_once Application::getPathBeginning() . '/restricted/lib/LibCookies.class.php';
if (isset($_SERVER['PHP_AUTH_USER'])) {
    LibCookies::_SetCookie('USER', $_SERVER['PHP_AUTH_USER'], (time() + (60 * 60 * 24 * 30)));
} elseif ('DEV' == Application::getContext()) {
    LibCookies::_SetCookie('USER', 'developpeur', (time() + (60 * 60 * 24 * 30)));
}
?>
<html>
    <head>
        <title><?php echo $pageTitle; ?></title>
        <meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>">
        <link href="/private/admin.css.php" rel="stylesheet" type="text/css">
        <?php include(Application::getPathBeginning() . '/private/adminMenu.js.php'); ?>
        <script src="/lib/scriptaculous/lib/prototype.js" type="text/javascript"></script>
        <script src="/lib/scriptaculous/src/scriptaculous.js" type="text/javascript"></script>
        <script>
            function recupSrcUrl() {
                try {
                    $('input_src_url').value = $('iframe_main').contentWindow.location.href;
                } catch (e) {
                    $('input_src_url').value = "Impossible d\'obtenir l\'adresse de l\'iFrame. (changement de domaine?)";
                }
            }
        </script>
    </head>
    <body>
    <base target="iframe_main">
    <div id="menu" style="display:none ; position:absolute; left:0px; top:0px; width:111 ; z-index:25; border: 0px none #000000 "></div>
    <div id="conteneurmenu" align="center" style="background-color:#EEEEEE">
        <table cellspacing="0" cellpadding="0" width="100%">
            <tr>
                <td width="150">
                    <font size="1" color='<?php echo Application::getSiteFgColor(); ?>' face='arial,helvetica,sans-serif'>
                    <span  style="cursor:pointer" title="Voir l'url de l'IFrame" onClick="Effect.toggle('ifr_src_url', 'blind');"><?php echo Application::getSiteId(); ?>&nbsp;</span>
                    <a title="Refresh" onMouseMove="refresh_frame(false)" onClick="refresh_frame(true)" style="cursor:pointer; color:#777777!important;">[R]</a>
                    <a title="Virer la barre" onClick="close_menu(true)"  onMouseMove="close_menu(false)" style="cursor:pointer; color:#777777!important;">[X]</a>
                    </font>
                    <a class="itemMenu" style="padding-left:50px;font-family:arial,helvetica,sans-serif;font-size:xx-small;cursor: pointer" onClick="document.location.href = '<?php echo $adminIndex; ?>'">Accueil</a>
                </td>
                <td align="center">
                    <table class="tabmenu" cellspacing="1" cellpadding="0">
                        <tr align="center">
                            <td onMouseOver="javascript:show_menu('press_part_pub', 0)">PDF / Pub</td>
                            <td onMouseOver="javascript:show_menu('annonceur', 1)">Exposants</td>
                            <td onMouseOver="javascript:show_menu('visiteur', 2)">Visiteur</td>
                            <td onMouseOver="javascript:show_menu('traduction', 3)">Traduction</td>
                            <td onMouseOver="javascript:show_menu('admin', 4)">Admin</td>
                        </tr>
                    </table>
                </td>
                <td width="150" align="center" style="font-family:arial,helvetica,sans-serif;font-size:xx-small;color:#777777;cursor: pointer;background-color:#EEEEEE;" onmouseover="show_menu('change_site', -1)">Switch to VirtualExpo</td>
            </tr>
            <tr>
                <td colspan="2">
                    <div id="ifr_src_url" style="display:none;">
                        <input style="overflow:none;height:auto;width:auto;" size="150" id="input_src_url" name="input_src_url" type="text" value="Not Set Yet." />
                    </div>
                </td>
            </tr>
        </table>
    </div><!-- /conteneurmenu -->
    <iframe onload="recupSrcUrl();" name="iframe_main" id="iframe_main" frameborder=0 width="100%" height="100%"
            src="<?= (!empty($URL) ? rawurldecode($URL) : "/private/admin.php") ?>"  onmouseover='hide_menu()'></iframe>
    <script language="javascript">
        maximize_frame();
        window.onresize = maximize_frame;
    </script>
</body>
</html>
