(function($) {
    $.fn.searchEngineForm = function(options) {
        var searchForm = $(this);
        var cleanCurrentSearchButton = searchForm.find('#header-search-delete');
        var searchTermsInput = searchForm.find('[name=searchTerms]');
        var $searchSubMenu = searchForm.find('.search-select-menu');
        var $searchSubMenuOpener = searchForm.find('.search-select');
        var semaphoreSearchFormSubmition = false;

        var defaultsOptions = {
            loadInProgressMessage: null,
            autoCompleteUrl: null,
            googleUniversalTrackingUrl: 'search.php?type=%searchType%&q=%searchTerms%',
            autoCompleteCompanyLabel: null,
            appendToDiv: "#"+searchForm.parent().attr('id')
        };

        var opts = $.extend(true, defaultsOptions, options);

        // Détecte le support de la fonctionnalitée "placeholder" par le navigateur.
        if (false == ('placeholder' in jQuery.support)) {
            jQuery.support.placeholder = false;

            if ('placeholder' in document.createElement('input')) {
                jQuery.support.placeholder = true;
            }
        }

        /**
         * Initialisation du comportement du formulaire.
         *
         * @returns void
         */
        function init() {
            // On reprend la main sur la soumission du formulaire.
            searchForm.bind('submit', searchFormSubmisionHandler);

            // On surveille le changement du contenu du champs de recherche pour afficher/masquer le boutton "annuler".
            searchTermsInput.bind('keyup keydown change', function() {
                //cacher le menu type de recherche
                $searchSubMenu.hide();
                updateCleanCurrentSearchButtonState(cleanCurrentSearchButton);
            });

            // Lors du clic sur le boutton 'Annuler', on vide le champs de recherche.
            cleanCurrentSearchButton.bind('click', function() {
                searchTermsInput.val('');
                searchTermsInput.trigger('change');
            });

            // Ecoute de l'event hover sur le type de recherche
            $searchSubMenuOpener.on("mouseenter", searchTypeCallBackMouseEnter);

            // Ecoute de l'event leave sur le type de recherche et sur le bouton de sélection
            $searchSubMenuOpener.on("mouseleave", searchTypeCallBackMouseExit);
            $searchSubMenu.on("mouseleave", searchTypeCallBackMouseExit);

            // Initialisation de la selection sur le champ de recherche.
            initSelectSubMenu(searchForm, $searchSubMenuOpener, $searchSubMenu, searchTermsInput);

            // Initialisation du fallback placeholder.
            initPlaceholder(searchTermsInput);

            // Initialisation de l'auto-completion.
            initAutoComplete(searchTermsInput);
            checkAutoComplete(searchForm);
            searchTermsInput.trigger('change');
        }


        /**
         * Handler qui gère l'hover de la souris sur le menu type de recherche afin de cacher le menu autocomplete
         *
         * @param Event event
         *
         * @returns void
         */
        function searchTypeCallBackMouseEnter(event) {
            event.preventDefault();
            //faire apparaitre le menu de type de recherche
            $searchSubMenu.show();
            var inputAutocomplete = searchForm.find('input[autocomplete]');
            if (false === $(".ui-autocomplete").first().is(":hidden")) {
                inputAutocomplete.autocomplete('close');
            }
        }

        /**
         * Handler qui gère l'eventement de leave du menu de choix du type de recherche
         *
         **/
        function searchTypeCallBackMouseExit(event) {
            event.preventDefault();
            //faire disparaitre le menu de type de recherche
            $searchSubMenu.hide();
        }

        /**
         * Handler qui gère la soumission du formulaire de recherche.
         *
         * @param Event e
         *
         * @returns void
         */
        function searchFormSubmisionHandler(e) {
            // On empêche la soumission du fomulaire.
            e.preventDefault();

            var searchForm = $(this);

            // Extraction des données du formulaire de recherche.
            var ajaxUrl = searchForm.attr('action');
            var searchTerms = getSearchTermFieldValue();

            // On vérifie qu'on est pas dans le cas de bouton radio.
            var searchType = '';
            if (searchForm.find('[name=searchType]').length > 1) {
                searchType = $('[name=searchType][checked="checked"]', searchForm).val();
            } else {
                searchType = searchForm.find('[name=searchType]').attr('value');
            }

            // Si l'utilisateur n'a pas saisie de terme, on annule la recherche.
            if ('' === searchTerms || '' === getSearchTermFieldValue(searchTerms)) {
                e.stopPropagation();
                return;
            }

            // Si l'autocompletion est activé, on ferme le panneau.
            var inputAutocomplete = searchForm.find('input[autocomplete]');
            if (inputAutocomplete.length > 0) {
                inputAutocomplete.autocomplete('close');
            }

            submitSearchForm(ajaxUrl, searchTerms, searchType);

            trackCurrentSearch(searchTerms, searchType);
        }

        /**
         * Effetue la soumission AJAX du formulaire de recherche.
         *
         * @param string url
         * @param string searchTerms
         * @param string searchType
         */
        function submitSearchForm(ajaxUrl, searchTerms, searchType) {
            var searchUrl = null;

            // Si un envoie de formulaire est déjà en cours, on ne fait rien.
            if (true === semaphoreSearchFormSubmition) {
                return;
            }

            jQuery.ajax({
                url: ajaxUrl,
                dataType: 'json',
                data: {
                    searchTerms: searchTerms,
                    searchType: searchType
                },
                beforeSend: function() {
                    semaphoreSearchFormSubmition = true;

                    if (null !== opts.loadInProgressMessage) {
                        searchTermsInput.val(opts.loadInProgressMessage);
                    }
                },
                success: function(value) {
                    if (value !== null) {
                        searchUrl = value.result;
                        processSearchFormResult(searchUrl);
                    }
                    else {
                        searchTermsInput.val('');
                    }
                },
                complete: function() {
                    semaphoreSearchFormSubmition = false;
                }
            });
        }

        /**
         * Handler traitant le résultat de l'Ajax de détermination de l'url de la recherche.
         *
         * @param searchUrl string L'url de la recherche à éffectuer.
         */
        function processSearchFormResult(searchUrl) {
            if (null !== searchUrl) {
                window.location.href = searchUrl;
            }
        }

        /**
         * Gère l'affichage du boutton de nettoyage du champs de recherche.
         *
         * @param {node} searchTermsInputNode         Le noeud de l'élément input de recherche.
         * @param {node} cleanCurrentSearchButtonNone Le noeud du boutton de nettoyage du champs de recherche.
         */
        function updateCleanCurrentSearchButtonState(cleanCurrentSearchButtonNone) {
            cleanCurrentSearchButtonNone = $(cleanCurrentSearchButtonNone);

            var currentSerchTerms = getSearchTermFieldValue();

            if (currentSerchTerms.length > 0) {
                cleanCurrentSearchButtonNone.css('visibility', 'visible');
            } else {
                cleanCurrentSearchButtonNone.css('visibility', 'hidden');
            }
        }

        function checkAutoComplete($searchForm) {
            // On initialise les éléments nécessaires à l'activation ou la désactivation de l'autocomplete.
            var searchType = $searchForm.find('.selected').children('[name=searchType]').attr('value');
            var inputAutocomplete = $searchForm.find('input[name=searchTerms]');
            var autocompleteStatus = "enable";

            // Si on est sur recherche projets ou trends, on le lance pas l'autocomplete.
            if (-1 !== $.inArray(searchType, ["projects", "trends"])) {
                if (inputAutocomplete.length > 0) {
                    autocompleteStatus = "disable";
                }
            }
           // Si l'auto complete est actif, on l'active ou on le désactive en fonction du type de recherche.
            if (inputAutocomplete.length > 0) {
                inputAutocomplete.autocomplete(autocompleteStatus);
            }

        }

        /**
         * Gère l'affichage du sous-menu de la recherche.
         *
         * @param {node} $searchForm Le formulaire de la recherche.
         * @param {node} $opener     Le noeud du boutton d'ouverture du sous-menu.
         * @param {node} $subMenu    Le noeud du sous-menu.
         * @param {node} $input      Le noeud de l'élément input de recherche.
         */
        function initSelectSubMenu($searchForm, $opener, $subMenu, $input) {
            // Si le menu n'a aucun champ selectionné, on initialise le menu.
            var $firstField = null;
            if (0 === $('input[name="searchType"][checked="checked"]', $subMenu).length) {
                $firstField = $('li.search-select-item:first-child');
                $('input[name="searchType"]', $firstField).prop('checked', true);
            } else {
                $firstField = $('input[name="searchType"][checked="checked"]', $subMenu).parent('li.search-select-item');
            }

            $firstField.addClass('selected');
            var iconTypeClass = $('i', $firstField).attr("class");
            var placeHolder = $searchForm.find($('span.item-label', $firstField)).first().text();
            $('i#iconType', $searchForm).attr('class', iconTypeClass);
            if (placeHolder !== "") {
                $input.attr('placeholder', placeHolder);
            }


            // On simule le clique sur l'input.
            $opener.on('click', function() {
                $input.trigger('click');
            });

            // Lors du click ou focus, du champs de recherche, on force le masquage du menu.
            $input.on('click subMenuForced', function(event) {
                $(this).focus();
                event.preventDefault();
                if (!$subMenu.hasClass('forced') && $(".ui-autocomplete").is(":hidden")) {
                    $subMenu.addClass('forced');
                }
            }).on('blur autoCompleteOpened', function() {
                closeSelectSubMenu($subMenu);
            });

            // Choix du type de recherche.
            $('li.search-select-item', $subMenu).on('click', function(event) {
                event.stopPropagation();

                // On ré-affiche le type de recherche qui était sélectionné.
                $('li.search-select-item', $subMenu).removeClass('selected');

                // On cache le type qui vient d'être choisi.
                $(this).addClass('selected');

                // Deselection du type de recherche courant.
                $('input[name=searchType]', $searchForm).removeAttr('checked');
                // Selection du nouveau type de recherche.
                $('input',this).attr('checked', 'checked');

                checkAutoComplete($searchForm);

                // On récupère la classe pour l'affichage de l'icone du champ de recherche.
                var iconTypeClass = $('i', this).attr("class");
                // On écrase la classe de l'icone du champ de recherche avec la classe récupérée.
                $('i#iconType', $searchForm).attr('class', iconTypeClass);
                // On récupère le texte du placeHolder à afficher.
                var placeHolderText = $('span.item-label', this).text();
                // On l'affecte au champ de recherche.
                $input.attr('placeholder', placeHolderText);

                // On affecte le focus au champ de recherche.
                $input.trigger('subMenuForced').trigger('focus');

                // On remplace le terme dans le bouton.
                $('div.search-select-btn').find("span").html($(this).find('.btn-label').val());

            });
        }

        /**
         * Gère la fermeture forcée du sous-menu.
         *
         * @param {node} $subMenu Le noeud du sous-menu.
         */
        function closeSelectSubMenu($subMenu) {
            // On force le masquage du menu.
            if ($subMenu.hasClass('forced')) {
                $subMenu.removeClass('forced');
            }
        }

        /**
         * Emule le comportement placeholder HTML5 pour les navigateurs non compatible avec cette fonctionnalité.
         *
         * @param input node Le noeud sur le quelle on veut émuler le comportement placeholder.
         */
        function initPlaceholder(input) {
            // Si le navigateur ne surporte pas le placeholder, on émule un comportement similaire.
            if (false === $.support.placeholder) {
                var $input = $(input);

                $input.bind('focus', function() {
                    var currentElement = $(this);
                    var placeholderText = currentElement.attr('placeholder');

                    if ('' !== placeholderText && currentElement.val() === placeholderText) {
                        currentElement.val('');
                        currentElement.data('placeholderActive', false);
                    }
                });

                $input.bind('blur change', function() {
                    var currentElement = $(this);
                    var placeholderText = currentElement.attr('placeholder');

                    if ('' !== placeholderText && ('' === currentElement.val() || placeholderText === currentElement.val())) {
                        currentElement.val(placeholderText);
                        currentElement.data('placeholderActive', true);
                    }
                });

                $input.trigger('change');
            }
        }



        /**
         * Ititialise l'autocomplete (si activé).
         *
         * @param input node
         */
        function initAutoComplete(input) {
            if (null !== opts.autoCompleteUrl) {
                var $input = $(input);

                // Afin d'autoriser les balises HTML, on doit surcharger la méthode de render de jQuery UI autocomplete (voir la doc officielle).
                $.extend($.ui.autocomplete.prototype, {
                    _renderItem: function(ul, item) {
                        item.value = $('<span>' + item.label + '</span>').text();

                        var listItemLinkNode = $('<a></a>');
                        listItemLinkNode.html(item.label);
                        if ('company' === item.type) {
                            listItemLinkNode.append(' <span>' + opts.autoCompleteCompanyLabel + '</span>');
                        }

                        var listItemNode = $('<li></li>');
                        listItemNode.data('item.autocomplete', item);
                        listItemNode.append(listItemLinkNode);

                        ul.append(listItemNode);

                        return listItemNode;
                    },
                    _renderMenu: function(ul, items) {
                        var that = this;
                        $.each(items, function(index, item) {
                            that._renderItem(ul, item);
                        });

                        $(ul).css({
                            "position": "absolute",
                            "zIndex": "20"
                        }).find("li:odd").addClass("odd");
                    }
                });

                // Initialisation du plugin.
                $input.autocomplete({
                    appendTo: opts.appendToDiv,
                    source: opts.autoCompleteUrl,
                    minLength: 2,
                    delay: 500,
                    position: {
                        my: 'left top',
                        at: 'left bottom',
                        collision: 'none'
                    },
                    select: function(e, ui) {
                        // On remplace manuellement la valeur du champs de
                        // recherche par celle sélectionné.
                        if (ui.item) {
                            $(input).val(jQuery.trim(ui.item.value));
                        }

                        $input.parents('form').submit();
                    },
                    search: function(e, ui) {
                        if ('' === jQuery.trim($(this).val())) {
                            e.preventDefault();
                        }
                    },
                    open: function(e, ui) {
                        $input.trigger('autoCompleteOpened');
                    }
                });

                // Lorsque le champs de recherche prend le focus, on lance
                // l'autocompletion.
                $input.live('focus', function() {
                    if ('' != jQuery.trim($input.val()) && opts.loadInProgressMessage != $input.val()) {
                        $input.autocomplete('search');
                        //cacher le menu type de recherche
                        $searchSubMenu.hide();
                    }
                });
            }
        }

        /**
         * Retourne la valeurs du champs de cherche.
         *
         * @returns string
         */
        function getSearchTermFieldValue() {
            // Si le navigateur ne surporte pas le placeholder, on vérifie que la valeur du champs de recherche n'est pas égal au placeholder.
            if ((false === $.support.placeholder && ('' === searchTermsInput.val()) || searchTermsInput.attr('placeholder') === searchTermsInput.val())) {
                return '';
            } else {
                return jQuery.trim(searchTermsInput.val());
            }
        }

        /**
         * Traque la recherche dans Google Universal Analytics et Google Analytics.
         *
         * @param searchTerms string
         * @param searchType string
         *
         * @returns void
         */
        function trackCurrentSearch(searchTerms, searchType) {
            var virtualSearchUrl = opts.googleUniversalTrackingUrl;

            virtualSearchUrl = virtualSearchUrl.replace('%searchTerms%', encodeURIComponent(searchTerms));
            virtualSearchUrl = virtualSearchUrl.replace('%searchType%', searchType);

            // Google Universal Analytics.
            ga('send', 'pageview', virtualSearchUrl);

            // Google Analytics.
            _gaq.push(['_trackPageview', virtualSearchUrl]);
        }

        // Initilisation du plugin.
        init();

        return this;
    };
}(jQuery));
