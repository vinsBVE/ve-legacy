<?php
include_once(Application::getPathBeginning(). '/restricted/FicheSocieteDroitStag.class.php');
/**
 * Classe FicheSocieteStagiaire
 *
 * classe décrivant la fiche société coté client. \n
 * Notes: <br>
 * 1
 * Toute méthode du type getHtmlXxx() doit être déclarée (à vide ou non) dans la classe mère et rajoutée dans la méthode
 * getHtml() de la classe mère.
 * La méthode getHtml() peut être redéfinie ici si on désire utiliser un ordre d'appel différent que celui défini
 * dans la classe mère
 *
 */
class FicheSocieteStagiaire extends FicheSocieteDroitStag{
	function FicheSocieteStagiaire($s, $w, $accueil=false){
		$this->droit = 'stag';
		$this->profil = 'STAG';
		parent::FicheSocieteDroitStag($s, $w, $accueil);
	}
}
?>
