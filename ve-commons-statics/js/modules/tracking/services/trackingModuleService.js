
ve.application.trackingModule.service("trackingModuleService", ["dispatcher", "trackingModuleModel", "trackingEvents"],
    function(dispatcher, trackingModuleModel, trackingEvents) {

        var self = this;

        /**
         * Envoi ajax du tracking
         * @param {object} params : l'élément pushé contenant à minima l'url
         */
        this.sendAjaxMongoDb = function (params) {
            var elt = params.elt;
            var trackingType = params.trackingType;
            var url = elt.url;
            var dataToSend = elt.data;
            // On définit le status de l'élément à -1, ce qui signifie : en cours de tracking (permet de ne pas relancer l'ajax)
            elt.status = -1;
            // Cas d'une liste d'elements
            // Lorsqu'on crée un nouvel Element (cf trackingModuleModel), si on n'a pas de données liste à tracker, le sous-objet data est "undefined"
            if("undefined" !== typeof dataToSend) {
                self.adaptor.ajax({
                    "type": "POST",
                    "url": url,
                    "data" : dataToSend,
                }).then(function() {
                    // On met à jour l'état de l'élément pour ne plus le retracker
                    trackingModuleModel.addTrackedElt(trackingType, elt, false);
                    dispatcher.dispatch(trackingEvents.TRACKING_MONGO_DB_SUCCESS, {"elt": elt});
                }, function(errorObject) {
                    trackingModuleModel.addTrackedElt(trackingType, elt, true);
                    trackingModuleModel.checkRemainingQueue(trackingType);
                    dispatcher.dispatch(trackingEvents.TRACKING_MONGO_DB_ERROR, {
                        'name': errorObject.name,
                        'jqXHR': errorObject.jqXHR,
                        'textStatus': errorObject.textStatus,
                        'errorThrown': errorObject.errorThrown,
                        'redirectUrl': elt.redirectUrl
                    });
                });
            } else {
                // Element unique.
                self.adaptor.ajax({
                    "type": "POST",
                    "url": url,
                    "data": null
                }).then(function() {
                    trackingModuleModel.addTrackedElt(trackingType, elt, false);
                    trackingModuleModel.redirectIfValidUrl(elt.redirectUrl);
                }, function(errorObject) {
                    trackingModuleModel.addTrackedElt(trackingType, elt, true);
                    trackingModuleModel.checkRemainingQueue(trackingType);
                    trackingModuleModel.redirectIfValidUrl(elt.redirectUrl);
                });
            }
        };

        /**
         * Envoi du tracking MongoDb
         *
         * @param {object} params : les paramètres pour l'envoi du tracking
         */
        this.trackMongoDb = function(type, params) {
            trackingModuleModel.trackMongoDb(type, params);
        };

    }, ve.ADAPTOR.REST);
