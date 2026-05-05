<?php 

/*
 * @addtotheme Interface outsourceurs
 * 
 * Script appelé en AJAX et met à jour l'outsourceur par défaut pour une Cat donnée
 * 
 */
if( isset($_GET['idOutsourceur']) && isset($_GET['idCat']) ) {
	
	if($_GET['idOutsourceur']=="NULL") {
		$outsourceur="NULL";
	} else {
		$outsourceur="'".$_GET['idOutsourceur']."'";
	}
	
	$sql="UPDATE $SITE_ID.Cat SET IdSignatureVEParDefaut = ".$outsourceur." WHERE ID = '".$_GET['idCat']."' ;";
	$res = mysql_load_balanced_query($sql);
	if($res===FALSE) {
		echo(mysql_error());
	} else {
		echo('1');
	}
} else {
	echo('0');
}

?>
