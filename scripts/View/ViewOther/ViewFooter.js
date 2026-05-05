/**
 * Récupére la valeur du cookie "c".
 *
 * @return String
 */
function getCookie(c_name, defaultValue) {
    var x, y, ARRcookies = document.cookie.split(";");
    for (var i = 0; i < ARRcookies.length; i++) {
        x = ARRcookies[i].substr(0, ARRcookies[i].indexOf("="));
        y = ARRcookies[i].substr(ARRcookies[i].indexOf("=") + 1);
        x = x.replace(/^\s+|\s+$/g, "");
        if (x == c_name) {
            return unescape(y);
        }
    }
    return defaultValue;
}

/**
 * Set cookie with new value given
 *
 * @param cookieName string cookie's name to be set
 * @param value string new value for cookie
 *
 * @return void
 */
var setCookie = function(cookieName, value) {
    pathname = "/";
    myDomain = create_domain();
    var largeExpDate = new Date();
    largeExpDate.setTime(largeExpDate.getTime() + (60 * 24 * 3600 * 1000));
    SetCookie(cookieName, value, largeExpDate, pathname, myDomain);
    location.reload();
};

/**
 * Gestion du menu déroulant des pays.
 *
 * Dépendances: - jquery (testé avec la version 1.4)
 *              - menu.navigator.js : Librairie de menu déroulant (lib/jquery/plugins/menu.navigator.js).
 *
 * @author Nicolas Surian <nicolas.surian@virtual-expo.com>
 */

/**
 * Charge la page qui contient le menu déroulant.
 *
 * @return void
 */
var loadAjaxLocalisation = function(force_mobile) {
    // Options de la requête ajax.
    var requestOptions = {
        url: '/localization/country/list.html',
        dataType: 'html',
        success: function(datas) {
            // On remplit la liste des pays par le retour ajax de la requête.
            $('.country-list').html(datas);

            // On vérifie si on a une navigation mobile.
            var forcing = force_mobile || false;
            var isMobileNavigation = isMobileDevice() || forcing;
            var listCountryElement = $('.country-list ul');

            if (isMobileNavigation) {
                // Réajustement du menu pour l'adapter avec le menu responsive mobile.
                var $footerCountryList = $("#footer-countrylist");
                $footerCountryList.addClass("dl-menuwrapper").append('<button class="dl-trigger"></button>');
                $(".dl-trigger").append($("#footer-selected-country")).append('<span class="ui-icon-mobileSelect ui-icon ui-icon-triangle-1-s"></span>');

                $('ul#country-list-navigation').addClass("dl-menu dl-menu-toggle");

                listCountryElement.find("ul,li:not(.first)").attr('class', '');
                listCountryElement.find("ul").addClass("dl-submenu");

                listCountryElement.find("span").not(".ui-state-default").each(function() {
                    $(this).replaceWith("<a id=" + $(this).attr("id") + " href='#'>" + $(this).text() + "</a>");
                });

                // Initialisation de la navigation du menu déroulant pour mobile.
                $footerCountryList.find(".ui-state-default").remove();
                $footerCountryList.attr("id", "footer-countrylist_mobile");
                $("#footer-countrylist_mobile").find("#country-list-navigation").attr("id", "country-list-navigation_mobile");

                // Recuperationde l'HTML : On veut bypasser le premier UL.
                var html_list = $('#country-list-navigation_mobile').children('li').html();

                // Remplacement du contenu.
                $('#country-list-navigation_mobile').html(html_list);
                $("#footer-countrylist_mobile").dlmenu({animationClasses: {classin: 'dl-animate-in-2', classout: 'dl-animate-out-2'}});
            } else {
                // Initialisation de la navigation du menu déroulant.
                initializeMenuNavigator(listCountryElement);
            }

            // Initialisation de la sélection des pays.
            countryClicked();

            // Selection du pays courant.
            var userCountryId = getCookie('c');
            var userSelectedCountryName = $('#footer-selected-country').html();

            // Si on a trouvé un pays dans la liste correspondant au cookie du client, on change la valeur.
            // Sinon on laisse la valeur par défaut "Mondiale".
            if ($('#footer_country_' + userCountryId).length > 0) {
                // On récupère le nom du pays sélectionné par l'utilisateur.
                var selectedCountryName = $('#footer_country_' + userCountryId).html();

                // Si le pays sélectionné est différent de celui de l'utilisateur, on le sélectionne.
                if (userSelectedCountryName != selectedCountryName) {
                    $('#footer-selected-country').html(selectedCountryName);
                }
            }
        },
        type: 'get',
        async: true
    };

    $.ajax(requestOptions);
};

/**
 * Fonction qui gère le clique sur un pays.
 *
 * @return void
 */
var countryClicked = function() {
    $('.country-list ul').find('li').click(function() {
        var span = $(this).children('span');
        if (span.attr('id')) {
            if (span.attr('id').match('country')) {
                var detail = span.attr('id').split('_');

                // Si on a trouvé l'Id du pays sélectionné, on l'écrit dans le cookie.
                setCookie('c', detail[2]);
            }
        }
    });
};

// Initialisation de la liste des pays.
$(document).ready(function() {
    var minWidthResponsiveTrasform = 1024;

    var display_responsive_menu = $(window).width() < minWidthResponsiveTrasform;

    loadAjaxLocalisation(display_responsive_menu);
    $(".country-list").click(function(e) {
        countryClicked();
    });

    var menuRefactored = false;

    // Resize dans le cas d'un DESKTOP.
    if (!isMobileDevice()) {
        $(window).on('resize', function() {
            if (!display_responsive_menu && menuRefactored) {
                menuRefactored = false;
                $('.country-list').html('');
                $('#footer-countrylist_mobile').attr('id', 'footer-countrylist');
                loadAjaxLocalisation();
            } else if (display_responsive_menu && !menuRefactored) {
                menuRefactored = true;
                $('.country-list').html('');
                loadAjaxLocalisation(true);
            }
        });
    }
});
