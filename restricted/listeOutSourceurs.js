var e = false;

/**
 * Mise à jour l'association fiche-outsourceur
 */
function enregistreOutsourceur(elem, refFiche, parent){
	var idx = elem.selectedIndex;
	e = parent;
	e.style.background='red';
	var idOutsourceur = elem[elem.selectedIndex].value;
	var url = '/restricted/listeOutSourceurs.ajax.php?idOutsourceur='+idOutsourceur+'&refFiche='+refFiche;
	var xmlhttp = xmlhttp_gen();
	xmlhttp.open("GET",url);
	xmlhttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
	xmlhttp.onreadystatechange = function() {
								     if ((xmlhttp.readyState == 4 || xmlhttp.readyState == 0) && xmlhttp.status == 200){
									     e.style.backgroundColor = xmlhttp.responseText;
									 }
								 }
	xmlhttp.send(null);
}

/**
 * Fonction appellée par les fleches de changement d'ordre
 */
function valide(orderBy){
	document.formulaireRequete.orderBy.value = orderBy;
	document.formulaireRequete.submit();
}

/**
 * Lance l'association globale ou totale fiches-outsourceur
 */
function lancerAssociationGlobale(idOutSourceur,action){
	 if(idOutSourceur!="") {
		 if(confirm("Voulez-vous vraiment effectuer cette association ("+idOutSourceur+") ?")) {
			 document.formulaireRequete.idOutsourceur.value = idOutSourceur;
			 document.formulaireRequete.action.value = action;
			 document.formulaireRequete.submit();
		 }
	 }
}
 
 /**
 * Permet d'afficher l'aide qui suit la souris
 * Les infos sont récuppérées en Ajax directement dans la base
 */
 function afficherAideMenuBas(id)
 {
     if (afficher)
     {
         if(appelajax)
         {
             //Création de l'objet xmlhttprequest
             try
             {
                   xmlhttp = new ActiveXObject('Msxml2.XMLHTTP');
             }
             catch (e)
             {
                 try
                 {
                     xmlhttp = new ActiveXObject('Microsoft.XMLHTTP');
                   }
                   catch (E)
                   {
                        xmlhttp = false;
                   }
              }
             if (!xmlhttp && typeof XMLHttpRequest!='undefined')
             {
                   xmlhttp = new XMLHttpRequest();
             }
             xmlhttp.open('GET','/restricted/helpZone/aide.php?id='+id+'&action=afficher');
             xmlhttp.onreadystatechange=function(){
                 if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
                 {
                     var letexte=xmlhttp.responseText;
                     if (letexte=="vide")
                     {
                         letexte="Cette zone d'aide n'est pas encore renseignée. Pour la renseigner, cliquer sur le ? en haut à gauche de la zone d'aide.";
                     }
                     else
                     {
                         letexte=letexte.replace("\n","<br/>");
                         letexte=letexte.replace("\r","<br/>");
                     }
                     try
                     {
                       document.getElementById("ladivhelp").innerHTML="<div style=\"border:1px solid #000000;background-color:#FCFCFC;padding:2px;font-family:arial;font-size:9pt;\">"+letexte+"</div>";
                     }catch(E)
                     {}
                     appelajax=false;
                 };
             };
             xmlhttp.send(null);
             appelajax=false;
         }
         afficheDetailAideMenuBas("ladivhelp");
     }
 }
 /**
  * Permet d'afficher l'objet div qui sert à afficher l'aide qui suit le curseur
  */
 function afficheDetailAideMenuBas(ladiv){

     if (afficher)
     {
         var d = document.getElementById(ladiv);
         var contener=document.documentElement;

         //calcul savant pour positionner correctement la bulle qui suit la souris
         // reccup des infos concernant le body
         contenerw = contener.clientWidth;
         contenerh = contener.clientHeight;
         contenersl = contener.scrollLeft;
         contenerst = contener.scrollTop;        	
         try{
             if( (x - contenersl + d.clientWidth) > contenerw ) x = contenerw - d.clientWidth + contenersl;
              if( (y +25 - contenerst + d.clientHeight) > contenerh ) y = contenerh - d.clientHeight + contenerst-80;
         }catch(e){}
         try{
           d.style.left = x+"px";
           d.style.top = y+25+"px";
           d.style.visibility="visible";
         }catch(e){}
     }
 }
 
 $(document).ready(function(){
	 $('#update_period_choice_button').click(function(){
		$.ajax({
			type: "POST",
			url: '/restricted/listeOutSourceursNFilePeriodUpdate.ajax.php',
			async: false,
			evalScripts: true,
			data: 'new_period_choice=' + $('#update_period_choice_select').val(),
			update:true,
			success: function(resp)
			{
				if(resp == 'ok')
				{
					$("#update_period_message").html('Mise à jour (' + $('#update_period_choice_select').val() + ') mois OK.');
					$("#update_period_message").removeClass('update_error');
					$("#update_period_message").addClass('update_success');
					return false;
				}
				else
				{
					$("#update_period_message").html('Echec de la mise à jour.');
					$("#update_period_message").removeClass('update_success');
					$("#update_period_message").addClass('update_error');
					return false;
				}
			}
		});
		return false;
	 });
 })
