<?php
/**
 * classe FiltreCAC => filtre de type case a cocher 
 */
if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok)){
	$url_base_inc = $tok[1];
}	
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);
require_once($url_base_inc."Filtres.class.php");
class FiltreCAC extends Filtres {
	/**
	 * La position du texte par rapport à la case à cocher
	 */
	var $TextePosition;
	/**
	 * Est ce que la case à cocher est cochée ou non ?
	 */
	var $Checked;
	/**
	 * Constructeur du filtre
	 * @param string $nom Le nom du filtre ( le texte associé à la case à cocher )
	 * @param datatype $champ je ne sais pas ce que c'est
	 * @param mixed $val La valeur de la case à cocher
	 * @param string $position_texte La position de $this->name ($nom) par rapport à la case (right, left, bottom, top))
	 * @param boolean $checked Est ce que la case est cochée ou non ?
	 */
	function FiltreCAC($nom,$champ,$val,$position_texte="right",$checked){
		$this->type 	= "cac";
		$this->name 	= $nom;
		$this->columns 	= $champ;
		$this->default 	= $val;
		$this->TextePosition = $position_texte;
		$this->Checked = $checked;
		$this->active = $checked;
	}
	/**
	 * Fonction affichant une case à cocher et son texte associé dans une ligne de tableau
	 * Nécessite donc une ouverture préalable des balises <table><table>
	 * @return string La représentation HTML d'une case à cocher et de son texte
	 */
	function filtreAffiche(){
		$sortie_html =  "<tr class=\"searchTableTr\">";
		$checkbox = "<input class=\"searchChamp\" type=\"checkbox\" value=\"".$this->default."\" name=\"".$this->columns."\"";
		if($this->Checked){
			$checkbox .= " checked=\"checked\" ";
		}		
		$checkbox .= "/>";
		switch ($this->TextePosition){
			case "left":{
				$sortie_html .="<td class=\"searchTableTd\" style=\"height:20px;\" >".$this->name."</td>";
				$sortie_html .="<td class=\"searchTableTd\">".$checkbox."</td>";
				break;
			}
			case "right":{
				$sortie_html .="<td class=\"searchTableTd\">".$checkbox."</td>";
				$sortie_html .="<td class=\"searchTableTd\" style=\"height:20px;\" >".$this->name."</td>";
				break;
			}
			case "top":{
				$sortie_html .="<td class=\"searchTableTd\" style=\"text-align:center\">".$this->name."<br/>".$checkbox."</td>";
				break;
			}
			case "bottom":{
				$sortie_html .="<td class=\"searchTableTd\" style=\"text-align:center\">".$checkbox."<br/>".$this->name."</td>";
				break;
			}
			default:
				break;
		}
		$sortie_html .=  "</tr>";
		return $sortie_html;
	}
}
?>
