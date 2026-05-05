/**
 * Created on : March 3, 2010
 * ~ BW ~
 * => Manage js action click on particular buttons
 * => Appliable for Useful Link home page ( Admin mode )
 */
$(document).ready(function(){
	
	$('.link-group > input[name="modifyGroup"]').click(function(){
		var partId = $(this).attr('id').split('_');
		var win = window.open('http://www.directindustry.com/trad/trad_navig.php?choix=id&keyword='+partId[1],'modif_dico','status=1, scrollbars=1, resizable=1, width=700, height=480, left=350, top=150');
		win.focus();
	});
	
	$('.main-div').find('input[name="modifySubGroup"]').click(function(){
		var partId = $(this).attr('id').split('_');
		var win = window.open('/private/changer_part_cat.php?idpartcat='+partId[1],'modif_part_cat','status=0, scrollbars=1, resizable=1, width=700, height=480, left=350, top=150');
		win.focus();
	});
	
});