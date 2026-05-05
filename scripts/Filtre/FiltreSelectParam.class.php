<?

/** classe FiltreSelectPrix => filtre de type select mais avec construction différente de la requete */

if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok))
	$url_base_inc = $tok[1];
	
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);

require_once($url_base_inc."Filtres.class.php");

class FiltreSelectParam extends Filtres {
	
	var $nom_form;	//nom du formulaire appelant
	var $option;	//option permettant le recahrgement du formulaire sur le onchange
		
	function FiltreSelectParam($nom,$champ,$val,$nom_form,$option){
		$this->type 	= "select";
		$this->name 	= $nom;
		$this->columns 	= $champ;
		$this->default 	= $val;
		$this->nom_form = $nom_form;
		$this->option 	= $option;
	}
	
	function filtreAfficheNom($nom=true){
		if($nom){
			$sortie_html =  $this->name;
		}
		return $sortie_html;
	}
	
	function filtreAffiche($style="",$nom=true){
		$onchange="";
		if($this->option=="refresh"){
			$onchange="onchange=\"document.getElementById('".$this->nom_form."').submit();\"";
		}
		$sortie_html =  "<select class=\"searchChamp\" name=\"".$this->columns."\" ".$onchange.">\n";
		
		foreach ($this->default as $key => $val){
			if($key != "select" && $key != "empty" && $key != "paramok" && $key != "paramnok"){
				$sortie_html .=  '<option value="'.$key.'" ';
				if($key == $this->default["select"]){
					$sortie_html .=  'selected="selected"';
				}
				$sortie_html .=  ">".$val."</option>\n";
			}
		}
		$sortie_html .= "</select>\n";
		
		return $sortie_html;	
	}
	
	function updateRequete(){
		
		$nomTable = $this->getTable();
		if(isset($this->default["select"]) && !empty($this->default["select"]) && $this->default["select"]!=$this->default["empty"]){
			$champ=str_replace("§",".",$this->columns);
			if($this->default["select"]=="oui"){
				if($nomTable){
					return " and ".$nomTable.".".$champ.$this->default["paramok"];
				}
				else{
					return " and ".$champ.$this->default["paramok"];
				}
			}
			else{
				if($nomTable){
					return " and ".$nomTable.".".$champ.$this->default["paramnok"];
				}
				else{
					return " and ".$champ.$this->default["paramnok"];
				}
			}
		}
		return "";
	}
}
?>
