/**
 * Plugin hoverizeList.
 *
 * Dépendence: - jquery
 *             - scripts/View/ViewOther/ViewHeader.js : Test sur userAgent mobile.
 *
 */
(function($) {
    $.fn.extend({
        hoverizeList: function(options) {

            positionTab = {};		//	array(	array(left, top, width, height),

            var calculatePositionTab = function(elements) {
                //init
                var cpt = 0;
                var tot = elements.length; //nombre de <li>
                //pour chaque <li>
                $.each(elements, function() {
                    //récupération de l'image située dans le <li>
                    var img = $(this).find('img:first').get(0);
                    var imgWidth, imgHeigth;

                    imgWidth = $(img).width();
                    imgHeight = $(img).height();
                    //determination du positionnement
                    var pos = $(this).position();
                    var width, height, left, top;

                    width = 50;
                    height = Math.floor(imgHeight * width / imgWidth);
                    left = Math.floor(pos.left - imgWidth - 10);
                    if (tot > 1) {
                        top = Math.floor(pos.top - (imgHeight - $(this).height()) * cpt / (tot - 1));
                    } else {
                        top = Math.floor(pos.top);
                    }

                    //enregistrement des infos
                    var data = new Array();
                    data[0] = left;
                    data[1] = top;
                    data[2] = width;
                    data[3] = height;
                    positionTab[$(img).attr('src')] = data;
                    cpt++;
                });
            };

            var isInMobileEnvironment = function() {
                return isResponsiveMode();
            }


            // Dans le cas d'un support mobile, on ne Hoverize pas.
            if (isInMobileEnvironment())
                return;
            else 
                return this.each(function() {

                    //creation de la div mobile qui va suivre la souris
                    var div = $('<div></div>').addClass('cat-img');
                    $(document.body).append(div);
                    $(div).css({position: 'absolute', 'top': '0px', 'left': '0px'});

                    //récupération de l'element <ul> (note le :first limite au premier ul, on peut avoir
                    //une seule image pour plusieurs listes en l'enlevant)
                    var conteneur = $(this).find('ul:first');
                    //récupération de ou des element <li>
                    var elements = conteneur.find('li');

                    //calcul des positions
                    calculatePositionTab(elements);

                    // On enregistre l'évènement "mouseover" si le navigateur n'est pas un appareil mobile OSX (iPad ou iPhone).
                    // Ceci évite d'avoir à cliquer 2x pour ouvrir l'onglet.
                    if (false === isOsxMobileDevice()) {
                        //pour chaque <li>
                        $.each(elements, function() {
                            //récupération de l'image située dans le <li>
                            var img = $(this).find('img').clone();
                            //ajout de l'evenement mouseover sur le <li>
                            $(this).mouseover(function(e, fadeIn) {
                                data = positionTab[img.attr('src')];
                                $(img).removeClass('hidden');
                                var _div = $(div);
                                if (fadeIn) {
                                    _div.hide();
                                }
                                _div.css({left: data[0], top: data[1]}).html(img);
                                if (fadeIn) {
                                    _div.fadeIn(1000);
                                }
                            });
                        });
                    }

                    //hack for opera : refresh page when all img loaded 
                    if (typeof opera == 'object') {
                        var cpt = 0;
                        var n = $("li img").length;
                        $("li img").each(function() {
                            $(this).load(function() {
                                cpt++;
                                if (cpt == n) {
                                    calculatePositionTab(elements);
                                    $(elements[0]).trigger('mouseover', true);
                                }
                            });
                        });
                    }
                    //Evenements
                    //définition de l'évenement resize sur la fenetre
                    $(window).resize(function() {
                        calculatePositionTab(elements);
                        $(elements[0]).trigger('mouseover', true);
                    });

                    //définition de l'évenement mouseout sur le <ul>
                    $(this).mouseout(function(e) {
                        $(elements[0]).mouseover();
                    });
                    //déclenchement de l'évenement: on place la div sur le premier <li> et on affiche la premiere image
                    $(elements[0]).trigger('mouseover', true);
                });
        }
    });

})(jQuery);
