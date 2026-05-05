
$(document).ready(function(){

    $('input[name="btnOk"]').click(function(){
        $('input[name="todo"]').val('find_idv');
        $('form[name="find_idv_form"]').submit();
    });

    $('input[name="submitOk"]').click(function(){
        $('form[name="form_recap_request"] > input[name="page"]').val('1');
        $('form[name="form_recap_request"]').submit();
    });

    $('input[name="btnCheck"]').click(function(){
        mark_dem();
    });

    $('select[name="response"]').change(function(){
        submitRequestForm();
    });

});

var openCompanyDetail = function(companyId){
    var siteId = $('input[name="currSite"]').val();
    var language = $('input[name="currLang"]').val();
    var countryId = $('input[name="c"]').val();
    var companyWin = window.open("/"+siteId+".php?l="+language+"&c="+countryId+"&s="+companyId, 'socwin');
    companyWin.focus();
}

var orderby = function(val){
    if( $('form[name="form_recap_request"] > input[name="orderby"]').val() == val ){
        if( $('form[name="form_recap_request"] > input[name="order"]').val() == 'desc' ){
            $('form[name="form_recap_request"] > input[name="order"]').val('asc');
        }
        else{
            $('form[name="form_recap_request"] > input[name="order"]').val('desc')
        }
    }
    else{
        $('form[name="form_recap_request"] > input[name="orderby"]').val(val);
        $('form[name="form_recap_request"] > input[name="order"]').val('asc')
    }
    $('form[name="form_recap_request"]').submit();
}

var go_to_page = function(page){
    $('form[name="form_recap_request"] > input[name="page"]').val(page);
    $('form[name="form_recap_request"]').submit();
}

var submitRequestForm = function(){
    $('form[name="form_recap_request"] > input[name="todo"]').val('1');
    $('form[name="form_recap_request"]').submit();
}

var sendBack_request = function(tokenId){
    $.ajax({
        type: 'POST',
        data: { token: tokenId, todo: "to_send_back"},
        url: "/scripts/requests_recap.php",
        dataType: 'json',
        success: function(jsonResponse) {
             $('a#send_back_' + tokenId).remove();
        },
        error: function() {
            alert(HeadGlobalJsVar_DefaultTextError);
        }
    });
}