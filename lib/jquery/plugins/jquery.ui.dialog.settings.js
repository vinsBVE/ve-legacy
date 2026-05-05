$(document).ready( function(){
	if($("#dialog").length==0) {
		$("body").append("<div id=\"dialog\"></div>");
		dialogHeight = $(window).height()*0.8;
		dialogWidth = $(window).height()*1.34;
		$("#dialog").dialog({
			bgiframe: true,
			autoOpen: false,
			height: 'auto',
			width: 'auto',
			modal: true,
			resizable: true
		});
	}
	
	if($("#dialogSaveAction").length==0) {
		$("body").append("<div id=\"dialogSaveAction\"></div>");
		dialogHeight = $(window).height()*0.8;
		dialogWidth = $(window).height()*1.34;
		$("#dialogSaveAction").dialog({
			bgiframe: true,
			autoOpen: false,
			height: 'auto',
			width: 'auto',
			modal: true,
			resizable: true
		});
	}
});