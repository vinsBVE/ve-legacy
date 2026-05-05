/**
 * @package Validator
 * @filesource Validator.class.js
 * @author
 *		-> Vincent LEMELTIER
 *		-> Mathieu AUSTRUY
 *		-> Camille ATTIA
 * @since 14.03.2008
 * @see /scripts/Validator/Validator.class.php
 *
 * @param object elementToValidate Objet HTML ou
 *        string elementToValidate Identifiant de l'objet HTML
 */
function Validator(elementToValidate) {

	// Vérifier le paramètre.
	if (typeof (elementToValidate) != 'object') {
		elementToValidate = document.getElementById(elementToValidate);
	} // if

	// Element HTML
	this.elementHTML = elementToValidate;
	this.elemeneType = this.elementHTML.tagName.toLowerCase();

	// Expressions régulières
	this.regExp_Date    = GlobalValidator_RegExp_Date;
	this.regExp_EMail   = GlobalValidator_RegExp_EMail;
	this.regExp_Empty   = GlobalValidator_RegExp_Empty;
	this.regExp_WebSite = GlobalValidator_RegExp_WebSite;

	/**
	 * Tester si le champ est renseigné avec une adresse e-mail.
	 * 
	 * @param string _msg Message d'erreur
	 * @param string _format : Format d'adresse e-mail à utiliser (par défaut : DEFAULT).
	 * @return bool Retourne true en cas de succès ou false sinon
	 */
	Validator.prototype.email = function(_msg, _format) {
		var _format   = (_format || 'DEFAULT');
		var valid = this.regExp_EMail[_format].test(this.elementHTML.value);
		if (!valid) {
			this.error(_msg);
		} // if
		return valid;
	} // function

	/**
	 * Tester si un champs est renseigné avec plusieurs adresses e-mail.
	 * 
	 * @param string _msg Message d'erreur
	 * @param string _format : Format d'adresse e-mail à utiliser (par défaut : DEFAULT).
	 * @return bool Retourne true en cas de succès ou false sinon.
	 */
	Validator.prototype.emails = function(_msg, _format) {
		var _format   = (_format || 'DEFAULT');
		var onlyOneEmail = true;
		if (this.elementHTML.value.indexOf(';',0) != -1) {
			var tab_email = this.elementHTML.value.split(';');
			onlyOneEmail = false;
		} else if (this.elementHTML.value.indexOf(',',0) != -1) {
			var tab_email = this.elementHTML.value.split(',');
			onlyOneEmail = false;
		} // if
		if (onlyOneEmail) {
			var valid = this.regExp_EMail[_format].test(this.elementHTML.value);
		} else {
			var valid = true;
			for (var i = 0; ((valid == true) && (i < tab_email.length)); i++) {
				valid = this.regExp_EMail[_format].test(tab_email[i]);
			} // for
		} // if
		if (!valid) {
			this.error(_msg);
		} // if
		return valid;
	} // function

	/**
	 * Afficher un message d'erreur.
	 * 
	 * @param string _msg Message d'erreur
	 */
	Validator.prototype.error = function(_msg) {
		_msg = (_msg || false);
		if (_msg) {
			alert(_msg);
		} // if
		this.elementHTML.focus();
	} // function

	/**
	 * Tester si une Checkbox ou un RadioButton est coché.
	 * 
	 * @parma string _msg Message d'erreur à afficher
	 * @param bool Retourne true en cas de succès ou false sinon.
	 */
	Validator.prototype.isChecked = function(_msg) {
		var valid = this.elementHTML.checked;
		if (!valid) {
			this.error(_msg);
		} // if
		return valid;
	} // function

	/**
	 * Tester si le champ est renseigné avec une date
	 * 
	 * @param string _msg : Message d'erreur à afficher.
	 * @param string _format : Format de date à utiliser (par défaut : JJ/MM/AAAA).
	 * @param bool   _reformat : Détermine si la date doit être réécrite.
	 * @return bool Retourne true en cas de succès ou false sinon
	 */
	Validator.prototype.isDate = function(_msg, _format, _reformat) {
		var _format   = (_format || 'JJMMAAAA');
		var _reformat = (_reformat || false);
		var valid     = this.regExp_Date[_format].test(this.elementHTML.value);
		if ((valid) && (_reformat)) {
			var _results = this.regExp_Date[_format].exec(this.elementHTML.value);
			if (results[2].length == 1) {
				_results[2] = '0' + _results[2];
			} // if
			if (_results[3].length == 1) {
				_results[3] = '0' + _results[3];
			} // if
			this.elementHTML.value = _results[2] + '/' + _results[3] + '/' + _results[4];
		} // if
		if (!valid) {
			this.error(_msg);
		} // if
		return valid;
	} // function

	/**
	 * Testes si le champ est renseigné.
	 * 
	 * @param string _msg Message d'erreur
	 * @param array _optionsSuplementaire Tableau de valeurs pour lesquelles le
	 * champs est considéré comme vide/null
	 * @return bool Retourne true en cas de succès ou false sinon
	 */
	Validator.prototype.isNotEmpty = function(_msg, _optionsSupplementaire) {
		var _optionsSupplementaire = (_optionsSupplementaire || false);
		if (this.elementType == 'select') {
			var valid = (this.elementHTML.selectedIndex != -1);
		} else {
			var valid = ((this.elementHTML.value.length > 0) && (!this.regExp_Empty.test(this.elementHTML.value)));
		} // if
		if ((valid) && (_optionsSupplementaire)) {
			for (var _i = 0; _i < _optionsSupplementaire.length; _i++) {
				if (this.elementType == 'select'){
					valid = (this.elementHTML.options[this.elementHTML.selectedIndex].value != _optionsSupplementaire[_i]) * valid;
				} else {
					valid = (this.elementHTML.value != _optionsSupplementaire[_i]) * valid;
				} // if
			} // for
		} // if
		if (!valid) {
			this.error(_msg);
		} // if
		return valid;
	}

	/**
	 * Tester si le champs est renseigné avec une adresse de site Internet.
	 * 
	 * @param string _msg Message d'erreur
	 * @param string _format : Format de date à utiliser (par défaut : HOME_PAGE).
	 * @return bool Retourne true en cas de succès ou false sinon
	 */
	Validator.prototype.web = function(_msg, _format) {
		var _format   = (_format || 'HOME_PAGE');
		var valid = this.regExp_WebSite[_format].test(this.elementHTML.value);
		if (!valid) {
			this.error(_msg);
		} // if
		return valid;
	} // function
	
	Validator.prototype.isInteger = function(_msg ) {
	   var valid= true;
	   var test=parseInt(this.elementHTML.value);
	   if (isNaN(test)) valid=false;
	   if( valid )
	   		valid= test==this.elementHTML.value && test.toString()==this.elementHTML.value.toString();
		if (!valid) {
			this.error(_msg);
		} // if
		return valid;
	} // function
	
	/**
	 * Tester l'extention des fichier .
	 * @param string _msg Message d'erreur
	 * @param array  _ext Tableau des extention autorisée pour le fichier.
     */
    Validator.prototype.file=function(_msg, _ext){
    	var valid = false;
    	if (this.elementHTML.value.indexOf('.',0) != -1) {
			var tab_file = this.elementHTML.value.split('.');
			var extention = tab_file[tab_file.length-1];
			for (var i in _ext)
			{
				if (extention.toLowerCase() == _ext[i]){
					valid = true;
				}
			}
    	}
    	if (!valid) {
			this.error(_msg);
		} 
		return valid;
    }

}
