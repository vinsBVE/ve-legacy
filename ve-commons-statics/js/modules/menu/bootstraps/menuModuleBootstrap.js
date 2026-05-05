ve.application.menuModule.bootstrap('menuModuleBootstrap', [], function() {
    ve.application.injector.setValue('menuUrl', '@localeUrl@/ajax/menu/{menuType}.html');
    ve.application.injector.setValue('floatableMenu', new FloatableMenu(false, ve.application.dispatcher));
});
