(function ($) {

    $.fn.hoverize = function (settings) {

        settings = settings || {};
        options = {
            //Un Selecteur jquery qui filtrera les enfants du noeud commun (Defaut: l'élement sur lequel on applique le plugin)
            targetedElementSelector: false, // String
            //Classe par defaut
            defaultOverCssClass: 'rollovered', // String
            //Classes additionelles
            additionnalOverCssClass: false, // String array
            //Un selecteur jquery qui sert à réupérer le lien auquel on va associer le onClick
            linkSelector: false, //String (link selector: string pour repérer le lien (récupérer href ou rel) le onclik sur la cible)
            // Callback à appeller avant d'aller sur le lien.
            callback: false
        };

        var options = $.extend(options, settings);

        return this.each(function () {
            var $$ = $(this);
            var cible = (options.targetedElementSelector ? $$.find(options.targetedElementSelector) : $$);
            var lien = (options.linkSelector ? $$.find(options.linkSelector) : false);
            var callback = options.callback;
            var mem = '';

            //Quand le curseur survole un élément
            $$.mouseenter(
                    function (e) {
                        cible.addClass(options.defaultOverCssClass);//modifie la classe
                        if (options.additionnalOverCssClass)
                            for (var i = 0; i < options.additionnalOverCssClass.length; i++)
                                cible.addClass(options.additionnalOverCssClass[i]);//ajoute eventuellement les autres classes
                    }
            );

            //Quand le curseur ne survole plus un élément
            $$.mouseleave(
                    function (e) {
                        cible.removeClass(options.defaultOverCssClass);//modifie la classe
                        if (options.additionnalOverCssClass)
                            for (var i = 0; i < options.additionnalOverCssClass.length; i++)
                                cible.removeClass(options.additionnalOverCssClass[i]);//retire eventuellement les autres classes
                    }
            );

            if (lien) {
                //Quand on clique sur l'element
                $$.click(
                        function (e) {
                            lien.focus(); //pour le plugin hrefizer qui va transformer les rel en href - for the hrefizer plugin, which's going to change the rel into href'
                            var url = $(lien).attr('href'); //récupération du href pour l'utiliser avec le plugin formManipulator
                            //$(lien).removeAttr('href'); //suppréssion de l'attribut href pour neutraliser le lien'
                            if (url) {
                                if ($(lien).attr('target') == '_blank') {
                                    var windowName = $(lien).text();
                                    var parameters = "scrollbars=yes,resizable=yes,status=yes";
                                    if (navigator.appName == "Microsoft Internet Explorer") {
                                        //IE doesnot allow space in window name.

                                        windowName = windowName.replace(/[-,:?~!@®#$%&*+-="']/g, '');
                                        while (windowName.indexOf(' ') >= 0) {
                                            windowName = windowName.replace(' ', '_');
                                        }
                                    }
                                    window.open(url, windowName, parameters);
                                } else {
                                    if (callback) {
                                        callback($$);
                                    }
                                    window.location.href = url;
                                }
                            }

                        }
                );
                $(lien).click(function () {
                    $$.click();
                    return false;
                });
            }
        });
    }

})(jQuery);
