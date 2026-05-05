<?

/** classe FiltreTextFork => filtre de type texte a valeur numerique => ajout des champs de comparaison */

if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok))
	$url_base_inc = $tok[1];
	
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);

require_once($url_base_inc."Filtres.class.php");

class FiltreTextFork extends Filtres {
	
	function FiltreTextFork($nom,$champ,$val)
	{
		$this->type 	= "text_fork";
		$this->name 	= $nom;
		$this->columns 	= $champ;
		$this->default 	= $val;
	}
	
	function filtreAffiche()
	{
		$sortie_html =  "<tr valign=\"top\" class=\"searchTableTr\">";
		$sortie_html .=  "<td class=\"searchTableTd\" height=\"20\" >".$this->name."</td>";
		$sortie_html .=  "<td class=\"searchTableTd\">";
		$sortie_html .=  "<SELECT class=\"SearchChamp\" name=\"".$this->columns."_type\">";
		$sortie_html .=  "<option value=\"11\" ";
		if($this->default["select"] == 11)
		{
			$sortie_html .=  "SELECTED";
		}
		$sortie_html .=  ">=</option>";
		$sortie_html .=  "<option value=\"15\" ";
		if($this->default["select"] == 15)
		{
			$sortie_html .=  "SELECTED";
		}
		$sortie_html .=  ">&gt;=</option>";
		$sortie_html .=  "<option value=\"13\" ";
		if($this->default["select"] == 13)
		{
			$sortie_html .=  "SELECTED";
		}
		$sortie_html .=  ">&gt;</option>";
		$sortie_html .=  "</select>";
		$sortie_html .=  "<input class=\"searchChamp\" type=\"text\" value=\"".$this->default["value"]."\" name=\"".$this->columns."\">";
		$sortie_html .=  "<br>";
		$sortie_html .=  "<SELECT class=\"SearchChamp\" name=\"".$this->columns."2_type\">";
		$sortie_html .=  "<option value=\"14\" ";
		if($this->default["select2"] == 14)
		{
			$sortie_html .=  "SELECTED";
		}
		$sortie_html .=  ">&lt;=</option>";
		$sortie_html .=  "<option value=\"12\" ";
		if($this->default["select2"] == 12)
		{
			$sortie_html .=  "SELECTED";
		}
		$sortie_html .=  ">&lt;</option>";
		$sortie_html .=  "</select>";
		$sortie_html .=  "<input class=\"searchChamp\" type=\"text\" value=\"".$this->default["value2"]."\" name=\"".$this->columns."2\">"; 
		$sortie_html .=  "</td>";
		$sortie_html .=  "</tr>";		
		
		return $sortie_html;
	}
}
?>