//You need an anonymous function to wrap around your function to avoid conflict  
(function($){  
  
	//Attach this new method to jQuery  
	$.fn.extend({   
		  
		
		//This is where you write your plugin's name  
		dialogGrabber: function(options) {  
			var noDisplay = "";
			//Set the default values, use comma to separate the settings, example:  
			var defaults = {
				photoBigSuffix: 'g',
				photoSmallSuffix: 'p',
				photoPath: 'photo',
				listOfMedia: '',  
				logo : '',  
				productName : ''  ,
				dialogPoped: false,
				dialogBox: "#dialog"
			};
			var mediashow = {}; // mediashow element and attributes

			var options =  $.extend(defaults, options);  
			var o = options;

			var logMe = true;
			
			var imageLoadedOnce = false;
			
			var getDialogBox = function(actIDVal){
				//--move media data--
				if($(o.listOfMedia+" li").length<=1){
					noDisplay = "display:none;"
				}
				$(o.dialogBox).html("<div id=\'PopupProductMedia\'><table><tr><td colspan=\'2\'><table><tr><td id=\'productMediaLogo\'>"+o.logo+"</td><td id=\'productMediaName\'><div>"+o.productName+"</div></td></tr></table></td></tr><tr><td id=\'ProductMediaListArea\'><div style=\'"+noDisplay+"\' class=\'product-media\'><ul></ul></div></td><td id=\'MediaIndexArea\'><div id=\'media-index-container\'></div></td></tr></table></div>");
				$(".product-media").html($(o.listOfMedia));
				$(".product-media ul").removeClass("hidden");
				$(".product-media li").removeClass("hidden");
				//end --move media data--
				//--do this once--
				if(!o.dialogPoped) {
					$(".product-media li.photo-media img").hide();
					
					//replace thumbnail with smaller images
					$(o.listOfMedia).find("li.photo-media img")
						.each(function() {
							$(this).css("display", "inline");
						});
							
					// resize images
					$(".product-media .video-media img").width(150);
					
					o.dialogPoped = true;
				}
				//end --do this once--
						
						
				//wrap event
				mediashow.first = $(".product-media ul").find("li:first");
				mediashow.last = $(".product-media ul").find("li:last");
				$(".product-media ul")
					.each(function() {

						$(this).find("li")
							.click(function() { 
								loadImage($(this)); 
						});
						if(noDisplay==""){
						var prev = $("<div class=\'mediashow-btn mediashow-btn-prev\'>&#160;</div>")
							.click(function() {
								var element = mediashow.value.prev();
								mediashow.end = mediashow.last;
								loadImage(element);
							});
						var next = $("<div class=\'mediashow-btn mediashow-btn-next\'>&#160;</div>")
							.click(function() {
								var element = mediashow.value.next();
								mediashow.end = mediashow.first;
								loadImage(element);
							});
						}else{
							var prev = "";
							var next = "";
						}
						$("#media-index-container")
							.wrap("<div class=\'mediashow-btn-wrapper\'></div>")
							.after(prev).after(next);
					});
					
				//wrap list with event
				if($(".product-media ul").find("li").size()>1) {
					$(".mediashow-btn-wrapper").hover(function() { $(this).children(".mediashow-btn").fadeIn(200); }, function() { $(this).children(".mediashow-btn").fadeOut(200); });
				}
				if($(".product-media ."+actIDVal+"-media.AdsSelected").length>0) {
					loadImage($(".product-media ."+actIDVal+"-media.AdsSelected").addClass("highlightmedia"));
				}
				else{
					loadImage($(".product-media ."+actIDVal+"-media:first").addClass("highlightmedia"));
				}
				
				$("#media-index-container img").load(function() {
					$(o.dialogBox).dialog("option", "position", "center");
				});


				//--do on closing time--
				$(o.dialogBox).bind( "dialogclose", function(event, ui) {
					// put object back to the list from the media container only if displayed already
					if($("#media-index-container object").length>0) {
						$(mediashow.value).append($("#media-index-container object"));
						$(mediashow.value).find("object").addClass('hidden');
					}
					
					if($("#media-index-container .update-message").length>0){
						$(mediashow.value).append($("#media-index-container .update-message"));
						$(mediashow.value).find(".update-message").addClass('hidden');
					}
					
					// put back the media data to the popup wrapper
					$('#popUpDialogWrapper').html($('#popUpDialog').attr("class", "hidden"));
					$("#media-index-container").html('');
				});
				//end --do on closing time--
				
				// open
				var dialogWidth = 950;
				var orig = {width:dialogWidth+'px',height:'auto',bgiframe: true};
				$(o.dialogBox).dialog("option",orig);
				$("#dialog").parent().css("position","fixed");
				if ( -1 != navigator.appVersion.indexOf("MSIE 6.0") ) {
					$("#dialog").parent().css("position","absolute");
				}
				$("#dialog").dialog("open");
				var left = Math.round(( $(window).width() - dialogWidth ) / 2 );
				$("#dialog").parent().css("left",left);
				var top = Math.round(( $(window).height() - $("#dialog").parent().height() ) / 2 );
				$("#dialog").parent().css("top",top);
			}
			
			
			 var loadImage = function(val) {

				 if(val.length==0) {
					// show last medium instead
					val = mediashow.end;
				}

				// put object back to the list from the media container only if displayed already
				if($("#media-index-container object").length>0) {
					$(mediashow.value).append($("#media-index-container object"));
					$(mediashow.value).find("object").addClass('hidden');
				}
				
				mediashow.value = val;

				// set highlighted
				
				val.addClass("highlightmedia").siblings(".highlightmedia").removeClass("highlightmedia");

				//checks if the clicked li has object
				if(val.find("object").length==0) {
					// get the src of the bigger photo
					newphoto = $(val).find("img:first").attr("src");
					
					//newphotoG = newphoto.replace("/"+o.photoPath+"-pp/", "/"+o.photoPath+"-"+o.photoBigSuffix+"/").replace(".gif", ".jpg");
					newphotoG = newphoto.replace("/"+o.photoPath+"-"+o.photoSmallSuffix+"/", "/"+o.photoPath+"-"+o.photoBigSuffix+"/");
					// set the img in a container
					// the width of popup is 950px and image is approx 700px to prevent overflow in IE.
					// good height is 600px for images
					$("#media-index-container").html("<img id=\"media-index-photo\" class=\"hidden\" src=\"" + newphotoG + "\" />");							
					$("#media-index-container").prepend("<div class=\"loading2\">loading....</div>");

					$("#media-index-photo")
						.load(function(){
							imageLoadedOnce = true;
							processImage(this);
						})
						.attr("src", newphotoG);

					if($(".loading2").length > 0 && imageLoadedOnce){
						processImage("#media-index-photo");
					}		
				}
				
				//its a video
				else {
 
					// get the object from the list
					$("#media-index-container").html($(val).find("object:first").html());
					$("#media-index-container img").hide();
					$("#media-index-container object").removeClass('hidden').show();
					
					if (logMe == true) {
						logMe = false;
						var url = "/ajax/ajaxLogVideoViewed.xml";
						var params = {
								lastVisiteId : lastVisiteId,
								companyId : companyId,
								videoId : videoId
						};
						var callback = function(html){
						};
						$(this).ajaxer(url, params, callback);
					}
				}

				if($("#showMessage").val() == '1') {
					$("#media-index-container").html($(val).find(".update-message"));
					$("#media-index-container object").hide();
					$("#media-index-container img").hide();
					$("#media-index-container").find(".update-message").removeClass('hidden').show();
				}
			};
			
			var processImage  = function(element){
				$(element).css("height", "auto");
				$(element).css("width", "auto");
				
				/*var ratio = 1;
				// new logic. use ratios. define container dimensions as max.
				var containerWidth = '750'; // we know this from back calculation
				var containerHeight = '650'; // container size is fixed
				var imageMaxHeight = '600';
				var imageMaxWidth = '700';
				// deprecated #1485 ~ no html resizing on image
				resizeTheImage($(this), $(this).height(), $(this).width(), imageMaxHeight, imageMaxWidth);*/
				
				$(".loading2").remove();
				$(element).fadeIn(200);
				$(element).find("img").show(); // this was added to enable image shown on IE 8
				
				// reset the dialog position when image is fully loaded
				$(o.dialogBox).dialog("option", "position", "center");
			}
			
			/*// deprecated #1485 ~ no html resizing on image
			var resizeTheImage = function(img, currH, currW, reqH, reqW) {
				if(currH>reqH) {
					newHeight = reqH;
					newWidth = (currW * newHeight)/currH;
					if(newWidth>reqW || newHeight>reqH) {
						resizeTheImage(img, newHeight, newWidth, reqH, reqW);
					}
					else {
						img.css("height", newHeight);
						img.css("width",newWidth);
					}
				}
				else if(currW>reqW) {
					newWidth = reqW;
					newHeight = (newWidth*currH)/currW;
					if(newHeight>reqH || newWidth>reqW) {
						resizeTheImage(img, newHeight, newWidth, reqH, reqW);
					}
					else {
						img.css("width", newWidth);
						img.css("height", newHeight);				
					}
				}
			}*/
			
			var positionCenter = function(box) {
				thisDialog = $(box).parent();
				
				var wnd = $(window), doc = $(document),
					pTop = doc.scrollTop(), pLeft = doc.scrollLeft(),
					minTop = pTop;

				pLeft += (wnd.width() - thisDialog.outerWidth()) / 2;
				pTop += (wnd.height() - thisDialog.outerHeight()) / 2;
				
				// prevent the dialog from being too high (make sure the titlebar
				// is accessible)
				pTop = Math.max(pTop, minTop);
				thisDialog.css({top: pTop, left: pLeft});
			}


			//Iterate over the current set of matched elements  
			return this.click( function(e){
				e.preventDefault();

				// get the id
				var actValSplitter = (this.id).split("_");
				var actIDVal 		= actValSplitter[1];

				if($("li."+actIDVal+"-media").length == 0) {
					return false;
				}

				getDialogBox(actIDVal);
			});  
		}  
	});  
	  
//pass jQuery to the function,   
//So that we will able to use any valid Javascript variable name   
//to replace "$" SIGN. But, we'll stick to $ (I like dollar sign: ) )         
})(jQuery);
