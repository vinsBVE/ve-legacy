<?php
if( !function_exists("droit_di") ) {
	function droit_di($droit){
		if(!$droit)
			return 0;
		else{
			if(strtolower($droit) == "on")
				return 1;
			else
				return 0;
		}
	}

	function droit_comp($droit){
		if(!$droit)
			return 0;
		else{
			if(strtolower($droit) == "comp")
				return 1;
			else
				return 0;
		}
	}

	function droit_stag($droit){
		if(!$droit)
			return 0;

		if(strtolower($droit) == "stag" || strtolower($droit) == "commercial"){
			return 1;
		}
		else{
			return 0;
		}
	}

	function droit_client($droit){
		if(!$droit || $droit == "" || strtolower($droit)=="client"){
			return 1;
		}
		else{
			return 0;
		}
	}

	function droit_trad($droit){
		if(!$droit)
			return 0;

		if(strtolower($droit) == "trad"){
			return 1;
		}
		else{
			return 0;
		}
	}

	function hasOneRight($droit){
		return (droit_stag($droit) || droit_comp($droit) || droit_di($droit) || droit_trad($droit));
	}
}
?>