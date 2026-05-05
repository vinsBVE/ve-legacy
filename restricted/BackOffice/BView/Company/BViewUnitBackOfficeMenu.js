/**
 * Retrieve data on who modify the data
 * TODO check why is it updating so much and remove the timer
 */
var isModificationUpdating = false;
function update_modification_status(){
	//check modification status only if it is the first modification
	if(	!isModificationUpdating && (
			(isClient() && $("#await_validate").is(':hidden'))
		||	(isAdmin() && $("#modification_technical").length==0)
		||	( (isOutSourcer() || isCommercial()) && $("#await_validate").is(':hidden') && $("#modification_technical").length==0)
	)){
		isModificationUpdating = true;
		get('Product-Retrieve_Modification_By',null,function(request){
			var html = getResponseHTML(request);
			var header = request.getResponseHeader('MODDETAIL').split('_');
			etat = header[0];
			profilModificateur = header[1];
			firstModifUser = header[2];

			if(isClient()){
				update_client_modfication_status(profilModificateur);
			}else if(isAdmin()){
				update_modification_display(html);
			}else{
				if(!update_client_modfication_status(profilModificateur))
					update_modification_display(html);
			}
		});
		setTimeout(function(){
			isModificationUpdating = false;
		},8000);
	}
}

function update_client_modfication_status(profilModificateur){
	if(profilModificateur == defaultParameters.droit){
		$('#await_validate').show();
		return true;
	}else{
		return false;
	}
}

function update_modification_display(html){
	block_user(etat, profilModificateur);
    if(document.getElementById("etat_fiche_technique")){
        var cadre = document.getElementById("etat_fiche_technique");
        //on vide le tableau
        var nb_ligne = cadre.rows.length;
        for(var i=0;i<nb_ligne;i++){
            cadre.deleteRow(i);
        }

        if(html){
        	var ligne = cadre.insertRow(0);
        	$('#etat_fiche_technique tr:first').append(html);
        }
    }
}

function block_user(etat, profilModificateur){
	if(document.getElementById('divBloquante')){
		with(document.getElementById('divBloquante')){
            //SI PAS DE MODIFS
			var height = $(document.body).height()+64;

			// dont want to lock kwref asso block
			if(document.getElementById('kwRef_unit_main'))
			{
				height = document.getElementById('fiche_societe').offsetHeight - document.getElementById('kwRef_unit_main').offsetHeight - 150;
                style.height = height+"px";
				if (navigator.userAgent.toLowerCase().indexOf('ie') > -1 ) height -= 15;
			}
            if(etat == '0') style.display = 'none';//on DEBLOQUE la fiche
            else{
                //SUR INTERFACE DROIT=ON
                if(isAdmin()){
                    //modificateur stagiaire, commercial ou client
                    if(etat == '2') style.display = '';//on BLOQUE la fiche
                    //sinon
                    else style.display = 'none';//on DEBLOQUE la fiche
                }
                //SUR INTERFACE STAG
                else if(isOutSourcer()||isCommercial()){
                    //si modificateur droit ON ou CLIENT
                    if(etat == '1' || (etat == '2' && !(isOutSourcer(profilModificateur)||isCommercial(profilModificateur)))) style.display = '';//on BLOQUE la fiche
                    else style.display = 'none';//on DEBLOQUE la fiche
                }
                //SUR INTERFACE CLIENT
                //pas de div de blocage sur l'interface client, mais des tests sur les valeurs
                //de etat_fiche_global et profilModificateur
            }
	  }
	}
}

function modif_Max_Product(dom){
	execute_setData(dom,dom.name,null,"company",null,function(response){
		if( getResponseHTML(response) == '1' ){
			frameMessage('info',HeadGlobalJsVar_maxProductUpdateText);
		}
	});
}

function DIHelp(IDDico){
    var WinHelp=window.open("/restricted/help.php?Text=" + IDDico,"DIHelp","toolbar=no,scrollbars=yes,location=no,directories=no,status=no,menubar=no,resizable=yes,"+centered_param(540,450));
    WinHelp.focus();
}
