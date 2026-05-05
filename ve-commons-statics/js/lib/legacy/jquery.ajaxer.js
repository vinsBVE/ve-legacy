/**
 * Plugin use to execute AJAX request.
 *
 * Dépendance: - jquery (testé avec la version 1.7)
 */

(function($) {

    /**
     * Execute an AJAX request
     * @param String url
     * @param Array params [optionnal]
     * @param function customCallback [optionnal]
     */
    $.ajaxer = function(url, params, customCallback, asynchronousMode) {
        $(document).ajaxer(url, params, customCallback, asynchronousMode);
    };

    /**
     * Execute an AJAX request on a specific DOM element
     * @param String   url                Url de la requête à exécuter.
     * @param Array    params             Paramètres de la requêtes [optionnal].
     * @param Function customCallback     Fonction de callback lancée en cas de succès de la réponse ajax [optionnal].
     * @param Boolean  asynchronousMode   Active le mode asynchrone ou non [optionnal].
     * @param Function beforeSendCallback Fonction de callback lancée avant l'exécution de la requête [optionnal].
     * @param Function completeCallback   Fonction de callback lancée après l'exécution de la requête [optionnal].
     */
    $.fn.ajaxer = function(url, params, customCallback, asynchronousMode, beforeSendCallback, completeCallback) {
        var _this = $(this);
        //Init
        url = url ? url : false;
        params = params ? params : {};
        asynchronousMode = (asynchronousMode == undefined) ? true : asynchronousMode;
        params = linearize(params);
        _this.customCallback = customCallback ? customCallback : function() {
        };
        // #2643 patch : set ajax to 'get' when comes from Google Translate
        var mainUrl = location.href;
        var typeAjax = 'post';
        if (mainUrl.match(/translate.google/)) {
            typeAjax = 'get';
        }

        var callback = function(xmlData) {
            //Get xml tags contents
            var data = $(xmlData).find('data').text();
            var jsTag = $(xmlData).find('js');
            var headVars = jsTag.find('headVars').text();
            var headVarsRow = jsTag.find('headVarsRow').text();
            var startEvals = jsTag.find('startEvals').text();
            var endEvals = jsTag.find('endEvals').text();
            //Execute registered JavaScript code and user callback
            executeAsJavascript(headVars);
            executeAsJavascript(headVarsRow);
            executeAsJavascript(startEvals);
            _this.customCallback(data);
            executeAsJavascript(endEvals);
        };

        var error = function() {
            //@todo
            //console.log('error');
        };

        var startLoader = function() {
            //@todo
            //console.log('startLoader');
        };

        var stopLoader = function() {
            //@todo
            //console.log('stopLoader');
        };

        if ('function' === typeof beforeSendCallback) {
            startLoader = beforeSendCallback;
        }

        if ('function' === typeof completeCallback) {
            stopLoader = completeCallback;
        }

        return this.each(function() {
            if ((url != false) && (url.length > 0)) {
                //Define AJAX options
                var options = {
                    url: url,
                    data: params,
                    type: typeAjax,
                    dataType: 'xml',
                    async: asynchronousMode,
                    success: function(data, textStatus) {
                        callback(data);
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        error();
                    },
                    beforeSend: function(XMLHttpRequest) {
                        startLoader();
                    },
                    complete: function(XMLHttpRequest, textStatus) {
                        stopLoader();
                    }
                };
                //Execute AJAX request
                $.ajax(options);
            }
        });
    };

    /**
     * Linearize an array/object
     * @param Mixed value
     * @param String name [optionnal]
     * @return String
     */
    var linearize = function(value, name) {
        var linearizedValue;
        var type = typeof (value);
        if ((type == 'string' || type == 'number' || type == 'boolean' || type == 'undefined') && name) {
            linearizedValue = name + '=' + encodeURIComponent(value);
        }
        else {
            linearizedValue = [];
            for (var index in value) {
                if (!name) {
                    linearizedValue.push(linearize(value[index], encodeURIComponent(index)));
                }
                else {
                    linearizedValue.push(linearize(value[index], name + '[' + encodeURIComponent(index) + ']'));
                }
            }
            linearizedValue = linearizedValue.join('&');
        }
        return linearizedValue;
    };

    /**
     * @param String jsCode
     * @return void
     */
    var executeAsJavascript = function(jsCode) {
        if (jsCode && jsCode.length > 0) {
            try {
                eval(jsCode);
            }
            catch (err) {
                //@todo
                //console.log('eval failed : '+jsCode);
                //window.alert('EVAL FAILED\nName: '+err.name+'\nMsg: '+err.message+'\n'+jsCode);
            }
        }
    };

})(jQuery);
