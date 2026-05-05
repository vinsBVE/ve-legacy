<?php

include_once(Application::getPathBeginning() . '/private/selectionSite.inc.php');
/**


CREATE TABLE `MonthRateParameter` (
  `Annee` smallint(5) unsigned NOT NULL,
  `Mois` float unsigned NOT NULL default '0',
  `ObjectifTxNonReabo` float NOT NULL default '0',
  `TxDeCommission` float NOT NULL default '0',
  `TxDeChange` float NOT NULL default '0',
  `MAJ` datetime NOT NULL default '0000-00-00 00:00:00',
   PRIMARY KEY (`Annee`,`Mois`)
) ENGINE=MyISAM  COMMENT='table stockant des parametres pouvant varier mensuellement';


note: ces interfaces globales accéssibles sur les trois portails ça donne des choses bizzarres quand meme, pour un interet pas vraiment évident:
ici l'objet PHP possede les valeurs POUR LES TROIS SITE, un même parametre PEUT AVOIR 3 VALEURS DIFFRENTES.
l'objet se charge donc en interrogeant les 3 bases, il se sauvegarde de la meme maniere
*/
class MonthRateParameter{

	public $annee = false;
	public $mois = false;
	public $objectifTxNonReabo = array('di'=>0, 'ne'=>0, 'ae'=>0, 'me'=>0, 'ag'=>0, 'ar'=>0);
	public $txDeCommission = array('di'=>0, 'ne'=>0, 'ae'=>0, 'me'=>0, 'ag'=>0, 'ar'=>0);
	public $txDeChange = array('di'=>0, 'ne'=>0, 'ae'=>0, 'me'=>0, 'ag'=>0, 'ar'=>0);

	public $neutralise = false;
	//du code pour les tests unitaires...
	private $table = false;

	function __construct($annee, $mois, $tableDuTestUnitaire=false){
		global $__GLOB__;

		//vérification intégrité
		if(	!preg_match("/^[0-9]{4}$/", $annee)){
			throw new Exception("L'objet MonthRateParameter est mal construit: il y a un problème avec l'année ($annee)");
		}
		if(	!preg_match("/^[0-9]{1,2}$/", $mois)){
			$mois = false;
		}
		//du code pour les tests unitaires...
		$this->table = ($tableDuTestUnitaire!==false ? $tableDuTestUnitaire : 'MonthRateParameter');
		$this->annee = $annee;
		$this->mois = $mois;
		if($mois===false){
			$this->neutralise = true;
		}
		else{
			$this->load();
		}

	}

	public function load(){

		$portails = array('di', 'ne', 'ae', 'me', 'ag', 'ar');

		///////////////////////////////////////////////////
		//mémorisation du site
		$mem = mb_strtolower(Application::getSiteId(), PROJECT_CHARSET);
		///////////////////////////////////////////////////

		foreach($portails as $site){

			///////////////////////////////////////////////////
			//changement de site
			selection_site($site, Application::getSiteName());
			Application::getQueryTest()->setTabHosts($site);
			Application::getQueryTest()->setParamConnexion($site,Application::getQueryTest()->pwdBdd);
			///////////////////////////////////////////////////

			$q = '	SELECT ObjectifTxNonReabo, TxDeCommission, TxDeChange
					FROM '.$this->table.'
					WHERE Annee = '.$this->annee.'
					  AND Mois = '.$this->mois.';';
			//mysql_load_balanced_query($q);
			$r = mysql_force_balanced_query($q,"SQLSite",Application::getSiteId(),"SQLWRITE");

			//si on trouve un enregistrement
			if($r && $lig = mysql_fetch_assoc($r)){
				$this->objectifTxNonReabo[$site] = $lig['ObjectifTxNonReabo'];
				$this->txDeCommission[$site] = $lig['TxDeCommission'];
				$this->txDeChange[$site] = $lig['TxDeChange'];
			}
			//else => valeur par défaut : celle par defaut
			else{
				switch(Application::getSiteId()){
					case 'di' :
						$this->objectifTxNonReabo[$site] = 12;
						$this->txDeCommission[$site] = 5.7;
						break;
					case 'ne' :
						$this->objectifTxNonReabo[$site] = 15;
						$this->txDeCommission[$site] = 10;
						break;
					case 'ae' :
						$this->objectifTxNonReabo[$site] = 15;
						$this->txDeCommission[$site] = 5.7;
						break;
					case 'me' :
						$this->objectifTxNonReabo[$site] = 15;
						$this->txDeCommission[$site] = 10;
						break;
				}
				$this->txDeChange[$site] = 1.22;
			}

		}

		///////////////////////////////////////////////////
		//rétablissement du site
		selection_site($mem, Application::getSiteName());
		Application::getQueryTest()->setTabHosts($mem);
		Application::getQueryTest()->setParamConnexion($mem,Application::getQueryTest()->pwdBdd);
		///////////////////////////////////////////////////

	}

	public function getParameterList(){
		return array('ObjectifTxNonReabo', 'TxDeCommission', 'TxDeChange');
	}

	public function getObjectifTxNonReabo($site){ return $this->neutralise ? false : $this->objectifTxNonReabo[$site];}
	public function getTxDeCommission($site)    { return $this->neutralise ? false : $this->txDeCommission[$site];    }
	public function getTxDeChange($site)        { return $this->neutralise ? false : $this->txDeChange[$site];        }

	public function setObjectifTxNonReabo($site, $v){ $this->objectifTxNonReabo[$site] = $v;}
	public function setTxDeCommission($site, $v)    { $this->txDeCommission[$site] = $v;    }
	public function setTxDeChange($site, $v)        { $this->txDeChange[$site] = $v;        }

	public function save(){
		if(!$this->neutralise){
			$this->savingProcess();
		}
	}
	private function savingProcess(){

		global $__GLOB__;

		$portails = array('di', 'ne', 'ae', 'me');

		///////////////////////////////////////////////////
		//mémorisation du site
		$mem = mb_strtolower(Application::getSiteId(), PROJECT_CHARSET);
		///////////////////////////////////////////////////

		foreach($portails as $site){

			///////////////////////////////////////////////////
			//changement de site
			selection_site($site, Application::getSiteName());
			Application::getQueryTest()->setTabHosts($site);
			Application::getQueryTest()->setParamConnexion($site,Application::getQueryTest()->pwdBdd);
			///////////////////////////////////////////////////

			$q = '	REPLACE INTO '.$this->table.'(		Annee,
														Mois,
														ObjectifTxNonReabo,
														TxDeCommission,
														TxDeChange,
														MAJ
					)
					VALUES(
						'.$this->annee.',
						'.$this->mois.',
						'.$this->objectifTxNonReabo[$site].',
						'.$this->txDeCommission[$site].',
						'.$this->txDeChange[$site].',
						"'.date('Y-m-d H:i:s').'"
					)';
			//mysql_load_balanced_query($q);
			$r = mysql_force_balanced_query($q,"SQLSite",Application::getSiteId(),"SQLWRITE");
		}

		///////////////////////////////////////////////////
		//rétablissement du site
		selection_site($mem, Application::getSiteName());
		Application::getQueryTest()->setTabHosts($mem);
		Application::getQueryTest()->setParamConnexion($mem,Application::getQueryTest()->pwdBdd);
		///////////////////////////////////////////////////

	}


	/**
	* fonction de test de la classe pendant le dev
	*/
	public static function main(){
		$o = new MonthRateParameter(2008, 2);
		$o->setTxDeChange('di', 1.11);
		$o->save();
		$o = new MonthRateParameter(2008, 2);
		$o->setTxDeChange('ne', 2.22);
		$o->save();
		$o = new MonthRateParameter(2008, 2);
		$o->setTxDeChange('ae', 3.33);
		$o->save();
		$o = new MonthRateParameter(2008, 2);
		$o->setTxDeChange('me', 4.44);
		$o->save();
	}
}

?>
