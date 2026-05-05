<?php
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/AbstractElementList.class.php');

class ElementListMainExhibitorsGroupedByUniverse extends AbstractElementList {

	public function __construct($language){
		$this->ID = 'ElementListMainExhibitorsGroupedByUniverse';
		$this->_language = $language;
		parent::__construct();
	}

	public function InitElementFromBDD(){
		$query = '
				SELECT DISTINCT
					GC.ID AS UniverseId,
					GC.Ordre,
					S.ID AS CompanyId,
					S.StatutCom AS StatutCom,
					A.SocPrioritaire AS IVPN,
					A.SocPrioritaire,
					A.ApGroupe
				FROM
								'.Application::getSiteId().'.GroupeCat AS GC
					INNER JOIN 	'.Application::getSiteId().'.Cat AS C ON C.IDGroupe = GC.ID
					INNER JOIN 	' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs AS A ON A.Cat = C.ID
					INNER JOIN 	'.Application::getSiteId().'.Societe AS S ON S.ID = A.RefFiche
				WHERE
					S.StatutCom IN (1, 3, 12) AND
					A.SocPrioritaire IN ("I", "V", "P") 
                ORDER BY GC.Ordre
				';

		$res = mysql_load_balanced_cache_query($query);
		$valide = true && $res;
		$this->ResValide = $valide;
        
		$groups = array(); // tableau qui référence la société à conserver dont le groupe est en double
		$data = array();
		
		// on rempli le tableau des sociétés selon l'univers et la priorité depuis la bdd
		while($lig=mysql_fetch_assoc($res)){
		    // Si le groupe de cette société n'a pas encore été stockée.
            if(trim($lig['ApGroupe']) != null && !isset($groups[$lig['ApGroupe']])) {
                $groups[$lig['ApGroupe']] = array('priority' => '0', 'id' => false);
            }
			if($lig['StatutCom'] == 3 && ($lig['IVPN'] == 'I' || $lig['IVPN'] == 'V')){
				$data[$lig['UniverseId']]['C1'][] = array('id' => $lig['CompanyId'], 'group' => $lig['ApGroupe']);
				// Si une société du groupe n'a pas déjà été placéé dans cette priorité 
				if(isset($groups[$lig['ApGroupe']]) && !in_array($groups[$lig['ApGroupe']]['priority'], array('C1'))) {
				    $groups[$lig['ApGroupe']] = array('priority' => 'C1', 'id' => $lig['CompanyId']);
				}
			}
			if(($lig['StatutCom'] == 1 || $lig['StatutCom'] == 12) && ($lig['IVPN'] == 'I' || $lig['IVPN'] == 'V')){
				$data[$lig['UniverseId']]['C2'][] = array('id' => $lig['CompanyId'], 'group' => $lig['ApGroupe']);
				// Si une société du groupe n'a pas été placé dans cette priorité ou une supérieur
				if(isset($groups[$lig['ApGroupe']]) && !in_array($groups[$lig['ApGroupe']]['priority'], array('C1', 'C2'))) {
				    $groups[$lig['ApGroupe']] = array('priority' => 'C2', 'id' => $lig['CompanyId']);
				}
			}
			if($lig['StatutCom'] == 3 && $lig['IVPN'] == 'P'){
				$data[$lig['UniverseId']]['C3'][] = array('id' => $lig['CompanyId'], 'group' => $lig['ApGroupe']);
				// Si une société du groupe n'a pas été placé dans cette priorité ou une supérieur
				if(isset($groups[$lig['ApGroupe']]) && !in_array($groups[$lig['ApGroupe']]['priority'], array('C1', 'C2', 'C3'))) {
				    $groups[$lig['ApGroupe']] = array('priority' => 'C3', 'id' => $lig['CompanyId']);
				}
			}
			if(($lig['StatutCom'] == 1 || $lig['StatutCom'] == 12) && $lig['IVPN'] == 'P'){
				$data[$lig['UniverseId']]['C4'][] = array('id' => $lig['CompanyId'], 'group' => $lig['ApGroupe']);
				// Si une société du groupe n'a pas été placé dans cette priorité ou une supérieur
				if(isset($groups[$lig['ApGroupe']]) && !in_array($groups[$lig['ApGroupe']]['priority'], array('C1', 'C2', 'C3', 'C4'))) {
				    $groups[$lig['ApGroupe']] = array('priority' => 'C4', 'id' => $lig['CompanyId']);
				}
			}
		}
		
        // on dédoublonne le tableau des sociétés selon le groupe
        foreach($data as $universeId => $statIVPN){
            foreach($statIVPN as $key => $companies){
                foreach($companies as $key2 => $company){
                    // si le groupe existe pas dans le tableau et que la société n'y est pas
                    if(isset($groups[$company['group']]) && $company['id'] != $groups[$company['group']]['id']){
                        unset($data[$universeId][$key][$key2]);
                    }
                }
            }
        }

        // on remplit la liste des sociétés à afficher (On récupère toutes les sociétés car elles sont encore triées par zone géo)
        $maxCompanyRandom = 12;
        foreach($data as $universeId => $statIVPN){
            ksort($statIVPN);
            foreach($statIVPN as $key => $companies){
                // pour chaque status IVPN des différents univers on récupère les X premières sociétés de manière aléatoire.
                $nbCompanies = count($companies);
                $maxKeys     = $nbCompanies < $maxCompanyRandom ? $nbCompanies : $maxCompanyRandom;
                $randomKeys  = array_rand($companies, $maxKeys);
                
                foreach($randomKeys as $key){
                    // on ajoute la société dans le tableau à afficher
                    $this->_dataList[$universeId][] = $companies[$key]['id'];
                }
            }
        }
    }
	
	// Returns the array data from $this->_dataList limited to $length elements
	public function getDataListOnUniverse($dataList, $length=12){
		foreach($dataList as $universeId => $companyIds){
			$dataListOnUniverse[$universeId] = array_slice($companyIds, 0, $length, true);
		}
		return $dataListOnUniverse;
	}

	// Returns the array data from $this->_dataList filtered with visitor geographical zone and limited to $length elements
	public function filterDataListOnGeographicalArea($IDCountry, $dataList, $length=12){
		foreach($dataList as $universeId => $companyIds){
			$filteredDataList[$universeId] = array_slice(Application::filterDataListOnCountry(array_combine($companyIds, $companyIds), $IDCountry), 0, $length, true);
		}
		return $filteredDataList;
	}

	public function getCachingReturnValue(){
		return '[OK]';
	}

}
?>
