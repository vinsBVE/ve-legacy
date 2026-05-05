/**
 * Fonctions de gestion des cookie.
 *
 * Dépendance: - jquery (testé avec la version 1.7)
 *
 * @author Nicolas Surian <nicolas.surian@virtual-expo.com>
 */

/**
 * Sauvegarde le cookie sur la machine client.
 *
 * @param cookieName    string  Nom du cookie.
 * @param cookieValue   string  Valeur du cookie.
 * @param cookieExpires string  Date d'expiration du cookie.
 * @param cookiePath    string  Chemin du cookie.
 * @param cookieDomain  string  Domaine du cookie.
 * @param cookieSecure  boolean Définit si le cookie n'est accessible qu'au protocole https.
 *
 * @return void
 */
function saveCookie(cookieName, cookieValue, cookieExpires, cookiePath, cookieDomain, cookieSecure)
{
    /**
     * Définition des paramètres optionnels.
     *
     * @var String
     */
    var optionalParameters = '';

    if ('object' === (typeof cookieExpires)) {
        optionalParameters += '; expires=' + cookieExpires.toGMTString();
    }

    if ('string' === (typeof cookiePath)) {
        optionalParameters += '; path=' + cookiePath;
    }

    if ('string' === (typeof cookieDomain)) {
        optionalParameters += '; domain=' + cookieDomain;
    }

    if (true === cookieSecure) {
        optionalParameters += '; secure';
    }

    // On set le cookie.
    document.cookie = cookieName + '=' + escape(cookieValue) + optionalParameters;
}

/**
 * Retourne la valeur d'un cookie.
 *
 * @return string
 */
function getCookie(name)
{
    var strSearchName = name + '=';
    var intSearchNameLength = strSearchName.length;
    var intCookieLength = document.cookie.length;
    var i = 0;

    while (i < intCookieLength) {
        var offset = i + intSearchNameLength;

        if (document.cookie.substring(i, offset) == strSearchName) {
            var strCookieValue = document.cookie.indexOf(';', offset);

            if (strCookieValue == -1) {
                strCookieValue = document.cookie.length;
            }

            return unescape(document.cookie.substring(offset, strCookieValue));
        }

        i = document.cookie.indexOf(' ', i) + 1;

        if (i == 0)
            break;
    }
    return null;
}
