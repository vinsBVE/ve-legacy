<?php
/*
 * Created on 13 nov. 2008
 * @author Vincent LEMELTIER
 */


$packsCSS = array(
# COMMONS ########################
    '_commons' => array(
        '/scripts/View/AbstractView.tpl.css',
        '/scripts/View/ViewOther/breadcrumbs.tpl.css',
        '/scripts/Page/AbstractPageHtml.tpl.css',
        '/scripts/View/button.tpl.css',
        '/scripts/View/tabs.tpl.css',
        '/scripts/View/ViewUnit/ViewUnitThumbnail/AbstractViewUnitThumbnail.tpl.css',
    ),
# JQUERY ########################
    '_ui' => array(
        '/lib/jquery/themes/' . Application::getSiteId() . '/ui.core.css',
        '/lib/jquery/themes/' . Application::getSiteId() . '/ui.theme.css',
        '/lib/jquery/themes/' . Application::getSiteId() . '/ui.slider.css',
        '/lib/jquery/themes/' . Application::getSiteId() . '/ui.dialog.css',
        '/lib/jquery/themes/' . Application::getSiteId() . '/ui.resizable.css',
    )
);

$packsJS = array(//Les packs de js a regrouper

    '_jquery.base' => array(
        '/scripts/errorHandler.js',
        '/lib/jquery/plugins/defaultConsoleObject.js',
        '/lib/jquery/plugins/jquery.hrefizer.js',
        '/lib/jquery/plugins/jquery.ajaxer.js',
        '/lib/jquery/plugins/jquery.formManipulator.js',
        '/lib/jquery/plugins/jquery.hoverize.js',
        '/lib/jquery/plugins/jquery.hoverizeList.js',
        '/lib/jquery/plugins/jquery.trackEvent.js',
        '/lib/jquery/plugins/menu.navigator.js',
    ),
    '_header' => array(
        '/scripts/responsive/header.js',
        '/lib/jquery/plugins/hoverIntent.js',
        '/lib/jquery/plugins/jquery.timers.js',
        '/lib/jquery/plugins/jquery.searchEngine.js',
        '/scripts/cookies.fun.js',
    ),
    '_commons' => array(
        '/scripts/win_utils.js',
        '/scripts/View/ViewOther/ViewFilter/ViewFilterCursor/ViewFilterCursor.js',
        '/lib/jquery/plugins/jquery.tipTip.js',
        '/lib/jquery/plugins/jquery.tipTipTranslate.js',
        '/lib/jquery/plugins/jquery.scrollTo.js',
        '/scripts/responsive/footer.js',
        '/scripts/links_utils.js',
        '/scripts/responsive/modernizr.custom.js',
        '/scripts/responsive/jquery.dlmenu.js',
        '/scripts/responsive/ios-orientationchange-fix.js',
    ),
    '_stand' => array(
        '/lib/jquery/plugins/jScrollPane.js',
        '/lib/jquery/plugins/jquery.mousewheel.js',
        '/lib/jquery/plugins/jquery.imageSwitch.js',
    ),
    '_ui' => array(
        '/lib/jquery/ui/ui.core.js',
        '/lib/jquery/ui/ui.widget.js',
        '/lib/jquery/ui/ui.mouse.js',
        '/lib/jquery/ui/ui.slider.js',
        '/lib/jquery/ui/ui.button.js',
        '/lib/jquery/ui/ui.dialog.js',
        '/lib/jquery/plugins/jquery.ui.dialog.settings.js',
        '/lib/jquery/plugins/jquery.bgiframe.js',
        '/lib/jquery/ui/ui.position.js',
    )
);
?>
