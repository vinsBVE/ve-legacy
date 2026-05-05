// Initialisation du gestionnaire de recadrage.
var cropToolBorderWidth = 0;	// Width of dotted border around crop rectangle
var smallSquareWidth = 7;	// Size of small squares used to resize crop rectangle
var crop_minimumPercent = 10;	// Minimum percent - resize
var crop_maximumPercent = 200;	// Maximum percent -resize
var updateFormValuesAsYouDrag = true;	// This variable indicates if form values should be updated as we drag. This process could make the script work a little bit slow. That's why this option is set as a variable.

var manageImage = {
    // Déclaration des attributs.
    dialogBox: null, // ui-dialog.
    ajaxUrl: null, // url d'appel ajax.
    elementFile: null, //élément d'upload de fichier.
    elementsLink: null, //élément d'upload d'url.
    elementId: null, //élément produit sélectionné.
    regexExtension: null, // Regex d'extension de fichier image.
    previewUrl: null, // Url de preview des images.
    cropUrl: null, // Url de recadrage des images.
    menu: null, // élement menu contextuel
    imageIdFromAction: null, // Idententiant de l'image à traiter.
    boolProcessing: false, // Indique si un ajax est en cours de traitement.
    w: null,
    badRatioWarned: false,
    // Initialise les variables.
    init: function () {
        // On lance les listeners
        manageImage.listeners();

        // On désactive le loader.
        $('#upload-ajax-loader').hide();

        // Url d'appel ajax.
        manageImage.ajaxUrl = 'https://' + HeadGlobalJsVar_subDomain + '.' + HeadGlobalJsVar_myDomain + '/restricted/BackOffice/ajax.php';
        // Url de preview des images.
        manageImage.previewUrl = 'https://' + HeadGlobalJsVar_subDomain + '.' + HeadGlobalJsVar_myDomain + '/restricted/FicheSociete_PreviewImage.php';
        // Url de recadrage des images.
        manageImage.cropUrl = 'https://' + HeadGlobalJsVar_subDomain + '.' + HeadGlobalJsVar_myDomain + '/restricted/FicheSociete_CropImage.php';
        // On récupère l'élément d'upload de fichier.
        manageImage.elementFile = document.getElementById("js-input-upload-file");
        // On récupère les éléments d'upload de d'url.
        manageImage.elementsLink = document.getElementsByName('js-input-upload-link[]');
        // On met en place un regex d'extension de fichier image.
        manageImage.regexExtension = /.jpg|.jpeg|.png|.bmp|.tiff|.tif|.gif/;
        // On récupère le produit sélectionné.
        manageImage.elementId = productId;
        // Menu contextuel.
        manageImage.menu = $('#manage-image-menu');
        // Element "modifier" du menu contextuel
        manageImage.menu.crop = $('#manage-image-menu .menu-crop');
        // Element "restaurer image originale" du menu contextuel
        manageImage.menu.restore = $('#manage-image-menu .menu-restorevo');

        // Formulaire d'upload des images.
        var arrParameters = {};
        arrParameters['prod'] = manageImage.elementId;
        arrParameters['ajax'] = 'Product-uploadImage';
        if ("undefined" !== typeof (arrSearchKW)) {
            if ('undefined' !== typeof (arrSearchKW['s'])) {
                arrParameters['profil'] = 'INTERNE';
            }
        }

        $('#js-form-upload').ajaxForm({
            type: 'POST',
            url: manageImage.ajaxUrl,
            data: manageImage.buildParameters('POST', arrParameters, defaultParameters),
            dataType: 'json',
            clearForm: true,
            beforeSubmit: function (arr, $form, options) {
                if (true == manageImage.boolProcessing) {
                    return false;
                }

                manageImage.boolProcessing = true;

                // On récupère les liens d'upload des images.
                for (var i = 0; i < manageImage.elementsLink.length; i++) {
                    var link = manageImage.elementsLink.item(i).value.toLowerCase();

                    // On vérifie l'extension de l'image du lien.
                    if (link.match(manageImage.regexExtension)) {
                        $('#upload-ajax-loader').show();
                        return true;
                    }
                }

                // On récupère le fichier d'upload des images.
                if ('' != $('#js-input-upload-file').val()) {
                    // On vérifie l'extension de l'image du fichier.
                    if ($('#js-input-upload-file').val().toLowerCase().match(manageImage.regexExtension)) {
                        $('#upload-ajax-loader').show();
                        return true;
                    }
                }
                manageImage.boolProcessing = false;
                frameMessage('info', strGlobalTextUpload);
                return false;
            },
            success: function (jsonResponse) {
                manageImage.refresh(jsonResponse);
                $('#upload-ajax-loader').hide();
                $('#js-input-upload-file').val('');
                $('span.shinyform_file_name').html('');
                $('input[name*=js-input-upload]').each(function (i) {
                    $(this).html('');
                });
                manageImage.unbindListeners();
                manageImage.listeners();
                manageImage.checkMainPictureRatio();
            },
            error: function () {
                $('#upload-ajax-loader').hide();
                $('#js-input-upload-file').val('');
                $('span.shinyform_file_name').html('');
                $('input[name*=js-input-upload]').each(function (i) {
                    $(this).html('');
                });
                manageImage.boolProcessing = false;
                frameMessage('error', strGlobalDefaultTextUploadError);
            }
        });
        manageImage.checkMainPictureRatio();
    },
    // Liste des écouteurs.
    listeners: function () {
        // Ecouteur sur le bouton "submit"
        $('#js-submit-upload').live('click', function () {
            manageImage.resetDialogAttributes();
            $('#js-form-upload').submit();
        });

        // Ecouteur sur les boutons recherche google
        $('.google-image-search').live('click', function () {
            var imageUrl = $(this).parent('li').find('input[type="text"]').val();
            if ('' != imageUrl) {
                var target = "http://www.google.com/searchbyimage?image_url="
                        + encodeURIComponent(imageUrl)
                        + "&encoded_image=&image_content=&filename=&hl=&bih=&biw=";
                window.open(target, '_blank');
            }
        });

        // Ecouteur sur le click sur les images afin d'afficher la preview.
        $('img[id*=js-preview]').live('click', function () {
            manageImage.previewImage(manageImage.getImageId($(this)));
        });

        // Gestion glisser déposé.
        $('#upload-list').sortable({
            revert: true,
            update: function (event, ui) {
                manageImage.resetDialogAttributes();
                manageImage.refreshOrder();
                manageImage.badRatioWarned = false;
                //window.addEventListener('refreshOrderFinished', manageDialogImage.refreshDialogBoxContent(), false);

                setTimeout(function () {
                    // Recharge des images du produit.
                    manageDialogImage.refreshDialogBoxContent();
                }, 400
                        );
            },
        });

        // Gestion du menu contextuel.

        // Gestion du menu contextuel : Ecouteur sur les elements.
        $('li[id*=js-li]').mouseleave('contextmenu', function (e) {
            // On cache le menu.
            if (manageImage.menu.is(":visible")) {
                manageImage.menu.hide();
            }
            // On désactive le clic droit du navigateur.
            return false;
        });

        $('#manage-image-menu').mouseover(function () {
            // On cache le menu.
            if (false === manageImage.menu.is(":visible")) {
                // On affiche le menu.
                manageImage.menu.show();
            }
            // On désactive le clic droit du navigateur.
            return false;
        });

        // Gestion du menu contextuel : Ecouteur sur les elements.
        $('li[id*=js-li]').mouseenter('contextmenu', function (e) {
            // On cache le menu.
            manageImage.menu.hide();

            // On récupère l'id de l'image.
            manageImage.imageIdFromAction = manageImage.getImageId($(this));

            // On calcule la position left et top pour affichier le menu.
            var $targetPositionWithoutmargin = $(e.currentTarget).position();
            var $targetOffsetWithoutmargin = $(e.currentTarget).offset();
            var $targetPositionWithMarging = { top: $targetPositionWithoutmargin.top + 165, left: $targetOffsetWithoutmargin.left - 10};

            // On affiche le menu.
            if($(this).hasClass('current-image')) {
                manageImage.menu.crop.show();
                manageImage.menu.restore.show();
                manageImage.menu.css({left: $targetPositionWithMarging.left, top: $targetPositionWithMarging.top, zIndex: '101'}).show();
            }
            else{
                manageImage.menu.crop.hide();
                manageImage.menu.restore.hide();
                manageImage.menu.css({left: $targetPositionWithMarging.left, top: $targetPositionWithMarging.top, zIndex: '101'}).show();
            }

            // On désactive le clic droit du navigateur.
            return false;
        });

        // Gestion du menu contextuel : Ecouteur sur le click menu.
        $('.first_li').live('click', function () {
            var action = null;

            // On récupère l'action.
            action = $(this).find('span').attr('class');

            switch (action)
            {
                case 'menu-crop' :
                    manageImage.cropImage(manageImage.imageIdFromAction);
                    break;
                case 'menu-delete' :
                    manageImage.deleteImage(manageImage.imageIdFromAction);
                    break;
                case 'menu-preview' :
                    manageImage.previewImage(manageImage.imageIdFromAction);
                    break;
                case 'menu-select'	:
                    manageImage.selectForFirstImage(manageImage.imageIdFromAction);
                    break;
                case 'menu-restorevo':
                    manageImage.restoreVo(manageImage.imageIdFromAction);
                    break;
            }

            manageImage.imageIdFromAction = null;
        });

        // Ecouteur sur le menu pour les effets CSS.
        $('.first_li').hover(function () {
            $(this).addClass('item-menu-selected');
        },
                function () {
                    $(this).removeClass('item-menu-selected');
                    $(this).find('.inner_li').hide();
                });

        // Ecouteur sur l'overlay du boday et celui de la dialog'
        $('div.js-overlay-manage-image, div.js-dialog-manage-image').live('contextmenu click', function (e) {
            manageImage.menu.hide();
            manageImage.imageIdFromAction = null;
        });

        // Ecouteur sur le bouton "Recadrer".
        $('#submit-crop').live('click', function () {
            $('#cropImageForm').submit();
        });
    },
    // Détruit les listeners.
    unbindListeners: function () {
        $('#js-submit-upload').die('click');
        $('img[id*=js-preview]').die('click');
        $('#upload-list').sortable('destroy');
        $('div.js-overlay-manage-image, div.js-dialog-manage-image').die('click');
        $('div.js-overlay-manage-image, div.js-dialog-manage-image').die('contextmenu');
        $('.first_li').die('click');
        $('li[id*=js-li]').die('contextmenu');
        $('.first_li').die('hover');
        $('#submit-crop').die('click');
    },
    // Réinitialise les attributs à null.
    unsetAttributes: function () {
        manageImage.elementId = null;
        manageImage.imageIdFromAction = null;
        manageImage.elementFile = null;
        manageImage.elementsLink = null;
        manageImage.dialogBox = null;
        manageImage.menu = null;
        manageImage.ajaxUrl = null;
        manageImage.previewUrl = null;
        manageImage.cropUrl = null;
        manageImage.regexExtension = null;
    },
    resetDialogAttributes: function () {
        if (null !== manageImage.dialogBox) {
            manageImage.dialogBox.remove();
            manageImage.dialogBox = null;
        }

        $.fancybox.close();
        $('#informations-list').html('');
        $('#informations-list').html('<li>' + strGlobalTextUpload + '</li>');
    },
    // Contruit les paramètres qui vont être utilisés pour les appels ajax.
    buildParameters: function (type, arrParameters, arrDefaultParameters) {
        if ('GET' == type) {
            parameters = '?popup=1';
            for (var key in arrParameters) {
                parameters += '&' + key + '=' + arrParameters[key];
            }

            for (var key in arrDefaultParameters) {
                if (key != 'views') {
                    parameters += '&' + key + '=' + arrDefaultParameters[key];
                }
            }

            parameters += '&l=' + arrDefaultParameters.language;

        } else if ('POST' == type) {
            parameters = arrParameters;
            for (var key in arrDefaultParameters) {
                arrParameters[key] = arrDefaultParameters[key];
            }
        }

        return parameters;
    },
    // Refresh les elements
    refresh: function (jsonResponse) {
        var htmlInformations = '';
        var boolRefreshOrder = false;
        // On vérifie si des images ont été créé.
        if (jsonResponse.images) {
            for (var imageName in jsonResponse.images) {

                switch (jsonResponse.images[imageName]['action']) {
                    case 'created':
                        $('#upload-list').append(jsonResponse.images[imageName]['htmlContent']);

                        if (false === jsonResponse.images[imageName]['hasCorrectSize']) {
                            $('#js-max-size-' + jsonResponse.images[imageName]['id']).addClass('is-small-image-size');
                        }

                        if (true === jsonResponse.images[imageName]['mainPicture']) {
                            $('li[id*=js-li]').each(function (i) {
                                $(this).removeClass('current-image');
                            });
                            $('#js-li-' + jsonResponse.images[imageName]['mainPictureId']).addClass('current-image');
                        }

                        boolRefreshOrder = true;
                        break;
                    case 'deleted':
                        $('#js-li-' + jsonResponse.images[imageName]['id']).remove();

                        if (true === jsonResponse.images[imageName]['mainPicture']) {
                            $('li[id*=js-li]').each(function (i) {
                                $(this).removeClass('current-image');
                            });
                            $('#js-li-' + jsonResponse.images[imageName]['mainPictureId']).addClass('current-image');
                        }

                        boolRefreshOrder = true;
                        break;
                    case 'sort':
                        if (true === jsonResponse.images[imageName]['mainPicture']) {
                            $('li[id*=js-li]').each(function (i) {
                                $(this).removeClass('current-image');
                            });
                            $('#js-li-' + jsonResponse.images[imageName]['mainPictureId']).addClass('current-image');
                        }

                        break;
                    case 'crop':
                        var srcReload = $('#js-preview-' + jsonResponse.images[imageName]['id']).attr('src').replace(/r=[0-9]*/gi, 'r=' + Math.round(new Date().getTime() / 1000));
                        $('#js-preview-' + jsonResponse.images[imageName]['id']).attr('src', srcReload);
                        boolRefreshOrder = true;
                        break;
                }

                if (true === jsonResponse.images[imageName]['exception']) {
                    $('#upload-list').sortable('cancel');
                    frameMessage('error', strGlobalDefaultTextError);
                    return;
                } else if (true === jsonResponse.images[imageName]['error']) {
                    htmlInformations += '<li class="error">' + jsonResponse.images[imageName]['text'] + '</li>';
                    continue;
                } else if (jsonResponse.images[imageName]['text'] && '' != jsonResponse.images[imageName]['text']) {
                    htmlInformations += '<li>' + jsonResponse.images[imageName]['text'] + '</li>';
                }
            }
        }

        manageImage.boolProcessing = false;

        if ('' != htmlInformations) {
            $('#informations-list').html('');
            $('#informations-list').append(htmlInformations);
        }

        if (true == boolRefreshOrder) {
            manageImage.refreshOrder();
        }
    },
    // Refresh les elements
    refreshOrder: function () {
        if (true == manageImage.boolProcessing) {
            return false;
        }

        manageImage.boolProcessing = true;
        var arrOrderImage = new Array;

        // On contruit les paramètres.
        var arrParameters = {};
        arrParameters['ajax'] = 'Product-sortImage';
        arrParameters['prod'] = manageImage.elementId;

        if ("undefined" !== typeof (arrSearchKW)) {
            if ('undefined' !== typeof arrSearchKW['s']) {
                arrParameters['profil'] = 'INTERNE';
            }
        }

        $('li[id*=js-li]').each(function () {
            arrOrderImage.push(manageImage.getImageId($(this)));
        });

        arrParameters['arrOrderImage[]'] = arrOrderImage;

        // On execute l'appel ajax pour ordonner en base les images.
        $.ajax({
            type: 'POST',
            data: manageImage.buildParameters('POST', arrParameters, defaultParameters),
            url: manageImage.ajaxUrl,
            dataType: 'json',
            success: function (jsonResponse) {
                manageImage.refresh(jsonResponse);
                var event = new Event('refreshOrderFinished');
                window.dispatchEvent(event);
            },
            error: function () {
                $('#upload-list').sortable('cancel');
                manageImage.boolProcessing = false;
                frameMessage('error', strGlobalDefaultTextError);
            }
        });
    },
    // Récupère l'id de l'image sur un element html.
    getImageId: function (htmlElement) {
        var regex = new RegExp("-", "g");
        var arrSplit = htmlElement.attr('id').split(regex);
        return parseInt(arrSplit[2]);
    },
    /**
     * Aperu d'une image.
     *
     * @param imageId integer ID de l'image dont on doit afficher l'apercu.
     *
     * @return void
     */
    previewImage: function (imageId) {
        // Vérification des paramètres.
        if (null == imageId || 'number' != typeof (imageId)) {
            return;
        }

        // On reset les attributs du dialog.
        manageImage.resetDialogAttributes();

        // On charge le html dans le body.
        manageImage.dialogBox = $('<div id="js-dialog-preview" style="display:none"></div>').appendTo('body');

        // On contruit les paramètres.
        var arrParameters = {};
        arrParameters['image'] = imageId;
        arrParameters['type_image'] = 'photo';

        // On affiche le dialog.
        $.ajax({
            type: 'POST',
            url: manageImage.previewUrl + manageImage.buildParameters('GET', arrParameters, defaultParameters),
            dataType: 'html',
            success: function (htmlResponse) {
                // On rempli le contenu html.
                document.getElementById(manageImage.dialogBox.attr('id')).innerHTML = htmlResponse;

                // On lance fancybox
                $("a.fancybox-action").fancybox({
                    "overlayShow": false,
                    "transitionIn": "elastic",
                    "transitionOut": "elastic"
                });

                manageImage.dialogBox.dialog({
                    width: 810,
                    resizable: false,
                    modal: true,
                    position: 'center',
                    close: function (event, ui) {
                        manageImage.resetDialogAttributes();
                    }
                });
            },
            error: function () {
                manageImage.resetDialogAttributes();
                frameMessage('error', strGlobalDefaultTextError);
            }
        });
    },
    /**
     * Suppression d'une image.
     *
     * @param imageId integer ID de l'image que l'on doit supprimer.
     *
     * @return void
     */
    deleteImage: function (imageId) {
        if (true == manageImage.boolProcessing) {
            return false;
        }

        manageImage.boolProcessing = true;

        // Vérification des paramètres.
        if (null == imageId || 'number' != typeof (imageId)) {
            return;
        }

        // On reset les attributs du dialog.
        manageImage.resetDialogAttributes();

        // On contruit les paramètres.
        var arrParameters = {};
        arrParameters['imageId'] = imageId;
        arrParameters['ajax'] = 'Product-deleteImage';
        arrParameters['prod'] = manageImage.elementId;

        // On affiche le dialog.
        $.ajax({
            type: 'POST',
            data: manageImage.buildParameters('POST', arrParameters, defaultParameters),
            url: manageImage.ajaxUrl,
            dataType: 'json',
            success: function (jsonResponse) {
                manageImage.refresh(jsonResponse);
            },
            error: function () {
                manageImage.boolProcessing = false;
                frameMessage('error', strGlobalDefaultTextError);
            }
        });
    },
    /**
     * Définir l'image principale via l'id passé en parametre
     * et mettre à jour l'affichage.
     *
     * @param imageId integer ID de l'image à mettre en principale.
     *
     * @return void
     */
    selectForFirstImage: function (imageId) {
        if (true == manageImage.boolProcessing) {
            return false;
        }

        manageImage.boolProcessing = true;

        // Vérification des paramètres.
        if (null == imageId || 'number' != typeof (imageId)) {
            return;
        }

        // On reset les attributs du dialog.
        manageImage.resetDialogAttributes();

        // Ajouter la copie en tete du dom listant les images
        $('#upload-list').prepend($("#js-li-" + imageId));

        // Mettre à jour l'affichage
        manageImage.resetDialogAttributes();

        // Changer l'emplacement du noeud dans le noeud dom listant les images
        $('#upload-list').prepend($("#js-li-" + imageId));

        manageImage.boolProcessing = false;

        // Mettre à jour l'affichage
        manageImage.refreshOrder();

        manageImage.badRatioWarned = false;
        manageImage.checkMainPictureRatio();
    },
    /**
     * Recadrage d'une image.
     *
     * @param imageId integer ID de l'image dont on doit recadrer.
     *
     * @return void
     */
    cropImage: function (imageId) {
        manageImage.boolProcessing = true;

        // Vérification des paramètres.
        if (null == imageId || 'number' != typeof (imageId)) {
            return;
        }

        // Affichage du message de chargement.
        frameMessage('loading');

        // On reset les attributs du dialog.
        //manageImage.resetDialogAttributes();
        var tld = document.domain.replace(/^([^\.]+\.){2}/, '');
        if(tld !== "online" && tld !== "com") {
            tld = "com";
        }

        manageImage.w = window.open("https://secure." + HeadGlobalJsVar_SITE_LABEL + "." + tld + "/image-cropper-backoffice/popups/crop.xhtml?imageElementId="
                + imageId + "&lang=" + defaultParameters.language, '', "width=1480, height=840");

        var callback = function (event) {
            if ('popupClosed' === event.data) {
                manageImage.cropPopupClosed(imageId);
            }
        };

        if (window.addEventListener) { // W3C DOM
            window.addEventListener('message', callback, false);
        } else if (window.attachEvent) { // IE DOM
            window.attachEvent('onmessage', callback, false);
        }
        manageImage.boolProcessing = false;
    },

    /**
     * Callback de fermeture de popup de crop
     *
     * @param imageId integer ID de l'image dont on doit recadrer.
     *
     * @return void
     */
    cropPopupClosed: function (imageId) {
        manageImage.boolProcessing = false;
        manageImage.refreshOrder();

        // Recharge des images du produit.
        manageDialogImage.refreshDialogBoxContent();

        // Fermeture de la fenetre de chargement.
        frameMessage();

        return;
    },

    /**
     * Vérifie le ration de l'image principale.
     *
     * @returns void
     */
    checkMainPictureRatio: function () {
        // Si l'image principale n'a pas le bon ratio et qu'on a pas encore averti l'utilisateur.
        if ($('#upload-list li').first().hasClass('bad-ratio') && (false === manageImage.badRatioWarned)) {
            alert(strGlobalTextBadRatio);
            imageId = manageImage.getImageId($('#upload-list li').first());
            manageImage.cropImage(imageId);
            manageImage.badRatioWarned = true;
        }
    },

    /**
     * Restaure la VO de l'image en cours
     *
     * @param {type} imageId
     * @returns {undefined|Boolean}
     */
    restoreVo: function(imageId) {

        if (true == manageImage.boolProcessing) {
            return false;
        }

        manageImage.boolProcessing = true;

        // Vérification des paramètres.
        if (null == imageId || 'number' != typeof (imageId)) {
            return;
        }

        frameMessage('loading');

        // On reset les attributs du dialog.
        manageImage.resetDialogAttributes();

        // On contruit les paramètres.
        var arrParameters = {};
        arrParameters['imageId'] = imageId;
        arrParameters['ajax'] = 'Product-restoreVo';
        arrParameters['prod'] = manageImage.elementId;

        // On affiche le dialog.
        $.ajax({
            type: 'POST',
            data: manageImage.buildParameters('POST', arrParameters, defaultParameters),
            url: manageImage.ajaxUrl,
            dataType: 'json',
            success: function (jsonResponse) {
                manageImage.refresh(jsonResponse);
                frameMessage();
                // Recharge des images du produit.
                manageDialogImage.refreshDialogBoxContent();
                return true;
            },
            error: function () {
                manageImage.boolProcessing = false;
                frameMessage();
                frameMessage('error', strGlobalDefaultTextError);
                return false;
            }
        });

    }

}
