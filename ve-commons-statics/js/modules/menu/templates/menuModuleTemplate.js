ve.application.menuModule.remoteTemplates([{"name": "products", "url": '/ajax/menu/products.html'},
                                            {"name": "projects", "url": '/ajax/menu/projects.html'},
                                            {"name": "trends", "url": '/ajax/menu/trends.html'}])
                         .template('menuModuleTemplate', ["dispatcher", "menuModuleModel", "floatableMenu", "productsRemoteTemplate", "projectsRemoteTemplate", "trendsRemoteTemplate"], function(dispatcher, menuModuleModel, floatableMenu, productsRemoteTemplate, projectsRemoteTemplate, trendsRemoteTemplate) {

    if (isTablette() || false === isMobileDevice()) {
        floatableMenu.render($('.header-nav'), {resizeParent: false, floatableClass: 'floatable-header-nav', master: false});
    }

    var menuHtml = menuModuleModel.menuHtml;
    var self = this;

    this.node = '#header-nav';

    this.selectors = {
        "headerMenu": "#header-",
        "headerUnivers": ".univers-header",
        "headerCategoryGroup": ".category-group",
        "headerCategoryGroupFix": ".category-group-fix",
        "inputSearchTerms": "input[name='searchTerms']",
        "searchSelect" : ".search-select",
        "headerSearchButton" : "#header-search-launch-button",
        "headerNav" : "#header-nav",
        "search" : ".search",
        "lang" : ".lang",
        "headerProducts" : ".header-products",
        "footer" : ".footer",
        "baseline" : ".baseline",
        "headerUniversOpened" : " ul[class^='univers-']",
        "wen" : "#header-search-buttons"
    };

    this.when({
        //oncompleted is dispatched
        "name": "oncomplete",
        "callback": function() {
            $(this.node).removeClass('hidden');

            $(document).on("scroll", function(event) {
                self.events.hideMenu();
            });
        }
    });

    // Spécifique au responsive
    if ("undefined" !== typeof window.isMobileDevice && true === isMobileDevice()) {

        var $searchBox = $(self.selectors.inputSearchTerms + "," + self.selectors.searchSelect);
        var $lang = $(self.selectors.lang);

        var $headerNav = $(self.selectors.headerNav);
        $headerNav.addClass("responsive-header-nav");

        var $footer = $(self.selectors.footer);
        $footer.addClass('hidden');

        $headerSearchButton = $(self.selectors.headerSearchButton);

        // Base line centrée en mode mobile
        var $baseline = $(self.selectors.baseline);
        $baseline.removeClass('left');
        $baseline.addClass('inline-center');

        // Langue et bouton myspace masqués sur mobile et tablette
        $lang.addClass('hidden');
        $('#header-links').addClass('hidden');

        // Ajout d'un bouton myspace dans les onglets
        var $aMyspace = $("<a/>", {
            'href': '#myspace-account',
            'text': '@mySpacePrefixLabel@@siteLabel@'
        });

        var $liMyspace = $("<li/>", {
            'id': 'header-myspace',
            'html': $aMyspace
        }).appendTo($headerNav);


        $(document).on("click", "#header-myspace a", function(event) {

            if (true === MySpace.datas.userInfo.isAuthenticated) {
                MySpace.callback.headerLink.openAutenticatedTooltipOnClick();
            } else {
                MySpace.callback.headerLink.openAnonymousTooltipOnClick();
            }

            return false;
        });

        // Par breakpoint
        if ("undefined" !== typeof window.getResponsiveBreakpoint) {
            var responsiveBreakPoint = getResponsiveBreakpoint("#header-nav");
            if ("" === responsiveBreakPoint) {
                // Pour la partie mobile tel

                // Partie responsive Menu +
                var menusMore = $headerNav.find("> li:gt(1)").detach().addClass("responsive");

                var a = $("<a/>", {
                    'href': '',
                    'text': '+'
                });

                var moreMenu = $("<li/>", {
                    'id': 'moreMenu',
                    'class': 'moreMenu',
                    'html': a
                }).appendTo($headerNav);

                var $ul = $("<ul/>", { 'class': 'responsiveMenu hidden' }).appendTo(moreMenu);

                menusMore.each(function(index, li) {
                    $(li).addClass("responsiveMenuLi")
                         .appendTo($ul);
                });

                $(document).on("click", "#moreMenu", function(event) {
                    var $target = $(event.target);
                    // Si l'utilisateur  a clické sur un lien du menu.
                    if ($target.parent().hasClass("responsiveMenuLi")) {
                        return true;
                    }
                    event.preventDefault();

                    var $this = $(this);
                    $this.find("ul").toggleClass("hidden");
                    $this.toggleClass("active");
                    $headerNav.find("li.actif").removeClass("actif");
                });
            }

        }
    }

    this.timeoutId;

    this.partials.productsMenu = '\n\
        {{#productsMenuTpl.length}}\n\
            <div class="univers-header" style="display: none;">\n\
                <div class="container">' + productsRemoteTemplate + '</div>\n\
            </div>\n\
        {{/productsMenuTpl.length}}';

    this.partials.projectsMenu = '\n\
        {{#projectsMenuTpl.length}}\n\
            <div class="univers-header" style="display: none;">\n\
                <div class="container">' + projectsRemoteTemplate + '</div>\n\
            </div>\n\
        {{/projectsMenuTpl.length}}';

    this.partials.trendsMenu = '\n\
        {{#trendsMenuTpl.length}}\n\
            <div class="univers-header" style="display: none;">\n\
                <div class="container">' + trendsRemoteTemplate + '</div>\n\
            </div>\n\
        {{/trendsMenuTpl.length}}';

    this.scope = {
        menuHtml: menuHtml || [],
        productsMenuTpl: productsRemoteTemplate,
        projectsMenuTpl: projectsRemoteTemplate,
        trendsMenuTpl: trendsRemoteTemplate
    };

    this.events = {
        /*
        * Chargement du menu
        */
        loadMenu: function(menuType) {
            // Si il y a déjà un timeout en cours, on le supprime
            if (self.timeoutId !== undefined) {
                clearTimeout(self.timeoutId);
            }
            var $headerMenu = $(self.selectors.headerMenu + menuType);

            // Survol du menu
            if (this.event.hover) {

                // Si on a déjà un menu d'afficher on le cache et on vérifie si ce n'est pas toujours le même
                // pour eviter le clignotement
                if (true === $(self.selectors.headerUnivers + self.selectors.headerUniversOpened).is(":visible")
                    && $(self.selectors.headerUnivers + ":visible:last").parents("li")[0].id !== this.event.node.id) {
                    $(self.selectors.headerUnivers + ":visible:last").hide();
                }

                // Affichage du menu
                self.timeoutId = setTimeout(function() {
                    if ($headerMenu.find(self.selectors.headerUnivers).hasClass('hidden')) {
                       $headerMenu.find(self.selectors.headerUnivers).removeClass('hidden');
                    }
                    $headerMenu.find(self.selectors.headerUnivers).show();
                },200);
            } else {

                // Fermeture du menu avec un délai d'une seconde
                self.timeoutId = setTimeout(function() {
                    self.events.hideMenu();
                }, 1000);
            }
        },
        "slide": function(targetSelector) {
            self.engine.plugins.slide.slideToggle(this.event.node, targetSelector);
            return false;
        },
        "hideMenu": function() {
            $(self.selectors.headerUnivers).hide();
            $(self.selectors.headerCategoryGroup).not(self.selectors.headerCategoryGroupFix).hide();
        }
    };

    dispatcher.addEventListener("RENDER_MENU_SUCCESS", function(event) {
           this.engine.set("productsMenuTpl", menuModuleModel.menuHtml[event.params.menuType]);
           this.engine.set("projectsMenuTpl", menuModuleModel.menuHtml[event.params.menuType]);
           this.engine.set("trendsMenuTpl", menuModuleModel.menuHtml[event.params.menuType]);
    }.bind(this));
});
