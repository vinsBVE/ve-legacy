//création de l'objet 
var xmlhttp;
xmlhttp = false;

try {
	xmlhttp = new XMLHttpRequest();
}
catch (Er) {
	try {
		xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
	}
	catch (e) {
		try {
			xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
		}
		catch (E) {
			xmlhttp = false;
		}
	}
}

/* Synchronous JAvascript and Xml en GET */
function sjaxIt(url){
	if(xmlhttp){
		xmlhttp.onreadystatechange = function() {}
		xmlhttp.open("GET",url, false);
		try{
			xmlhttp.send(null);
		}
		catch(e){
			alert(e.message);
		}
		return xmlhttp.responseText;
	}
	else{
		return false;
	}
}

/* Synchronous JAvascript and Xml en POST */
function sjaxItPost(url, args){
	if(xmlhttp){
		xmlhttp.open("POST",url, false);
		try{
			xmlhttp.setRequestHeader("Content-Type","application/x-www-form-urlencoded"); 
			xmlhttp.send(args);
			if(xmlhttp.readyState == 4) { 
				return xmlhttp.responseText; 
			} 			
		}
		catch(e){
			alert(e.message);
		}
		return xmlhttp.responseText;
	}
	else{
		return false;
	}
}

/* Asynchronous JAvascript and Xml en GET */
function ajaxIt(url){
	document.cookie = "caller=" + escape(ajaxIt.caller);
	//alert('avant la requete');
	if(xmlhttp){
		xmlhttp.onreadystatechange = 	function() {
											if(xmlhttp.readyState==4) {
												if (xmlhttp.status == 200) {
													//alert(xmlhttp.responseText);
												}
												else {
													//alert("An error occurred: xmlhttp.status "+xmlhttp.status+ " -> " + xmlhttp.statusText);
												}
											}
											return false;
										}
	}
	else{
		alert("ajaxIt("+url+") :: xmlhttp n'est pas defini");
		return false;
	}
	xmlhttp.open("GET",url);
	try{
		xmlhttp.send(null);
	}
	catch(e){
		alert(e.message);
		return false;
	}
	return true;
	
}
