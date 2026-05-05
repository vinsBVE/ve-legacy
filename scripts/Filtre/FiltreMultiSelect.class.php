<?
/** classe FiltreMultiSelect => filtre de type selecteur multiple */

if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok))
	$url_base_inc = $tok[1];
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);

require_once($url_base_inc."Filtres.class.php");

class FiltreMultiSelect extends Filtres {
	
	function FiltreMultiSelect($nom,$champ,$val){
		$this->type 	= "multiselect";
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
	
	function filtreAffiche(){
		$sortie_html =  "<input type=\"hidden\" name=\"".$this->columns."_multi\">";
		$sortie_html .=  "<select name=\"".$this->columns."\" multiple size='4' onblur=fillMulti(this,document.forms[\"formulaire\"].elements[\"".$this->columns."_multi\"])>";
		
		foreach ($this->default as $key => $val){
			if($key != "select"){
				$sortie_html .=  "<option name=\"".$key."\" value=\"".$val."\" ";
				if($val == $this->default["select"]){
					$sortie_html .=  "SELECTED";
				}
				$sortie_html .=  ">".$val."</option>";
			}
		}
		return $sortie_html;	
	}
	
	function updateRequete(){
		return "";
	}
}
?>