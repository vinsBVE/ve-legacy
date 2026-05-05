<?

/** classe FiltreTextNum => filtre de type texte a valeur numerique => ajout des champs de comparaison */

if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok))
	$url_base_inc = $tok[1];
	
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);

require_once($url_base_inc."Filtres.class.php");

class FiltreTextNum extends Filtres {
	
	function FiltreTextNum($nom,$champ,$val)
	{
		$this->type 	= "text_num";
		$this->name 	= $nom;
		$this->columns 	= $champ;
		$this->default 	= $val;
	}
	
	function filtreAfficheNom($nom=true){
		if($nom){
			$sortie_html .=  $this->name;
		}
		return $sortie_html;
	}
	
	function filtreAffiche()
	{
		$sortie_html =  "<SELECT name=\"".$this->columns."_type\">";
		$sortie_html .=  "<option value=\"11\">=</option>";
		$sortie_html .=  "<option value=\"12\">&lt;</option>";
		$sortie_html .=  "<option value=\"13\">&gt;</option>";
		$sortie_html .=  "<option value=\"14\">&lt;=</option>";
		$sortie_html .=  "<option value=\"15\">&gt;=</option>";
		$sortie_html .=  "</select>";
		$sortie_html .=  "<br>";
		$sortie_html .=  "<input class=\"searchChamp\" type=\"text\" value=\"".$this->default."\" name=\"".$this->columns."\">";
		
		return $sortie_html;	
	}
	
	function updateRequete(){
		return "";
	}
}
?>