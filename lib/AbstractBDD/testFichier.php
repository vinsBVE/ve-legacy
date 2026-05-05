<?php

	//Fonction test permettant de lire le contenu d'un fichier texte nommée: defaultServer.txt
	include("class/Fichier.class.php");
	include("parametres.php");

	$file = new Fichier();

	$tabFile = $file->lireFichier("","defaultServer.txt");

	//Afficher ligne par ligne le contenu de cette fichier
	for ($i = 0; $i < count($tabFile); $i++) {
		echo $tabFile[$i] . "<br />";
	}
?>
