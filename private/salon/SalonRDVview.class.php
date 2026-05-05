<?php
/*This is the view class for storing the search and results interface
 	. searchInterfaceHTML()
 	. resultInterfaceHTML()
  Treating of parameters is stored in here as well
  	. setParams()
  	. filter => Filter the resultset into sortON and sortOFF in asc order
 */
include_once("/home/dirind/www/".Application::getSiteName()."/restricted/lib/LibDate.class.php");

class SalonRDVview{

		var $object = "";

		public function __construct(SalonRdv $rdvobj) {
			$this->object = $rdvobj;
    }
    /*This is the function that returns the HTML for the search interface
     * The options in the dropdowns are gotten from the function getCriterias()*/
	public function searchInterfaceHTML($searchParams){
        $obj = $this->object;
		if(isset($searchParams['salon'])){
			$salon_value = $searchParams['salon'];
		}
		if(isset($searchParams['hall'])){
			$hall_value = $searchParams['hall'];
		}
		if(isset($searchParams['nomSociete'])){
			$nomSociete_value = $searchParams['nomSociete'];
		}
		if(isset($searchParams['refFiche'])){
			$refFiche_value = $searchParams['refFiche'];
		}

		$html='';
		$html .='
		<div id="searchInterFace">
			<table id="searchInterFaceTbl">
				<tr>
					<td class="searchInterFaceTitle">Rechercher un salon</td>
					<td class="searchInterFaceTitle">Pays salon</td>
					<td class="searchInterFaceTitle">Hall</td>
					<td class="searchInterFaceTitle">Date</td>
				</tr>
				<tr>
					<td><input type="text" id="salon" name="salon" value="'.$salon_value.'">
					</td>
					<td>
					<select id="paysSalon" name="paysSalon">
						<option value="">-Tous les pays-</option>
					'.$this->getCriterias("pays",isset($searchParams['paysSalon'])?$searchParams['paysSalon']:"",$obj).'
					</select></td>
					<td><input type="text" id="hall" name="hall" value="'.$hall_value.'"></td>
					<td>
						<select id="dateDebut" name="dateDebut">
							<option value="">-Tous-</option>
						'.$this->getCriterias("date",isset($searchParams['dateDebut'])?$searchParams['dateDebut']:"",$obj).'
						</select></td>
				</tr>
				<tr>
					<td class="searchInterFaceTitle">Rechercher une société</td>
					<td class="searchInterFaceTitle">Pays société</td>
					<td class="searchInterFaceTitle">Ref. Fiche</td>
					<td class="searchInterFaceTitle">Soc. priorité</td>
					<td class="searchInterFaceTitle">StatuCom</td>
                                        <td class="searchInterFaceTitle">StatuTech</td>
				</tr>
				<tr>
					<td><input type="text" id="nomSociete" name="nomSociete" value="'.$nomSociete_value.'"></td>
					<td>
						<select id="paysSociete" name="paysSociete">
							<option value="">-Tous les pays-</option>
							'.$this->getCriterias("pays",isset($searchParams['paysSociete'])?$searchParams['paysSociete']:"",$obj).'
						</select>
					</td>
					<td><input type="text" id="refFiche" name="refFiche" value="'.$refFiche_value.'"></td>
					<td>
						<select id="socPrioritaire" name="socPrioritaire">
							<option value="">-Tous-</option>
						'.$this->getCriterias("socPrioritaire",isset($searchParams['socPrioritaire'])?$searchParams['socPrioritaire']:"",$obj).'
						</select>
					</td>
					<td>
                                            <select multiple="multiple" id="statucom" name="statucom[]">
                                                    '.$this->getCriterias("statucom",isset($searchParams['statucom'])?$searchParams['statucom']:"",$obj).'
                                            </select>
                                        </td>
                                        <td>
                                            <select multiple="multiple" id="statutech" name="statutech[]">
                                                    '.$this->getCriterias("statutech",isset($searchParams['statutech'])?$searchParams['statutech']:"",$obj).'
                                            </select>
					</td>
				</tr>
				<tr>
					<td class="searchInterFaceTitle">Commercial</td>
					<td class="searchInterFaceTitle">RDV</td>
					<td class="searchInterFaceTitle" colspan="2">Societe participation salon</td>
                    <td class="searchInterFaceTitle" colspan="2">CatDef</td>
				</tr>
				<tr>
					<td>
					<select id="commercial" name="commercial">
						<option value="">-Tous-</option>
						'.$this->getCriterias("commercial",isset($searchParams['commercial'])?$searchParams['commercial']:"",$obj).'
						</select>
					</td>
					<td class="rdv">';
					 if(isset($searchParams['rdv'])&&$searchParams['rdv']==1){
							$html.='<input type="radio" name="rdv" id="rdv1" value="">Tous&nbsp;<input type="radio" name="rdv" id="rdv2" value="1"  checked>Sans RDV</td>';
					 }else{
					 		$html.='<input type="radio"  checked name="rdv" id="rdv1" value="">Tous&nbsp;<input type="radio" name="rdv" id="rdv2" value="1">Sans RDV</td>';
					 }
					$html.='<td colspan="2">
					<select id="unique" name="unique">';
					if(!isset($searchParams['unique'])){
						$html.='<option value="">-Toutes-</option>
						<option value="1">Uniquements les participants</option>';
					}else{
						$html.='<option value="">-Toutes-</option>
						<option value="1" selected="selected">Uniquements les participants</option>';
					}
					$html.='</select></td>
                    <td colspan="2">
                        <select id="catDef" name="catDef">
                            <option value="">-Tous-</option>
                            ' . $this->getCriterias("catDef", isset($searchParams['catDef']) ? $searchParams['catDef'] : '', $obj) . '
                        </select>
                    </td>
                </tr>
			</table>
		</div>
		<div class="rechercher"><input type="submit" value="Rechercher"><input type="button" onclick="clearForm();" value="Effacer le formulaire"></div>';
		return $html;
	}
	/*This function returns the resultsSet HTML
	 * Here we uses the Tablesorter 2.0 jquery API to to the sorting
	 *  Note: 	Only headings within <thead><th></th> can be clicked to sort
	 *  		Only results within the <tbody> will be sorted
	 *  		Holding on to shift allows multiple sortings
	 *  																	*/
	public function resultInterfaceHTML($searchParams){
			$obj = $this->object;
		if(!empty($searchParams['search'])){
			$results = $obj->search($searchParams['search']);
		}
		$searchparametersValues = array();
		$searchparametersKeys=array();
		$nom = '';
		$statu = '';
		$ref = '';
		$asso = '';
		$mM = '';
		$nom4 = '';
		$preNom4 = '';
		$socPri = '';
		if(!empty($results)){
			$html = '<div id="resultsCount">Votre recherche retourne '.count($results);
		    if(count($results)>1){
		    	$html.=' resultats</div>';
		    }else{
				$html.=' resultat</div>';
			}
		}
		else if(!empty($searchParams['search'])){
			$html = '<div id="resultsCount">Aucun résultat !</div>';
		}
		$tbhtml = '';
		$headers = array("Salon","Société", "RefFiche", "Pays société", "StatuCom", "StatuTech", "SocPrioritaire","AssoCom","Contact","Hall","Stand","Stand Client", "Résultats Client", "Date RDV","Heure RDV","Commentaire");//Init the headers needed for sorting
		$html.= '<div id="resultsInterface">';
		$tbhtml.= '<div id="resultsInterface-hidden">';
		$html.='<table id="resultsInterfaceTbl" class="rstbl">
		<thead>
		<tr>
		';
		$tbhtml.='<table id="resultsInterfaceTbl-hidden" class="rstbl" border="1">
		<thead>
		<tr></tr>
		<tr>
		';
		$count = 0;

	    foreach($headers as $key){
			$tbhtml.='<th class="resultsInterFaceTitle" BGCOLOR="#CCCCCC">'.$key;
			if (FALSE === in_array($key, array('Pays société', 'Stand Client', 'Résultats Client', 'Commentaire'))) {
			    $html.='<th id="'.$key.'-tbl" class="resultsInterFaceTitle" onclick="change(\''.$key.'\',\''.$count.'\',\''.LibUrl::getBaseUrl('img',$this->_language).'\',event)">'.$key;
				if(isset($searchParams['sort'][$key."-".$count])){
					switch($searchParams['sort'][$key."-".$count]){
						case "0":
							$html.='<br/>
							<img id="'.$key.'-up" name="'.$key.'-up" src ='.LibUrl::getBaseUrl('img',$this->_language).'/2ai/fleche-up-a.gif'.'>&nbsp;&nbsp;';
							$html.='&nbsp;&nbsp;
							<img id="'.$key.'-down" name="'.$key.'-down" src ='.LibUrl::getBaseUrl('img',$this->_language).'/2ai/fleche-down.gif'.'>';
						break;
						case "1":
							$html.='<br/>
							<img id="'.$key.'-up" name="'.$key.'-up" src ='.LibUrl::getBaseUrl('img',$this->_language).'/2ai/fleche-up.gif'.'>&nbsp;&nbsp;';
							$html.='&nbsp;&nbsp;
							<img id="'.$key.'-down" name="'.$key.'-down" src ='.LibUrl::getBaseUrl('img',$this->_language).'/2ai/fleche-down-a.gif'.'>';
						break;
					}
				}else{
							$html.='<br/>
							<img id="'.$key.'-up" name="'.$key.'-up" src ='.LibUrl::getBaseUrl('img',$this->_language).'/2ai/fleche-up.gif'.'>&nbsp;&nbsp;';
							$html.='&nbsp;&nbsp;
							<img id="'.$key.'-down" name="'.$key.'-down" src ='.LibUrl::getBaseUrl('img',$this->_language).'/2ai/fleche-down.gif'.'>';
				}
			} else {
			    $html.='<th id="'.$key.'-tbl" class="resultsInterFaceTitle">'.$key;
			}
			$html.='</th>';
			$tbhtml.='</th>';
			$count++;
		}
		$html.='</tr>';
		$tbhtml.='</tr>';
		$refArray = array();
		/*We ensure that search parameters are present before we do our search*/
		if(!empty($searchParams['search'])){
			/*After the resultset were return from the sql request its split into 2 categories,
			 * We pass it into filter function to seperate it into 2 categories
			 * 		Cat 1 : SortOff => Meaning this are the ones that are w/o a salon
			 *              to begin with thus we do not include them into our sort
			 * 		Cat 2 : SortOn => Meaning this are the ones with Salon thus we need to sort them
			 * Sequence will be those w/o salon be place on top*/
			if(!empty($results)){
				$results = $this->filter($results);
				foreach($results as $sortOnOff => $result){
					if($sortOnOff=="sortOff"){
						foreach($result as $ref => $data){
						    $confirm = "";
							$showModif = false;
							$refArray[] = $data['RefFiche'];
							if(isset($data['confirmOK'])&&$data['confirmOK']==0){
								$confirm = "background-color:#FFDDDD;";
							}

							$companyUrlHtml = $this->_buildCompanyUrl($data['RefFiche'], ("-1" == $data['PublicationWeb']), TRUE);
							$companyResultsUrlHtml = $this->_buildCompanyResultsUrl($data['RefFiche'], $data['PWD'], $data['StatuCom'], ("-1" == $data['PublicationWeb']), TRUE);
							$companyUrlCsv = $this->_buildCompanyUrl($data['RefFiche'], ("-1" == $data['PublicationWeb']));
							$companyResultsUrlCsv = $this->_buildCompanyResultsUrl($data['RefFiche'], $data['PWD'], $data['StatuCom'], ("-1" == $data['PublicationWeb']));

							$html.='<tr class="result-row" style="'.$confirm .'">';
							$html.='<td id="rs_salon-'.$ref.'" class="result-cell">';
							$html.='</td>';
							$html.='<td id="rs_societe-'.$ref.'" class="result-cell"><b><a href="#" onclick="newExhibit(\''.$data['RefFiche'].'\');">'.$data['NomSociete'].'</a></b></td>';
							$html.='<td id="rs_reffiche-'.$ref.'" class="result-cell"><b>'.$data['RefFiche'].'</b></td>';
							$html.='<td id="rs_pays-societe-' . $ref . '" class="result-cell"><b>' . $data['paysSociete'] . '</b></td>';
							$html.='<td id="rs_statucom-'.$ref.'" class="result-cell">'.$data['StatuCom'].'</td>';
                                                        $html.='<td id="rs_statutech-'.$ref.'" class="result-cell">'.$data['StatuTech'].'</td>';
							$html.='<td id="rs_socprioritaire-'.$ref.'" class="result-cell">'.$data['SocPrioritaire'].'</td>';
							$html.='<td id="rs_assocom-'.$ref.'" class="result-cell">'.$data['AssoComFr'].'</td>';
							$html.='<td id="rs_contact-'.$ref.'" class="result-cell">'.$data['MrMme4'].' '.$data['Nom4'].' '.$data['Prenom4'].'</td>';
							$html.='<td id="rs_hall-'.$ref.'" class="result-cell">'.$data['hall'].'</td>';
							$html.='<td id="rs_stand-'.$ref.'" class="result-cell">'.$data['stand'].'</td>';
							$html.='<td id="rs_standclient-'.$ref.'" class="result-cell">'. $companyUrlHtml.'</td>';
							$html.='<td id="rs_resultatsclient-'.$ref.'" class="result-cell">'. $companyResultsUrlHtml .'</td>';
							$html.='<td id="rs_dateRDV-'.$ref.'" class="result-cell">&nbsp;</td>';
							$html.='<td id="rs_heureRDV-'.$ref.'" class="result-cell">&nbsp;</td>';
							$html.='<td id="rs_commentaire-'.$ref.'" class="result-cell">&nbsp;</td>';
							$html.='</tr>';

							$tbhtml.='<tr class="result-row">';
							$tbhtml.='<td id="rs_salon" width="200" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">';
							$tbhtml.='</td>';
							$tbhtml.='<td id="rs_societe" width="200" class="result-cell" align="center" valign="middle" style="vertical-align: middle;"><b>'.$data['NomSociete'].'</b></td>';
							$tbhtml.='<td id="rs_fiche" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['RefFiche'].'</td>';
							$tbhtml.='<td id="rs_pays-soc" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['paysSociete'].'</td>';
							$tbhtml.='<td id="rs_statucom" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['StatuCom'].'</td>';
                                                        $tbhtml.='<td id="rs_statutech" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['StatuTech'].'</td>';
							$tbhtml.='<td id="rs_socprioritaire" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['SocPrioritaire'].'</td>';
							$tbhtml.='<td id="rs_assocom" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['AssoComFr'].'</td>';
							$tbhtml.='<td id="rs_contact" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['MrMme4'].' '.$data['Nom4'].' '.$data['PreNom4'].'</td>';
							$tbhtml.='<td id="rs_hall" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['hall'].'</td>';
							$tbhtml.='<td id="rs_stand" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['stand'].'</td>';
							$tbhtml.='<td id="rs_standclient" class="result-cell"align="center" valign="middle" style="vertical-align: middle;">' . $companyUrlCsv . '</td>';
							$tbhtml.='<td id="rs_resultatsclient" class="result-cell"align="center" valign="middle" style="vertical-align: middle;">' . $companyResultsUrlCsv . '</td>';
							$tbhtml.='<td id="rs_dateRDV-'.$ref.'-t" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">&nbsp;</td>';
							$tbhtml.='<td id="rs_heureRDV-'.$ref.'-t" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">&nbsp;</td>';
							$tbhtml.='<td id="rs_commentaire-'.$ref.'-t"  width="200" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">&nbsp;</td>';
							$tbhtml.='</tr>';
						}
						$html.='</thead>';
						$tbhtml.='</thead>';
					}else{
						$html.='<tbody>';
						$tbhtml.='<tbody>';
						foreach($result as $ref => $data){
							$confirm = "";
							$showModif = false;
							$trtDateRDV = "";
							$refArray[] = $data['RefFiche'];
							if(isset($data['confirmOK'])&&$data['confirmOK']==0){
								$confirm = "background-color:#FFDDDD;";
							}
							if(isset($data['dateRDV'])){
								list($y,$m,$d) = preg_split('/[\/.-]/', $data['dateRDV']);
								$trtDateRDV = $d.'/'.$m.'/'.$y;
							}

							$companyUrlHtml = $this->_buildCompanyUrl($data['RefFiche'], ("-1" == $data['PublicationWeb']), TRUE);
							$companyResultsUrlHtml = $this->_buildCompanyResultsUrl($data['RefFiche'], $data['PWD'], $data['StatuCom'], ("-1" == $data['PublicationWeb']), TRUE);
							$companyUrlCsv = $this->_buildCompanyUrl($data['RefFiche'], ("-1" == $data['PublicationWeb']));
							$companyResultsUrlCsv = $this->_buildCompanyResultsUrl($data['RefFiche'], $data['PWD'], $data['StatuCom'], ("-1" == $data['PublicationWeb']));

							$html.='<tr class="result-row" style="'.$confirm.'">';
							$html.='<td id="rs_salon-'.$ref.'" class="result-cell">';
							$html.='<span id="rs_nom-'.$ref.'"><b>'.$data['nom'].'</b></span><br>
										<span id="rs_ville-'.$ref.'">'.$data['paysSalon'].' ('.$data['ville'].')</span><br>
										<span id="rs_dateDebut-'.$ref.'">'.LibDate::simpleTranslatedDate($data['dateDebut'],"Fr").'</span><br>
										<span id="rs_dateFin-'.$ref.'">'.LibDate::simpleTranslatedDate($data['dateFin'],"Fr").'</span>
									</td>';
							$html.='<td id="rs_societe-'.$ref.'" class="result-cell"><b><a href="#" onclick="newExhibit(\''.$data['RefFiche'].'\');">'.$data['NomSociete'].'</a></b></td>';
							$html.='<td id="rs_reffiche-'.$ref.'" class="result-cell"><b>'.$data['RefFiche'].'</b></td>';
							$html.='<td id="rs_pays-societe-' . $ref . '" class="result-cell"><b>' . $data['paysSociete'] . '</b></td>';
							$html.='<td id="rs_statucom-'.$ref.'" class="result-cell">'.$data['StatuCom'].'</td>';
                                                        $html.='<td id="rs_statutech-'.$ref.'" class="result-cell">'.$data['StatuTech'].'</td>';
							$html.='<td id="rs_socprioritaire-'.$ref.'" class="result-cell">'.$data['SocPrioritaire'].'</td>';
							$html.='<td id="rs_assocom-'.$ref.'" class="result-cell">'.$data['AssoComFr'].'</td>';
							$html.='<td id="rs_contact-'.$ref.'" class="result-cell">'.$data['MrMme4'].' '.$data['Nom4'].' '.$data['Prenom4'].'</td>';
							$html.='<td id="rs_hall-'.$ref.'" class="result-cell">'.$data['hall'].'</td>';
							$html.='<td id="rs_stand-'.$ref.'" class="result-cell">'.$data['stand'].'</td>';
							$html.='<td id="rs_standclient-'.$ref.'" class="result-cell">'. $companyUrlHtml . '</td>';
							$html.='<td id="rs_resultatsclient-'.$ref.'" class="result-cell">'. $companyResultsUrlHtml . '</td>';
							$html.='<td id="rs_dateRDV-'.$ref.'" class="result-cell">'.$trtDateRDV.'</td>';
							$html.='<td id="rs_heureRDV-'.$ref.'" class="result-cell">'.$data['heureRDV'].'</td>';
							$html.='<td id="rs_commentaire-'.$ref.'" class="result-cell">';

							$tbhtml.='<tr class="result-row" >';
							$tbhtml.='<td id="rs_salon" width="200" class="result-cell"  align="center" valign="middle" style="vertical-align: middle;">';
							$tbhtml.='<b>'.$data['nom'].'</b><br style="mso-data-placement:same-cell;">
									'.$data['paysSalon'].' ('.$data['ville'].')<br style="mso-data-placement:same-cell;">
									'.LibDate::simpleTranslatedDate($data['dateDebut'],"Fr").'<br style="mso-data-placement:same-cell;">
									'.LibDate::simpleTranslatedDate($data['dateFin'],"Fr").'
								</td>';
							$tbhtml.='<td id="rs_societe" width="200" class="result-cell"  align="center" valign="middle" style="vertical-align: middle;">'.$data['NomSociete'].'</td>';
							$tbhtml.='<td id="rs_fiche" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['RefFiche'].'</td>';
							$tbhtml.='<td id="rs_pays-soc" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['paysSociete'].'</td>';
							$tbhtml.='<td id="rs_statucom" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['StatuCom'].'</td>';
                                                        $tbhtml.='<td id="rs_statutech" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['StatuTech'].'</td>';
							$tbhtml.='<td id="rs_socprioritaire" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['SocPrioritaire'].'</td>';
							$tbhtml.='<td id="rs_assocom" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['AssoComFr'].'</td>';
							$tbhtml.='<td id="rs_contact" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['MrMme4'].' '.$data['Nom4'].' '.$data['PreNom4'].'</td>';
							$tbhtml.='<td id="rs_hall" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['hall'].'</td>';
							$tbhtml.='<td id="rs_stand" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['stand'].'</td>';
							$tbhtml.='<td id="rs_standclient" class="result-cell"align="center" valign="middle" style="vertical-align: middle;">' . $companyUrlCsv . '</td>';
							$tbhtml.='<td id="rs_resultatsclient" class="result-cell"align="center" valign="middle" style="vertical-align: middle;">'. $companyResultsUrlCsv . '</td>';
							$tbhtml.='<td id="rs_dateRDV-'.$ref.'-t" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$trtDateRDV.'</td>';
							$tbhtml.='<td id="rs_heureRDV-'.$ref.'-t" class="result-cell" align="center" valign="middle" style="vertical-align: middle;">'.$data['heureRDV'].'</td>';
							$tbhtml.='<td id="rs_commentaire" class="result-cell" width="200" align="center" valign="middle" style="vertical-align: middle;">';
							$display = 'none';
							if(isset($data['telephone'])||isset($data['commentaire'])||isset($data['dateRDV'])||isset($data['commentaire'])||isset($data['heureRDV'])){
							$showModif = true;
							}
								$tel = '';
								if(isset($data['telephone']) && $data['telephone']!=""){
									$display = 'block';
									$tel = 'Tel :';
								}
								$html.='<span id="rs_telephone-'.$ref.'" style="display:'.$display.'">Tel :'.$data['telephone'].'</span>';
								$tbhtml.='<span id="rs_telephone-'.$ref.'-t" style="display:'.$display.'">'.$tel.$data['telephone'].'</span>';

							$html.='<br>';
							$html.= '<div id="rscommentaire-'.$ref.'">' . mb_substr($data['commentaire'], 0, 60, PROJECT_CHARSET) . '</div>';

							$tbHtml.='<br style="mso-data-placement:same-cell;">';
							$tbhtml.= '<div id="rscommentaire-'.$ref.'-t">' . mb_substr($data['commentaire'], 0, 60, PROJECT_CHARSET).'</div>';
							if($showModif){
								$html.='<br/><div style="float:right;"><button id="rdv_change-'.$ref.'" onclick="runAjax(\'modifTable\',\''.$data['idsalonparticipation'].'\',\''.$ref.'\');">Modifier</button></div>';
							}else{
								$html.='<br/><div style="float:right;"><button id="rdv_change-'.$ref.'" onclick="runAjax(\'modifTable\',\''.$data['idsalonparticipation'].'\',\''.$ref.'\');">Ajout</button></div>';
							}
							$html.='</td></tr>';
							$tbhtml.='</td></tr>';
						}
						$html.='</tbody>';
						$tbhtml.= '</tbody>';
					}//if not sortOFF
				}
			}
		}else{
			$html.='</thead>';
			$tbhtml.='</thead>';
		}
		$html.='</table>';
		$html.='</div>';
		$tbhtml.='</table>';
		$tbhtml.='</div>';
		/*This part handles the export to PDFs and Excel, it will only be display when there is at least one RefFiche*/
		if(!empty($refArray)){
		$html.='<div id="exportContainer">
		<br/>
				<table width="100%">
					<tr>
						<td colspan="5" align="right">
						<form method="post" action="salonPDF.php" id="pdfExporter" name="pdfExporter"';

		// LIMIT THE TOTAL PAGES OF PDF TO BE EXPORTED
		// DEFAULT: 100
		// MSG: L\'impression des fiches salon se limite à 100 fiches. Vous venez de dépasser ce nombre. Voulez-vous continuer l\'impression du PDF ou Annuler ?)");"';
		$LIMIT_PAGES = 100;

		if (count($refArray) > $LIMIT_PAGES)
		{
			// Add Javascript Alert
			$html.= "onSubmit=\"return confirm('L\'impression des fiches salon se limite à ".$LIMIT_PAGES." fiches. Vous venez de dépasser ce nombre. Voulez-vous continuer l\'impression du PDF ou Annuler?');\"";

			// Slice the 1st $LIMIT_PAGES elements of $refArray
			$refArray = array_slice($refArray, 0, $LIMIT_PAGES);

		}

		$html.= '>
			<input type="hidden" id="RefFicheList" name="RefFicheList" value="'.implode('|',$refArray).'">
			<input type="submit" value="Imprimer fiches salon" ';

	     $sortlistArray = array();
			 foreach($searchParams['sort'] as $key=>$value){
			 		$keyArray = explode("-",$key);
			 		$sortlistArray[] = '['.$keyArray[1].','.$value.']';
			 	};
		$html.='>&nbsp;&nbsp;
						</form>
					</td>
					<td colspan="5">
						<form method="post" action="salonExcel.php" id="excelExporter" name="excelExporter" onsubmit="return setValue();">
						<input type="hidden" id="contents-excel" name="contents-excel" value="">
						<input type="hidden" id="excel-sortorder" name="excel-sortorder" value="'.implode(",", $sortlistArray).'">
						<input type="submit" id="excel-submit" value="Exporter les résultats">&nbsp;&nbsp;
						</form>
						</td>
				</tr>
			</table>

				<div id="exporter-left">

					</form>
				</div>
			</div>';
		}
		return $html.$tbhtml;
	}
	/*This function will returns the options for the dropdown list, arguement for the the type is needed
	 *Selected will be optional depends whether we have current value selected or not
	 *We will call upon our sql request class to return the result set*/
	protected function getCriterias($type,$selected="",$obj){
        $options = '';
		switch($type){
			case "pays":
				$res = $obj->getCriteriasResult("pays");
				if($res){
					while($row = mysql_fetch_assoc($res)){
						if(!empty($selected) && $selected==$row['pays'])
						    $options.='<option  selected="selected" id="pays-'.$row['pays'].'" value="'.$row['pays'].'">'.$row['C_Fr'].'</option>';
						else
						    $options.='<option id="pays-'.$row['pays'].'" value="'.$row['pays'].'">'.$row['C_Fr'].'</option>';
					}
				}
			break;
			case "catDef":
				$res = $obj->getCriteriasResult('catDef');
				if (FALSE !== $res) {
					while ($row = mysql_fetch_assoc($res)) {
						if (FALSE === empty($selected) && $selected === $row['ID']) {
                            $options.='<option selected="selected" id="catDef-'.$row['ID'].'" value="'.$row['ID'].'">'.$row['CatFr'].'</option>';
                        } else {
						    $options.='<option id="catDef-'.$row['ID'].'" value="'.$row['ID'].'">'.$row['CatFr'].'</option>';
                        }
					}
				}
			break;
			case "date":
				$res = $obj->getCriteriasResult("date");
				if($res){
					while($row = mysql_fetch_assoc($res)){
						if($row['M']<10){
								$o = '0'.$row['M'];
							}else{
								$o = $row['M'];
							}
							$str = $row['Y'].'-'.$o;
							if(!empty($selected) && $selected==$str){
								$options.= '<option selected="selected" id="dateDebut-'.$str.'" value="'.$str.'">'.LibDate::getTranslatedMonth($row['M'],"Fr").' '.$row['Y'].'</option>';
							}else{
								$options.= '<option id="dateDebut-'.$str.'" value="'.$str.'">'.LibDate::getTranslatedMonth($row['M'],"Fr").' '.$row['Y'].'</option>';
							}
					}
				}
			break;
			case "socPrioritaire":
				$aArray = array("I","V","P","N");
				foreach($aArray as $key){
					if(!empty($selected) && $selected==$key)
					$options.='<option selected="selected" id="socPrioritaire-'.$key.'" value="'.$key.'">'.$key.'</option>';
					else
					$options.='<option id="socPrioritaire-'.$key.'" value="'.$key.'">'.$key.'</option>';
				}
			break;
                        case "statucom":
                                $aArray = array('Tous', 'Abandon', 'Abonné', 'Dégradé', 'DégradéDéfinitif', 'Essai', 'EssaiPayant', 'Retiré', '---');
                                foreach($aArray as $key){
                                    if(!empty($selected) && in_array($key, $selected)) {
                                        $options.='<option selected="selected" id="statucom-'.$key.'" value="'.$key.'">'.$key.'</option>';
                                    } else {
                                        $options.='<option id="statucom-'.$key.'" value="'.$key.'">'.$key.'</option>';
                                    }
                                }
                        break;
                        case "statutech":
                                $aArray = array('Tous', '---', '------', 'A définir', 'A définir - PR4', 'A définir - PR5', 'A définir - PR6',
                                    'A définir - PR7', 'A juger - Revendeurs', 'A mettre en ligne', 'A outsourcer', 'En attente', 'En créa-client',
                                    'Faire + tard', 'Interessant', 'Pas à faire');
                                foreach($aArray as $key){
                                    if(!empty($selected) && in_array($key, $selected)) {
                                            $options.='<option selected="selected" id="statutech-'.$key.'" value="'.$key.'">'.$key.'</option>';
                                        }
                                        else {
                                            $options.='<option id="statucom-'.$key.'" value="'.$key.'">'.$key.'</option>';
                                        }
                                }
                        break;
			case "commercial":
				$res = $obj->getCriteriasResult("commercial");
				if($res){
					while($row = mysql_fetch_assoc($res)){
						if(!empty($selected) && $selected==$row['ID'])
						$options.= '<option selected="selected" id="commercial-'.$row['ID'].'" value="'.$row['ID'].'">'.$row['ID'].'</option>';
						else
						$options.= '<option id="commercial-'.$row['ID'].'" value="'.$row['ID'].'">'.$row['ID'].'</option>';
					}
				}
		}
		return $options;
	}
	/*Here we treat the parameters that send to our main page before passing it to our sql request for processing
	 * We split the parameters into 3 category
	 * 		1 : Search => This contain an array of search parameters enter by the users
	 * 		2 : Modif => This contain an array of Modify or Add paremeters when user add or modify a RDV
	 * 		3 : Sort => This contain array of sort criterias define by users so that on next result set will be sorted according to this
	 * In future if there is more category to be treated simply define a new variable and append the array keys to it and add it to $argArray
     */
	public function setParams($arg=array()){
		$searchParams = array();
		if(empty($arg))
		 return false;
		 //Create a set of arguements we need the rest we discard
		 $modif = array("dateRDV","heureRDV","telephone","commentaire","idsalonparticipation");
		 $search = array("salon","hall","nomSociete","refFiche","paysSalon","dateDebut","socPrioritaire", "paysSociete", "statucom", "statutech","commercial","rdv","unique", 'catDef');
		 $sort = array("Salon-0","Société-1", "RefFiche-2","StatuCom-4", "StatuTech-5", "SocPrioritaire-6", "AssoCom-7","Contact-8","Hall-9","Stand-10","Date RDV-11","Heure RDV-12");
		 $sortOrder = array("sortOrder");
		 $argArray = array("search"=>$search,"modif"=>$modif,"sort"=>$sort,"sortOrder"=>$sortOrder);
		 foreach($argArray as $title=>$items){
		 	foreach($items as $values){
		 		foreach($arg as $key=>$val){
		 			if($key==$values&&$val!=""){
		 				$searchParams[$title][$values] = $arg[$key];
		 			}
		 		}
		 	}
		 }
		 if(!empty($searchParams['sortOrder'])){
		 	$searchParams = $this->sortOrder($searchParams);
		 }
		return $searchParams;
	}
	private function sortOrder($searchParams){
		$sortArray = array();
		$sortOrderArray = explode("-",$searchParams['sortOrder']['sortOrder']);
		$sort = array("Salon-0","Société-1", "RefFiche-2","StatuCom-4", "StatuTech-5", "SocPrioritaire-6", "AssoCom-7","Contact-8","Hall-9","Stand-10","Date RDV-11","Heure RDV-12");
		for($j=0;$j<count($sortOrderArray);$j++){
			$sortArray[$sort[$sortOrderArray[$j]]] = $searchParams['sort'][$sort[$sortOrderArray[$j]]];
		}
		$searchParams['sort'] = $sortArray;
		return $searchParams;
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

    /**
     * Construit et rend les url à afficher dans l'interface.
     *
     * @param integer $companyId   ID de l'annonceur.
     * @param boolean $isOnline    Définit si la société est en ligne ou pas.
     * @param boolean $withHtmlTag Définit si le lien html doit être écrit (selon resultat html ou export csv).
     *
     * @return string
     */
    private function _buildCompanyUrl($companyId, $isOnline, $withHtmlTag = FALSE)
    {
        if (FALSE === $isOnline) {
            return NULL;
        }

        $urlTool = Application::getCurrentUrlTool();
        $url = $urlTool->getFullUrl('standListOtherProduct', array('s' => $companyId, 'origin' => 'ViewHeaderStand'));

        if (TRUE === $withHtmlTag) {
            return '<a href="' . $url . '">' . $url . '</a>';
        }

        return $url;
    }

    /**
     * Construit et rend les url à afficher dans l'interface.
     *
     * @param integer $companyId ID de l'annonceur.
     * @param string  $pwd       Password de l'annonceur.
     * @param string  $comStatus Statut Com de la société.
     * @param boolean $isOnline  Définit si la société est en ligne ou pas.
     * @param boolean $withHtmlTag Définit si le lien html doit être écrit (selon resultat html ou export csv).
     *
     * @return string
     */
    private function _buildCompanyResultsUrl($companyId, $pwd, $comStatus, $isOnline, $withHtmlTag = FALSE)
    {
        // Statut com attentus pour l'interface client.
        $comStatusExpected = array('Abonné', 'Essai', 'EssaiPayant');
        if (TRUE === in_array($comStatus, $comStatusExpected) && TRUE === $isOnline) {
            $urlParameters = '?s=' . $companyId . '&w=' . $pwd;
        } else {
            // Pour tous les autres statut, on redirige vers l'interface commerciale.
            $urlParameters = '?companyId=' . $companyId;
        }

        $urlParameters .= '&lang=' . strtolower(Application::getLanguage());

        $url = 'https://' . make_url_site('En', 'secure') . '/statsco-backoffice/views/level1.xhtml' . $urlParameters;

        if (TRUE === $withHtmlTag) {
            return '<a href="' . $url . '">' . $url . '</a>';
        }

        return $url;
    }
}
