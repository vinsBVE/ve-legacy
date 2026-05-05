ve.application.brandsModule.service('brandsModuleService', ['dispatcher', 'brandsModuleModel', 'brandsListUrl'],
    function(dispatcher, brandsModuleModel, brandsListUrl) {
        this.getBrandsList = function() {
            this.adaptor.ajax({
                type: 'GET',
                url: brandsListUrl
            }).then(function(data) {
                 brandsModuleModel.brands = data.content.companyList;
                    dispatcher.dispatch('RENDER_BRANDS_SUCCESS');
            }, function(errorObject) {
                dispatcher.dispatch('RENDER_BRANDS_ERROR', {
                    name: errorObject.name,
                    jqXHR: errorObject.jqXHR,
                    textStatus: errorObject.textStatus,
                    errorThrown: errorObject.errorThrown
                });
            });
        };
    }, ve.ADAPTOR.REST);