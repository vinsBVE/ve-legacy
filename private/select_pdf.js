function go_to_page(page){
	document.recherche.page.value = page;
	document.recherche.submit();
}

function valider_verif(){
	var imgs = document.getElementsByTagName("img");
	var message="";
	var listIDpdf="";
	for (var i = 0; i < imgs.length; i++) {
		var imgID = ""+imgs[i].getAttribute("id");
		if (imgID!="" && imgID.indexOf("imgLg") == 0) {
			// récupere les données
			var imgSrc = imgs[i].getAttribute("src");
			if ( imgSrc.indexOf("feu_rouge") >=0) {
				pdfID=imgID.substring(5,imgID.length);
				if (document.getElementById("pdf_verif_"+pdfID).checked == true){
					listIDpdf=listIDpdf+pdfID+",";
				}
			}
		}
	}
	if(listIDpdf==""){
		document.recherche.todo.value = 'valider_verif';
		document.recherche.submit();
	}
	else{
		message="Les pdf suivants ne sont pas ok pour la langue : "+listIDpdf.substring(0,listIDpdf.length-1);
		alert(message);
	}
}

function titre_auto(){
	if(confirm("Etes-vous sur de vouloir affecter le titre 'No title' a tous les catalogues sélectionnés ?")){
		document.recherche.todo.value = 'titre_auto';
		document.recherche.submit();
	}
}

function passer_online(){
	if(confirm('Etes-vous sur de vouloir passer en ligne tous les catalogues sélectionnés ?')){
		document.recherche.todo.value = 'passer_online';
		document.recherche.submit();
	}
}

function passer_a_traiter(){
	if(confirm('Etes-vous sur de vouloir traiter tous les catalogues sélectionnés ?')){
		document.recherche.todo.value = 'passer_a_traiter';
		document.recherche.submit();
	}
}

function passer_en_erreur(){
	if(confirm('Etes-vous sur de vouloir passer en erreur tous les catalogues sélectionnés ?')){
		document.recherche.todo.value = 'passer_en_erreur';
		document.recherche.submit();
	}
}

function passer_a_traiter_par_PDFPrinter(){
	if(confirm('Etes-vous sur de vouloir traiter tous les catalogues sélectionnés par PDF Printer ?')){
		document.recherche.todo.value = 'passer_a_traiter_par_PDFPrinter';
		document.recherche.submit();
	}
}

function passer_a_supprimer(){
	if(confirm('Etes-vous sur de vouloir supprimer tous les catalogues sélectionnés ?')){
		document.recherche.todo.value = 'passer_a_supprimer';
		document.recherche.submit();
	}
}
function debloquer(){
	document.recherche.todo.value = 'debloquer';
	document.recherche.submit();
}

function rechercher_pages_blanches(){
	document.recherche.todo.value = 'Rechercher_Pages_Blanches';
	document.recherche.submit();
}

function rechercher_hauteur_inf_1000(){
	document.recherche.todo.value = 'Rechercher_hauteur_inf_1000';
	document.recherche.submit();
}

function afficher_pages_blanches(){
	document.recherche.todo.value = 'Afficher_Pages_Blanches';
	document.recherche.submit();
}

function afficher_hauteur_inf_1000(){
	document.recherche.todo.value = 'Afficher_hauteur_inf_1000';
	document.recherche.submit();
}

function traiter_pages_blanches(){
	document.recherche.todo.value = 'Traiter_Pages_Blanches';
	document.recherche.submit();
}

function traiter_hauteur_inf_1000(){
	document.recherche.todo.value = 'Traiter_hauteur_inf_1000';
	document.recherche.submit();
}

function mail_propose_aide(id_societe){
	envoi_mail = window.open('/private/envoi_mail_aide_pdf.php?IDSociete='+id_societe,'pdf2pdf_win','width=800,height=600,resizable=1,scrollbars=1');
	envoi_mail.focus();
}

function check_all(state){
	tab_str = document.getElementById('pdf_list').value;
	var tab_id = tab_str.split(",");
	for(var i = 0; i < tab_id.length; i++){
		document.getElementById('pdf_verif_'+tab_id[i]).checked = state;
	}
}
old_selected = '';
function set_selected(e){
	if( old_selected ) {
		oTr = document.getElementById("tr_"+old_selected);
		oTr.style.backgroundColor = '';
	}
	oTr = document.getElementById("tr_"+e);
	oTr.style.backgroundColor = '#000000';
	old_selected = e;
}

function soumet_index(id){
	var hidden_txt = document.forms["form_indexation_"+id].hidden_txt.value;
	if(document.forms["form_indexation_"+id].debut.checked)
		var debut = 1;
	else
		var debut = 0;
	if(document.forms["form_indexation_"+id].fin.checked)
		var fin = 1;
	else
		var fin = 0;
	xmlhttp_div = xmlhttp_gen();
	var data = 'id='+id+'&hidden_txt='+encodeURIComponent(hidden_txt)+'&debut='+debut+'&fin='+fin;
	reg = new RegExp("§§","g");
	url = '/private/Edit_Hidden_Text.php?'+data;
	xmlhttp_div.open('GET',url,true);
	xmlhttp_div.onreadystatechange=function() {
		if (xmlhttp_div.readyState==4) {
			res = xmlhttp_div.responseText;
			valide_hidden_text(id,res);
		}
	}
	xmlhttp_div.send(null);

}

function valide_hidden_text(id,ok){
	var div_Mere = "Indexation_"+id;
	if(ok){
		var nom_div = "validation_ok_"+id;
		document.getElementById(nom_div).style.display='';
		window.setTimeout("valide_ok("+id+")",2000);
	}
	else{
		var nom_div = "validation_pas_ok_"+id;
		document.getElementById(nom_div).style.display='';
		window.setTimeout("valide_ok("+id+")",2000);
	}
}

function valide_ok(id){
	var nom_div = "Indexation_"+id;
	document.getElementById(nom_div).style.display='none';
	document.getElementById("validation_ok_"+id).style.display='none';
	document.getElementById("validation_pas_ok_"+id).style.display='none';
}
function rotate_plus(id){
	var tab = id.split("_");
	id_pdf = tab[0];
	num_page = tab[1];
	id_soc = tab[2];
	xmlhttp_div = xmlhttp_gen();
	var data = 'pdf_id='+id_pdf+'&todo=rotate_plus';
	reg = new RegExp("§§","g");
	url = '/private/rotation_catalogue.php?'+data;
	xmlhttp_div.open('GET',url,true);
	document.getElementById('div_rotation_'+id_pdf).style.display='';
	xmlhttp_div.onreadystatechange=function() {
		if (xmlhttp_div.readyState==4) {
			var res = xmlhttp_div.responseText;
			var retour = res.split("§§");
			document.getElementById('div_rotation_'+id_pdf).style.display='none';

			for(var page=1; page<=5; page++){
				if(document.getElementById('img_'+id_pdf+'_'+page)){

					var ID = 'img_'+id_pdf+'_'+page;
					var D = new Date();
					var old_src = document.getElementById(ID).getAttribute('src');
					var pos = old_src.indexOf("?");
					if(pos>0){
						var new_src = old_src.substring(0,pos)+'?'+D.getTime();
					}
					else{
						var new_src = old_src+'?'+D.getTime();
					}
					document.getElementById(ID).setAttribute('src', new_src);

				}
			}

		}
	}
	xmlhttp_div.send(null);
}

function rotate_moins(id){
	var tab = id.split("_");
	id_pdf = tab[0];
	num_page = tab[1];
	id_soc = tab[2];

	xmlhttp_div = xmlhttp_gen();
	var data = 'pdf_id='+id_pdf+'&todo=rotate_moins';
	reg = new RegExp("§§","g");
	url = '/private/rotation_catalogue.php?'+data;
	//alert(url);
	xmlhttp_div.open('GET',url,true);
	document.getElementById('div_rotation_'+id_pdf).style.display='';
	xmlhttp_div.onreadystatechange=function() {
		if (xmlhttp_div.readyState==4) {
			var res = xmlhttp_div.responseText;
			var retour = res.split("§§");
			document.getElementById('div_rotation_'+id_pdf).style.display='none';

			for(var page=1; page<=5; page++){
				if(document.getElementById('img_'+id_pdf+'_'+page)){

					var ID = 'img_'+id_pdf+'_'+page;
					var D = new Date();
					var old_src = document.getElementById(ID).getAttribute('src');
					var pos = old_src.indexOf("?");
					if(pos>0){
						var new_src = old_src.substring(0,pos)+'?'+D.getTime();
					}
					else{
						var new_src = old_src+'?'+D.getTime();
					}
					document.getElementById(ID).setAttribute('src', new_src);
				}
			}
		}
	}
	xmlhttp_div.send(null);
}
function show_pdf(pdf_id,pdf_s,sommaire,rotation){
	set_selected(pdf_id);
	var complement = "";
	if(sommaire){
		complement += '_sommaire';
	}
	if(rotation){
		complement += '_rotation';
	}

	pdf_search_win = window.open('/restricted/pdf_search.php?IDSociete='+pdf_s+'&pdf_id='+pdf_id+'&todo=list'+complement,'pdf_search_win','scrollbars=1, resizable=1,status=0,'+max_size(0.90,0.85));
	pdf_search_win.focus();
}
function setFiltre(type){

	document.forms['recherche'].manqueDetails.value = '';
	document.forms['recherche'].pdf_id.value = '';
	document.forms['recherche'].societe_id.value = '';
	document.forms['recherche'].societe_nom.value = '';
	document.forms['recherche'].societeAssocom.value = '';
	document.forms['recherche'].societeAssotech.value = '';
	document.forms['recherche'].pdf_pdfstatus.value = '';
	document.forms['recherche'].pdf_reco_lg.value = '';
	document.forms['recherche'].pdf_verif_statut.value = '';
	document.forms['recherche'].pdf_sommaire.value = '';
	document.forms['recherche'].pdf_pages_sign.value = '';
	document.forms['recherche'].pdf_pages.value = '';
	clearLg();
	document.forms['recherche'].pdfs_no_title.value = '';
	document.forms['recherche'].pdf_tri.value = '';
	document.forms['recherche'].ErrorDetail.value = '';

	switch(type){
		case 'A traiter':
			document.forms['recherche'].pdf_pdfstatus.value = 'AwaitingProcess';
			break;
		case 'En attente de nettoyage':
			document.forms['recherche'].pdf_pdfstatus.value = 'ToCleanText';
			break;
		case 'En ligne à (re)vérifier':
			document.forms['recherche'].pdf_pdfstatus.value = 'OK';
			document.forms['recherche'].pdf_verif_statut.value = 'NO+KO';
			break;
		case 'En ligne':
			document.forms['recherche'].pdf_pdfstatus.value = 'OK';
			document.forms['recherche'].pdf_verif_statut.value = '';
			break;
		case 'En erreur (avec VO)':
			document.forms['recherche'].pdf_pdfstatus.value = 'Error';
			document.forms['recherche'].ErrorDetail.value = 'noPbVo';
			break;
		case 'En erreur (sans VO)':
			document.forms['recherche'].pdf_pdfstatus.value = 'Error';
			document.forms['recherche'].ErrorDetail.value = 'pbVo';
			break;
		case 'Supprimés':
			document.forms['recherche'].pdf_pdfstatus.value = 'Deleted';
			break;
		default:
			alert('type non reconnu');
	}
	document.forms['recherche'].submit();
}
