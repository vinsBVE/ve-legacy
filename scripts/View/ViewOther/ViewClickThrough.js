$(document).ready( function(){
	if($("#clickThroughDialog").length==0) {
		$("body").append("<div id=\"clickThroughDialog\"></div>");
		$("#clickThroughDialog").dialog({
			bgiframe: true,
			autoOpen: false,
			height: 'auto',
			width: '481px',
			modal: true,
			resizable: true,
			close: function() {
				closingClickThroughDialog();
			}
		});
	}
	clickThroughDialogCloseCallback=1;
});
function closingClickThroughDialog() {
	if(clickThroughDialogCloseCallback==1) {
		if(typeof(logCTParams) != "undefined"){
			var d = new Date();
			var params = {
				source			: logCTParams['source'],
				requestType 	: logCTParams['requestType'],
				action 			: "CancelClickThroughForm",
				connectionKey 	: logCTParams['connectionKey'],
				typeVis			: logCTParams['typeVis'],
				nextStepPro		: "RedirectOnCancelClickThrough",
				nextStepPart	: "RedirectOnCancelClickThrough",
				rand			: d.getTime()
			}
			$(this).ajaxer("/ajax/ajaxLogRequest.xml", params, false, false);
		}
		//adding the closing dialog param
		clickThroughAjaxerLinkParams.closingDialog='1';
		//Keep the same Url, same params, same callback for returning
		$("#clickThroughDialog").html('<div style="margin:0 auto;text-align:center;width:300px;height:200px;"><img src="/lib/jquery/plugins/facebox/loading.gif" style="margin-top:60px;" /></div>');
		$("#clickThroughDialog").dialog("option","position",'center');
		$(this).ajaxer(clickThroughAjaxerUrl, clickThroughAjaxerLinkParams, clickThroughAjaxerCallback,false);
	}
}