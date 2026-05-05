/**
 * Classe FileUploadProgressBar
 * Elle permet la modification automatique des formulaires d'une page afin de leur associer une barre de progression
 * @param progressKey  la clé de progression associé à l'upload
 * @param baseUrlProgressBar  l'url du répertoire ProgressBar
 */
var FileUploadProgressBar = function(progressKey, baseUrlProgressBar){
    //La progressKey associé à l'upload
    this.progressKey = progressKey;
    //Instanciation de la progressBar
    this.progressBar = new ProgressBar(baseUrlProgressBar);
    //Liste des évènements "onsubmit" de chaque formulaire
    this.formOnSubmitFunctions = new Array();
    //Liste des évènements "submit" de chaque formulaire
    this.formSubmitFunctions = new Array();
};

/**
 * Initialise les formulaires d'upload disponibles sur la page
 */
FileUploadProgressBar.prototype.init = function(){
    
    //Nombre de formulaire d'upload présent sur la page
    var nbFormUpload = 0;
    //Récupération de tous les formulaires de la page
    var tabForm = document.forms;
    for(var i = 0; i < tabForm.length ; i++){
        //Si il s'agit d'un formulaire d'upload
        if(tabForm[i].enctype.toLowerCase() == 'multipart/form-data'){
            var tabFormElements = tabForm[i].elements;
            var k = 0;
            var isFindInputFile = false;
            while(k < tabFormElements.length && isFindInputFile == false){
                //Et si le formulaire contient au moins un élément input...
                if(tabFormElements[k].nodeType == 1){
                    //...de type "file"
                    if(tabFormElements[k].getAttribute('type') == 'file'){
                        //Modification du formulaire
                        this.updateForm(tabForm[i]);
                        isFindInputFile = true;
                        nbFormUpload++;
                    }
                }
                k++;
            }
        }
    }
    
    //Si il existe au moins un formulaire d'upload sur la page
    if(nbFormUpload > 0){
        //Ajout de la barre de progression
        this.progressBar.add();
    }
    
};

/**
 * Modifie le formulaire html pour lui associer la barre de progression
 * @param form  le formulaire à modifier
 */
FileUploadProgressBar.prototype.updateForm = function(form){
    
    //Ajout du champ caché APC_UPLOAD_PROGRESS
    var input = document.createElement('input');
    input.setAttribute('type', 'hidden');
    input.setAttribute('name', 'APC_UPLOAD_PROGRESS');
    input.setAttribute('id', form.name+'_progressKey');
    input.setAttribute('value', this.progressKey);
    form.insertBefore(input,form.firstChild);
    
    //Récupération de l'instance de FileUploadProgressBar afin de la rendre accessible dans les évènements "onsubmit" et "submit" du formulaire
    var _this = this;
    
    //Récupération de l'évènement "onsubmit" du formulaire
    this.formOnSubmitFunctions[form.id] = form.onsubmit;
    
    //Surcharge de l'évènement "onsubmit" du formulaire
    form.onsubmit = function(){
        //console.log('onsubmit');
        //Dans ce contexte, "this" désigne le formulaire et "_this" l'instance de fileUploadProgressBar
        var form = this;
        var onSubmitReturn = true;
        //Exécution du javascript récupéré précédement dans le onsubmit
        if(_this.formOnSubmitFunctions[form.id] != null){
            onSubmitReturn = _this.formOnSubmitFunctions[form.id]();
        }
        if(onSubmitReturn != false){
            //Soumission du formulaire
            form.submit();
        }
        else{
            return false;
        }
    };
    
    //Récupération de l'évènement "submit" du formulaire
    form.original_submit = form.submit;
    
    //Surcharge de l'évènement "submit" du formulaire
	form.submit = function(){
	    //console.log('submit');
	    //Dans ce contexte, "this" désigne le formulaire et "_this" l'instance de fileUploadProgressBar
        var form = this;
		//Affichage de la barre de progression
        _this.progressBar.launch(_this.progressKey);
        //Soumission du formulaire
		form.original_submit();
    };
};
