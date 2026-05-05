//You need an anonymous function to wrap around your function to avoid conflict  
(function($){  
  
	//Attach this new method to jQuery  
	$.fn.extend({   
		  
		//This is where you write your plugin's name  
		formatProductWithSeparator: function(options) {  
			this_class = $(this).attr("class");
		
			var thumbnail_count = {};
		
			var top_counter = 0;
			this.children().each(function(){ 
				thumbnail_count[top_counter] = parseInt($(this).find(".product-thumbnail").length);
				top_counter++;
			});

			var thumb_total = 0;
			var top_counter = 0;
			this.children().each(function(){ 

				var _current 	= $(this);
				var this_parent = $(this).parent();

				if(thumbnail_count[top_counter]!=0 && thumbnail_count[top_counter]!=1 && thumbnail_count[top_counter]<=3) {
					if(thumbnail_count[top_counter]==2 && thumbnail_count[top_counter+1]==1) {
						_current.appendTo(this_parent);
						thumb_total = thumb_total+thumbnail_count[top_counter];
					}
					else if(_current.next().attr("class")!="product-line-separator"){
						_current.add("<div class=\'product-line-separator\'></div>").appendTo(this_parent);
						thumb_total = 0;
					}
					else {
						_current.appendTo(this_parent);
					}
				}
				else
				if(thumbnail_count[top_counter]==1 && thumbnail_count[top_counter+1]!=1 && thumbnail_count[top_counter+1]!=0 && _current.next().attr("class")!="product-line-separator") {
					_current.add("<div class=\'product-line-separator\'></div>").appendTo(this_parent);
					thumb_total = 0;
				}
				else
				if(thumbnail_count[top_counter]==1) {
					thumb_total = thumb_total+1;
					if((thumb_total==3 || thumbnail_count[top_counter+1]==0) && _current.next().attr("class")!="product-line-separator") {
						_current.add("<div class=\'product-line-separator\'></div>").appendTo(this_parent);
						thumb_total = 0;
					}
					else {
						_current.appendTo(this_parent);
					}
				}
				else
				if(thumbnail_count[top_counter]>3 && $(this).find(".clear").length==0) {
					var hiddenCounter = 0;
					var hiddenParentName = "";

					$(this).find(".hiddenProductList .clear").remove();
					$(this).find(".resultset-products-list .product-thumbnail").each(function(){ 

						hiddenParentName = $(this).parent().attr("class");
						hiddenCounter++;

						if(hiddenCounter%3 == 0 || hiddenCounter==thumbnail_count[top_counter]) {
							if($(this).next().attr("class")=="hiddenProductList") {
								$(this).next().prepend("<div class=\'clear\'></div>");
							}
							else
							if($(this).next().attr("class")!="clear") {
								$(this).add("<div class=\'clear\'></div>").appendTo($(this).parent());
							}
						}
						else if(hiddenParentName=="hiddenProductList") {
							$(this).appendTo($(this).parent());
						}
					});
					_current.appendTo(this_parent);
				}
				else {
					_current.appendTo(this_parent);
				}
				top_counter++;
			});
		}
	});  
	  
//pass jQuery to the function,   
//So that we will able to use any valid Javascript variable name   
//to replace "$" SIGN. But, we'll stick to $ (I like dollar sign: ) )         
})(jQuery);