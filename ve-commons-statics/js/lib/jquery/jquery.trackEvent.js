/**
 * Librairie de gestion des trackEvent de GA.
 *
 * Dépendances: - jquery (testé avec la version 1.7).
 *              - Script GA de tracking (AbstractFrontHtmlController::postDispatch).
 *
 * @author Nicolas Surian <nicolas.surian@virtual-expo.com>
 */

/**
 * Fonction générique pour envoyer les données à GA.
 *
 * @param category       string Categorie de la page.
 * @param action         string Action du visiteur.
 * @param label          string Titre de l'action.
 * @param value          string Valeur.
 * @param nonInteraction Boolean Si true, empêche le comptage comme bounced.
 *
 * @return void
 */
function trackEvent(category, action, label, value, nonInteraction) {
    // Fonction proxy vers le gestionnaire de tracking.
    window.ve.tracker.trackGAEvent(category, action, label, value, nonInteraction);
}

(function($) {

    /**
     * Plugin pour envoyer les données à GA sur un évènement d'un élément.
     *
     * @param category  string Categorie de la page.
     * @param action    string Action du visiteur.
     * @param label     string Titre de l'action.
     * @param eventType string Evènement à écouter (valeurs autorisées: click, dblclick, change, load).
     *
     * @return void
     *
     * @throw Exception En cas de type d'évènement non autorisé.
     */
    $.fn.trackEvent = function(category, action, label, eventType, value) {
        if ('string' != typeof(eventType)) {
            throw 'Event type "' + eventType + '" must be a string.';
        }

        var expectedEventType = ['click', 'dblclick', 'change', 'load'];

        if (-1 == expectedEventType.indexOf(eventType)) {
            throw 'Event type "' + eventType + '" not allowed.';
        }

        return this.each(function(e) {
            $(this).bind(eventType, function(e) {
                trackEvent(category, action, label, value);
                return e;
            })
        });
    };
})(jQuery);
