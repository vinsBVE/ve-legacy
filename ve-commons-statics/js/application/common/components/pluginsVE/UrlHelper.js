(function(window) {
    'use strict';

	/**
     * @namespace Collection de methodes utiles pour les urls.
     */
    window.UrlUtils = window.UrlUtils || {};

    window.UrlUtils.transformParamUrl = function(url, params) {
    	 // On stocke l'url qui va être paramétrée
        var cleanUrl = url;
        // Regexp pour récupérer les paramètres sous forme {param}
        var myRegexp = /\{([a-zA-Z0-9]*)\}/g;
        var match;
        var error = false;
        // On itère sur les parmaètres trouvés dans l'url
        while ((match = myRegexp.exec(url)) !== null) {
            var param = match[0];
            var m = match[1];
            // Si on trouve un produit de même nom dans les données produits, on remplace le paramètre par sa valeur
            if ('undefined' !== typeof params[m]) {
                cleanUrl = cleanUrl.replace(param, params[m]);
            } else {
                error = true;
            }
        }
        return cleanUrl;
    }

})(window);
