ve.application.trackingModule.model('trackingModuleModel', ['dispatcher', 'trackingConfig', 'trackingEvents'], function(dispatcher, trackingConfig, trackingEvents) {

    var self = this;

    // Tableau conteant la queue pour la gestion de l'envoi du tracking
    this.mongoDbTrackingQueue = {
        // pour les tracking de vue
        view: {},
        // pour les tracking de click
        click: {}
    };

    // Timer pour l'envoi asynchrone du tracking en cas de pb pour obtenir le wiewedPageId ou pb du tracking-ws (si la conf l'autorise)
    this.timer = {
        view: {},
        click: {}
    };

    /**
     * Objet element pushé
     * @params {object} élément de push
     */
    function Element(element) {
        // Vérification des données
        _checkElement(this, element);
    	this.error = false;

        // Test l'égalité de 2 éléments
        this.equals = function(elt) {
            if (this.elementTypeId !== elt.elementTypeId) {
                return false;
            }
            if (this.elementId !== elt.elementId) {
                return false;
            }
            if (this.placementId !== elt.placementId) {
                return false;
            }
            if (this.displayMode !== elt.displayMode) {
                return false;
            }
            if (this.redirectUrl !== elt.redirectUrl) {
                return false;
            }
            if (this.companyId !== elt.companyId) {
                return false;
            }
            if (this.tokenId !== elt.tokenId) {
                return false;
            }
            return true;
        };
    }

    /**
     * Vérifie les données en entrée pour la création d'un élément
     * @param  {object} object  Objet élément à populer
     * @param  {object} element Objet contenant les informations en entrée
     */
    function _checkElement (object, element) {
        if (typeof element !== "undefined") {
            object.elementTypeId = typeof element.elementTypeId !== "undefined" ? element.elementTypeId : 0;
            object.elementId = typeof element.elementId !== "undefined" ? element.elementId : null;
            object.url = typeof element.url !== "undefined" ? element.url : "";
            object.placementId = typeof element.placementId !== "undefined" ? element.placementId : "99";
            object.displayMode = typeof element.displayMode !== "undefined" ? element.displayMode : "default";
            object.redirectUrl = typeof element.redirectUrl !== "undefined" ? element.redirectUrl : null;
            object.pageTypeId = typeof element.pageTypeId !== "undefined" ? element.pageTypeId : null;
            object.companyId = typeof element.companyId !== "undefined" ? element.companyId : null;
            object.tokenId = typeof element.tokenId !== "undefined" ? element.tokenId : null;
            object.status = typeof element.status !== "undefined" ? element.status : 0;
            // Important : si on n'a pas de data, il est important que l'on le set à undefined (cf test trackingModuleService => dataToSend)
            object.data = typeof element.data !== "undefined" ? element.data : undefined;
            if ((object.elementTypeId === "" || object.elementId === null) && object.data === {}) {
                ve.Logger.error("Erreur, création d'un élément non conforme");
            }
        } else {
            object.elementTypeId = 0;
            object.elementId = null;
            object.url = "";
            object.placementId = 99;
            object.displayMode = "default";
            object.redirectUrl = null;
            object.pageTypeId = null;
            object.companyId = null;
            object.tokenId = null;
            object.status = 0;
        }
    };

    /**
     * Méthode entrée pour l'envoi du tracking mongoDb
     * @params {string} le type de tracking en cours (vue ou clic)
     * @params {object} les information du produit à tracker
     */
    this.trackMongoDb = function(type, params) {
        // On vérifie que l'url et les données produit ne sont pas vides
        if ('undefined' !== typeof params && 'undefined' !== typeof params.url) {
        	var elementData = params;
        	// on crée l'objet Element
	        var elt = new Element(elementData);

         	var cleanUrl = UrlUtils.transformParamUrl(elt.url, elt);

            // Si aucune erreur n'a été rencontrée dans la formation de l'url, on envoie les données dans la file d'attente pour envoi tracking
            elt.url = cleanUrl;
            // On commence par ajouter une entrée à la file d'attente
            _addToTrackingQueue(type, elt);
        }
    };

    /**
     * Gestion d'un élément dont le tracking est ok
     * @params {string} le type de tracking en cours (vue ou clic)
     * @params {object} l'élément tracké
     */
    this.addTrackedElt = function(trackingType, trackedElt, error) {
    	if (!(trackedElt instanceof Element)) {
    		ve.Logger.error("erreur, l'élément reçu n'est pas de type Element");
    	}
        // On teste s'il s'agit d'une liste, et dans ce cas, on crée autant d'élément du type
        var list = trackedElt.data;
        if ("undefined" !== typeof list && typeof list === "string" && list.length>0) {
            try {
                list = JSON.parse(list);
                list.elementList.forEach(function(item) {
                    // Récupération de l'élément tracké
                    var elt = new Element(item);
                    elt.status = 1;
                    var trackingTab = self.mongoDbTrackingQueue[trackingType];
                    if(typeof trackingTab[item.elementTypeId] === 'undefined') {
                        trackingTab[item.elementTypeId]=[];
                    }
                    trackingTab[item.elementTypeId].push(elt);
                });
                // On définit la valeur du tracking à true
                trackedElt.status = 1;
                trackedElt.error = error;
            } catch (exception) {
                trackedElt.error = true;
            }
        }
    };

    /**
     * Détermine si la stack de produit à tracker est vide et si on doit générer des essais successifs en cas d'erreur
     * @params {string} le type de tracking en cours (vue ou clic)
     */
    this.checkRemainingQueue = function(trackingType) {
    	clearInterval(self.timer[trackingType]);
    	if (trackingConfig.actionOnError === "resend") {
	    	if (_isAnyRemainingProductToTrack(trackingType)){
	        	self.timer[trackingType] = setInterval(function() {
                    _sendMongoDbTracking(trackingType);
                }, trackingConfig.resendTrackingInterval);
			}
    	}
    };

    /**
     * Redirection vers l'url en paramètre (concerne le tracking des clics)
     *
     * @param  {string} redirectUrl l'url de redirection
     */
    this.redirectIfValidUrl = function(redirectUrl) {
        if ("undefined" !== typeof redirectUrl && redirectUrl !== null && redirectUrl !== "") {
            window.location = redirectUrl;
        }
    }

    /**
     * Ajout d'élément dans la liste des produits à tracker
     * @params {string} le type de tracking en cours (vue ou clic)
     * @params {objet} L'élémént à tracker
     */
    function _addToTrackingQueue(trackingType, element) {
    	if (!(element instanceof Element)) {
    		ve.Logger.error("erreur, l'élément reçu n'est pas de type Element");
    	}
        // Récupération de l'id du type de page généré par le visit-tracking
        var viewedPageId = window.ve.getViewedPageId();

        // Si on est sur un évènement click et si le viewedPageId est nul, on ne bloque pas la redirection, on renvoie une erreur
        if (trackingType === "click" && "undefined" !== typeof viewedPageId && viewedPageId === null) {
            self.redirectIfValidUrl(element.redirectUrl);
        }

    	var itemType = element.elementTypeId;

        if (typeof self.mongoDbTrackingQueue[trackingType] === "undefined") {
            ve.Logger.error("erreur, type de tracking inconnu");
        }
        // Récupération de la liste correspondante au type de tracking
        var trackingTab = self.mongoDbTrackingQueue[trackingType];
        // Si aucun élément du type élément n'est tracké, on crée le tableau
        if(typeof trackingTab[itemType] === 'undefined') {
            trackingTab[itemType]=[];
            // On ajoute l'élément à la liste des éléments à tracker
            trackingTab[itemType].push(element);
        } else {
        	_handleExistingElementInTab(trackingTab, trackingType, itemType, element)
        }

        // Si les infos de la page sont disponibles, on envoie le tracking,
        if ("undefined" !== typeof viewedPageId && viewedPageId != null && _isAnyRemainingProductToTrack(trackingType)) {
            _sendMongoDbTracking(trackingType);
            // Sinon on lance un timer qui va lancer les ajax périodiquement
        } else {
            self.timer[trackingType] = setInterval(function() {
                _sendMongoDbTracking(trackingType);
            }, 500);
        }
    }

    /**
     * Vérifie si un élément est déjà présent dans la liste des éléments à tracker
     * Si c'est le cas, on réinitialise son status à 0 (= à tracker)
     *
     * @param {object} trackingTab la queue d'envoi de tracking
     * @param {string} trackingType le type de tracking view ou click
     * @param {string} itemType le type d'élément tracké
     * @param {object} element l'élément à tracker
     */
    function _handleExistingElementInTab(trackingTab, trackingType, itemType, element) {
        if(_alreadyTrackedElement(trackingType, itemType, element)) {
            // S'il existe, on ne rajoute pas l'element dans la liste
            if(typeof trackingConfig[trackingType][itemType] !== 'undefined') {
                if (trackingConfig[trackingType][itemType].trackOnce == true) {
                    return;
                } else {
                    trackingConfig[trackingType][itemType]["status"]=0;
                }
            }
        } else {
            // On ajoute l'élément à la liste des éléments à tracker
            trackingTab[itemType].push(element);
        }
    }

    /**
     * Envoi de l'ajax des éléments trackés
     * @params {string} le type de tracking en cours (vue ou clic)
     */
    function _sendMongoDbTracking(trackingType) {
        // Récupération du type de page id généré par le visit-tracking
        var viewedPageId = window.ve.getViewedPageId();
        // Si on a récupéré le paramètre viewedPageId, alors on lance le tracking
        if ("undefined" !== typeof viewedPageId && viewedPageId != null) {
        	// On coupe le timer
        	clearInterval(self.timer[trackingType]);
            var trackingTab = self.mongoDbTrackingQueue[trackingType];
            // Itération sur les types de produits trackés
            for(var type in trackingTab) {
                // Itération sur chaque item tracké
                trackingTab[type].forEach(function(elt){
                	if(elt.status == 0){
                        elt.status = -1;
                		// on envoie le tracking ajax
                        var pageParam = {"viewedPageId": viewedPageId};
	                    elt.url = UrlUtils.transformParamUrl(elt.url, pageParam);
	                    self.dispatcher.dispatch('sendAjaxTracking', {"trackingType": trackingType, "elt" : elt});
                	}
                });
            };
        }
    }

    /**
     * Parcourt la stack des produits à pusher et renvoie true si on moins un des produits reste à pusher
     * @params {string} le type de tracking en cours (vue ou clic)
     */
    function _isAnyRemainingProductToTrack(trackingType) {
    	var result = false;
        var trackingTab = self.mongoDbTrackingQueue[trackingType];
    	for (var type in trackingTab) {
    		trackingTab[type].forEach(function(elt) {
    			if (elt.status == 0) {
    				result = true;
    			}
    		});
    	}
    	return result;
    }

    function _alreadyTrackedElement(trackingType, itemType, element) {
        var trackingTab = self.mongoDbTrackingQueue[trackingType][itemType];
        if (typeof trackingTab !== "object" || !element instanceof Element) {
            return false;
        }
        for(var elt in trackingTab) {
            // Itération sur chaque item tracké
            if(element.equals(elt) && elt.status == 1) {
                return true;
            }
        }
        return false;
    }
});
