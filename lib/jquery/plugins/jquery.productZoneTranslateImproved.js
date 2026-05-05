/**
 * Amélioration pour le tableau de résultat Produit du plugin productZoneTranslate.
 *
 * @class productZoneTranslateImproved
 */
(function($){
    $.fn.productZoneTranslateImproved = function(options) {
        var defaults = {
            /**
             * ?
             */
            keepAlive: false,

            maxWidth: "200px",

            /**
             * Marge ajouté autours de la tooltip si ell est repositionnée en bord du canevas.
             *
             * @var integer edgeOffset
             */
            edgeOffset: 5,

            /**
             * Délais avant l'affichage de la tooltip (en miliseconde).
             *
             * @var integer delay
             */
            delay: 500,

            /**
             * Durée de l'animation affichant la tooltip.
             *
             * @var integer fadeIn
             */
            fadeIn: 200,

            /**
             * Durée de l'animation masquant la tooltip.
             *
             * @var integer fadeOut
             */
            fadeOut: 200,

            /**
             * Type d'affichage des produits (aussi appelé displayMode) : "thumnail" ou "tile".
             *
             * @var string fadeIn
             */
            view: "tile",

            /**
             * Tableau contenant les IDV de la langue courante du portail à
             * aficher dans la tooltip.
             *
             * De la forme : [productId => IDP, productId => IDP, ...]
             *
             * @var array textOrig
             */
            textOrig: descriptionOrig,

            /**
             * Tableau contenant les IDV en langue anglaise.
             *
             * De la forme : productId => IDV, productId => IDV, ...
             *
             * @var array textEn
             */
            textEn: descriptionEn,

            /**
             * Texte du bouton "voir la traduction" lorsque la traduction
             * est affiché.
             *
             * @var string
             */
            toggleTradButtonLabel: '',

            /**
             * Texte du bouton "voir la traduction lorsque le texte en
             * anglais est affiché.
             *
             * @var string
             */
            toggleTradButtonLabelEn: '',

            /**
             * Texte du bouton "En savoir plus" permettant d'accéder au stand
             * du produit cournt.
             *
             * @var string
             */
            seeMoreButtonLabel: '',

            /**
             * Intégration Google Analytics.
             *
             * Si spécifié, active la génération de statistique dans GA lors de
             * l'affichage de la Tooltips.
             *             *
             * @var object|null Un object de la forme : {'category':'', 'action':'', 'label':''} (définir le label a null pour ne pas l'utiliser).
             */
            googleAnalytics: null,

            /*******************************************************************
             * Liste de sélecteurs permettant de récupérer dans le code
             * les informations nécessaires à la génération de la tooltip.
             ******************************************************************/

            /**
             * Permet de trouver l'élément racine du porduit courant :
             * le noeud cervant de base à tous les autres sélecteurs.
             *
             * Ce sélecteur est appliqué dans ce context :
             *      $(this).parents(opts.selectorCurrentProductBlock);
             *
             * Ou "this" est l'élément actuellement survolé par la souris.
             *
             * @var string selectorCurrentProductBlock
             */
            selectorCurrentProductBlock: null,

            /**
             * Depuis l'élement racine du produit, ce sélecteur permet
             * de trouver le liens possédant le href pointant vers le
             * stand.
             *
             * @var string selectorLinkProductStand
             */
            selectorLinkProductStand: null,

            /**
             * Depuis l'élément racine du produit, ce sélection permet
             * de trouver l'image représentant le produit (afin d'en
             * récupérer l'adresse de l'image).
             *
             * @var string selectorProductImage
             */
            selectorProductImage: null,

            /**
             * Depuis l'élément racine du produit, ce sélecteur permet
             * de trouver le bloc contenant le logo de la société (afin
             * d'en récupérer la hauteur en pixel).
             *
             * @var string selectorCompanyBlock
             */
            selectorCompanyBlock: null,

            /**
             *
             * @var string
             */
            tootipsTemplate: '\
                    <div id="sPopupProduct-container">\n\
                        <div id="sPopupProduct-popup">\n\
                            <div class="medium-stand-picture">\n\
                                <a class="standLink" href="#">\n\
                                    <img alt="" class="image" />\n\
                                </a>\n\
                            </div>\n\
                            \n\
                            <div class="product-info">&nbsp;</div>\n\
                            \n\
                            <div class="stand-description" style="display: none;">\n\
                                <a class="standLink" href="#">\n\
                                    <p class="descriptionText">&nbsp;</p>\n\
                                </a>\n\
                            </div>\n\
                            \n\
                            <div>\n\
                                <div class="seeMoreTextButton button" style="display: none;">\n\
                                    <div class="labelButton">See more</div>\n\
                                </div>\n\
                                \n\
                                <div class="toggleTradButton button" style="display: none;">\n\
                                    <div class="labelButton">&nbsp;</div>\n\
                                </div>\n\
                            </div>\n\
                            \n\
                            <div style="clear:both;"></div>\n\
                        </div>\n\
                    </div>\n\
                '
        };

        // Objet listerner permet d'instancier une seule fois l'ecouteur.
        var listenerProductHover = null;
        var listenerPopupToogleTradClick = null;

        // Fusion des parmètres par défaut et des paramètres de l'utilisateur.
        var opts = $.extend({}, defaults, options);

        //
        var timeout = false;

        // Initialisation du code HTML de la tooltips et insertion dans le DOM à la fin du body.
        if ($("#tiptip_holder").length == 0) {
            var htmlContent = opts.tootipsTemplate;
            var htmlContainer = $('<div id="tiptip_holder" style="max-width:' + opts.maxWidth + '; min-height:60px"></div>');

            $("body").append(htmlContainer.html(htmlContent));
        }

        // On recherche les élément du DOM dont on a besoin.
        var tiptip_holder = $("#tiptip_holder");
        var tiptip_content = $("#sPopupProduct-popup");

        // var : true pour affiche la popup, false, n'affiche pas la popup
        var viewProductZone = false;
        var postIDVal = null;

        /**
         * Met à jour le contenu de la tootolp (image, lien, texte) en fonction du produit survolé
         *
         * @param currentProduct element
         */
        function loadDataInTooltip(currentProduct) {
            var elemName = currentProduct.name;
            if (null == elemName) {
                elemName = $(currentProduct).attr('name');
            }

            var postValSplitter = elemName.split("_");
            postIDVal = postValSplitter[1];

            /*
             * Mise à jour des textes.
             */
            // Récupération du kw, nom de marque, et éventuelement de la longueur du produit.
            tiptip_holder.find('.product-info').html(currentProduct.find('.product-info').html());

            // Si les infos produits ont été racourci ont récupère la version complète à afficher.
            tiptip_holder.find('.product-info span[title]').each(function() {
                $(this).text($(this).attr('title'));
            });

            var tradButton = tiptip_content.find('.toggleTradButton');

            // Insertion de l'IDPText.
            var currentIdp = null;
            if (opts.textEn[postIDVal] != undefined) {
                currentIdp  = opts.textEn[postIDVal];
            } else if (opts.textOrig[postIDVal] != undefined) {
                currentIdp  = opts.textOrig[postIDVal];
            }

            if (null != currentIdp) {
                tiptip_content.find(".stand-description .descriptionText").html(currentIdp);
                tiptip_content.find(".stand-description").show();

                // Affichage du boutton traduction dans la tooltip (uniquement
                // si une traduction est dispobible).
                if (opts.textEn[postIDVal] != null
                    && opts.textOrig[postIDVal] != null) {
                    tradButton.find('.labelButton').html(opts.toggleTradButtonLabelEn);
                    tradButton.attr("id","toggleTradID_" + postIDVal)
                    tradButton.show();
                } else {
                    tradButton.hide();
                }

                tiptip_content.find('.seeMoreTextButton .labelButton').html(opts.seeMoreButtonLabel);
                tiptip_content.find('.seeMoreTextButton').show();
            } else {
                tiptip_content.find(".stand-description").hide();
            }

            /*
             * Mise à jour du lien vers le stand.
             */
            var standLinkNode = currentProduct.find(opts.selectorLinkProductStand);

            // Si le lien est hashé, on le décompose.
            if ((standLinkNode.attr('href') == undefined || standLinkNode.attr('href') == '')
                && standLinkNode.attr('rel') != undefined) {
                standLinkNode.hrefizer();
            }

            // Mise en place du lien dans la tooltip.
            tiptip_content.find('a.standLink').attr('href', standLinkNode.attr('href'));
            tiptip_content.find('.seeMoreTextButton').unbind('click').bind('click', function() {
                window.location = standLinkNode.attr('href');
            });

            /*
             * Mise à jour de l'image.
             */
            imageProduct = currentProduct.find(opts.selectorProductImage);
            // Récupération de l'url de l'image et remplacement par une taille supérieure.
            if ('thumbnail' == opts.view) {
                tiptip_content.find('div.medium-stand-picture img').attr('src', imageProduct.attr('src').replace('photo-m', 'photo-m2'));
            } else if ('tile' == opts.view) {
                tiptip_content.find('div.medium-stand-picture img').attr("src", imageProduct.attr('src').replace('photo-pp', 'photo-m2').replace('.gif', '.jpg'));
            } else {
                console.error('Type d\'affichage non supporté : "' + opts.view + '".');
            }

            currentProduct.find('div.medium-stand-picture img').attr('alt', imageProduct.attr('alt'));
        }

        /**
         * Traduit le contenu de la div (passe du textEn => textOrig et inversement)
         *
         * @param toggleTradButtonClicked element Le boutton cliqué.
         */
        function translateIDV(toggleTradButtonClicked) {
            var labelButtonNode = toggleTradButtonClicked.find(".labelButton");
            var labelButtonText = labelButtonNode.html();
            var productId = toggleTradButtonClicked.attr('id').replace('toggleTradID_', '');

            if (labelButtonText != opts.toggleTradButtonLabelEn) {
                toggleTradButtonClicked.find(".labelButton").html(opts.toggleTradButtonLabelEn);
                tiptip_content.find("p.descriptionText").html(opts.textEn[productId]);
            } else {
                toggleTradButtonClicked.find(".labelButton").html(opts.toggleTradButtonLabel);
                tiptip_content.find("p.descriptionText").html(opts.textOrig[productId]);
            }
        }

        /**
         *
         * @param currentElement element
         */
        function active_tiptip(currentElement){
            viewProductZone = true;

            loadDataInTooltip(currentElement);
            tiptip_holder.hide().removeAttr('class').css('margin', '0');

            // Récupération de positions et de dimension utile au poistionement.
            var left = parseInt(currentElement.offset()['left']);
            var width  = parseInt($('#sPopupProduct-container').outerWidth());
            var tip_w = tiptip_holder.outerWidth();
            var org_width = parseInt(currentElement.outerWidth());
            var margin_top = parseInt(currentElement.css('padding-top').replace(/[a-z]+$/i, ''));
            var padding_top =  parseInt(currentElement.css('margin-top').replace(/[a-z]+$/i, ''));
            var top  = parseInt(currentElement.offset()['top']);
            var height = parseInt($('#sPopupProduct-container').outerHeight());
            var org_height = parseInt(currentElement.outerHeight());

            // Ajustement de position en fonction du type d'affichage.
            // Si on est sur IE6 on calcule différement la position en top et en left du bloc selon le type d'affichage.
            if (-1 != navigator.appVersion.indexOf('MSIE 6.0')) {
                if ('thumbnail' == opts.view) {
                    left -= Math.round(($('#sPopupProduct-container').width() - currentElement.parent().width()) / 2 ) - 10;
                }
            } else if ('thumbnail' == opts.view) {
                left -= Math.round(( $('#sPopupProduct-container').width() - currentElement.width() ) / 2 );
                top += currentElement.find('.company-logo').height() + padding_top + margin_top;
            } else if ("tile" == opts.view) {
                left -= Math.round(( $('#sPopupProduct-container').width() - currentElement.width() ) / 2 );
            } else {
                console.error('Type d\'affichage non supporté : "' + opts.view + '".');
            }

            /* Repositionement de la tootips éventuel si elle est
             * positionné hors du canevas (la zone visible du navigateur).
             */
            // Vérification de la position à gauche de la page.
            if ($(window).scrollLeft() > left) {
                left = $(window).scrollLeft() + opts.edgeOffset;
            }

            // Vérification de la position à droite de la page.
            else if ((left + width) > parseInt($(window).width() + $(window).scrollLeft())) {
                left = Math.round($(window).width() + $(window).scrollLeft() - width - opts.edgeOffset);
            }

            // Vérification de la position en haut de page.
            var hasBeenMovedOnTop = false;
            if ($(window).scrollTop() > top) {
                top = $(window).scrollTop() + opts.edgeOffset;
                hasBeenMovedOnTop = true;
            }

            // Vérification de la position en bas de page.
            /*
             * Impossible de vérifier ici la position de la tootip
             * en fonction du bas de la page : on ne peut pas
             * connaitre ça hauteur (elle n'est pas encore
             * calculé/déterminé par le navigateur).
             * Cette vérification est effectué juste après
             * l'affichage de la tooltip (un peu plus bas).
             */

            // Positionement de la tooltips à l'emplacement calculé.
            tiptip_holder.css({
                "left": left + "px",
                "top": top + "px"
            });

            // Génération de l'effet d'apparition (fadein).
            if (timeout) {
                clearTimeout(timeout);
            }

            timeout = setTimeout(function(){
                if (true == viewProductZone) {
                    tiptip_holder.stop(true, true).fadeIn(opts. fadeIn, function() {
                        // Transmition de l'affichage de la popup à GA.
                        if (null != opts.googleAnalytics) {
                            if (null == opts.googleAnalytics.category || null == opts.googleAnalytics.action) {
                                console.error('Paramêtres GA incorects.', opts.googleAnalytics);
                            }

                            trackEvent(opts.googleAnalytics.category, opts.googleAnalytics.action, opts.googleAnalytics.label);
                        }
                    });

                    // Vérification de la position de la tooltip par rapport au bas de la page.
                    // (voir le commentaire plus haut).
                    height = $("#sPopupProduct-container").outerHeight();
                    if ((top + height) > parseInt($(window).height() + $(window).scrollTop())
                        && false == hasBeenMovedOnTop) {
                        top = Math.round(($(window).height() + $(window).scrollTop() - height - opts.edgeOffset));
                        tiptip_holder.css('top', top + "px");
                    }
                }
            }, opts.delay);
        }

        /**
         * Désactive la popup
         */
        function desactive_tiptip(){
            viewProductZone = false;
            tiptip_holder.hide();
            tiptip_content.find(".product-info").html('');
            tiptip_content.find("p.descriptionText").html('');

            tiptip_content.find('.seeMoreTextButton').hide();
            tiptip_content.find('.toggleTradButton').hide();
        }

        // Ecouteur mouseover et mouseout l'element dont on veut afficher la popup.
        if (null === listenerProductHover) {
            listenerProductHover = $(this).live('mouseenter mouseleave', function(e) {
                if (e.type == 'mouseenter') {
                    var currentProductBlock = $(this).parents(opts.selectorCurrentProductBlock);

                    if (currentProductBlock.length == 0) {
                        console.error('Impossible de trouver le bloc produit parent.')
                    }

                    active_tiptip(currentProductBlock);

                    return false;
                } else {
                    viewProductZone = false;

                    if (!opts.keepAlive) {
                        desactive_tiptip($(this));
                    }
                }
            });
        }

        if (opts.keepAlive) {
            // Ecouteur hover sur la popup affichée.
            $("#tiptip_holder").mouseleave(function() {
                viewProductZone = false;
                desactive_tiptip();
            });
        }

        // Ecouteur click sur le bouton 'Voir la traduction','Masquer la traduction'.
        if (null === listenerPopupToogleTradClick) {
            listenerPopupToogleTradClick = $("#tiptip_holder div.toggleTradButton").live("click" ,function(e) {
                /*
                 * Selon où on clique sur le bouton, le 'this' pointe soit sur
                 * le label, soit le div global du boutton.
                 * On doit envoyer le div global du boutton à la fonction
                 * translateIDV().
                 */
                if ($(this).hasClass('labenButton')) {
                    translateIDV($(this).parents('.toggleTradButton'));
                } else {
                    translateIDV($(this));
                }
            });
        }
    }
})(jQuery);
