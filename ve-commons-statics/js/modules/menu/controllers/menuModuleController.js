ve.application.menuModule.controller('menuModuleController', ["menuModuleService"], function(menuModuleService) {
    this.commands = {
        "RENDER_MENU": function(event) {
            menuModuleService.getMenu(event.params.menuType);
        }
    };
});
