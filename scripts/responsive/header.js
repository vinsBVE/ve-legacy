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

/**
 * Vérifie si c'est une navigation par navigateur mobile. Ajoutée parceque Firefox Desktop
 *
 * @returns boolean
 */
var isMobileDevice = function() {
    var responsive = false;
    (function(a){
        responsive = /(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od|ad)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|android|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i.test(a)||/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0,4));
    })(navigator.userAgent||navigator.vendor||window.opera);

    if(responsive && !$('body').hasClass('responsive')){
        // Chargement de la css pour le resposive.
        $("body").addClass("responsive");
    }
    return responsive;
};

/**
 * Vérifie si l'affichage du site est fait via l'application mobile.
 * Fonction à mettre en corrélation avec isMobileDevice()
 *
 * @returns boolean
 */
var isMobileApplication = function (){
    return $("body").hasClass("mobile-app");
}

/**
 * Fonction permettant d'activer le mode responsive en attachant la class
 * 'responsive' au body.
 */

function setResponsive(max_width) {
    if ($(window).width() <= max_width && !($("body").hasClass('responsive'))) {
        $("body").addClass('responsive');
    }

    else if ($(window).width() > max_width && $("body").hasClass('responsive')) {
        $("body").removeClass('responsive');
    }
}


/**
 * Fonction permettant de savoir si le mode 'responsive' est activé.
 */
function isResponsiveMode() {
    return $('body').hasClass('responsive');
}


/**
 * Transformation des Univers en Accordeons
 *
 * @return void
 */
function universesToAccordeon() {
    var $lists = $('.universes-list .group-list').find('ul');

    // Dans le cas ou l'evenement Accordeon a déjà été mis en place.
    if (isAccordeonOnUnivers()) {

        if (!isMobileDevice()) {
            $lists.slideUp();
        }

        return;
    }

    // On ajoute une classe pour affirmer le passage en accordéon.
    $('.universes-list').addClass('accordeon');

    // On cache la tooltip de l'univers : description.
    // Note : Normalement déjà caché par le CSS
    $('.tooltipUniverse').hide(0);

    // On supprime les vignette aux bord des categories.
    // Pour les ajouter on fera un hoverizeList
    $('.cat-img').remove();

    // On fermer les listes.
    $lists.slideUp(0);

    // Mise en accordéeon des univers.
    $('.universes-list .home').on('click', function(e) {
        e.preventDefault();

        // Mise en place du slide sur le click.
        // Note : on ne garde qu'un seul univers ouvert.
        //if (!$(this).parent().find('ul').is(":visible"))
        if (!$(this).hasClass('universe-open'))
        {

            // Definition de l'element et de la position du nouvel univers.
            var element = $(this);

            // On remonte touts les accordéons.
            $('.universe-open').nextAll('ul').slideUp(function() {

                // On repositionne l'ecran sur l'univers "clicked"
                var newTopPosition = element.offset().top - 10;

                $('html, body').animate(
                        {
                            scrollTop: newTopPosition
                        },
                {
                    duration: 200,
                    complete: function() {
                        element.nextAll('ul').slideDown();
                        $('.universe-open').removeClass('universe-open');
                        element.addClass('universe-open');

                    }
                }
                );


            });

            if (!$('.universe-open').length) {
                $(this).nextAll('ul').slideDown();
                $(this).addClass('universe-open');
            }


        }

    });

}

/**
 * Fonction permettant de verifier si l'event de l'accordeon est actif,
 * Il est censé être le seul event sur $('.universes-list .home')
 * @returns bool
 */
function isAccordeonOnUnivers() {
    // La verification sur un seul element est suffisante.
    return $('.universes-list').hasClass('accordeon');

}


/**
 * Fonction permettant d'ouvrir les accordeons.
 * Utilisation : Lors des resize de la fenetre, on evite de rattacher
 * le même evenement plusieurs fois.
 *
 * @returns void
 */
function disableAccordeonOnUniverse() {
    var $that = $('.universes-list .home');

    // Suppression de tout les evenement : i.e. click.
    $that.unbind("click");

    // Affichage du contenu des univers.
    $that.nextAll('ul').slideDown(0);

    // Suppression de la classe 'accordeons : on repasse en listes affichées.
    $('.universes-list').removeClass('accordeon');

    // Repositionnement des images hover dans le cas où elles n'existent pas.
    if (!$(".cat-img").size()) {
        $(".hoverizeList").hoverizeList();

    }
}

/**
 * Transformation du tableau d'affichage des univers en un tableau à 1 ou 2 cols
 *
 * @param nbColsToDisplay Nombre de ligne a afficher.
 *
 * @return void
 */
function universesRowsToCols(nbColsToDisplay) {
    // On cache les images de presentation, car elles sont positionnées en absolute.
    $('div[style*="position: absolute"]').hide(0);

    // Determination de colones affinées : si 1, il y a 2 colonnes (1 x 2 TD),
    // si 2 il y a une colonne (2 x 1 TD)
    var displayedCols = $('.universes-list table').find('tr').size();

    // Unification des deux listes d'univers si demandé.
    if (displayedCols == 1 && nbColsToDisplay == 1) {
        // On créé une deuxieme ligne dans la quelle on rattache le contenu de la deuxieme colone.
        var $new_row = $('<tr>').append($('.universes-list table td:last').detach());
        $('.universes-list table').append($new_row);
    }
    // Transformation de 2 vers une colonne
    else if (displayedCols == 2 && nbColsToDisplay == 2) {
        // Prelevement de la deuxième partie des univers.
        var $new_col = $('.universes-list table').find('td').eq(1);
        // Rattachement a la premiere ligne pour former deux colones.
        $('.universes-list table').find('tr').eq(0).append($new_col);
        // Suppression du TR ajouté dans la condition précedente
        var last_tr = $('.universes-list table').find('tr').eq(1);
        if (last_tr.length)
            last_tr.remove();
    }
    // Cas ou l'affichage est correct.
    else {
        // Do EXACTLY nothing here.
    }
}

/**
 * Vérifie si le support mobile est une tablette.
 * On vérifie si le support mobile est assez "grand", au moins  480x800
 *
 * @returns boolean
 */

var isTablette = function() {
    var _min_dim = 480;
    var _max_dim = 800;

    // Dans le cas ou les dimention du support mobile sont aussi grande qu'on le souhaite.
    if (isMobileDevice() && (($(window).width() >= _min_dim && $(window).height() >= _max_dim) || ($(window).width() >= _max_dim && $(window).height() >= _min_dim))) {
        return true;
    }

    // Dans le cas d'un smartphone ou d'un Desktop.
    return false;
}// Fin isTablette.



$(document).ready(function() {

    $(window).resize(function() {

        // Dans le cas d'un support mobile.
        if (isMobileDevice()) {
            setResponsive(1024);

            // Transformation en 1 seule colone d'univers dans le cas responsive.
            universesRowsToCols(1);
            universesToAccordeon();
        } else {
            setResponsive(1024);

            // Affichage en colonne en fonction de mode 'responsive'.
            if (isResponsiveMode()) {
                // Transformation en 1 seule colone d'univers dans le cas responsive.
                universesRowsToCols(1);
                universesToAccordeon();
            } else {
                // Conversion de l'affichage en deux colonnes.
                universesRowsToCols(2);
                // Desactivation de l'accordeon.
                disableAccordeonOnUniverse();
            }
        }
    });

    // Cas d'un affichage Responsive.
    if (isMobileDevice() && false === isMobileApplication()) {
        // Dans le cas d'un support mobile on force l'afficha responsive.
        $("body").addClass('responsive');

        // On Bind le resize/orientation de la page pour re-initialiser la transformation
        var orientationQuery = window.matchMedia("(orientation: portrait)");
        // Add a media query change listener.
        orientationQuery.addListener(function(m) {
            toggleLanguageMenu();
        });

        // Changement de la position du menu de changement de langues si responsive
        toggleLanguageMenu();
    }


    if(true === isMobileApplication()){
        $("#header-language").hide();
    }

    function toggleLanguageMenu(){
        var $headerLanguage  = $("#header-language");
        var $footerGeoloc    = $("div[id*='footer-countrylist']");

        if($(window).width() <= 1024){
            if($headerLanguage.length){
                $headerLanguage.addClass("responsive");
                $footerGeoloc.before($headerLanguage);
            }
        }else{
            var $headerLink = $("#header-links");
            if($headerLink.length){
                $headerLanguage.removeClass("responsive");
                $headerLink.after($headerLanguage);
            }
        }

        // Masquer la barre de langue pour l'application mobile.
        if(false === isMobileApplication()){
            $headerLanguage.show();
        } else {
            $headerLanguage.hide();
        }
    }

    // Mise forme de la page : responsive + colones.
    // Note : Evite de dedoubler du code.
    $(window).trigger('resize');

    // Application de la classe mobile-app sur le body au chargement de la page
    var mobile_application = false;
    (function(a){
        mobile_application = /VE-PORTAL-APP/i.test(a);
    })(navigator.userAgent||navigator.vendor||window.opera);

    // Chargement de la css pour l'application mobile.
    if (true === mobile_application && !$('body').hasClass('mobile-app')) {
        $("body").addClass("mobile-app");
    }
});
