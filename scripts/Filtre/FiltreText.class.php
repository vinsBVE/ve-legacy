<?
/** classe FiltreText => filtre de type texte */
if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok))
	$url_base_inc = $tok[1];
	
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);

require_once($url_base_inc."Filtres.class.php");

class FiltreText extends Filtres {
	
	function FiltreText($nom,$champ,$val)
	{
		$this->type 	= "text";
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
	
	function filtreAffiche($size=30)
	{
		$sortie_html =  "<input class=\"searchChamp\" type=\"text\" value=\"".$this->default."\" name=\"".$this->columns."\" size=\"".$size."\"/>";
		return $sortie_html;
	}
	
	function updateRequete(){
		$nomTable = $this->getTable();
		if(isset($this->default) && !empty($this->default)){
			$champ=str_replace("§",".",$this->columns);
			if($nomTable){
				return " and ".$nomTable.".".$champ."='".$this->default."'";
			}
			else{
				return " and ".$champ."='".$this->default."'";
			}
		}
		return "";
	}
}?>
