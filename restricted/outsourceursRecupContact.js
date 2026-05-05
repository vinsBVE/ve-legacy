function saveRecupContactLine(socid) {
	var data = 's='+socid;
	data += '&'+encodeURIComponent('Annonceur[MrMme4]')+'='+encodeURIComponent(document.getElementById('Civilite_'+socid).value);
	data += '&'+encodeURIComponent('Annonceur[Prenom4]')+'='+encodeURIComponent(document.getElementById('Prenom_'+socid).value);
	data += '&'+encodeURIComponent('Annonceur[Nom4]')+'='+encodeURIComponent(document.getElementById('Nom_'+socid).value);
	data += '&'+encodeURIComponent('Annonceur[Fontion4]')+'='+encodeURIComponent(document.getElementById('Fonction_'+socid).value);
	data += '&'+encodeURIComponent('Annonceur[Email]')+'='+encodeURIComponent(document.getElementById('Email_'+socid).value);
	data += '&'+encodeURIComponent('Annonceur[EmailGeneral]')+'='+encodeURIComponent(document.getElementById('EmailGen_'+socid).value);
	data += '&'+encodeURIComponent('Annonceur[Telephone4]')+'='+encodeURIComponent(document.getElementById('TelResp_'+socid).value);
	data += '&'+encodeURIComponent('Annonceur[TelPortable]')+'='+encodeURIComponent(document.getElementById('TelPortable_'+socid).value);
	data += '&'+encodeURIComponent('Annonceur[TelephoneStandard]')+'='+encodeURIComponent(document.getElementById('TelGeneral_'+socid).value);
	data += '&'+encodeURIComponent('Annonceur[Fax4]')+'='+encodeURIComponent(document.getElementById('Fax_'+socid).value);
	data += '&'+encodeURIComponent('Annonceur[dossier]')+'='+encodeURIComponent(document.getElementById('dossier_'+socid).value);
	data += '&'+encodeURIComponent('Annonceur[StatutsDappel]')+'='+encodeURIComponent(document.getElementById('StatutsDappel_'+socid).value);
	data += '&'+encodeURIComponent('Annonceur[AssoComFr]')+'='+encodeURIComponent(document.getElementById('AssoComFr_'+socid).value);
	data += '&'+encodeURIComponent('Annonceur[StatuTech]')+'='+encodeURIComponent(document.getElementById('StatuTech_'+socid).value);
	data += '&statut='+encodeURIComponent(document.getElementById('status_'+socid).value);
	data += '&remarque='+encodeURIComponent(document.getElementById('Remarque_'+socid).value);

	var xmlhttp = xmlhttp_gen();
    xmlhttp.open('POST', 'outsourceursRecupContact.ajax.php?', true);
    xmlhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xmlhttp.onreadystatechange = function() {
    	if(xmlhttp.readyState == 4) {
    		if(xmlhttp.status == 200) {
    			document.getElementById("row_tr_"+socid).style.display = "none";
    			document.getElementById("StatutsDappel_"+socid).style.display = "none"; //special for IE6 browser
    		}
    		else {
    			alert('Erreur lors de la sauvegarde du statut d\'appel et de la remarque associée');
    		}
    	}
    }
    xmlhttp.send(data);
}
