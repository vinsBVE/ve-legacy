<?php
/**
 *  classe FiltreText => filtre de type texte 
 */
if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok)){
	$url_base_inc = $tok[1];	
}
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);
require_once($url_base_inc."Filtres.class.php");
class FiltreText extends Filtres {
	/**
	 * Taille du champs pour l'affichage du input : width en pixels
	 */
	var $size;
	/**
	 * Constructeur d'un nouveau filtre de type text
	 * @param string $nom Le texte descriptif positionné à gauche du input
	 * @param string $champ Le nom du champ (ie : name=XXX)
	 * @param mixed $val La valeur du champ
	 * @param int $larg La largeur du champ en pixels
	 */
	function FiltreText($nom,$champ,$val,$larg=160){
		$this->type 	= "text";
		$this->name 	= $nom;
		$this->columns 	= $champ;
		$this->default 	= $val;
		$this->size		= $larg;
	}
	/**
	 * Fonction affichant un input de type texte
	 * Nécessite une ouverture préalable des balises <table><table>
	 * @param boolean $nom Est ce qu'on affiche le titre ($this->name) ou pas ?
	 * @return string La représentation HTML d'un champs type texte et de son descriptif (si remplit)
	 */
	function filtreAffiche($nom=true){
		$sortie_html =  "<tr class=\"searchTableTr\">";
		if(!empty($nom)){
			$sortie_html .=  "<td class=\"searchTableTd\" style=\"height:20px;\" >".$this->name."</td>";
		}
		$sortie_html .=  "<td class=\"searchTableTd\"><input class=\"searchChamp\" style=\"width:".$this->size."px\" type=\"text\" value=\"".$this->default."\" name=\"".$this->columns."\" /></td>";
		$sortie_html .=  "</tr>";
		return $sortie_html;
	}
}
?>
