<?php
/**
 * @theme : récupération des images de taille 0
 * script de récupération des images... 
 * Plusieurs images de taille 0 (probleme d'espace disque ou autre lors de leur traitement)
 * si images utilisée en ligne on regrade si on a la version Modification
 * si version Modification on regarde la version en ligne 
 * si on n'a rien ben c'est perdu
 * 
 * @param $type = type d'images a tester (logo, photo, presse)
 * 
 */
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");
ini_set("max_execution_time","0");

switch ($type){
	case "photo" :
		$entete = "";
		break;
	case "logo":
		$entete = "L";
		break;
	case "press":
		$entete = "P";
		break;
	default:
		break;
}


$base_dir = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/";

//On récupère la liste des images de taille 0 via un find (pour eviter de traiter toute la liste)
if(PHPExec::isValidAbsolutePath($base_dir)){ //Save to PHPExec
	PHPExec::run("find ".$base_dir.$type."* -size 0c",$resultat); //Execute command
}
else{
	PHPExec::notifyValidationError(); //Send an e-mail with errors
}
foreach ($resultat as $fichier){
	//on remplace /home/dirind/www/SITE_NAME/images_SITE_ID par rien... pour n'avoir que le nom du fichier
	//$nom_fichier = str_replace($base_dir,"",$fichier);
	
	//on regarde l'extension (Modification ou rien)
	if(preg_match("/".$type."-([a-z]+)\/".$entete."([0-9]+)(Modification)*\.([a-z]+)/",$fichier,$tok)){
		$id_image = $tok[2];
		$taille = $tok[1];
		$nb_elem = count($tok);
		$extension = $tok[$nb_elem-1];
		
		if ($tok[3]){
			$version = "Modification";
		}
		else 
			$version = "Ligne";
			
		
		echo "fichier : ".$nom_fichier."  (".$version.") de taille 0 => ";
		switch ($version){
			case "Ligne":
				$remplacant = false;
				if(file_exists($base_dir.$type."-".$taille."/".$entete.$id_image."Modification.".$extension)){
					
					//on regarde la taille de la version Modif
					$poids = filesize($base_dir.$type."-".$taille."/".$entete.$id_image."Modification.".$extension);
					
					if($poids != "0"){
						$remplacant = true;
						//Save into PHPExec, then run command.  Send mail for errors.
						if(PHPExec::isValidAbsolutePath($base_dir)){
							PHPExec::run("cp -p ".$base_dir.$type."-".$taille."/".$entete.$id_image."Modification.".$extension." ".$fichier);
						}
						else{
							PHPExec::notifyValidationError();
						}
					}
					else {
						$remplacant = false;
					}
				}
				
				if (!$remplacant) {
					echo "<br><FONT color='red'><b>	rien n'existe pour ".$fichier." !! </b></font><br>";
					$nb_pasremplace++;
				}
				else {
					echo "<br><FONT color='green'><b>	on a un remplacant pour ".$fichier." !! </b></font><br>";
					$nb_remplace++;
				}
				break;
			case "Modification":
				$remplacant = false;
				if(file_exists($base_dir.$type."-".$taille."/".$entete.$id_image.".".$extension)){
					
					//on regarde la taille de la version En ligne
					$poids = filesize($base_dir.$type."-".$taille."/".$entete.$id_image.".".$extension);
					
					if($poids != "0"){
						$remplacant = true;
						//Save into PHPExec, then run command.  Send mail for errors.
						if(PHPExec::isValidAbsolutePath($base_dir)){
							PHPExec::run("cp -p ".$base_dir.$type."-".$taille."/".$entete.$id_image.".".$extension." ".$fichier);
						}
						else{
							PHPExec::notifyValidationError();
						}
					}
					else {
						$remplacant = false;
					}
				}
				
				
				if (!$remplacant) {
					echo "<br><FONT color='red'><b>	rien n'existe pour ".$fichier." !! </b></font><br>";
					$nb_pasremplace++;
				}
				else {
					echo "<br><FONT color='green'><b>	on a un remplacant pour ".$fichier." !! </b></font><br>";
					$nb_remplace++;
				}
				break;
				
			default:
				break;
		}
		
		echo "<br>";
		flush();
	}
}
echo "<br><br><font color='green'><b> ".$nb_remplace."</b> OK</font> / <font color='red'><b>".$nb_pasremplace." </b>FAILED </font> => ".round(($nb_remplace/($nb_remplace + $nb_pasremplace)*100),2)." %  de réussite !!";
?>
