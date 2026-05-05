$(document).ready(function() {
    // Récuperation du viewedPageTypeId.
    window.ve.getViewedPageTypeId = function() {
        return HeadGlobalJsVar_viewedPageTypeId;
    };

    // Récuperation du viewedPageId.
    window.ve.getViewedPageId = function() {
        return HeadGlobalJsVar_viewedPageId;
    };

    // Tracking mongodb du click sur un catalogue.
    window.ve.trackClick = function(element) {
        dataTracking = JSON.parse(element.attr('data-tracking'));
        var dispatcher = ve.application.dispatcher;
        var trackClickCatalog = setInterval(function(){
            var trackingEvents = ve.application.injector.getValue('trackingEvents');
            var mongoTrackingUrl = ve.application.injector.getValue('mongoTrackingUrl');
            if(null !== trackingEvents) {
                clearInterval(trackClickCatalog);
            }

            dispatcher.dispatch(trackingEvents.TRACK_CLICK_MONGO_DB, {
                "url": mongoTrackingUrl.clickNatural,
                "pageTypeId": window.ve.getViewedPageTypeId(),
                "placementId":dataTracking.placementId,
                "displayMode": dataTracking.displayMode,
                "elementTypeId": dataTracking.elementTypeId,
                "elementId": dataTracking.elementId,
                "companyId": dataTracking.companyId
            });
        }, 100);
    };

    // Tracking des élements passés en parametre. Sans argument: track tous les elements visibles de la page.
    window.ve.trackViewElements  = function (elements) {
        var dataTracking = {};
        dataTracking['pageTypeId'] = window.ve.getViewedPageTypeId();
        dataTracking['elementList'] = [];

        // Si elements non definis on track tous les élements visibles de la page.
        if ('undefined' !== typeof elements) {
            $.each($(elements), function(k,v){
                dataTracking.elementList.push(JSON.parse($(this).attr('data-tracking')));
            });
        } else {
            $.each($('.catalog-element'), function(k,v){
                if($(this).is(':visible')) {
                    dataTracking.elementList.push(JSON.parse($(this).attr('data-tracking')));
                }
            });
        }
        dataTracking = JSON.stringify(dataTracking);

        // Recuperation du contenu de la balise productInfo et envoi du tracking.
        var trackViewCatalog = setInterval(function() {
            var mongoTrackingUrl = ve.application.injector.getValue('mongoTrackingUrl');
            var dispatcher = ve.application.dispatcher;
            var trackingEvents = ve.application.injector.getValue('trackingEvents');
            if(null !== trackingEvents) {
                clearInterval(trackViewCatalog);
            }

            // push element natural view
            if ("undefined" !== typeof dataTracking && dataTracking.length > 0) {
                dispatcher.dispatch(trackingEvents.TRACK_VIEW_MONGO_DB, {
                    "url": mongoTrackingUrl.list,
                    "data" : dataTracking
                });
            }
        },500);
    };

});