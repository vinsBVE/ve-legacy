<?php

/**
 * @param string $l
 * @return string
 */
function get_analytics_param($l){
	global $SITE_ID;
	if(!isset($SITE_ID)){
		$SITE_ID = Application::getSiteId();
	}
	switch ($l){
		case 'En':
			switch ($SITE_ID){
				case 'di':
					$code = 'UA-637256-1';
					break;
				case 'ne':
					$code = 'UA-2200450-1';
					break;
				case 'ae':
					$code = 'UA-2200553-1';
					break;
				case 'me':
					$code = 'UA-26317294-1';
					break;
				default:
					$code = 'UA-637256-1';
					break;
			}
			break;
		case 'Fr':
			switch ($SITE_ID){
				case 'di':
					$code = 'UA-637256-2';
					break;
				case 'ne':
					$code = 'UA-2200450-2';
					break;
				case 'ae':
					$code = 'UA-2200553-2';
					break;
				case 'me':
					$code = 'UA-26317294-4';
					break;
				default:
					$code = 'UA-637256-2';
					break;
			}
			break;
		case 'De':
			switch ($SITE_ID){
				case 'di':
					$code = 'UA-637256-3';
					break;
				case 'ne':
					$code = 'UA-2200450-3';
					break;
				case 'ae':
					$code = 'UA-2200553-3';
					break;
				case 'me':
					$code = 'UA-26317294-1';
					break;
				default:
					$code = 'UA-637256-3';
					break;
			}
			break;
		case 'Es':
			switch ($SITE_ID){
				case 'di':
					$code = 'UA-637256-4';
					break;
				case 'ne':
					$code = 'UA-2200450-4';
					break;
				case 'ae':
					$code = 'UA-2200553-4';
					break;
				case 'me':
					$code = 'UA-26317294-2';
					break;
				default:
					$code = 'UA-637256-4';
					break;
			}
			break;
		case 'It':
			switch ($SITE_ID){
				case 'di':
					$code = 'UA-637256-5';
					break;
				case 'ne':
					$code = 'UA-2200450-5';
					break;
				case 'ae':
					$code = 'UA-2200553-5';
					break;
				case 'me':
					$code = 'UA-26317294-5';
					break;
				default:
					$code = 'UA-637256-5';
					break;
			}
			break;
		default:
			//par défaut le code di en anglais
			$code = 'UA-637256-1';
			break;
	}
	return $code;
}

?>
