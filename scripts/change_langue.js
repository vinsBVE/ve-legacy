/**
 * Lors du changement de langues, sérialize les cookies du domaine
 * au format json et les envoi dans l'url. Le script json.js doit
 * être disponible.
 */
function changeLangue(domaine,lv,suffixe) {
	
	var allCookies = document.cookie.split('; ');
	var my_cookies = new Object();
	var i=0;
	var cookieNameRe = new RegExp('^([^=]*)=(.*)$');
	var cookieInfo, cookieName, cookieValue, url;
	
	// On récupère tous les cookies existants pour le domaine
	// et on les colle dans un objet qu'on sérialise et
	// qu'on encode pour pouvoir le passer en paramètre GET
	// dans l'url
	for (i=0; i<allCookies.length; i++) {
		cookieInfo = allCookies[i].match(cookieNameRe);
		cookieName = cookieInfo[1];
		cookieValue = cookieInfo[2];
		eval('my_cookies.'+cookieName+'=\''+cookieValue+'\';');
	}
	jsonEscapedCookies = escape(toJsonString(my_cookies));
	
	// url pour le changement de la langue.
	url = domaine+"?my_cookies=+"+jsonEscapedCookies+"&lv="+lv;
	if(suffixe) {
		url += "&suffix="+escape(suffixe);
	}
	
	// On redirige vers la nouvelle url
	top.document.location.href = url;
}
