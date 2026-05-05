ve.application.trackingModule.bootstrap('trackingModuleBootstrap', [], function() {
	// Création de l'objet de configuration pour la gestion globale de la barre flottante.
    var config = {
    	view: {
    		4: { // pour les produits, en vue, on track à chaque fois
	    		trackOnce: false
    		}
    	},
    	click: {
    		4: { // pour les produits, sur clic, on track à chaque fois
	    		trackOnce: false
    		}
    	},
        // "resend" => tente de renvoyer le tracking
    	actionOnError: "",
        // si on tente de renvoyer le tracking, définit l'intervalle des essais en ms
    	resendTrackingInterval: 500
    };
    ve.application.injector.setValue("trackingConfig", config);

    var rootUrl = "/tracking/rest/external/v1/front/";

    ve.application.injector.setValue('mongoTrackingUrl', {
        list: rootUrl + "natural/view/tracking/list/{viewedPageId}",
        listPushed: rootUrl + "pushed/view/tracking/list/{viewedPageId}",
        viewPushed: rootUrl + "pushed/view/tracking/{viewedPageId}/{pageTypeId}/{tokenId}/{placementId}/{elementTypeId}/{elementId}/{displayMode}/{companyId}",
        viewNatural: rootUrl + "natural/view/tracking/{viewedPageId}/{pageTypeId}/{placementId}/{elementTypeId}/{elementId}/{displayMode}/{companyId}",
        viewNaturalWithoutCompany: rootUrl + "natural/view/tracking/{viewedPageId}/{pageTypeId}/{placementId}/{elementTypeId}/{elementId}/{displayMode}",
        clickPushed: rootUrl + "pushed/click/tracking/{viewedPageId}/{pageTypeId}/{tokenId}/{placementId}/{elementTypeId}/{elementId}/{displayMode}/{companyId}",
        clickNatural: rootUrl + "natural/click/tracking/{viewedPageId}/{pageTypeId}/{placementId}/{elementTypeId}/{elementId}/{displayMode}/{companyId}",
        clickNaturalWithoutCompany: rootUrl + "natural/click/tracking/{viewedPageId}/{pageTypeId}/{placementId}/{elementTypeId}/{elementId}/{displayMode}"

    });

    /**
    * Liste des évènements écoutés par le module de tracking MongoDb
    * Liste des types d'éléments trackés
    */
    var trackingEvents = {
        TRACK_VIEW_MONGO_DB: "trackViewMongoDb",
        TRACK_CLICK_MONGO_DB: "trackClickMongoDb",
        SEND_AJAX_MONGO_DB: "sendAjaxTracking",
        TRACKING_MONGO_DB_SUCCESS: "trackingMongoSuccess",
        TRACKING_MONGO_DB_ERROR: "trackingMongoError",
        ELEMENT_TYPE: {
            logo: 1,
            product: 4,
            pdf: 5,
            project: 8,
            trends: 9,
            emag: 10
        },
        DISPLAY_MODE: {
            DEFAULT: "default",
            THUMBNAILS: "thumbnail",
            HOVER: "hover",
            DETAIL: "detail"
        }
    };

    ve.application.injector.setValue("trackingEvents", trackingEvents);
});
