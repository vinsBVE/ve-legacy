$(document).ready( function(){

	/* show-disable-filter-icon */
	$(".title").each( function(){
		if($(this).find(".reset-link").attr("href")){
			$(this).find(".disable-filter").show();
		}
	});

	/* see-more-results */
	$("li.resultset-more").click( function() {
		$(this).parent().find(".resultset-entry-hide, .resultset-hide").show();
		$(this).parent().find(".resultset-more").hide();
	});

	/* hide-results */
	$("li.resultset-hide").click( function() {
		$(this).parent().find(".resultset-entry-hide, .resultset-hide").hide();
		$(this).parent().find(".resultset-more").show();
		$.scrollTo($(this).parent().find(".title"),{offset:{top:-150},axis:'y',duration:800});
	});

	/* hoverize-resultset */
	$(".resultset-entry").hoverize({linkSelector:"a", defaultOverCssClass:"rolloverNoBorders"});
	$(".resultset-entry-hide").hoverize({linkSelector:"a", defaultOverCssClass:"rolloverNoBorders"});
	$(".resultset-hide").hoverize({linkSelector:"a", defaultOverCssClass:"rolloverNoBorders"});
	$(".resultset-more").hoverize({linkSelector:"a", defaultOverCssClass:"rolloverNoBorders"});

	/* hrefizer-handling */
	$(".resultset").each( function() {
		if($(this).attr("id")){
			var form = $.getForm($(this).attr("id"));
			$(this).find("a").click( function(e) {
				e.preventDefault();

                                // Si le lien possède un attribut target="_blank", on arrête l'exécution du click sur le lien.
                                if (undefined != $(this).attr('target') && '' != $(this).attr('target')) {
                                    return false;
                                } else {
                                    var postUrl = $(this).attr("href");
                                    $(form).attr("method", "POST");
                                    $(form).attr("action", postUrl);
                                    $(form).submit();
                                }
			});
		}
		else{
			$(this).find("a").hrefizer();
		}
	});

});
