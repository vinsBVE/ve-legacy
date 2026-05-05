<?php
	if( !$nb ) $nb = 50;
	if($s) $f = "/home/dirind/www/".$SITE_NAME."/private/maj/".$s.".out.txt";
	if( !$f ) $f = "/home/dirind/www/".$SITE_NAME."/private/mailing_html/PopMail".date("Ymj").".txt";
?>

<html>
<head><title>Tail <?= $f ?></title>

<script language="javascript">

function refresh(){
	document.form_tail.submit();
}
</script>
</head>

<body topmargin="0" leftmargin="0">

<?php
	include_once("/home/dirind/www/".$SITE_NAME."/private/FileAccessPermission.class.php");

	$per = new FileAccessPermission();

	// check if file is authorized to access
	if($per->hasDocumentReadPermission($f)==FileAccessPermission::AUTHORIZED_FILE){

		?>
		<form name="form_tail" action="tail.php">
		<input type="hidden" name="f" value="<?= $f ?>">
		<input type="button" name="btn_refresh" value="Refresh" onClick="refresh()">&nbsp;
		Afficher les <input type="text" size="3" name="nb" value="<?= $nb ?>"> dernieres lignes
		</form>
		<?php

		echo "&nbsp;<h3>$ tail -n $nb $f</h3>";
		echo "<pre>";
		$content = file($f);
		// exec("tail -n $nb $f", $content);
		for($i=1;$i<=$nb;$i++){
			echo "&nbsp;<font color='#000000'>".trim($content[count($content)-$i])."</font>\n";
		}
		echo "</pre>";
		echo "<br>";

		?>
		<!--<a href="https://admin.directindustry.com/private/tail.php?f=<?php echo $f;?>">Retenter la requête sur l'autre serveur</a>-->
		<?php
	}

	// if file is not authorized to access, send a mail that someone is trying to access our files
	else if($per->hasDocumentReadPermission($f)==FileAccessPermission::UNAUTHORIZED_FILE){

		include_once "/home/dirind/www/".$SITE_NAME."/restricted/EnvoiMail.class.php";

		$mail_from 	= "tailNonAuthorized@directindustry.com";
		$mail_to 	= "technical-debug@directindustry.com";
		$message 	= "Date: ".date("d-m-Y h:i:s")."<br />\n".
						"From: /private/tail.php <br /><br />\n\n".
						"Someone is trying to access our files: ".$f;
		$subject 	= "ALERTE : Someone is Trying To Access Our Files !";

		global $NoteDebug;
		$objMail = new EnvoiMail("\n", $NoteDebug);
		$message = stripslashes( $message );
		$objMail->SetFrom( $mail_from );
		$objMail->SetTo( $mail_to );
		$objMail->SetSubject( $subject );
		$objMail->SetFormat( "TXT" );
		$objMail->SetHTMLBody( $message );

		if($objMail->DoMailingMail()) {
			// do nothing;
		}

		$displayMsg =  "Permission denied to access this file";

	}
	else if($per->hasDocumentReadPermission($f)==FileAccessPermission::FILE_NOT_EXIST){
		$displayMsg = "File Not Found";
	}

	if($displayMsg){
		echo "<h4 style='margin:10px'>".$displayMsg."</h4>";
	}
?>

</body>
</html>
