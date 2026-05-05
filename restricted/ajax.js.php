<script type="text/javascript">
    //<![CDATA[
	var xmlhttp;
	try{
		xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
	}
	catch(e){
		try{
			xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
		}
		catch(e){
			xmlhttp = false;
		}
	}
	if (!xmlhttp && typeof XMLHttpRequest!='undefined') {
		xmlhttp = new XMLHttpRequest();
	}

    function sjaxIt(url){
		xmlhttp.onreadystatechange = function() {}
	    xmlhttp.open("GET",url, false);
		xmlhttp.send(null);
		return xmlhttp.responseText;
	}

    function ajaxIt(url){
        xmlhttp.onreadystatechange = function(){
            if(xmlhttp.readyState==4) {
                if(xmlhttp.status == 200){
                    return xmlhttp.responseText;
                }
                else {
                    return "An error occurred: xmlhttp.status "+xmlhttp.status+ " -> " + xmlhttp.statusText;
                }
            }
		  return false;
        }
        xmlhttp.open("GET",url);
        xmlhttp.send(null);
    }
    //]]>
</script>
