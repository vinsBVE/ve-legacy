


function checkFormatDates() {
	var fieldsToCheck = new Array("DateFA","AFacture","DateButoir","DateDebAbon","DateFinAbon","ValidDirCom","DateFacture",
			"DateEnvoiFacture","DatePayement","DateRapFacture","DateRapFacture_2","DateRapFacture_3","DateRapFacture_4","DateNonReabo");
	
	var noError=true;
	for(var i=0; i<fieldsToCheck.length; i++){
		var myId = fieldsToCheck[i];
		var toCheck = document.getElementById(myId).value;
		if(toCheck != "" && toCheck != "00-00-0000") {
			var tabCheck = toCheck.split("-");
			var jour = tabCheck[0];
			var mois = tabCheck[1];
			var annee = tabCheck[2];
			if( (jour >= 1) && (jour<=31) && (mois>=1) && (mois<=12) && (annee>=1000) && (annee<=3000) ) {
				document.getElementById(myId).style.backgroundColor="#B0FFB0";
			} else {
				document.getElementById(myId).style.backgroundColor="#FFB0B0";
				noError=false;
			}
		} else {
			document.getElementById(myId).style.backgroundColor="#B0FFB0";
		}
	}
	
	if(noError) {
		document.modif_facture.submit();
	} else {
		window.alert("Veuillez verifier le format des dates (jj-mm-aaaa)");
	}
	
}