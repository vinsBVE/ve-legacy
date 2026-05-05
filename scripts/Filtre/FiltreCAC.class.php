<?
/** classe FiltreCAC => filtre de type case a cocher */

if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok))
	$url_base_inc = $tok[1];
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);

require_once($url_base_inc."Filtres.class.php");

class FiltreCAC extends Filtres {
	
	var $TextePosition;
	var $Checked;
	
	function FiltreCAC($nom,$champ,$val,$position_texte="right",$checked=false){
		$this->type 	= "cac";
		$this->name 	= $nom;
		$this->columns 	= $champ;
		$this->default 	= $val;
		$this->TextePosition = $position_texte;
		$this->Checked = $checked;
		$this->active = $checked;
	}
	
	function filtreAfficheNom($nom=true){
		if($nom){
			$sortie_html =  $this->name;
		}
		return $sortie_html;
	}
	
	function filtreAffiche(){
		
		$checkbox = "<input class=\"searchChamp\" type=\"checkbox\" value=\"".$this->default."\" name=\"".$this->columns."\"";
		if($this->Checked)
			$checkbox .= " CHECKED ";
		
		$checkbox .= ">";
		return $checkbox;
	}
	
	function updateRequete(){
		return "";
	}
}
?>