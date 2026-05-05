<?

/** classe FiltreText => filtre de type texte */

if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok))
	$url_base_inc = $tok[1];
	
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);

require_once($url_base_inc."Filtres.class.php");

class FiltreMultiSelect extends Filtres {
	
	function FiltreMultiSelect($nom,$champ,$val)
	{
		$this->type 	= "multiselect";
		$this->name 	= $nom;
		$this->columns 	= $champ;
		$this->default 	= $val;
	}
	
	function filtreAffiche()
	{
		$sortie_html =  "<tr valign=\"top\" class=\"searchTableTr\">";
		$sortie_html .=  "<td class=\"searchTableTd\" height=\"20\" >".$this->name."</td>";
		$sortie_html .=  "<td class=\"searchTableTd\">";
		$sortie_html .=  "<input type=\"hidden\" name=\"".$this->columns."_multi\">";
		$sortie_html .=  "<select name=\"".$this->columns."\" multiple size='4' onblur=fillMulti(this,document.forms[\"formulaire\"].elements[\"".$this->columns."_multi\"])>";
		
		foreach ($this->default as $key => $val)
		{
			if($key != "select")
			{
				$sortie_html .=  "<option name=\"".$key."\" value=\"".$val."\" ";
				if($val == $this->default["select"])
				{
					$sortie_html .=  "SELECTED";
				}
				$sortie_html .=  ">".$val."</option>";
			}
		}
		$sortie_html .=  "</td>";
		$sortie_html .=  "</tr>";	
		
		return $sortie_html;	
	}
}
?>