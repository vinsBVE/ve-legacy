/**
 * Classe ProgressBarEvent
 * Assure la gestion des évènements et l'animation de la barre de progression
 */
var ProgressBarEvent = function(baseUrl){
    //L'url du répertoire ProgressBar
    this.baseUrl = baseUrl;
    //Position actuelle de la barre de progression (en %)
    this.currentPercentage = 0;
    //La progressKey associé à un upload de fichier (uniquement pour l'upload de fichier)
    this.progressKey = false;
    //Le nombre de connexion ajax simultanée (uniquement pour l'upload de fichier)
    this.nbMaxActiveConnection = 5;
    //La fréquence d'envoi des appels ajax (en ms) (uniquement pour l'upload de fichier)
    this.ajaxRequestCallFrequency = 1000;
    //Message affiché à la fin de l'uplaod
    this.successMessage;
    //Message affiché en cas d'erreur d'upload
    this.failureMessage;
};

/**
 * Réinitialise la barre de progression
 */
ProgressBarEvent.prototype.reset = function(){
    this.currentPercentage = 0;
    this.updatePosition(0);
};

/**
 * Initialise le chemin de la barre de progression et spécifie 
 */
ProgressBarEvent.prototype.setBackgroundImage = function(baseImgUrl, color){
    $('progressBarImg').style.backgroundImage = 'url('+baseImgUrl+'/progressBar_'+color+'.png)';
};

/**
 * Mise à jour de la barre d'upload en fonction du pourcentage donné
 * @param percentage  le nouveau pourcentage de progression de la barre
 */
ProgressBarEvent.prototype.updatePosition = function(percentage){
    var returnValue = false;
    //Update si et seulement si le pourcentage donné est supérieur au pourcentage actuel
    if(percentage > this.currentPercentage){
        var progressBar = $('progressBarImg');
        //Nb de pixel équivalent à 1%
        var pxPerPercent = progressBar.width / 100;
        var initialPosition = progressBar.width + 1;
        var newPosition = initialPosition + Math.round( percentage * pxPerPercent );
        progressBar.style.backgroundPosition = newPosition+'px';
        progressBar.setAttribute('alt', percentage+'%');
        $('progressBarPercent').innerHTML = percentage+'%';
        this.currentPercentage = percentage;
        returnValue = true;
    }
    return returnValue;
};

/**
 * Modifie le texte au dessus de la barre de progression
 * @param text  le texte de remplacement
 */
ProgressBarEvent.prototype.updateText = function(text){
    $('progressBarText').innerHTML = text;
};

/**
 * Dévérouille le bouton de validation
 */
ProgressBarEvent.prototype.unlockCloseButton = function(text){
};

/**
 * Initialise le message d'upload terminé
 */
ProgressBarEvent.prototype.setSuccessMessage = function(message){
    this.successMessage = message;
};

/**
 * Initialise le message d'erreur d'upload
 */
ProgressBarEvent.prototype.setFailureMessage = function(message){
    this.failureMessage = message;
};

/**
 * Initialise la progressKey (uniquement pour l'upload de fichier)
 * @param progressKey  la clé de progression de l'upload de fichier à traiter
 */
ProgressBarEvent.prototype.setProgressKey = function(progressKey){
    this.progressKey = progressKey;
};
