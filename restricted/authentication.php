<?php
/**
 * Login page for restricted area. Provide user authentication and requested interface authorization.
 */
include_once(Application::getPathBeginning()."/restricted/lib/LDAPAuthentication.class.php");
//====================================================================================================
//							UNSET REQUESTED URL WHEN NO AVAILABLE INFORMATION
//====================================================================================================
unset($_SESSION['LDAPUser']);
unset($_SESSION['LDAPPassword']);
unset($_SESSION['LDAPGroup']);
unset($_SESSION['userName']);
if (mb_strlen($_GET['referer'], PROJECT_CHARSET) == 0){
	unset($_POST['requestedLink']);
	unset($_SESSION['requestedURL']);
	unset($_SESSION['auth'.$_SESSION['LastLoginPage']]);
	unset($_SESSION['LastLoginPage']);
}
//====================================================================================================
//										PROCESSING REQUESTED URL
//====================================================================================================
if( Application::isSetRequestParameter('requestedLink') && trim(Application::getRequestParameterValue('requestedLink')) != '' ){
	$_SESSION['requestedURL'] = Application::getRequestParameterValue('requestedLink');
}
//====================================================================================================
//										DISPLAY AUTHENTICATION BOX
//====================================================================================================
$objLDAP = new LDAPAuthentication();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitionnal.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
	<head>
		<title>Restricted Login</title>
		<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>"/>
<?php
$objLDAP->scriptCSS();
$objLDAP->scriptJS();
?>
	</head>
	<body>
		<center>
<?php
	echo $objLDAP->displayAuthenticationBox();
?>
		</center>
	</body>
</html>