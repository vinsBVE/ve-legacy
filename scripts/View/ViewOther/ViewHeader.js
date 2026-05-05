/***** $(document).ready *****/
$(document).ready(function() {

    var headerSocialMediaStatus = 'closed';

    // evenenents du survol des media sociaux
    $('#header-social').mouseover(function(event) {
        if ('closed' == headerSocialMediaStatus) {
            $(this).animate({
                left: 0
            }, 500,
                    function() {
                        headerSocialMediaStatus = 'opened';
                    }
            );
        }
        return false;
    });

    $('#header-social').mouseout(function(event) {
        if ('opened' == headerSocialMediaStatus) {
            // on récupère la position de la boite des média
            var y, h, w, mouseX, mouseY, position;

            position = $(this).position();
            y = position.top;
            h = $(this).height();
            w = $(this).width();
            mouseX = event.pageX;
            mouseY = event.pageY;

            // si la souris est toujours dans la div parente (hack pour stabiliser l'animation)
            if (mouseX > -10 && mouseX < w && mouseY > y && mouseY < (y + h)) {
                // on ne lance pas l'animation
            } else {
                $(this).animate({
                    left: -70
                }
                , 500,
                        function() {
                            headerSocialMediaStatus = 'closed';
                        }
                );
            }
        }
        return false;
    });

    // comportement de la barre de navigation
    $('#header #header-content ul#nav li').click(function(event) {
        event.stopPropagation();
        navMenuClickAction($(this));
    });

    $('#header #header-content ul#nav li a').click(function(event) {
        event.preventDefault();
        event.stopPropagation();
        navMenuClickAction($(this).parent('li'));
    });

    /*
     * Gestiond es click sur les onglets de anvigation.
     */
    function navMenuClickAction(ongletObj) {
        var href = ongletObj.children('a').attr('href');


        if (false == ongletObj.hasClass('trends')) {
            // on supprime la classe 'actif de l'onglet anciennement sélectionné
            $("#header #header-content ul#nav li.actif").removeClass('actif');

            // on ajoute la classe 'actif' sur l'onglet nouvellement sélectionné
            ongletObj.addClass('actif');
        }

        if ('_blank' != ongletObj.children('a').attr('target')) {
            window.location = href;
        } else {
            window.open(href);
        }
    }

    // On active la tooltip des onglets si on n'est pas sur un appareil mobile OSX.
    // Ceci évite d'avoir à cliquer 2x pour ouvrir l'onglet.
    if (false === isOsxMobileDevice()) {
        $('#header #header-content ul#nav li .header-nav-tooltip-content').click(function(event) {
            event.stopImmediatePropagation();
            return false;
        });

        $('#header #header-content ul#nav li').hover(function(event) {
            $(this).children('a').trigger("hover");

            var id = $(this).attr('id');

            // On récupère et on positionne la tooltip si le bloc existe (page d'accueil).
            if ($('#' + id + '-tooltip').length > 0) {
                $('#' + id + '-tooltip').fadeIn();
            }
        });

        $('#header #header-content ul#nav li').bind('mouseleave', function(event) {
            var id = $(this).attr('id');

            // On récupère et on cache la tooltip si le bloc existe (page d'accueil).
            if ($('#' + id + '-tooltip').length > 0) {
                $('#' + id + '-tooltip').fadeOut(10);
            }
        });
    }



    /**
     * Dans le cas d'un support mobile, on donne un autre style au bandeau des langues.
     */
    if (isMobileDevice()) {
        $('#header-language ul').css({
            'min-width': '150px'
        });

        $('#header-language-list li').css({
            'height': '50px',
            'min-width': '150px',
            'font-size': '16px',
            'line-height': '49px'
        });

        $('#span.header-flag').css({
            'height': '32px',
            'min-width': '150px',
            'font-size': '16px',
            'line-height': '31px'
        });

        $('#header-language-list li a, span.header-flag').css({
            'font-size': '16px',
            'line-height': '31px'
        });


        $('#header-language .ui-icon-triangle-1-s').css({
            'margin-right': '7px',
            'margin-top': '4px'
        });

        // Ajustement des drapeaux.
        $('.en, .fr, .de, .it, .es').each(function() {
            var old_value = parseInt($(this).css('background-position-y'), 10);
            $(this).css('background-position-y', old_value + 3);
        });
    }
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
    if ('boolean' != typeof (withChrome)) {
        withChrome = false;
    }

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
        currentLink.attr('href', url);
    });

});