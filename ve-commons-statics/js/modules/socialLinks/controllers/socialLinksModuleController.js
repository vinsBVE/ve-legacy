ve.application.socialLinksModule.controller('socialLinksModuleController', ["socialLinksModuleService"], function(socialLinksModuleService) {
    this.commands = {
        "RENDER_SOCIAL_LINKS": function() {
            socialLinksModuleService.getSocialLinksList();
        }
    };
});
