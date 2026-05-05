/**
 * Plugin de gestion des requêtes ajax.
 *
 * Dépendances: - jquery (testé avec la version 1.7)
 *              - functions.common.js (Utilisation de indexOf sur un tableau sous IE).
 *
 * @author Nicolas Surian <nicolas.surian@virtual-expo.com>
 */
(function($){

    /**
     * Lance la requête ajax.
     *
     * @param url            string Url de la requête à exécuter.
     * @param requestOptions object Options supplémentaires (paramètres, callback, type de requête...).
     *                              Les options possibles sont:
     *                                  dataType           string   Définit le type des données de retour (défaut: "json", valeurs possibles: "json", "html", "xml", "jsonp").
     *                                  requestParams      object   Paramètres à envoyer à la requête.
     *                                  successCallback    function Fonction callback de retour de la requête en cas de réussite.
     *                                  errorCallback      function Fonction callback invoquée en cas d'erreur de la requête.
     *                                  beforeSendCallback function Fonction callback invoquée avant la requête
     *                                  completeCallback   function Fonction callback invoquée après le success de la requête.
     *                                  requestType        string   Définit le type de la requête (défaut : "post", valeurs possibles: "get", "post").
     *                                  crossDomain        boolean  Définit l'option de cross domain (défaut: false).
     *                                  asynchronousMode   boolean  Définit le mode asynchrone (défaut: true).
     *
     * @return void
     */
    $.ajaxRequestManager = function(url, requestOptions) {
        $(document).ajaxRequestManager(url, requestOptions);
    }

    /**
     * Execute une requête AJAX sur un élément DOM spécifique.
     *
     * @param url            string Url de la requête à exécuter.
     * @param requestOptions object Options supplémentaires (paramètres, callback, type de requête...).
     *                              Les options possibles sont:
     *                                  dataType           string   Définit le type des données de retour (défaut: "json", valeurs possibles: "json", "html", "xml", "jsonp").
     *                                  requestParams      object   Paramètres à envoyer à la requête.
     *                                  successCallback    function Fonction callback de retour de la requête en cas de réussite.
     *                                  errorCallback      function Fonction callback invoquée en cas d'erreur de la requête.
     *                                  beforeSendCallback function Fonction callback invoquée avant la requête
     *                                  completeCallback   function Fonction callback invoquée après le success de la requête.
     *                                  requestType        string   Définit le type de la requête (défaut : "post", valeurs possibles: "get", "post").
     *                                  crossDomain        boolean  Définit l'option de cross domain (défaut: false).
     *                                  asynchronousMode   boolean  Définit le mode asynchrone (défaut: true).
     *
     * @return void
     */
    $.fn.ajaxRequestManager = function(url, requestOptions) {
        // Si l'url n'est pas renseignée, on ne lance pas la requête.
        if ('string' != typeof(url)) {
            return;
        }

        /**
         * Met en ligne des paramètres.
         *
         * @param parameters object Parametres à mettre en ligne.
         *
         * @return string
         */
        var linearize = function(parameters) {
            var type = typeof(parameters);

            if( type != 'object') {
                return '';
            }

            var linearizedParameters = [];

            for (var property in parameters) {
                    linearizedParameters.push(property + '=' + parameters[property]);
            }

            return linearizedParameters.join('&');
        }

        if ('object' != typeof(requestOptions)) {
            requestOptions = {};
        }

        // Déclaration des méthodes de callback par défaut.
        var callback = function(){};
        var onError = function(){};
        var beforeSend = function(){};
        var onComplete = function(){};

        // Préparation des paramètres à envoyer.
        var linearizedParameters = linearize(requestOptions.requestParams);

        // Définition des paramètes par défaut.
        if ('boolean' != typeof(requestOptions.synchronousMode)) {
            requestOptions.asynchronousMode = true;
        }

        if ('boolean' != typeof(requestOptions.crossDomain)) {
            requestOptions.crossDomain = true;
        }

        var requestTypeExpected = ['get', 'post'];
        if (-1 == requestTypeExpected.indexOf(requestOptions.requestType)) {
            requestOptions.requestType = 'post';
        }

        var dataTypeExpected = ['xml', 'html', 'json', 'jsonp'];
        if (-1 == dataTypeExpected.indexOf(requestOptions.dataType)) {
            requestOptions.dataType = 'json';
        }

        if ('function' == typeof(requestOptions.successCallback)) {
            callback = requestOptions.successCallback;
        }

        if ('function' == typeof(requestOptions.errorCallback)) {
            onError = requestOptions.errorCallback;
        }

        if ('function' == typeof(requestOptions.beforeSendCallback)) {
            beforeSend = requestOptions.beforeSendCallback;
        }

        if ('function' == typeof(requestOptions.completeCallback)) {
            onComplete = requestOptions.completeCallback;
        }

        this.each(function() {

            // Lancement de la requête pour IE 8 ou 9 si on est en cross-domain et que le type de données n'est pas du "jsonp".
            // Requête cross-domaine ne fonctionne pas sous ie7 car l'objet "XDomainRequest" n'est pas implémenté.
            if ('jsonp' != requestOptions.dataType && true == requestOptions.crossDomain && ('XDomainRequest' in window && window.XDomainRequest !== null)) {
                // Préparation de la requête ajax pour IE.
                var xdr = new XDomainRequest();

                // Fonction au lancement de la requête.
                xdr.onload = function(){
                    var datas = xdr.responseText;

                    if ('json' == requestOptions.dataType) {
                        datas = jQuery.parseJSON(datas);
                    }

                    if ('xml' == requestOptions.dataType) {
                        datas = jQuery.parseXML(datas);
                    }

                    callback(datas);
                    onComplete();
                }

                // Fonction invoquée en cas de succès.
                xdr.onprogress = function() {
                    beforeSend();
                }

                // Fonction invoquée en cas d'erreur.
                xdr.onerror = function() {
                    xdr.abort();
                    onError();
                };

                // Fonction invoquée en cas de timeout.
                xdr.ontimeout = function() {
                    xdr.abort();
                };

                // Exécution de la requête.
                xdr.open(requestOptions.requestType, url + '?' + linearizedParameters);
                xdr.send();
            } else {
                // Lancement de la requête pour les autres navigateurs.
                var options = {
                    url : url,
                    data : linearizedParameters,
                    type : requestOptions.requestType,
                    dataType : requestOptions.dataType,
                    async : requestOptions.asynchronousMode,
                    success : function(datas){
                        callback(datas);
                    },
                    error : function(){
                        onError();
                    },
                    beforeSend : function() {
                        beforeSend();
                    },
                    complete : function(){
                        onComplete();
                    }
                }

                if ('jsonp' == requestOptions.dataType) {
                    options.xhrFields = {
                        withCredentials: true
                    }
                }

                $.ajax(options);
            }
        });
    };
})(jQuery);