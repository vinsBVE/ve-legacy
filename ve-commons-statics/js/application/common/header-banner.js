/**
 * Script des gestions des bannières du header.
 */
// Déclaration de la librairie googletagservice qui s'occupe de la récupération des bannières en mode Asynchrone.
var googletag = googletag || {};
googletag.cmd = googletag.cmd || [];
$(document).ready(function() {
    (function() {
        var gads = document.createElement('script');
        gads.async = true;
        gads.type = 'text/javascript';
        gads.src = 'https://www.googletagservices.com/tag/js/gpt.js';
        var node = document.getElementsByTagName('script')[0];
        node.parentNode.insertBefore(gads, node);
    })();
});
/**
 * Méthode démarrant le slideshow elle est appelée dès que la première bannières est chargée.
 */
function runBannersSlideshow() {
    // Ne pas faire ce traitement pour definitions inferieurs au dernier breakpoint(defini dans header-banner.css).
    if (getResponsiveBreakpoint('#header-banner') === 'inf') {
        $(this).css({'display': 'none'});
        return;
    }

    $('#display-banner-container')
            .cycle({
                activePagerClass: 'activeSlideButton',
                allowPagerClickBubble: true,
                fx: 'scrollHorz',
                speed: '600',
                timeout: '5000',
                pager: '#display-ads-button-list',
                pauseOnPagerHover: true
            });
    if (1 === $('.display-ads-banner').length) {
        $('.display-ads-banner').css('display', 'block');
    }
    $('#header-banner').css('z-index', '1');
    $('#header-banner').fadeIn(750);
}

/**
 * Méthode démarrant le slideshow elle est appelée dès que la première bannières est chargée sur le support Mobile.
 */
function runBannersMobileSlideshow() {
    $('#display-banner-container')
            .cycle({
                activePagerClass: 'activeSlideButton',
                allowPagerClickBubble: true,
                fx: 'scrollHorz',
                speed: '500',
                timeout: '5000',
                pager: '#display-ads-button-list',
                pauseOnPagerHover: true,
                prev: '#prev',
                next: '#next'
            });
    if (1 === $('.display-ads-banner').length) {
        $('.display-ads-banner').css('display', 'block');
    }
    $('#header-banner').css('z-index', '1');
    $('#header-banner').fadeIn(750);
}

/**
 * Fonction qui crop si possible à gauche et a droite de la zone utile
 *
 * @param {type} under
 * @param {type} _width_usable_area
 * @param {type} _width
 * @param {type} _height
 * @param {type} contenairHeight
 * @param {type} banner_container
 * @param {type} slides
 * @param {type} iframe
 * @returns {undefined}
 */
$.fn.frameResizeSmartCrop = function(under, _width, _height, contenairHeight, banner_container, slides, iframe) {

    width = _width;
    height = _height;
    margin_top = 0;
    margin_left = 0;

    if ($(window).width() < _width) {
        width = $(window).width();
        //calcul de la marge gauche pour centrer la banniere horizontalement. On va cropper l'image comme cela.
        margin_left = ($(window).width() - _width) / 2;
    }
    //Calcul de la marge superieur pour n'afficher que la partie utile de l'image.
    margin_top = (Math.ceil(under * _width) - $('#header-banner').height()) / -2;
    if (margin_top > 0) {
        margin_top = 0;
    }

    banner_container.css({'width': width + 'px', 'height': contenairHeight + 'px', 'margin-left': 0});
    slides.css({'width': width + 'px', 'height': height + 'px'});
    iframe.css({'width': width + 'px', 'height': contenairHeight + 'px'});
    iframe.contents().find('img').css({'margin-left': margin_left + 'px', 'margin-top': margin_top + 'px', width: _width, height: 'auto'});
};

/**
 * Redimensionnement du DFP. A applique sur la div#header-banner. On redimensionne banniere une peu coomme un background: cover en jouant sur
 * le overflow:hidden de l'iframe et sur la taille de la balise img
 *
 * Dépendances: - - jquery (testé avec la version 1.7)
 * Utilisation:    faire un trigger de ce code sur un redimensionnement de fenetre : $('#header-banner').frameResize(0.95);
 *
 * @var ratio      dimension voulue pour le DFP par rapport à la largeur de la page (95% -> ratio = 0.95)
 *
 */
$.fn.frameResize = function() {
    // Recupere le breakpoint actuel.
    var break_point = getResponsiveBreakpoint('#header-banner');
    // Ne pas faire ce traitement pour definitions inferieurs au dernier breakpoint(defini dans header-banner.css).
    if (break_point === 'inf') {
        $(this).css({'display': 'none'});
        return;
    } else {
        $(this).css({'display': 'block'});
    }

    // Largeur utile de la banniere
    var _width_usable_area = '@headerBannerWidthUsableArea@';
    // Hauteur maximum de la zone banniere.
    var _height = '@headerHeightDesktopWidescreen@';
    // La largeur maximum de la banniere
    var _width = '1920';

    var self = $(this);
    var banner_container = self.find('div#display-banner-container');
    var slides = $('#display-banner-container').find('div');
    var iframe = banner_container.find("div[id*='_Bloc_']").find('iframe');
    // On récupère la taille de l'image avant traitement.
    var height_img = banner_container.find("div[id*='_Bloc_']").find('iframe').contents().find('img').height();
    // On définit la taille de l'image explicitement.
    iframe.contents().find('img').css({'width': _width, 'height': _height});

    var image = iframe.contents().find('img');
    var image_width = image.width();
    var image_height = image.height();
    //Calcul du ratio de l'image.
    var under = image_height / image_width;
    var body_width = 0;

    // Traitement pour les resolutions superieurs à 1920px : la zone banniere ne doit pas depasser 1920px.
    if ($(window).width() > _width) {
        body_width = _width;
    }
    else {
        body_width = $(window).width();
    }

    // Taille minimum si l'image c'est mal chargé.
    if (height_img < 50) {
        height = 120;
    }
    /* Définition de la hauteur de limage est de ces conteneurs.*/
    var ecart = height_img * 0.05;
    var height_banner_div = height_img - ecart;//'200';
    if ('@breakPointDesktop@' === break_point) {
        height_banner_div = '@headerHeightDesktop@';
    }
    if ('@breakPointDesktopWideScreen@' === break_point) {
        if (body_width >= _width_usable_area) {
            height_banner_div = '@headerHeightDesktopWidescreen@';
        }
        else {
            height_banner_div = '@headerHeightDesktop@';
        }
    }
    $('#header-banner').css({'height': height_banner_div});
    banner_container.css({'height': height_banner_div});
    slides.css({'height': height_banner_div});
    iframe.css({'height': height_banner_div});

    /* Cas taille de la fenetre inferieur à la largeur utile de la banniere */
    if (body_width < _width_usable_area) {
        margin_left = 0;

        // La largeur de la zone banniere est à 100% de la taille de la page.
        width = body_width;
        // Calcul de la hauteur pour conserver le ratio.
        height = Math.ceil(under * body_width);
        //Calcul de la marge superieur à appliqué sur la balise image pour n'afficher que la partie utile de l'image.
        margin_top = (Math.ceil(under * body_width) - $('#header-banner').height()) / -2;
        // On ne devrait pas avoir de marge positive.
        if (margin_top > 0) {
            margin_top = 0;
        }

        // Si il n'est plus possible de croper en hauteur: dans ce cas il faut cropper à gauche et à droite
        if (height < height_banner_div) {
            if (break_point === '@breakPointDesktop@' || break_point === '@breakPointDesktopWideScreen@') {
                // Appel de la fonction smartcrop: On crop lorsque la taille de la fenetre est de 1550px jusqu'a _width_usable_area ensuite on resize.
                $.fn.frameResizeSmartCrop(under, 1550, _height, '@headerHeightDesktop@', banner_container, slides, iframe);
                return;
            }
            // La banniere a été redimensionnée: il faut calculer la nouvelle largeur de la zone utile.
            _width_usable_area = (_width_usable_area * (1115 / _width)) - 200;
            if (break_point === '@breakPointTab@' && _width_usable_area < body_width && _width_usable_area < 600) {
                // Appel de la fonction smart crop: On crop lorsque la taille de la fenetre est de 950px jusqu'a _width_usable_area ensuite on resize.

                $.fn.frameResizeSmartCrop(under, 1115, _height, '@headerHeightTab@', banner_container, slides, iframe);
                return;
            }
        }

        if (break_point !== 'desktopWide') {
            if (body_width < 1115) {
               ecart = height_img * 0.05;
               height_banner_div = height - ecart;
           } else {
               ecart = 200 * 0.05;
               height_banner_div = height - ecart;
           }
        }

        banner_container.css({'width': width + 'px', 'margin-left': margin_left + 'px'});
        slides.css({'width': width + 'px'});
        iframe.css({'width': width + 'px'});
        iframe.contents().find('img').css({'width': width + 'px', 'height': height + 'px', 'margin-top': margin_top + 'px', 'left': 0, 'margin-left': 0});
    }
    // Cas taille de la fenetre superieur ou égale à la largeur utile de la banniere
    else {
        width = _width;
        height = _height;
        margin_top = 0;
        margin_left = 0;
       // margin_top = (Math.ceil(under * body_width) - $('#header-banner').height()) / -2;
        // Appel de la fonction smart crop: On crop lorsque la taille de la fenetre est de 1920px jusqu'a _width_usable_area ensuite on resize
        iframe.css({'margin-top': margin_top + 'px'});
        $.fn.frameResizeSmartCrop(under, 1920, _height, '@headerHeightDesktopWidescreen@', banner_container, slides, iframe);
    }
    $('#header-banner').css({'height': height_banner_div});
};

$(document).ready(function () {
    // Si Cookie adblockuser présent, il faut masquer la banniere.
    if (null !== getCookie('adblockuser')) {
        $("#header-banner").hide();
    }
    else {
        //On essai de charger un fichier js "ads.js" .
        $.getScript("/ads.js")
            .fail(function (jqxhr, settings, exception) {
                if (200 !== jqxhr.status) {
            // Adblock présent: on masque la banniere et on ajoute un cookie de session.
                    $("#header-banner").hide("blind", {duration: "1000"}, 1000);
                    saveCookie('adblockuser', '1');
        }
    });
    }
});
