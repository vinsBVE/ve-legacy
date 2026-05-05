/**
 * Classe ProgressBar
 * Assure la création de la barre de progression
 */
var ProgressBar = function(baseUrl){
    //L'url du répertoire ProgressBar
    this.baseUrl = baseUrl;
    //Hauteur et largeur de l'iframe
    this.height = 120;
    this.width = 400;
};

/**
 * Création de l'iframe contenant la barre de progression
 */
ProgressBar.prototype.add = function(){
    //Création de l'iframe
    var iframeProgressBar = document.createElement('iframe');
    iframeProgressBar.setAttribute('id', 'iframeProgressBar');
    iframeProgressBar.setAttribute('name', 'iframeProgressBar');
    iframeProgressBar.setAttribute('src', this.baseUrl+'/progressBar.php');
    iframeProgressBar.style.width = this.width+'px';
    iframeProgressBar.style.height = this.height+'px';
    iframeProgressBar.style.marginTop = '-'+Math.round(this.height/2)+'px';
    iframeProgressBar.style.marginLeft = '-'+Math.round(this.width/2)+'px';
    iframeProgressBar.frameBorder = 0;
    //Ajout de l'iframe dans la page
    document.body.appendChild(iframeProgressBar);
    
    //Création de la div de recouvrement
    var divWaitingProgressBar = document.createElement('div');
    divWaitingProgressBar.setAttribute('id', 'divWaitingProgressBar');
    divWaitingProgressBar.style.height = windowHeight()+'px';
    //Ajout de la div dans la page
    document.body.appendChild(divWaitingProgressBar);
};

/**
 * Affiche l'iframe contenant la barre de progression
 */
ProgressBar.prototype.show = function(){
    var _this = this;
    $('divWaitingProgressBar').style.display = 'block';
    $('iframeProgressBar').style.display = 'block';
};

/**
 * Cache l'iframe contenant la barre de progression
 */
ProgressBar.prototype.hide = function(){
    $('iframeProgressBar').style.display = 'none';
    $('divWaitingProgressBar').style.display = 'none';
    window.iframeProgressBar.oProgressBarEvent.reset();
};

/**
 * Lance le traitement automatique de la progression de l'upload de fichier (uniquement pour l'upload de fichier)
 */
ProgressBar.prototype.launch = function(progressKey){
    this.show();
    window.iframeProgressBar.oProgressBarEvent.setProgressKey(progressKey);
};
