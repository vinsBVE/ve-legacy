(function($) {
	$.fn.hrefizer = function(cryptedUrlAttributeName) {

		var events = "mouseover focus";
		var _attribute = cryptedUrlAttributeName ? cryptedUrlAttributeName : 'rel';

		return this.each(
			function(){
			   var f = function(){
					var $$=$(this);
					if($$.attr(_attribute)!='' && typeof $$.attr(_attribute)!='undefined'){ //when the plugin is called more than one time (it shall not) the _attribute existence must be checked
						//url decryption
						var _href = $.hrefizerDecrypt($$.attr(_attribute));
						//remove the event listener(s)
						$$.attr("href",_href).unbind(events,f);
						//remove the url storage attribute
						$$.removeAttr(_attribute);
					}
				}
				$(this).bind(events,f);
			}
		);
	};

	$.hrefizer = function(cryptedUrlAttributeName){
		$('a[rel]').hrefizer(cryptedUrlAttributeName);
	}

	$.hrefizerDecrypt = function(cryptedUrl){
            var slug;

            slug = cryptedUrl.split("!").reverse();
            for (var s in slug) {
                slug[s] = decodeURIComponent(slug[s]);
            }

            return slug.join("").replace(/\|/g, "/").replace(/@/g, ".").replace(/\$/g, "&");
	}
})(jQuery);