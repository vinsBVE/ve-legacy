/**
 * Mise à jour de l'outsourceur par défaut de la catégorie correspondante 
 * */

function changeOutsourceur(elem) {
	var myIndex = elem.selectedIndex;
	var myOutsourceur = elem[myIndex].value;
	var idCat = elem.name;
	elem.style.background='#A0FFA0';
	
	var url = '/restricted/OutSourceursParDefaut.ajax.php?idOutsourceur='+myOutsourceur+'&idCat='+idCat;

	var xmlhttp = xmlhttp_gen();
	xmlhttp.open("GET",url);
	xmlhttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
	xmlhttp.onreadystatechange = function() {
								     if ((xmlhttp.readyState == 4 || xmlhttp.readyState == 0) && xmlhttp.status == 200){
								    	 if(xmlhttp.responseText=='1') {
								    		 elem.style.background='#FFFFFF';
								    	 } else {
								    		 elem.style.background='#FF0000';
								    	 }
								    	 
									 }
								 }
	xmlhttp.send(null);
	
}

$(document).ready(function(){
	 $('.secondary_outsourcer_select').each(function(){
		 $(this).change(function(){
			var obj = this;
			$(obj).css('background-color', '#A0FFA0');

			$.ajax({
				type: "POST",
				url: '/restricted/OutSourceursSecondaires.ajax.php',
				async: false,
				evalScripts: true,
				data: 'idOutsourceur=' + $(this).val() + '&idCat=' + $(this).attr('name'),
				update:true,
				success: function(resp)
				{
					if(resp == '1')
					{
						$(obj).css('background-color', '#FFFFFF');
						return false;
					}
					else
					{
						$(obj).css('background-color', '#FFDD88');
						return false;
					}
				}
			});
		 });
	});
});
