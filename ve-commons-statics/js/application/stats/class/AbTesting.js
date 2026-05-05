/**
 * Gestionnaire de tests AB en cours.
 * @param {Object} currentTestMap Map des tests en cours dans la page {testName: testCase}
 */
var AbTesting = function(currentTestMap, trackingCategory) {

    /**
     * Constructeur.
     */
    var construct = function() {
        $(function() {
            trackCurrentTests();
        });
    };

    /**
     * Tracke les tests AB en cours dans la page.
     */
    var trackCurrentTests = function() {
        for (var testName in currentTestMap) {
            if (false === currentTestMap.hasOwnProperty(testName)) continue;
            ve.tracker.trackGAEvent(trackingCategory, 'ABTest_' + testName, currentTestMap[testName], undefined, true);
        }
    };

    construct();
};

