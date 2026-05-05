/*
 * VE.Application
 * Initialiser la page myspace
 * Created on : Fev 28, 2014, 15:12:30 PM
 * Author     : Eric Sanchez
 */

(function(window) {
    'use strict';
    // Ajout de la methode trim en js pour les navigateurs qui ne l'implementent pas
    if (!String.prototype.trim) {
        String.prototype.trim = function() {
            return this.replace(/^\s+|\s+$/g, '');
        };
    }

    // Ajout de la Object.create pour créer des objets javascript de manière "propre"
    if (typeof Object.create !== 'function') {
        (function() {
            var F = function() {
            };
            Object.create = function(o) {
                if (arguments.length > 1) {
                    throw Error('Second argument not supported');
                }
                if (o === null) {
                    throw Error('Cannot set a null [[Prototype]]');
                }
                if (typeof o !== 'object') {
                    throw TypeError('Argument must be an object');
                }
                F.prototype = o;
                return new F();
            };
        })();
    }

    // Ajout de la function bind dans le prototype de l'object Function js
    if (!Function.prototype.bind) {
        Function.prototype.bind = function(oThis) {
            if (typeof this !== "function") {
                // closest thing possible to the ECMAScript 5 internal IsCallable function
                throw new TypeError("Function.prototype.bind - what is trying to be bound is not callable");
            }

            var aArgs = Array.prototype.slice.call(arguments, 1),
                    fToBind = this,
                    fNOP = (function() {
                    }),
                    fBound = function() {
                        return fToBind.apply(this instanceof fNOP && oThis ? this : oThis, aArgs.concat(Array.prototype.slice.call(arguments)));
                    };

            fNOP.prototype = this.prototype;
            fBound.prototype = new fNOP();

            return fBound;
        };
    }

    // Polyfill startsWith() chrome<41
    if (!String.prototype.startsWith) {
        String.prototype.startsWith = function (searchString, position) {
            position = position || 0;
            return this.substr(position, searchString.length) === searchString;
        };
    }

    // Héritage "vanilla"
    Function.prototype.inheritsFrom = function(mother) {
        this.prototype  = Object.create(mother.prototype);
        this.prototype.constructor = mother;
    };

    /**
     * @namespace Creation du namespace ve.
     */
    ve = window.ve || {};

    /**
     * @namespace Collection d'events.
     */
    ve.events = {
        'RENDER': 'render'
    };

    /**
     * @namespace Collection de methodes utiles.
     */
    ve.utils = {};

    /**
     * @namespace Collection d'objets utiles.
     */
    ve.objects = {};

    /**
     * Liste de méthodes utiles
     *
     * @param   {function} value|object
     *
     * @return  {boolean}
     */
    ve.utils.isUndefined = function(value) {
        return typeof value === 'undefined';
    };
    ve.utils.isDefined = function(value) {
        return typeof value !== 'undefined';
    };
    ve.utils.isObject = function(value) {
        return value !== null && typeof value === 'object';
    };
    ve.utils.isString = function(value) {
        return typeof value === 'string';
    };
    ve.utils.isNumber = function(value) {
        return typeof value === 'number';
    };
    ve.utils.isDate = function(value) {
        return Object.prototype.toString.call(value) === '[object Date]';
    };
    ve.utils.isArray = function(value) {
        return Object.prototype.toString.call(value) === '[object Array]';
    };
    ve.utils.isFunction = function(value) {
        return typeof value === 'function';
    };
    ve.utils.isRegExp = function(value) {
        return Object.prototype.toString.call(value) === '[object RegExp]';
    };
    ve.utils.isFile = function(obj) {
        return Object.prototype.toString.call(obj) === '[object File]';
    };
    ve.utils.isBoolean = function(value) {
        return typeof value === 'boolean';
    };

    // Ajout de la method trim en js pour les navigateurs qui ne l'implementent pas
    if (!String.prototype.trim) {
        String.prototype.trim = function() {
            return this.replace(/^\s+|\s+$/g, '');
        };
    }

    ve.objects.callback = function(instance, method, parameters) {
        return {
            'instance': instance,
            'method': method,
            'parameters': parameters
        };
    };

    ve.utils.executeCallback = function(callback) {
        if ("undefined" === typeof callback || "undefined" === typeof callback.instance || "undefined" === typeof callback.method) {
            throw new TypeError("callback et ses attributs instance/method doivent etre definis");
        }
        if ("undefined" === typeof callback.parameters) {
            callback.method.call(callback.instance);
        } else {
            var parameters = (!ve.utils.isArray(callback.parameters)) ? [callback.parameters] : callback.parameters;
            callback.method.apply(callback.instance, parameters);
        }
    };

    ve.trigger = function(element, eventName, eventParams) {

        var event; // The custom event that will be created
        if (document.createEvent) {
            event = document.createEvent("HTMLEvents");
            event.initEvent(eventName, true, true);
        } else {
            event = document.createEventObject();
            event.eventType = eventName;
        }
        event.eventName = eventName;
        if (eventParams) {
            $.extend(event, eventParams);
        }

        if (document.createEvent) {
            element.dispatchEvent(event);
        } else {
            element.fireEvent("on" + event.eventType, event);
        }
    };

    // REGEX pour récuperer les arguments d'une function
    var FUNCTION_ARGS = /^function\s*[^\(]*\(\s*([^\)]*)\)/m;
    var FUNCTION_ARG_SPLIT = /,/;
    var FUNCTION_ARG = /^\s*(_?)(\S+?)\1\s*$/;
    var FUNCTION_NAME = /^([^\(]+)*$/mg;
    var STRIP_COMMENTS = /((\/\/.*$)|(\/\*[\s\S]*?\*\/))/mg;
    var FUNCTION_VALUES = /\(([^\(\)]+)\)/m;
    var FUNCTION_VALUES_QUOTES = /'|"/mg;
    var LINK = new RegExp("/https?:\/\/(www\.)?[-a-zA-Z0-9@:%._\+~#=]{2,256}\.[a-z]{2,6}\b([-a-zA-Z0-9@:%_\+.~#?&//=]*)/mg");

    /**
     * Permet de récupérer les paramètres d'une function
     *
     * @param   {function} fn               function à traiter
     *
     * @return  {array}                     Tableau de paramètres
     */
    ve.utils.arguments = function(fn) {
        var $inject;
        if (!($inject = fn.$inject)) {
            $inject = [];

            // On supprime les commentaires
            var fnText = (!LINK.test(fn.toString())) ? fn.toString().replace(STRIP_COMMENTS, '') : fn.toString();

            // On extraits les arguments
            var argDecl = fnText.match(FUNCTION_ARGS);

            // Si on a plusieurs arguments
            if (0 < argDecl[1].split(FUNCTION_ARG_SPLIT).length) {
                $.each(argDecl[1].split(FUNCTION_ARG_SPLIT), function(index, arg) {
                    arg.replace(FUNCTION_ARG, function(all, underscore, name) {
                        $inject.push(name);
                    });
                });
            } else {
                $inject.push(argDecl[1]);
            }
            fn.$inject = $inject;
        }

        return fn.$inject;
    };

    /**
     * Permet de récupérer les valeurs d'une function appelée
     *
     * @param   {function} fn               function à traiter
     *
     * @return  {array}                     Tableau de valeurs
     */
    ve.utils.values = function(fn) {
        var $inject = [];

        var valuesText = fn.toString();

        // On extraits les valeurs
        var valuesDecl = valuesText.match(FUNCTION_VALUES);
        if (null === valuesDecl) {
            return [];
        }
        if (0 < valuesDecl[1].split(FUNCTION_ARG_SPLIT).length) {
            $.each(valuesDecl[1].split(FUNCTION_ARG_SPLIT), function(index, val) {
                var result = ve.utils.forceType(val.replace(FUNCTION_VALUES_QUOTES, ""));
                $inject.push(result);
            });
        } else {
            $inject.push(valuesDecl[1]);
        }
        return $inject;
    };

    /**
     * Permet de faire un "cast" d'une valeur récupérée en type string
     *
     * @param   {string} value              Value que l'on tente de caster
     *
     * @return  {mixed}                     Value caster
     */
    ve.utils.forceType = function(value) {
        try {
            // Si on arrive à faire un JSON.parse c'est que l'on arrrive à caster la value en un type "connu"
            return JSON.parse(value);
        } catch (error) {
            // Si on n'arrive pas à caster la value on return en type string
            return String(value);
        }
    };

    /**
     * Permet de détecter Webkit (chrome || safari)
     *
     * return {Boolean}
     */
    ve.utils.isWebkit = function() {
        return (/chrome|safari/.test(navigator.userAgent.toLowerCase()));
    };

    /**
     * Permet de détecter safari (safari)
     *
     * return {Boolean}
     */
    ve.utils.isSafari = function() {
        if (navigator.userAgent.indexOf('Safari') != -1 && navigator.userAgent.indexOf('Chrome') == -1)  {
            return true;
        }
        return false;
    };

    /**
     * Permet de savoir si on est sur IOS9 & sur Safari
     *
     * return {Boolean}
     */
    ve.utils.isIOS9UIWebView = function() {
        return (/(iPhone|iPad|iPod).* OS 9_\d/.test(navigator.userAgent)) && (/^((?!chrome|android).)*safari/i.test(navigator.userAgent));
    };

    /**
     * Permet de savoir si on est sur dans un contexte de langue étendue.
     *
     * return {Boolean}
     */
    ve.utils.localize = function () {
        var e = /^\/(fr|es|it|de|ja|pt)\//.exec(window.location.pathname);
        return e ?
                window.location.origin + '/' + e[1] :
                window.location.origin;
    };

    /**
     * Permet de renvoyer le code langue tel qu'il est exploité par les API google.
     *
     * @returns {String}
     */
    ve.utils.getGoogleLangCode = function () {
        var isNL = /^\/(fr|es|it|de|ja|pt)\//.exec(window.location.pathname);
        if (isNL) {
            if (isNL[1] === 'pt') {
                return 'pt-BR';
            } else {
                return isNL[1];
            }
        } else if (window.ve.language === 'zh') {
            return 'zh-CN';
        }
        return window.ve.language;
    };

    /**
     * Permet de transformer des variables dans des urls ou des templates
     * @param  {string} text            Le texte d'origine
     * @param  {object} translationJson L'objet de correspondance de clés valeurs de remplacement
     * @param  {string} delimiter       Le delimiter pour la recherche des paramètres : par défaut , ce sont des accolades ouvrantes et fermantes
     * @return {object}                 Le texte avec les remplacements effectués, et un flag d'erreur
     */
    ve.utils.translateParams = function(text, translationJson, delimiter) {

        var myRegexp = /\{([a-zA-Z0-9]*)\}/g;

        if (delimiter) {
            var delimiterRegex = /([\.\\\+\*\?\[\^\]\$\(\)\{\}\=\!\<\>\|\:\-]+)/g;
            delimiter = delimiter.replace(delimiterRegex, "\\$1");
            myRegexp = new RegExp(delimiter + "([a-zA-Z0-9]*)" + delimiter , "g");
        }
        var error = false;
        var match;
        var cleanText=text;
        // On itère sur les parmaètres trouvés dans l'url
        while ((match = myRegexp.exec(text)) !== null) {
            var param = match[0];
            var m = match[1];
            // Si on trouve un produit de même nom dans les données produits, on remplace le paramètre par sa valeur
            if ('undefined' !== typeof translationJson[m]) {
                cleanText = cleanText.replace(param, translationJson[m]);
            } else {
                error = true;
            }
        }
        return { result : cleanText, error : error};

    }


   /**
   * Permet d'extraire l'url de base.
   * @return l'url de base
   */
   ve.utils.LOCALES_PATTERN = /^\/(ru|ja|zh|pt|fr|es|it|de)\//;
   ve.utils.localize = function() {
       var resultLocaleRegex = ve.utils.LOCALES_PATTERN.exec(window.location.pathname);
       return resultLocaleRegex ?
               window.location.protocol + '//' + window.location.host + '/' + resultLocaleRegex[1] :
               window.location.protocol + '//' + window.location.host;
   }


})(window);
