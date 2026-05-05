ve.application.brandsModule.controller('brandsModuleController', ['brandsModuleService'], function(brandsModuleService) {
    this.commands = {
        "RENDER_BRANDS": function() {
            brandsModuleService.getBrandsList();
        }
    };
});