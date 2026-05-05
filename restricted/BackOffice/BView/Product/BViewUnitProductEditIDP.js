function saveIDP(productID, language, text_to_save, link_to_save){
	var parameters ={};
	var changesText = (text_to_save.value != text_to_save.defaultValue);
	var changesLink = (link_to_save.value != link_to_save.defaultValue);

	if(!changesText && !changesLink){
		//no changes
		if(window.opener){
			if( window.opener.updateKW ){
				if(  saveDataParameter.KWID ){
					window.opener.changeKeyWord(defaultParameters.productID,saveDataParameter.KWID);
				}
				else{
					window.opener.createKeyWord(defaultParameters.productID,
							saveDataParameter.subCatIDs,
							saveDataParameter.singularFr,
							saveDataParameter.singularEn,
							saveDataParameter.singularEs,
							saveDataParameter.singularDe,
							saveDataParameter.singularIt,
							saveDataParameter.pluralFr,
							saveDataParameter.pluralEn,
							saveDataParameter.pluralEs,
							saveDataParameter.pluralDe,
							saveDataParameter.pluralIt,
							saveDataParameter.customerNote);
				}
			}
		}
		window.close();
	}else{
		if(changesText){
			if(!verifyText(text_to_save)){
				return;//text fail validation
			}
			parameters.idpText= text_to_save.value;
		}
		if(changesLink){
			verifyLink(link_to_save);
			parameters.idpLink= link_to_save.value;
		}

		parameters.idpLang = language;
		load('Product-setIDPData',parameters,
			function(response){
				//no changes
				if(window.opener){
					if( window.opener.updateKW ){
						if(  saveDataParameter.KWID ){
							window.opener.changeKeyWord(defaultParameters.productID,saveDataParameter.KWID);
						}
						else{
							window.opener.createKeyWord(defaultParameters.productID,
									saveDataParameter.subCatIDs,
									saveDataParameter.singularFr,
									saveDataParameter.singularEn,
									saveDataParameter.singularEs,
									saveDataParameter.singularDe,
									saveDataParameter.singularIt,
									saveDataParameter.pluralFr,
									saveDataParameter.pluralEn,
									saveDataParameter.pluralEs,
									saveDataParameter.pluralDe,
									saveDataParameter.pluralIt,
									saveDataParameter.customerNote);
						}
					}
				}
				window.close();
		});
	}
}

function verifyLink(elem_to_save){
	 var url=elem_to_save.value;
	 var status = 'no';

	 if(url!=''){
		 status ='ok';
		 x=url.indexOf('http://',0);
		 y=url.indexOf('https://',0);

		 if(x==-1 && y==-1){
			 url = 'http://'+url;
			 elem_to_save.value=url;
		 }
	  }
	 return true
}

function verifyText(elem_to_save){
	elem_to_save.value = elem_to_save.value.replace(/\s*$/,""); //\s: caractère blanc
    IDPlength = elem_to_save.value.length;

    if((IDPlength < HeadGlobalJsVar_minIDPTextLength || IDPlength > HeadGlobalJsVar_maxIDPTextLength ) && IDPlength != 0){
        alert(HeadGlobalJsVar_checkLengthAlert+' '+IDPlength);
        return false;
    }
    else{
        return true ;
    }
}
