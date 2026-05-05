(function(window) {
    var CustomUserTracking = {};

    /**
     * La clé de l'URL courante.
     *
     * @returns string
     */
    CustomUserTracking.getUrlKey = function() {
        var urlKey = null;
        if ('string' === typeof HeadGlobalJsVar_urlKey) {
            urlKey = HeadGlobalJsVar_urlKey;
        }

        return urlKey;
    };

    /**
     * Retourne la valeur de l'IDV d'un visiteur.
     *
     * @returns integer
     */
    CustomUserTracking.getVisitorIdv = function() {
        var idv = this._getCookie('visitor');

        return idv;
    };

    /**
     * Retourne le statut professionel ou particulier du visiteur.
     *
     * @returns string
     */
    CustomUserTracking.getVisitorType = function() {
        var propart = this._getCookie('TypeVis');

        return propart;
    };

    /**
     * Retourne le label de l'univers courant.
     *
     * @returns string
     */
    CustomUserTracking.getUniverse = function() {
        var universeLabel = null;
        if ('object' === typeof customUserTrackingData && 'string' === typeof customUserTrackingData.universeLabel) {
            universeLabel = customUserTrackingData.universeLabel;
        }

        return universeLabel;
    };

    /**
     * Retourne le label de la catégorie courante.
     * @returns string
     */
    CustomUserTracking.getCategory = function() {
        var categoryLabel = null;
        if ('object' === typeof customUserTrackingData && 'string' === typeof customUserTrackingData.categoryLabel) {
            categoryLabel = customUserTrackingData.categoryLabel;
        }

        return categoryLabel;
    };

    /**
     * Retourne le status com de la société.
     *
     * @returns integer
     */
    CustomUserTracking.getCompanyStatutComSimplified = function() {
        var companyStatutComSimplified = null;
        if ('object' === typeof customUserTrackingData && 'string' === typeof customUserTrackingData.companyStatutComSimplified) {
            companyStatutComSimplified = customUserTrackingData.companyStatutComSimplified;
        }

        return companyStatutComSimplified;
    };

    /**
     * Retourne le status ivpn de la société.
     *
     * @returns string
     */
    CustomUserTracking.getCompanyStatutIvpn = function() {
        var companyIvpn = null;
        if ('object' === typeof customUserTrackingData && 'string' === typeof customUserTrackingData.companyIvpn) {
            companyIvpn = customUserTrackingData.companyIvpn;
        }

        return companyIvpn;
    };

    /**
     * Retourne le status de l'IDP texte du produit.
     *
     * @returns string original, rewritten, empty
     */
    CustomUserTracking.getProductTextStatut = function() {
        var productDescriptionType = null;
        if ('object' === typeof customUserTrackingData && 'string' === typeof customUserTrackingData.productDescriptionType) {
            productDescriptionType = customUserTrackingData.productDescriptionType;
        }

        return productDescriptionType;
    };

    /**
     * Déclenche l'envoie de la page vue auprès de GA Universal.
     *
     * @returns void
     */
    CustomUserTracking.sendPageView = function() {
        if ('function' === typeof ga) {
            ga('send', 'pageview', this._extractData());
        }
    };

    /**
     * Récupère les données à tracker.
     *
     * @returns Object
     */
    CustomUserTracking._extractData = function() {
        var datas = {
            'dimension1': this.getUrlKey(), // urlKey
            'dimension2': this.getVisitorIdv(), // visitorIdv
            'dimension3': this.getVisitorType(), // visitorType
            'dimension4': this.getUniverse(), // universe
            'dimension5': this.getCategory(), // categrory
            'dimension6': this.getCompanyStatutComSimplified(), // companystatutComSimplified
            'dimension7': this.getCompanyStatutIvpn(), // companyIvpn
            'dimension8': this.getProductTextStatut() // productTextStatus
        };

        var cleanedDatas = {};
        for (var key in datas) {
            if (datas.hasOwnProperty(key) && null !== datas[key]) {
                cleanedDatas[key] = datas[key];
            }
        }

        return datas;
    };

    /**
     * Retourne la valeur du cookie en fontion de l'environement (legacy, veng, java).
     *
     * @returns mixed
     */
    CustomUserTracking._getCookie = function(cookieName) {
        var cookieVal = null;
        if ('function' === typeof GetCookie) {
            cookieVal = GetCookie(cookieName);
        } else if ('function' === typeof getCookie) {
            cookieVal = getCookie(cookieName);
        }

        return cookieVal;
    };

    window.customUserTracking = window.customUserTracking || CustomUserTracking;
})(window);
