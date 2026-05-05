/**
 * Scripts communs chargés sur toutes les pages.
 *
 * Dépendance: - jquery (testé avec la version 1.7)
 *             - jquery.urldecrypter (Plugin maison de décryptage des url).
 *
 * @author Nicolas Surian <nicolas.surian@virtual-expo.com>
 *
 */

/***************************************\
 * Déclarations des variables globales *
 \***************************************/
// Identifiant de la page vue.
HeadGlobalJsVar_viewedPageId = null;
// Booléen indiquant l'inititialisation des stats.
HeadGlobalJsVar_statcoReady = false;
// Event associé au bing des stats.
HeadGlobalJsVar_statcoReadyEvent = 'statcoReady';

/**
 * Collection de composants VE
 * @type Object
 */
window.ve = {};

/*
 * Fonction FIX pour IE qui permet de recuperer une propriété depuis le CSS
 * compilé d'un élément du DOM
 *
 *  @returns string
 */
if (!window.getComputedStyle) {
    window.getComputedStyle = function(el, pseudo) {
        this.el = el;
        this.getPropertyValue = function(prop) {
            var re = /(\-([a-z]){1})/g;
            if (prop == 'float')
                prop = 'styleFloat';
            if (re.test(prop)) {
                prop = prop.replace(re, function() {
                    return arguments[2].toUpperCase();
                });
            }
            /* La fonction DOIT revoyer un STRING */
            return el.currentStyle[prop] ? el.currentStyle[prop] : '';
        };

        return this;
    };
}

/**
 * Décrypte une url.
 *
 * @param cryptedUrl string L'url à décrypter.
 *
 * @return string
 */
function decryptUrl(cryptedUrl) {
    var slug;

    slug = cryptedUrl.split("!").reverse();
    for (var s in slug) {
        slug[s] = decodeURIComponent(slug[s]);
    }

    return slug.join("").replace(/\|/g, "/").replace(/@/g, ".").replace(/\$/g, "&");
}

$(document).ready(function() {
    // Descryptage des URL au chargement de la page, pour les element mobile.
    $(document).on('click tap', 'a[verel]', function() {
        var currentLink = $(this);
        var url = decryptUrl(currentLink.attr('verel'));
        currentLink.attr('href', url); //.removeAttr('verel'); <-- garder le 'verel' pourles autres operations sur les liens

        // Décryptage de la relation
        var relationStr = currentLink.attr('ler');
        if (null !== relationStr && "undefined" !== typeof relationStr) {
            var relation = decryptUrl(relationStr);
            currentLink.attr('rel', relation).removeAttr('ler');
        }
        currentLink.off('.cryptedUrl');
    });

    // Ouverture des liens externes dans une nouvelle fenêtre.
    $(document).on('click', 'a.external', function(e) {
        window.open($(this).attr('href'));
        // On stoppe la propagation de l'événement "clic" ainsi que le "bubbling" vers les éléments pères.
        e.stopImmediatePropagation();
        return false;
    });

    // Application de la classe mobile-app sur le body au chargement de la page
    var mobile_application = false;
    (function(a) {
        mobile_application = /VE-PORTAL-APP/i.test(a);
    })(navigator.userAgent || navigator.vendor || window.opera);

    // Chargement de la css pour l'application mobile.
    if (true === mobile_application && !$('body').hasClass('mobile-app')) {
        $("body").addClass("mobile-app");
    }

    var ajaxRequest = new AjaxRequest();
    var cookieBannerWidget = new CookieBannerWidget(ajaxRequest);
    cookieBannerWidget.construct();
});

/**
 * Vérifie si le userAgent du client est un iPhone ou un iPad.
 *
 * @return boolean
 */
function isOsxMobileDevice() {
    var regExp = /(iphone|ipad|ipod)/i;
    return regExp.test(navigator.userAgent);
}

/**
 * Vérifie si le userAgent du client est un appareil mobile (OSX ou Android hors chrome).
 *
 * @desc Note : Le support Windows Phone n'est pas intéressant à ce jour (> 1% du traffic).
 *
 * @param withChrome boolean Inclusion du navigateur chrome dans le test.
 *
 * @return boolean
 */
function isAllMobileDevice(withChrome) {
    // Test OSX.
    if (true === isOsxMobileDevice()) {
        return true;
    }

    // Test Android.
    var regExpAndroid = /(android)/i;
    var regExpChrome = /(chrome)/i;
    var ua = navigator.userAgent;

    var isAndroid = regExpAndroid.test(ua);
    if (false === withChrome) {
        if (true === isAndroid && false === regExpChrome.test(ua)) {
            return true;
        }
    }

    return isAndroid;
}

// Chargement du gestionnaire de tracking.
window.ve.tracker = new Tracker();

// Chargement des tests AB.
if ('undefined' !== typeof HeadGlobalJsVar_abTests && 'undefined' !== typeof HeadGlobalJsVar_sourceType) {
    window.ve.abTesting = new AbTesting(HeadGlobalJsVar_abTests, HeadGlobalJsVar_sourceType);
}

/**
 * Vérifie si c'est une navigation par navigateur mobile
 * Cette fonction Tag l'utilisation de l'application mobile (body.mobile-app)
 *
 * @returns boolean
 */

var isMobileDevice = function() {
    var responsive = false;
    (function(a) {
        responsive = /(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od|ad)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|android|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i.test(a) || /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0, 4));
    })(navigator.userAgent || navigator.vendor || window.opera);

    if (true === responsive && !$('body').hasClass('responsive')) {
        // Chargement de la css pour le resposive.
        $("body").addClass("responsive");
    }

    return responsive;
};

/**
 * Alias de transition lors du refactor.
 */
var mobilecheck = function() {
    return isMobileDevice();
};

/**
 * Vérifie si l'affichage du site est fait via l'application mobile.
 * Fonction à mettre en corrélation avec mobilecheck()
 *
 * @returns boolean
 */
var isMobileApplication = function() {
    return $("body").hasClass("mobile-app");
};

/**
 * Vérifie si on visite le site sur une application mobile depuis ANDROID
 *
 * @returns {Boolean}
 */
var isAndroidMobileApplication = function() {
    var ua = navigator.userAgent || navigator.vendor || window.opera;
    return /VE-PORTAL-APP-ANDROID/i.test(ua);
};

/**
 * Vérifie si le support mobile est une tablette.
 * On vérifie si le support mobile est assez "grand", au moins  480x800
 *
 * @returns boolean
 */
var isTablette = function() {
    var _min_dim = 480;
    var _max_dim = 768;

    // Dans le cas ou les dimention du support mobile sont aussi grande qu'on le souhaite.
    if (isMobileDevice() && (($(window).width() >= _min_dim && $(window).height() >= _max_dim) || ($(window).width() >= _max_dim && $(window).height() >= _min_dim))) {
        return true;
    }

    // Dans le cas d'un smartphone ou d'un Desktop.
    return false;
}; // Fin isTablette.

var getResponsiveBreakpoint = function(elementSelector) {
    var element;
    if ('undefined' !== typeof elementSelector && $(elementSelector).length) {
        element = $(elementSelector).get(0);
    } else {
        element = document.body;
    }
    var tag = window.getComputedStyle(element, ':after').getPropertyValue('content');
    tag = tag.replace(/"/g, '');   // Firefox bugfix
    tag = tag.replace(/'/g, '');   // Chrome bugfix
    return tag;
};
