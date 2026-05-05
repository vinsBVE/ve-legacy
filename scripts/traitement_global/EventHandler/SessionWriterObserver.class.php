<?php
/**
 * Just a simple observer that write session before to close script.
 */
class SessionWriterObserver implements SplObserver{
	public function update(SplSubject $shutdownHandler){
			session_write_close();
	}
}
?>