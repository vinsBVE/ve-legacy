/**
 * load() calls get and display a message while waiting for the ajax response
 * @param action
 * @param parameters
 * @param callback
 * @param errorFunction
 */
function load(action,parameters,callback,errorFunction){
	document.cookie = "callerLoad=" + load.caller;
	frameMessage('loading');
	get(action,parameters,function(response){
		frameMessage();
		if( callback ){
			callback(response);
		}
	},errorFunction);
}

/**
 * Load Url in Frame
 */
function loadUrlFrame(action, title, parameters){
	frameMessage('loading');

	return $.ajax({
		url:	action,
		type: 	parameters ? 'POST' : 'GET',
		data: 	parameters,
		complete: function(response, s) {
			frameMessage();
			frameHTML(title , getResponseHTML(response));
		}
	});
}

/**
 * frameMessage() opens a frame with a text message
 * if type is not provided the frame will be closed
 * if a callback function is given, pressing OK will call the function callback
 * a CANCEL button will be shown while using confirm,
 * so the user can choose not to call the function callback
 * @param string type ('error','warning','notice','confirm','loading'...)
 * @param string text
 * @param optional function onOK
 * @param optional function onCANCEL
 */
function frameMessage(type,text,onOK,onCANCEL, textOk, textCancel){
	var frame = $("#globalFrameTEXT");
	if( type ){
		$('#textIcon').css('background-position','-'+(HeadGlobalJsVar_backofficeIcons[type]*32)+'px -0px');
		if( type == 'loading' && !text ){
			text = HeadGlobalJsVar_loading;
		}
		$('#textContent').html(text);
		frame.html($('#textFrame').html())
			.dialog({title:HeadGlobalJsVar_frameTitles[type],modal:true,autoOpen:false,resizable:false,width:500,height:'auto'})
			.dialog("option","title",HeadGlobalJsVar_frameTitles[type]) // fix
			.dialog('open');
		buttons = {};
		if( !onCANCEL ){
			onCANCEL = function(){
                frameMessage();
            };
		}

                if(!textOk) {
                    textOk = HeadGlobalJsVar_onOK;
                }

                if(!textCancel) {
                    textCancel = HeadGlobalJsVar_onCANCEL;
                }

		if( onOK ){
			buttons[textOk] = function(){
				frameMessage();
				onOK();
			};
			buttons[textCancel] = function(){
				frameMessage();
				onCANCEL();
			};
		}
		else if( type != 'loading' ){
			buttons[textOk] = function(){
				frameMessage();
			};
		}
		frame.dialog("option","buttons",buttons)
			.bind("dialogclose",onCANCEL);
	}
	else{
		frame.unbind("dialogclose")
			.unbind("beforeclose")
			.dialog('destroy');
	}
}

/**
 * frameHTML() opens a frame with HTML inside
 * if title is not provided the frame will be closed
 * @param string title, jquery dialog title
 * @param HTML content
 */
function frameHTML(title,content,action){

	var regex = /addProduct|editProduct/;
	var regexStag = /GroupDialog/;
	var edgeOffsetWidth = 32;
	var edgeOffsetLeft  = 0;
	var edgeOffsetHeight = 'auto';
	if( 'ON' != defaultParameters.droit ) {
		edgeOffsetWidth = 0;
		edgeOffsetLeft  = 2;
	}

	if( undefined !== action && 'STAG' == defaultParameters.droit && action.match(regexStag) ) {
		edgeOffsetWidth = 2;
	}

	var frame = $("#globalFrameHTML");
	frame.unbind("dialogclose")
		.unbind("beforeclose")
		.dialog('destroy')
		.children().remove();
	if( title ){
		frame.html(content)
			.dialog({title:title,modal:true,autoOpen:false,resizable:false,height:edgeOffsetHeight})
			.dialog('open');
		var default_width = frame.children().width();
		if(default_width==0)
			default_width = 400;
		default_width = default_width+edgeOffsetWidth;
		frame.dialog({width: default_width});

		if( undefined !== action && 'STAG' == defaultParameters.droit && action.match(regexStag) ) {
			var left = ($(window).width() - frame.children().width())/2 + $(window).scrollLeft() - edgeOffsetLeft;
		} else {
			var left = ($(window).width() - frame.width())/2 + $(window).scrollLeft() - edgeOffsetLeft;
		}
		frame.parent()
			.css("left",left + "px");
	}
	return frame;
}

/**
 * getImage() returns an image
 * @param string file
 * @param string options
 * @return HTML <img>
 */
function getImage(file,options){
	return '<img src="'+HeadGlobalJsVar_BaseUrlImage+'/'+file+'"'+options+' />';
}