/**
 * Sends a simple ajax request to the main ajax response script.
 *
 * @notice never use synchrone requests as it is buggy in most browsers.
 * @param string action
 * @param Object parameters
 * @param optional function callback
 * @param optional function errorFunction
 */
function get(action, parameters, callback, errorFunction) {
    document.cookie = "callerGet=" + get.caller;
    return $.ajax({
        url: '/restricted/BackOffice/ajax.php',
        type: parameters ? 'POST' : 'GET',
        data: setParameters(action, parameters),
        contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
        complete: function (response, s) {
            if (newViews = response.getResponseHeader('newViews')) {
                defaultParameters.views += ',' + newViews;
            }
            if (error = response.getResponseHeader('ERROR')) {
                if (!runCallBack(errorFunction, response)) {
                    if (frame = response.getResponseHeader('FRAME')) {
                        frameMessage();
                        frameHTML(frame, getResponseHTML(response), action);
                    } else {
                        frameMessage('error', getResponseHTML(response));
                    }
                }
            } else {
                if (notice = response.getResponseHeader('NOTICE')) {
                    frameMessage('info', getResponseHTML(response));
                }
                if (frame = response.getResponseHeader('FRAME')) {
                    frameHTML(frame, getResponseHTML(response), action);
                }
                if (xml = getXML(response)) {
                    if (debug = xml.find('debug').text()) {
                        $("#debugConsole").append(unescape(debug));
                    }
                    if (style = xml.find('css').text()) {
                        $("head").append('<style type"text/css">' + style + '</style>');
                    }
                    if (script = xml.find('js').text()) {
                        $("head").append('<script type"text/javascript">' + script + '</script>');
                    }
                    if (startEvals = xml.find('startEvals').text()) {
                        eval(startEvals);
                    }
                    runCallBack(callback, response);
                    if (endEvals = xml.find('endEvals').text()) {
                        eval(endEvals);
                    }
                } else {
                    runCallBack(callback, response);
                }
                $(".buttons").button();
            }
        }
    });
}

function runCallBack(method, response) {
    if (method) {
        method(response);
        method = null;
        return true;
    }
    return false;
}

function getResponseHTML(response) {
    if (xml = getXML(response)) {
        return unescape(xml.find('html').text());
    }
    return response.responseText;
}

function getXML(response) {
    var content = response.getResponseHeader('Content-Type');
    if (content && content.search("xml") >= 0) {
        return $(response.responseXML);
    }
    return false;
}

/**
 * setParameters() builds the array of parameters (POST)
 * will add the default parameters (company ID and password)
 * @param action
 * @param extendedParams (optional)
 */
function setParameters(action, extendedParams) {
    parameters = {ajax: action};
    for (var a in defaultParameters) {
        parameters[a] = defaultParameters[a];
    }
    if (extendedParams) {
        for (var a in extendedParams) {
            if (extendedParams[a] != undefined) {
                parameters[a] = extendedParams[a];
            }
        }
    }
    return parameters;
}

function centered_param(w, h) {
    var win_left = (screen) ? (screen.width - w) / 2 : 0;
    var win_top = (screen) ? ((screen.height - h) / 2 - 40) : 0;
    return " left=" + win_left + ",top=" + win_top + ",width=" + w + ", height=" + h + " ";
}

/**
 * toggleCheckBox() will toggle all the checkboxes inside the jquery array objects to checked
 * @param objects jquery selected object.
 * @param checked true/false
 */
function toggleCheckBox(objects, checked) {
    objects.each(function () {
        $(this).attr("checked", checked);
    });
}

/**
 * openInterface() will open an external interface (old interfaces)
 * @param url, php file in restricted only + parameters
 * @param width
 * @param height
 * @param SetDefaultParameters évite la surcharge de parametres get dans l'url si passé en parametre
 */
function openInterface(url, width, height, SetDefaultParameters) {
    if (url.search(/\?/) < 0) {
        url += '?popup=1';
    }
    // Vérifier si la surcharge de paramêtres doit être réalisée
    if (SetDefaultParameters == undefined) {
        for (var a in defaultParameters) {
            if (a != 'views') {
                url += '&' + a + '=' + defaultParameters[a];
            }
        }
    }
    url += '&l=' + defaultParameters.language;
    if (width > 0 && height > 0) {
        HeadGlobalJsVar_popup_window = vePopup.open(url, "popup_" + (new Date()).getTime(), "width=" + width + ", height=" + height + ", menubar=no, directories=no, location=no, scrollbars=yes, resizable=yes, " + centered_param(width, height));
    } else {
        HeadGlobalJsVar_popup_window = vePopup.open(url, "popup_" + (new Date()).getTime());
    }
    HeadGlobalJsVar_popup_window.focus();
    return HeadGlobalJsVar_popup_window;
}

/**
 * ifCanEditCompany() is an extra ajax request that does nothing but checking the right,
 * before opening a popup only!
 * will alert the user if he can't edit
 * @param callback, function exectued if the user can edit
 * @param errorFunction, function to be called if the user cannot Edit
 */
function ifCanEditCompany(callback, errorFunction, parameters) {
    load('Product-canEditCompany', parameters, callback, errorFunction);
}

function ifValidNewsletter(callback, errorFunction, parameters) {
    load('Product-validNewsletter', parameters, callback, errorFunction);
}

/**
 * popup() will open an external interface (old interfaces), only if we are allowed to
 * @param url, php file in restricted only + parameters
 * @param width
 * @param height
 */
function popup(url, width, height, parameters, SetDefaultParameters) {
    ifCanEditCompany(function () {
        openInterface(url, width, height, SetDefaultParameters);
    }, false, parameters);
}

/**
 * jQuery plugin to center anyobject on the screen
 */
jQuery.fn.center = function () {
    this.css("position", "absolute");
    this.css("top", ($(window).height() - this.outerHeight()) / 2 + $(window).scrollTop() + "px");
    this.css("left", ($(window).width() - this.outerWidth()) / 2 + $(window).scrollLeft() + "px");
    return this;
};

function isAdmin(externalUser) {
    return isUser('ON', externalUser);
}

function isOutSourcer(externalUser) {
    return isUser('STAG', externalUser);
}

function isCommercial(externalUser) {
    return isUser('COMMERCIAL', externalUser);
}

function isClient(externalUser) {
    return isUser('CLIENT', externalUser);
}

function isUser(right, externalUser) {
    if (externalUser) {
        return (externalUser.toUpperCase() == right);
    }
    return (defaultParameters.droit == right);
}

/**
 * removeByElement() remove element from an array
 * @param arrayName
 * @param arrayElement
 * @return
 */
function removeByElement(arrayName, arrayElement) {
    for (var i = 0; i < arrayName.length; i++) {
        if (arrayName[i] == arrayElement) {
            arrayName.splice(i, 1);
        }
    }
}

function create_xmlhttp() {
    var xmlhttp;
    try {
        xmlhttp = new XMLHttpRequest();
    } catch (e) {
        try {
            xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
        } catch (e) {
            try {
                xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
            } catch (e) {
                xmlhttp = false;
            }
        }
    }
    return xmlhttp;
}

var x; // Position en x du curseur
var y; // position en y du curseur

/**
 * Permet d'effectuer des traitement avant de cacher l'objet div
 */
function cacherAideFicheSociete() {
    stopDetailAide("ladivhelp");
}

/**
 * Permet de cacher l'objet div qui sert à afficher l'aide qui suit le curseur
 */
function stopDetailAide(ladiv) {
    if (document.getElementById(ladiv) == null) {
        return;
    }
    document.getElementById(ladiv).style.display = "none";
}

function storeDisplay(id) {
    document.getElementById("ladivhelp").innerHTML = document.getElementById(id).innerHTML;
    adjustDisplay("ladivhelp");
}

function adjustDisplay(ladiv) {
    var d = document.getElementById(ladiv);
    if (d != undefined) {
        d.style.left = x - 50 + "px";
        d.style.top = y + 25 + "px";
        d.style.display = "";
    }

}

/**
 * Fonction permettant de récuppérer la position du curseur de la souris
 * quelque soit le navigateur et de lmettre les coordonnées dans les variables
 * globales x et y
 * associé à l'évènement onmousemove de la souris
 */
function get_position(e) {
    var DocRef;
    //Cas firefox (entre autres)
    if (e && e.target) {
        x = e.pageX;
        y = e.pageY;
    } else {
        if (document.documentElement && document.documentElement.clientWidth) {
            DocRef = document.documentElement;
        } else {
            DocRef = document.body;
        }
        x = event.clientX + DocRef.scrollLeft - 2;
        y = event.clientY + DocRef.scrollTop - 2;
    }
}

/**
 * Permet d'afficher l'objet div qui sert à afficher l'aide qui suit le curseur
 */
function afficheDetailAideFicheSociete(ladiv) {
    var d = document.getElementById(ladiv);
    d.style.left = x - 200 + "px";
    d.style.top = y + 25 + "px";
    d.style.display = "";
}
