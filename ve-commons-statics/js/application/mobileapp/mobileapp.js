/**
 *  Object destiné à l'appel de fonctions via l'application mobile.
 *  Il offre une interface aux differentes injection que l'on fait depuis
 *  l'application pour agire sur le site web.
 *
 * @type Object
 */
$(document).ready(function() {
    if (true === isMobileApplication()) {
        mobileApplication = {
            /* Fonction simulant le click sur le bouton mySpace pour ouverture des popins:
             * "login" et "mon compte".
             */
            myspaceButtonClick: function() {
                // On évite d'avoir deux popipn (cas du clic a l'ouverture de l'onglet).
                $('.myspace-signin-popin.qtip:visible').qtip('hide');

                // Simulation du click sur "mon compte"
                $('.myspace-btn').click();

                // Remonté de la vue vers le haut de la page.
                $('html').animate({scrollTop: 0}, {duration: 1000});
            },
            /**
             * Cette fonction permet de récuperer les liens de sortie vers les sites clients.
             * L'application mobile fait un filtre sur les liens du site portail (sur le même domaine)
             * pour afficher le loader de la page. Cela permet d'éviter des loader sur des chargement des
             * scripts 'cedexis' par exemple. Les liens vers les sites des clients sont donc bloqués.
             *
             * En récuperant les points de sortie possible depuis les sites portails vers les sites des clients
             * l'application peut vérifier que c'est un site client et faire une redirection.
             *
             * @returns {array} un tableau d'url vers lesquels on peut rediriger.
             */
            getDataClickThrough: function() {

                var result = [];
                if ("undefined" !== typeof GlobalJsVar_dataClickThrough) {
                    $.each(GlobalJsVar_dataClickThrough, function() {
                        if (result.indexOf(this.link) === -1) {
                            result.push(this.link);
                        }
                    });
                }
              return JSON.stringify(result);
            },
            considerUrl: function(url) {
                var result = true;
                var urls = ["http://tpc.googlesyndication.com/safeframe/1-0-0/html/container.html",
                            "https://pagead2.googlesyndication.com/pagead/osd.js",
                            "https://www.googletagservices.com/tag/js/gpt.js",
                            "http://www.googletagmanager.com/gtm.js?id=GTM-NF52",
                            "http://www.googleadservices.com/pagead/conversion_async.js"];

                var patterns = ["googletagmanager", "googletagservices", "googleadservices"];

                // Si une url est déjà référencée on sort
                if (-1 !== urls.indexOf(url)) {
                    result = false;
                } else {
                    for (var i = 0; i < patterns.length; i++) {
                        var pattern = patterns[i];
                        if (-1 !== url.search(pattern)) {
                            result = false;
                        }
                    }
                }
                return JSON.stringify(result);
            }
        };
    }
});
