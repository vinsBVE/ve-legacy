<?php
/**
* HOW TO USE:
* UTILISATION

1 INCLUSION:
include_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/RateParameter/displayMonthRateParameter.class.php');

2 CONSTRUCTION, INITIALISATION:

 eg. with a MonthRateParameter object
 ex. avec un objet MonthRateParameter
 $mrp = new MonthRateParameter(2008, 2); // objet MRP correspondant au mois de février 2008


$o = new displayMonthRateParameter($mrp); 	//crée le visuel de l'objet $mrp
$o->attachToForm('toto');					//attache au formulaire "toto"
$o->checkAndSaveIfNeeded($_POST);			//récupere le post (si toto est en post) et enregistre l'objet s'il trouve des valeurs

3 DANS LA PARTIE HEAD DU DOC:
echo displayMonthRateParameter::getHtmlHead();

4 DANS LA PARTIE BODY DU DOC:
(...)<form name="toto" method="post">
<? echo $o; ?>
(...)</form>


*/
include_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/RateParameter/MonthRateParameter.class.php');

class displayMonthRateParameter{

	public $disabled = false;
	public $mrp = false;

	//cuisine interne
	private $portails = array('di', 'ne', 'ae', 'me');
	private $prefixeId = 'mrp_';
	private $associatedFormName = false;


	function __construct($mrp){
		$this->mrp = $mrp;
	}


	static function getHtmlHead(){
		global $__GLOB__;
		return '
		<style type="text/css">
			.tabMonthRateParameter{ background: #888888; margin:auto;}
			.tabMonthRateParameter th{ padding:5px; background:#C1E1B9;}
			.tabMonthRateParameter td{ padding:5px; background:#FFFFFF;}
			.tabMonthRateParameter .petitInput{ width:30px;	text-align:center;}
		</style>
		';
	}


	function __toString(){
		$return = '
		<table class="tabMonthRateParameter" id="displayMonthRateParameter" cellspacing="0" cellpadding="0">
			<tr>
				<th>Parametres</th>';
		foreach($this->portails as $portail)
            $return .= '<th>' . mb_strtoupper($portail, PROJECT_CHARSET) . '</th>';
		$return .='
			</tr>
			<tr>
				<td style="text-align:right">ObjectifTxNonReabo</td>';
		//pour chaque portail on affiche la colone
		foreach($this->portails as $portail){
			$uniqueId = $this->prefixeId.'_ObjectifTxNonReabo_'.$portail.'_'.$this->mrp->annee.'_'.$this->mrp->mois;
			$return.= '
				<td>
					<input 	name="'.$uniqueId.'"
							id="'.$uniqueId.'"
							type="text"
							class="petitInput"
							value="'.$this->mrp->getObjectifTxNonReabo($portail).'" />
				</td>';
		}
		$return.='
			</tr>
			<tr>
				<td style="text-align:right">TxDeCommission</td>';
		//pour chaque portail on affiche la colone
		foreach($this->portails as $portail){
			$uniqueId = $this->prefixeId.'_TxDeCommission_'.$portail.'_'.$this->mrp->annee.'_'.$this->mrp->mois;
			$return.= '
				<td>
					<input 	name="'.$uniqueId.'"
							id="'.$uniqueId.'"
							type="text"
							class="petitInput"
							value="'.$this->mrp->getTxDeCommission($portail).'" />
				</td>';
		}
		$return.='
			</tr>
			<tr>
				<td style="text-align:right">TxDeChange</td>';
		//pour chaque portail on affiche la colone
		foreach($this->portails as $portail){
			$uniqueId = $this->prefixeId.'_TxDeChange_'.$portail.'_'.$this->mrp->annee.'_'.$this->mrp->mois;
			$return.= '
				<td>
					<input 	name="'.$uniqueId.'"
							id="'.$uniqueId.'"
							type="text"
							class="petitInput"
							value="'.$this->mrp->getTxDeChange($portail).'" />
				</td>';
		}
		if($this->associatedFormName!==false){
			$action = ($this->mrp->neutralise ? 'alert(\'Enregistrement impossible sans mois associé.\');' : 'document.'.$this->associatedFormName.'.submit()');
			$return.='
			</tr>
			<tr>
				<td colspan="'.(count($this->portails)+1).'">
					<input type="button" value="Enregistrer ces valeurs" onclick="'.$action.'" style="width:100%;"/>
				</td>';
		}
		$return.='
			</tr>
		</table>';
		return $return;
	}
	/**
	*
	*/
	public function attachToForm($formName){
		$this->associatedFormName = str_replace(' ', '_', $formName);
	}
	/**
	*  @param array $tab : waiting for an array containing the values (like $_POST or $_GET for example)
	*/
	public function checkAndSaveIfNeeded($tab){
		//pour chaque portail
		foreach($this->portails as $portail){
			//ObjectifTxNonReabo
			$id = $this->prefixeId.'_ObjectifTxNonReabo_'.$portail.'_'.$this->mrp->annee.'_'.$this->mrp->mois;
			if(isset($tab[$id])) $this->mrp->setObjectifTxNonReabo($portail, $tab[$id]);
			//TxDeCommission
			$id = $this->prefixeId.'_TxDeCommission_'.$portail.'_'.$this->mrp->annee.'_'.$this->mrp->mois;
			if(isset($tab[$id])) $this->mrp->setTxDeCommission($portail, $tab[$id]);
			//TxDeChange
			$id = $this->prefixeId.'_TxDeChange_'.$portail.'_'.$this->mrp->annee.'_'.$this->mrp->mois;
			if(isset($tab[$id])) $this->mrp->setTxDeChange($portail, $tab[$id]);
		}
		$this->mrp->save();
	}

	/**
	* fonction de test de la classe pendant le dev
	*/
	public static function main(){
		$mrp = new MonthRateParameter(2008, 2);
		$o = new displayMonthRateParameter($mrp);
		$o->attachToForm('toto');
		$o->checkAndSaveIfNeeded($_POST);
		echo '<form name="toto" method="post">'.$o.'</form>';
	}
}




?>
