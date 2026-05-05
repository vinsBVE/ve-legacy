var StatsImgList = {

		nbBlocVisibilite			: 0 , // Nombre de bloc dans le bloc Visibilite
		nbBlocVisites    			: 0 , // Nombre de bloc dans le bloc Visites
		nbBlocTraffic 				: 0 , // Nombre de bloc dans le bloc Traffic
		nbBlocDemandes  			: 0 , // Nombre de bloc dans le bloc Demandes
		nbBlocOthers    			: 0 , // Nombre de bloc dans le bloc Others

		blocVisibilite 				: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocVisibilite 
		blocCamVisibilite 			: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocCamVisibilite
		blocVisitesTrueAll	 		: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocVisitesTrueAll
		blocProduits 				: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocProduits 
		blocCatalogues 				: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocCatalogues
		blocCommPresse 				: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocCommPresse
		blocSalon 			  	 	: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocSalon
		blocCamVisParContinent 		: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocCamVisParContinent
		blocCamVisParPays 			: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocCamVisParPays
		blocTrafficContinent 		: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocTrafficContinent
		blocTrafficCountry 			: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocTrafficCountry
		blocTraffic 				: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocTraffic
		blocTrafficLogo 			: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocTrafficLogo
		blocTrafficProduits 		: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocTrafficProduits
		blocTrafficNews 			: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocTrafficNews
		blocTrafficBanner 			: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocTrafficBanner
		blocDemandes 				: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocDemandes
		blocDemandeDevis 			: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocDemandeDevis
		blocDemandeDoc 				: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocDemandeDoc
		blocDemandeWhere 			: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocDemandeWhere
		blocDemandeTel 				: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocDemandeTel
		blocCamDemandesDNOParPays 	: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocCamDemandesDNOParPays
		blocCamDemandesParPays 		: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocCamDemandesParPays
		blocHistoDemandesDNOParPays : null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocHistoDemandesDNOParPays
		blocCamProPar	 			: null, // Tableau contenant le fichier php pour l'ajax , les paramètres et le bloc div concerné pour le bloc blocCamProPar

		printBlocVisibilite			: false , // indique si le bloc Visibilite est affiché false pour non et true pour oui
		printBlocVisites    		: false , // indique si le bloc Visites est affiché false pour non et true pour oui
		printBlocTraffic 			: false , // indique si le bloc Traffic est affiché false pour non et true pour oui
		printBlocDemandes  			: false , // indique si le bloc Demandes est affiché false pour non et true pour oui
		printBlocOthers    			: false , // indique si le bloc Others est affiché false pour non et true pour oui
		
		timer 						: 0, // Timer permettant de déclancher un bloc si le précédent n'a toujours pas fini de charger
		stopTimer 					: false, // Timer permettant de déclancher un bloc si le précédent n'a toujours pas fini de charger
		
		/**
		 * Initialisation des blocs 
		 **/
		init : function()  
		{  
			$("#titleVisib").addClass('hide');
			$("#CorpsVisib").addClass('hide');
			$("#titleVis").addClass('hide');
			$("#CorpsVis").addClass('hide');
			$("#titleTraffic").addClass('hide');
			$("#CorpsTraffic").addClass('hide');
			$("#titleDem").addClass('hide');
			$("#CorpsDem").addClass('hide');
			$("#blockOthersStats").addClass('hide');
		},
		/**
		 * Affichage des blocs visibilités 
		 **/
		getBigBlocVisibilite : function()  
		{  
			if(false == StatsImgList.printBlocVisibilite){
				StatsImgList.printBlocVisibilite = true;			
				$("#titleVisib").removeClass('hide');
				$("#CorpsVisib").removeClass('hide');
				// Récupération du lien vers l'image pour la courbe de visibilité
				if(StatsImgList.blocVisibilite){
					StatsImgList.getBloc(StatsImgList.blocVisibilite, 'StatsImgList.getBigBlocTraffic()','StatsImgList.nbBlocVisibilite -=1','StatsImgList.nbBlocVisibilite');
				}
				// Récupération du lien vers l'image pour le camembert de visibilité
				if(StatsImgList.blocCamVisibilite){
					StatsImgList.getBloc(StatsImgList.blocCamVisibilite, 'StatsImgList.getBigBlocTraffic()','StatsImgList.nbBlocVisibilite -=1','StatsImgList.nbBlocVisibilite');
				}
			}
		},
		/**
		 * Affichage des blocs visites 
		 **/
		getBigBlocVisites : function()  
		{  
			if(false == StatsImgList.printBlocVisites){
				StatsImgList.printBlocVisites = true;
				$("#titleVis").removeClass('hide');
				$("#CorpsVis").removeClass('hide');
				// Récupération du lien vers l'image pour la courbe de l'ensemble des visites
				if(StatsImgList.blocVisitesTrueAll){
					StatsImgList.getBloc(StatsImgList.blocVisitesTrueAll, '','StatsImgList.nbBlocVisites -=1','StatsImgList.nbBlocVisites');
				}
				// Récupération du lien vers l'image pour la courbe des visites produits
				if(StatsImgList.blocProduits){
					StatsImgList.getBloc(StatsImgList.blocProduits, '','StatsImgList.nbBlocVisites -=1','StatsImgList.nbBlocVisites');
				}
				// Récupération du lien vers l'image pour la courbe des visites catalogues PDF
				if(StatsImgList.blocCatalogues){
					StatsImgList.getBloc(StatsImgList.blocCatalogues, '','StatsImgList.nbBlocVisites -=1','StatsImgList.nbBlocVisites');
				}
				// Récupération du lien vers l'image pour la courbe des visites communiqués de presse
				if(StatsImgList.blocCommPresse){
					StatsImgList.getBloc(StatsImgList.blocCommPresse, '','StatsImgList.nbBlocVisites -=1','StatsImgList.nbBlocVisites');
				}
				// Récupération du lien vers l'image pour la courbe des visites Salon
				if(StatsImgList.blocSalon){
					StatsImgList.getBloc(StatsImgList.blocSalon, '','StatsImgList.nbBlocVisites -=1','StatsImgList.nbBlocVisites');
				}
				// Récupération du lien vers l'image pour le camembert de repartition des visiteurs par continent
				if(StatsImgList.blocCamVisParContinent){
					StatsImgList.getBloc(StatsImgList.blocCamVisParContinent, '','StatsImgList.nbBlocVisites -=1','StatsImgList.nbBlocVisites');
				}
				// Récupération du lien vers l'image pour le camembert de repartition des visiteurs par pays
				if(StatsImgList.blocCamVisParPays){
					StatsImgList.getBloc(StatsImgList.blocCamVisParPays, '','StatsImgList.nbBlocVisites -=1','StatsImgList.nbBlocVisites');
				}				
			}
		},		
		/**
		 * Affichage des blocs traffics
		 **/
		getBigBlocTraffic : function()  
		{  
			if(false == StatsImgList.printBlocTraffic){
				StatsImgList.printBlocTraffic = true;			
				$("#titleTraffic").removeClass('hide');
				$("#CorpsTraffic").removeClass('hide');
				// Récupération du lien vers l'image pour le camembert du nombre de clics par continent
				if(StatsImgList.blocTrafficContinent){
					StatsImgList.getBloc(StatsImgList.blocTrafficContinent, 'StatsImgList.getBigBlocDemandes()','StatsImgList.nbBlocTraffic -=1','StatsImgList.nbBlocTraffic');
				}
				// Récupération du lien vers l'image pour le camembert du nombre de clics par pays
				if(StatsImgList.blocTrafficCountry){
					StatsImgList.getBloc(StatsImgList.blocTrafficCountry, 'StatsImgList.getBigBlocDemandes()','StatsImgList.nbBlocTraffic -=1','StatsImgList.nbBlocTraffic');
				}
				// Récupération du lien vers l'image pour la courbe du nombre de clics
				if(StatsImgList.blocTraffic){
					StatsImgList.getBloc(StatsImgList.blocTraffic, 'StatsImgList.getBigBlocDemandes()','StatsImgList.nbBlocTraffic -=1','StatsImgList.nbBlocTraffic');
				}
				// Récupération du lien vers l'image pour la courbe du nombre de clics par catalogues PDF
				if(StatsImgList.blocTrafficLogo){
					StatsImgList.getBloc(StatsImgList.blocTrafficLogo, 'StatsImgList.getBigBlocDemandes()','StatsImgList.nbBlocTraffic -=1','StatsImgList.nbBlocTraffic');
				}
				// Récupération du lien vers l'image pour la courbe du nombre de clics par logo
				if(StatsImgList.blocTrafficProduits){
					StatsImgList.getBloc(StatsImgList.blocTrafficProduits, 'StatsImgList.getBigBlocDemandes()','StatsImgList.nbBlocTraffic -=1','StatsImgList.nbBlocTraffic');
				}
				// Récupération du lien vers l'image pour la courbe du nombre de clics par news
				if(StatsImgList.blocTrafficNews){
					StatsImgList.getBloc(StatsImgList.blocTrafficNews, 'StatsImgList.getBigBlocDemandes()','StatsImgList.nbBlocTraffic -=1','StatsImgList.nbBlocTraffic');
				}
				// Récupération du lien vers l'image pour la courbe du nombre de clics par bannières
				if(StatsImgList.blocTrafficBanner){
					StatsImgList.getBloc(StatsImgList.blocTrafficBanner, 'StatsImgList.getBigBlocDemandes()','StatsImgList.nbBlocTraffic -=1','StatsImgList.nbBlocTraffic');
				}
			}
		},
		/**
		 * Affichage des blocs demandes 
		 **/
		getBigBlocDemandes : function()  
		{  
			if(false == StatsImgList.printBlocDemandes){
				StatsImgList.printBlocDemandes = true;	
				$("#titleDem").removeClass('hide');
				$("#CorpsDem").removeClass('hide');
				// Récupération du lien vers l'image pour la courbe des demandes
				if(StatsImgList.blocDemandes){
					StatsImgList.getBloc(StatsImgList.blocDemandes, 'StatsImgList.getBlocOthers()','StatsImgList.nbBlocDemandes -=1','StatsImgList.nbBlocDemandes');
				}
				// Récupération du lien vers l'image pour la courbe des demandes détaillées devis
				if(StatsImgList.blocDemandeDevis){
					StatsImgList.getBloc(StatsImgList.blocDemandeDevis, 'StatsImgList.getBlocOthers()','StatsImgList.nbBlocDemandes -=1','StatsImgList.nbBlocDemandes');
				}
				// Récupération du lien vers l'image pour la courbe des demandes détaillées docs
				if(StatsImgList.blocDemandeDoc){
					StatsImgList.getBloc(StatsImgList.blocDemandeDoc, 'StatsImgList.getBlocOthers()','StatsImgList.nbBlocDemandes -=1','StatsImgList.nbBlocDemandes');
				}
				// Récupération du lien vers l'image pour la courbe des demandes détaillées where
				if(StatsImgList.blocDemandeWhere){
					StatsImgList.getBloc(StatsImgList.blocDemandeWhere, 'StatsImgList.getBlocOthers()','StatsImgList.nbBlocDemandes -=1','StatsImgList.nbBlocDemandes');
				}
				// Récupération du lien vers l'image pour la courbe des demandes détaillées téléphone
				if(StatsImgList.blocDemandeTel){
					StatsImgList.getBloc(StatsImgList.blocDemandeTel, 'StatsImgList.getBlocOthers()','StatsImgList.nbBlocDemandes -=1','StatsImgList.nbBlocDemandes');
				}
			}	
		},
		/**
		 * Affichage des autres blocs
		 **/
		getBlocOthers : function()  
		{  
			if(false == StatsImgList.printBlocOthers){
				StatsImgList.printBlocOthers = true;				
				$("#blockOthersStats").removeClass('hide');
				// Récupération du lien vers l'image pour le camembert de repartition des DNT par pays
				if(StatsImgList.blocCamDemandesDNOParPays){
					StatsImgList.getBloc(StatsImgList.blocCamDemandesDNOParPays, 'StatsImgList.getBigBlocVisites()','StatsImgList.nbBlocOthers -=1','StatsImgList.nbBlocOthers');
				}
				// Récupération du lien vers l'image pour le camembert de repartition des demandes par pays
				if(StatsImgList.blocCamDemandesParPays){
					StatsImgList.getBloc(StatsImgList.blocCamDemandesParPays, 'StatsImgList.getBigBlocVisites()','StatsImgList.nbBlocOthers -=1','StatsImgList.nbBlocOthers');
				}
				// Récupération du lien vers l'image pour l'histogramme de repartition des DNT par pays
				if(StatsImgList.blocHistoDemandesDNOParPays){
					StatsImgList.getBloc(StatsImgList.blocHistoDemandesDNOParPays, 'StatsImgList.getBigBlocVisites()','StatsImgList.nbBlocOthers -=1','StatsImgList.nbBlocOthers');
				}
				// Récupération du lien vers l'image pour le camembert de repartition entre particuliers et professionnel
				if(StatsImgList.blocCamProPar){
					StatsImgList.getBloc(StatsImgList.blocCamProPar, 'StatsImgList.getBigBlocVisites()','StatsImgList.nbBlocOthers -=1','StatsImgList.nbBlocOthers');
				}
			}
		},		
		/**
		 * Petmet d'afficher un bloc
		 * @ (array) blockInfos information sur le bloc : url , params , element du dom concerné
		 * @ (string) nextBlock block suivant à afficher
		 * @ (string) action à affectuer
		 * @ (string) attrBlock attribut associé au bloc
		 **/
		getBloc : function( blockInfos, nextBlock, action, attrBlock)  
		{  
			$.ajax({
				type: "GET",
				url:blockInfos[0].url,
				data: blockInfos[0].params,
				success: function(response){
					$("#"+ blockInfos[0].blockDiv + " img").attr("src",response);
				},
				complete: function(){
					action = eval(action);
					nbBloc = eval(attrBlock);
					if(0 == nbBloc){
						eval(nextBlock);
					}
				}
			});			 
		}	

}

$(document).ready(function() {
	StatsImgList.init();
	StatsImgList.getBigBlocVisibilite();
	//Timer permettant de lancer l'affichage des autres blocs si le précédent prend du temps à s'afficher
	$("div.detailsGraphes").everyTime(5000,"StatsImgList",function(i) {
		StatsImgList.timer +=1;
		if(0 != StatsImgList.nbBlocVisibilite && StatsImgList.timer == 1){
			StatsImgList.getBigBlocTraffic();
		}
		else if(0 != StatsImgList.nbBlocTraffic && StatsImgList.timer == 3){
			StatsImgList.getBigBlocDemandes();
		}
		else if(0 != StatsImgList.nbBlocDemandes && StatsImgList.timer == 5){
			if(0 != StatsImgList.nbBlocOthers){
				StatsImgList.getBlocOthers();
			}
			else{
				StatsImgList.getBigBlocVisites();
				StatsImgList.stopTimer = true;
			}
		}
		else if(0 != StatsImgList.nbBlocOthers && StatsImgList.timer == 7){
			StatsImgList.getBigBlocVisites();
			StatsImgList.stopTimer = true;
		}
		else if(true == StatsImgList.printBlocDemandes && 0 == StatsImgList.nbBlocOthers && false == StatsImgList.printBlocVisites){
			StatsImgList.getBigBlocVisites();
			StatsImgList.stopTimer = true;
		}
		
		if(true == StatsImgList.stopTimer){
			$("div.detailsGraphes").stopTime("StatsImgList");
			$("#ajaxload").remove();
		}
	}); 
});
