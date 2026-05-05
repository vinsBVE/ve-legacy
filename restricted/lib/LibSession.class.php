<?php
/**
 * A simple class to use session with a database.
 */
class LibSession {
	/**
	 * Name of table with session datas
	 */
	protected $_tableName='Sessions';
	/**
	 * Duration of session (s)
	 */
	protected $_sessionDuration=1800;
	/**
	 * constructor
	 */	
	public function __construct() {
		ini_set('session.gc_maxlifetime',$this->_sessionDuration);
	}
	/**
	 * Open session
	 */
	public function open($save_path, $session_name) {
		return $this->gc(ini_get('session.gc_maxlifetime'));
	}
	/**
	 * Close session
	 */
	public function close() {
	}
	/**
	 * Garbage collector : to remove old session with the time
	 */
	public function gc($max_lifetime) {
		try{
			$delta=time()-$max_lifetime;
			$sql='DELETE FROM '.$this->_tableName.' WHERE last_updated < "'.date('Y-m-d H:i:s',$delta).'";';
			$result=mysql_load_balanced_query($sql);
			return true;
		}
		catch(Exception $e){
			//todo : What i do ? 
		}
	}
	/**
	 * Destroy the session
	 */
	public function destroy($session_id) {
		try{
			$sql='DELETE FROM '.$this->_tableName.' WHERE session_id = "'.$session_id.'" LIMIT 1;';
			return mysql_load_balanced_query($sql);
		}
		catch(Exception $e){
			//todo : What i do ? 
		}
	}
	/**
	 * Bug in php (see manual)
	 */
	public function __destruct() {
	}
	/**
	 * Retrieve session's datas in database
	 */
	public function read($session_id) {
		try{
			$sql='SELECT * FROM '.$this->_tableName.' WHERE session_id="'.addslashes($session_id).'" LIMIT 1';
			$result=mysql_load_balanced_query($sql);
			$data=mysql_fetch_array($result);
			if ($data!=false && isset ($data['session_data'])) {
				return urldecode($data['session_data']);
			}
			else {
				return null;
			}
		}
		catch(Exception $e){
			//todo : What i do ? 
		}
	}
	/**
	 * Write data of session in database
	 */
	public function write($session_id, $session_data) {
		$sql='SELECT COUNT(*) as cpt FROM '.$this->_tableName.' WHERE session_id="'.$session_id.'" LIMIT 1;';
		$result=mysql_load_balanced_query($sql);
		$data=mysql_fetch_array($result);
		if($data!=false && $data['cpt']==1){
			$sqlupdate='UPDATE '.$this->_tableName.' SET session_data="'.urlencode($session_data).'",last_updated=NOW() WHERE session_id="'.$session_id.'" LIMIT 1;';
			$result=mysql_load_balanced_query($sqlupdate);
			return $result;
		}
		else{
			$sqlinsert='INSERT INTO '.$this->_tableName.'(session_id,session_data,date_created) VALUES ("'.$session_id.'","'.urlencode($session_data).'",NOW());';
			$result=mysql_load_balanced_query($sqlinsert);
			return $result;
		}
	}
}
?>