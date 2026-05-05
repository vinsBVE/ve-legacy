/*
 * Created on 21 juillet 2015
 * @author Johann Loreau
 */

// Ouverture des liens externes dans une nouvelle fenêtre.
// ajouter la class : class="external"
    $(document).on('click', 'a.external', function(e) {
        window.open($(this).attr('href'));
        // On stoppe la propagation de l'événement "clic" ainsi que le "bubbling" vers les éléments pères.
        e.stopImmediatePropagation();
        return false;
    });

    /**
     * Test and open link in another window
     * @param id
     */
    function open_link(id){
        var url = document.getElementById(id).value;
        if( url.indexOf("http://") == -1 && url.indexOf("https://") == -1){
                url = "http://" + url;
        }
        hostName = window.location.hostname;
        anonUrl = 'https://' + hostName + '/restricted/redirectTo.php?dest=' + encodeURIComponent(url);
        window.open(anonUrl, "Test_link_web", "").focus();
    }