<?
/** classe FiltreText => filtre de type texte */

if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok))
	$url_base_inc = $tok[1];	
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);

require_once($url_base_inc."Filtres.class.php");

class FiltreSelectLike extends FiltreSelect {
	
	function FiltreSelectLike($nom,$champ,$val){
		$this->type 	= "selectLike";
		$this->name 	= $nom;
		$this->columns 	= $champ;
		$this->default 	= $val;
	}
	
	function updateRequete(){
		return "";
	}
}?>