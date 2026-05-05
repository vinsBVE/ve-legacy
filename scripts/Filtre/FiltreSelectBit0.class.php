<?
/** classe FiltreText => filtre de type texte */

if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok))
	$url_base_inc = $tok[1];
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);

require_once($url_base_inc."Filtres.class.php");

class FiltreSelectBit0 extends FiltreSelect {
	
	function FiltreSelectBit0($nom,$champ,$val){
		$this->type 	= "selectBit0";
		$this->name 	= $nom;
		$this->columns 	= $champ;
		$this->default 	= $val;
	}
	
	function updateRequete(){
		return "";
	}
}?>