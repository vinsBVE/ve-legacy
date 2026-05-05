ve.application.brandsModule.template('brandsModuleTemplate', ['dispatcher', 'brandsModuleModel'], function(dispatcher, brandsModuleModel) {
    this.node = '#brands-container';
    var self = this;

    dispatcher.dispatch('RENDER_BRANDS');

    dispatcher.addEventListener('RENDER_BRANDS_SUCCESS', function(event) {
        var veSliderComponent = new VeSliderComponent({
            node: self.node,
            template : '#VeSliderComponent',
            data:  brandsModuleModel.brands
        });

        if(isMobileDevice()) {
            $(self.node).find('.brands').css('margin-bottom', 50);
        }
    });
});