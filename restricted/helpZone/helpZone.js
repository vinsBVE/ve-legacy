var mesbulles=new Array(); // Listes des ids des zones d'aides et de leurs bordures
var afficher=true;  // Sert à savoir si on affiche l'aide ou non
var appelajax=true; // Permet de savoir si on recalcule le contenu de la div cachée
var x; // Position en x du curseur
var y; // position en y du curseur
var oFCKeditor; // l'editeur de texte

/**
* Fonction qui permet la concatenation des tableau d'objets type Collections
*/
function concatCollections() {
    var c, k, j, i = arguments.length;
    var a = [];
    for ( j=0; j<i; j++ ) {
        c = arguments[j];
        h = c.length;
        for ( k=0; k<h; k++ ){
        a.push(c[k]);
        }
    }
    return a;
}

/**
* Fonction qui permet de générer toutes les zones d'aides du document
*
*/
function createAllDiv(hideModif){
	
    if(hideModif != true) hideModif = false;
    // création d'une div "ladivhelp" permettant d'afficher le texte de l'aide
    if(document.getElementById("ladivhelp")==undefined){
    	var nouveauDiv = document.createElement('div');
    	nouveauDiv.id="ladivhelp";
    	nouveauDiv.className = "modhelpzone";
    	nouveauDiv.style.position="absolute";
    	nouveauDiv.style.visibility="hidden";
    	nouveauDiv.style.zIndex="11";
    	document.body.appendChild(nouveauDiv);
    }
    
    // création de la div qui va servir de popup de modification
    var nouveauDiv = document.createElement('div');
    nouveauDiv.id="popupdemodif";
    nouveauDiv.className = "modhelpzone";
    nouveauDiv.style.position="absolute";
    nouveauDiv.style.visibility="hidden";
    nouveauDiv.style.zIndex="12";
    document.body.appendChild(nouveauDiv);
    // parcours de tous les balises à la recherche des helpzone
    var AllObjDIV=document.getElementsByTagName('DIV');
    var AllObjTD=document.getElementsByTagName('TD');
    var AllObjTH=document.getElementsByTagName('TH');
    var AllObjINPUT=document.getElementsByTagName('INPUT');
    var AllObjFONT=document.getElementsByTagName('FONT');
    // concatenation des balises "interessantes"
    var AllObj = concatCollections(AllObjDIV, AllObjTD, AllObjTH, AllObjINPUT, AllObjFONT);
    var j=0;
    for (i=0;i<AllObj.length;i++){   
		if (AllObj[i].id.length>0){
            if (AllObj[i].id.substr(0,8)=="helpzone"){
                AllObj[i].style.cursor = 'pointer';
                // je recherche le style a appliquer en mémorisant celui
                // d'origine
                var notfind = true;
                var k = 0;
                var elemStyle = '';
                while( notfind && isArray(arStyle[k]) ) {
                    if ( arStyle[k][0] == AllObj[i].id ) {
                        notfind = false;
                        elemStyle = arStyle[k][1];
                        var styleOld = AllObj[i].style.border;
                        AllObj[i].style.border = elemStyle;

                        if(isArray(arStyle[k][2])){
                            for(z=0;z<arStyle[k][2].length;z++){
                                if(isArray(arStyle[k][2][z])){
                                    eval("AllObj[i].style."+arStyle[k][2][z][0]+" = arStyle[k][2][z][1]");
                                }
                            }
                        }
                        // je decremente parce que je vais sortir du while (notfind)
                        k--;
                    }
                    k++;
                }

                mesbulles[j]=new Array(AllObj[i].id, elemStyle, styleOld);
                createUneDiv(AllObj[i].id,hideModif);
                j++;
            }
        }
    }
}

/**
* Fonction qui permet d'ajouter le ? au zone d'aide
* @param object idzonehelp id de la zone sur laquelle ce place la nouvelle div
*/
function createUneDiv(idzonehelp,hideModif)
{
    //création du point d'interrogation
    var nouveauSousDiv = document.createElement('div');
    nouveauSousDiv.id="mod"+idzonehelp;
    nouveauSousDiv.className = "modhelpzone";
    nouveauSousDiv.style.width="10px";
    nouveauSousDiv.style.height="12px";
    if (document.getElementById(idzonehelp).style.borderTopColor!="none" && document.getElementById(idzonehelp).style.borderTopColor!=null && document.getElementById(idzonehelp).style.borderTopColor!="")
    {
        //alert(document.getElementById(idzonehelp).style.borderTopColor);
        nouveauSousDiv.style.backgroundColor=document.getElementById(idzonehelp).style.borderTopColor;
    }
    else
    {
        nouveauSousDiv.style.backgroundColor="#000000";
    }
    nouveauSousDiv.innerHTML="?";
    if(!hideModif){
        nouveauSousDiv.onclick=function(){modifierAide(idzonehelp);};
    }
    nouveauSousDiv.style.position="absolute";
    nouveauSousDiv.style.display="block";
    nouveauSousDiv.style.textAlign="center";
    nouveauSousDiv.style.float="left";
    nouveauSousDiv.style.color="#FFFFFF";
    nouveauSousDiv.style.fontFamily="Times new roman";
    nouveauSousDiv.style.fontWeight="bold";
    nouveauSousDiv.style.fontSize="8pt";
    nouveauSousDiv.style.cursor="pointer";
    nouveauSousDiv.style.zIndex="3";
    nouveauSousDiv.style.left=getLeft(document.getElementById(idzonehelp))+"px";
    nouveauSousDiv.style.top=getTop(document.getElementById(idzonehelp))+"px";
    //alert("display : "+document.getElementById(idzonehelp).style.display+" - position : "+document.getElementById(idzonehelp).style.position)
    if (document.getElementById(idzonehelp).style.position=="none" || document.getElementById(idzonehelp).style.position=="")
    {
        document.body.appendChild(nouveauSousDiv);
    }
    else
    {
    	nouveauSousDiv.style.lineHeight="1em";
        nouveauSousDiv.style.top="0px";
        nouveauSousDiv.style.left="0px";
        document.getElementById(idzonehelp).appendChild(nouveauSousDiv);
    }
}

/**
* Permet d'afficher tous les cadres d'aide
* et réactive l'affichage des textes d'aides
*/
function afficherBulles()
{
	//check for new code
	if( document.getElementById('globalFrameHTML')!=undefined){
		createAllDiv();
	}
	
	for (var i=0;i<mesbulles.length;i++)
    {
    	if(document.getElementById(mesbulles[i][0])!=undefined){
    		document.getElementById(mesbulles[i][0]).style.cursor="pointer";
        	document.getElementById(mesbulles[i][0]).style.border=mesbulles[i][1];
        	document.getElementById("mod"+mesbulles[i][0]).style.visibility="visible";
    	}
    }
    afficher=true;
}
/**
* Permet de cacher tous les cadres d'aide
* et désactive l'affichage des évènements onmouseout/over/move
* grâce à la variable globale afficher
*/
function cacherBulles()
{
    for (i=0;i<mesbulles.length;i++)
    {
    	if(document.getElementById(mesbulles[i][0])!=undefined){
    		document.getElementById(mesbulles[i][0]).style.border=mesbulles[i][2];
    		document.getElementById(mesbulles[i][0]).style.cursor="";
    		document.getElementById("mod"+mesbulles[i][0]).style.visibility="hidden";
    	}
    } 
    
  //check for new code
	if( document.getElementById('globalFrameHTML')!=undefined){
		$(".modhelpzone").remove();
	}
    
    afficher=false;
    stopDetailAide("ladivhelp");
}
/**
* Permet d'afficher l'aide qui suit la souris
* Les infos sont récuppérées en Ajax directement dans la base
*/
function afficherAide(id)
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
        afficheDetailAide("ladivhelp");
    }
}
/**
 * Permet d'effectuer des traitement avant de cacher l'objet div
 *
 */
function cacherAide()
{
    stopDetailAide("ladivhelp");
    montimer=appelajax=true;

}
/**
 * Permet d'afficher une popup de modification de la bulle qui suit le curseur
 * Va chercher le texte existant ou vide si il n'existe pas
 * @param string id l'id permettant de calculer le texte à prendre
 */
function modifierAide(id)
{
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
            var d=document.getElementById("popupdemodif");
            var letexte=xmlhttp.responseText;
            if (letexte=="vide")
            {
                letexte="";
            }
            var reg=new RegExp("_", "g");
            var decoupeid=id.split(reg);
            var nomecran=decoupeid[1];
            var nomid=decoupeid[2];
            d.innerHTML="<div style=\"padding:10px;border:1px solid black;font-family:arial;font-size:9pt;text-align:left;background-color:#FFFFFF;\">Nom écran : "+nomecran+" - Id : "+nomid+"<br/>Texte à modifier :<br/><form><textarea cols=\"100\" rows=\"30\" id=\"newtexteaide\">"+letexte+"</textarea></form><br/><input type=\"button\" value=\"fermer\" onclick=\"document.getElementById('popupdemodif').style.visibility='hidden';document.getElementById('newtexteaide___Frame').parentNode.removeChild(document.getElementById('newtexteaide___Frame'));;\"/><input type=\"button\" value=\"valider\"  onclick=\"validerAide('"+id+"');\"></div>";
            d.style.visibility="visible";
            // calcul de la position de la box
            xmod=getLeft(document.getElementById(id))+12;
            ymod=getTop(document.getElementById(id))+12;
            // Verif que la box est dans l'écran
            var contener=document.body;
            contenerw = contener.clientWidth;
            contenerh = contener.clientHeight;
            contenersl = contener.scrollLeft;
            contenerst = contener.scrollTop;
            if( (xmod - contenersl + d.clientWidth) > contenerw ) xmod = contenerw - d.clientWidth + contenersl-20;
            if( (ymod - contenerst + d.clientHeight) > contenerh ) ymod = contenerh - d.clientHeight + contenerst-20;
            // Cas ou n'arrive pas a récupérer la hauteur du navigateur
	        if (contenerst==0)
	        {
            	var c=document.getElementById("ladivhelp");
	            contenerstout = c.offsetTop;
	        	ymod0 = contenerstout - d.clientHeight + 40;
	        	if (ymod0<0) ymod = 200; 
	        	else ymod = ymod0;
	        }
            d.style.left=xmod+"px";
            d.style.top=ymod+"px";
            var widthfck=document.getElementById('newtexteaide').offsetWidth;
            var heightfck=document.getElementById('newtexteaide').offsetHeight;
            oFCKeditor = new FCKeditor('newtexteaide') ;
            oFCKeditor.BasePath	= "/restricted/fckeditor/" ;
            // on taille le FCKeditor à la taille du textarea
            oFCKeditor.Width=widthfck;
            oFCKeditor.Height=heightfck;
            // une barre d'outils personnalisée
            oFCKeditor.ToolbarSet = "ToolbarDI" ;
            oFCKeditor.ReplaceTextarea() ;

        };
    };
    xmlhttp.send(null);
}
/**
 * Permet de valider le nouveau texte taper dans la popup
 * @param string $newtexte le texte à updater ou enregistrer
 */
function validerAide(id)
{
    var oEditor = FCKeditorAPI.GetInstance('newtexteaide');
    newtexte=escape(oEditor.GetXHTML());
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
    // super proxy va faire les 3 requêtes qui vont bien
    xmlhttp.open("POST","/restricted/helpZone/proxyajax.php");
    xmlhttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xmlhttp.onreadystatechange=function(){
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
        	if(document.getElementById('popupdemodif')!= undefined)
        		document.getElementById('popupdemodif').style.visibility='hidden';
            //pas élégant mais ça marche
            document.getElementById("newtexteaide___Frame").parentNode.removeChild(document.getElementById("newtexteaide___Frame"));

        };
    };
    xmlhttp.send("id="+id+"&action=enregistrer&newtexte="+newtexte);
}

/**
* Outil : Retourne la position en X de l'objet l
* par rapport au document
*/
function getLeft(l)
{
  if (l.offsetParent) return (l.offsetLeft + getLeft(l.offsetParent));
  else return (l.offsetLeft);
}

/**
* Outil : Retourne la position en Y de l'objet l
* par rapport au document
*/
function getTop(l)
{
  if (l.offsetParent) return (l.offsetTop + getTop(l.offsetParent));
  else return (l.offsetTop);
}

/**
 * Permet d'afficher l'objet div qui sert à afficher l'aide qui suit le curseur
 */
function afficheDetailAide(ladiv){

    if (afficher)
    {
        var d = document.getElementById(ladiv);
        //calcul savant pour positionner correctement la bulle qui suit la souris
        // reccup des infos concernant le body
        var contener=document.body;
        contenerw = contener.clientWidth;
        contenerh = contener.clientHeight;
        contenersl = contener.scrollLeft;
        contenerst = contener.scrollTop;
        try{
            if( (x - contenersl + d.clientWidth) > contenerw ) x = contenerw - d.clientWidth + contenersl;
             if( (y +25 - contenerst + d.clientHeight) > contenerh ) y = contenerh - d.clientHeight + contenerst-50;
        }catch(e){}
        try{
          d.style.left = x+"px";
          d.style.top = y+55+"px";
          d.style.visibility="visible";
          d.style.display="";
        }catch(e){}
    }
}

/**
 * Permet de cacher l'objet div qui sert à afficher l'aide qui suit le curseur
 */
function stopDetailAide(ladiv){
    if (document.getElementById(ladiv) == null) return;
    document.getElementById(ladiv).style.display="none";
}
/**
 * Fonction permettant de récuppérer la position du curseur de la souris
 * quelque soit le navigateur et de lmettre les coordonnées dans les variables
 * globales x et y
 * associé à l'évènement onmousemove de la souris
 */
function get_position(e){
  var DocRef;
 //Cas firefox (entre autres)
  if( e && e.target){
    x = e.pageX;
    y = e.pageY;
  }
  else{
    if(document.documentElement && document.documentElement.clientWidth) DocRef = document.documentElement;
    else DocRef = document.body;
    x = event.clientX +DocRef.scrollLeft-2;
    y = event.clientY +DocRef.scrollTop-2;
   }
}
/**
 * Permet de recalculer les dimension des box et des ? lors d'un resize
 */
function resizeAide()
{
    for (var i=0;i<mesbulles.length;i++)
    {
    	mod=document.getElementById("mod"+mesbulles[i][0]);
    	if(mod!=undefined){
    		//		alert(mod.parentNode.tagName);
    		modhelp = document.getElementById(mesbulles[i][0]);
    		if (mod.parentNode.tagName=="BODY")
    		{
    			if(modhelp !=undefined){
    				mod.style.left=getLeft(modhelp)+"px";
    				mod.style.top=getTop(modhelp)+"px";
    			}
    		}
    	}
    }
}


/**
 * Vérifie si une variable est un tableau.
 *
 * @param mixed variable La variable à vérifier.
 * @return boolean true si variable est un tableau, false sinon.
 */
 function isArray(variable){
     return variable instanceof Array;
 }
