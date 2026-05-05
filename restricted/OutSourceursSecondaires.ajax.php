<?php

/*
 * @addtotheme Interface outsourceurs
 *
 * Script appelé en AJAX et met à jour l'outsourceur secondaire pour une Cat donnée
 *
 */
if( isset($_REQUEST['idOutsourceur']) && isset($_REQUEST['idCat'])) {
    // && $_REQUEST['idOutsourceur'] !== "NULL"
	$sql="UPDATE $SITE_ID.Cat SET IdSignatureVESecondaire = '".mysql_real_escape_string($_REQUEST['idOutsourceur'])."' WHERE ID = '".$_REQUEST['idCat']."' ;";
    $res = mysql_load_balanced_query($sql);
    if(!$res) {
    	echo(mysql_error());
    } else {
    	echo('1');
    }
}
else {
	echo('0');
}

?>
