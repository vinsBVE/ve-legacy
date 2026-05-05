function changeCompanyLogo(nb,photo){
    var height = 260;
    var width = 500;
    popup("/restricted/FicheSociete_NouvelleImage.php?type_image="+photo+"&prod="+nb,width,height);
}

function reload_logo(num_img,ext_temp){
    var now = new Date();
    document.images["img_"+num_img].src = HeadGlobalJsVar_BaseUrlImage+"/logo-p/"+num_img+ext_temp+".gif?"+now.getTime();
    window.focus();
}

$(document).ready(function() {
    if(null != HeadGlobalJsVar_labelSocieteRef_Autocomplete){
        $( "#labelSocieteRef_label" ).autocomplete({
            source: HeadGlobalJsVar_labelSocieteRef_Autocomplete,
            minLength:2,
            open: function() {
                $('#labelSocieteRef_label').autocomplete('widget').width($('#labelSocieteRef_label').width());
            }
        });
    }
});

function checkBoxFlag(checkboxElem, lang){
    var requestParams = setParameters('Product-saveFlagCheckBox', {
        checkBoxStatus: checkboxElem.checked,
        language: lang
    });

     // On appelle l'ajax pour enregistrer le nouveau statut.
        $.ajax({
            url: '/restricted/BackOffice/ajax.php',
            type: 'POST',
            dataType: 'json',
            data: requestParams,
            success: function() {
            }
        });
}
