ve.application.socialLinksModule.service('socialLinksModuleService', ["dispatcher", "socialLinksModuleModel", "socialLinksListUrl"],
function(dispatcher, socialLinksModuleModel, socialLinksListUrl) {
    this.getSocialLinksList = function() {
        this.adaptor.ajax({ "type": "GET", "url" : socialLinksListUrl}).then(function(data) {
             socialLinksModuleModel.socialLinks = data.content;
                dispatcher.dispatch("RENDER_SOCIAL_LINKS_SUCCESS");
        }, function(errorObject) {
            dispatcher.dispatch("RENDER_SOCIAL_LINKS_ERROR", {"name": errorObject.name, "jqXHR": errorObject.jqXHR, "textStatus": errorObject.textStatus, "errorThrown": errorObject.errorThrown});
        });
    };
}, ve.ADAPTOR.REST);
