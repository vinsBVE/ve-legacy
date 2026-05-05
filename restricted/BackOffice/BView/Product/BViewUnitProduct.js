/**
 * Nom de la vue courante (Group/SubCat).
 *
 * @type String
 */
var currentView = 'Group';

/**
 * To use
 * 1) the input name needs to be the format level_methodname
 *    level can be company or group
 *    refer to the Business class for the methodname
 * @param data - Input dom object
 * @return
 */
function set_data(data, lang) {
    var name = data.name.split('_');
    var fieldname = name[1];
    var levelname = name[0];
    var item_id = name[2];

    if (data.defaultValue != data.value) {
        execute_setData(data, fieldname, item_id, levelname, lang);
    }
}

/**
 * Setting data using checkbox
 * @param data
 * @return
 */
function set_data_checkbox(data)
{
    var name = data.name.split('_');
    var fieldname = name[1];
    var levelname = name[0];
    var item_id = name[2];

    if (data.checked == true) {
        data.value = data.defaultValue = 1;
        execute_setData(data, fieldname, item_id, levelname);
    } else {
        data.value = data.defaultValue = 0;
        execute_setData(data, fieldname, item_id, levelname);
    }
}

function feedback_animation(id, flag) {
    if (flag) {
        var icon = HeadGlobalJsVar_setDataWIN;
    }
    else {
        var icon = HeadGlobalJsVar_setDataFAIL;
    }
    var obj = $(id);

    if (typeof id === "string")
        obj = $("#" + id);

    obj.after(
            icon.show('fast')
            .fadeOut(9000, function() {
                $(this).hide();
            })
            );
}

function update_all_same_product(dom, product_id) {
    $('.productdetail_' + product_id).each(
            function()
            {
                $(this).find('#' + dom.id).val(dom.value);
            }
    );
}

/**
 * To use
 * 1) the input name needs to be the name of the method in the Business class
 * @param data - Input dom object
 * @param product_id
 * @return
 */
function set_product_data(data, product_id, lang, additional_callback) {
    ifCanEditCompany(
        function () {
            data.value = data.value.replace(/(\\n)+/g, ' ');
            if (data.defaultValue != data.value) {
                var fieldname = data.name;
                var levelname = "product";
                execute_setData(data, fieldname, product_id, levelname, lang, update_all_same_product(data, product_id));
            }
        }
    );
}

function set_reference_data(data, product_id, companyId, scenarioId) {
    ifCanEditCompany(
        function () {
            data.value = data.value.replace(/(\\n)+/g, ' ');
                if (data.defaultValue != data.value) {
                    var fieldname = data.name;
                    var levelname = "product";
                var errorFunction = function(request) {
                    frameMessage();
                    var frame = request.getResponseHeader('FRAME');
                    frameHTML(frame, getResponseHTML(request));

                    feedback_animation(data, false);
                    data.value = data.defaultValue;
                    if (data.type == "checkbox") {
                        if (data.checked == true) {
                            data.checked = false;
                        } else {
                            data.checked = true;
                        }
                    }

                    if ($(data).hasClass('revert_event')) {
                        $(data).trigger('keyup');
                    }
                };

                var callback = function(request) {
                    if (getResponseHTML(request) != 1) {
                        errorFunction();
                    }
                    else {
                        feedback_animation(data, true);
                        data.defaultValue = data.value;
                        if (window.update_modification_status) {
                           update_modification_status();
                        }
                        //check if doublon window is open
                        if (window.HeadGlobalJsVar_popup_window && !HeadGlobalJsVar_popup_window.closed && HeadGlobalJsVar_popup_window.name.search('/doublon/i')) {
                            HeadGlobalJsVar_popup_window.location.reload();
                        }
                    }
                };
                var parameters = {
                    data: data.value,
                    productId: product_id,
                    companyId : companyId,
                    scenarioId : scenarioId
                };
                get('Product-SetReferenceData', parameters, callback, errorFunction);
            }
        }
    );
}

function show_extended_language(event) {
    var $target = $(event.currentTarget);
    $target.hide();
    $target.parent().find(".extended").each(function() {
        $(this).show();
    });
}
/**
 *
 * @param data - Input dom object
 * @param fieldname - method name in the Business class
 * @param id - For group and product level, whereby there is a group or product id
 * @param level - company, group, product
 * @param lang - language if there is one
 * @param additional_callback - add in additonal functions during the call back
 * @return
 */
function execute_setData(data, fieldname, id, level, lang, additional_callback) {
    var errorFunction = function(request) {
        frameMessage();
        var frame = request.getResponseHeader('FRAME');
        frameHTML(frame, getResponseHTML(request));

        feedback_animation(data, false);
        data.value = data.defaultValue;
        if (data.type == "checkbox") {
            if (data.checked == true) {
                data.checked = false;
            } else {
                data.checked = true;
            }
        }

        if ($(data).hasClass('revert_event')) {
            $(data).trigger('keyup');
        }
    };

    var callback = function(request) {
        if (getResponseHTML(request) != 1) {
            errorFunction();
        }
        else {
            feedback_animation(data, true);
            data.defaultValue = data.value;
            if (window.update_modification_status) {
                update_modification_status();
            }
            if (additional_callback) {
                additional_callback(request);
            }
            //check if doublon window is open
            if (window.HeadGlobalJsVar_popup_window && !HeadGlobalJsVar_popup_window.closed && HeadGlobalJsVar_popup_window.name.search('/doublon/i')) {
                HeadGlobalJsVar_popup_window.location.reload();
            }
        }
    };

    var parameters = {
        field: fieldname,
        level: level,
        item_id: id,
        set_data_lang: lang,
        value: data.value
    };
    if ('undefined' !== typeof arrSearchKW) {
        if ('undefined' !== typeof arrSearchKW['s']) {
            parameters['s'] = arrSearchKW['s'];
            parameters['w'] = arrSearchKW['w'];
            parameters['droit'] = 'ON';
            parameters['profil'] = 'INTERNE';
        }
    }
    get('Product-SetData', parameters, callback, errorFunction);
}

function save_link(elem_to_save, product_id, language) {
    var url = elem_to_save.value;
    var status = 'no';

    if (url != '') {
        status = 'ok';
        x = url.indexOf('http://', 0);
        y = url.indexOf('https://', 0);

        if (x == -1 && y == -1) {
            url = 'http://' + url;
            elem_to_save.value = url;
        }
        // On enleve contour rouge si idplien En n'est pas vide.
        if (language === "En") {
            $(elem_to_save).removeClass("empty");
        }
    }
    // Affichage contour rouge si idplien En vide.
    else if (language === "En") {
        $(elem_to_save).addClass("empty");
    }

    $('.productdetail_' + product_id).each(
            function()
            {
                $(this).find('#img_www_' + product_id + '_' + language).attr('src', $(getImage('2ai/www-' + status + '.gif')).attr('src'));
            }
    );

    set_product_data(elem_to_save, product_id, language);
}

function switchClass(o, oldClass, newClass) {
    o.removeClass(oldClass).addClass(newClass);
}

function toggle_view(button, id, page, display_mode) {
    var button_id = button.id;
    if ($(button).hasClass('tabbed_button_active'))
        return false;
    else
        getProductContainer(id, page, display_mode, 'numeric', false);
}

/**
 * Order by Alphabetic order or Numerical order
 * @param id
 * @param type (alphabetic or numeric)
 * @return
 */
function switch_orderBy(dom, id, type) {
    if (!$(dom).hasClass('tabbed_group_active'))
        getProductContainer(id, defaultParameters.containerType, check_display_mode(id), type, false);
}

//id is the subcat or group id
function check_orderby_mode(id) {
    if ($('#orderofcontn_' + id).length > 0) {
        if ($('#orderofcontn_' + id).is('.tabbed_group_active')) {
            return 'numeric';
        } else {
            return 'alphabetic';
        }
    } else
        return 'numeric';
}

function getLoadingImage() {
    return '<div style="text-align:center;width:100px;height:100px;"><img src="/lib/jquery/plugins/facebox/loading.gif"/></div>';
}

/**
 * Get a SubCat or Group of a company
 */
function getProductContainer(id, page, display_mode, productListOrderType, sync, htmlfieldtoreplace) {
    var helpzone = false;
    //helpzone
    if ($("#modhelpzone_droiton_infosimglogo").length > 0) {
        if ($("#modhelpzone_droiton_infosimglogo")[0].style.visibility == "visible") {
            helpzone = true;
            cacherBulles();
        }
    }
    $("#bog_" + id).find('.bopl_content').html(getLoadingImage());
    var params = {
        grpSubCatId: id,
        bo_a_page: page,
        displayMode: display_mode,
        orderBy: productListOrderType
    };
    if ('undefined' !== typeof arrSearchKW) {
        if ('undefined' !== typeof arrSearchKW['s']) {
            params['s'] = arrSearchKW['s'];
            params['w'] = arrSearchKW['w'];
            params['droit'] = 'ON';
            params['profil'] = 'INTERNE';
            params['bo_a_page'] = 'Group';
        }
    }
    get('Product-GetProductContainerView', params, function(response) {
        var html = getResponseHTML(response);
        var id = response.getResponseHeader('containerID');
        if (html) {
            if (!htmlfieldtoreplace) {
                $("#bog_" + id).replaceWith(html);
            } else {
                htmlfieldtoreplace(html);
            }

            if (display_mode == 'thumbnail' && productListOrderType == 'numeric') {
                $("#bothumbl_pack_" + id + " ul").sortable('destroy');
                add_sortable_effect("#bothumbl_pack_" + id, id);
            }

            if (page == 'Group') {
                groupContainerBinding(id);
            }

            //check if doublon window is open
            if (HeadGlobalJsVar_popup_window && display_mode == 'detail' && !HeadGlobalJsVar_popup_window.closed && HeadGlobalJsVar_popup_window.updateParentWindowDuplicate) {
                HeadGlobalJsVar_popup_window.updateParentWindowDuplicate();
            }
        } else {
            $("#bog_" + id).remove();
        }
        $("#VE_Sig").css({margin: 0});

        if (typeof updateHighlightedProductPicturesFlags === 'function') {
            // On met à jour l'affichage des indicateurs des produits mis en avant.
            updateHighlightedProductPicturesFlags();
        }
    });
}

/**
 * -Add drag and drop effect to container
 * -Define the update funtion
 * @param i
 * @param id
 * @return
 */
function add_sortable_effect(i, id) {
    var error_function = function(request) {
        $(i + " ul").sortable('cancel');
    };

    $(i + " ul").sortable({
        opacity: 0.6,
        revert: 1,
        scroll: true,
        cursor: 'move',
        placeholder: 'ui_dest_highlight',
        update: function(e, ui) {
            //var order = $(i+" ul").sortable("serialize");
            var order = $(ui.item).parent().children().index(ui.item);
            var productid = $(ui.item).attr('id').split('_');
            var moveToProductId;
            if (order > 0) {
                moveToProductId = $(ui.item).prev().attr('id').split('_');
                moveToProductId = moveToProductId[1];
            } else {
                moveToProductId = null;
            }
            productid = productid[1];
            change_product_order_list(id, productid, moveToProductId, order + 1, null, error_function);
        }
    });

}

/**
 * Binding edit_group and onblur for group view
 *
 * @param val {Integer} L'identifiant du groupe.
 *
 * @return undefined
 */
function groupContainerBinding(val) {
    $(function() {
        if ($('#bog_' + val).attr('data-alreadyBoundEvents')) {
            // On ne traite chaque groupe qu'une seule fois.
            return;
        }

        $('#bog_' + val).attr('data-alreadyBoundEvents', true);

        var $pcgGroupEditables = $('#bog_' + val + ' .pcgTextEditables');

        // Click sur le picto Modifier.
        $("#edit_group_" + val).bind("click", function() {
            $pcgGroupEditables.toggle();
            $pcgGroupEditables.find('.pcgTextEditable:first:visible').focus();
        });

        // Cas particulier pour le champ EN : on synchronise la valeur saisie avec le titre du groupe.
        $('#pcg_group_editable_' + val + '_En').bind('keyup', function() {
            var $this = $(this);
            $this.closest('.bopl_bar').find('.groupContainerTitle').text($this.val());
        });

        $pcgGroupEditables.find('.pcgTextEditable').each(function() {
            // On sauvegarde la valeur précédente.
            $(this).attr('data-old-value', $(this).val());
        });

        // Enregistrement de la valeur lorsque un champ perd le focus.
        $pcgGroupEditables.find('.pcgTextEditable').bind('blur', function() {
            var $pcgGroupEditable = $(this);

            // On vérifie que l'anglais soit bien saisi.
            if ($pcgGroupEditables.find('.pcgTextEditable[value!=""][name$="_En"]').length === 0) {
                // EN non saisi.
                $pcgGroupEditables.find('.pcgTextEditable[name$="_En"]').each(function() {
                    // On réinitialise l'anglais.
                    var $this = $(this);
                    $this.val($this.attr('data-old-value'));
                });

                alert($pcgGroupEditable.parents('.pcgTextEditables').data('error-message'));
                return;
            }

            // On récupère la langue dans l'id du champ.
            var lang = new RegExp('_([a-z]{2})$', 'i').exec($pcgGroupEditable.attr('id'))[1];

            if (lang !== 'En' && $pcgGroupEditable.val() !== '' || lang === 'En' && $pcgGroupEditable.val() === '') {
                // On décoche la case Généric
                $pcgGroupEditables.find('input[id^="pcg_group_generic_"]').removeAttr('checked');
            }

            set_data($pcgGroupEditable[0], lang);
        });

        // Modification sur la checkbox "Générique".
        $pcgGroupEditables.find('input[id^="pcg_group_generic_"]').bind('change', function() {
            var $input = $(this);
            var matches = /^pcg_group_generic_(\d+)$/.exec($input.attr('id'));
            var id = matches[1];
            var checked = '0';
            if ($input.is(':checked')) {
                checked = '1';
            }

            var checkboxIsCheckable = true;
            if ($('#pcg_group_editable_' + id + '_En').val().trim() === '') {
                // L'anglais n'est pas renseigné.
                checkboxIsCheckable = false;
            }

            $pcgGroupEditables.find('input[id^="pcg_group_editable_' + id + '_"]').each(function() {
                var $this = $(this);
                if ($this.attr('id') !== 'pcg_group_editable_' + id + '_En'
                        && $this.val().trim() !== '') {
                    // Un autre champ que l'anglais est renseigné.
                    checkboxIsCheckable = false;
                }
            });

            if (false === checkboxIsCheckable) {
                // On décoche la case
                $input.attr('checked', false);
                // Et on avertit que l'opération est impossible.
                var errorMessage = $input.data('error-message');
                alert(errorMessage);
            }

            // Appel ajax
            get('Product-SetData',
                    // parameters
                            {
                                field: "isGenericGroupName",
                                item_id: id,
                                level: "group",
                                value: checked
                            },
                    // callback
                    function() {
                        feedback_animation($input.attr('id'), true);
                    }
                    );
                });

        // Enregistrement du contenu du champs d'url du groupe.
        $pcgGroupEditables.find('input[id^="pcg_group_url_"]').bind('blur', function() {
            var $input = $(this);
            var matches = /^pcg_group_url_(\d+)$/.exec($input.attr('id'));
            var id = matches[1];

            // Appel ajax
            get('Product-SetData',
                    // parameters
                            {
                                field: "UrlCustomerGroup",
                                item_id: id,
                                level: "group",
                                value: $input.val()
                            },
                    // callback
                    function() {
                        feedback_animation($input.attr('id'), true);
                    }
                    );
                });
    });
}

/**
 * Refresh content of id="list_product_container"
 */
function refresh_list_product_container(dom, view) {
    currentView = view;
    var css_inactive = 'tabbed_group_inactive';
    var css_active = 'tabbed_group_active';

    if ($(dom).hasClass(css_active))
        return false;

    var helpzone = false;
    //helpzone
    if ($("#modhelpzone_droiton_infosimglogo").length > 0) {
        if ($("#modhelpzone_droiton_infosimglogo")[0].style.visibility == "visible") {
            helpzone = true;
            cacherBulles();
        }
    }


    $("#list_product_container").html(getLoadingImage());
    defaultParameters.containerType = view;
    var callback = function(request) {
        var html = getResponseHTML(request);
        if (html) {
            $("#list_product_container_all").replaceWith(html);
            if (view == 'Group') {
                switchClass($('#overall_list_subcat'), css_active, css_inactive);
                switchClass($('#overall_list_group'), css_inactive, css_active);
            } else {
                switchClass($('#overall_list_group'), css_active, css_inactive);
                switchClass($('#overall_list_subcat'), css_inactive, css_active);
            }
            $('.product_list').each(
                    function()
                    {
                        var val = $(this).attr('id').split('_');
                        val = val[1];
                        var i = "#bothumbl_pack_" + val;
                        $(i + " ul").sortable('destroy');
                        add_sortable_effect(i, val);

                        if (view == 'Group') {
                            groupContainerBinding(val);
                        }
                    }
            );
        }
    };

    get('Product-GetListProductContainerView', null, callback);

}

function check_display_mode(id) {
    if ($('#detail_button_' + id).is('.tabbed_button_active')) {
        return 'detail';
    } else {
        return 'thumbnail';
    }
}

/**
 * Able to refresh the view for Group or SubCat Container(already take care of the display_mode, thumbnail or detail)
 * Will append the Container at the back if it is a new Container
 *
 * @param SubCat_or_group_Ids
 * @return
 */
function refresh_view(SubCat_or_group_Ids) {

    for (var i = 0; i < SubCat_or_group_Ids.length; i++) {
        if ($("#bog_" + SubCat_or_group_Ids[i]).length != 0) {
            var display_mode = check_display_mode(SubCat_or_group_Ids[i]);

            getProductContainer(SubCat_or_group_Ids[i], defaultParameters.containerType, display_mode, check_orderby_mode(SubCat_or_group_Ids[i]), true);

        } else {
            var display_mode = 'thumbnail';

            var htmlfieldtoreplace = function(html) {
                $("#list_product_container:last").append(html);
            };

            getProductContainer(SubCat_or_group_Ids[i], defaultParameters.containerType, display_mode, true, "numeric", htmlfieldtoreplace);
        }
    }
}

/**
 * js for toggle product online and offline
 * @param id  can  be subcat or group or product id
 * @param list list of products
 * @param online 0 or 1
 * @return
 */
function toggleProductOnline(id, list, online) {
    var itemsArr = [];
    var color = 'red';

    if (list) {
        if (online)
            color = 'green';
        $('.SVG_online_group_' + id).each(
                function()
                {
                    if ($(this).val() != online)
                        itemsArr.push($(this).attr('name'));
                }
        );
    }
    else {
        if ($('.SVG_online_product_' + id).val() == 0) {
            color = 'green';
            online = 1;
        }

        itemsArr.push(id);
    }

    var callback = function(request) {
        if (getResponseHTML(request) == 1) {
            for (var i = 0; i < itemsArr.length; i++) {
                $('.online_product_' + itemsArr[i]).each(function() {
                    $(this).css('background-color', color);
                });
                $('.SVG_online_product_' + itemsArr[i]).each(function() {
                    $(this).val(online);
                });
                $('.opacity_' + itemsArr[i]).each(function() {
                    if (online) {
                        $(this).removeClass('offlineOpacity');
                    } else {
                        $(this).addClass('offlineOpacity');
                    }
                });
            }
        }
    };

    var parameters = {
        list: toJsonString(itemsArr),
        Visibility: online
    };

    if ('undefined' !== typeof arrSearchKW) {
        if ('undefined' !== typeof arrSearchKW['s']) {
            parameters['s'] = arrSearchKW['s'];
            parameters['w'] = arrSearchKW['w'];
            parameters['droit'] = 'ON';
            parameters['profil'] = 'INTERNE';
        }
    }

    load('Product-TurnProductOnlineOrOffline', parameters, callback);
    NumberProduct();
}


/*
 * when set a product on line or offline , the numer of product
 * is diplayed
 */
function NumberProduct( ) {
    var itemsArr = [];

    var callback = function(request) {

        var html = getResponseHTML(request);
        var Number = html.split('-');

        $("#nbrOn").text(Number[0] + ' on   ')
        $("#nbrOff").text(Number[1] + ' off')
    };

    var parameters = {
        list: toJsonString(itemsArr)
    };

    if ('undefined' !== typeof arrSearchKW) {
        if ('undefined' !== typeof arrSearchKW['s']) {
            parameters['s'] = arrSearchKW['s'];
            parameters['w'] = arrSearchKW['w'];
            parameters['droit'] = 'ON';
            parameters['profil'] = 'INTERNE';
        }
    }

    load('Product-Number', parameters, callback);
}

/**
 * Clear all txt or www links
 * @return
 */
function clear_idp() {
    var toConfirm = HeadGlobalJsVar_emptyIDP + '?', texts = [], links = [];
    // Liste des IDP à supprimer en base.
    var IDPs = [];
    // Liste des langues de descriptifs produit supprimés pour le WS translation-review-ws.
    var languages = [];
    $('[name="clearIDPs"]:checked').each(function(index, element) {
        var decoupe = element.id.split('_');
        var flag = getImage('2ai/flag-' + decoupe[1] + '.gif', ' style="padding: 8px;"');
        if (decoupe[0] == "IDPTexte") {
            texts.push(flag);
            // Si c'est un descriptif produit, on ajoute la langue à la liste des traductions à supprimer.
            languages.push(decoupe[1]);
        }
        else {
            links.push(flag);
        }
        IDPs.push(decoupe[0] + decoupe[1]);
    });
    if (texts.length > 0) {
        toConfirm += '<br />' + getImage('2ai/txt-ok.gif', ' style="padding: 8px;"') + texts.join('');
    }
    if (links.length > 0) {
        toConfirm += '<br />' + getImage('2ai/www-ok.gif', ' style="padding: 8px;') + links.join('');
    }
    frameMessage('confirm', toConfirm, function() {
        get('Product-Clear_All_Idp', {emptyIDPs: IDPs.join(','), tradToDelete: languages}, function(request) {
            if (getResponseHTML(request) == 1) {
                document.location.reload();
            }
        });
    });
}

function add_group(element) {
    load('Product-Add_Group', {name: 'Group Name'}, function(request) {
        var html = getResponseHTML(request);
        if (html) {
            var afterId = $(element).parents('.product_list').first().attr('id');

            $(html).insertAfter('#' + afterId);
            var group_id = $(html).attr('id').split('_');

            group_id = group_id[1];
            groupContainerBinding(group_id);
            var i = "pcg_group_editable_" + group_id;
            $("#pcg_group_display_" + group_id).hide();
            $("#" + group_id).show();
            var idsList = '';
            $('.product_list').each(function() {
                if ('' != idsList) {
                    idsList = idsList + '-';
                }
                var newId = $(this).attr('id').split('_');
                idsList = idsList + newId[1];
            });

            var params = {
                listId: idsList
            };
            get('Product-NewOrderList', params);
            $("#" + group_id).focus();
            $("#edit_group_" + group_id).trigger('click');
        }
    });
}

function delete_group(id) {
    frameMessage('confirm', HeadGlobalJsVar_groupDeletion, function() {
        load('Product-Delete_Group', {group_id: id}, function(request) {
            var html = getResponseHTML(request);
            if (html) {
                $("#bog_" + id).remove();
            }
        });
    });
}

function change_group_order(id, type) {
    var $product_list = $("#bog_" + id);
    var input_css = "#group_order_";
    var a = $product_list[0];
    var b = null;
    var temp;

    if (type == 'down') {
        b = $product_list.next('.product_list')[0];
    } else {
        b = $product_list.prev('.product_list')[0];
    }

    if (typeof (b) != 'undefined') {
        $(".change_gorder_button").attr("disabled", true);
        b_id = b.id.split('_');
        b_id = b_id[1];

        var params = {
            source: id,
            destination: b_id
        };

        var callback = function(request) {
            var html = getResponseHTML(request);
            if (html) {
                if (html == 1)
                    var aparent = a.parentNode;
                var asibling = a.nextSibling === b ? a : a.nextSibling;

                b.parentNode.insertBefore(a, b);
                aparent.insertBefore(b, asibling);

            }
            $(".change_gorder_button").attr("disabled", false);
        };
        get('Product-ChangeGroupOrder', params, callback);
    }
}

/**
 * Used by input field. Call blur function upon enter key
 * @param event
 * @param dom
 * @param textArea
 * @return
 */
function keypress_enter(event, dom, textArea) {
    if (event && event.keyCode == 13) {
        if (!textArea)
            dom.blur();
        else {
            dom.blur();
            dom.focus();
        }
    } else {
        return;
    }
}

//converstion m => ft
/*
 * dom object
 * idprod -> Product Id
 */
function calcul_ft(dom, idprod) {
    var parentObject = $(dom).parents('.productdetail_' + idprod);
    var metre_input = parentObject.find("#longueur_" + idprod);

    var reg = new RegExp(",", "g");

    var metres = metre_input.val();
    if (metres.indexOf(",") >= 0) {
        metres = metres.replace(reg, ".");
    }

    var ft = convert_mft(metres);
    $('.productdetail_' + idprod).each(
            function()
            {
                $(this).find("#longueur_" + idprod).val(metres);
                $(this).find("#longueur_" + idprod + "_ft").val(ft);
            }
    );
}

//conversion ft => m
function calcul_m(dom, idprod) {
    var parentObject = $(dom).parents('.productdetail_' + idprod);
    var ft_input = parentObject.find("#longueur_" + idprod + "_ft");

    var ft = ft_input.val();
    var place = ft.indexOf("\'");
    var nbinc;
    var nbft;
    if (place < 0) {
        nbft = ft;
        nbinc = 0;
    }
    else {
        nbft = ft.substr(0, place);
        if (place + 1 < ft.length) {
            var indice = place + 1;
            var place2 = ft.indexOf("\"");
            if (place2 >= 0) {
                var fin = place2 - place;
                nbinc = ft.substr(indice, fin);
            }
            else
                nbinc = ft.substr(indice);
        }
        else
            nbinc = 0;
    }
    var nb_m = convert_ftm(nbft, nbinc);
    $('.productdetail_' + idprod).each(
            function()
            {
                $(this).find("#longueur_" + idprod + "_ft").val(ft);
                $(this).find("#longueur_" + idprod).val(nb_m);
            }
    );
}

$(document).ready(function() {

    // Edite le status de spécialité d'une société.
    $('.company-specialty select').live('change', function() {
        var checkboxNode = $(this);
        var companySpecialtyNode = checkboxNode.parents('.company-specialty');

        var productId = companySpecialtyNode.data('product-id');
        var specializedStatus = checkboxNode.val();

        var requestParams = setParameters('Product-changeSpecialty', {
            'productId': productId,
            'specializedStatus': specializedStatus
        });

        $.ajax({
            url: '/restricted/BackOffice/ajax.php',
            type: 'POST',
            dataType: 'json',
            data: requestParams,
            complete: function(result) {
                var newSpecialty = result.currentSpecialtyValue;

                // On synchronise le statut de la checkbox avec la classe HTML.
                companySpecialtyNode.toggleClass('is-not-specialty', newSpecialty);
                checkboxNode.attr('checked', newSpecialty);

                // On est maintenant en manuel.
                companySpecialtyNode.toggleClass('manual', true);
            },
            error: function(result) {
                frameMessage('error', result.responseText);
            }
        });
    });

    // Gère la checkbox "Vérif ok".
    $('.checkedProduct').live('change', function() {
        var $this = $(this);

        // On enregistre le status.
        var m = /(\d+)$/.exec($this.attr('id'));
        var productId = parseInt(m[1]);

        var requestParams = setParameters('Product-saveCheckedProductCheckbox', {
            productId: productId,
            isChecked: ($this.is(':checked') ? 1 : 0)
        });
        $.ajax({
            url: '/restricted/BackOffice/ajax.php',
            type: 'POST',
            dataType: 'json',
            data: requestParams,
            success: function(result) {
                feedback_animation($this.siblings('label').get(0), result);
            },
            error: function(result) {
                feedback_animation($this.siblings('label').get(0), false);
            }
        });
    });
});

// Gestion du bouton "Mettre en avant"
$('.highlightProduct').live('click', function() {
    var that = this;
    var currentHighlightStatus = ($(this).attr('data-isHighlighted') === 'true');
    var productId = /_([\d]+)/.exec($(this).closest('table[class^="productdetail_"]').attr('class'))[1];

    ifCanEditCompany(function() {
        // On inverse le status.
        var newHighlightStatus = !currentHighlightStatus;

        var requestParams = setParameters('Product-saveProductHighlightStatus', {
            highlightStatus: (newHighlightStatus ? '1' : '0'),
            productId: productId
        });

        var errorCallback = function() {
            feedback_animation(that, false);
        };

        // On appelle l'ajax pour enregistrer le nouveau statut.
        $.ajax({
            url: '/restricted/BackOffice/ajax.php',
            type: 'POST',
            dataType: 'json',
            data: requestParams,
            success: function(data) {
                if (data === true) {
                    // Ok, l'enregistrement s'est bien passé.
                    feedback_animation(that, true);

                    $(that).attr('data-isHighlighted', (newHighlightStatus ? 'true' : 'false'));
                    $(that).attr("checked",newHighlightStatus);

                    // On met à jour le picto sur les images produit.
                    $('td[data-highlighted][name="' + productId + '"]').attr('data-highlighted', newHighlightStatus ? '1' : '0');
                    updateHighlightedProductPicturesFlags();
                } else {
                    errorCallback();
                }
            },
            error: errorCallback
        });
    });
});
$('.pushThisProduct').live('click', function() {
        // Fix for IE.
        if (!window.location.origin) {
            window.location.origin = window.location.protocol + '//' + window.location.hostname + (window.location.port ? ':' + window.location.port : '');
        }

        var popup = window.open(this.dataset.url, 'pushProduct', 'width=1226,height=840,menubar=no,directories=no,location=no,scrollbars=yes,resizable=yes');
});

// Evènement pour afficher la popin de message pour l'affichage des prix.
$('.managePrices').live('hover', function() {
    if ('true' === this.dataset.hover) {
        // Affichage de la popin.
        $(this).parent('.productPrice').find('.message-content').show();
    }
});
$('.productPrice').live('mouseleave', function() {
    $(this).find('.message-content').hide();
});

$('.managePrices').live('click', function() {
        // Fix for IE.
        if (!window.location.origin) {
            window.location.origin = window.location.protocol + '//' + window.location.hostname + (window.location.port ? ':' + window.location.port : '');
        }

        // Check avant l'ouverture de la popup.
        if (this.dataset.alert) {
            alert(this.dataset.alert);
            return;
        }
        if(this.dataset.warning) {
            if (!window.confirm(this.dataset.warning)) {
                return;
            }
        }

        var url = this.dataset.url + '&targetOrigin=' + window.location.origin;
        var productId = parseInt(url.match(/productId=(\d+)/)[1]);
        var popup = window.open(url,'managePrices', 'width=800,height=600,menubar=no,directories=no,location=no,scrollbars=yes,resizable=yes');
        var $priceSpan = $(this).siblings(".price");
        var interval;
        var callback = function() {
            clearInterval(interval);

            // On enregistre & on recharge le bloc de prix indicatif.
            var requestParams = setParameters('Product-getProductPriceBlock', {
                productId: productId
            });

            $priceSpan.html("...");
            $.ajax({
                type: 'GET',
                url: '/restricted/BackOffice/ajax.php',
                dataType: 'json',
                data: requestParams,
                success: function(data) {
                    $priceSpan.html(data);
                }
            });
        };

        // Lorsque la popup signale la modification du produit, on recharge la page courante.
        $(window).one("message", callback);

        // Dans certains cas, le message ne fonctionne pas.
        // On utilise un fallback à base de timer :(
        var interval = setInterval(function() {
            if (!popup.closed) return;
            $(window).off("message", callback);
            callback();
        }, 200);
});
