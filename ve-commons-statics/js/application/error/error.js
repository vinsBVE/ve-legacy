/**
 * Gestion de la page d'erreur.
 *
 * Dépendances: - - jquery (testé avec la version 1.7)
 */
$(document).ready(function() {
    $("#accordion").accordion();

    $('.code-file').each(function() {
        errorid = $(this).attr('errorid');
        document.getElementById(errorid).scrollIntoView(true);
    });

    $('.open-link').click(function() {

        errorid = $(this).parents('.code-block:first').children('.code-file').attr('errorid');
        selector = '#' + errorid;
        document.getElementById(errorid).scrollIntoView(true);

        libeleLink = $(this).html() == 'open' ? 'close' : 'open';
        if (libeleLink == 'open') {
            $(this).parents('.code-block:first').children('.code-file').attr('class', 'code-file');
        } else {
            $(this).parents('.code-block:first').children('.code-file').addClass('open');
        }
        $(this).html(libeleLink);
    });
});
