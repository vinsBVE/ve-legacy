/**
 * Fonction générique pour envoyer les données à GA.
 *
 * @param category string Categorie de la page.
 * @param action   string Action du visiteur.
 * @param label    string Titre de l'action.
 * @param value    string Valeur.
 *
 * @return void
 */
function trackEvent(category, action, label, value) {
    try {
        // Valeur par defaut de value.
        isValueExist = typeof value !== 'undefined' ? true : false;
        if (isValueExist) {
            valueGaq = parseInt(value);
            if (false == isNaN(valueGaq)) {
                // Appel à l'api google analytics classique.
                _gaq.push(['_trackEvent', category, action, label, valueGaq]);
            }
            // Appel à l'api google analytics universal.
            ga('send', 'event', category, action, label, value);
        } else {
            // Appel à l'api google analytics classique.
            _gaq.push(['_trackEvent', category, action, label]);
            // Appel à l'api google analytics universal.
            ga('send', 'event', category, action, label);
        }
        
    } catch (exc) {
        // On logue l'exception dans la console si elle est implémentée dans le navigateur (chrome, firefox).
        if ('undefined' != typeof(console)) {
            console.error(exc);
        }
    }
}
