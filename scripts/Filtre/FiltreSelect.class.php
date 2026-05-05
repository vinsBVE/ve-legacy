<?
/** classe FiltreSelect => filtre de type select simple */

if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok))
	$url_base_inc = $tok[1];
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);

require_once($url_base_inc."Filtres.class.php");

class FiltreSelect extends Filtres {
	
	var $nom_form;	//nom du formulaire appelant
	var $option;	//option permettant le recahrgement du formulaire sur le onchange
	
	function FiltreSelect($nom,$champ,$val,$nom_form,$option){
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
			$onchange="onchange=\"document.getElementById('".$this->nom_form."').submit();\" ";
		}
		//filtre: égal/différent
		$sortie_html = '
			<select class="SearchChamp" name="'.$this->columns.'_type" style="margin-right:5px">
				<option value="16" '.($this->default['comp']==16 ? 'selected="selected"' : '').'>=</option>
				<option value="17" '.($this->default["comp"]==17 ? 'selected="selected"' : '').'>!=</option>
			</select>';

		//filtre: valeurs possibles 
		$sortie_html .=  '
			<select class="searchChamp" name="'.$this->columns.'" '.$onchange.">\n";
		
		$echo = "";
		foreach ($this->default as $key => $val){
			if( $key !== "select" && $key !== "empty"){
				$sortie_html .=  "<option value=\"".$key."\" ";
				if(strcmp($key,$this->default["select"])==0){
					$sortie_html .=  " selected=\"selected\" ";
				}
				$sortie_html .=  ">".$val."</option>\n";
			}
		}
		$sortie_html .= "</select>\n";
		return $sortie_html;
	}
	
	function updateRequete(){
		global $NoteDebug;
		//récupère et prépare (ajout d'un point pour coller au nom de la table si besoin)
		$nomTable = $this->getTable();
		$nomTable = ($nomTable!='' ? $nomTable.'.' : ''); 

		$NoteDebug->Comment("\$this->default[\"select\"] = ".$this->default["select"]."\n");
		//si le select contenant les valeur est défini, non-vide et significatif
		if(	(		isset($this->default["select"]) 
				&& 	!empty($this->default["select"]) 
				&& 	$this->default["select"]!=$this->default["empty"]
			) 
			|| $this->default["select"]=="0"
		){
			//on établi l'opérateur utilisé pour la selection ( "=" ou "!=" )
			$champ=str_replace("§",".",$this->columns);
			if($this->default["comp"] == 16){
				$comparateur = ' = ';
				$complement  = '';
			}
			else{
				$comparateur = ' != ';
				$complement  = ' or '.$nomTable.$champ.' IS NULL';
			}
			//retourne la requete
			return " and (".$nomTable.$champ." ".$comparateur." '".$this->default["select"]."' ".$complement.")";
		}
		return "";
	}
}?>
