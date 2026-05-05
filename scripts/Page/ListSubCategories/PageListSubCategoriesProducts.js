function hoverizeThumbnail(){
    $(".thumbnail-recent-product").unbind("mouseenter").bind("mouseenter", function() {
        $(this).hoverize({linkSelector:"a", defaultOverCssClass:"rolloverNoBorders"});
        $.hrefizer();
    });
}

var loop = "10s";
var adBanner = function() {
    var params = {
        _r : Math.floor(Math.random()*51),
        _catId: currentCatId
    };
    var callback = function(html){
        if(html) {
            $(".thumbnail-recent-product").unbind("mouseenter");
            $(".thumbnail-list").find("p,img").fadeOut("slow", function() {
                $(".thumbnail-list").html(html);
                hoverizeThumbnail();
                $(this).fadeIn("slow");
            });
        }
    };

    $(this).ajaxer("/ajax/ajaxListRecentlyAddedProducts.xml", params, callback);
};

/**
 * Démarre la rotation des produits récents.
 *
 * @return void
 */
function startRecentProductsRotation() {
    $('.recent-products-list').everyTime(loop,adBanner,10);
}

/**
 * Arrête la rotation des produits récent.
 *
 * @return void
 */
function stopRecentProductRotation() {
    $('.recent-products-list').stopTime(loop, adBanner);
}

$(document).ready(function(){
    hoverizeThumbnail();
    startRecentProductsRotation();
});
