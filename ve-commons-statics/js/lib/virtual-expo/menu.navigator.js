/**
 * Librairie de gestion des menus déroulants en cascade.
 *
 * Dépendance: - jquery (testé avec la version 1.7)
 *
 * @author Nicolas Surian <nicolas.surian@virtual-expo.com>
 *
 *
 * UTILISE DANS VIRTUAL STORE AUSSI
 */

/**
 * Variable global qui définit si le curseur est sortie de la zone active est que le timer est lancé.
 *
 * @var Object
 */
var timeoutCollection = {};

/**
 * Collection des niveaux ouverts.
 *
 * @var Object
 **/
var lastLevelOpenedCollection = {};

/**
 * Initialise la navigation de la liste.
 *
 * @param currentList object Liste courante.
 *
 * @return void
 */
function initializeMenuNavigator(currentList) {
    var elementId = $(currentList).attr('id');

    // Initialisation du timeout de fermeture du menu.
    timeoutCollection[elementId] = false;

    // Initialisation du niveau ouvert.
    lastLevelOpenedCollection[elementId] = 0;

    $('li, ul', currentList).click(function(e) {
        showMenu(this, elementId);
    });

    $('li, ul', currentList).mouseenter(function() {
        if (false !== timeoutCollection[elementId]) {
            clearTimeout(timeoutCollection[elementId]);
            timeoutCollection[elementId] = false;
        }
    });

    $('li, ul', currentList).mouseleave(function() {
        if (false === timeoutCollection[elementId]) {
            timeoutCollection[elementId] = setTimeout(function() {
                // On ferme tous les éléments de la liste du niveau le + bas vers le + haut (bug IE7).
                var lastLevelOpened = lastLevelOpenedCollection[elementId];

                while (lastLevelOpened > 1) {
                    $('.level-' + lastLevelOpened).parent('ul').hide();
                    lastLevelOpened--;
                }
                $('#' + $(currentList).attr('id') + ' li ul').hide();

                // Réinitialisation de la collection.
                lastLevelOpenedCollection[elementId] = 0;
            }, 1000);
        }
    });
}

/**
 * Récupère l'élément enfant.
 *
 * @param currentElement object Element courant.
 *
 * @return object
 */
function getChildElement(currentElement) {
    if (currentElement.nodeName && currentElement.nodeName.toLowerCase() == 'li') {
        var subnav = $('> ul', currentElement);
        return subnav.length ? subnav[0] : null;
    } else {
        return currentElement;
    }
}

/**
 * Récupère l'élément parent.
 *
 * @param currentElement object Element courant.
 *
 * @return object
 */
function getAncestorElement(currentElement) {
    if (currentElement.nodeName && currentElement.nodeName.toLowerCase() == 'ul') {
        return $(currentElement).parents('li')[0];
    } else {
        return currentElement;
    }
}

/**
 * Cache le menu enfant.
 *
 * @param currentElement object Element courant.
 *
 * @return void
 */
function hideMenu(currentElement) {
    var subnav = getChildElement(currentElement);

    if (!subnav)
        return;

    $.data(subnav, 'cancelHide', false);

    if (!$.data(subnav, 'cancelHide')) {
        $(subnav).removeClass('hover');
        $('> a', subnav).removeClass('hover');
        $(subnav).css({display: 'none'});

        // On cache les enfants récursivement s'il y en a.
        var subNavChildren = $(subnav).children('li');
        if (subNavChildren.length > 0) {
            $(subNavChildren).each(function() {
                hideChildElement(this);
            });
        }

        if (subnav.nodeName && subnav.nodeName.toLowerCase() == 'ul') {
            var li = getAncestorElement(subnav);
            $(li).removeClass('hover');
            $('> a', li).removeClass('hover');
        }
    }
}

/**
 * Cache les elements enfants de la liste.
 *
 * @return void
 */
function hideChildElement(currentElement) {
    hideMenu(currentElement);

    var subNavChildren = $(currentElement).children('li');
    if (subNavChildren.length > 0) {
        $(subNavChildren).each(function() {
            hideChildElement(this);
        });
    }
}

/**
 * Affiche le menu enfant.
 *
 * @param currentElement object Element courant.
 * @param currentListId  string ID de la liste courante.
 *
 * @return void
 */
function showMenu(currentElement, currentListId) {
    var subnav = getChildElement(currentElement);

    // Si aucun élément enfant n'est présent on ne fait rien.
    if (!subnav)
        return;

    // On cherche à fermer les menus du même niveau ouverts.
    var cssClass = $(currentElement).attr('class');
    if ('undefined' != typeof (cssClass)) {
        var matchString = cssClass.match(/(level-[0-9]{1,})/);

        // Si le menu courant a une classe 'level-{numLevel}'.
        // On cache les sous-menu déroulés avant d'afficher celui-ci.
        if (null !== matchString) {
            var currentLevel = matchString[0].split('-');
            var nextLevel = parseInt(currentLevel[1]) + 1;

            if (nextLevel > lastLevelOpenedCollection[currentListId]) {
                lastLevelOpenedCollection[currentListId] = nextLevel;
            }

            $('.' + matchString[0]).each(function() {
                if ($(this).children('span').html() != $(currentElement).children('span').html()) {
                    hideMenu(this);
                }
            });
        }
    }

    $.data(subnav, 'cancelHide', true);

    if ($("#" + currentListId).parent("div").hasClass("responsive")) {
        $(subnav).slideUp(250).show();
    } else {
        $(subnav).slideDown(250);
    }

    if (currentElement.nodeName && currentElement.nodeName.toLowerCase() == 'ul') {
        var li = getAncestorElement(currentElement);
        $(li).addClass('hover');
        $('> a', li).addClass('hover');
    }
}
