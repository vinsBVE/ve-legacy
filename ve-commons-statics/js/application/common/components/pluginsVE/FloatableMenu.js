/**
 * Plugin pour rendre un menu flottable.
 *
 * @author Nicolas Surian <nicolas.surian@virtual-expo.com>
 */

/**
 * Plugin FloatableMenu.
 *
 * @param {Boolean} debugMode Activation du mode debug.
 *
 * @return {FloatableMenu}
 */
var FloatableMenu = function(debugMode, dispatcher) {
    this._debugMode = ("undefined" === debugMode) ? false : debugMode;
    this.active = true;
    this._options = {
        resizeParent: true,
        floatableClass: 'floatable',
        master: true
    };

    this.dispatcher = dispatcher;
    this.events = {
        'FLOATING_BAR_ENABLED': 'floating_bar_enabled',
        'FLOATING_BAR_DISABLED': 'floating_bar_disabled'
    };
};

// NE PAS IMPLEMENTER DE CSS POUR CETTE CLASSE
FloatableMenu.prototype.FLOATABLE_SELECTOR_CLASS = "floatable-menu";

/**
 * Vérifie que l'élément html existe dans la page.
 *
 * @param {string|jQuery} element Element à vérifié.
 *
 * @returns {Boolean|jQuery}
 */
FloatableMenu.prototype._checkElement = function(element) {
    if (element.length === 0) {
        return false;
    }

    if (false === element instanceof jQuery) {
        var elementId = ("#" === element.charAt(0)) ? element : "#" + element;
        element = $(document).find(elementId);
        if (element.length === 0) {
            return false;
        }
    }
    return element;
};

/**
 * Rend le menu flottant.
 *
 * @param {mixed} target Element html à rendre flottant.
 *
 * @return {void}
 */
FloatableMenu.prototype.render = function(target, options) {
    var self = this;

    $.extend(true, self._options, options);

    var $element = self._checkElement(target);

    if (false === $element) {
        return;
    }

    // Positionnement du header en fonction du scoll de la page.
    var $elementContainer = $element.parent();

    if (true === self.active || (isTablette() || false === isMobileDevice())) {

        var $windowElement = $(window);

        // Redimensionnement du parent
        if (self._options.resizeParent === true) {
            $elementContainer.css('height', $element.outerHeight(true));
            $windowElement.on('resize', function() {
                $elementContainer.css('height', $element.outerHeight(true));
            }.bind(self));
        }

        $windowElement.scroll(function() {
            var top = $windowElement.scrollTop();

            // Selection des menus flottants
            var $floatableMenus = $("[class*='" + self.FLOATABLE_SELECTOR_CLASS + "']");

            if ($floatableMenus.index($element) < 0 && $floatableMenus.not($element).length) {
                // Comparaison des menus flottant de la page pour déterminer les priorités.
                $floatableMenus.each(function() {
                    var $floatableMenu = $(this);

                    // Si l'élément est un slave et qu'un autre élément master flotte déjà, alors on ne fait rien.
                    if (!self._options.master
                            && $floatableMenu.hasClass(self._getSelectorClass(true))) {
                        return;
                    }

                    // Si l'élément est au contact d'un autre élément flottant, alors on scroll et on fait flotter l'élément.
                    if (top + $floatableMenu.outerHeight(true) > $element.offset().top) {
                        $element.data("floating-start", top);
                        self._float($element);
                    }

                    // Si l'élément flotte
                    if ($element.hasClass(self._getSelectorClass(self._options.master))) {

                        // On désactive l'autre élément flottant si il est slave
                        if ($element.hasClass(self._getSelectorClass(true))
                                && $floatableMenu.hasClass(self._getSelectorClass(false))) {
                            self._unfloat($floatableMenu);
                        } else {
                            $element.css('top', $floatableMenu.outerHeight(true));
                        }
                    }
                });
            } else {
                // Si aucun autre menu flottant
                self._toggleFloat(top, $element);
            }
        }.bind(self));
    }
};

FloatableMenu.prototype.setActive = function(active) {
    this.active = active;
};

FloatableMenu.prototype._getSelectorClass = function(isMaster) {
    if (isMaster === true) {
        return this.FLOATABLE_SELECTOR_CLASS + "-master";
    }
    return this.FLOATABLE_SELECTOR_CLASS + "-slave";
};

FloatableMenu.prototype._toggleFloat = function(topPosition, $element) {
    if ($element.data("floating-start") !== undefined
        && $element.data("floating-start") !== 0
        && topPosition >= parseInt($element.data("floating-start"))) {
        this._float($element);
    } else if (topPosition > $element.offset().top) {
        $element.data("floating-start", $element.offset().top + 1);
        this._float($element);
    } else if ($element.data("original-class") !== undefined) {
        this._unfloat($element);
    }
};

FloatableMenu.prototype._float = function($element) {
    if ($element.data("original-class") === undefined) {
        $element.data("original-class", $element.attr("class") || "");
        $element.data("original-style", $element.attr("style") || "");
    }
    $element.addClass(this._options.floatableClass);
    $element.addClass(this._getSelectorClass(this._options.master));
    if ("undefined" !== typeof this.dispatcher) {
        this.dispatcher.dispatch(this.events.FLOATING_BAR_ENABLED);
    }
};

FloatableMenu.prototype._unfloat = function($element) {
    $element.attr("class", $element.data("original-class"));
    $element.removeData("original-class");
    $element.attr("style", $element.data("original-style"));
    $element.removeData("original-style");
    if ("undefined" !== typeof this.dispatcher) {
        this.dispatcher.dispatch(this.events.FLOATING_BAR_DISABLED);
    }
};
