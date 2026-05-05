function change_type_recherche(){
	var index_rech = document.forms.Recherche.TypeRecherche.selectedIndex;
	if(index_rech != -1 ){
		//document.forms.Recherche.action = 'javascript:UrlRecherche( document.forms.Recherche, &#39;'+document.forms.Recherche.TypeRecherche.options[index_rech].value+'&#39; , false)';
		document.forms.Recherche.action = 'javascript:UrlRecherche( document.forms.Recherche, "'+document.forms.Recherche.TypeRecherche.options[index_rech].value+'" , false)';
	}
}

