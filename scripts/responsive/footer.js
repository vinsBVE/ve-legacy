/**
 * Fonction positionant les bouton media sociaux a cheval entre le main et le footer.
 * Cela SEUELEMENT sur une navigation depuis un support mobile.
 */
function replaceSocialButtons() {
    /* Condition de non application de la fonction */
    if ($('#header-social').find('a').length === 0) {
        return false;
    }

    /* Création d'un conteneur DIV. */
    var social_footer = $('<div>').attr('id', 'footer-social');

    /* Parcours des boutons media sociaux présents dans le header. */

    $('#header-social').find('a').each( function () {
        /* recuperation du lien */
        var social_link = $('<a>');

        /* Dans le cas où le lien n'est pas crypté */
        if ( $(this).attr('href') && typeof( $(this).attr('href') ) !== 'undefined' ){
            social_link.attr('href', $(this).attr('href') ) ;
        }
        /* Dans le cas où le lien est crypté  */
        else if ( $(this).attr('rel') && typeof( $(this).attr('rel') ) !== 'undefined' ){
            social_link.attr('rel', $(this).attr('rel') );
        }

        /* recuperation de l'icone. */
        var social_icon = $(this).find('span').attr('class');

        /* attachement au footer-social. */
        social_footer.append(
            /* recréation du lien. */
            social_link.append(
                    /* rattachement de l'icone. */
                    $('<span>').addClass(social_icon)
                    )
            );
    });

    /* suppression des bouton du header : doublons. */
    $('#header-social').detach();

    /* Attachement de la div #footer-social en bas du #main : prepend. */
    $('#footer').prepend(social_footer);

}

$(document).ready(function() {
    /* Dans le cas d'un support mobile. */
    if (isMobileDevice()) {
        replaceSocialButtons();
    }

    var ajaxRequest = new AjaxRequest();
    var cookieBannerWidget = new CookieBannerWidget(ajaxRequest);
    cookieBannerWidget.construct();
});
