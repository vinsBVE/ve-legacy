<?
/** classe FiltreText => filtre de type texte associé a un champ select */

if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok))
	$url_base_inc = $tok[1];
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);

require_once($url_base_inc."Filtres.class.php");

class FiltreTexteSelect extends Filtres {
	
	function FiltreTexteSelect($nom,$champ,$val){
		$this->type 	= "texteselect";
		$this->name 	= $nom;
		$this->columns 	= $champ;
		$this->default 	= $val;
	}
	
	function filtreAfficheNom($nom=true){
		if($nom){
			$sortie_html =  $this->name;
		}
		return $sortie_html;
	}
	
	function filtreAffiche($style=""){
		$sortie_html .=  "<input type=\"text\" value=\"".$this->default["texte"]."\" name=\"".$this->columns["texte"]."\">&nbsp;";
		$sortie_html .=  "<select class=\"searchChamp\" name=\"".$this->columns["select"]."\">\n";
		
		foreach ($this->default["liste"] as $key => $val){
			if($key != "select"){
				$sortie_html =  "<option value=\"".$key."\" ";
				if($val == $this->default["select"]){
					$sortie_html .=  "SELECTED";
				}
				$sortie_html .=  ">".$val."</option>\n";
			}
		}
		$sortie_html .= "</select>\n";
		return $sortie_html;	
	}
	
	function updateRequete(){
		return "";
	}
}
?>
