/**
 * editedProducts is an object to keep track of the edited products in the frame
 * @attribute int[] IDs
 * @attribute int existingProduct (edited product which we can't delete onclose)
 * @attribute int[] containerIDs (refresh on save)
 * @attribute string categoriesText (will notice if the product is in new categories when saving)
 * @return string error, empty if success
 */
var editedProducts = {
    IDs: false,
    existingProduct: false,
    containerIDs: false,
    categoriesText: false,
    isComplete: function() {
        for (var a in this.IDs) {
            var id = this.IDs[a];
            if ($('#productImage_' + id).attr('src').match(/2ai/)) {
                return window.HeadGlobalJsVar_uncompleteProduct;
            }
            if ((lengthInput = $('#longueur_' + id)).length > 0 && lengthInput.val() == 0) {
                return HeadGlobalJsVar_missingProductLength;
            }
            var kwSet = false;
            for (var language in HeadGlobalJsVar_languages) {
                if ($('#prod' + HeadGlobalJsVar_languages[language] + 'Sing_' + id).val().length > 3) {
                    kwSet = true;
                }
            }
            if (!kwSet)
                return HeadGlobalJsVar_uncompleteProduct;
        }
        return '';
    },
    reset: function() {
        this.IDs = false;
        this.existingProduct = false;
        this.containerIDs = false;
        this.categoriesText = false;
    }
};

/**
 * openProduts() opens the product frame
 * @param int[] IDs, product IDs to open or create
 * @param int[] containerIDs, related containers
 * @param int existingProduct, if we are opening an existing product, its ID here
 * @return
 */
function openProduts(IDs, containerIDs, existingProduct) {
    editedProducts.IDs = IDs;
    if (existingProduct) {
        editedProducts.existingProduct = existingProduct;
    }
    editedProducts.containerIDs = containerIDs;
    $('#globalFrameHTML').bind('dialogclose', function() {
        var toDelete = [];
        for (var a in editedProducts.IDs) {
            if ((id = editedProducts.IDs[a]) && id != editedProducts.existingProduct) {
                toDelete.push(id);
            }
        }
        if (toDelete.length > 0) {
            deleteProducts(toDelete, true);
        }
        editedProducts.reset();
        frameHTML();
    });
}
;

/**
 * Remet à zéro le statut des IdpText ré-écrit.
 *
 * @param {integer} companyId
 *
 * @return void
 */
function resetIdpTextRewrittenStatus(companyId) {
    if (true === isAdmin()) {
        load(
            'Product-resetIdpTextRewrittenStatus',
            {
                "companyId": companyId
            },
            function(request) {
                alert(request.getResponseHeader('message'));
            }
        );
    }

    return false;
}
;

/**
 * addProduct() opens a frame with new product
 * @param optional containerID group or subcat id
 * @param optional order
 * @example:
 *      outside: addProduct()
 *      in a group: addProduct(groupID[,order])
 *      in a subcat: addProduct(subcatID[,order])
 */
function addProduct(containerID, order) {
    load('Product-addProduct', {
        containerID: containerID,
        order: order
    }, function(request) {
        openProduts(
            request.getResponseHeader('newProductIDs').split(','),
            request.getResponseHeader('containerIDs').split(','),
            false
        );
    });
}
;

/**
 * editProduct() opens a js frame to edit a product
 * @param productID
 */
function editProduct(productID, containerID) {
    load('Product-editProduct', {productID: productID, containerID: containerID}, function(request) {
        openProduts([productID], request.getResponseHeader('containerIDs').split(','), productID);
        updateHighlightedProductPicturesFlags();
        $('#globalFrameHTML').bind('beforeclose', function() {
            return saveProduct();
        });
    });
}
;

/**
 * Ouvre le popup de choix d'un scénario pour le produit.
 *
 * @param {String} popupUrl Url de la popup.
 */
function openChangeScenarioPopup(popupUrl, productId, containerId) {
    ifCanEditCompany(function() {
        // Fix for IE.
        if (!window.location.origin) {
            window.location.origin = window.location.protocol + '//' + window.location.hostname + (window.location.port ? ':' + window.location.port : '');
        }

        popupUrl += '&targetOrigin=' + window.location.origin;
        var popup = vePopup.open(popupUrl, 'changeScenario', 'width=1226,height=840,menubar=no,directories=no,location=no,scrollbars=yes,resizable=yes');

        var callback = function(event) {
            if ('productSaved' === event.data) {
                editProduct(productId, containerId);
            }
        };

        // Si un callback d'ouverture de la popup a été sauvegardé dans le namespace de ve.
        if ("undefined" !== typeof window.openChangeScenarioPopupCallback) {
            // On supprime l'événement.
            if (window.removeEventListener) {
                window.removeEventListener("message", window.openChangeScenarioPopupCallback);
            } else if(window.detachEvent) {
                window.detachEvent("onmessage", window.openChangeScenarioPopupCallback);
            }
        }

        // Lorsque la popup signale la modification du produit, on recharge la page courante.
        if (window.addEventListener) { // W3C DOM
            window.addEventListener('message', callback, false);
        } else if (window.attachEvent) { // IE DOM
            window.attachEvent('onmessage', callback, false);
        }

        // On sauvegarde le callback dans le namespace de ve.
        window.openChangeScenarioPopupCallback = callback;
    });
}
;

/**
 * saveProduct() will close the dialog and refresh
 */
function saveProduct(ignoreEmptyIdpLink) {
    var parameters = {};

    if (editedProducts.IDs) {
        parameters.editedProductIDs = editedProducts.IDs.join(',');

        //Si pas d'idpLien definit en anglais on avertit l'utilisateur.
        if((!ignoreEmptyIdpLink) && !hasIDPLien(editedProducts.IDs,'En')) {
            frameMessage('confirm', strGlobalTextEmptyIdpLink, function() {saveProduct(true);}, '', strGlobalTextConfirmEmptyIdpLink, strGlobalTextCancelEmptyIdpLink);
            return;
        }
    }

    if (undefined !== arrSearchKW['s']) {
        parameters.droit = 'ON';
        parameters.s = arrSearchKW['s'];
        parameters.w = arrSearchKW['w'];
        parameters.profil = 'INTERNE';
    }

    if ((window.warning = editedProducts.isComplete()).length === 0) {
        frameHTML();
        if (editedProducts.categoriesText) {
            frameMessage('info', editedProducts.categoriesText);
        }
        if (typeof HeadGlobalJsVar_addProductFromNews === 'undefined') {
            refresh_view(editedProducts.containerIDs);
        }
        editedProducts.reset();
        return true;

    } else {
        frameMessage('warning', warning);
        return false;
    }
}
;

/**
 * deleteProducts() will flag the deletion of the products productIDs in ModifProduitStand
 * the product will disappear from the list
 * it will ask for confirmation first, then will call this function with confirmed = true upon confirmation
 * @param productIDs
 * @param newProduct if this product is new, we dont update, just close the frame
 */
function deleteProducts(productIDs, newProduct) {
    if (productIDs.length > 0 && productIDs[0]) {
        var parameters = new Array();
        if (undefined !== arrSearchKW['s']) {
            parameters['droit'] = 'ON';
            parameters['s'] = arrSearchKW['s'];
            parameters['w'] = arrSearchKW['w'];
            parameters['profil'] = 'INTERNE';
        }
        if (newProduct) {
            parameters['productIDs'] = productIDs.join(',');
            parameters['newProduct'] = 1;
            parameters['from'] = "ficProd";
            get('Product-deleteProducts', parameters);
        }
        else {
            // On récupère dans le DOM la liste des noms de groupes assignés aux produits à supprimer.
            var groupTitles = [];
            for (var i in productIDs) {
                var $groupTitlesSpans = $('td[name="' + productIDs[i] + '"]')
                        .parents('.product_list')
                        .find('span[id^="pcg_group_display_"]');
                $groupTitlesSpans.each(function() {
                    groupTitles.push($.trim($(this).text()));
                });
            }

            var productGroupRemovalNotice = '';
            if (groupTitles.length > 0) {
                productGroupRemovalNotice = '<div style="margin-top:20px;text-align:left">' + HeadGlobalJsVar_productGroupRemovalNotice + '<br> - ' + groupTitles.join('<br> - ') + '</div>';
            }

            if (true === isClient()) {
                parameters['productID'] = productIDs[0];
                $.ajax({
                    url: '/restricted/BackOffice/ajax.php',
                    type: parameters ? 'POST' : 'GET',
                    data: setParameters('Product-getProductCategories', parameters),
                    complete: function(response) {
                        if (error = response.getResponseHeader('ERROR')) {
                            frameMessage('error', strGlobalDefaultTextError);
                            return false;
                        }
                        delete parameters['productID'];
                        var strResponse = getResponseHTML(response);
                        _deleteProducts(productIDs, newProduct, parameters, HeadGlobalJsVar_confirmDeletion + strResponse + productGroupRemovalNotice);
                    }
                });
            } else {
                var strProductConfirmDeletion = '';

                if (hasIDPText(productIDs)) {
                    strProductConfirmDeletion += HeadGlobalJsVar_confirmDeletion;
                }
                else {
                    strProductConfirmDeletion += HeadGlobalJsVar_confirmDeletionWoIDPText;
                }

                _deleteProducts(productIDs, newProduct, parameters, strProductConfirmDeletion + productGroupRemovalNotice);
            }
        }
    }
    else {
        frameMessage('warning', HeadGlobalJsVar_selectionEmpty);
    }
}
;

/**
 * _deleteProducts() will flag the deletion of the products productIDs in ModifProduitStand.
 * @param productIDs
 * @param newProduct if this product is new, we dont update, just close the frame
 * @param strProductConfirmDeletion Message de confirmation de suppression du produit.
 */
function _deleteProducts(productIDs, newProduct, parameters, strProductConfirmDeletion) {
    var deleteEvent = function() {
        parameters['productIDs'] = productIDs.join(',');
        parameters['from'] = "ficProd";
        load('Product-deleteProducts', parameters, function(response) {
            if (!response.getResponseHeader('FRAME')) { // hack..
                frameHTML();
            }

            var $zonewaiting = $('#zonewaiting');
            $zonewaiting.css({
                display: 'block',
                position: 'absolute',
                width: '100%',
                height: $(window).height(),
                top: $(window).scrollTop(),
                left: '0',
                zIndex: '2000'
            });

            $zonewaiting.find('#imgwaiting').css({
                marginTop: ($(window).height() / 2)
            });
            if( getResponseHTML(response) !== "" ){
				frameMessage();
                                frameMessage('warning', HeadGlobalJsVar_productInNewsletter + getResponseHTML(response));
            }
            // Et on recharge la page pour refléter les suppressions.
            window.location.reload();
        });
    };
    if (!hasToConfirmProductDeletion(productIDs)) {
        deleteEvent();
    }
    else {
        if (hasIDPText(productIDs)) {
            frameMessage('confirm', strProductConfirmDeletion, deleteEvent);
        }
        else {
            frameMessage('confirm', strProductConfirmDeletion, deleteEvent);
        }
    }
}
;

/**
 * deleteDuplicateProductInPopUp() will delete duplicate product on click in duplicate pop up
 * @param productIDs
 * @param newProduct if this product is new, we dont update, just close the frame
 */
function deleteDuplicateProductInPopUp(productID) {
    frameMessage('loading');
    get('Product-deleteProducts', {productIDs: productID, newProduct: 1},
    function(response) {
        removeByElement(editedProducts.IDs, productID);
        $('[name="HtmlPopup_' + productID + '"]').remove();
        frameMessage();
    }
    );
}
;

function hasToConfirmProductDeletion(productIDs) {
    for (var a in HeadGlobalJsVar_languages) {
        for (var b in productIDs) {
            if ($('#prod' + HeadGlobalJsVar_languages[a] + 'Sing_' + productIDs[b]).val() != '') {
                return true;
            }
        }
    }
    return false;
}
;

function hasIDPText(productIDs) {
    for (var a in HeadGlobalJsVar_languages) {
        for (var b in productIDs) {
            var src = $('#img_txt_' + productIDs[b] + '_' + HeadGlobalJsVar_languages[a]).attr('src');
            if (src && src.indexOf('txt-ok') != -1) {
                return true;
            }
        }
    }
    return false;
}
;

function hasIDPLien(productIDs,languages) {
    if(typeof languages === undefined){
        for (var a in HeadGlobalJsVar_languages) {
            for (var b in productIDs) {
                var src = $('#img_www_' + productIDs[b] + '_' + HeadGlobalJsVar_languages[a]).attr('src');
                if (src && src.indexOf('www-ok') != -1) {
                    return true;
                }
            }
        }
    }
    else {
        var src = $('#img_www_' + productIDs + '_En').attr('src');
        if (src && src.indexOf('www-ok') != -1) {
            return true;
        }
    }
    return false;
}
;


/**
 * updateKW() will refresh the product productID that had its KW changed
 * @param int productID
 * @param object externalParameters
 *      KWID > set an existing KW
 *      KWID+subCatIDs+PluralXx+SingularXx (arrays) > suggest a new KW
 */
function updateKW(productID, externalParameters) {
    var parameters = {productID: productID};
    for (var a in externalParameters) { // fix: copy the object needed for for new search interface
        parameters[a] = externalParameters[a];
    }

    load('Product-setKW', parameters, function(response) {
        editedProducts.containerIDs = response.getResponseHeader('containerIDs').split(',');
        if (editedProducts.IDs) {
            load('Product-seeKW', parameters, function(response) { //FF fix ..
                $('[name="HtmlPopup_' + productID + '"]').html(getResponseHTML(response));
            });
        }
        else {
            refresh_view(editedProducts.containerIDs);
        }
        if ((text = getResponseHTML(response)).length > 3) {
            if (editedProducts.IDs && editedProducts.IDs.length == 1) {
                editedProducts.categoriesText = text;
            }
            else {
                frameMessage('info', text);
            }
        }
    });
}
;
//TODO fix this mess and make one function
function createKeyWord(productID, souscatID, singularFr, singularEn, singularEs, singularDe, singularIt, pluralFr, pluralEn, pluralEs, pluralDe, pluralIt, customerNote) {
    updateKW(productID, {
        subCatIDs: [souscatID],
        singularFr: singularFr,
        singularEn: singularEn,
        singularEs: singularEs,
        singularDe: singularDe,
        singularIt: singularIt,
        pluralFr: pluralFr,
        pluralEn: pluralEn,
        pluralEs: pluralEs,
        pluralDe: pluralDe,
        pluralIt: pluralIt,
        customerNote: customerNote
    });
}
;
function changeKeyWord(productID, KWID) {
    var parameters = new Array();
    parameters['KWID'] = KWID;
    if (undefined != arrSearchKW['droit']) {
        parameters['droit'] = 'ON';
        for (var a in arrSearchKW) {
            if (undefined == parameters[a]) {
                parameters[a] = arrSearchKW[a];
            }
        }
    }
    updateKW(productID, parameters);
}
;
/**
 * externalImageSave() called from FicheSociete_NouvelleImage.php
 * will just refresh the product
 * @param productID, product which had his image changed
 */
function externalImageSave(productID, redborder, extension) {
    var buttonColor = '';
    $('#productImageSmall_' + productID).each(function(i, e) {
        $(this).attr('src', HeadGlobalJsVar_newImageURL + '/photo-pp/' + productID + extension + '.gif?' + (new Date()).getTime());
    });
    $('#productImage_' + productID).each(function(i, e) {
        $(this).attr('src', HeadGlobalJsVar_newImageURL + '/photo-p/' + productID + extension + '.jpg?' + (new Date()).getTime());
    });

    if (redborder) {
        borderColor = '#FF0000';
        buttonColor = '#FF0000';
    }
    else {
        borderColor = '#BDBDBD';
    }
    $('.productdetail_' + productID).each(function() {
        $(this).find('.productImageFrame[name="' + productID + '"]').css('border', '1px solid ' + borderColor);
        $(this).find('#chgImage_' + productID).css('border-color', buttonColor);
        $(this).find('#chgImage_' + productID).css('color', buttonColor);
    });
}
;

function externalImageReload(productID, redborder, smallImage, mediumImage) {
    var buttonColor = '';
    $('#productImageSmall_' + productID).each(function(i, e) {
        $(this).attr('src', HeadGlobalJsVar_ImageURL + smallImage + '?r=' + (new Date()).getTime());
    });
    $('#productImage_' + productID).each(function(i, e) {
        $(this).attr('src', HeadGlobalJsVar_ImageURL + mediumImage + '?r=' + (new Date()).getTime());
    });

    if (redborder) {
        borderColor = '#FF0000';
        buttonColor = '#FF0000';
    }
    else {
        borderColor = '#BDBDBD';
    }
    $('.productdetail_' + productID).each(function() {
        $(this).find('.productImageFrame[name="' + productID + '"]').css('border', '1px solid ' + borderColor);
        $(this).find('#chgImage_' + productID).css('border-color', buttonColor);
        $(this).find('#chgImage_' + productID).css('color', buttonColor);
    });
}
;

/**
 * countProducts() counts how many products the company currently has
 * @return int
 */
function countProducts() {
    productIDs = {};
    productCount = 0;
    $('.productImage').each(function(i, e) {
        var id = 'a' + $(e).attr('id').split('_')[1];
        if (!productIDs[id]) {
            productIDs[id] = 1;
            productCount++;
        }
    });
    return productCount;
}
;

function textChange(elementID, type) {
    var element = document.getElementById(elementID);
    switch (type) {
        case 'lowerCase':
            element.value = element.value.toLowerCase();
            break;
        case 'upperCase':
            element.value = element.value.toUpperCase();
            break;
    }

    if ("createEvent" in document) {
        var evt = document.createEvent("HTMLEvents");
        evt.initEvent("change", false, true);
        element.dispatchEvent(evt);
    } else {
        element.fireEvent("onchange");
    }
};

function imageRightClick(action) {
    var id = imageRightClick_Menu.activeSpec.id.split('_');
    switch (id[0]) {
        case 'productImageLarge':
            var productID = id[1];
            if ($('#productImage_' + productID).attr('src').match(/Modification/)) {
                productID += 'Modification';
            }
            var imgLargeSrc = $('#productImage_' + productID).attr('src').replace('photo-p', 'photo-g');
            switch (action) {
                case 'preview' :
                    var url = '/restricted/FicheSociete_PreviewImage.php?prod=' + productID + '&type_image=photo&actionDirecte=1';
                    for (var a in defaultParameters) {
                        if (a != 'views') {
                            url += '&' + a + '=' + defaultParameters[a];
                        }
                    }
                    var popup_produit = window.open(url, 'previewproduit_' + productID, 'width=970, height=672, toolbars=no,scrollbars=yes');
                    popup_produit.focus();
                    break;
                case 'crop' :
                    var url = '/restricted/FicheSociete_CropImage.php?prod=' + productID + '&directRecadrer=1&todo=recadrer&type_image=photo&actionDirecte=1';
                    for (var a in defaultParameters) {
                        if (a != 'views') {
                            url += '&' + a + '=' + defaultParameters[a];
                        }
                    }
                    var popup_produit = window.open(url, 'cropproduit_' + productID, 'width=1050, height=730, toolbars=no, scrollbars=yes');
                    popup_produit.focus();
                    break;
            }
            break;
        case 'companyLogo':
            var companyID = id[1];
            if ($('#img_L' + companyID).attr('src').length > 0) {
                if ($('#img_L' + companyID).attr('src').match(/Modification/)) {
                    companyID += 'Modification';
                }
                switch (action) {
                    case 'preview':
                        popup('/restricted/FicheSocieteComparaison/zoomphoto.php?img=L' + companyID);
                        break;
                    case 'manage':
                        popup('/restricted/FicheSociete_ModifImageProduit.php?prod=L' + companyID + '&actionDirecte=1&type_image=logo');
                        break;
                    case 'crop':
                        popup('/restricted/FicheSociete_ImageProduitRecadrer.php?directRecadrer=1&todo=recadrer&prod=L' + companyID + '&type_image=logo&actionDirecte=1');
                        break;
                }
            }
            else {
                frameMessage('warning', HeadGlobalJsVar_selectionEmpty);
            }
            break;
    }
}
;

function detectNewProduct(dateInputElement) {
    if ((dateInput = $(dateInputElement)).length > 0) { // fix, set all similar input to the new value
        $('.' + dateInput.attr('id')).val(dateInput.val());
    }
    if (!isAdmin()) {
        $('.newIcon').remove();
        $('.productImage').each(function(i, e) {
            var date = $('.CreationDate_' + $(e).attr('id').split('_')[1]).val();
            if (date != '0000-00-00' && date.length == 10 && date > newProductDate) {
                $(e).parent().append(newIcon.clone(true));
            }
        });
    }
}
;

/**
 * Ajoute ou retire les pictos sur les images des produits mis en avant, dans toute la page.
 */
function updateHighlightedProductPicturesFlags() {
    $('td[data-highlighted]').each(function() {
        var $this = $(this);
        if ($this.attr('data-highlighted') === '1' && $this.find('.highlightMarker').length === 0) {
            // On ajoute le picto.
            var $highlightMarker = $('<div/>');
            $highlightMarker.addClass('BStar highlightMarker');

            $highlightMarker.css({
                width: '20px',
                height: '20px',
                position: 'absolute',
                top: '-3px',
                left: '-3px'
            });

            $this.append($highlightMarker);
        }

        if ($this.attr('data-highlighted') !== '1') {
            // On retire le picto.
            $this.find('.highlightMarker').remove();
        }
    });
}
;

$(updateHighlightedProductPicturesFlags);
