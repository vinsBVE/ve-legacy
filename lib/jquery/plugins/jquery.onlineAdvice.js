/**
 * Plugin jquery gérant l'affichage des conseils en ligne.
 */
(function($) {
    $.fn.onlineAdvice = function(options) {
        // Définition des paramètres par défault.
        var defaultsOptions = {
            /**
             * Noeud racines des conseils en ligne.
             *
             * @var rootNode node Collection jQuery contenant un seul element.
             */
            rootNode: null,
            /**
             * Si définie, le noeud "rootNode" sera déplacé au début de ce noeud.
             *
             * @var destinationNode node|null Optionel.
             */
            destinationNode: null,
            /**
             * Durée de l'animation d'ouverture des cel.
             *
             * @var animationDurationIn integer
             */
            animationDurationIn: 500,
            /**
             * Durée de l'animation de fermeture des cel.
             *
             * @var animationDurationOut integer
             */
            animationDurationOut: 300,
            /**
             * Noeud du boutton d'ouverture/fermeture des conseils en ligne.
             *
             * @var toggleButtonNode node
             */
            toggleButtonNode: $('<div class="online-advice-toggle-button">&nbsp;</div>'),
            /**
             * Noeud du dégradé à utiliser dans l'état fermé.
             *
             * @var gradrienNode node
             */
            gradrienNode: $('<div class="online-advice-gradrien">&nbsp;</div>'),
            /**
             *
             * @var rootNodeCelOpenClass string
             */
            rootNodeCelOpenClass: 'is-open',
            /**
             *
             * @var rootNodeCelCloseClass string
             */
            rootNodeCelCloseClass: 'is-close'
        }

        // Fusion des options par défault et des options utilisateur.
        var opts = $.extend(true, defaultsOptions, options);

        /**
         * Initialise les conseils en lignes.
         *
         * @param onlineAdviceParentNode jQuery      Noeud HTML racine des conseils en ligne.
         * @param destinationNode        jQuery|null Noeud HTML ou sera compier le CEL, définir à NULL pour ne pas copier.
         * @param toggleButton           jQuery      Noeud HTML du boutton d'ouverture/fermeture.
         * @param gradienNode            jQuery      Noeud HTML à utiliser pour le dégradé de masquage.
         */
        function initOnlineAdvice(onlineAdviceParentNode, destinationNode, toggleButton, gradienNode) {
            if (destinationNode != null) {
                destinationNode.prepend(onlineAdviceParentNode);
                onlineAdviceParentNode.toggleClass('not-load', false);
            }

            onlineAdviceParentNode.toggleClass('is-open', true);
            generateGradientNode(onlineAdviceParentNode, gradienNode);
            generateToggleButton(onlineAdviceParentNode, toggleButton);
        }

        /**
         * Génère le boutton afficher/masquer des CEL.
         */
        function generateToggleButton(onlineAdviceParentNode, toggleButton) {
            toggleButton.bind('click', function() {
                toggleOnlineAdvice(onlineAdviceParentNode);
            });

            if (window.location.hash != "#cel") {
                toggleButton.trigger('click');
            }

            onlineAdviceParentNode.append(toggleButton);
        }

        /**
         * Génère le masque dégradé.
         */
        function generateGradientNode(onlineAdviceParentNode, gradienNode) {
            onlineAdviceParentNode.append(gradienNode);
        }

        /**
         * Décide s'il faut affiche/masque les CEL en fonction de leurs état courant.
         */
        function toggleOnlineAdvice(onlineAdviceParentNode) {
            // On vérifie que le block parent des CEL possède un état (pourle premier affichage/masquage).
            if (false == onlineAdviceParentNode.hasClass(opts.rootNodeCelOpenClass)
                    && false == onlineAdviceParentNode.hasClass(opts.rootNodeCelCloseClass)) {
                onlineAdviceParentNode.addClass(opts.rootNodeCelOpenClass);
            }

            // En focntion de l'état d'affichage on affiche ou non les CEL.
            if (onlineAdviceParentNode.hasClass(opts.rootNodeCelCloseClass)) {
                showOnlineAdvice(onlineAdviceParentNode);
            } else {
                hideOnlineAdvice(onlineAdviceParentNode);
            }
        }

        /**
         * Affiche les CEL.
         */
        function showOnlineAdvice(onlineAdviceParentNode) {
            var onlineAdviceContentsNode = onlineAdviceParentNode.find('.online-advice-content');
            var onlineAdviceTitlesNode = onlineAdviceParentNode.find('.online-advice-content h2');

            var contentHeight = 0;
            onlineAdviceContentsNode.children('.block').each(function() {
                contentHeight += $(this).outerHeight(true);
            });

            onlineAdviceTitlesNode.each(function() {
                contentHeight += parseInt($(this).css('margin-top').replace('px', ''));
            });

            onlineAdviceContentsNode.animate({height: contentHeight}, 500, null, function() {
                onlineAdviceParentNode.toggleClass(opts.rootNodeCelOpenClass, true);
                onlineAdviceParentNode.toggleClass(opts.rootNodeCelCloseClass, false);
            });

            trackEvent('TR Produits', 'ViewOnlineAdvice', 'OnlineAdvice');
        }

        /**
         * Masque les CEL.
         */
        function hideOnlineAdvice(onlineAdviceParentNode) {
            var onlineAdviceContentNode = onlineAdviceParentNode.find('.online-advice-content');
            onlineAdviceContentNode.animate({height: 500}, 500, null, function() {
                onlineAdviceParentNode.toggleClass(opts.rootNodeCelCloseClass, true);
                onlineAdviceParentNode.toggleClass(opts.rootNodeCelOpenClass, false);
            });
        }

        /**
         * Retourne la collection de noeud à annimer lors de l'ouverture/fermeture des CEL.
         *
         * @return jQuery
         */
        function getNodeToAnimate(onlineAdviceParentNode) {
            var block = onlineAdviceParentNode.find('.online-advice-content');

            return block;
        }

        var $this = $(this);
        $(document).ready(function() {
            opts.rootNode = $this;
            opts.destinationNode = $(opts.destinationNode);

            initOnlineAdvice(opts.rootNode, opts.destinationNode, opts.toggleButtonNode, opts.gradrienNode);
        });

        return this;
    };
})(jQuery);
