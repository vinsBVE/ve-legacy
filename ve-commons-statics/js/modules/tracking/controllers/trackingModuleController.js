ve.application.trackingModule.controller("trackingModuleController",
    ["trackingModuleService", "trackingEvents"],
    function(trackingModuleService, trackingEvents) {

    var commandList = {};

    commandList[trackingEvents.TRACK_VIEW_MONGO_DB] = function(event) {
        trackingModuleService.trackMongoDb("view", event.params);
    };

    commandList[trackingEvents.TRACK_CLICK_MONGO_DB] = function(event) {
        trackingModuleService.trackMongoDb("click", event.params);
    };

    commandList[trackingEvents.SEND_AJAX_MONGO_DB] = function(event) {
        trackingModuleService.sendAjaxMongoDb(event.params);
    };

    this.commands = commandList;
});
