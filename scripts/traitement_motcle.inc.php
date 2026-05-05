<?php

include_once Application::getPathBeginning() . '/scripts/Translator.php';
include_once Application::getPathBeginning() . '/scripts/utils.fun.php';
include_once Application::getPathBeginning() . '/restricted/lib/LibString.class.php';

if (! function_exists('traitement_motcle')) {

	function traitement_motcle_ne($MotCle,$l){
		switch ($l) {
			case "Fr":
				$TabException = array(" bateau "," bateaux ", " bateaux moteur ", " bateau moteur ", " bateaux a moteur ", " bateau a moteur ", " bateaux hors-bord ", " bateau hors-bord ", " bateaux in-board ", " bateau in-board ", " bateaux a voile ", " bateau a voile ", " bateaux hors bord ", " bateau hors bord ", " bateaux in board ", " bateau in board ", " bateaux voile ", " bateau voile ", " bateaux ponton ", " bateau ponton ");
				break;
			case "En":
				$TabException = array(" boat "," boats "," motor-boats ", " motor-boat ", " out-board boats ", " out-board boat ", " in-board boats ", " in-board boat ", " sail-boats ", " sail-boat "," motor boats ", " motor boat ", " out board boats ", " out board boat ", " in board boats ", " in board boat ", " sail boats ", " sail boat ", " pontoon boats ", " pontoon boat ", " ski-boats ", " ski-boat ", " ski boats ", " ski boat ");
				break;
			case "De":
				$TabException = array(" boot "," boote "," Ponton Boote ", " Ponton Boot "," Ponton-Boote ", " Ponton-Boot "," Ponton§Boote ", " Ponton§Boot ");
				break;
			case "Es":
				$TabException = array(" barcos "," barco "," barcos motor ", " barco motor "," barcos a motor ", " barco a motor ", " barcos fueraborda ", " barco fueraborda ", " barcos intraborda ", " barco intraborda ", " barcos ponton ", " barco ponton ");
				break;
			case "It":
				$TabException = array(" barche "," barca "," barche motore ", " barca motore "," barche a motore ", " barca a motore ", " barche fuoribordo ", " barca fuoribordo ", " barche in board ", " barca in board ", " barche vela ", " barca vela ", " barche in-board ", " barca in-board ", " barche a vela ", " barca a vela ", " imbarcazioni pontone ", " imbarcazione pontone ");
				break;
			default: $TabException = array(); break;
		}
		return $TabException;
	}

	function traitement_url($url,$l=''){
	    $url = stripslashes($url);
	    $url = traitement_motcle($url,$l,true,false,false,false,array('-', ''));
		$url = str_replace(" ","-",$url);
		$url = preg_replace("/\-+/","-",$url);
		$pos = mb_strrpos($url, '-', 0, PROJECT_CHARSET);
		if ($pos === (mb_strlen($url, PROJECT_CHARSET)-1)) {
		  $url = mb_substr($url, 0, mb_strlen($url, PROJECT_CHARSET)-1, PROJECT_CHARSET);
		}
		return $url;
    }

    /**
     * Fonction de traitement des mots clé pour leur nettoyage.
     *
     * Exemple de traitement pour récupérer un KWRef nettoyé:
     * traitement_motcle($mot, $langue, true, true, false)
     *
     * Note technique OCL 27.02.2008 : les paramètres $motSpeciaux, $motCreux et $preposition sont liés.
     * Ils ont été renommé pour refleter le comportement exact de cette fonction. En fait, 2 paramètres
     * seraient suffisant mais cela demanderait de modifier trop d'appels dans l'application. A retenir:
     *  - le traitement des mots creux et préposition ne se fait que si le paramètre $motSpeciaux et VRAI
     *  - si les deux paramètres $motCreux et $preposition sont FAUX, cela revient à $motSpeciaux à FAUX
     *
     * @param string $MotCle Mot clé à traiter
     * @param string $l Langue
     * @param boolean $accent Traitement des accents ?
     * @param boolean $motsSpeciaux Traitement des mots spéciaux (mot creux et prépositions) ?
     * @param boolean $motsCreux Traitement des mots creux ?
     * @param boolean $preposition Traitement des prépositions ?
     * @param array $replacementChars Les chaines de caractères devant remplacer respectivement le - et le §
     *                                (ou un string unique servant pour les deux).
     *                                Par défaut on remplace le tiret par un espace et le § par rien
     * @param boolean $specialChar Traitement des carateres spéciaux (/ * - +) ?
     * @return string Mot clé traité
     */

    function traitement_motcle($MotCle, $l, $accent=true, $motSpeciaux=true, $motsCreux=true, $preposition=true, $replacementChars=array('', ''), $specialChar=true, $lowerCase=true) {
		$MotCle = html_entity_decode($MotCle, ENT_COMPAT, PROJECT_CHARSET);
        // Remplacement des accents si c'est demandé.
		if ($accent) {
			$isDeutch = ($l == 'De');
			$MotCle = LibString::removeAccents($MotCle, $isDeutch, false);
		}

		// Remplacement de quelques caractères qu'on ne veut pas
		$MotCle = str_replace(array("ß","&#39;",".", "&#147;", "&#148;", "&#146;"),array("ss", "'", "", "\"", "\"", "'"),$MotCle);

		// On construit la regexp de recherche des caractères qu'on va remplacer par un espace.
		// On construit de façon négative, i.e. on liste les caractères à NE PAS remplacer.
		// De base, on garde tous les caractères alpha classiques.
		// On garde aussi le tiret et le signe paragraphe qui sont traités ci-dessous.
		$noReplacementRegexp = 'a-z0-9\-§';
		// si on n'a pas demandé le remplacement des caractères accentués, on les rajoute
		// à l'expression
		if (!$accent) {
			$noReplacementRegexp .= '¥µàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ';
		}
		// si on n'a pas demandé le remplacement des caractères spéciaux
		// on les rajoute à l'expression (slash, parenthèses et apostrophe)
		if (!$specialChar) {
			$noReplacementRegexp .= '\/\(\)' . "'";
		}
		// On finalise la regexp pour pourvoir l'utiliser: on met la classe de chars
		// entre crochet, on rajoute le signe NOT (^).
		$noReplacementRegexp = '/[^' . $noReplacementRegexp . ']/i';
		// Et on fait tourner le bouzin !!!
		$MotCle = preg_replace($noReplacementRegexp, ' ', $MotCle);


		// On remplace le - et le § par les caractères données en paramètres
		// Par défaut - => ' ' et § => ''
        $MotCle = str_replace(array('-', '§'), $replacementChars, $MotCle);
        $MotCle = trim($MotCle);
        if($lowerCase){
        	$MotCle = mb_strtolower($MotCle, PROJECT_CHARSET);
        }
        $MotCle = " " .$MotCle. " ";

		// Est-ce qu'on a demandé le traitement des mots spéciaux ?
		if ($motSpeciaux) {
			// Suppression spécifique par langue des prépositions (le, du, pour...)
			if($preposition){
				$MotCle = remove_short_words($MotCle , $l);
			}
		}
		$MotCle = str_replace("  "," ",$MotCle);
		$MotCle = trim(str_replace("  "," ",$MotCle));
		return $MotCle;
	}

}

?>
