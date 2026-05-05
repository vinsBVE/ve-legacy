(function($){
$.fn.inputImage = function(settings) {

					settings = settings || {};
					options =	{	xMargin: '-210',
									deleteInputName: 'deleteLogoSociete'
								};
					var options = $.extend(options, settings);
			
					return this.each(
						function(){
							var currentName = $(this).attr('name');

							//if the rel attribute is setted on this element
							if($(this).attr('rel')!=''){
								
								//creation of the 2 little images: the delete cross and the camera (plus the hidden field used to send the deleted pictures names)
								var imgLog = $('<img src="'+$(this).attr('rel')+'" alt="" />');
								var imgSup = $('<img src="/images_'+HeadGlobalJsVar_siteId+'/2ai/btn-supp-grey.png" alt="" />');
								var imgApp = $('<img src="/images_'+HeadGlobalJsVar_siteId+'/2ai/app-photo.gif" alt="" />');
								hidden = $('<input type="hidden" name="'+options.deleteInputName+'" value="" />');
								
								//css+event declaration
								//the preview image (hidden by default then shown on the other buttons mouseover event  )
								imgLog.css({position: 'absolute', 'z-index':1, 'margin-left': options.xMargin+'px'}).hide();
								//the delete cross image 
								imgSup
									.css({cursor: 'pointer', margin:'2px'})
									//becomes red, shows the preview image
									.mouseover(
										function(){
											if(imgLog.attr('src')!=''){
												imgLog.show()
												imgSup.attr('src', '/images_'+HeadGlobalJsVar_siteId+'/2ai/btn-supp.png');
											}
										}
									)
									//turns to grey, hide the preview image
									.mouseout(
										function(){
											imgLog.hide()
											imgSup.attr('src', '/images_'+HeadGlobalJsVar_siteId+'/2ai/btn-supp-grey.png');
										}
									)
									//hide the preview image, add the clicked element name to the hidden field, hide all the other images
									.click(
										function(){
											imgLog.attr('src', '').hide();
											$('input[name='+options.deleteInputName+']').val(hidden.val()+'|'+currentName);
											imgSup.hide();
											imgApp.hide();
										}
									);
								//camera image	
								imgApp
									.css({cursor: 'help', margin:'2px', 'margin-rigth':'5px'})
									.mouseover(function(){imgLog.show();})
									.mouseout(function(){imgLog.hide()});

								//add these elements to the container (into the specified span, or before this element)
								if($('span[id=controlPanel_'+$(this).attr('id')+']').length){
									$('span[id=controlPanel_'+$(this).attr('id')+']')
										.append(imgLog)
										.append(imgSup)
										.append(imgApp)
										.append(hidden);
								}
								else{
									$(this)
										.before(imgLog)
										.before(imgSup)
										.before(imgApp)
										.after(hidden);
								}
							}
						}
					);
				}
})(jQuery);