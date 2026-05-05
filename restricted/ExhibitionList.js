function majSalonParticipation(idSalon, cocheParticipation) {

	var s = document.getElementById('s').value;
	var w = document.getElementById('w').value;

	var myLine = document.getElementById('lineSalon_' + idSalon);

	// On recupere les dernieres donnees stockees dans le hidden
	var oldHidden = document.getElementById('hiddenSalon_' + idSalon);
	var tmp = oldHidden.value.split('§§');
	var oldParticipeAuSalon = tmp[0];
	var oldHall = tmp[1];
	var oldStand = tmp[2];
	var oldData = oldParticipeAuSalon + '§§' + oldHall + '§§' + oldStand;

	// On recupere les nouvelles données
	var myHall = document.getElementById('hallSalon_' + idSalon);
	var myStand = document.getElementById('standSalon_' + idSalon);
	var myCheckBox = document.getElementById('checkSalon_' + idSalon);

	var participeAuSalon = '';
	if (cocheParticipation) {
		participeAuSalon = ((myCheckBox.checked == true) ? 'on' : 'off');
	} else {
		participeAuSalon = ((myCheckBox.checked == true) ? 'off' : 'on');
	}

	var myNewData = participeAuSalon + '§§' + myHall.value + '§§'
			+ myStand.value;
	if (myNewData == oldData)
		return true;

	// Modification de la couleur de la ligne
	myLine.className = ((participeAuSalon == 'on') ? 'line celActiv'
			: 'line passif');

	var action = '';
	if (oldParticipeAuSalon == 'on') {
		if (participeAuSalon == 'off') {
			action = 'delete';
		} else {
			action = 'update';
		}
	} else {
		if (participeAuSalon == 'on') {
			action = 'insert';
		} else {
			return true;
		}
	}

	// Preparation de l'appel AJAX
	if (window.XMLHttpRequest) // FIREFOX
		xhr_object = new XMLHttpRequest();
	else if (window.ActiveXObject) // IE
		xhr_object = new ActiveXObject("Microsoft.XMLHTTP");
	else
		return (false);

	xhr_object.onreadystatechange = function() {
		if (xhr_object.readyState == 4) {
			if (xhr_object.status == 200 && xhr_object.responseText == '1') {

				// On met a jour les valeurs contenues dans l input hidden
				document.getElementById('hiddenSalon_' + idSalon).value = myNewData;
			} else {
				// alert( 'APPEL AJAX ERREUR');
			}
		}
	};

	xhr_object.open("POST", 'ExhibitionList_Ajax.php?action=' + action
			+ '&amp;salon=' + idSalon + "&s=" + s + '&w=' + w + "&h="
			+ myHall.value + '&st=' + myStand.value, true);
	xhr_object.send(null);
}

function reloadAndShowStand(urlStand) {
	showWaitSearch();
	document.forms.reloadAndShowStand.submit();
	// win= window.open(urlStand,'stand');
}

function ajouteParticipationSalon(s, w, d) {
	var w = window.open('/r/ExhibitionListAdd.php?s=' + s + '&w=' + w + '&droit=' + d,
			'popupAjout_' + s, 'resizable=yes, ' + centered_param(800, 650));
	w.focus();
}

// action du moteur de recherche dans la pop-up ExhibitionListAdd.php de
// recherche / ajout de salon par les annonceurs
function valideListeParticipationSalon(s, w, d) {
	window.opener.document.location = '/r/ExhibitionList.php?s=' + s + '&w=' + w + "&droit=" + d + '&makeCache=cacheOnly';
	window.close();
}

// validation du formulaie d'ajout de salon (ExhibitionListAdd.php)
function ajouteSalon(s, w, d) {
	// récupération du mot recherché
	var nomSalon = document.getElementById('nomSalon').value;
	var lienWebSalon = document.getElementById('lienWebSalon').value;
	var paysSalon = document.getElementById('paysSalon').value;
	var villeSalon = document.getElementById('villeSalon').value;
	var debutSalon = document.getElementById('debutSalon').value;
	var finSalon = document.getElementById('finSalon').value;

	// vérification des données
	var problemes = new Array();
	var nomValide = new RegExp(/[^ ]{3,}/);
	var http = new RegExp(/https?:\/\/.*/);
	var url = new RegExp(/https?:\/\/.+/);
	var chiffre = new RegExp(/[0-9]+/);

	if (!lienWebSalon.match(http)) {
		document.getElementById('lienWebSalon').value = 'http://' + document
				.getElementById('lienWebSalon').value;
	}
	if (!nomSalon.match(nomValide)) {
		problemes.push('nomSalon');
	} else {
		document.getElementById('nomSalon').style.backgroundColor = "#FFFFFF";

	}
	if (!lienWebSalon.match(url)) {
		problemes.push('lienWebSalon');
	} else {
		document.getElementById('lienWebSalon').style.backgroundColor = "#FFFFFF";
	}
	if (!paysSalon.match(chiffre)) {
		problemes.push('paysSalon');
	} else {
		document.getElementById('paysSalon').style.backgroundColor = "#FFFFFF";
	}
	if (!villeSalon.match(nomValide)) {
		problemes.push('villeSalon');
	} else {
		document.getElementById('villeSalon').style.backgroundColor = "#FFFFFF";
	}

        var debutDate = new Date(debutSalon);
        var finDate = new Date(finSalon);

        if (finDate < debutDate || debutSalon.toString() === "" || finSalon.toString() === "") {
            problemes.push('debutSalon');
            problemes.push('finSalon');
            document.getElementById('errorDateMessage').style.color = "#FF0000";
            document.getElementById('errorDateMessage').style.display = "";
        }

	// mise en évidence des erreurs sur l'interface
	for ( var i = 0; i < problemes.length; i++) {
		document.getElementById(problemes[i]).style.backgroundColor = "#FF0000";
	}
	// appel ajax de mise à jour
	if (problemes.length == 0) {
		if (window.XMLHttpRequest) // FIREFOX
			xhr_object = new XMLHttpRequest();
		else if (window.ActiveXObject) // IE
			xhr_object = new ActiveXObject("Microsoft.XMLHTTP");
		else
			return (false);

		xhr_object.onreadystatechange = function() {
		}

        var url = "/r/ExhibitionListAdd.ajax.php?action=ajoutSalonEtPaticipation"
						+ "&s= "+ s
                        + "&w=" + w
                        + "&droit=" + d
                        + "&nomSalon=" + encodeURIComponent(nomSalon)
						+ "&lienWebSalon=" + encodeURIComponent(lienWebSalon)
						+ "&paysSalon=" + encodeURIComponent(paysSalon)
                        + "&villeSalon=" + encodeURIComponent(villeSalon)
                        + "&debutSalon=" + encodeURIComponent(debutSalon)
						+ "&finSalon=" + encodeURIComponent(finSalon);
		xhr_object.open("GET", url, false);

		try {
			xhr_object.send(null);
		} catch (e) {
			alert(e.message);
		}
		if (xhr_object.status == 200 && xhr_object.responseText == '1') {
			window.document.location = '/r/ExhibitionList.php?s=' + s + '&w=' + w + "&droit=" + d;
		} else {
			alert('AJAX ERROR ' + xhr_object.responseText);
		}
		return false;
	}
	return false;
}

/*
 * Exhibition Participation Confirmation
 */
function updateConfirm(idSalon){
	var s = document.getElementById('s').value;
	var w = document.getElementById('w').value;

	var myHall = document.getElementById('hallSalon_' + idSalon);
	var myStand = document.getElementById('standSalon_' + idSalon);
	var checkConfirm = document.getElementById('checkSalonConfirm_' + idSalon);

	var action = 'confirm';
	var confirmOK = '';
	if(checkConfirm.checked==true){
		confirmOK = '1';
	}else{
		return true;
	}
	// Preparation de l'appel AJAX
	if (window.XMLHttpRequest) // FIREFOX
		xhr_object = new XMLHttpRequest();
	else if (window.ActiveXObject) // IE
		xhr_object = new ActiveXObject("Microsoft.XMLHTTP");
	else
		return (false);

	xhr_object.open("POST", 'ExhibitionList_Ajax.php?action=' + action
			+ '&amp;salon=' + idSalon + "&s=" + s + '&w=' + w + "&h="
			+ myHall.value + '&st=' + myStand.value + '&confirmOK='+ confirmOK, true);
	xhr_object.send(null);
}

