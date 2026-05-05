
	/**
	 * function for the view button of ModifIDP and LoupeIDPLien
	 */
	function visualiser (lg_demande){
		// On traite l'enregistrement si lg_demande n'est pas false.
		if (lg_demande !== false){
			lang = lg_demande;
			id = 'ElementProduct['+ext+']['+lang+']['+idprod+'][IDPTexte'+lang+']';
			longueurIDP[lang] = document.getElementById(id).value.length;
			monIDP[lang] = document.getElementById(id).value;
			document.forms.viewIDP.currentIDP.value = monIDP[lang];
			document.forms.viewIDP.lgDem.value = lang;
			window.open("","newwin","resizable=yes,"+centered_param(940,400));
			document.forms.viewIDP.submit();
		}
	}