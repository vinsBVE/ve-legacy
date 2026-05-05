/**
 * Scripts de gestion des éléments du header.
 *
 * Dépendence: - jquery (testé avec la version 1.7)
 *             - lib/application/common/global.js : Test sur userAgent mobile.
 *             - lib/virtual-expo/menu.navigator.js : Librairie de menu déroulant.
 *
 */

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
    });

    // comportement de la barre de navigation
    $('#header #header-content ul#nav li').click(function(event) {
        if ($(this).find('a').is('.external')) {
            // Exception pour les boutons Trends et Emag.
            return;
        }

        event.stopPropagation();
        navMenuClickAction($(this));
    });

    $('#header #header-content ul#nav li a').click(function(event) {
        if ($(this).is('.external')) {
            // Exception pour les boutons Trends et Emag.
            return;
        }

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

    // Initialisation de la tooltip des onglets de navigation si le userAgent n'est pas un appareil mobile OSX (iPad ou iPhone).
    // Ceci évite d'avoir à cliquer 2x pour ouvrir l'onglet.
    if (false === isOsxMobileDevice()) {
        $('#header #header-content ul#nav li .header-nav-tooltip-content').click(function(event) {
            // On stoppe la propagation de l'évènement "clic" ainsi que le "bubbling" vers les éléments pères.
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

    // Initialisation du menu de choix de la langue courante.
    initializeMenuNavigator($('#header-language ul'));
});
