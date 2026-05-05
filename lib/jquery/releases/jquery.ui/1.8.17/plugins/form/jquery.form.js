function envoiFormZend(formName,buttonId){

    //Génération des inputs pour les checkboxtree
    $('.checkboxTree').each(function() {

        idTree = $(this).attr("id");
        var arrChecked=$(this).getCheckedNodes();
        var hmtlInputHidden = "";
        hmtlInputHidden = '<input type="hidden" name="'+idTree+'CheckedIds" value="'+arrChecked.join("-")+'" />';
        $("#"+idTree).html(hmtlInputHidden);
    });
    $("#"+buttonId).val(1);
    $("#"+formName).submit();
}
