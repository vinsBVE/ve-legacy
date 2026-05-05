<?
/*
script appellé en ajax de mise a jour de la table KWRef
*/
if($action=='maj'){
	if(preg_match('/^[0-9]+$/', $idKwRef)!==false){

		if(preg_match('/^RemarqueTrad(Fr|En|De|Es|It)$/', $champs)!==false){
			$req = "UPDATE KWRef SET ".$champs." = '".$valeur."' WHERE ID = ".$idKwRef.";";
			$res = mysql_load_balanced_query($req);
			echo ($res ? 1 : $req);
		}
		
	}
}

?>
