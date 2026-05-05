<?

/** Classe de description des filtres Text_txt **/
if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok))
	$url_base_inc = $tok[1];
	
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);

require_once($url_base_inc."Filtres.class.php");

class FiltreTextTxt extends Filtres {
	
	function FiltreTextTxt($nom,$champ,$val){
		$this->type 	= "text_txt";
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
		$sortie_html =  "<SELECT name=\"".$this->columns."_type\">";
		$sortie_html .=  "<option value=\"1\" ";
		if($this->default["select"] == 1){
			$sortie_html .=  "SELECTED";
		}
		$sortie_html .=  ">vaut exactement</option>";
		$sortie_html .=  "<option value=\"2\" ";
		if($this->default["select"] == 2){
			$sortie_html .=  "SELECTED";
		}
		$sortie_html .=  ">contient</option>";
		$sortie_html .=  "<option value=\"3\"";
		if($this->default["select"] == 3){
			$sortie_html .=  "SELECTED";
		}
		$sortie_html .=  ">commence par</option>";
		$sortie_html .=  "<option value=\"4\"";
		if($this->default["select"] == 4){
			$sortie_html .=  "SELECTED";
		}
		$sortie_html .=  ">termine par</option>";
		$sortie_html .=  "</select>";
		$sortie_html .=  "<br>";
		$sortie_html .=  "<input class=\"searchChamp\" type=\"text\" value=\"".$this->default["value"]."\" name=\"".$this->columns."\">";
		
		return $sortie_html;	
	}
	
	function updateRequete(){
		$nomTable = $this->getTable();
		$add_query="";
		if(isset($this->default["value"]) && (!empty($this->default["value"]) || $this->default["value"]=='0')){
			$champ=str_replace("§",".",$this->columns);
			$val=$this->default["value"];
			if($this->default["select"] == 1){
				if($nomTable){
					$add_query.= " and ".$nomTable.".".$champ." = '".$val."'";
				}
				else{
					$add_query.= " and ".$champ." = '".$val."'";
				}
			}
			elseif($this->default["select"] == 2){
				if($nomTable){
					$add_query.= " and ".$nomTable.".".$champ." LIKE '%".$val."%'";
				}
				else{
					$add_query.= " and ".$champ." LIKE '%".$val."%'";
				}
			}
			elseif($this->default["select"] == 3){
				if($nomTable){
					$add_query.= " and ".$nomTable.".".$champ." LIKE '".$val."%'";
				}
				else{
					$add_query.= " and ".$champ." LIKE '".$val."%'";
				}				
			}
			elseif($this->default["select"] == 4){
				if($nomTable){
					$add_query.= " and ".$nomTable.".".$champ." LIKE '%".$val."'";
				}
				else{
					$add_query.= " and ".$champ." LIKE '%".$val."'";
				}				
			}
			return $add_query;	
		}
		return "";
	}
}
?>
