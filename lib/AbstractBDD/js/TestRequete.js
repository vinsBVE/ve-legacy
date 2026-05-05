/**
* Fonction javascript pour la verification et l'envoi des données venant de la formulaire(frmTest)
*/
function validerForm() {

	  //Verification du saisie au niveau de champ contexte
	  if (document.forms[0].id_contexte.value == "") {
	      alert("Veuillez choisir votre contexte d'execution!");
		  document.forms[0].id_contexte.focus();
		  return false;
      }

	  //Verification des saisies de requetes
	  if (document.forms[0].li_requete.value == "") {
		  alert("Veuillez entrer votre requête à tester!");
		  document.forms[0].li_requete.focus();
		  return false;
      }

	  //Si tous se passent bien, on passe à l'execution
	  else  document.forms[0].submit();

  }

  function affecterLogueMode() {  	
  	//Vérifier si le checkbox logue résultat est coché
		if (document.forms[0].chk_log.checked == true) {		  
		  document.forms[0].logResult.value = 1;
    }
    else {
    	document.forms[0].logResult.value = 0;
    }
  }
  
  function affecterCroisee() {  	  	
  	if (document.forms[0].chk_croisee.checked == true) {		  
		  document.forms[0].croise.value = 1;
    }
    else {
    	document.forms[0].croise.value = 0;
    }
  }
  
  function affecterParcours() {
  	if (document.forms[0].chk_serveurs.checked == true) {		  
		  document.forms[0].parcoursServeurs.value = 1;
    }
    else {
    	document.forms[0].parcoursServeurs.value = 0;
    }
  }
  
  function affecterFlush() {
  	if (document.forms[0].chk_flush.checked == true) {		  
		  document.forms[0].flush.value = 1;
    }
    else {
    	document.forms[0].flush.value = 0;
    }
  }
