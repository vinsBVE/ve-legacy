<?php
include_once(Application::getPathBeginning().'/scripts/traitement_global/EventHandler/FatalErrorHandler.class.php');
include_once(Application::getPathBeginning().'/scripts/traitement_global/EventHandler/FatalErrorMailSenderObserver.class.php');
include_once(Application::getPathBeginning().'/scripts/traitement_global/EventHandler/FatalErrorSQLLoggerObserver.class.php');
include_once(Application::getPathBeginning().'/scripts/traitement_global/EventHandler/FatalErrorServiceUnavailableObserver.class.php');

/**
 * A simple class to implement observer on fatal error.
 */
class FatalErrorObserver implements SplObserver{
	/**
	 * Implement an observer on fatal error, to add easily possibility when a fatal error is detected.
	 */
	public function update(SplSubject $shutdownHandler){
		$fatalErrorHandler = new FatalErrorHandler();
		$fatalErrorHandler	->attach(new FatalErrorSQLLoggerObserver())
							->attach(new FatalErrorMailSenderObserver('technical@directindustry.com'))
							->attach(new FatalErrorServiceUnavailableObserver());
		$fatalErrorHandler->FatalErrorCatcher();
	}
}
?>