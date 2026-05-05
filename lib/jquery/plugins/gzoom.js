/*!
 * jQuery gzoom 0.1
 * 2009 Giovanni Battista Lenoci <gianiaz@gianiaz.net>
 *
 * Based on minizoomPan plugin of Gian Carlo Mingati Version: 1.0 (18-JUNE-2009) http://www.gcmingati.net/wordpress/wp-content/lab/jquery/minizoompan/
 * Inspiration from jquery lightbox plugin http://leandrovieira.com/projects/jquery/lightbox/
 * Dual licensed under the MIT and GPL licenses:
 * http://www.opensource.org/licenses/mit-license.php
 * http://www.gnu.org/licenses/gpl.html
 *
 * Requires:
 * jQuery v1.3.2 or later
 * jQuery ui.core.js v.1.7.1
 * jQuery ui.slider.js v.1.7.1
 *
 */
jQuery.fn.gzoom = function(settings) {
    settings = jQuery.extend({
        sW: 10, // small image width
        sH: 10, // small image height
        lW: 20, // large image width
        lH: 20, // large image height
        iW: 20, // large image height
        iH: 20, // large image height
        margin: '0px 0px 0px 0px', // large image height
        frameColor: "#cecece",
        frameWidth: 1,
        movediv: 'none',
        isZoomed: false
    }, settings);

    return this.each(function(){

        var swapped = false;

        var $div = jQuery(this).css({
            width: settings.sW,
            height: settings.sH,
            overflow:'hidden'
        }).addClass("minizoompan");
        $div.css({
            width:settings.sW,
            height:settings.sH
            });
        var ig = $div.children().css({
            position: "relative"
        });
        ig.css({
            width: 'auto',
            height: 'auto'
        });
        var ratioW = ig.width()/settings.sW;
        var ratioH = ig.height()/settings.sH;
        if(ratioW > ratioH){
            settings.iW = settings.sW;
            settings.iH = 'auto';

        }else if(ratioW < ratioH){
            settings.iH = settings.sH;
            settings.iW = 'auto';
        }else{
            settings.iW = settings.sW;
            settings.iH = settings.sH;
        }
        settings.lW = ig.width();
        settings.lH = ig.height();

        ig.width(settings.iW);
        ig.height(settings.iH);


        ig.css({
            width: settings.iW,
            height: settings.iH
        });
        var margintop = '0px';
        var marginleft = '0px';
        if($div.height() > ig.height()){
            margintop = (($div.height() - ig.height())/2) + "px";
        }
        if($div.width() > ig.width()){
            marginleft = (($div.width() - ig.width())/2) + "px";
        }

        settings.margin = margintop+' 0px 0px ' + marginleft;
        ig.css({
            margin: settings.margin
        });

        if(settings.movediv != 'none'){
            $("#"+settings.movediv).click(function(e){
                $div.click(e);
            });
            var $divtomove = $("#"+settings.movediv);
        }else{
            var $divtomove = $div;
        }


        $divtomove.mousemove(function(e){

            if(true == settings.isZoomed){
                var divWidth = $divtomove.width();
                var divHeight = $divtomove.height();
                var igW = ig.width();
                var igH = ig.height();
                var dOs = $divtomove.offset();
                var leftPan = (e.pageX - dOs.left) * ($div.width() - igW) / (divWidth+settings.frameWidth*2);
                var topPan = (e.pageY - dOs.top) * ($div.height() - igH) / (divHeight+settings.frameWidth*2);
                ig.css({
                    left: leftPan,
                    top: topPan
                });

                return false;
            }
        });

        $divtomove.click(function(e){

            if(false == settings.isZoomed){
                ig.css({
                    width: 'auto',
                    height: 'auto',
                    margin: '0px 0px 0px 0px'
                });
                var divWidth = $div.width();
                var divHeight = $div.height();
                var igW = settings.lW;
                var igH = settings.lH;
                var dOs = $div.offset();
                var leftPan = (e.pageX - dOs.left) * (divWidth - igW) / (divWidth+settings.frameWidth*2);
                var topPan = (e.pageY - dOs.top) * (divHeight - igH) / (divHeight+settings.frameWidth*2);
                ig.css({
                    left:leftPan,
                    top:topPan
                });
                settings.isZoomed = true;
                $div.removeClass('zoom');
                $divtomove.removeClass('zoom');
                $divtomove.addClass('hand');
            }else{
                ig.css({
                    width: settings.iW,
                    height: settings.iH,
                    margin: settings.margin,
                    left:0,
                    top:0
                });
                settings.isZoomed = false;
                $divtomove.removeClass('hand');
                $div.addClass('zoom');
                $divtomove.addClass('zoom');
            }
            return false;
        });
        $div.click(function(e){
            if(false == settings.isZoomed){
                ig.css({
                    width: 'auto',
                    height: 'auto',
                    margin: '0px 0px 0px 0px'
                });
                var divWidth = $div.width();
                var divHeight = $div.height();
                var igW = settings.lW;
                var igH = settings.lH;
                var dOs = $div.offset();
                var leftPan = (e.pageX - dOs.left) * (divWidth - igW) / (divWidth+settings.frameWidth*2);
                var topPan = (e.pageY - dOs.top) * (divHeight - igH) / (divHeight+settings.frameWidth*2);
                ig.css({
                    left:leftPan,
                    top:topPan
                });
                settings.isZoomed = true;
                $div.removeClass('zoom');
                $divtomove.removeClass('zoom');
                $divtomove.addClass('hand');
            }else{
                ig.css({
                    width: settings.iW,
                    height: settings.iH,
                    margin: settings.margin,
                    left:0,
                    top:0
                });
                settings.isZoomed = false;
                $divtomove.removeClass('hand');
                $div.addClass('zoom');
                $divtomove.addClass('zoom');
            }
            return false;
        });



    });

};