<?php
require_once(__DIR__ . "/traitement_global/Application.class.php");
require_once(Application::getPathBeginning()."/scripts/make_url.fun.php");
require_once(Application::getPathBeginning()."/scripts/AbstractClass.class.php");

/**
 * @theme : classe AbstractVisuel
 * classe mere des différents visuels d'affichage des éléments
 *
 * construit a partir des données d'une instance de la classe AbstractElement (ou plutot une de ses filles)
 *
 */
class AbstractVisuel extends  AbstractClass {

    /**
     * Référence à l'objet global
     * @var GlobalVar
     */
	var $objGlobal;
	/**
	 * Type des fichiers de cache
	 * @var string
	 */
	var $_typeFile=".html";
	/**
	 * Retour HTML du visuel
	 * @var string
	 */
	var $innerHTML;
	/**
	 * Liste des parametres pour creer l'objet associé
	 * @var array
	 */
	var $ListeArgs;
	/**
	 * ID de l'element visuel
	 * @var string
	 */
	var $ID;
	/**
	 * Variable de stockage "temporaire" des javascripts
	 * Implémenté pour pouvoir conserver ces déclaration dans le cache du visuel
	 */
	var $JsArray = array(
		'HeadVar'=>array(),
		'ScriptFiles'=>array(),
		'StartEvals'=>array(),
		'EndEvals'=>array()
	);
	/**
	 * Variable de stockage "temporaire" des Css
	 * Implémenté pour pouvoir conserver ces déclaration dans le cache du visuel
	 */
	var $CssArray = array(
		'CssFiles'=>array(),
		'CssStyles'=>array()
	);

	/**
	 * Constructeur de la classe
	 * @return AbstractVisuel
	 */
	function AbstractVisuel($nom="",$id="",$lg=""){
		$this->AbstractClass($nom,$id,$lg);
		$this->ScriptsJS();
		$this->ScriptJS();
		$this->ScriptCSS();
 		$CSM = Application::getPage()->getCSM();
		// On déclare les js
		if(count($this->JsArray['HeadVar'])){
			foreach($this->JsArray['HeadVar'] as $name=>$value){
				$CSM->registerHeadVar($name, $value);
			}
		}
		if(count($this->JsArray['ScriptFiles'])){
			$CSM->registerScriptFile($this->JsArray['ScriptFiles']);
		}
		if(count($this->JsArray['StartEvals'])){
			foreach($this->JsArray['StartEvals'] as $key =>$script){
				$CSM->registerStartEval($key, $script);
			}
		}
		if(count($this->JsArray['EndEvals'])){
			foreach($this->JsArray['EndEvals'] as $key=>$script){
				$CSM->registerEndEval($key, $script);
			}
		}
		// On déclare les css
		if(count($this->CssArray['CssFiles'])){
			$CSM->registerCssFile($this->CssArray['CssFiles']);
		}
		if(count($this->CssArray['CssStyles'])){
			foreach($this->CssArray['CssStyles'] as $key=>$style){
				$CSM->registerStyle($key, $style);
			}
		}
	}

	function InitElementFromBDD(){ }

	/**
	 * Fonctions de register pour les javascript du visuel
	 */
	function registerHeadVar($name, $value){
		if($this->isCachable){
			$this->JsArray['HeadVar'][$name]=$value;
		}
		else{
			Application::getPage()->getCSM()->registerHeadVar($name, $value);
		}

	}

	function registerScriptFile($fileNames){
		if($this->isCachable){
			if(!is_array($fileNames)){
				$fileNames = array($fileNames);
			}
			foreach($fileNames as $fileName){
				$this->JsArray['ScriptFiles'][$fileName]=$fileName;
			}
		}
		else{
			Application::getPage()->getCSM()->registerScriptFile($fileNames);
		}
	}

	function registerStartEval($key, $script){
		if($this->isCachable){
			$this->JsArray['StartEvals'][$key]=$script;
		}
		else{
			Application::getPage()->getCSM()->registerStartEval($key, $script);
		}
	}
	function registerEndEval($key, $script){
		if($this->isCachable){
			$this->JsArray['EndEvals'][$key]=$script;
		}
		else{
			Application::getPage()->getCSM()->registerEndEval($key, $script);
		}
	}

	/**
	 * Fonctions de register pour les Css du visuel
	 */
	public function registerCssFile($fileNames){
		if($this->isCachable){
			if(!is_array($fileNames)){
				$fileNames = array($fileNames);
			}
			foreach($fileNames as $fileName){
				$this->CssArray['CssFiles'][$fileName] = $fileName;
			}
		}
		else{
			Application::getPage()->getCSM()->registerCssFile($fileNames);
		}
	}

	public function registerStyle($key, $style){
		if($this->isCachable){
			$this->CssArray['CssStyles'][$key] = $style;
		}
		else{
			Application::getPage()->getCSM()->registerStyle($key, $style);
		}
	}

	/**
	 * Affichage de la mise en page de l'element
	 * @return string = code html a afficher
	 */
	function PrintVisuel(){
		return null;
	}

	/**
	 * Fonctions JS indispensable au visuel
	 * @return string
	 */
	function ScriptsJS(){
		return null;
	}

	function ScriptJS(){
		return null;
	}

	/**
	 * Feuilles de style CSS indispensable au visuel
	 */
	function ScriptCSS(){

	}

	function DisplayVisuel(){
	    return $this->innerHTML;
	}
}
?>
