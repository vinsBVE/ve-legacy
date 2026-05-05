<?php

include_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/selectionSite.inc.php');
/**

CREATE TABLE `YearRateParameter` (
  `Year` smallint(5) unsigned NOT NULL default '0',
  `ChangeRate` float unsigned default '1.22',
  `LastChange` datetime default '0000-00-00 00:00:00',
  PRIMARY KEY  (`Year`)
) ENGINE=MyISAM

ici l'objet PHP possede les valeurs POUR LES TROIS SITE, cependant la valeur d'un même parametre EST IDENTIQUE sur les 3 portails.
l'objet se charge donc en interrogeant la base courante, il se sauvegarde sur les 3 bases

*/
class YearRateParameter{

	public $rate = 1.22;
	public $year = false;

	private $objGlob;

	function __construct($year){
		global $__GLOB__;
		$this->objGlob = &$__GLOB__;
		$this->year = $year;
		$this->load();
	}

	public function load(){
		$q = 'SELECT ChangeRate FROM YearRateParameter WHERE Year = '.$this->year.';';
		$r = mysql_load_balanced_query($q);
		if($r && $lig = mysql_fetch_assoc($r)){
			$this->rate = $lig['ChangeRate'];
		}
		//else => valeur par défaut : celle de la classe
		return true;
	}

	public function getChangeRate(){
		return $this->rate;
	}

	public function setTauxDeChange($rate){
		$this->rate = $rate;
	}

	public function save(){

		global $__GLOB__;

		$portails = array('di', 'ne', 'ae', 'me', 'ag', 'ar');

		///////////////////////////////////////////////////
		//mémorisation du site
		$mem = mb_strtolower($this->objGlob->SITE_ID(), PROJECT_CHARSET);
		///////////////////////////////////////////////////

		foreach($portails as $site){

			///////////////////////////////////////////////////
			//changement de site
			selection_site($site, $this->objGlob->SITE_NAME());
			$this->objGlob = &$__GLOB__;
			Application::getQueryTest()->setTabHosts($site);
			Application::getQueryTest()->setParamConnexion($site,Application::getQueryTest()->pwdBdd);
			///////////////////////////////////////////////////

			$q = 'REPLACE INTO YearRateParameter(Year, ChangeRate, LastChange) VALUES('.$this->year.', '.$this->rate.', "'.date('Y-m-d H:i:s').'")';
			//mysql_load_balanced_query($q);
			mysql_force_balanced_query($q,"SQLSite",$this->objGlob->SITE_ID(),"SQLWRITE");


		}

		///////////////////////////////////////////////////
		//rétablissement du site
		selection_site($mem, $this->objGlob->SITE_NAME());
		$this->objGlob = &$__GLOB__;
		Application::getQueryTest()->setTabHosts($mem);
		Application::getQueryTest()->setParamConnexion($mem,Application::getQueryTest()->pwdBdd);
		///////////////////////////////////////////////////

	}


	/**
	* fonction de test de la classe pendant le dev
	*/
	public static function main(){
		$o = new YearRateParameter(2009);
		$o->setTauxDeChange(1.11);
		$o->save();
		$o = new YearRateParameter(2010);
		$o->setTauxDeChange(1.99);
		$o->save();
		$o = new YearRateParameter(2011);
		$o->save();
	}
}
//YearRateParameter::main();
?>
