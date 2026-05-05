/**
 * Gestion de tracking.
 */
var Tracker = function() {
    var that = this;

    /**
     * Indique si la lib GA est en cours de chargement.
     * @type Boolean
     */
    var isGaLibLoading = false;

    /**
     * File d'attente des évènements (utilisée lorsque la lib GA n'est pas encore chargée).
     * @type Array
     */
    var eventsQueue = [];

    /**
     * Tracke un évènement pour Google Analytics.
     *
     * @param category       string  Categorie de la page.
     * @param action         string  Action du visiteur.
     * @param label          string  Titre de l'action.
     * @param value          string  Valeur.
     * @param nonInteraction Boolean Si true, empêche le comptage comme bounced.
     *
     * @returns {void}
     */
    that.trackGAEvent = function(category, action, label, value, nonInteraction) {
        var eventData = {
            'hitType': 'event',
            'eventCategory': category,
            'eventAction': action
        };

        launchTrackGAEvent(eventData, label, value, nonInteraction);

        // Vérification de l'existence d'un second tracker
        if ('undefined' !== typeof ga) {
            // Tant que la methode getByName n'est pas accessible.
            idInterval = setInterval(function() {
                if('undefined' !== typeof ga.getByName){
                    clearInterval(idInterval);
                    var customtracker = ga.getByName('customTracker');
                    if (customtracker !== undefined) {
                        // Il faut effectuer le tracking sur un autre tracker également.
                        var eventDataCustom = {
                            'hitType': 'event',
                            'eventCategory': category,
                            'eventAction': action,
                            'name': 'customTracker'
                        };
                        launchTrackGAEvent(eventDataCustom, label, value, nonInteraction);
                    }
                }
            },500);
        }
    };

    /**
     * Lance le tracking ou met dans la file d'attente.
     */
    var launchTrackGAEvent = function(eventData, label, value, nonInteraction) {
        if ('undefined' !== typeof label) {
            eventData.eventLabel = label;
        }

        if ('undefined' !== typeof value) {
            eventData.eventValue = value;
        }

        if ('undefined' !== typeof nonInteraction) {
            eventData.nonInteraction = (nonInteraction ? 1 : 0);
        }

        if ('undefined' === typeof window.ga) {
            // On place l'évènement en file d'attente.
            eventsQueue.push(eventData);

            // La lib GA n'est pas encore chargée.
            if (false === isGaLibLoading) {
                isGaLibLoading = true;
                loadGALib(function() {
                    // Ici la lib est dispo, on vide la file d'attente.
                    drainGAEventQueue();
                });
            }

        } else {
            // La lib GA est disponible.
            doTrackGAEvent(eventData);
        }
    };

    /**
     * Charge les libs GA, et appelle le callback lorsque elles sont disponibles.
     *
     * @param callback callback
     */
    var loadGALib = function(callback) {
        // Actuellement, la lib est chargée via GoogleTagsManager.
        // On attend donc simplement qu'elle soit disponible, on vérifiant toutes les 200ms.
        if ('undefined' !== typeof window._gaq && 'undefined' !== typeof window.ga) {
            isGaLibLoading = false;
            callback();
        } else {
            setTimeout(function() {
                loadGALib(callback);
            }, 200);
        }
    };

    /**
     * Vide la queue d'évènements.
     */
    var drainGAEventQueue = function() {
        while (eventsQueue.length > 0) {
            var eventData = eventsQueue.shift();
            doTrackGAEvent(eventData);
        }
    };

    /**
     * Effectue le tracking GA.
     * @param {Object} eventData Les paramètres à passer à la lib.
     */
    var doTrackGAEvent = function(eventData) {
        var value;
        // Tracking conventionnel (ga.js).
        if ('undefined' !== typeof eventData.eventValue && false === isNaN(parseInt(eventData.eventValue))) {
            value = parseInt(value);
        }

        // On effectue le tracking dans un tick séparé, pour ne pas arrêter l'exécution du tick courant
        // en cas d'erreur de la lib ga.
        setTimeout(function() {
            // Tracking ga.js
            if ("undefined" !== typeof _gaq) {
                if (eventData.name !== null) {
                    // Si "b" est le nom du tracker supplémentaire, le push doit être fait sur "b._trackEvent"
                    _gaq.push([eventData.name + '._trackEvent', eventData.eventCategory, eventData.eventAction, eventData.eventLabel,
                        value, eventData.nonInteraction]);
                } else {
                    _gaq.push(['_trackEvent', eventData.eventCategory, eventData.eventAction, eventData.eventLabel,
                        value, eventData.nonInteraction]);
                }
            }
            // Tracking analytics.js.
            if (undefined !== eventData.name) {
                ga(eventData.name + '.send', eventData);
            } else {
                ga('send', eventData);
            }
        }, 0);
    };
};
