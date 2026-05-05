(function($){
$.fn.regexpToCss = function(settings) {
					settings = settings || {};
					options = {
						//la regexp
						regExp: /.*/, 	// String
						//Classe par defaut
						matchingCssClass: 'regexpToCss-Match',// String
						notMatchingCssClass: 'regexpToCss-DontMatch',// String
						//Evenement associe
						testEvent: 'keyup'//string
					};
					var options = $.extend(options, settings);
					return this.each(
						function(){
							//Quand le curseur survole un élément
							$(this).bind(	options.testEvent,
											function(e){
												if($(this).val().match(options.regExp)){
													$(this).addClass(options.matchingCssClass);//modifie la classe
													$(this).removeClass(options.notMatchingCssClass);//modifie la classe
												}
												else{
													$(this).removeClass(options.matchingCssClass);//modifie la classe
													$(this).addClass(options.notMatchingCssClass);//modifie la classe
												}
											}
							);
						}
					);
				}
})(jQuery);
