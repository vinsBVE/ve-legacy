<?php
/**
 *  classe FiltreSelect => filtre de type Select 
 */
if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok)){
	$url_base_inc = $tok[1];
}	
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);
require_once($url_base_inc."Filtres.class.php");
class FiltreSelect extends Filtres {
	/**
	 * Constructeur de la classe FiltreSelect
	 * @param string $nom Le titre associé à la combobox
	 * @param string $champ Le nom du champ select (ie name=xxx)
	 * @param string $val La valeur par defaut du select
	 */
	function FiltreSelect($nom,$champ,$val){
		$this->type 	= "select";
		$this->name 	= $nom;
		$this->columns 	= $champ;
		$this->default 	= $val;
	}
	/**
	 * Fonction affichant un input de type select
	 * Nécessite une ouverture préalable des balises <table><table>
	 * @param string $style Un style css a associé à la ligne (<tr>) contenant le select
	 * @param boolean $nom Est ce qu'on affiche le titre ($this->name) ou pas ?
	 * @return string La représentation HTML d'un champs type select et de son descriptif (si remplit)
	 */
	function filtreAffiche($style="",$nom=true){
		$sortie_html =  "<tr class=\"searchTableTr\" ".(($style!="")?("style=\"".$style."\""):("")).">\n";
		if($nom){
			$sortie_html .="<td class=\"searchTableTd\" style=\"height:20px;\" >".$this->name."</td>\n";
		}
		$sortie_html .=  "<td class=\"searchTableTd\">\n";
		$sortie_html .=  "<select class=\"searchChamp\" name=\"".$this->columns."\" id=\"".$this->columns."\">\n";
		foreach ($this->default as $key => $val){
			if($key != "select"){
				$sortie_html .=  "<option value=\"".$key."\" ";
				if($val == $this->default["select"]){
					$sortie_html .="selected=\"selected\"";
				}
				$sortie_html .=  ">".$val."</option>\n";
			}
		}
		$sortie_html .= "</select>\n";
		$sortie_html .=  "</td>\n";
		$sortie_html .=  "</tr>\n";	
		return $sortie_html;	
	}
}
?>
