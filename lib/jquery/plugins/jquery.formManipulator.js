/**
 * Create/Update hidden HTML form
 */
(function($){
	
	$.redirect = function(url, newPage){
		var f = $.getForm('redirectForm');
		// reset the form, cause it's used many times with different conditions
		f.innerHTML = '';
		if(newPage){
			f.setAttribute('target', '_blank');
		}

		if(url.match(/\?/)){
			var i;
			var urlSubLength = url.indexOf('?');
			var fullParams = url.substring(urlSubLength+1);
			var params = fullParams.split('&');
			for(i in params){
				if(params[i].match('=')){
					var splittedParam = params[i].split('=');
					$(f).setInput(splittedParam[0], splittedParam[1]);
				}
				else{
					$(f).setInput(params[i], '');
				}
			}			
			url = url.substring(0, urlSubLength);
			f.setAttribute('method', 'get');
		}else{
			f.setAttribute('method', 'post');
		}
		
		f.setAttribute('action', url);
		f.submit();
	};

	/**
	 * Return a HTML form element according to the given name, create and add it if it doesn't exists
	 * @param String formName
	 * @return HTMLFormElement
	 */
	$.getForm = function(formName){
		if(formName.length > 0){
			var formsList = $.find('form[name='+formName+']');
			if(formsList.length > 1){
				//More than one form with the given name => ERROR
				//@todo
				console.log('WARNING : this page contains '+formsList.length+' forms where name='+formName);
			}
			else{
				if(formsList.length == 0){
					//Create the form
					$(document.body).append($('<form name="'+formName+'" method="post" action="'+window.location.href+'"></form>'));
				}
				return $.find('form[name='+formName+']')[0];
			}
		}
	};
	
	/**
	 * Update (or create) a hidden input in the HTML form
	 * @param String inputName
	 * @param mixed inputValue
	 */
 	$.fn.setInput = function(inputName, inputValue){
		return this.each( function(){
			if(inputName.length > 0){
				if(this.tagName == 'FORM'){
					var inputsList = $(this).find('input[name='+inputName+']');
					if(inputsList.length > 1){
						//More than one input with the given name => ERROR
						//@todo
						console.log('WARNING : the "'+formName+'" form contains '+inputsList.length+' forms where name = "'+inputName+'"');
					}
					else{
						if(inputsList.length == 0){
							//Create the input
							$(this).append($('<input type="hidden" name="'+inputName+'" />').val(inputValue));
						}
						else{
							//Update the input
							var input = inputsList[0];
							$(input).val(inputValue);
						}
					}
				}
			}
		});
	};
})(jQuery);