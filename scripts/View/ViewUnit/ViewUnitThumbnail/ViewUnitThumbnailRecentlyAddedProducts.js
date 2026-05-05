$(document).ready(function(){
    $(".product-toolip-description").live("mouseenter", function(){
        var translationButtonElement = $(this).children(".product-toolip-translate-button");

        // On supprime l\'écouteur sur le clic du bouton de traduction.
        translationButtonElement.unbind("click");

        // On enregistre l'écouteur sur clic du bouton de traduction pour l'afficher ou la masquer.
        // Si on n'utilise pas la fonction bind, l'évèmenement ne s'arrête pas et redirige vers le stand du produit.
        // On est obligé de le faire ici à cause de la rotation des produits en ajax qui fait perdre l'évènement.
        translationButtonElement.bind("click", function(e){
             // On récupère les éléments.
             var parentElement            = $(this).parent();
             var descriptionElement       = $(parentElement).children(".product-toolip-description-content");
             var translationElement       = parentElement.children(".product-toolip-translate-content");
             var translationButtonElement = parentElement.children(".product-toolip-translate-button").children(".fond");
             var tmpDescription           = descriptionElement.html();
             var labelToggleTmp           = translationButtonElement.html();

             // On déplace les textes.
             descriptionElement.html(translationElement.html());
             translationElement.html(tmpDescription);
             translationButtonElement.html(labelToggleTranslation);
             labelToggleTranslation = labelToggleTmp;

             e.preventDefault();
             e.stopPropagation();
             e.stopImmediatePropagation();
             return false;
        });

        translationButtonElement.fadeIn(100);
    });

   $(".product-toolip").live("mouseenter", function(){
        var childElement = $(this).children(".product-toolip-description");
        var translationButtonElement = $(childElement).children(".product-toolip-translate-button");
        translationButtonElement.fadeIn(100);
    });

});
