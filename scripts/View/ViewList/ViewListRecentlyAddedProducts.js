/**
 * Retardateur d'ouverture des tooltip.
 */
var tooltipTimer = false;
 
/**
  * Définit si une toolotip est ouverte et verrouille l'ouverture éventuelle des autres tooltip.
  */
var toolTipOpened = false;

/**
 * Définit si la rotation des produits a été arrêtée.
 */
var productRotationStopped = false;

$(document).ready(function(){
    // Affiche la tooltip.
    var clsObserverName = '.thumbnail-recent-product-observer';
    $(clsObserverName).live('mouseenter', function(e){
        if (false === toolTipOpened) {
            // On vérouille l'ouverture des autres tooltip.
            toolTipOpened = true;
            
            // On arrête la rotation des produits.
            stopRecentProductRotation();
            productRotationStopped = true;
            
            var productId = $(this).attr('id').split('_');
            var tooltipId = '#product-toolip-container_' + productId[1];
            
            var imageElement = $(tooltipId).children('.product-toolip').children('.product-toolip-image');
            
            // Si la description est vide (en cas de traduction), on récupère le contenu en js.
            var descriptionContentElement = $(tooltipId + ' .product-toolip .product-toolip-description .product-toolip-description-content');
            if ('' == descriptionContentElement.html()) {
                descriptionContentElement.html(recentProductDescription[productId[1]]);
            }
            // Si l'image de la tooltip n'a pas été récupérée on le fait avant d'afficher la tooltip.
            // Ceci pour que le calcule de la position soit correcte.
            if (imageElement.children('img').length == 0) {
                // On récupère l'url de l'image "p" et on remplace par le "m2".
                // Ceci afin de ne pas afficher 2 images pour les robots.
                var imageUrl = $('#product-thumbnail_' + productId[1] + ' .product-zone-item .prod-img .img').attr('src').replace("/photo-p/", "/photo-m2/");
                
                imageElement.append('<img src="' + imageUrl + '" alt="" />');
                
                // Une fois l'image chargée, on repositionne la tooltip.
                imageElement.children('img').load(function(e) {
                    moveAndShowToolTip(productId[1]);
                });
            } else {
                moveAndShowToolTip(productId[1]);
            }
        }
    });
    
    // Si la souris quitte le produit avant que la tooltip ne soit ouverte.
    $(clsObserverName).live('mouseleave', function(e){
        resetTooltipPoperties();
    });
    
    // Si la souris de quitte la tooltip.
    $('.product-toolip-container').live('mouseleave', function(e){
        // On ferme la tooltip.
        $(this).fadeOut();
        resetTooltipPoperties();
     });

     /**
      * Remet à zéro les propriétés des tooltip.
      * 
      * @return void
      */
     function resetTooltipPoperties() {
        // On supprime le timer s'il a été créé.
        if (tooltipTimer) {
            clearTimeout(tooltipTimer);
        }
        
        // On relance la rotation des produits, si elle a été arrêtée.
        if (true === productRotationStopped) {
            startRecentProductsRotation();
            productRotationStopped = false;
        }
        
        // On dévérouille l'ouverture des tooltip, si nécessaire.
        if (true === toolTipOpened) {
            toolTipOpened = false;
        }
     }
     
     /**
      * Déplace la tooltip dans la zone visible et l'affiche.
      * 
      * @param String productId Identifiant du produit de la tooltip.
      * 
      * @return void
      */
     function moveAndShowToolTip(productId) {
        var offset  = 5;
        var padding = 10;
        
        var parentElement  = $('#thumbnail-recent-product_' + productId);
        var toolTipElement = $('#product-toolip-container_' + productId);
        
        // Définit les dimensions et le positionnement de la tooltip sur la page globale.
        var parentX, parentY, parentW, parentH, toolTipX, toolTipY, toolTipW, toolTipH, toolTipLeft, toolTipTop;
        var winW, winH, winScrollLeft, winScrollTop;
        parentX       = parentElement.offset().left;
        parentY       = parentElement.offset().top;
        parentW       = parentElement.outerWidth();
        parentH       = parentElement.outerHeight();
        toolTipW      = toolTipElement.outerWidth();
        toolTipH      = toolTipElement.outerHeight();
        toolTipLeft   = parentX - Math.round(((toolTipW - parentW) / 2));
        toolTipTop    = parentY - Math.round(((toolTipH - parentH) / 2));
        toolTipX      = Math.round(parentX - toolTipLeft);
        toolTipY      = Math.round(parentY - toolTipTop);
        winScrollLeft = $(window).scrollLeft();
        winScrollTop  = $(window).scrollTop();
        winW          = $(window).width() + winScrollLeft;
        winH          = $(window).height() + winScrollTop;
        
        // Repositionnement de la tooltip dans la partie visible.
        // Si l'extrémité droite de la tooltip dépasse la fenêtre.
        if((toolTipW + toolTipLeft) > winW) {
            toolTipLeft -= ((toolTipW + toolTipLeft) - winW);
            toolTipLeft -= offset;
            
            if (toolTipLeft <= 0) {
                toolTipLeft = offset;
            }
        }
        
        // Si l'extrémité basse de la tooltip dépasse de la fenêtre.
        if((toolTipH + toolTipTop) > winH) {
            toolTipTop -= ((toolTipH + toolTipTop) - winH);
            toolTipTop -= offset;
            
            if (toolTipTop <= 0) {
                toolTipTop = offset;
            }
        }
        
        if (toolTipTop < winScrollTop) {
            toolTipTop = winScrollTop + offset;
        }
        
        if (toolTipLeft < winScrollLeft) {
            toolTipLeft = winScrollLeft  + offset;
        }
        
        // On repositionne la tooltip.
        toolTipElement.css({'top': toolTipTop + 'px', 'left': toolTipLeft + 'px'});
        tooltipTimer = setTimeout (function(){
            $('#product-toolip-container_' + productId).fadeIn(800);
        }, 1000);
     }
});
