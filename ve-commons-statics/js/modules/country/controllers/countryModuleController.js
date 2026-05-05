ve.application.countryModule.controller('countryModuleController', ["countryModuleService"], function(countryModuleService) {
    this.commands = {
        "RENDER_COUNTRIES": function() {
            countryModuleService.getCountryList();
        }
    };
});
