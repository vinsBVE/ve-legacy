/**
 * Classe de validation de champs de formulaire
 *  _element: un object a valider ou son id
 */
function Validator(_element) {
    if(typeof _element != 'object') _element = document.getElementById(_element);

    this.element = _element;
    this.elementType = this.element.tagName.toLowerCase();
    this.regex_email = /^(\s)*\w+([-+.]\w+)*@\w+([-.]\w+)*\.\w+([-.]\w+)*(\s)*$/;
    this.regex_website = /^(\s)*(http(s)?:\/\/)?(www\.)?[-A-Za-z0-9_]{2,}\.[-A-Za-z0-9.]{2,}[-A-Za-z0-9\/&\?=.%_+#,]*(\s)*$/;
    this.regex_empty = /^(\s)*$/;
    this.regex_date = {
        'jjmmAAAA' : /^\s*((3[01]|[12][0-9]|0?[1-9])[^:alnum:]?(1[0-2]|0?[1-9])[^:alnum:]?([0-9]{4}))\s*$/
    };

    /**
     * Le message d'erreur
     * _msg: le message d'erreur
     */
    Validator.prototype.error=function(_msg){
        _msg = (_msg || false);
        if(_msg)    alert(_msg);
        this.element.focus();
    }

    /**
     * Test si le champ est une date
     * _msg: le message d'erreur
     * _format: le format de date par default: jj/mm/AAAA
     * _reformat: Doit t'on réécrire le champ a la validation?
     */
    Validator.prototype.isDate=function(_msg, _reformat, _format){
        var _reformat = _reformat || false;
        var _format = _format || 'jjmmAAAA';

        var valid = this.regex_date[_format].test(this.element.value);
        if(valid && _reformat){
        	var _results = this.regex_date[_format].exec(this.element.value);
            if(_results[2].length==1)  _results[2] = '0'+_results[2];
            if(_results[3].length==1)  _results[3] = '0'+_results[3];
        	this.element.value = _results[2]+'/'+_results[3]+'/'+_results[4];
        }
        if(!valid)  this.error(_msg);
        return valid;
    }

    /**
     * Test si le champ est rempli
     * _msg: le message d'erreur
     * _optionsSupplementaire: les valeurs en plus de "" pour lequels la chaine est considérée comme null/vide
     */
    Validator.prototype.isNotEmpty=function(_msg, _optionsSupplementaire){
    	var _optionsSupplementaire = _optionsSupplementaire || false;
        if(this.elementType=='select'){
            var valid = (this.element.selectedIndex!=-1);
        }else{
            var valid = (this.element.value.length>0 && !this.regex_empty.test(this.element.value));
        }
        if(_optionsSupplementaire && valid){
            for(var _i=0; _i<_optionsSupplementaire.length; _i++){
                if(this.elementType=='select'){
                    valid = (this.element.options[this.element.selectedIndex].value!=_optionsSupplementaire[_i]) * valid;
                }else{
                	valid = (this.element.value!=_optionsSupplementaire[_i]) * valid;
                }
            }
        }
        if(!valid)  this.error(_msg);
        return valid;
    }

    /**
     * Validation checkbox / radio
     * _msg: le message d'erreur
     */
    Validator.prototype.isChecked=function(_msg){
        var valid = this.element.checked;
        if(!valid)  this.error(_msg);
        return valid;
    }

    /**
     * Validation adresse email
     * _msg: le message d'erreur
     */
    Validator.prototype.email=function(_msg){
        var valid = this.regex_email.test(this.element.value);
        if(!valid)  this.error(_msg);
        return valid;
    }

    /**
     * Validation web site
     * _msg: le message d'erreur
     */
    Validator.prototype.web=function(_msg){
        var valid = this.regex_website.test(this.element.value);
        if(!valid)  this.error(_msg);
        return valid;
    }
    
    /**
     * Validation d'un champ pouvant contenir plusieurs adresses emails
     * _msg: le message d'erreur
     */
    Validator.prototype.emails=function(_msg){
        var onlyOneEmail = true;
        if(this.element.value.indexOf(';',0) != -1){
            var tab_email = this.element.value.split(';');
            onlyOneEmail = false;
        }
        else if(this.element.value.indexOf(',',0) != -1){
            var tab_email = this.element.value.split(',');
            onlyOneEmail = false;
        }
        if(onlyOneEmail == true){
            var valid = this.regex_email.test(this.element.value);
        }
        else{
            var valid = true;
            for(var i=0;((valid == true) && (i<tab_email.length));i++){
                valid = this.regex_email.test(tab_email[i]);
            }
        }
        if(!valid)  this.error(_msg);
        return valid;
    }
}
