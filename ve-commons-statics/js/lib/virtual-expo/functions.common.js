/**
 * Fichier de fonctions et tips JS.
 *
 * Dépendances:
 *
 * @author Nicolas Surian <nicolas.surian@virtual-expo.com>
 */

// Hack pour utiliser la méthode indexOf sur les tableau JS avec IE.
if (!Array.indexOf) {
    Array.prototype.indexOf = function(obj) {
        for (var i = 0; i < this.length; i++) {
            if (this[i] == obj) {
                return i;
            }
        }
        return -1;
    };
}

/**
 * Retourne un hashCode (Java) d'une chaîne.
 *
 * @param {String} string
 * @returns {String}
 */
function hashCode(string) {
    var hash = 0;
    if (string.length === 0)
        return hash;
    for (var i = 0; i < string.length; i++) {
        var car = string.charCodeAt(i);
        hash = ((hash << 5) - hash) + car;
        // Convert to 32bit integer.
        hash = (hash & hash);
    }

    return hash;
}
