ve.application.countryModule.service('countryModuleService', ["dispatcher", "countryModuleModel", "countryListUrl"],
function(dispatcher, countryModuleModel, countryListUrl) {
    this.getCountryList = function() {
        this.adaptor.ajax({ "type": "GET", "url" : countryListUrl}).then(function(data) {
             countryModuleModel.countries = data.content;
                dispatcher.dispatch("RENDER_COUNTRIES_SUCCESS");
        }, function(errorObject) {
            dispatcher.dispatch("RENDER_COUNTRIES_ERROR", {"name": errorObject.name, "jqXHR": errorObject.jqXHR, "textStatus": errorObject.textStatus, "errorThrown": errorObject.errorThrown});
        });
    };
}, ve.ADAPTOR.REST);
