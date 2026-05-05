/**
* Analyse le texte passé en parametre a la recherche de balise html qui foute la merde dans les presentations.
* Balises illegales : 
*  - en balises qui ouvrent et ferment, seuls "b,strong,i,u,p,li,ul,p,small,center,sub,sup" sont ok
*  - en balises qui se suffisent a elle-meme, seul "br" est autorisé.
*/
function hasIllegalHtmlTags(t){
	var authorized_tags = ',b,strong,i,u,p,li,ul,p,small,center,sub,sup,';

	var str = "";
	var inTag = -1;
	var tags_open = new Array;
	var tags_close = new Array;
	var tags_open_index = -1;
	var tags_close_index = -1;
	var type = "";
	var tmp = "";
	for(var i = 0; i < t.length; i++) {
		if( t.charAt(i) == '<') {inTag = i; tmp = ""; type = "";}
		else if( (inTag >= 0) && (t.charAt(i) == '>') ) { // c'est fini pour cette balise
			inTag = -1; 
			if( type=="open" || type=="open_then_space"){
				tags_open_index++;
				tags_open[tags_open_index] = tmp;
			}
			if( type=="close" ){
				tags_close_index++;
				tags_close[tags_close_index] = tmp;
			}
			type = "";
		}
		else {
			if( inTag >= 0 ) {
				if( (inTag == (i-1)) && (t.charAt(i) == "/") ) { // balise de fin
					tmp = "";
					type = "close";
				}
				else if( (inTag == (i-1)) && (t.charAt(i) == " ") ) { // c'est pas une balise ca....
					tmp = "";
					type = "";
					inTag = -1;
				}
				else if( (inTag == (i-1)) && (t.charAt(i) != "/") ) { // balise de debut
					tmp = t.charAt(i);
					type = "open";
				}
				else{ // in da balise
					if( type=="open" ){
						if( t.charAt(i) != ' ' ) {
							tmp += t.charAt(i);
						}
						else{
							type = "open_then_space";
						}
					}
					else if( type=="close") {
						tmp += t.charAt(i);
					}
				}
			}
			else{
				str += t.charAt(i);
			}
		}
	}

	var open_close = false;
	// je cherches les trucs de open qui close ou pas
	for(i=0;i<tags_open.length;i++){
		open_close = false;
		for(j=0;j<tags_close.length;j++){
			if(tags_open[i] == tags_close[j]){
				open_close = true;
				break;
			}
		}
		if( open_close ) { // balanced tags
			var test_tags = ','+tags_open[i]+',';
			test_tags = test_tags.toLowerCase();
			if( authorized_tags.indexOf(test_tags) < 0 ){
				return true;
			}
		}
		else{ // unbalanced tags
			// seul le br est autorisé !
			if( tags_open[i] != 'br' ) {
				return true;
			}
		}
	}
	return false;
}
