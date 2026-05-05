/**
 * Created on : March 4, 2010
 * ~ BW ~
 * => Manage js action click on particular buttons
 * => Appliable for Useful Link detail page ( Admin mode )
 */

$(document).ready(function() {
	$('.validation > input[name="validate_status"]').click(function(){
		var win = window.open('','modify_link_status_cat','status=0, scrollbars=0, resizable=0, width=200, height=100, left=0, top=0');
		prepareDataAndSubmit( 'modify_link_status_cat', '/private/changer_part_status.php', 'validate_onoff_priority', false );
		win.focus();
	});

});

var prepareDataAndSubmit = function ( target, action, todo, filter ){
	$('form[name="change_link_status"]').attr("target",target);
	$('form[name="change_link_status"]').attr("action",action);
	$('form[name="change_link_status"] > input[name="todo"]').val(todo);
	if(filter){
		$('form[name="change_link_status"] > input[name="filter_aff"]').val(filter);
	}
	$('form[name="change_link_status"]').submit();
};