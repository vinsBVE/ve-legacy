/**
 * 
 */
$(document).ready(function(){
	// Manipuler le clique sur l'element de la classe info
	$('.info').click(function(){
		redirectToLink(this);
		return false;
	});
	
	// Manipuler le clique sur les inputs de type bouton
	$('input[type="button"]').click(function(){
		var tab = $(this).attr('name').split('_');
		switch(tab[0]){
			case 'stats' :
							openStatistic(tab[1]);
							break;
			case 'modify':
							modifyUsefulLink(tab[1]);
							break;
			default		 :
							break;	
		}
	});
});

var redirectToLink = function(element){
	var link = $(element).find('a');
	link.focus();
	var id = $(link).attr('name').replace('UL', '');
	var url = $(link).attr('href');
	if(url.length > 0){
		$('form[name="redirect_to_company"] > input[name="ID"]').val(id);
		$('form[name="redirect_to_company"] > input[name="url"]').val(url);
		$('form[name="redirect_to_company"]').submit();
	}
}

var openStatistic = function(id){
	var statWin = window.open('/private/stats_ref_lu.php?reflu='+id,'stats');
	statWin.focus();
}

var modifyUsefulLink = function(linkID){
	$('form[name="change_link_status"]').attr("target","_self");
	$('form[name="change_link_status"]').attr("action","/restricted/modifier_part_form.php");
	$('form[name="change_link_status"] > input[name="todo"]').val('modify_part');
	$('form[name="change_link_status"] > input[name="idpart"]').val(linkID);
	$('form[name="change_link_status"]').submit();
}


