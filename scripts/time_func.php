<?php
/**
 * @deprecated depuis PHP5 on peut utiliser directement : microtime(true)
 */
if(!defined("time_func")){
	define("time_func",1);
	function microtime_float() {
		list($usec, $sec) = explode(" ", microtime());
		return ((float)$usec + (float)$sec);
	}
}
?>