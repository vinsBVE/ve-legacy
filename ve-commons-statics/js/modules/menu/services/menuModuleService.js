ve.application.menuModule.service('menuModuleService', ["dispatcher", "menuModuleModel", "menuUrl"],
function(dispatcher, menuModuleModel, menuUrl) {
    this.getMenu = function(menuType) {
        this.adaptor.ajax({ "type": "GET", "url" : menuUrl.replace('{menuType}', menuType), "dataType": "html"}).then(function(data) {
            menuModuleModel.menuHtml[menuType] = data;
            dispatcher.dispatch("RENDER_MENU_SUCCESS", {"menuType": menuType});
        }, function(errorObject) {
            dispatcher.dispatch("RENDER_MENU_ERROR", {"name": errorObject.name, "menuType": menuType, "jqXHR": errorObject.jqXHR, "textStatus": errorObject.textStatus, "errorThrown": errorObject.errorThrown});
        });
    };
}, ve.ADAPTOR.REST);
