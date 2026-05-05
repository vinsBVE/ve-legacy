/**
 * Gestionnaire du popin de sélection des groupes pour un produit.
 */
var ProductsGroupsDialogManager = function() {
    var that = this;

    var currentProductId = null;

    /**
     * L'élément jQuery du dialog.
     */
    var $dialogBox = null;

    /**
     * Initialise le composant.
     */
    that.init = function() {
        // Click sur le bouton d'ouverture du popin.
        $('.publishInAnotherGroup').live('click', function() {
            var $that = $(this);
            ifCanEditCompany(function() {
                // On récupère le code du popin de sélection des groupes pour le produit.
                if ($that.parents('.product_detail').length > 0) {
                    var productId = /product_(\d+)/.exec($that.parents('.product_detail').attr('id'))[1];
                    currentProductId = parseInt(productId);
                } else {
                    var productId = /productdetail_(\d+)/.exec($that.parents('table').attr('class'))[1];
                    currentProductId = parseInt(productId);
                }

                // Vue : BViewUnitProductGroupsChoicePopup.class.php
                load('Product-productsGroupsSelectionPopin', {
                    productId: currentProductId
                }, function(response) {
                    var html = response;
                    if (typeof html.responseText !== 'undefined') {
                        html = html.responseText;
                    } else if (typeof html.response !== 'undefined') {
                        html = html.response;
                    }

                    // On ouvre la popin de choix de groupe.
                    showGroupsChoiceDialog(html);
                });
            });
        });
    };

    /**
     * Affiche le popin de choix des groupes
     */
    var showGroupsChoiceDialog = function(htmlContent) {
        $dialogBox = $('<div id="js-manage-dialog-productGroups" style="display:none" class="loading"></div>');
        $dialogBox.html(htmlContent);
        $dialogBox.appendTo('body');

        $dialogBox.dialog({
            width: "auto",
            modal: true,
            resizable: false,
            position: 'center',
            close: closeGroupsChoiceDialog
        });

        setupDialogListeners();
    };

    /**
     * Met en place les listeners sur les composants du dialog.
     */
    var setupDialogListeners = function() {
        // Bouton Ajouter (>>)
        $dialogBox.find('.add').bind('click', function() {
            var $selectedOptions = $dialogBox.find('.availableGroups option:selected');
            // On déplace les éléments dans l'autre select.
            $dialogBox.find('.selectedGroups').append($selectedOptions);

            var nbOptionSelected = $('.selectedGroups option', $dialogBox).length;
            if (0 < nbOptionSelected) {
                $('tr.emptySelectedArea', $dialogBox).hide();
                $('.submit', $dialogBox).prop("disabled", false);
            }

        });

        // Bouton Retirer (<<)
        $dialogBox.find('.remove').bind('click', function() {
            var $selectedOptions = $dialogBox.find('.selectedGroups option:selected');
            // On déplace les éléments dans l'autre select.
            $dialogBox.find('.availableGroups').append($selectedOptions);

            var nbOptionSelected = $('.selectedGroups option', $dialogBox).length;
            if (0 === nbOptionSelected) {
                $('tr.emptySelectedArea', $dialogBox).show();
                $('.submit', $dialogBox).prop('disabled', true);
            }
        });

        // Bouton Annuler
        $dialogBox.find('.cancel').bind('click', function() {
            closeGroupsChoiceDialog();
        });

        // Bouton Valider
        $dialogBox.find('.submit').bind('click', function() {
            // On extrait la liste des ids de groupes.
            var productGroupIds = [];
            $dialogBox.find('.selectedGroups option').each(function() {
                var $option = $(this);
                productGroupIds.push(parseInt($option.attr('value')));
            });

            load('Product-productsGroupsSelectionSave', {
                productId: currentProductId,
                productGroupIds: JSON.stringify(productGroupIds)
            }, function(response) {
                // On ferme la popin.
                closeGroupsChoiceDialog();
            });
        });
    };

    /**
     * Event appelé lors de la fermeture du dialog.
     */
    var closeGroupsChoiceDialog = function() {
        $dialogBox.remove();
    };
};

$(function() {
    var productsGroupsDialogManager = new ProductsGroupsDialogManager();
    productsGroupsDialogManager.init();
});
