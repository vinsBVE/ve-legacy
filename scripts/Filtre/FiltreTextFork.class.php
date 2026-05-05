<?php
/** classe FiltreTextFork => filtre de type texte a valeur numerique => ajout des champs de comparaison */

if(preg_match("/(.*[\/\\\])Filtre(.*)\.class\.php$/",__FILE__,$tok))
	$url_base_inc = $tok[1];
$url_base_inc = preg_replace("/\\\/","/",$url_base_inc);

require_once($url_base_inc."Filtres.class.php");

class FiltreTextFork extends Filtres {

	function FiltreTextFork($type,$nom,$champ,$val){
		$this->type 	= $type;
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

	function filtreAffiche($colone=false){
		//premier SELECT
		$sortie_html =  '
			<select class="SearchChamp" name="'.$this->columns.'_type">
				<option value="11" '.($this->default['select']==11 ? 'selected="selected"' : '').'>=</option>
				<option value="15" '.($this->default["select"]==15 ? 'selected="selected"' : '').'>&gt;=</option>
				<option value="13" '.($this->default["select"]==13 ? 'selected="selected"' : '').'>&gt;</option>
				<option value="16" '.($this->default["select"]==16 ? 'selected="selected"' : '').'>IS NULL</option>
				<option value="17" '.($this->default["select"]==17 ? 'selected="selected"' : '').'>IS NOT NULL</option>';
		$optionSupp = '';
		if($this->type=="text_fork_date"){
			$optionSupp = '<option value="18" '.($this->default["select"]==18 ? 'selected="selected"' : '').'>IS A REAL DATE</option>';
		}
		$sortie_html .=  $optionSupp.'
			</select>';
		if($colone){
			$sortie_html .=  '<br>';
		}
		//premier INPUT
        $sortie_html .=  '
            <input  type="text"
                    id="'.$this->columns.'"
                    name="'.$this->columns.'"
                    class="searchChamp"
                    value="'.$this->default["value"].'"
                    size="10" />
            <br />';

		//deuxième SELECT
		$sortie_html .=  '
			<select class="SearchChamp" name="'.$this->columns.'2_type">
				<option value="14" '.($this->default['select2']==14 ? 'SELECTED' : '').'>&lt;=</option>
				<option value="12" '.($this->default['select2']==12 ? 'SELECTED' : '').'>&lt;</option>
			</select>';
		if($colone){
			$sortie_html .=  '<br>';
		}
		//deuxième INPUT
		$sortie_html .=  '
            <input  type="text"
                    id="'.$this->columns.'2"
                    name="'.$this->columns.'2"
                    class="searchChamp"
                    value="'.$this->default["value2"].'"
                    size="10" />';
		return $sortie_html;
	}

	function updateRequete(){

		global $NoteDebug;
		$nomTable = $this->getTable();

        if( isset($this->default["value"]) ){
            $NoteDebug->Comment("if(isset(".$this->default["value"].") && (!empty(".$this->default["value"].") || ".$this->default["value"]."==='0'))");
        }
		$NoteDebug->Comment("\$this->getTable() = ".$this->getTable());
		$NoteDebug->Comment("\$this->table = ".$this->table);
		$NoteDebug->Comment("\$nomTable = ".$nomTable);

		$add_query="";

		if( (isset($this->default["select"]) &&	(
                $this->default["select"] == 16
                || 	$this->default["select"] == 17
                || 	$this->default["select"] == 18)
            )
			|| 	(		isset($this->default["value"])
					&& (		!empty($this->default["value"])
							|| 	$this->default["value"]=='0'
						)
				)
		){
			$champ=str_replace("§",".",$this->columns);
			if($this->default["select"] == 11){$comparateur="=";}
			elseif($this->default["select"] == 15){$comparateur=">=";}
			elseif($this->default["select"] == 13){$comparateur=">";}
			elseif($this->default["select"] == 16){$comparateur="IS";}
			elseif($this->default["select"] == 17){$comparateur="IS NOT";}
			elseif($this->default["select"] == 18){$comparateur="IS A REAL DATE";}
			if($this->type=="text_fork_date"){
				$val=$this->transform_date($this->default["value"]);
			}
			else{
				$val=$this->default["value"];
			}

			$champsAComparer = ($nomTable ? $nomTable.'.' : '').$champ;

			//Cas nominal : =,  >= et >
			if (mb_strpos($comparateur, "IS", 0, PROJECT_CHARSET)===false){
				//on met des guillement à la valeur utilisée
				$val="'".$val."'";
				$add_query.= " and ".$champsAComparer." ".$comparateur." ".$val;
			}
			//s'il sagit du cas particulier de la date: on veut une date non NULL et différente de "0000-00-00 00:00:00"
			elseif($comparateur=='IS A REAL DATE'){
				$comparateur = '';
				$add_query.= " and (	".$champsAComparer." IS NOT NULL
									AND ".$champsAComparer." != '0000-00-00 00:00:00'
									)";
			}
			//s'il y a IS dans le comparateur, et que ce dernier n'est pas "IS A REAL DATE"
			else{
				//on complete par NULL
				$add_query.= " and ".$champsAComparer." ".$comparateur." NULL";

			}
		}
		if(isset($this->default["value2"]) && !empty($this->default["value2"]) && ($this->default["select"] != 11 || empty($this->default["value"]))){
			$champ=str_replace("§",".",$this->columns);
			$champsAComparer = ($nomTable ? $nomTable.'.' : '').$champ;
			if(		$this->type=="text_fork_date"
				&&	$this->sqlModifierForFieldName!=''){
				$champsAComparer = str_replace('§§nomDuChamps§§', $champsAComparer,  $this->sqlModifierForFieldName);
			}
			if($this->default["select2"] == 14){$comparateur="<=";}
			elseif($this->default["select2"] == 12){$comparateur="<";}
			if($this->type=="text_fork_date"){
				$val2=$this->transform_date($this->default["value2"]);
			}
			else{$val2=$this->default["value2"];}
			$add_query.= " and ".$champsAComparer.$comparateur."'".$val2."'";
        }
		return $add_query;
	}

	function transform_date($date){
		$tab_date=explode(" ",$date);
		if(is_string (strstr($tab_date[0],"-"))){
			$tab_jour=explode("-",$tab_date[0]);
			return $tab_jour[2]."-".$tab_jour[1]."-".$tab_jour[0];
		}
		if(is_string (strstr($tab_date[0],"/"))){
			$tab_jour=explode("/",$tab_date[0]);
			return $tab_jour[2]."-".$tab_jour[1]."-".$tab_jour[0];
		}
		else return "";
	}
}
?>
