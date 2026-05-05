<?php
/*
 * When there has been a problem archiving emails into files on server, this script can solve it
 *
 * When an archiving problem occurs, emails are not deleted from 'relance-facture' mailbox, it is then possible to use this script to re-archive them.
 *
 */
require_once(Application::getPathBeginning() . "/private/facture/reArchivingSentEmails.class.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr">
<head>
	<title>Re-Archiving</title>
</head>
<body>
	<center><b>Re-Archiving</b></center>
<?php
	$reArchivingControl = new reArchivingSentEmails(Application::getSiteId()); //All inits in constructor
	$reArchivingControl-> proceedToReArchiving();
?>
</body>
</body>