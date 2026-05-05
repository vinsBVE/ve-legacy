<?php
$IDVisitor = $_POST["IDVisitor"];
$societeID = $_POST["societeID"];
$fieldname = $_POST["fieldname"];
$fieldval  = $_POST["fieldval"];
if( !LibVisiteur::isInternalVisitor() ){
	foreach($fieldname as $ii=>$f) {
		$val 	= stripslashes($fieldval[$ii]);
		$query 	= "	INSERT INTO FixedTextareaContent (Date,SocieteID,FieldText,IDVisitor)
				VALUES (Now(),'".$societeID."','".addslashes($val)."', '".$IDVisitor."');";
		$r = mysql_load_balanced_query($query);
	}
}
?>