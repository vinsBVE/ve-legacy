<?php
include_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/RateParameter/YearRateParameter.class.php');

class displayYearRateParameter{
	
	public $tabYearRateParameter = array();
	
	private $prefixeId = 'displayYearRateParameter_';
	private $associatedFormName = false;
	
	function __construct($years){
		if(count($years)){
			foreach($years as $year){
				$this->tabYearRateParameter[$year] = new YearRateParameter($year);
			}
		}
	}
	
	static function getHtmlHead(){
		global $__GLOB__;
		
		return '
		<style type="text/css">
			.tabYearRateParameter{
				background: #888888;
			}
			.tabYearRateParameter th{
				padding:5px;
				background: '.$__GLOB__->SITE_FGCOLOR().';
				color: white;
			}
			.tabYearRateParameter td{
				padding:5px;
				background: #FFFFFF;
				color: black;
			}
		</style>
		';
	}
	
	function __toString(){
		//affichage de la ligne d'en tete (les années)
		$return = '
		<table class="tabYearRateParameter" id="displayYearRateParameter" cellspacing="1">
			<tr>
				<th>Année</th>';
		foreach($this->tabYearRateParameter as $year=>$v){
			$return.= '<th>'.$year.'</th>';
		}
		if($this->associatedFormName!==false){
			$return.= '<th>&nbsp;</th>';
		}		
		$return.='
			</tr>
			<tr>
				<td>Taux</td>';
		//affichage de la ligne du bas (les taux)
		foreach($this->tabYearRateParameter as $year=>$yrp){
			$return.= '
				<td>
					<input 	name="'.$this->prefixeId.$year.'" 
							id="'.$this->prefixeId.$year.'" 
							type="text" 
							style="width:30px; text-align:center;" 
							value="'.$yrp->getChangeRate().'" />
				</td>';
		}
		if($this->associatedFormName!==false){
			$return.='
				<td>
					<input type="button" value="OK" onclick="document.'.$this->associatedFormName.'.submit()"/>
				</td>';
		}
		$return.='
			</tr>
		</table>';
		return $return;
	}
	
	public function attachToForm($formName){
		$this->associatedFormName = str_replace(' ', '_', $formName);
	}
	
	public function checkAndSaveIfNeeded($tab){
		foreach($this->tabYearRateParameter as $year=>$yrp){
			if(isset($tab[$this->prefixeId.$year])){
				$yrp->setTauxDeChange($tab[$this->prefixeId.$year]);
				$yrp->save();
			}
		}
	}

	public function getRateParameterObjectByYear($year){
		return isset($this->tabYearRateParameter[$year]) ? $this->tabYearRateParameter[$year] : false;
	}

	
}





?>
