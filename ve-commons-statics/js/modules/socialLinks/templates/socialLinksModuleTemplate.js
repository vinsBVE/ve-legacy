ve.application.socialLinksModule.template('socialLinksModuleTemplate', ["dispatcher", "socialLinksModuleModel"], function(dispatcher, socialLinksModuleModel) {
    var socialLinks = socialLinksModuleModel.socialLinks;

    var self = this;
    this.node = '#social-links';

    this.partials.socialLinksTemplate = '\n\
        {{#socialLinks.length}}\n\
                {{#each socialLinks:socialLink}}\n\
                <a href="{{url}}" class="external"><i class="fa fa-{{cssClass}}"></i></a>\n\
                {{/each}}\n\
        {{/socialLinks.length}}';

    this.scope = {
        socialLinks: socialLinks || ""
    };

    dispatcher.dispatch("RENDER_SOCIAL_LINKS");

    dispatcher.addEventListener("RENDER_SOCIAL_LINKS_SUCCESS", function(event) {
        self.engine.set("socialLinks", socialLinksModuleModel.socialLinks);
    });
});
