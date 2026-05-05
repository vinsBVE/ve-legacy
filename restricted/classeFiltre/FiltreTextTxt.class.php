<?

/** Classe de description des filtres Text_txt **/
if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok))
	$url_base_inc = $tok[1];
	
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);

require_once($url_base_inc."Filtres.class.php");

class FiltreTextTxt extends Filtres {
	
	function FiltreTextTxt($nom,$champ,$val)
	{
		$this->type 	= "text_txt";
		$this->name 	= $nom;
		$this->columns 	= $champ;
		$this->default 	= $val;
	}
	
	function filtreAffiche()
	{
		$sortie_html =  "<tr valign=\"top\" class=\"searchTableTr\">";
		$sortie_html .=  "<td class=\"searchTableTd\" height=\"20\" >".$this->name."</td>";
		$sortie_html .=  "<td class=\"searchTableTd\">";
		$sortie_html .=  "<SELECT name=\"".$this->columns."_type\">";
		$sortie_html .=  "<option value=\"1\">vaut exactement</option>";
		$sortie_html .=  "<option value=\"2\">contient</option>";
		$sortie_html .=  "<option value=\"3\">commence par</option>";
		$sortie_html .=  "<option value=\"4\">termine par</option>";
		$sortie_html .=  "</select>";
		$sortie_html .=  "<br>";
		$sortie_html .=  "<input class=\"searchChamp\" type=\"text\" value=\"".$this->default."\" name=\"".$this->columns."\">";
		$sortie_html .=  "</td>";
		$sortie_html .=  "</tr>";	
		
		return $sortie_html;	
	}
}
?>