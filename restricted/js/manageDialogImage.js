var productId = 0;
var manageDialogImage = {
    dialogBox: null, // ui-dialog.
    uploadUrl: null, // url gestions des images.
    previewUrl: null, // url preview des images.
    ajaxUrl: null, // url d'appel ajax.
    elementClicked: null, // element associé au clic.
    boolOpenDialogBox: false, // boolean permet d'afficher ou non une dialogbox.

    // Initialise les variables.
    init: function () {
        // Url de gestion des images.
        manageDialogImage.uploadUrl = 'https://' + HeadGlobalJsVar_subDomain + '.' + HeadGlobalJsVar_myDomain + '/restricted/FicheSociete_ManageImage.php';
        // Url d'appel ajax.
        manageDialogImage.ajaxUrl = 'https://' + HeadGlobalJsVar_subDomain + '.' + HeadGlobalJsVar_myDomain + '/restricted/BackOffice/ajax.php';
        // Url de preview.
        manageDialogImage.previewUrl = 'https://' + HeadGlobalJsVar_subDomain + '.' + HeadGlobalJsVar_myDomain + '/restricted/FicheSociete_PreviewImage.php';
    },

    // Liste des écouteurs.
    listeners: function () {
        // Ecouteur sur le bouton "Gestion des images"
        $('span[name*=js-manage-image], div[name*=js-manage-image]').live('click', function () {
            manageDialogImage.elementClicked = $(this);

            if (manageDialogImage.dialogBox) {
                return false;
            }

            if (undefined !== defaultParameters['comp']) {
                manageDialogImage.showUploadDialog();
            } else {
                if ("undefined" !== typeof (arrSearchKW)) {
                    if ("undefined" !== typeof (arrSearchKW['s'])) {
                        defaultParameters['s'] = arrSearchKW['s'];
                        defaultParameters['w'] = arrSearchKW['w'];
                        defaultParameters['droit'] = 'ON';
                        defaultParameters['profil'] = 'INTERNE';
                    }
                }

                defaultParameters['productId'] = manageDialogImage.getElementId();

                ifCanEditCompany(function () {
                    ifValidNewsletter(function () {
                        manageDialogImage.showUploadDialog();
                    }, false, defaultParameters);
                }, false, defaultParameters);
            }
        });


        // Ecouteur sur le clic des images."
        $('td[id*=productImageLarge_], td[id*=lineModified_] img, td[id*=line_] img').live('click', function () {
            manageDialogImage.elementClicked = $(this);
            // On met à jour l'interface html.
            var elementId = manageDialogImage.getElementId();

            var arrParameters = {};
            arrParameters['prod'] = elementId;
            arrParameters['ajax'] = 'Product-getMainPictureInformations';

            if ("undefined" !== typeof (arrSearchKW)) {
                if ("undefined" !== typeof (arrSearchKW['s'])) {
                    arrParameters['s'] = arrSearchKW['s'];
                    arrParameters['w'] = arrSearchKW['w'];
                    arrParameters['droit'] = 'ON';
                    arrParameters['profil'] = 'INTERNE';
                }
            }

            $.ajax({
                type: 'POST',
                url: manageDialogImage.ajaxUrl,
                data: manageDialogImage.buildParameters('POST', arrParameters, defaultParameters),
                dataType: 'json',
                success: function (jsonResponse) {
                    if (jsonResponse.countImages > 0) {
                        manageDialogImage.showPreviewDialog();
                    }
                },
                error: function () {
                    frameMessage('error', strGlobalDefaultTextError);
                }
            });
        });
    },

    // On affiche la popup d'upload.
    showUploadDialog: function () {
        manageDialogImage.dialogBox = $('<div id="js-manage-dialog-image" style="display:none" class="loading"></div>').appendTo('body');

        // On récupère l'id du produit.
        var elementId = manageDialogImage.getElementId();

        var arrParameters = {};
        arrParameters['prod'] = elementId;
        productId = elementId;

        if ("undefined" !== typeof (arrSearchKW)) {
            if ("undefined" !== typeof (arrSearchKW['s'])) {
                defaultParameters = arrSearchKW;
            }
        }

        $.ajax({
            type: 'POST',
            url: manageDialogImage.uploadUrl + manageDialogImage.buildParameters('GET', arrParameters, defaultParameters),
            dataType: 'html',
            success: function (htmlResponse) {
                // On rempli le contenu html.
                document.getElementById(manageDialogImage.dialogBox.attr('id')).innerHTML = htmlResponse;

                // On initialise manageImage.
                manageImage.init();

                // On lance la shinyForm.
                $('#js-input-upload-file').shinyform({
                    txtNameFile: ' ',
                    txtButtonFile: strGlobalTextSelectFile
                });

                // On cache le loader.
                $('#upload-ajax-loader').hide();

                manageDialogImage.dialogBox.dialog({
                    width: '97%',
                    height: windowHeight() * 97 / 100,
                    modal: true,
                    open: function () {
                        $(this).closest('.ui-dialog').addClass('js-dialog-manage-image');
                        $(this).closest('.ui-dialog').next('.ui-widget-overlay').addClass('js-overlay-manage-image');
                    },
                    resizable: false,
                    position: 'center',
                    beforeClose: function (event, ui) {
                        manageImage.badRatioWarned = false;
                        if (true == manageImage.boolProcessing) {
                            event.stopPropagation();
                            return false;
                        }
                    },
                    close: function (event, ui) {
                        manageImage.refreshOrder();
                        manageImage.unbindListeners();
                        manageImage.unsetAttributes();
                        manageDialogImage.refresh();
                        manageDialogImage.resetAttributes();
                    }
                });
            },
            error: function () {
                manageDialogImage.resetAttributes();
                frameMessage('error', strGlobalDefaultTextError);
            }
        });
        return false;
    },

    // On affiche la popup de preview
    showPreviewDialog: function () {
        if (null !== manageDialogImage.dialogBox) {
            return;
        }
        // On charge le html dans le body.
        manageDialogImage.dialogBox = $('<div id="js-dialog-preview" style="display:none" class="loading"></div>').appendTo('body');

        var elementId = manageDialogImage.getElementId();
        var boolValidated = 0;

        if (manageDialogImage.elementClicked.attr('id').match(/line_/)) {
            boolValidated = 1;
        }
        // On contruit les paramètres.
        var arrParameters = {};

        arrParameters['prod'] = elementId;
        arrParameters['actionDirecte'] = 1;
        arrParameters['type_image'] = 'photo';
        arrParameters['boolValidated'] = boolValidated;

        // On affiche le dialog.
        $.ajax({
            type: 'POST',
            url: manageDialogImage.previewUrl + manageDialogImage.buildParameters('GET', arrParameters, defaultParameters),
            dataType: 'html',
            success: function (htmlResponse) {
                // On rempli le contenu html.
                document.getElementById(manageDialogImage.dialogBox.attr('id')).innerHTML = htmlResponse;

                // On lance fancybox
                $("a.fancybox-action").fancybox({
                    "overlayShow": false,
                    "transitionIn": "elastic",
                    "transitionOut": "elastic"
                });

                manageDialogImage.dialogBox.dialog({
                    width: 810,
                    modal: true,
                    resizable: false,
                    position: 'center',
                    close: function (event, ui) {
                        manageDialogImage.resetAttributes();
                    }
                });
            },
            error: function () {
                manageDialogImage.resetAttributes();
                frameMessage('error', strGlobalDefaultTextError);
            }
        });
        return false;
    },

    // Réinitialise les attributs à null.
    resetAttributes: function () {
        if (null !== manageDialogImage.dialogBox) {
            manageDialogImage.dialogBox.remove();
            manageDialogImage.dialogBox = null;
            manageDialogImage.elementClicked = null;
            manageDialogImage.boolOpenDialogBox = false;
            $.fancybox.close();
        }
        productId = 0;
    },

    // Permettant de rafraichir les données dans la page.
    refresh: function () {
        // Si l'on est dans l'interface produit en droit=ON.
        if ('ON' == defaultParameters['droit'] && undefined === defaultParameters['comp']) {
            // On met à jour le carré de mise à jour de l'interface de validation.
            get('Product-Retrieve_Modification_By', null, function (request) {
                var html = getResponseHTML(request);
                var header = request.getResponseHeader('MODDETAIL').split('_');
                etat = header[0];
                profilModificateur = header[1];
                firstModifUser = header[2];

                if (isClient()) {
                    update_client_modfication_status(profilModificateur);
                } else if (isAdmin()) {
                    update_modification_display(html);
                } else {
                    if (!update_client_modfication_status(profilModificateur))
                        update_modification_display(html);
                }
            });
        }

        // On met à jour l'interface html.
        var elementId = manageDialogImage.getElementId();

        var arrParameters = {};
        arrParameters['prod'] = elementId;
        arrParameters['ajax'] = 'Product-getMainPictureInformations';

        $.ajax({
            type: 'POST',
            url: manageDialogImage.ajaxUrl,
            data: manageDialogImage.buildParameters('POST', arrParameters, defaultParameters),
            dataType: 'json',
            success: function (jsonResponse) {
                $('td[name*="' + elementId + '"]').each(function () {
                    if (true === $(this).hasClass('thumbnail_size')) {
                        $(this).find('img.productImage').attr('src', jsonResponse.smallImage);
                    } else {
                        $(this).find('img.productImage').attr('src', jsonResponse.largeImage);
                    }

                    if (true === jsonResponse.hasCorrectSize) {
                        $(this).css('border', '1px solid #BDBDBD');
                    } else {
                        $(this).css('border', '1px solid red');
                    }
                });

                if ($('td[id*="lineModified_' + elementId + '"]').size()) {
                    $('td[id*="lineModified_' + elementId + '"]').each(function () {
                        $(this).find('img').attr('src', jsonResponse.largeImage);

                        if (true === jsonResponse.hasCorrectSize) {
                            $('span#chgImage_' + elementId).css('color', '#0000FF');
                        } else {
                            $('span#chgImage_' + elementId).css('color', '#FF0000');
                        }
                    });
                } else {
                    $('td[id*="line_' + elementId + '"]').each(function () {
                        $(this).find('img').attr('src', jsonResponse.largeImage);

                        if (true === jsonResponse.hasCorrectSize) {
                            $('span#chgImage_' + elementId).css('color', '#0000FF');
                            ;
                        } else {
                            $('span#chgImage_' + elementId).css('color', '#FF0000');
                        }
                    });
                }

                $('span[id*="js-count-images-' + elementId + '"]').each(function () {
                    $(this).html(jsonResponse.countImages + ' ' + jsonResponse.countImagesText);
                });
            },
            error: function () {
                frameMessage('error', strGlobalDefaultTextError);
            }
        });
    },

    // Recharge le contenu de la boite de dialogue après une modification  d'image.
    refreshDialogBoxContent: function () {
        // On récupère l'id du produit.
        var elementId = manageDialogImage.getElementId();

        var arrParameters = {};
        arrParameters['prod'] = elementId;
        productId = elementId;

        if ("undefined" !== typeof (arrSearchKW)) {
            if ("undefined" !== typeof (arrSearchKW['s'])) {
                defaultParameters = arrSearchKW;
            }
        }

        $.ajax({
            type: 'POST',
            url: manageDialogImage.uploadUrl + manageDialogImage.buildParameters('GET', arrParameters, defaultParameters),
            dataType: 'html',
            success: function (htmlResponse) {
                // On rempli le contenu html.
                document.getElementById(manageDialogImage.dialogBox.attr('id')).innerHTML = htmlResponse;

                // On initialise manageImage.
                manageImage.init();

                // On lance la shinyForm.
                $('#js-input-upload-file').shinyform({
                    txtNameFile: ' ',
                    txtButtonFile: strGlobalTextSelectFile
                });

                // On cache le loader.
                $('#upload-ajax-loader').hide();

                manageDialogImage.dialogBox.dialog({
                    width: '97%',
                    height: windowHeight() * 97 / 100,
                    modal: true,
                    open: function () {
                        $(this).closest('.ui-dialog').addClass('js-dialog-manage-image');
                        $(this).closest('.ui-dialog').next('.ui-widget-overlay').addClass('js-overlay-manage-image');
                    },
                    resizable: false,
                    position: 'center',
                    beforeClose: function (event, ui) {
                        manageImage.badRatioWarned = false;
                        if (true == manageImage.boolProcessing) {
                            event.stopPropagation();
                            return false;
                        }
                    },
                    close: function (event, ui) {
                        manageImage.refreshOrder();
                        manageImage.unbindListeners();
                        manageImage.unsetAttributes();
                        manageDialogImage.refresh();
                        manageDialogImage.resetAttributes();
                    }
                });
                //manageImage.checkMainPictureRatio();
            },
            error: function () {
                manageDialogImage.resetAttributes();
                frameMessage('error', strGlobalDefaultTextError);
            }
        });
    },

    // Récupère l'identifiant de l'élément sur lequel on a cliqué.
    getElementId: function () {
        var regex = new RegExp("_", "g");
        var arrSplit = manageDialogImage.elementClicked.attr('id').split(regex);
        return arrSplit[1];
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
    }
}

$(document).ready(function () {
    manageDialogImage.init();
    manageDialogImage.listeners();
});
