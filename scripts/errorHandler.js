var errorCount = 0;
window.onerror = function(message, url, linenumber) {
    if (errorCount >= 5) {
        // 5 erreurs maxi.
        return;
    }

    errorCount++;

    var parameters = {
        u: (url ? url : window.location.href),
        k: (typeof HeadGlobalJsVar_urlKey !== 'undefined' ? HeadGlobalJsVar_urlKey : ''),
        l: linenumber,
        t: new Date().getTime(),
        m: message
    };

    // On génère l'URL pour log.
    var qs = '';
    for (var key in parameters) {
        var value = parameters[key];
        qs += encodeURIComponent(key) + "=" + encodeURIComponent(value) + "&";
    }
    qs = qs.substring(0, qs.length - 1);

    var url = "/jsErrorHandler?" + qs;
    // Maxi 1950 caractères.
    url = url.substring(0, 1950);

    // Insertion d'un <img> dans le DOM pour appeler le script côté serveur.
    var sendLogFunction = function() {
        if (window.document.body !== null && typeof (window.document.body.appendChild) === 'function') {
            var img = document.createElement('img');
            img.src = url;

            /**
             * Le style ne peut être déclaré en tant que string : img.style = " ....".
             * La position ABSOLUTE et a GAUCHE permet de ne pas affiché d'image en bas de la page
             * même si celle ci est ajoutée au DOM : On cache les erreurs aux utilisateurs.
             */
            img.style.width = '1px';
            img.style.height = '1px';
            img.style.position = 'absolute';
            img.style.left = '-5000px';

            window.document.body.appendChild(img);
        } else {
            // Le DOM n'est pas prêt. On retente un peu plus tard.
            setTimeout(sendLogFunction, 100);
        }
    };

    // Un timeout de 0 signifie "au tick suivant" et permet de rendre le traitement asynchrone.
    // De cette façon, l'impact sur l'éxecution des autres scripts de la page est limité.
    setTimeout(sendLogFunction, 0);
};
