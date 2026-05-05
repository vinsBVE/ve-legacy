<?php
//pour requete google
$enleve_site = strtolower($SITE_LABEL);
$tab = Application::getCurrentUrlTool()->getTabRef();
$tabRef = $tab[$SITE_ID];
?>
<script type="text/javascript">
//<![CDATA[
var arrLocalisation = {'fr': 'FR', 'de':'DE', 'com':'US', 'es':'ES', 'it':'IT'};

function go_google(tld,lg,mot){
    mot = mot.replace(/%22/g, "");
	url = "http://www.google."+tld+"/search?q="+mot+"&hl="+lg.toLowerCase()+"&gl="+arrLocalisation[tld]+"&sa=N&pws=0&nfpr=1";
	url = url.replace(/ /g,"+");

	window.open(url);
}
function go_google_img(extension,lg,mot){
    mot = mot.replace(/%22/g, "");
	url = "http://images.google."+extension.toLowerCase()+"/images?q="+mot+"+-<?=$enleve_site?>&meta=lr%3Dlang_"+lg.toLowerCase();
	url = url.replace(/ /g,"+");

	window.open(url);
}
function go_google_page(tld,lg,mot,start){
    mot = mot.replace(/%22/g, "");
    url = "https://www.google."+tld+"/search?q="+mot+"&hl="+lg.toLowerCase()+"&gl="+arrLocalisation[tld]+"&sa=N&pws=0&nfpr=1";
    url = url.replace(/ /g,"+");

	if(start>0){
		url += "&start="+start;
	}
	window.open(url);
}
function go_di(domaine,mot){
    mot = mot.replace(/%22/g, "");
	url = "https://"+domaine+"/"+mot+".html?RECHERCHE_ET_EXCLUSIF=1";
	window.open(url);
}
function go_to_history(domaine,id,lg,generique){
	if(generique){
		type = "KWgenerique";
	}
	else{
		type = "KW";
	}
	url = "https://"+domaine+"/private/stats_KW.php?type="+type+"&recherche="+id+"&filtre_rang=0&langue="+lg+"&min_acces=0";
	window.open(url);
}
function go_search_engine(lg,searchString){
	var url = "/trad/SearchKeyWord.php?lg="+lg+"&search="+searchString;
	url = url.replace(/ /g,"+");
	window.open(url);
}

//]]>
</script>