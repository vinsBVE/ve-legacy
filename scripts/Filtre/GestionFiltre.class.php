<?php
error_reporting(E_ALL);
ini_set("max_execution_time","0");

/**
* @theme classe GestionFiltre : classe de définition des parametres du Gestionnaire de Filtres
*/

//url de base du répertoire
$url_base_inc="/home/dirind/www/".$SITE_NAME."/scripts/Filtre/";

include_once($url_base_inc."Filtres.class.php");
include_once($url_base_inc."FiltreText.class.php");
include_once($url_base_inc."FiltreSelect.class.php");
include_once($url_base_inc."FiltreSelectParam.class.php");
include_once($url_base_inc."FiltreSelectLike.class.php");
include_once($url_base_inc."FiltreSelectSql.class.php");
include_once($url_base_inc."FiltreSelectBit0.class.php");
include_once($url_base_inc."FiltreMultiSelect.class.php");
include_once($url_base_inc."FiltreTextNum.class.php");
include_once($url_base_inc."FiltreTextTxt.class.php");
include_once($url_base_inc."FiltreTextFork.class.php");

class GestionFiltre{

	var $nomGest; 			//nom du gestionnaire de filtre
	var $mysqlServer; 		//serveur SQL
	var $mysqlUser; 		// user pour le serveur SQL
	var $mysqlPwd; 			//password pour accès au serveur SQL
	var $mysqlBase; 		//nom de la base sur laquelle se fait la requete
	var $tabFiltres;		//tableau contenant la liste des filtres
	var $tabFiltresByName;  //tableau contenant la liste des filtre indéxés par nom
	var $query;				//requete de base pour recherche a partir
	var $request_data;		//recupération des donénes passées par formulaire (request)
	var $form_name;			//nom du formulaire appelant
	var $option;			//options, utilisé seulement avec option=refresh pour select

	/** Constructeur de la classe
	* @param : $nom : nom du gestionnaire
	*/
	function GestionFiltre($nom,$server_bd,$user_bd,$pwd_bd,$base,$query,$request,$form,$option){
		$this->nomGest = $nom;
		$this->mysqlServer = $server_bd;
		$this->mysqlUser = $user_bd;
		$this->mysqlPwd = $pwd_bd;
		$this->mysqlBase = $base;
		$this->query = $query;
		$this->request_data = $request;
		$this->form_name = $form;
		$this->option = $option;
		//session_start();
	}

	/** Ajoute un nouveau filtre
	* @param $nom = nom du filtre
	* @param $champ = nom du champ correspondant dans la base
	* @param $val = valeur par défaut
	* @param $type = type de filtre (text, text_fork, select, selectlike, selectbit0, selectsql, text_num, text_txt)
	*
	*/
	function addFiltre($nom,$champ,$val,$type){
		global $NoteDebug;
		$NoteDebug->Comment("addFiltre($nom,$champ,$val,$type)");
		switch ($type){
			case "text":
				if(isset($this->request_data[$champ]) && !empty($this->request_data[$champ])){
					$val=$this->request_data[$champ];
				}
				$newFiltre = new FiltreText($nom,$champ,$val);
				break;
			case "text_fork":
				if(isset($this->request_data[$champ."_type"]) && !empty($this->request_data[$champ."_type"])){
					$val["select"]=$this->request_data[$champ."_type"];
				}
				if(isset($this->request_data[$champ]) /*&& !empty($this->request_data[$champ])*/){
					$val["value"]=$this->request_data[$champ];
				}

				if(isset($this->request_data[$champ."2_type"]) && !empty($this->request_data[$champ."2_type"])){
					$val["select2"]=$this->request_data[$champ."2_type"];
				}
				if(isset($this->request_data[$champ."2"]) /*&& !empty($this->request_data[$champ."2"])*/){
					$val["value2"]=$this->request_data[$champ."2"];
				}
				$newFiltre = new FiltreTextFork("text_fork",$nom,$champ,$val);
				break;
			case "text_fork_date":
				if(isset($this->request_data[$champ."_type"]) && !empty($this->request_data[$champ."_type"])){
					$val["select"]=$this->request_data[$champ."_type"];
				}
				if(isset($this->request_data[$champ]) /*&& !empty($this->request_data[$champ])*/){
					$val["value"]=$this->request_data[$champ];
				}

				if(isset($this->request_data[$champ."2_type"]) && !empty($this->request_data[$champ."2_type"])){
					$val["select2"]=$this->request_data[$champ."2_type"];
				}
				if(isset($this->request_data[$champ."2"]) /*&& !empty($this->request_data[$champ."2"])*/){
					$val["value2"]=$this->request_data[$champ."2"];
				}
				$newFiltre = new FiltreTextFork("text_fork_date",$nom,$champ,$val);
				break;
			case "select":
				if(		isset($this->request_data[$champ."_type"])
					&& 	!empty($this->request_data[$champ."_type"])
				  ){
					$val["comp"]=$this->request_data[$champ."_type"];
				}
				if(		(	isset($this->request_data[$champ])
						&& 	!empty($this->request_data[$champ])
						&& $this->request_data[$champ]!=$val["empty"]
						)
					|| 	(	isset($this->request_data[$champ])
						&& 	$this->request_data[$champ]==="0"
						)
				  ){
					$val["select"]=$this->request_data[$champ];
				}
				$newFiltre = new FiltreSelect($nom,$champ,$val,$this->form_name,$this->option);
				break;
			case "select_param":
				if(isset($this->request_data[$champ]) && !empty($this->request_data[$champ]) && $this->request_data[$champ]!=$val["empty"]){
					$val["select"]=$this->request_data[$champ];
				}
				$newFiltre = new FiltreSelectParam($nom,$champ,$val,$this->form_name,$this->option);
				break;
			case "selectLike":
				$newFiltre = new FiltreSelectLike($nom,$champ,$val);
				break;
			case "selectBit0":
				$newFiltre = new FiltreSelectBit0($nom,$champ,$val);
				break;
			case "selectSql":
				$newFiltre = new FiltreSelectSql($nom,$champ,$val);
				break;
			case "text_num":
				$newFiltre = new FiltreTextNum($nom,$champ,$val);
				break;
			case "text_txt":
				if(isset($this->request_data[$champ."_type"]) && !empty($this->request_data[$champ."_type"])){
					$val["select"]=$this->request_data[$champ."_type"];
				}
				if(isset($this->request_data[$champ]) /*&& !empty($this->request_data[$champ])*/){
					$val["value"]=$this->request_data[$champ];
				}
				$newFiltre = new FiltreTextTxt($nom,$champ,$val);
				break;
			case "cac":
				$newFiltre = new FiltreCAC($nom,$champ,$val);
				break;
			default:
				$newFiltre = new Filtres($nom,$champ,$val);
				break;
		}

		$this->tabFiltres[] = &$newFiltre;
		$this->tabFiltresByName[$nom] = &$newFiltre;
	}

	/** Ajoute un nouveau filtre
	* @param $filtre = nouveau filtre
	*
	*/
	function addFullFiltre($filtre){
		$this->tabFiltres[] = $filtre;
	}

	/** supprime tous les filtres */
	function deleteFiltre(){
		$this->tabFiltres = array();
	}

	/**lance la methode d'affichage d'un filtre*/
	function afficheFiltre(){
		$nb_filtre = count($this->tabFiltres);
		for ($i=0;$i<count($this->tabFiltres);$i++){
			$this->tabFiltres[$i]->filtreAffiche();
		}
	}

	function getQueryOld(){
		$filtre_info="";
		$modif_query=str_replace("§§HAVING§§",$filtre_info,$this->query);
		return $modif_query;
	}

	function getQuery(){
		global $NoteDebug;
		$filtre_info="";
		foreach($this->tabFiltres as $filtre){
			$filtre_info.=$filtre->updateRequete($_REQUEST);
			//$NoteDebug->Comment("$filtre_info.=\$filtre->updateRequete($_REQUEST)");
			$NoteDebug->Comment("".$filtre->getName()." -> getTable() = ".$filtre->getTable());
		}
		$modif_query=str_replace("§§HAVING§§",$filtre_info,$this->query);
		return $modif_query;
	}
	function getColoredQuery(){
		global $NoteDebug;
		$filtre_info="";
		foreach($this->tabFiltres as $filtre){
			$filtre_info.=$filtre->updateRequete($_REQUEST);
			//$NoteDebug->Comment("$filtre_info.=\$filtre->updateRequete($_REQUEST)");
			$NoteDebug->Comment("".$filtre->getName()." -> getTable() = ".$filtre->getTable());
		}
		$modif_query=str_replace("§§HAVING§§",'<span class="filtresActifs">'.$filtre_info.'</span>',$this->query);
		return $modif_query;
	}

	function getFiltres(){
		return $this->tabFiltres;
	}

	function getFiltresActifs(){
		$filtresActifs = array();
		foreach($this->tabFiltres as $filtre){
			if($filtre->updateRequete($_REQUEST)!=''){
				$filtresActifs[] = $filtre;
			}
		}
		return $filtresActifs;
	}

	function getFiltreByName($name){
		$filtre="";
		if (array_key_exists($name, $this->tabFiltresByName)) {
			$filtre=$this->tabFiltresByName[$name];
		}
		return $filtre;
	}

	function setFiltreTable($nomFiltre, $nomTable){
		if (array_key_exists($nomFiltre, $this->tabFiltresByName)) {
			$this->tabFiltresByName[$nomFiltre]->setTable($nomTable);
		}
	}

}
?>
