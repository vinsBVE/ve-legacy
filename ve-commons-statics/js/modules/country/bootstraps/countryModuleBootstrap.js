ve.application.countryModule.bootstrap('countryModuleBootstrap', [], function() {
    ve.application.injector.setValue('countryListUrl', '/ajax/country/list.json');
});
