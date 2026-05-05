<?php

	/**
	  * Classe permettant de manipuler n'importe quel fichier texte
      *
	*/
class Fichier {

	//Les attributs utilisés pour manipuler le fichier
	var $nomFichier;
	var $cheminFichier;


	//constructeur
	function Fichier() {}

	//Les accesseurs
	function setNomFichier($nomfichier) {
		$this->nomFichier = $nomFichier;
	}

	function setCheminFichier($cheminfichier) {
		$this->cheminFichier = $cheminfichier;
	}

	function getNomFichier() {
		return $this->nomFichier;
	}

	function getCheminFichier() {
		return $this->cheminFichier;
	}

	/**
		Fonction pour lire le contenu d'un fichier texte
	*/
	function lireFichier($nomFichier, $cheminFichier) {

		//recuperer les nom total du fichier
		$fichier = $cheminFichier.$nomFichier;
		
		//declaration d'un tableua qui retourne les contenus de fichier
		$tabFichier = array();

		//compteur des lignes
		$i = 0;

		//Test si cette fichier peut être lire
		if (is_readable($fichier)) {
			if (!$handle = fopen($fichier, "r")) {
					echo "Impossible d'ouvrir le fichier " .$fichier . "<br />";
					exit;
			}

			//Lecture des contenus de fichier
			while (!feof ($handle)) {
				$buffer = fgets($handle, 4096);
				$tabFichier[$i++] = $buffer;
			}

			//Fermer ce fichier
			fclose ($handle);
		}
		else echo "<font color='red'>Le fichier " .$fichier . " n'est pas accessible en lecture!</font>";

		//retourne le tableau des lignes des fichiers
		return $tabFichier;
	}

	/**
	 * Fonction pour ecrire dans un fichier texte
	*/
	function ecrireFichier($nomFichier, $cheminFichier, $message) {

		//recuperer les nom total du fichier
		$fichier = $cheminFichier.$nomFichier;

		if (!$handle = fopen($fichier, "w")) {
		    echo "Impossible d'ouvrir le fichier " .$fichier . "<br />";
			exit;
		}

		// Ecrivons quelque chose dans notre fichier.
		if (fwrite($handle, $message."\n") === FALSE) {
		    echo "Impossible d'écrire dans le fichier ($fichier)";
			exit;
		}
				
		//on ferme le fichier
		fclose($handle);
	}
}
?>
