var listIDVHtml = '';
var listIDVs = new Array();

$(document).ready(function(){
	
	$('#checkAll').click(function(){
		if($(this).attr('checked')){
			$('.visitorList').find('input[type="checkbox"]').attr('checked', true);
		}
		else{
			$('.visitorList').find('input[type="checkbox"]').attr('checked', false);
		}
	});
	
	$('.field').focus(function(){
		$(this).blur();
	});
	
	$('textarea').mouseover(function(e){
		if($(this).next().val().length > 2){
			var mouseX = e.pageX;
			var mouseY = e.pageY;
			var width = $(this).width();
			$('.regexBlock').html($(this).next().val());
			$('.regexBlock').css({'left': mouseX+15 , 'top' : (mouseY+25), 'width': width});
			$('.regexBlock').show();
		}		
	});
	
	$('textarea').mouseout(function(){
		$('.regexBlock').hide();
	});
	
	
	$('.buttons').click(function(e){
		e.preventDefault();
		if(validateForm()){
			$('#robot_management_form').submit();
		}
		else{
			var message = getConfirmationMessage('validate');
			message = message.replace('xxx', listIDVHtml);
			for(i in listIDVs){
				$('#visitor_'+listIDVs[i]).find('td:first').addClass('backgroundRed');
			}
			frameMessage('warning', message);
		}
		return false;
	});

});

function validateForm(){
	listIDVHtml = '';
	$('input:checked').each(function(){
		if($('select[name$="['+$(this).val()+'][Detect]"]').val() == '-'){
			listIDVHtml += '<li>'+$(this).val()+'</li>';
			listIDVs.push($(this).val());
		}
	});
	if(listIDVHtml.length > 0){
		return false;
	}
	return true;
}

function addRegex(visitorID){
	var userAgent = $('#visitor_'+visitorID).find('textarea').text();
	frameMessage('info',getConfirmationMessage('regex', userAgent), function(){addUserAgentRegex(visitorID);});
}

function addUserAgentRegex(visitorID){
	var regex = $('#globalFrameTEXT').find('input[name="regex"]').val();
	$('#visitor_'+visitorID).find('.regexp').val(regex);
}

function deleteFromRobot(visitorID){
	frameMessage('confirm',getConfirmationMessage('delete'), function(){deleteVisitor(visitorID);});
}

function deleteVisitor(visitorID){
	var parameter = {userAgent : $('#visitor_'+visitorID).find('.user-agent').html()};
	var callback = function(request){
		if (getResponseHTML(request) == 1){
			$('#visitor_'+visitorID).find('.user-agent').html('<del>' + $('#visitor_'+visitorID).find('.user-agent').html() + '</del>');
		}
		else{
			frameMessage('error',getResponseHTML(request));
		}
	};
	get('Robot-deleteVisitorFromRobot', parameter, callback);
}

function blacklistVisitor(visitorID, button){
	frameMessage('confirm',getConfirmationMessage('blacklist'), function(){blacklist(visitorID, button);});
}

function blacklist(visitorID, button){
	$(button).css('opacity', '0.4');
	$(button).attr('disabled', true);
	console.log($('#visitor_'+visitorID).find('input[name$="[Blacklisted]"]'));
	$('#visitor_'+visitorID).find('input[name$="[Blacklisted]"]').val('1');
}

function editUserAgent(visitorID){
	var userAgent = $('#visitor_'+visitorID).find('textarea').text();
	frameMessage('info',getConfirmationMessage('edit', userAgent), function(){modifyUA(visitorID);});
}

function modifyUA(visitorID){
	var newUA = $('#globalFrameTEXT').find('input[name="newUA"]').val();
	$('#visitor_'+visitorID).find('textarea').val(newUA);
}

function getConfirmationMessage(action, userAgent){
	var message = '';
	switch(action){
		case 'regex'	 :
			message = '<p>Please add UserAgent RegExp for this visitor :<br /><br /><input type="text" name="regex" value="'+userAgent+'" style="width: 350px;" /></p>';
			break;
		case 'delete' 	 :
			message = '<p class="justified"><span class="red">WARNING :</span>&nbsp;If you wish to treat this as normal visitor click <span class="green">OK</span> otherwise click <span class="red">Cancel</span></p>';
			break;
		case 'blacklist' :
			message = '<p class="justified"><span class="red">WARNING :</span>&nbsp;If you wish to blacklist this visitor click <span class="green">OK</span> otherwise click <span class="red">Cancel</span></p>';
			break;
		case 'edit'		 :
			message = '<p>Please add new UserAgent for this visitor :<br /><br /><input type="text" name="newUA" value="'+userAgent+'" style="width: 350px;" /></p>';
			break;
		case 'validate'	 :
			message = '<p class="justified"><span class="red">WARNING :</span>&nbsp;\'Detected By\' should not be \'-\' on IDVs </p><ul class="justified">xxx</ul>';
			break;
	}
	return message;
}
