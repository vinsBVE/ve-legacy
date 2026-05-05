var oldstyle =new Array();
var helpshow = false;
(function($){
	$.fn.showhelpzone = function(settings) {
		//activate $('.helpzone_show').showhelpzone()
		//deactivate $('.helpzone_show').showhelpzone({destroy:true})
		var default_settings = {
			destroy: false
		}
		
		var destroy = function(helpzone_obj){
			var style = oldstyle[helpzone_obj.attr('id')];
			if(style!=null)
				helpzone_obj.css('border', oldstyle[helpzone_obj.attr('id')]);
			else
				helpzone_obj.css('border', '');
			
		    newDiv="#mod"+helpzone_obj.attr('id');
		    $(newDiv).remove();
		    helpzone_obj.unbind('mouseenter').unbind('mouseleave');
		};
		
		var modifyHelp = function(id){
			frameMessage('loading');
			$.ajax({
				url:	'/restricted/helpZone/aide.php?id='+id+'&action=afficher',
				type: 	'GET',
				dataType: 'html',
				success: function(response, s) {
					if( response ){
						frameMessage();
	                    if (response=="vide")
	                    {
	                    	response="";
	                    }

	                    var reg=new RegExp("_", "g");
	                    var decoupeid=id.split(reg);
	                    var nomecran=decoupeid[1];
	                    var nomid=decoupeid[2];
	                    
	                    var html ="<div style=\"width:800px\"><form><textarea cols=\"100\" rows=\"30\" id=\"newtexteaide\">"+response+"</textarea></form>";
	                    frameHTML( "Nom écran : "+nomecran+" - Id : "+nomid+"<br/>Texte à modifier :<br/>" , html);
	                    
	                    var frame = $("#globalFrameHTML");
	                    var buttons = {};	        		
	                    
	        			buttons[HeadGlobalJsVar_onCANCEL] = function(){
	        				frameHTML();
	        			};
	        			buttons[HeadGlobalJsVar_onOK] = function(){
	        				validerAide(id);
	        				frameHTML();     				
	        			};
	        			
	        			frame.dialog("option","buttons",buttons)
	        			.bind("dialogclose",buttons[HeadGlobalJsVar_onOK]);
	                    
	                    var widthfck=document.getElementById('newtexteaide').offsetWidth;
	                    var heightfck=document.getElementById('newtexteaide').offsetHeight;
	                    oFCKeditor = new FCKeditor('newtexteaide') ;
	                    oFCKeditor.BasePath	= "/restricted/fckeditor/" ;
	                    // on taille le FCKeditor à la taille du textarea
	                    oFCKeditor.Width=widthfck;
	                    oFCKeditor.Height=heightfck;
	                    // une barre d'outils personnalisée
	                    oFCKeditor.ToolbarSet = "ToolbarDI" ;
	                    oFCKeditor.ReplaceTextarea() ;
					}
				}
			});
		}
		
		var helpzone_show = function(id){		
			var html;
			
			var arrowOffset = getElementWidth(id) + 11;
			var clickElementx = (getAbsoluteLeft(id) + arrowOffset - ($('#'+id).outerWidth()/2)); //set x position
			var clickElementy; //set y position
			
			//readjust div that are closer to the right
			if(clickElementx + 200>$(window).width()){
				clickElementx -=150; 
			}
			
			if($('#'+id).hasClass('helpzone_show_absolute')){
				clickElementy = getAbsoluteTop(id) + $(window).scrollTop() -20; 
			}else{
				clickElementy = getAbsoluteTop(id) + 20;
			}
			
			$("body").append(
					"<div id='HelpX'>			" +
					"	<div style='text-align:center;width:32px;height:32px;'>" +
					"		<img width='24px' height='24px' src=\"/lib/jquery/plugins/facebox/loading.gif\"/> " +
					"	</div></div>");//left side
			
			$('#HelpX').css({left: clickElementx+"px", top: clickElementy+"px"});
			$('#HelpX').show();
			
			$.ajax({
				url:	'/restricted/helpZone/aide.php?id='+id+'&action=afficher',
				type: 	'GET',
				dataType: 'html',
				success: function(response, s) {
					if( html = response ){
	                    if (html=="vide")
	                    {
	                    	html="Cette zone d'aide n'est pas encore renseignée. Pour la renseigner, cliquer sur le ? en haut à gauche de la zone d'aide.";
	                    }
	                    else
	                    {
	                    	html=html.replace("\n","<br/>");
	                    	html=html.replace("\r","<br/>");
	                    }
	                    
	        			if($('#'+id).hasClass('helpzone_show_absolute')){
	        				clickElementy = clickElementy -  Math.round(html.length/30);
	        				$('#HelpX').css({ top: clickElementy +"px"});
	        			}
	                    
	                   
	                    
	                    $('#HelpX').html(html);
					}
				}
			});
			
		}
		
		var getAbsoluteLeft = function(objectId){
			// Get an object left position from the upper left viewport corner
			o = document.getElementById(objectId);
			oLeft = o.offsetLeft;            // Get left position from the parent object
			while(o.offsetParent!=null) {   // Parse the parent hierarchy up to the document element
				oParent = o.offsetParent;    // Get parent object reference
				oLeft += oParent.offsetLeft; // Add parent left position
				o = oParent;
			}
			return oLeft;		
		}
		
		var getAbsoluteTop = function(objectId){
			// Get an object top position from the upper left viewport corner
			o = document.getElementById(objectId);
			oTop = o.offsetTop;            // Get top position from the parent object
			while(o.offsetParent!=null) { // Parse the parent hierarchy up to the document element
				oParent = o.offsetParent;  // Get parent object reference
				oTop += oParent.offsetTop; // Add parent top position
				o = oParent;
			}
			return oTop;
		}
		
		var getElementWidth = function(objectId) {
			x = document.getElementById(objectId);
			return x.offsetWidth;
		}

		return this.each(function(){
			default_settings = $.extend(default_settings, settings);
			
			var helpzone_id = $(this).attr('id');			
			
			if(default_settings.destroy){
				destroy($(this));
				helpshow = false;
				return;
			}
			
			helpshow = true;
			
			oldstyle[helpzone_id] = $(this).css('border');
			
			$(this).css('border', '1px solid red');

		    //création du point d'interrogation
		    var newDiv = document.createElement('div');
		    newDiv.innerHTML="?";
		    newDiv.id="mod"+helpzone_id;
		    newDiv.className = "modhelpzone";
		    	
		    var helpzonepositionTab = $(this).offset();
		    
		    if (!$(this).hasClass('helpzone_show_absolute'))
		    {		    	
				newDiv.style.left = helpzonepositionTab.left+"px";
				newDiv.style.top  = helpzonepositionTab.top+"px";
		    	$(document.body).append(newDiv);
		    }
		    else
		    {
		    	newDiv.style.lineHeight="1em";
		    	newDiv.style.left=helpzonepositionTab.left+"px";
		    	newDiv.style.top="0px";
		        $(this).append(newDiv);
		    }
		    
		    newDiv.onclick=function(){modifyHelp(helpzone_id);};

			$(window).resize(function(){
				var divzone = $('#mod'+helpzone_id);
				var helpzonepositionTab = $('#'+helpzone_id).offset();
				if(!$('#'+helpzone_id).hasClass('helpzone_show_absolute')){
					divzone.css('left', helpzonepositionTab.left+"px");
					divzone.css('top', helpzonepositionTab.top+"px");
				}else{
					divzone.css('left', helpzonepositionTab.left+"px");
				}
			});

			$(this).hover(
					function(){
						helpzone_show(helpzone_id);
					},
					function(){
						$('#HelpX').remove();
					}
			);

		});
	};
})(jQuery);
