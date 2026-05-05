/**
 * getCheckedProducts() returns the ID of the products which are selected with the checkbox
 * @return int[]
 */
function getCheckedProducts(){
	var selectedProducts = [];
	$('[name="productSelection"]:checked').each(function() {
		selectedProducts.push($(this).val());
	});
	return selectedProducts;
}

/**
 * moveToGroup() sends an ajax request to move selected products to an existing group
 * this function will open a group selection popup if the groupID is empty
 * @param int groupID
 */
function moveToGroup(groupID){
	if( defaultParameters.containerType == 'Group' ){
		if( (productIDs = getCheckedProducts()).length > 0 ){
			if( groupID ){
				load('Product-moveToGroup',{groupID:groupID,productIDs:productIDs.join(',')},
					function(request){
						frameHTML();
						refresh_view(request.getResponseHeader('containerIDs').split(','));
					}
				);
			}
			else{
				load('Product-GroupDialog',null);
			}
		}
		else{
			frameMessage('warning',HeadGlobalJsVar_selectionEmpty);
		}
	}
	else{
		frameMessage('warning',HeadGlobalJsVar_groupOnly);
	}
}

/**
 * saveCompanyInfo() will save the date of changes
 * @param action
 * 	0 => ED+Mail (on)
 * 	2 => Save (on)
 * 	3 => Save All updates (stag)
 *  4 => Launch Doublon Panel
 */
function saveCompanyInfo(action){
	switch(action){
		case 0:
		case 2:
			popup('FicheSociete_ValideFSCache.php?action='+action
				+'&type_valide=cache'
				+'&aspiration_idp=0'
				+'&enreg=0'
				+'&majDate='+(document.getElementById("majDateBox").checked?"1":"0")
				+'&MAJ2010='+(document.getElementById("maj2010Box").checked?"1":"0")
				+'&=Publication'+(HeadGlobalJsVar_StatutCom?'1':'0')
			);
		break;
		case 3:
			frameMessage('loading');
			get("Product-ValidOutSourcer");
		break;
	}
}

/**
 * Used with saveCompanyInfo
 * @param action refer to saveCompanyInfo's action
 * @return
 */
function prior_to_saveCompanyInfo(action){
	// ISS#2300 - Interface droit=stag - bouton de validation ne marche plus
	// Correction du bug sur la page droit=stag ce reportant sur la page droit=on
	// Vérifier si le checkbox à l'id=majDateBox existe dans le dom
	// Si cela n'est pas le cas on initialise par défaut
	if(!document.getElementById("majDateBox")) {
		majDateBox = 0;
	}
	// Sinon on récupére sa valeur
	else {
		majDateBox = document.getElementById("majDateBox").checked?1:0;
	}
	load('Product-validateOrderIfNoModification',{'setLastContentUpdateDate':majDateBox},
		function(response){
			if( getResponseHTML(response) == "1" ){
				frameMessage();
				frameMessage('loading',HeadGlobalJsVar_order);
				setTimeout(frameMessage,1000);
				popup('productBackOffice.php?popup=Doublon&reaction='+action,950,800);
			} else {
				load('Product-VerifyPopulatedData',null,
						function(request){
                            // #DefParam appel Ajax de vérification des doublons.
							load("Product-hasDuplicateValuesProduct",null,function(response){
								if( getResponseHTML(response) == "1" ){
									popup('productBackOffice.php?popup=Doublon&reaction='+action,950,800);
								} else {
									saveCompanyInfo(action);
								}
							});
						},
						function(request){
                            // Récupère le message d'erreur à afficher.
							var productID = request.getResponseHeader('productIDAffected');
							frameMessage();
                            // Affiche le message d'erreur.
							frameMessage('error',getResponseHTML(request) + ' - ' + productID);
                            // Scroll vers le bon produit.
                            $('#product_'+productID).scrollIntoView(true);
						}
					);
			}
		});
}

function updateDuplicateValues(product_id, value, color, scrollIntoView){
	if($('#product_'+product_id).hasClass('product_detail')){
		if($('#product_doublon_'+product_id).length!=0){
			$('#product_doublon_'+product_id).css('color',color);
			$('#product_doublon_'+product_id).html("!!"+value+"!!");
		}

		if(scrollIntoView){
			$('#product_'+product_id)[0].scrollIntoView(true);
		}
	}
}

/**Focus on product and change to detail view
 * For Child window to call use in restricted/productBackOffice?doublon
 *
 * @param product_id
 * @param value
 * @param color
 * @return
 */
function doublon_focus(product_id ,value, color){
	if($('#product_'+product_id).length==0)
		alert("Product does not exists!");

	if($('#product_'+product_id).hasClass('product_detail')){
		updateDuplicateValues(product_id, value, color, true);
	}else{
		//find subcat id
		var subcatid = $('#product_'+product_id).parents('.product_list').attr('id').split('_');
		subcatid = subcatid[1];

		var htmlfieldtoreplace = function(html) {
			$("#bog_" + subcatid).replaceWith(html);
			updateDuplicateValues(product_id, value, color, true);
		};

		getProductContainer(subcatid, defaultParameters.containerType, 'detail', check_orderby_mode(subcatid),false, htmlfieldtoreplace);
	}
}

/**
 * Check that all products are correctly populated
 * @param action
 * @return
 */
function checkMandatoryField(action){
	load('Product-VerifyPopulatedData',null,
			function(request){
				saveCompanyInfo(action);
			},
			function(request){
				var productID = request.getResponseHeader('productIDAffected');
				$('#product_'+productID)[0].scrollIntoView(true);
				frameMessage();
				frameMessage('error',getResponseHTML(request));
			}
	);
}

/**
 * FlushMedia of company
 * @param companyId
 * @return
 */
function flushMedia(companyId){
	$.ajax({
		type: "POST",
		url:'/private/ajax/flushMediaOfCompany.php',
		data: {company : companyId},
		success: function(response){
			frameMessage('info','Le demande de flush des medias pour la société ' + companyId + ' a bien été pris en compte !');
		},
		error: function(response){
			frameMessage('error','Une erreur c\'est produite !');
		}
	});
}
