<?php
class LibArray {
	/**
	 * @param mixed $val
	 * @return bool
	 */
	public static function isNotEmpty($val){
		return (is_array($val) && count($val) > 0);
	}
}
?>