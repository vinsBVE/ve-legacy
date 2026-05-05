<?php

include_once '/home/dirind/www/'.Application::getSiteName().'/private/salon/SalonRDV.class.php';
include_once("/home/dirind/www/".Application::getSiteName()."/restricted/lib/LibDate.class.php");

class SalonExcel
{
	public function generateExcel()
	{		
		$sortordervalues = $_POST["sort-order-values"];
		$sortorderkeys= $_POST["sort-order-keys"];
		$searchvalues = $_POST["search-parameters-values"];
		$searchkeys = $_POST["search-parameters-value-keys"];
			
		// INIT SEARCH PARAMS
		$searchvaluesArray = explode("|",$searchvalues);
		$searchkeysArray = explode("|",$searchkeys);	
		$searchparamsArray = array_combine($searchkeysArray, $searchvaluesArray);
		
		// INIT SORT PARAMS
		$sortvaluesArray = explode("|", $sortordervalues);
		$sortkeysArray = explode("|",$sortorderkeys);
		$sortparamsArray = array_combine($sortkeysArray, $sortvaluesArray);

		//var_dump($sortparamsArray);
		
		$excelContent =$this->resultInterfaceHTML($searchparamsArray, $sortparamsArray);
		$dateTime = date("Ymd_His");
		$filename ="salonExcel$dateTime.xls";
		header('Content-type: application/ms-excel');
		header('Content-Disposition: attachment; filename='.$filename);
		echo $excelContent;
	}

	public function resultInterfaceHTML($searchParams, $sortParams){
		$searchparametersValues = array();
		$searchparametersKeys=array();
		$obj = $this->object;
		$nom = '';
		$statu = '';
		$ref = '';
		$asso = '';
		$mM = '';
		$nom4 = '';
		$preNom4 = '';
		$socPri = '';

		$headers = array("Salon","Société","StatuCom","AssoCom","Contact","Hall","Stand","Date RDV","Heure RDV","Commentaire");//Init the headers needed for sorting

		$tbHtml.='	
		<table id="resultsInterfaceTbl" border="1">
		<thead>
		<tr></tr>
		<tr>
		';
		$count = 0;
		foreach($headers as $key){
			/*We uses jscript "change()" to handle the changing of sort up and sort down image */
			$tbHtml.='<th class="resultsInterFaceTitle" BGCOLOR="#CCCCCC">'.$key;
		
			$tbHtml.='</th>';
			$count++;
		}
	
		$tbHtml.='</tr>';
		$refArray = array();
		
		$salonRDV = new SalonRDV();
		$results =  $salonRDV->search($searchParams, $sortParams);
		/*After the resultset were return from the sql request its split into 2 categories
		 * 		Cat 1 : SortOff => Meaning this are the ones that are w/o a salon to begin with thus we do not include them into our sort
		 * 		Cat 2 : SortOn => Meaning this are the ones with Salon thus we need to sort them
		 * Sequence will be those w/o salon be place on top*/
		if(!empty($results))
		{
			$results = $this->filter($results);
			foreach($results as $sortOnOff => $result){
				if($sortOnOff=="sortOff"){
					foreach($result as $ref => $data){
						
							$tbHtml.='<tr class="result-row">';
							$tbHtml.='<td id="rs_salon" width="200" class="result-cell">';	
							$tbHtml.='</td>';
								
							$tbHtml.='<td id="rs_societe" width="200" class="result-cell" align="center" valign="middle" style="vertical-align: middle;"><b>'.$data['NomSociete'].'<br style="mso-data-placement:same-cell;">'.$data['RefFiche'].'</b></td>';
							$tbHtml.='<td id="rs_statucom" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['StatuCom'].'('.$data['SocPrioritaire'].')</td>';
							$tbHtml.='<td id="rs_assocom" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['AssoComFr'].'</td>';
							$tbHtml.='<td id="rs_contact" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['MrMme4'].' '.$data['Nom4'].' '.$data['PreNom4'].'</td>';
							$tbHtml.='<td id="rs_hall" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['hall'].'</td>';
							$tbHtml.='<td id="rs_stand" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['stand'].'</td>';
							$tbHtml.='<td id="rs_dateRDV" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">&nbsp;</td>';
							$tbHtml.='<td id="rs_heureRDV" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">&nbsp;</td>';
							$tbHtml.='<td id="rs_commentaire" width="200" class="result-cell">&nbsp;</td>';	
							$tbHtml.='</tr>';
					}
					
					$tbHtml.='</thead>';
				}else{
					$html.='<tbody>';
					$tbHtml.='<tbody>';
					foreach($result as $ref => $data){
						
					
						$trtDateRDV = "";
						$refArray[] = $data['RefFiche'];
					
						if(isset($data['dateRDV'])){
						list($y,$m,$d) = preg_split('/[\/.-]/', $data['dateRDV']);
						$trtDateRDV = $d.'-'.$m.'-'.$y;
						}
							
								
							$tbHtml.='<tr class="result-row" style="'.$confirm.'">';
								$tbHtml.='<td id="rs_salon" width="200" class="result-cell"  align="center" valign="middle" style="vertical-align: middle;">';
								$tbHtml.='<b>'.$data['nom'].'</b><br style="mso-data-placement:same-cell;">
										'.$data['pays'].' ('.$data['ville'].')<br style="mso-data-placement:same-cell;">
										'.LibDate::simpleTranslatedDate($data['dateDebut'],"Fr").'<br style="mso-data-placement:same-cell;">
										'.LibDate::simpleTranslatedDate($data['dateFin'],"Fr").'
									</td>';
								$tbHtml.='<td id="rs_societe" width="200" class="result-cell"  align="center" valign="middle" style="vertical-align: middle;"><b>'.$data['NomSociete'].'&nbsp;</b><br style="mso-data-placement:same-cell;">('.$data['RefFiche'].')</td>';
								$tbHtml.='<td id="rs_statucom" class="result-cell"  align="center" valign="middle" style="vertical-align: middle;">'.$data['StatuCom'].'('.$data['SocPrioritaire'].')&nbsp;</td>';
								$tbHtml.='<td id="rs_assocom" class="result-cell"  align="center" valign="middle" style="vertical-align: middle;">'.$data['AssoComFr'].'&nbsp;</td>';
								$tbHtml.='<td id="rs_contact" class="result-cell"  align="center" valign="middle" style="vertical-align: middle;">'.$data['MrMme4'].' '.$data['Nom4'].' '.$data['PreNom4'].'&nbsp;</td>';
								$tbHtml.='<td id="rs_hall" class="result-cell"  align="center" valign="middle" style="vertical-align: middle;">'.$data['hall'].'&nbsp;</td>';
								$tbHtml.='<td id="rs_stand" class="result-cell"  align="center" valign="middle" style="vertical-align: middle;">'.$data['stand'].'&nbsp;</td>';
								$tbHtml.='<td id="rs_dateRDV" class="result-cell"  align="center" valign="middle" style="vertical-align: middle;">'.$trtDateRDV.'&nbsp;</td>';
								$tbHtml.='<td id="rs_heureRDV" class="result-cell"  align="center" valign="middle" style="vertical-align: middle;">'.$data['heureRDV'].'&nbsp;</td>';
								$tbHtml.='<td id="rs_commentaire" width="200" class="result-cell"  align="center" valign="middle" style="vertical-align: middle;">';
								
								if(isset($data['telephone'])||isset($data['commentaire'])||isset($data['dateRDV'])||isset($data['commentaire'])||isset($data['heureRDV'])){
								$showModif = true;
									if(isset($data['telephone']) && $data['telephone']!=""){
										$html.='Tel :'.$data['telephone'];
										$tbHtml.='Tel :'.$data['telephone'];
									}
					}		
								
								$tbHtml.='<br style="mso-data-placement:same-cell;">';
								$tbHtml.= $data['commentaire'];
							
					
					}
				
				$tbHtml.='</td></tr></tbody>';
				}//if not sortOFF
			}
	
			$tbHtml.='</table>';
		
		}
		return $tbHtml;
	}
	
 	private function filter($results=array()){
    	$filteredResults = array();
    	$withSalon = array();
    	foreach($results as $ref => $array){
    		if(empty($array['nom'])){
    			$filteredResults['sortOff'][$ref] = $results[$ref];
    		}else{
    			$withSalon[$ref] = $results[$ref];
    		}
    	}
    	foreach($withSalon as $ref => $array){
    		$filteredResults['sortOn'][$ref] = $withSalon[$ref];
    	}
    	return $filteredResults;
    }
}
?>
