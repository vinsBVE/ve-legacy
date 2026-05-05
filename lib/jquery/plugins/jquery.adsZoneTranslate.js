//Objet listerner permet d'instancier une seule fois l'ecouteur
var listenerProductHover = null;
var listenerPopupToogleTradClick = null;
var listenerPopupProductDescriptionHover = null;
/*
 * productZoneTranslate
 * Customized Tiptip jquery plugin
 */

(function($){
	$.fn.adsZoneTranslate = function(options) {
		var defaults = { 
				activation: "hover",
				keepAlive: false,
				maxWidth: "200px",
				edgeOffset: 3,
				defaultPosition: "right",
				delay: 400,
				fadeIn: 200,
				fadeOut: 200,
				attribute: "title",
				view: "tile",
				content: false, // HTML or String to fill TipTIp with
				enter: function(){},
				exit: function(){},
				translateButton: "toggleTrad",
				brand : manufacturer,
				model: model,
				textOrig: descriptionOrig,
				textEn: descriptionEn,
				showOrigLabel: "",
				showEnLabel: ""
		};
		var opts = $.extend(defaults, options);
		var timeout = false;
		// Setup tip tip elements and render them to the DOM
		if($("#tiptip_holder").length <= 0){
			var htmlContent =  '<div id="sPopupAds-container"><div id="sPopupAds-popup"><div class="medium-stand-picture"><a class="standLink" href="#"><img alt="" class="image"></a></div>';
				htmlContent += '<div class="stand-title"><a class="standLink" href="#"><p class="titleText"><strong><span class="manufacturerText"></span> </strong><span class="modelText"></span></p></a></div>';
				htmlContent += '<div class="stand-description"><a class="standLink" href="#"><p class="descriptionText"></p></a>';
				htmlContent += '<div id="toggleTradID" class="adstoggleTrad small-button" style="display: none;"><div class="labelToggle fond"></div></div></div><div style="clear:both;"></div></div></div>';
			var htmlContainer = $('<div id="tiptip_holder" style="max-width:'+ opts.maxWidth +';min-height:60px"></div>');
			$("body").append(htmlContainer.html(htmlContent));
		}
		// On défénit les élément du dom dont on a besoin
		var tiptip_holder = $("#tiptip_holder");
		var tiptip_content = $("#sPopupAds-popup");
		var tiptip_content_text = $("#tiptip_holder div.stand-description");

		// var : true pour affiche la popup, false, n'affiche pas la popup
		var viewProductZone = false;
		var currentElement = null;
		var currentElement = null;
		var postIDVal = null;

		/**
		 * Met à jour le contenu de la div (image,lien,texte) en fonction du produit survolé
		 * var elem : élément survolé
		 */		
		function replacetitle(elem) {
			var postValSplitter = (elem.name).split("_");
			postIDVal 	= postValSplitter[1];
			tiptip_holder.find("div.labelToggle").html(opts.showEnLabel);
			tiptip_holder.find("div.adstoggleTrad").attr("id","toggleTradID_"+postIDVal);
			// Mise à jour Fabriquant et model 
			tiptip_content.find("span.manufacturerText").html(manufacturer[postIDVal]);
			tiptip_content.find("span.modelText").html(model[postIDVal]);
			// Mise à jour description
			tiptip_content.find("p.descriptionText").html(descriptionEn[postIDVal]);
			// Mise à jour du lien
			var standLink = tiptip_content.find("a[rel]");
			tiptip_content.find("a.standLink").attr("href",$.hrefizerDecrypt(standLink.attr("rel")));
			// Mise à jour de l'image
			tiptip_content.find("div.medium-stand-picture img").attr("src",currentElement.find("img").attr("src").replace("annonces-pp","annonces-g").replace("gif","jpg"));
			// Mise à jour de l'image
			tiptip_content.find("div.medium-stand-picture img").attr("alt",currentElement.find("img").attr("alt"));
		}

		/**
		 * Traduit le contenu de la div (passe du textEn => textOrig et inversement)
		 */
		function translate() {
			var labelToggleTmp = tiptip_holder.find("div.labelToggle").html();

			if(labelToggleTmp!=opts.showEnLabel) {
				tiptip_holder.find("div.labelToggle").html(opts.showEnLabel);
				tiptip_content.find("p.descriptionText").html(descriptionEn[postIDVal]);
			}
			else {
				tiptip_holder.find("div.labelToggle").html(opts.showOrigLabel);
				tiptip_content.find("p.descriptionText").html(descriptionOrig[postIDVal]);
			}
		}

		function active_tiptip(){
			viewProductZone = true;
			//opts.enter.call(this);
			replacetitle(currentElement.get(0));
			tiptip_holder.hide().removeAttr("class").css("margin","0");	

			$("."+opts.translateButton).hide();
			// Récupération de la position de l'élément survolé
			var left = parseInt(currentElement.offset()['left']);
			var width  = parseInt($("#sPopupAds-container").outerWidth());
			var tip_w = tiptip_holder.outerWidth();
			var org_width = parseInt(currentElement.outerWidth());
			var top  = parseInt(currentElement.offset()['top']);
			var height = parseInt($("#sPopupAds-container").outerHeight());
			var org_height = parseInt(currentElement.outerHeight());
			var left_compare = (width + left) > parseInt($(window).width());
			if(left_compare) {
				left = Math.round(parseInt($(window).width() - width - opts.edgeOffset) );
				if ( 0 >= left) {
					left = Math.round(opts.edgeOffset + 5);
				}
			}
			tiptip_holder.css({"left": left+"px", "top": top+"px"});
			if (timeout){ clearTimeout(timeout); }
			timeout = setTimeout(function(){ 
				if(true == viewProductZone ){
					tiptip_holder.stop(true,true).fadeIn(opts.fadeIn); 
					var height = parseInt($("#sPopupAds-container").outerHeight());
					var top_compare = (top + height) > ($(window).scrollTop() + parseInt($(window).height()));
					if(top_compare) {
						var diff = (top + height) - ($(window).scrollTop() + parseInt($(window).height()));
						tmptop = top - diff;
		                if ( 0 >= tmptop) {
		                	top = Math.round(opts.edgeOffset + 5);
		                }
		                else if ( tmptop < $(window).scrollTop() ) {
		                	top = Math.round($(window).scrollTop() + opts.edgeOffset + 5);
		                }
		                else {
		                	top = tmptop;
		                }
		                tiptip_holder.css({"top": top+"px"});
		            }
				}
			}, opts.delay);
		}

		/**
		 * Désactive la popup
		 */		
		function desactive_tiptip(){
			viewProductZone = false;
			tiptip_holder.hide();
			tiptip_content.find("p.descriptionText").html('');
			tiptip_holder.find("."+opts.translateButton+":first").fadeOut(100);
		}


		if(opts.activation == "hover"){
			// Ecouteur mouseover et mouseout l'element dont on veut afficher la popup
			if (null == listenerProductHover) {
				listenerProductHover = $('.sPopupAds').live('mouseenter mouseleave', function(event) {
					if (event.type == 'mouseenter') {
						currentElement = $(this);
						active_tiptip();
						return false;
					} else {
						currentElement = $(this);
						viewProductZone = false;
						if(!opts.keepAlive){
							desactive_tiptip();
						}
					}
				});
			}
			if(opts.keepAlive){
				// Ecouteur hover sur la popup affichée
				$("#tiptip_holder").mouseleave(function() {
					viewProductZone = false;
					desactive_tiptip();
				});
			}
		}	

		// Ecouteur click sur le bouton 'Voir la traduction','Masquer la traduction'
		if(null == listenerPopupToogleTradClick) {
			listenerPopupToogleTradClick = $("#tiptip_holder div.stand-description div.adstoggleTrad").live("click" ,function(event) {
				translate();
			});		
		}
		// Ecouteur mouseover et mouseout sur la description du produit dans la popup
		if(null == listenerPopupProductDescriptionHover) {
			listenerPopupProductDescriptionHover = $("#tiptip_holder div.stand-description").live('mouseenter mouseleave', function(event) {
				if (event.type == 'mouseenter') {
					var postValSplitter = (tiptip_holder.find("."+opts.translateButton+":first").attr("id")).split("_");
					postIDVal = postValSplitter[1];
					if("" != descriptionOrig[postIDVal] && descriptionOrig[postIDVal]) {
						tiptip_holder.find("."+opts.translateButton+":first").fadeIn(100)
					}
				} else {
					tiptip_holder.find("."+opts.translateButton+":first").fadeOut(100)
				}
			});				
		}

	}
})(jQuery);
