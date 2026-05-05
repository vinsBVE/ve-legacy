//Objet listerner permet d'instancier une seule fois l'ecouteur
var listenerProductHover = null;
var listenerPopupToogleTradClick = null;
var listenerPopupProductDescriptionHover = null;
/*
 * productZoneTranslate
 * Customized Tiptip jquery plugin
 */

(function($){
	$.fn.productZoneTranslate = function(options) {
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
				textOrig: descriptionOrig,
				textEn: descriptionEn,
				showOrigLabel: "",
				showEnLabel: ""
		};
		var opts = $.extend(defaults, options);
		var timeout = false;
		// Setup tip tip elements and render them to the DOM
		if($("#tiptip_holder").length <= 0){
			var htmlContent = '<div id="sPopupProduct-container"><div id="sPopupProduct-popup"><div class="medium-stand-picture"><a class="standLink" href="#"><img alt="" class="image"></a></div><div class="stand-description"><a class="standLink" href="#"><p class="descriptionText"></p></a><span class="moreLink"></span><div id="toggleTradID" class="producttoggleTrad small-button" style="display: none;"><span class="labelToggle fond"></span></div></div></div><div style="clear:both;"></div></div></div>';
			var htmlContainer = $('<div id="tiptip_holder" style="max-width:'+ opts.maxWidth +';min-height:60px"></div>');
			$("body").append(htmlContainer.html(htmlContent));
		}
		// On défénit les élément du dom dont on a besoin
		var tiptip_holder = $("#tiptip_holder");
		var tiptip_content = $("#sPopupProduct-popup");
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
			tiptip_holder.find("span.labelToggle").html(opts.showEnLabel);
			tiptip_holder.find("div.producttoggleTrad").attr("id","toggleTradID_"+postIDVal);
                        tiptip_content.find("span.moreLink").html(linkMore[postIDVal]);
			tiptip_content.find("p.descriptionText").html(descriptionEn[postIDVal]);
			// Mise à jour du lien
			var standLink = tiptip_content.find("a[rel]");
			if (standLink.lenght){
				tiptip_content.find("a.standLink").attr("href",$.hrefizerDecrypt(standLink.attr("rel")));
				standLink.attr("href", $.hrefizerDecrypt(standLink.attr("rel")) );
				standLink.removeAttr("rel");
			}
			else if ("thumbnail" == opts.view) {
				standLink = currentElement.parent().parent().parent().find("div.prod-desc a:first");
				tiptip_content.find("a.standLink").attr("href",standLink.attr("href"));
				// Mise à jour de l'image
				tiptip_content.find("div.medium-stand-picture img").attr("src",currentElement.find("img").attr("src").replace("photo-p","photo-m2"));
			}
			else if ("tile" == opts.view) {
				standLink = currentElement.parent().parent().find("div.prod-title a:first");
				tiptip_content.find("a.standLink").attr("href",standLink.attr("href"));
				// Mise à jour de l'image
				tiptip_content.find("div.medium-stand-picture img").attr("src",currentElement.find("img").attr("src").replace("photo-pp","photo-m2").replace("gif","jpg"));
			}

                        // Convertion des liens hrefize.
                        tiptip_content.find('a[rel]').hrefizer();

			// Mise à jour de l'image
			tiptip_content.find("div.medium-stand-picture img").attr("alt",currentElement.find("img").attr("alt"));
		}

		/**
		 * Traduit le contenu de la div (passe du textEn => textOrig et inversement)
		 */
		function translate() {
			var labelToggleTmp = tiptip_holder.find("span.labelToggle").html();

			if(labelToggleTmp!=opts.showEnLabel) {
				tiptip_holder.find("span.labelToggle").html(opts.showEnLabel);
				tiptip_content.find("p.descriptionText").html(descriptionEn[postIDVal]);
			}
			else {
				tiptip_holder.find("span.labelToggle").html(opts.showOrigLabel);
				tiptip_content.find("p.descriptionText").html(descriptionOrig[postIDVal]);
			}
		}

		function active_tiptip(){
			viewProductZone = true;
			//opts.enter.call(this);
			replacetitle(currentElement.get(0));
			tiptip_holder.hide().removeAttr("class").css("margin","0");
                        $("."+opts.translateButton).hide();
                        if("" != descriptionOrig[postIDVal] && descriptionOrig[postIDVal]) {
                            $("."+opts.translateButton).show();}
			// Récupération de la position de l'élément survolé
			var left = parseInt(currentElement.offset()['left']);
			var width  = parseInt($("#sPopupProduct-container").outerWidth());
			var tip_w = tiptip_holder.outerWidth();
			var org_width = parseInt(currentElement.outerWidth());
			var top  = parseInt(currentElement.offset()['top']);
			var height = parseInt($("#sPopupProduct-container").outerHeight());
			var org_height = parseInt(currentElement.outerHeight());
			// Si on est sur IE6 on calcule différement la position en top et en left du bloc selon le type d'affichage
			if ( -1 != navigator.appVersion.indexOf("MSIE 6.0") ) {
				if("thumbnail" == opts.view) {
					left -= Math.round(( $("#sPopupProduct-container").width() - currentElement.parent().width() ) / 2 ) -10;
				}
			}
			else if("thumbnail" == opts.view){
				left -= Math.round(( $("#sPopupProduct-container").width() - currentElement.parent().width() ) / 2 );
				top -= Math.round((currentElement.parent().height() / 2 ));
			}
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
					var height = parseInt($("#sPopupProduct-container").outerHeight());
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
				listenerProductHover = $('.sPopupProduct').live('mouseenter mouseleave', function(event) {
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
			listenerPopupToogleTradClick = $("#tiptip_holder div.stand-description div.producttoggleTrad").live("click" ,function(event) {
				translate();
			});
		}
		// Ecouteur mouseover et mouseout sur la description du produit dans la popup
		if(null == listenerPopupProductDescriptionHover) {
			listenerPopupProductDescriptionHover = $("#tiptip_holder div.stand-description").live('mouseenter mouseleave', function(event) {
				if (event.type == 'mouseenter') {
					var postValSplitter = (tiptip_holder.find("."+opts.translateButton+":first").attr("id")).split("_");
					postIDVal = postValSplitter[1];

				}
			});
		}

	}
})(jQuery);
