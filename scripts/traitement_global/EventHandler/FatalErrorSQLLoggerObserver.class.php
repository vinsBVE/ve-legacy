<?php
/**
 * A very simple listener, to send a mail with error message when there is a fatal error.
 */
class FatalErrorSQLLoggerObserver implements SplObserver{
	public function update(SplSubject $errorHandler){
		$message=$errorHandler->getErrorMessage();
		$hash=md5($message);
		$queryExist="SELECT IDLogFatalError FROM LogFatalError WHERE HashLogFatalError='".$hash."';";
		$resultE=mysql_load_balanced_query($queryExist);
		if($resultE && $row=mysql_fetch_array($resultE)){
			$queryUpdate="UPDATE LogFatalError SET CounterFatalError=CounterFatalError+1 WHERE IDLogFatalError=".$row['IDLogFatalError'].";";
			$resultU=mysql_load_balanced_query($queryUpdate);
		}
		else{
			$queryInsert="INSERT INTO LogFatalError(HashLogFatalError,TextLogFatalError) VALUES('".$hash."','".addslashes($message)."');";
			$resultI=mysql_load_balanced_query($queryInsert);
		}
	}
}
?>