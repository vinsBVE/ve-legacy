ve.application.countryModule.template('countryModuleTemplate', ["dispatcher", "countryModuleModel"], function(dispatcher, countryModuleModel) {
    var countries = countryModuleModel.countries;

    var self = this;
    this.node = '#countrieslist';

    this.partials.countriesTemplate = '{{#countries.length}}\n\
            <select class="select" value="{{countrySelected}}" on-change="selectCountry(id)">\n\
                {{#each countries:country}}\n\
                <option value="{{id}}">{{label}}</option>\n\
                {{/each}}\n\
            </select>\n\
        {{/countries.length}}';

    this.scope = {
        countries: countries || "",
        // France présélectionnée par défaut si aucun cookie
        countrySelected: getCookie('c') || "76"
    };

    this.events = {
        selectCountry: function() {
            var countryId = this.event.node.value;

            var largeExpDate = new Date();
            largeExpDate.setTime(largeExpDate.getTime() + (60 * 24 * 3600 * 1000));
            saveCookie('c', countryId, largeExpDate, '/', '@domainName@.@currentTld@');
            location.reload();
        }
    };

    dispatcher.dispatch("RENDER_COUNTRIES");

    dispatcher.addEventListener("RENDER_COUNTRIES_SUCCESS", function(event) {
        self.engine.set("countries", countryModuleModel.countries);
    });
});
