function disableForm(fieldName) {
    $("#"+fieldName).find("select").attr("disabled", "disabled");
    $("#"+fieldName).find("input[type=text]").attr("disabled", "disabled");
    $("#"+fieldName).find("input[type=file]").attr("disabled", "disabled");
    $("#"+fieldName).find("textarea").attr("disabled", "disabled");
    $("#"+fieldName).find("radio").attr("disabled", "disabled");
}

function enableForm(fieldName) {
    $("#"+fieldName).find("select").removeAttr("disabled");
    $("#"+fieldName).find("input[type=text]").removeAttr("disabled");
    $("#"+fieldName).find("input[type=file]").removeAttr("disabled");
    $("#"+fieldName).find("textarea").removeAttr("disabled");
    $("#"+fieldName).find("radio").attr("disabled", "disabled");
}

function showRedAlertMessage(state) {
    if(state==1) {
        $("#alertPrivate").slideDown("fast");
    }
    else {
        $("#alertPrivate").slideUp("fast");
    }
}

function ValidateSociete(form) {
    var inputSociete = $(form).find('#Societe');
    if(typeof(inputSociete) == 'undefined'){
        return 1;
    }
    if(($.inArray("Societe",VRF_RequiredFields)>-1) || ($(form).find('#OriginalTypeVis').val() === "Particulier")) {
        var soc = inputSociete.val();

        soc = jQuery.trim(soc);

        // Champs vide
        if( soc.length <= 1 ) {
            $('div [name="companyMessage"]').text(emptyMessageCompany);
            $('div [name="companyMessage"]').attr('class', 'error');

            highlightErrorField(inputSociete, 'change', 'company');
            return 0;
        }
        // Champs invalide
        else if( -1 == soc.search(/([a-z0-9]+)/i) || (soc.search(/.*[@|.]+.*/) != -1) || (soc.length >= 5 && (soc.substring(0, 5) == (soc.charAt(0)+soc.charAt(0)+soc.charAt(0)+soc.charAt(0)+soc.charAt(0))))) {
            $('div [name="companyMessage"]').text(invalidMessageCompany);
            $('div [name="companyMessage"]').attr('class', 'error');

            highlightErrorField(inputSociete, 'change', 'company');
            return 0;
        }

        else {
             $('div [name="companyMessage"]').attr('class', 'valid');
        }
    }

    return 1;
}

function ValidateWebSociete(form) {
    var inputWebSociete = $(form).find('#WebSociete');
    if('undefined' == typeof(inputWebSociete)){
        return 1;
    }
    // Champs invalide
    if(($.inArray("WebSociete",VRF_RequiredFields)>-1) || (true == document.getElementById('Pro').checked)) {
        var web = inputWebSociete.val();
        web = jQuery.trim(web);

        var regUrl = /^(http[s]?:\/\/){0,1}((([a-z0-9-]+\.)+([a-z]{2,3}|travel|museum|coop|jobs|aero|mobi|asia|info|name))|\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3})(:[0-9]+)?(\/?|\/\S+)$/i;
        var invalideWebSiteList = /(.*)(virtual-expo|directindustry|nauticexpo|archiexpo|medicalexpo|google|yahoo|gmail|libero|hotmail|facebook)(.*)/;

        if(web.length > 0 && (false === regUrl.test(web) || true == invalideWebSiteList.test(web.toLowerCase()))){
            $('div [name="websiteMessage"]').text(invalidMessageWebSite);
            $('div [name="websiteMessage"]').attr('class', 'error');

            highlightErrorField(inputWebSociete, 'change', 'website');
            return 0;
        }
        else {
            $('div [name="websiteMessage"]').attr('class', 'valid');
        }
    }

    // On supprime le http ou https en début d'url.
    inputWebSociete.val(cleanWebSiteUrl(web));

    return 1;
}

function ValidateService(form) {
    var inputService = $(form).find('#fieldService');
    if(typeof(inputService) == 'undefined' ){
        return 1;
    }

   if(($.inArray("Service",VRF_RequiredFields)>-1) || (true == document.getElementById('Pro').checked)) {
        if ( inputService.val() == -1 || inputService.val() == "" ) {
            $('div [name="serviceMessage"]').text(emptyMessageBusinessSector);
            $('div [name="serviceMessage"]').attr('class', 'error');

            highlightErrorField(inputService, 'change', 'service');
            return 0;
        } else {
            $('div [name="serviceMessage"]').attr('class', 'valid');

        }
    }
    return 1;
}

function ValidateEffectif(form) {
    var inputEffectif = $(form).find('#fieldEffectif');
    if(typeof(inputEffectif) == 'undefined'){
        return 1;
    }

    if($.inArray("Effectif",VRF_RequiredFields)>-1) {
        // Champs vide
        if ( inputEffectif.val() == -1 || inputEffectif.val() == '') {
            $('div [name="effectifMessage"]').text(emptyMessageNumberOfEmployees);
            $('div [name="effectifMessage"]').attr('class', 'error');

            highlightErrorField(inputEffectif, 'change', 'effectif');
            return 0;
        }
        else {
            $('div [name="effectifMessage"]').attr('class', 'valid');
        }
    }

    return 1;
}

function ValidatePrenom(form){
    var inputPrenom = $(form).find('#Prenom');
    if(typeof(inputPrenom) == 'undefined'){
        return 1;
    }

    if($.inArray("Prenom",VRF_RequiredFields)>-1) {
        var prenom = inputPrenom.val();
        prenom = jQuery.trim(prenom);

        // Champs vide
        if (0 == prenom.length) {
            $('div [name="firstNameMessage"]').text(emptyMessageFirstname);
            $('div [name="firstNameMessage"]').attr('class', 'error');

            highlightErrorField(inputPrenom, 'change', 'firstName');
            return 0;
        }

        // Champs invalide
        else if (-1 == prenom.search(/([a-z]+)/i) || (prenom.length >= 4 && (prenom.substring(0, 4) == (prenom.charAt(0)+prenom.charAt(0)+prenom.charAt(0)+prenom.charAt(0))))) {
            $('div [name="firstNameMessage"]').text(invalidMessageFirstname);
            $('div [name="firstNameMessage"]').attr('class', 'error');

            highlightErrorField(inputPrenom, 'change', 'firstName');
            return 0;
        }
        else {
            $('div [name="firstNameMessage"]').attr('class', 'valid');
        }
    }
    return 1;
}

function ValidateNom(form){
    var inputNom = $(form).find('#Nom');
    if(typeof(inputNom) == 'undefined'){
        return 1;
    }

    if($.inArray("Nom",VRF_RequiredFields)>-1) {
        var nom = inputNom.val();
        nom = jQuery.trim(nom);

        // Champs vide
        if (0 == nom.length) {
            $('div [name="nameMessage"]').text(emptyMessageName);
            $('div [name="nameMessage"]').attr('class', 'error');

            highlightErrorField(inputNom, 'change', 'lastName');
            return 0;
        }

        // Champs invalide
        else if (-1 == nom.search(/([a-z]+)/i) || (nom.length >= 4 && (nom.substring(0, 4) == (nom.charAt(0)+nom.charAt(0)+nom.charAt(0)+nom.charAt(0))))) {
            $('div [name="nameMessage"]').text(invalidMessageName);
            $('div [name="nameMessage"]').attr('class', 'error');

            highlightErrorField(inputNom, 'change', 'lastName');
            return 0;
        }
        else {
            $('div [name="nameMessage"]').attr('class', 'valid');
        }
    }
    return 1;
}

function Validateadresse1(form) {
    var inputAdresse1 = $(form).find('#adresse1')
    if(typeof(inputAdresse1) == 'undefined'){
        return 1;
    }

    if($.inArray("adresse1",VRF_RequiredFields)>-1) {
        var adresse = inputAdresse1.val();
        adresse = jQuery.trim(adresse);

        // Champs vide
        if (0 === adresse.length) {
            $('div [name="adresse1Message"]').text(emptyMessageAdress);
            $('div [name="adresse1Message"]').attr('class', 'error');

            highlightErrorField(inputAdresse1, 'change', 'adresse1');
            return 0;
        }
        else {
            $('div [name="adresse1Message"]').attr('class', 'valid');
        }
    }
    return 1;
}

function ValidateCP(form) {
    var inputCP = $(form).find('#CP');
    if(typeof(inputCP) == 'undefined'){
        return 1;
    }

    if($.inArray("CP",VRF_RequiredFields)>-1) {
        var cp = inputCP.val();
        cp = jQuery.trim(cp);
        var validateZipcode = /^[a-zA-Z0-9. -]+$/;

        // Champs vide et le pays a un CP
        if (0 == cp.length && ('1' == $('#Pays  option:selected').attr('class') || '-1' == $('#Pays  option:selected').val())) {
            $('div [name="CPMessage"]').text(emptyMessageZipCode);
            $('div [name="CPMessage"]').attr('class', 'error');

            highlightErrorField(inputCP, 'change', 'CP');
            return 0;
        }

        // Champs invalide
       else if ( 15 <= cp.length || (-1 == cp.search(/([0-9]+)/) && 0 < cp.length) || (false === validateZipcode.test(cp) && 0 < cp.length)) {
            $('div [name="CPMessage"]').text(invalidMessageZipCode);
            $('div [name="CPMessage"]').attr('class', 'error');

            highlightErrorField(inputCP, 'change', 'CP');
            return 0;
        }
        else {
            $('div [name="CPMessage"]').attr('class', 'valid');
            document.getElementById("CP").removeAttribute("style");
        }
    }
    return 1;
}

function ValidateVille(form) {
    var inputVille = $(form).find('#Ville');
    if(typeof(inputVille) == 'undefined'){
        return 1;
    }

    if($.inArray("Ville",VRF_RequiredFields)>-1) {
        var ville = inputVille.val();
        ville = jQuery.trim(ville);

        // Champs vide
        if (0 == ville.length) {
            $('div [name="cityMessage"]').text(emptyMessageCity);
            $('div [name="cityMessage"]').attr('class', 'error');

            highlightErrorField(inputVille, 'change', 'city');
            return 0;
        }

        // Champs invalide
       else if (-1 == ville.search(/([a-z]+)/i)) {
            $('div [name="cityMessage"]').text(invalidMessageCity);
            $('div [name="cityMessage"]').attr('class', 'error');

            highlightErrorField(inputVille, 'change', 'city');
            return 0;
        }
        else {
            $('div [name="cityMessage"]').attr('class', 'valid');
        }
    }
    return 1;
}

function ValidatePays(form) {
    var inputPays = $(form).find('#Pays');
    if(typeof(inputPays) == 'undefined'){
        return 1;
    }

    if($.inArray("Pays",VRF_RequiredFields)>-1) {
        if ( inputPays.val() == -1 ||  inputPays.val() == 8318) {
            $('div [name="countryMessage"]').text(emptyMessageCountry);
            $('div [name="countryMessage"]').attr('class', 'error');

            highlightErrorField(inputPays, 'change', 'country');
            return 0;
        }
        else {
            $('div [name="countryMessage"]').attr('class', 'valid');
        }
    }
    return 1;
}

function ValidateTelephone(form) {
    var inputTelephone = $(form).find('#Telephone');
    if('undefined' == typeof(inputTelephone)){
        return 1;
    } else if($.inArray("Telephone",VRF_RequiredFields)>-1) {
        var validatePhone = /^[0-9-\.\| \/]*$/;
        var invalidePhone = /(^12345)$|(^123456)$|(^1234567)$|(^12345678)$|(^123456789)$/;
        var phone = inputTelephone.val();
        var tel = inputTelephone.val();
        tel = jQuery.trim(tel);
        tel = (tel).replace(/[\s|\.|\-]/g, "");

        // Champs vide
        if (0 == tel.length) {
            $('div [name="phoneMessage"]').text(emptyMessageTelephoneNumber);
            $('div [name="phoneMessage"]').attr('class', 'error');

            highlightErrorField(inputTelephone, 'change', 'phone');
            return 0;
        }

        // Champs invalide
        else if (false == validatePhone.test(phone) || true == invalidePhone.test(phone) || 5 >= tel.length || tel.length == tel.match(new RegExp(tel.charAt(0),"gi")).length) {
            $('div [name="phoneMessage"]').text(invalidMessageTelephoneNumber);
            $('div [name="phoneMessage"]').attr('class', 'error');

            highlightErrorField(inputTelephone, 'change', 'phone');


            return 0;
        }
        else {
            $('div [name="phoneMessage"]').attr('class', 'valid');
            inputTelephone.val(tel);
        }
    }
    return 1;
}

function ValidateEmail(form) {
    var inputEmail = $(form).find('#Email');
    if(typeof(inputEmail) == 'undefined'){
        return 1;
    }

    if($.inArray("Email",VRF_RequiredFields)>-1) {
        var email = inputEmail.val();
        email = jQuery.trim(email);
        var regUrl = /^.+@.+\..+$/;

        // Champs vide
        if (0 == email.length) {
            $('div [name="emailMessage"]').text(emptyMessageEmail);
            $('div [name="emailMessage"]').attr('class', 'error');

            highlightErrorField(inputEmail, 'change', 'email');
            return 0;
        }

        // Champs invalide
        else if(false === regUrl.test(email) || email.indexOf(' ') != -1) {
            $('div [name="emailMessage"]').text(invalidMessageEmail);
            $('div [name="emailMessage"]').attr('class', 'error');

            inputEmail.select();
            highlightErrorField(inputEmail, 'change', 'email');
            return 0;
        }
        else {
            $('div [name="emailMessage"]').attr('class', 'valid');
        }
    }
    return 1;

}
/**
 * Forcer le retour à true exceptionnellement pour un retour en arrière rapide si besoin.
 *
 **/
function verif_form(form){
    var result = 0;
    var arrAllFields = ["Societe","WebSociete","Service", "Effectif", "Prenom", "Nom", "adresse1", "CP", "Ville", "Pays", "Telephone" , "Email"];
    var nbrElements = 0;

    for (var i=0;i<arrAllFields.length;i++){
        if(($('#'+arrAllFields[i]).length > 0 && $('#'+arrAllFields[i]).is(":visible")) || ($('#field'+arrAllFields[i]).length > 0 && $('#field'+arrAllFields[i]).is(":visible"))){
            result = result + eval('Validate'+arrAllFields[i]+'(form)');
            nbrElements = nbrElements + 1;
        }
    }

    if(result == nbrElements){
        return true;
    } else {
        return false;
    }
}

if(typeof window.highlightErrorField != 'function') {
    function highlightErrorField(element, event, name) {
        $(element)
        .bind(  event,
            function(){
                $('div [name="'+name+'Message"]').attr('class', 'valid');
            }
        );
    }
}

/**
 * Nettoie l'url de la société.
 *
 * @param webSiteUrl String Site web de la société.
 *
 * @return String
 */
function cleanWebSiteUrl(webSiteUrl)
{
    var regUrl = /^(http[s]?:\/\/)/i;
    return webSiteUrl.replace(regUrl, '');
}

// On nettoie le champ 'WebSociete.
$(document).ready(function(){
    $('#WebSociete').focusout(function() {
        $(this).val(cleanWebSiteUrl($(this).val()));
    });
});
