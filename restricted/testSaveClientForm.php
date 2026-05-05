<?php
/**
*
* appelé en ajax par AssoVEFormClient pour récupérer L'IDFormulaire correspondant à l'IDSociete et le type de formulaire passé en GET
*
*/


include_once("/home/dirind/www/".$SITE_NAME."/scripts/ObjetGlobal.php");
global $__GLOB__;

include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/AbstractClass.class.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/AssoVEFormClient.class.php");


/*
if(isset($_REQUEST['idSociete']) and isset($_REQUEST['typeFormulaire[]'])){
	$idSociete = $_REQUEST['idSociete'];
	$typeFormulaire = $_REQUEST['typeFormulaire'];
}
*/

if($debug or $_POST['debug']){
	?>
	<html>
	<head>
	<script language="javascript" src="/tests/unitaires/affichageDiv.js"></script>
	</head>
	<body>
	<?php
	$__GLOB__->NoteDebug->Calque();
	$__GLOB__->NoteDebug->DirectActif(1);
	$__GLOB__->NoteDebug->Affiche=1;

}

//echo "<!-- \$_REQUEST = ".print_r($_REQUEST,true)." -->\n";
//echo "<!-- \$_POST = ".print_r($_POST,true)." -->\n";
//echo "<!-- \$idSociete = $idSociete -->\n";
//echo "<!-- \$typeFormulaire = ".print_r($typeFormulaire,true)." -->\n";

$args = array($idSociete,$typeFormulaireEntree,$typeFormulaire);
//$args = array($idSociete,'',$typeFormulaire);
     
$viewObject = $__GLOB__->createObject('AssoVEFormClient', 'CorrespondanceClientFormVE', $args);
$idProd = $viewObject->testSave();
echo $idProd;

if($debug or $_POST['debug']){
	$__GLOB__->NoteDebug->Affiche();
	?>
	</body>
	</html>
	<?php
}
?>
