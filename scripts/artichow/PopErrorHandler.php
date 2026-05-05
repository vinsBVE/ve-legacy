<?php
// just a debug function to return current error handler
function get_current_error_handler(){
	$cur = set_error_handler(create_function('$errno,$errstr','return false;'));
	restore_error_handler();
	return $cur;
}

// just a debug function to return string error level converter
function error_level_tostring($intval, $separator)
{
    $errorlevels = array(
        2047 => 'E_ALL',
        1024 => 'E_USER_NOTICE',
        512 => 'E_USER_WARNING',
        256 => 'E_USER_ERROR',
        128 => 'E_COMPILE_WARNING',
        64 => 'E_COMPILE_ERROR',
        32 => 'E_CORE_WARNING',
        16 => 'E_CORE_ERROR',
        8 => 'E_NOTICE',
        4 => 'E_PARSE',
        2 => 'E_WARNING',
        1 => 'E_ERROR');
    $result = '';
    foreach($errorlevels as $number => $name)
    {
        if (($intval & $number) == $number) {
            $result .= ($result != '' ? $separator : '')."($number)$name"; }
    }
    return $result;
}

// our artichow error handler
function errorHandlerPop($errno, $errstr, $errfile, $errline){
	if(!(error_reporting() & $errno)){
		return true;
	}

	$common = "[$errno] \n$errstr, \nfile ".str_replace(Application::getPathBeginning(),"",$errfile).", \nline $errline";
	//$common .= "\n".error_level_tostring(error_reporting(),",\n");

	switch($errno){
		case E_USER_ERROR:
		case E_ERROR:
			$errorMsg = "FATAL ERROR $common, line $errline, file $errfile";
			break;
		case E_USER_WARNING:
		case E_WARNING:
			if(Application::getContext()!='DEV')return true; // to ignore warnings on prod
			$errorMsg = "WARNING $common";
			break;
		case E_USER_NOTICE:
		case E_NOTICE:
			$errorMsg = "NOTICE $common";
			break;
		default:
			$errorMsg = "UNKNOWN ERROR $common";
	}

	$errorMsg .= "\nserver : ".php_uname('n');

	if(Application::getContext()=='DEV'){
		// on dev display real error msg
		$message = $errorMsg;
	}
	else{
		// on prod display generic message
		$message = Translate(1017);
		// but send error to technical-debug
        require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
        $to         = _DEBUG_SUPPORT_ . make_fin_url();
        $subject    = 'Artichow error ' . Application::getSiteId();
        $html       = null;
        $text       = $errorMsg;
        $moreheader = 'From:classesStat@' . make_fin_url();
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
	}
	$width = 400;
	$height = max(100, 40 + 22.5 * (substr_count($message, "\n") + 1));

	$image = new awImage();
	$image->setSize($width, $height);
	$image->setDriver('gd');

	$driver = $image->getDriver();
	$driver->init($image);

	// Display title
	$driver->filledRectangle(
		new awWhite,
		new awLine(
			new awPoint(0, 0),
			new awPoint($width, $height)
		)
	);

	// Display red box
	$driver->rectangle(
		new awRed,
		new awLine(
			new awPoint(0, 25),
			new awPoint($width - 90, $height - 1)
		)
	);

	// Display error image
	$file = 'https://'.make_url_site(Application::getLanguage(),"img").'/images_'.Application::getSiteID().'/layout/logo_'.mb_strtoupper(Application::getSiteId(), PROJECT_CHARSET).'.png';
	$imageError = new awFileImage($file);
	$driver->copyImage(
		$imageError,
		new awPoint($width - 56, $height - 56),
		new awPoint($width - 1, $height -1)
	);

	if(empty($message))
		$message = Translate(1017);

	// Draw message
	$text = new awText(
		strip_tags($message),
		new awFont2,
		new awBlack,
		0
	);

	$driver->string($text, new awPoint(10, 40));

	$image->send();
	//	exit;
	return true;

}

set_error_handler('errorHandlerPop');