//You need an anonymous function to wrap around your function to avoid conflict  
(function($){  
  
	//Attach this new method to jQuery  
	$.fn.extend({   
		  
		//This is where you write your plugin's name  
		imageSwitch: function(newPhotoSize) {
  
			$(this).hide();
			
			var getPhotoSize = function(name, pagetype){
				return name.replace("/", "").replace(pagetype+"-", "").replace("/", "");
			}
			$(this).each( function(e){

				var folders = {
					photo: '/photo-(b|g|p|pp|m)/',
					press: '/press-(b|g|p|pp|m)/',
					annonces: '/annonces-(pp|b|g|p)/'
				};
				
				var photoExtension = {
					photo : {'b':'jpg', 'g':'jpg', 'p':'jpg', 'pp':'gif', 'm':'jpg'},
					press : {'b':'jpg', 'g':'jpg', 'p':'jpg', 'pp':'gif', 'm':'jpg'},
					annonces : {'b':'jpg', 'g':'jpg', 'p':'jpg', 'pp':'jpg'}
				};
				
				currentphoto = $(this).attr("src");

				var re_prod = new RegExp(folders.photo);
				var re_news = new RegExp(folders.press);
				var re_ad = new RegExp(folders.annonces);

				phrase = "";

				// products
				if(currentphoto.match(re_prod)!=null) {
					folderName = 'photo';
					phrase = currentphoto.match(re_prod);
				}
				
				//news
				else if(currentphoto.match(re_news)!=null) {
					folderName = 'press';
					phrase = currentphoto.match(re_news);
				}
				
				//ads
				else if(currentphoto.match(re_ad)!=null) {
					folderName = 'annonces';
					phrase = currentphoto.match(re_ad);
				}

				if(phrase!="") {
					photoSize = getPhotoSize(phrase[0], folderName);
					
					currentExt = photoExtension[folderName][photoSize];
					newExt = photoExtension[folderName][newPhotoSize];

					newPhoto = currentphoto.replace("/"+folderName+"-"+photoSize+"/", "/"+folderName+"-"+newPhotoSize+"/").replace("."+currentExt, "."+newExt);
					$(this).attr("src", newPhoto);
				}
				
				$(this).show();
			}); 
		}  
	});  
	  
//pass jQuery to the function,   
//So that we will able to use any valid Javascript variable name   
//to replace "$" SIGN. But, we'll stick to $ (I like dollar sign: ) )         
})(jQuery);
