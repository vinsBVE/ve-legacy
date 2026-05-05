/**
* Renvoi sur la page de recherche après traitment
* des mots clefs qui ont été saisis dans le formulaire
*/
function UrlRecherche( item , genre, nomsociete) {
	var typeRecherche = '';

	var kw = item.kw.value;
	var motRecherche = kw;
	kw = traitement(kw);
	var motNettoye = kw;
	item.kw.value = kw;

	while( kw.indexOf( ' ' ) >= 0 ) {
		kw = kw.replace(' ','-');
	}

	document.getElementById('form_goto_page_direct').target = '_self';
	switch( genre ) {
		case 'exposant':
			url = HeadGlobalJsVar_searchBaseUrlProduit+'/soc/tab/'+kw+'.html#seExh';
			typeRecherche = 'Exhibitor';
			break;
		case 'produit' :
			url=HeadGlobalJsVar_searchBaseUrlProduit;
			if(kw.length > 0){
				url += '/tab/'+kw+'.html#seProd';
			}
			typeRecherche = 'Prod';
			break;
		case 'pdf' :
			url=HeadGlobalJsVar_searchBaseUrlPdf;
			if(kw.length > 0){
				url += '/pdf/tab/'+kw+'.html#sePDF';
			}
			typeRecherche = 'Pdf';
			break;
		case 'pdf_soc':
			url=HeadGlobalJsVar_searchBaseUrlPdf;
			//if(kw.length > 0){   CAT20081119 #2929
			url += '/pdf/incatsoc/'+nomsociete+'/'+kw+'-'+item.s.value+'.html#sePDF';
			//}
			typeRecherche = 'Pdf';
			break;
		case 'video':
			url= HeadGlobalJsVar_searchBaseUrlProduit;
			if(kw.length > 0){
				url += '/video/tab/'+kw+'.html#seVdo';
			}
			else{
				//si le kw recherché est vide, on redirige en www ( CAT20080925 ticket #2765 )
				url = HeadGlobalJsVar_searchBaseUrlProduit+'/video/index.html#seVdo';
			}
			typeRecherche = 'Prod';
			break;
	}

	if(kw.length > 0){
		RecupereSaisieMoteur(motRecherche,typeRecherche,motNettoye);
	}
	goto_page_direct(url.split('/'));
}

/**
*Enregistrement du mot recherché dans la table SaisieMoteur
*/
function RecupereSaisieMoteur(motRecherche,typeRecherche,motNettoye){
	xmlhttp_div = xmlhttp_gen();
	var data = 'motRecherche='+motRecherche+'&typeRecherche='+typeRecherche+'&motNettoye='+motNettoye;
	url_ajax = '/scripts/RecupereSaisieMoteur.php?'+data;
	xmlhttp_div.open('GET',url_ajax,false);
	xmlhttp_div.send(null);
	if (xmlhttp_div.readyState==4) {
		res = xmlhttp_div.responseText;
	}
}


/**
* Traitement d'un mot clef. Remplacement de caractères
* et suppressions des mot creux (articles) en fonction
* de la langue.
*/
function traitement (mot) {

	if (HeadGlobalJsVar_l == 'De') {
		mot = mot.replace(/ä/g,'ae');
		mot = mot.replace(/ü/g,'ue');
		mot = mot.replace(/ö/g,'oe');
		mot = mot.replace(/Ä/g,'AE');
		mot = mot.replace(/Ü/g,'UE');
		mot = mot.replace(/Ö/g,'OE');
		mot = mot.replace(/ß/g,'ss');
	}

	for(i=0; i< HeadGlobalJsVar_CharNo.length; i++) {
		while(mot.indexOf(HeadGlobalJsVar_CharNo.charAt(i)) >= 0 ) {
			mot = mot.replace(HeadGlobalJsVar_CharNo.charAt(i), HeadGlobalJsVar_CharOk.charAt(i));
		}
	}

	//mot = mot.replace(/-/g,'');

	mot = ' '+mot;
	var tmp = '';
	var j = -1;
	var quoteRegExp = new RegExp ('\'');
	var alphaNumRegExp = new RegExp ('([a-zA-Z0-9 ]+)');
	for (i=0; i<mot.length; i++) {
		if (mot.charAt(i).match(quoteRegExp)) {
			if (tmp.charAt(j) != ' ') {
				tmp+= ' ';
				j++;
			}
		} else {
			if (mot.charAt(i).match(alphaNumRegExp) ) {
				if (mot.charAt(i) == ' ') {
					if (tmp.charAt(j) != ' ') {
						tmp+= mot.charAt(i);
						j++;
					}
				} else {
					tmp+= mot.charAt(i);
					j++;
				}
			} else {
				tmp+= ' ';
				j++;
			}
		}
	}

	tmp=tmp+' ';
	for( i=0; i< HeadGlobalJsVar_article.length; i++) {
		while( tmp.indexOf( HeadGlobalJsVar_article[i] ) >= 0 ) {
			tmp = tmp.replace( HeadGlobalJsVar_article[i] , ' ' );
		}
	}

	if( tmp.charAt(0) == ' ' ) {
		tmp = tmp.substr(1, tmp.length);
	}
	while( tmp.charAt(tmp.length-1) == ' ' ) {
		tmp = tmp.substr(0, (tmp.length-1));
	}

	return tmp;
}
