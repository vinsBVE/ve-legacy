/**
 * Scripts chargés pour le tracking des visites.
 *
 * @author cedric.barbero
 */
var GlobalJsVar_dataStatsTracked = {};

$(document).ready(function() {
    if (typeof GlobalJsVar_dataStatsGlobal === 'undefined') {
        // Si GlobalJsVar_dataStatsGlobal n'est pas définie, on est sur une page
        // de redirection.
        return;
    }

    // Lancement du track event pour récupérer l'id de la page vue.
    sendAjaxVisitTracking(GlobalJsVar_dataStatsGlobal, true);

    // Ecouteur sur la classe 'video-thumbnail'.
    $(document).on('click', '.video-product-thumbnail', function() {
        var dataElementObject = $(this).data('statcodata');

        // Envoi du tracking.
        trackVisitFromDataElement(dataElementObject);
    });

    // Ecouteur sur le click de la classe 'viewer-video'.
    $(document).on('click', '.viewer-video', function() {
        var videoThumbnailElement = $(this);
        var arrIdElement = videoThumbnailElement.children('img').attr('id').split('_');
        var arrVideoStatsId = arrIdElement[1].split('-');

        function sendAjaxClickViewerVideo() {
            // On parse la chaine json pour remplacer les valeurs souhaitées si nécessaire.
            GlobalJsVar_dataStatsVideo = updateStatcoDatasObject(GlobalJsVar_dataStatsVideo, arrVideoStatsId[0], arrVideoStatsId[1]);

            if (null != HeadGlobalJsVar_viewedPageId) {
                sendAjaxVisitTracking(GlobalJsVar_dataStatsVideo, false);
            }
        }

        if (true == HeadGlobalJsVar_statcoReady) {
            sendAjaxClickViewerVideo();
        } else {
            $('#eventStatco').bind(HeadGlobalJsVar_statcoReadyEvent, sendAjaxClickViewerVideo);
        }
    });

    // Ecouteur sur la classe 'video-thumbnail'.
    $(document).on('click', '.video-thumbnail', function() {
        var videoThumbnailElement = $(this).children('img').first();
        var arrIdElement = videoThumbnailElement.attr('id').split('_');
        var arrVideoStatsId = arrIdElement[1].split('-');

        // On parse la chaine json pour remplacer les valeurs souhaitées si nécessaire.
        GlobalJsVar_dataStatsVideo = updateStatcoDatasObject(GlobalJsVar_dataStatsVideo, arrVideoStatsId[0], arrVideoStatsId[1]);

        function sendAjaxClickVideo() {
            if (null != HeadGlobalJsVar_viewedPageId) {
                sendAjaxVisitTracking(GlobalJsVar_dataStatsVideo, false);
            }
        }

        if (true == HeadGlobalJsVar_statcoReady) {
            sendAjaxClickVideo();
        } else {
            $('#eventStatco').bind(HeadGlobalJsVar_statcoReadyEvent, sendAjaxClickVideo);
        }
    });

    // Ecouteur sur le click de la classe 'video-corporate'.
    $('.video-corporate').click(function() {
        function sendAjaxCorporateVideo() {
            if (null != HeadGlobalJsVar_viewedPageId) {
                sendAjaxVisitTracking(GlobalJsVar_dataStatsVideoCorporate, false);
            }
        }

        if (true == HeadGlobalJsVar_statcoReady) {
            sendAjaxCorporateVideo();
        } else {
            $('#eventStatco').bind(HeadGlobalJsVar_statcoReadyEvent, sendAjaxCorporateVideo);
        }
    });
});


/**
 * Envoi un tracking à partir d'un élément. => FOJAVA
 *
 * @param {object} dataToSend
 * @param {boolean} startTracking
 */
function sendAjaxVisitTracking(dataToSend, startTracking) {

    var dataToSendCleaned = _removeElementsDoNotTracked(dataToSend);

    var params = 'data=' + dataToSendCleaned;

    // Permet de se premunir des erreur.
    startTracking = startTracking || false;

    if (false == startTracking) {
        params += '&viewedPageId=' + HeadGlobalJsVar_viewedPageId;
    }

    $.ajax({
        url: '@localeUrl@/visit-tracking.json',
        type: 'POST',
        data: params,
        dataType: 'json',
        success: function(data) {
            if (true == startTracking) {
                HeadGlobalJsVar_viewedPageId = data.params.viewedPageId;
                HeadGlobalJsVar_statcoReady = true;
                $('#eventStatco').trigger(HeadGlobalJsVar_statcoReadyEvent);
            }
        }
    });
}

/**
 * Supprimme les es éléments à ne pas envoyer au tracking.
 *
 * @param {string} dataToSend Les éléments à envoyer au tracking
 *
 * @returns {string} Les éléments à envoyer au tracking
 */
function _removeElementsDoNotTracked(dataToSend) {
    var dataToSendObject = JSON.parse(dataToSend);
    var elementIndexToDelete = [];

    for (var index in dataToSendObject.elementList) {
        var elementType = dataToSendObject.elementList[index].elementType;
        var elementId = dataToSendObject.elementList[index].elementId;

        if (1 === elementType && GlobalJsVar_dataStatsTracked.hasOwnProperty(elementType) && -1 !== GlobalJsVar_dataStatsTracked[elementType].indexOf(elementId)) {
            elementIndexToDelete.push(index);
        } else {
            // Si le type d'élément n'existe pas dans la liste des objets trackés, on le créé.
            if (false === GlobalJsVar_dataStatsTracked.hasOwnProperty(elementType)) {
                GlobalJsVar_dataStatsTracked[elementType] = [];
            }

            // Si l'élément n'existe pas dans la liste des objets trackés, on l'ajoute.
            if (-1 === GlobalJsVar_dataStatsTracked[elementType].indexOf(elementId)) {
                GlobalJsVar_dataStatsTracked[elementType].push(elementId);
            }
        }
    }

    elementIndexToDelete.reverse();
    elementIndexToDelete.forEach(function(elementIndex) {
        dataToSendObject.elementList.splice(elementIndex, 1);
    });

    return JSON.stringify(dataToSendObject);
}

function addToQueueOrSendRequest(dataToSend, startTracking) {
    if (true == HeadGlobalJsVar_statcoReady) {
        sendAjaxVisitTracking(dataToSend, false);
    } else {
        $('#eventStatco').bind(HeadGlobalJsVar_statcoReadyEvent, sendAjaxCorporateVideo);
    }
}

/**
 * Envoi un tracking à partir d'un élément. => FOJAVA
 *
 * @param {object} dataElementObject Element à mettre dans l'élementList  de l'objet global des stats co.
 */
function trackVisitFromDataElement(dataElementObject) {
    var dataElementListObject = new Array();
    dataElementListObject.push(dataElementObject);

    trackVisitFromDataElementList(dataElementListObject);
}

/**
 * Envoi un tracking à partir d'un tableau d'éléments. => FOJAVA
 *
 * @param {Array} dataElementListObject Tableau d'element à mettre dans l'élementList  de l'objet global des stats co.
 */
function trackVisitFromDataElementList(dataElementListObject) {
    if (dataElementListObject.length > 0) {
        // On parse la chaine json pour remplacer les valeurs souhaitée.
        var statsCoObject = $.parseJSON(GlobalJsVar_dataStatsGlobal);
        statsCoObject.elementList = dataElementListObject;
        statcoDatasJsonString = JSON.stringify(statsCoObject);

        // Envoi du tracking.
        sendAjaxVisitTracking(statcoDatasJsonString, false);
    }
}

function isFirstTrackingDone() {
    return HeadGlobalJsVar_statcoReady === true;
}

function getPageTypeId() {
    return JSON.parse(GlobalJsVar_dataStatsGlobal).pageTypeId;
}

function getViewedPageId() {
    return HeadGlobalJsVar_viewedPageId;
}

/**
 * Change les données dynamiques de l'objet global des stats co.
 *
 * @param {string} jsonString String Chaine JSON représentant l'objet des statco.
 * @param {string} elementId  String ID de l'élément courant.
 * @param {string} companyId  String ID de la société.
 *
 * @return {string}
 */
function updateStatcoDatasObject(jsonString, elementId, companyId) {
    // On parse la chaine json pour remplacer les valeurs souhaitée.
    var statsCoObject = $.parseJSON(jsonString);

    // Si les valeurs de l'objets global sont différents de l'objet courant.
    if (elementId !== statsCoObject.elementList[0].elementId || companyId !== statsCoObject.elementList[0].companyId) {
        statsCoObject.elementList[0].elementId = parseInt(elementId);
        statsCoObject.elementList[0].companyId = parseInt(companyId);
        jsonString = JSON.stringify(statsCoObject);
    }

    return jsonString;
}
