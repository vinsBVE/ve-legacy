<?php
include_once("/home/dirind/www/".$SITE_NAME."/private/geshi/geshi.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/CatSousCat.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/Country.fun.php");

/**
 * Retourne le code HTML de la div de visualisation de la requête SQL
 * @param unknown_type $objSimuleTitle
 * @param string $req la requête à afficher
 * @return string le code HTML
 */
function getDivOption($objSimuleTitle, $req){
	$geshi = new GeSHi($req, 'sql');
	$txt = $geshi->parse_code();
	return '<div '.$objSimuleTitle->getMouseFunctions($txt, 1100).' class="options">Voir la requete</div>';
}

/**
 * Retourne l'entête du tableau de résultat HTML
 * @param bool $interfaceAdmin
 * @param array $tabOutsourceursDisponibles
 * @param string $filtreActuel
 * @param array $tabStatuComDisponibles
 * @param string $filtreStatucomActuel
 * @param array $tabStatuTechDisponibles
 * @param string $filtreStatutechActuel
 * @param array $tabAssoTechDisponibles
 * @param string $filtreAssoTech
 * @param array $tabCatDefSiteDisponibles
 * @param string $filtreCatDefSite
 * @param array $tabdossierDisponibles
 * @param string $filtredossier
 * @param array $tabTravailDisponibles
 * @param string $filtreTravail
 * @param array $tabIVPNDisponibles
 * @param string $filtreIVPN
 * @return string le code HTML
 */
function getEntete($interfaceAdmin, $tabOutsourceursDisponibles, $filtreActuel, $tabStatuComDisponibles, $filtreStatucomActuel,$tabStatuTechDisponibles, $filtreStatutechActuel, $tabAssoTechDisponibles, $filtreAssoTech, $tabCatDefSiteDisponibles, $filtreCatDefSite, $tabdossierDisponibles, $filtredossier, $tabTravailDisponibles, $filtreTravail, $tabIVPNDisponibles, $filtreIVPN, $tab_helpzone){
	global $SITE_ID;
	$bAfficheHelp = false;
    if ((isset($tab_helpzone)) && (count($tab_helpzone)==20)) $bAfficheHelp = true;
	$imgUp = '/images_'.$SITE_ID.'/2ai/bullet_arrow_up.png';
	$imgDown = '/images_'.$SITE_ID.'/2ai/bullet_arrow_down.png';
	//$title1 = 'Cases ROUGES affichées en premier';
	//$title2 = 'Cases VERTES affichées en premier';
	$out = '
		<tr align="center">
		    <td class="tdEntete" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[0]->InTheBalise();
	$out .= '>
                Travail<br/><br/>
                '.getSelect('Travail', $filtreTravail, $tabTravailDisponibles).'
			</td>
			<td class="tdEntete" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[1]->InTheBalise();
	$out .= '>
				Soc<br/><br/>
				<img 	id="sensRefFicheUp"
						src="'.$imgUp.'"
						title="Ordre DECROISSANT"
                        alt="tri colonne ordre decroissant"
						onclick="valide(\'RefFiche DESC\');"/>
				<img 	id="sensRefFicheDown"
						src="'.$imgDown.'"
						title="Ordre CROISSANT"
                        alt="tri colonne ordre croissant"
						onclick="valide(\'RefFiche ASC\');"/>
			</td>
            <td class="tdEntete" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[2]->InTheBalise();
	$out .= '>
                Infos<br/><br/><br/>
			</td>
            <td class="tdEntete" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[3]->InTheBalise();
	$out .= '>
				Statut commercial<br/><br/>
				'.getFiltreStatuCom($filtreStatucomActuel, $tabStatuComDisponibles).'
            </td>
            <td class="tdEntete" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[4]->InTheBalise();
	$out .= '>
                IVPN<br/><br/>
                '.getSelect('IVPN', $filtreIVPN, $tabIVPNDisponibles).'
			</td>
            <td class="tdEntete" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[5]->InTheBalise();
	$out .= '>
                MAJ<br/><br/>
                <img 	id="sensMajUp"
						src="'.$imgUp.'"
						title="Ordre DECROISSANT"
                        alt="tri colonne ordre decroissant"
						onclick="valide(\'MAJ DESC\');"/>
				<img 	id="sensMajDown"
						src="'.$imgDown.'"
						title="Ordre CROISSANT"
                        alt="tri colonne ordre croissant"
						onclick="valide(\'MAJ ASC\');"/>
			</td>
			<td class="tdEntete" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[6]->InTheBalise();
	$out .= '>
				Statut Tech.<br/><br/>
				'.getSelect('StatuTech', $filtreStatutechActuel, $tabStatuTechDisponibles).'
		    </td>
 			<td class="tdEntete" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[7]->InTheBalise();
	$out .= '>
				AssoCat<br/><br/>
				'.getSelect('AssoTech', $filtreAssoTech, $tabAssoTechDisponibles).'
			</td>
			<td class="tdEntete" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[8]->InTheBalise();
	$out .= '>
				CatDefSite<br/><br/>
				'.getSelect('CatDefSite', $filtreCatDefSite, $tabCatDefSiteDisponibles, 'getCatSousCatName').'
			</td>
			<td class="tdEntete" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[9]->InTheBalise();
	$out .= '>
				dossier<br/><br/>
				'.getSelect('dossier', $filtredossier, $tabdossierDisponibles).'
			</td>
			<td class="tdEntete petiteColone" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[10]->InTheBalise();
	$out .= '>
				Nb IDP Lien<br/>
				<img 	id="sensIDPUp"
						src="'.$imgUp.'"
						title="'.$title1.'"
                        alt="tri colonne ordre decroissant"
						onclick="valide(\'NbDeIDP DESC\');" />
				<img 	id="sensIDPDown"
						src="'.$imgDown.'"
						title="'.$title2.'"
                        alt="tri colonne ordre croissant"
						onclick="valide(\'NbDeIDP ASC\');" />
			</td>
			<td class="tdEntete petiteColone" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[11]->InTheBalise();
	$out .= '>
				Nb IDP Texte<br/>
				<img 	id="sensIDPTxtUp"
						src="'.$imgUp.'"
						title="'.$title1.'"
                        alt="tri colonne ordre decroissant"
						onclick="valide(\'NbDeIDPTxt DESC\');" />
				<img 	id="sensIDPTxtDown"
						src="'.$imgDown.'"
						title="'.$title2.'"
                        alt="tri colonne ordre croissant"
						onclick="valide(\'NbDeIDPTxt ASC\');" />
			</td>
			<td class="tdEntete petiteColone" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[12]->InTheBalise();
	$out .= '>
				Nb PDF<br/>
				<img 	id="sensPDFUp"
						src="'.$imgUp.'"
						title="'.$title1.'"
                        alt="tri colonne ordre decroissant"
						onclick="valide(\'NbDePDF DESC\');" />
				<img 	id="sensPDFDown"
						src="'.$imgDown.'"
						title="'.$title2.'"
                        alt="tri colonne ordre croissant"
						onclick="valide(\'NbDePDF ASC\');" />
			</td>
			<td class="tdEntete petiteColone" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[13]->InTheBalise();
	$out .= '>
				Nb Video<br/>
				<img 	id="sensVideoUp"
						src="'.$imgUp.'"
						title="'.$title1.'"
                        alt="tri colonne ordre decroissant"
						onclick="valide(\'NbDeVideo DESC\');" />
				<img 	id="sensVideoDown"
						src="'.$imgDown.'"
						title="'.$title2.'"
                        alt="tri colonne ordre croissant"
						onclick="valide(\'NbDeVideo ASC\');" />
			</td>
			<td class="tdEntete petiteColone" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[14]->InTheBalise();
	$out .= '>
                Nb Gima<br/>
                <img    id="sensGIMUp"
                        src="'.$imgUp.'"
                        title="'.$title1.'"
                        alt="tri colonne ordre decroissant"
                        onclick="valide(\'NbGrandePhoto DESC\');" />
                <img    id="sensGIMDown"
                        src="'.$imgDown.'"
                        title="'.$title2.'"
                        alt="tri colonne ordre croissant"
                        onclick="valide(\'NbGrandePhoto ASC\');" />
            </td>';
	if($interfaceAdmin){
		$out.= '
			<td class="tdEntete" ';
	if ($bAfficheHelp) $out .= $tab_helpzone[19]->InTheBalise();
	$out .= '>
				OutSourceur associé<br/>
				'.getFiltreOutsourceur($filtreActuel, $tabOutsourceursDisponibles).'
			</td>';
	}
	$out.= '
        </tr>';
	return $out;
}

/**
 * Retourne une ligne du tableau de résultat HTML
 * @param array $lig tableau contenant les infos à afficher sur la ligne
 * @param bool $interfaceAdmin
 * @param unknown_type $objSimuleTitle
 * @param unknown_type $nbIdpCorrect
 * @return string le code HTML
 */
function getLigne($lig, $interfaceAdmin, $objSimuleTitle, $nbIdpCorrect,$flag){
	$classGrandePhoto = $classVideo = $classIdpTxt = $classIdpLien = $classPdf = $classOu = $classContact = 'tdListeBlue';
	$pbs = array();
	if($lig['problemeIDPLien'] == '1'){
		$pbs[] = 'Pas assez d\'<b>IDP Lien</b> (il en faudrait au minimum <b>'.ceil($nbIdpCorrect).'</b>)';
		$classIdpLien = 'tdListeGrey';
	}else if($lig['problemeIDPLien'] == '2'){
		$pbs[] = 'Pas assez d\'<b>IDP Lien</b> (il en faudrait au minimum <b>'.ceil($nbIdpCorrect).'</b>)<br/>et ServiceImpossibleIDP vide ou trop ancien';
		$classIdpLien = 'tdListeRed';
	}
	if($lig['problemeIDPTexte'] == '1'){
		$pbs[] = 'Pas assez d\'<b>IDP Texte</b> (il en faudrait au minimum <b>'.ceil($nbIdpCorrect).'</b>)';
		$classIdpTxt = 'tdListeGrey';
	}else if($lig['problemeIDPTexte'] == '2'){
		$pbs[] = 'Pas assez d\'<b>IDP Texte</b> (il en faudrait au minimum <b>'.ceil($nbIdpCorrect).'</b>)<br/>et ServiceImpossibleIDP vide ou trop ancien';
		$classIdpTxt = 'tdListeRed';
	}
	if($lig['problemePDF'] == '1'){
		$pbs[] = 'Pas de <b>PDF</b>';
		$classPdf = 'tdListeGrey';
	}else if($lig['problemePDF'] == '2'){
		$pbs[] = 'Pas de <b>PDF</b><br/>et ServiceImpossiblePDF vide ou trop ancien';
		$classPdf = 'tdListeRed';
	}
	if($lig['problemeVIDEO'] == '1'){
		$pbs[] = 'Pas de <b>video</b>';
		$classVideo = 'tdListeGrey';
	}else if($lig['problemeVIDEO'] == '2'){
		$pbs[] = 'Pas de <b>video</b><br/>et ServiceImpossibleVIDEO vide ou trop ancien';
		$classVideo = 'tdListeRed';
	}
    if($lig['problemeGrandePhoto'] == '1'){
        $pbs[] = 'Nb grande photos('.$lig['NbGrandePhoto'].') < 50% du nombre de produits ('.$lig['NbDeProd'].')';
        $classGrandePhoto = 'tdListeGrey';
    }else if($lig['problemeGrandePhoto'] == '2'){
		$pbs[] = 'Nb grande photos('.$lig['NbGrandePhoto'].') < 50% du nombre de produits ('.$lig['NbDeProd'].') et ServiceImpossibleGIMA est NULL ou trop ancien';
		$classGrandePhoto = 'tdListeRed';
	}
	$liProbleme='';
	if(count($pbs)>0){
		$liProbleme.= '<ul class="ulErreur">';
		foreach($pbs as $pb) $liProbleme.= '<li>'.$pb.'</li>';
		$liProbleme.= '</ul>';
	}
	$showDateMAJ = false;
	if($lig['flags']['showDateMAJ']===true){
	    $showDateMAJ = true;
	}
	//Ticket #3367
	$tabZoneGeo = explode (";",$lig['ListeZoneGeo']);
	$liZoneGeo = "";
	for($i=0;$i<count($tabZoneGeo)/3;$i++) {
		if(!empty($tabZoneGeo[3*$i+1])) {
		    $liZoneGeo .= "<li>Zone geo ".$tabZoneGeo[3*$i+1]."</li>";
		}
	}
	$liInfos = '<ul class="ulErreur">
                   '.$liZoneGeo.'
                   <li>FabriRevend: '.$lig['FabriRevend'].'</li>
                   <li>RefPaysMM: '.getFullCountryName((int)($lig['RefPaysMM']),"Fr").'</li>
                </ul>';

	$oc1 = 'onclick="var w = window.open(\''.str_replace("&","&amp;",$lig['urlFiche']).'\'); w.focus();" style="cursor:pointer;"';
	$oc2 = 'onclick="var w = window.open(\''.str_replace("&","&amp;",$lig['urlDemande']).'&amp;autoOpenDemOu=1\'); w.focus();" style="cursor:pointer;"';
	$oc3 = 'onclick="var w = window.open(\''.str_replace("&","&amp;",$lig['urlDemande']).'&amp;autoOpenDemTel=1\'); w.focus();" style="cursor:pointer;"';

    $out = '
		<tr	class="trListe '.($flag%2=='1'?'dark':'light').'">
		    <td>'.$lig['Travail'].'</td>
			<td
				'.$oc1.'
				'.$objSimuleTitle->getMouseFunctions($liProbleme, false, false).'>
				<u>'.$lig['RefFiche'].'</u>
			</td>
			<td '.$objSimuleTitle->getMouseFunctions($liInfos, false, false).'>info</td>
			<td>'.$lig['StatuCom'].'</td>
			<td>'.$lig['IVPN'].'</td>
			<td STYLE="white-space:nowrap;">'.$lig['MAJ'].'</td>
			<td>'.$lig['StatuTech'].'</td>
			<td>'.$lig['AssoTech'].'</td>
			<td>'.getCatSousCatName($lig['CatDefSite'],'Fr').'</td>
			<td>'.$lig['dossier'].'</td>
			<td class="'.$classIdpLien.'" title="Nb : '.$lig['NbDeIDP'].', date service impossible:'.$lig['ServiceImpossibleIDPLien'].'">
				'.$lig['NbDeIDP'].'
		    </td>
			<td class="'.$classIdpTxt.'" title="Nb : '.$lig['NbDeIDPTxt'].', date service impossible:'.$lig['ServiceImpossibleIDPTexte'].'">
				'.$lig['NbDeIDPTxt'].'
		    </td>
			<td class="'.$classPdf.'" title="Nb : '.$lig['NbDePDF'].', date service impossible:'.$lig['ServiceImpossiblePDF'].'">
				'.$lig['NbDePDF'].'
			</td>
			<td class="'.$classVideo.'" title="Nb : '.$lig['NbDeVideo'].', date service impossible:'.$lig['ServiceImpossibleVideo'].'">
				'.$lig['NbDeVideo'].'
			</td>
			<td class="'.$classGrandePhoto.'" title="nbGrandePhoto: '.$lig['NbGrandePhoto'].', date service impossible:'.$lig['ServiceImpossibleGima'].'">
                '.$lig['NbGrandePhoto'].'
            </td>
            ';
	if($interfaceAdmin){
		$color = $lig['IdSignatureVE'] ? 'background-color:green;' : '';
		$out.= '
			<td style="'.$color.'">
				'.getSelectOutsourceur($lig['IdSignatureVE'], $lig['RefFiche']).'
			</td>';
	}
	$out.= '
		</tr>';
	return $out;
}

/**
 * Retourne le bloc HTML supplémentaire en mode admin
 * @param $tabTravailParOutsourceur un tableau dont les clés sont les noms des outsourceurs, les valeurs sont des tableaux dont les clés sont les types de travail
 * (crea, MAJ et contenu) et les valeurs le nombre de fois qu'une fiche de ce type a été affectée à l'outsourceur
 * @return string le code HTML
 */
function getSupplementInterfaceAdmin($tabTravailParOutsourceur,$tabArrayMAJ,$helpzone=null,$helpzone5=null,$helpzone6=null){
	$out = '';
	$out.= getDivAssociationGlobale($helpzone5,$helpzone6);
	$out.= getListeUrl($tabTravailParOutsourceur,$tabArrayMAJ,$helpzone);
	return $out;
}

/**
 * Retourne le code HTML du bloc d'association Globale/Totale
 * @return string le code HTML
 */
function getDivAssociationGlobale($helpzone5,$helpzone6){
	$out = '
	<div id="menu">
		<div class="menuItem" '.(isset($helpzone6)?$helpzone6->InTheBalise():'').'style="position:relative;margin-bottom:3px;padding:4px;">
			<b>Associer les fiches <span style="color:orange;" title="Affecte uniquement la page affichée actuellement">en fonction des filtres</span> à </b>'.getSelectPourAssocGlobale().'
		</div></div>';
			return $out;
}

/**
 * Retourne la liste des Urls permattant d'accéder à l'interface de chaque OutSourceurs
 * @param $tabTravailParOutsourceur un tableau dont les clés sont les noms des outsourceurs, les valeurs sont des tableaux dont les clés sont les types de travail
 * (crea, MAJ et contenu) et les valeurs le nombre de fois qu'une fiche de ce type a été affectée à l'outsourceur
 * @return array
 */
function getListeUrl($tabTravailParOutsourceur,$tabArrayMAJ,$helpzone=null){
	$html='<center>
		   <div align="center" ';
		   if (isset($helpzone)) $html.=$helpzone->InTheBalise(). 'style="width:460px;"';
	$html.='>';
	$tab = getListeOutsourceur();
	$html.='<table class="tabListe" cellspacing="1">
			<tr class="trListe">
    			<td style="text-align: center">
    			<b>&nbsp;Outsourceur&nbsp;</b></td>
    			<td><b>&nbsp;Créa&nbsp;</b></td>
    			<td><b>&nbsp;MAJ&nbsp;</b></td>
    			<td><b>&nbsp;Polyvalence&nbsp;</b></td>
    			<td><b>&nbsp;TOTAL Créa +MAJ&nbsp;</b></td>
    			<td><b>&nbsp;Contenu&nbsp;</b></td>
			</tr>';
	foreach($tab as $outsrc) {

	    $crea = (int)$tabTravailParOutsourceur[$outsrc]['Créa'];
	    $maj = (int)$tabTravailParOutsourceur[$outsrc]['MAJ Full'] + (int)$tabTravailParOutsourceur[$outsrc]['MAJ'];
	    $majs = (int)$tabTravailParOutsourceur[$outsrc]['MAJ Scdr Full'] + (int)$tabTravailParOutsourceur[$outsrc]['MAJ Scdr'] - 10 ;
	    if (0 > $majs ) { $majs = 0; }
	    $total = $majs + $maj + $crea;
	    $contenu = (int)$tabTravailParOutsourceur[$outsrc]['Contenu'];

		$html.='<tr class="trListe">';
		$lienOutSrc='https://'.make_url_site().'/restricted/listeOutSourceurs.php?filtreOutsourceur='.$outsrc;
		$html.='<td style="text-align: right"><a target="_blank" href="'.$lienOutSrc.'">'.$outsrc.'</a></td>';
        $html.='<td style="text-align: center">'. $crea .'</td>';
        $html.='<td style="text-align: center">'. $maj .'</td>';
        $html.='<td style="text-align: center">'. $majs .'</td>';
        $html.='<td style="text-align: center">'. $total .'</td>';
        $html.='<td style="text-align: center">'. $contenu .'</td>';
        $html.='</tr>';
	}
    $html.='</table></div>';
    $html.='</center>';

    return($html);
}

/**
 * list of actives outsourceurs
 * @return array
 */
function getListeOutsourceur(){
	static $liste = NULL;

	if($liste==NULL) {
		$liste = array();
		$req = "SELECT ID FROM common.SignatureVE WHERE Profil='outsourcing' AND Charge".mb_strtoupper(Application::getSiteId(), PROJECT_CHARSET).">0 AND IsAnActiveUser!=0 ORDER BY ID asc;";

		$res = mysql_load_balanced_query($req);
		while($lig = mysql_fetch_assoc($res)){
			$liste[] = $lig['ID'];
		}
	}
	return $liste;
}

/**
 * Retourne le code HTML du selecteur d'OutSourceur
 * @param int $idActuel
 * @param int $refSociete
 * @return string le code HTML
 */
function getSelectOutsourceur($idActuel, $refSociete){
	$liste = getListeOutsourceur();
	if(count($liste)>0){
		$out = '
		<select class="selectIdOutSourceur" name="idOutsourceur" onchange="enregistreOutsourceur(this, \''.$refSociete.'\', this.parentNode)">
			<option value="aucun" '.( !$idActuel ? 'selected="selected"' : '').'> '.SELECT_VIDE.' </option>';
		foreach($liste as $outsourceur){
			$out.='
			<option value="'.$outsourceur.'" '.( $outsourceur==$idActuel ? 'selected="selected"' : '').'>'.$outsourceur.'</option>';
		}
		$out.='
		</select>';
	}
	else{
		$out = 'Erreur: aucun outsourceur trouvé';
	}
	return $out;
}

/**
 * Retourne le code HTML du filtre de OutSourceur
 * @param string $filtreActuel l'OutSourceur sélectionné
 * @param array $liste la liste des OutSourceurs sélectionnables
 * @return string le code HTML
 */
function getFiltreOutsourceur($filtreActuel, $liste){
	ksort($liste);
	if(count($liste)>0){
		$out = '
		<select onchange="document.formulaireRequete.filtreOutsourceur.value = this.value; document.formulaireRequete.pageActuelle.value = \'1\'; document.formulaireRequete.submit();">
			<option value="" '.( !$filtreActuel ? 'selected="selected"' : '').'>Tous</option>';
		foreach($liste as $outsourceur=>$nb){
			$out.='
			<option value="'.$outsourceur.'" '.( $outsourceur==$filtreActuel ? 'selected="selected"' : '').'>'.$outsourceur.' ('.$nb.')</option>';
		}
		$out.= '
		</select>';
	}
	else{
		$out = 'Erreur: aucun outsourceur trouvé';
	}
	return $out;
}

/**
 * Retourne le code HTML du filtre de StatuCom
 * @param string $filtreStatucomActuel le StatuCom sélectionné
 * @param array $liste la liste des StatuComs sélectionnables
 * @return string le code HTML
 */
function getFiltreStatuCom($filtreStatucomActuel, $liste){
	if(count($liste)>0){
		$out = '
		<select onchange="document.formulaireRequete.filtreStatuCom.value = this.value; document.formulaireRequete.pageActuelle.value = \'1\'; document.formulaireRequete.submit();">
			<option value="" '.( !$filtreStatucomActuel ? 'selected="selected"' : '').'>Tous</option>';
		foreach($liste as $statuCom=>$nb){
			$out.='
			<option value="'.$statuCom.'" '.( $statuCom==$filtreStatucomActuel ? 'selected="selected"' : '').'>'.$statuCom.' ('.$nb.')</option>';
		}
		$out.= '
		</select>';
	}
	else{
		$out = 'Aucun StatuCom significatif trouvé';
	}
	return $out;
}

/**
 * Retourne le code HTML des filtres
 * @param string $nom
 * @param string $filtreActuel la valeur sélectionnée
 * @param array $liste la liste des valeurs sélectionnables
 * @param string $nomFonctionAffichage
 * @return string le code HTML
 */
function getSelect($nom, $filtreActuel, $liste, $nomFonctionAffichage=false){
	if(count($liste)>0){
		$out = '
		<select onchange="document.formulaireRequete.filtre'.$nom.'.value = this.value; document.formulaireRequete.pageActuelle.value = \'1\'; document.formulaireRequete.submit();">
			<option value="" '.( !$filtreActuel ? 'selected="selected"' : '').'>Tous</option>';
		foreach($liste as $key=>$nb){
			if($nomFonctionAffichage){
				$tmp = $nomFonctionAffichage($key, 'Fr');
				$display = mb_substr($tmp, 0, 30, PROJECT_CHARSET) . ((mb_strlen($tmp, PROJECT_CHARSET)>30) ? '...' : '');
			}
			else $display = $key;

			if("MAJ2010" == $display) {
			    $display = "MAJ Full";
			}
			else if("MAJ2011" == $display) {
			    $display = "MAJ";
			}
			$out.='
			<option value="'.$key.'" '.( ($key==$filtreActuel && trim($key)!='') ? 'selected="selected"' : '').'>'.$display.' ('.$nb.')</option>';
		}
		$out.= '
		</select>';
	}
	else{
		$out = 'Aucun '.$nom.' significatif trouvé';
	}
	return $out;
}

/**
 * Retourne le code HTML du sélecteur d'OutSourceur pour l'association Globale/Totale
 * @param string $action  précise associationGlobale ou associationTotale
 * @return string le code HTML
 */
function getSelectPourAssocGlobale($action='associationGlobale'){
	$liste = getListeOutsourceur();
	if(count($liste)>0){
		$out = '
		<select onchange="lancerAssociationGlobale(this.value,\''.$action.'\');">
			<option value=""> - Choisir - </option>';
		foreach($liste as $outsourceur){
			$out.='
			<option value="'.$outsourceur.'">'.$outsourceur.'</option>';
		}
		$out.= '
			<option value="ToutDesassocier"> - AUCUN : désassocier - </option>
		</select>';
	}
	else{
		$out = 'Erreur: aucun outsourceur trouvé';
	}
	return $out;
}

function isSignificatif($v){
    $v = trim($v);
	return ( !preg_match('/^ *-+ *$/', $v) && $v != '' );
}

/**
 * DEPRECATED : Utilisation d'un OutSourceur par défaut supprimé (Ticket 3144/3127)
 * Retourne l'id du OutSourceur par défaut
 * @return int
 */
function getOusourceurParDefaut(){
    // ticket#2604: par défaut 'Lalaina' pour DI et 'Devi' pour NE et AE
	global $__GLOB__;
	if($__GLOB__->SITE_ID()=='di'){
		$idOutsourceur = 'Lalaina';
	}
	else{
		$idOutsourceur = 'Devi';
	}
	return $idOutsourceur;
}

/**
 * Détermine le type de travail en fonction des critères IVPN, MAJ, StatutTech, StatutCom, PublicationWeb
 * et active les flags (rendu, action) utilisés lors de l'affichage de la ligne dans le tableau HTML (Ticket 3127)
 * @param string $IVPN
 * @param string $MAJ
 * @param string $StatuTech
 * @param string $StatuCom
 * @param int $PublicationWeb
 * @return array le tableau contenat le type de travail et la liste des flags
 */
function getTypeTravailInfos($IVPN,$MAJ,$StatuTech,$StatuCom,$PublicationWeb){
	global $SITE_ID;
    $typeTravail = '-----';
    $detailFlag = array('showLine' => true, 'showDateMAJ' => false, 'deactivateClick' => false);
    $dateMAJ = strtotime($MAJ);
    $dateLimite6Mois = strtotime("now -6 month");
    $dateLimite9Mois = strtotime("now -9 month");
    $dateLimite12Mois = strtotime("now -12 month");
    $dateLimite24Mois = strtotime("now -24 month");
    /**
     * WORK TYPE: MAJ (has priority on other types)
     */
/* Work type MAJ receives special treatment nowadays
    if( (
    		( $IVPN == 'P' && $dateMAJ < $dateLimite12Mois )
    		|| ( $IVPN == 'N' && $dateMAJ < $dateLimite24Mois )
    		|| ( $SITE_ID != 'di' && $IVPN == 'V' && $dateMAJ < $dateLimite9Mois )
    	)
    	&& $PublicationWeb == '-1' ) {
        $typeTravail = 'MAJ';
        $deactivateClick = false;
         if( $StatuCom == 'Abonné' || $StatuCom == 'Essai' || $StatuCom == 'EssaiPayant' ){
            $deactivateClick = true;
        }
        $detailFlag = array('showLine' => true, 'showDateMAJ' => true, 'deactivateClick' => $deactivateClick);
    }
    else{*/
        /**
         * TYPE TRAVAIL => crea
         */
        if( ( $StatuTech == 'A outsourcer' ) ) {
            $typeTravail = 'Créa';
            $detailFlag = array('showLine' => true, 'showDateMAJ' => false, 'deactivateClick' => false);
        }
        else{
            /**
             * TYPE TRAVAIL => contenu
             */
            if($PublicationWeb == '-1'){
                if( $StatuCom == 'Abonné' || $StatuCom == 'Essai' || $StatuCom == 'EssaiPayant' ){
                    if( $IVPN == 'P' || $IVPN == 'N'){
                        $typeTravail = 'contenu';
                        $detailFlag = array('showLine' => true, 'showDateMAJ' => false, 'deactivateClick' => true);
                    }
                    elseif( $IVPN == 'V' ){
                        if( $dateMAJ < $dateLimite9Mois ){
                            $typeTravail = 'Contenu';
                            $detailFlag = array('showLine' => false);
                        }
                        elseif( $dateMAJ >= $dateLimite9Mois ){
                            $typeTravail = 'Contenu';
                            $detailFlag = array('showLine' => true, 'showDateMAJ' => false, 'deactivateClick' => true);
                        }
                    }
                    elseif( $IVPN == 'I' ){
                        if( $dateMAJ < $dateLimite6Mois ){
                            $typeTravail = 'Contenu';
                            $detailFlag = array('showLine' => false);
                        }
                        elseif( $dateMAJ >= $dateLimite6Mois ){
                            $typeTravail = 'Contenu';
                            $detailFlag = array('showLine' => true, 'showDateMAJ' => false, 'deactivateClick' => true);
                        }
                    }
                }
                elseif( $StatuCom == 'Dégradé' || $StatuCom == 'DégradéDéfinitif' ){
                    if( $IVPN == 'P' || $IVPN == 'N'){
                        $typeTravail = 'Contenu';
                        $detailFlag = array('showLine' => true, 'showDateMAJ' => false, 'deactivateClick' => false);
                    }
                    elseif( $IVPN == 'V' ){
                        if( $dateMAJ < $dateLimite9Mois ){
                            $typeTravail = 'Contenu';
                            $detailFlag = array('showLine' => false);
                        }
                        elseif( $dateMAJ >= $dateLimite9Mois ){
                            $typeTravail = 'Contenu';
                            $detailFlag = array('showLine' => true, 'showDateMAJ' => false, 'deactivateClick' => false);
                        }
                    }
                    elseif( $IVPN == 'I' ){
                        if( $dateMAJ < $dateLimite6Mois ){
                            $typeTravail = 'Contenu';
                            $detailFlag = array('showLine' => false);
                        }
                        if( $dateMAJ >= $dateLimite6Mois ){
                            $typeTravail = 'Contenu';
                            $detailFlag = array('showLine' => true, 'showDateMAJ' => false, 'deactivateClick' => false);
                        }
                    }
                }
            }
            elseif( $StatuTech == 'En attente' || $StatuTech == 'A mettre en ligne' ){
                $typeTravail = 'Contenu';
                $detailFlag = array('showLine' => true, 'showDateMAJ' => false, 'deactivateClick' => false);
            }
        }
/* Work type MAJ is special nowadays
    }
*/
    return array($typeTravail,$detailFlag);
}

?>
