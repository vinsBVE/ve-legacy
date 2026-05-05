<?php
header('Content-type: text/vbscript');
?>
Function OuvreAccess( user, reffiche)
	Dim WShell
	Set WshShell = CreateObject("WScript.Shell")
	WshShell.run "MSACCESS.EXE C:\Utilisateur\Bases\<?=$SITE_LABEL?>.mdb /cmd "+user+"|"+reffiche, 3
End Function

 Function OuvreFireFox( url )
     Dim WShell
     Set WshShell = CreateObject("WScript.Shell")
     WshShell.run "firefox "+url, 3
 End Function