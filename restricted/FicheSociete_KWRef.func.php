<?php
include_once(Application::getPathBeginning()."/restricted/FicheSociete_NiveauKWRef.php");
include_once(Application::getPathBeginning()."/restricted/generique.inc.php");
/**
 * Génère l'affichage d'un tableau de synonymes
 * @param ressource $res $ressource mysql contenant les singuliers des éléments dont on veut les synonymes
 * @param array $tab_langues tableau contenant l'ordre d'affichage des langues
 * @param string $SITE_ID Site id
 * @param string $style Style de la table (permet d'indiquer sa largeur en particulier)
 * @param boolean $script Permet de générer un tableau javascript contenant les synonymes en plus (utile pour FicheSociete_Nouveau*KW.php)
 * @author Jeff
 */

function ficheSociete_tableau_synonymes($res,$tab_langues,$SITE_ID,$style,$script=false, $titreTableau = '', $tab_syn_filtre = array()){
	echo("<table border=\"0\" style=\"".$style."\">");
	// Construction d'un tableau pour affichage
	$auMoinsUnSyno = false;
	$tab_liaison = array();
	$synosParGroupes = array();
	$cumulIdSyno = array();
	while (list($pl_tmp["Fr"],$pl_tmp["En"],$pl_tmp["De"],$pl_tmp["Es"],$pl_tmp["It"]) = mysql_fetch_array($res)) {
		//pour chaque langue du KW
		foreach ($tab_langues as $langue_cours) {
			///////////////////////////////////////////
			//effectue quelques traitements sur le KW
			// "a b-c/d" ==> "a b c d"
			$sansTiretNiSlash = str_replace(array('-', '/', '§')," ",$pl_tmp[$langue_cours]);
			// "a b-c/d" ==> "a b c d a b-c/d"
			$avecEtSansTiret = 	$sansTiretNiSlash." ".$pl_tmp[$langue_cours];
			//$tabtemp => (a, b-c/d, a, b, c, d)
			$tabtemp=explode(" ",traitement_motcle($avecEtSansTiret,$langue_cours, false, true, false, true, false));
			//$tabtemp => (a, b-c/d, b, c, d)
			$tabtemp = array_unique($tabtemp);
			//$tabtemp2 =>		(ab, bc, cd, abc, bcd, abcd)
			//				+ 	(a b, b c, c d, a b c, b c d, a b c d)
			//				+ 	(a-b, b-c, c-d, a-b-c, b-c-d, a-b-c-d)
			$tabtemp2 = getSimpleCombinations($sansTiretNiSlash, $langue_cours);
			$tabtemp = array_merge_recursive($tabtemp, $tabtemp2);
			//(...) + a b-c/d
			if (sizeof($tabtemp)>1) {
				$tabtemp[sizeof($tabtemp)]=$pl_tmp[$langue_cours];
			}
			///////////////////////////////////////////

			///////////////////////////////////////////
			//Pour chaque combinaisons de mot du kw RECUPERATION DES SYNONYMES de la combi
			$listeSyno = array();
			foreach($tabtemp as $combi) {
				//récupération
				$synosPourCetteCombi = liste_synonyme($combi,$langue_cours, true);
				//mémorisation sous la forme $id=>$syno
				foreach($synosPourCetteCombi as $idSyno=>$syno){
					$listeSyno[$idSyno] = $syno;
				}
			}

			$cumulIdSyno[$langue_cours] = array();

			//s'il y au moins un synonyme associé
			if (sizeof($listeSyno)>0) {
				// pour chacun de ces id de synonymes
				if(!isset($synosParGroupes[$langue_cours])){
					$synosParGroupes[$langue_cours] = array();
				}
				foreach($listeSyno as $idSyno=>$syno) {
					//on ajoute les groupes de synonyme
					//(si aucun des id du groupe c'est présent dans le tableau d'accumulation)
					if(!in_array(''.$idSyno, $cumulIdSyno[$langue_cours])){
						$groupe = ItemSynonym::searchSynoLink($idSyno,array());
						if(!in_array(ItemSynonym::getSynonymesById($groupe), $synosParGroupes[$langue_cours])) {
							$synosParGroupes[$langue_cours][] = ItemSynonym::getSynonymesById($groupe);
						}
						$auMoinsUnSyno = true;
						foreach($groupe as $idSynoGroup){
							$cumulIdSyno[$langue_cours][] = ''.$idSynoGroup;
						}
					}
				}
			}
			///////////////////////////////////////////

		}
    }

	// On parcourt le tableau précédent et on génère l'affichage : 5 colonnes et des divs à l'intérieur pour chaque synonyme
	if ($auMoinsUnSyno){
		echo("<tr>");
		echo ("<td colspan=\"5\">$titreTableau</td></tr><tr>");
		// le javascript sert à gérer l'affichage en italique du tableau des kwref
		// => principe : un a un tableau structuré contenant tous les synonymes, un avec tous les kwrefs
		// ce qui permet de faire des comparaisons
		$scripttab2="<script type=\"text/javascript\">\n var arrayofsyno=new Array();\n";
		$scripttab2.="arrayofsyno[\"En\"]=new Array();\n";
		$scripttab2.="arrayofsyno[\"Fr\"]=new Array();\n";
		$scripttab2.="arrayofsyno[\"It\"]=new Array();\n";
		$scripttab2.="arrayofsyno[\"Es\"]=new Array();\n";
		$scripttab2.="arrayofsyno[\"De\"]=new Array();\n";
		foreach ($tab_langues as $langue_cours){
			$jj2=0;// sert pour remplir scripttab2
			echo("<td style=\"width:20%\" valign=\"top\">");
			if( isset($synosParGroupes[$langue_cours]) && is_array($synosParGroupes[$langue_cours]) )
				foreach ($synosParGroupes[$langue_cours] as $d){
					if (!is_null($d)){
						echo("<div style=\"border:1px solid black;margin-bottom:25px;\"><div style=\"border-bottom:1px solid black;text-align:center;background-color:#BFBFBF;\"><img src=\"../images_".$SITE_ID."/2ai/flag-".$langue_cours.".gif\" alt=\"".$langue_cours."\" style=\"margin-top:3px;margin-bottom:3px;\"/></div><br/>");
						foreach ($d as $id=>$syn_langue)
						{
							$scripttab2.="arrayofsyno[\"".$langue_cours."\"][".$jj2."]=\"".$syn_langue."\";\n";
							$jj2++;
							echo "<div onclick=\"go_to_syn(".$id.");\" style=\"cursor:pointer;display:inline;padding-left:2px;\"> ".$syn_langue."</div><br/>";
						}
						echo("<br/></div>");
					}
				}
				echo("</td>");
		}
		$scripttab2.="</script>";
		echo("</tr>");
	}
	echo("</table><br/>");
	if ($script) echo($scripttab2);
	return $synosParGroupes;
}



function KWRef_dans_KW($kwref, $kw, $langue, $antiInfini='', $descendreSyno = true){
	global $NoteDebug;
	$return = false;

	//minuscule
	$kw = mb_strtolower($kw, PROJECT_CHARSET);
	$kwref = mb_strtolower($kwref, PROJECT_CHARSET);

	//replaces dashed with space
	$kwref_nodash = str_replace("-", " ", $kwref);

	//if kwref_nodash is not equal kwref that means kwref has dash
	if($kwref_nodash!=$kwref) {
		// if detected a dash, check if this appear in definition
		if(KWRef_dans_KW($kwref_nodash, $kw, $langue, $antiInfini, $descendreSyno)) {
			//return true if detected
			return true;
		}

		//else continue with non-dashed kwref
	}

	//exceptions
	if(trim($kw)=='' || trim($kw)=='-') {
		return true;
	}
	else{
		if ($kwref=='') return true;
	}

	verbEcho("<div align='left'>");
	verbEcho("<hr><br/><b>DEBUT>>>>> on rentre dans KWRef_dans_KW($kwref, $kw, $langue, '$antiInfini') </b><br/>");

//////////////////
$t0 = microtime();
marqueTemps($t0, "<b>Debut chrono</b>");
//////////////////

	/////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////
	// 1/3 On s'ocuppe d'abord du KW
	/////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////
	$memKw = $kw;

	//remplace les slashes par des espaces
	$kw = str_replace("/", " ", $kw);
	$kw = traitement_motcle($kw, $langue, true, true, false, false, array(' ', ' '));

	//////////////////////////////////////////////////////////////////
	//test d'optimisation
	$kwTmp1 = explode(" ",traitement_motcle($kw, $langue, true, true, false, true, ''));
	$kwRefTmp1 = traitement_motcle($kwref, $langue, true, true, false, false, ' ');
	$kwRefTmp2 = traitement_motcle($kwref, $langue, true, true, false, false, '');
	if (optimisation1($kwTmp1, $kwRefTmp1, $langue) || optimisation1($kwTmp1, $kwRefTmp2, $langue)) {
		verbEcho("<br><b>===> OPTIMISATION 1 REUSSIE (premiere position) !!! </b><br>");
		marqueTemps($t0, "Apres optimisation 1");
		return true;
	}
	else{
		verbEcho("<br><b>===> OPTIMISATION 1 ECHOUE </b>");
		marqueTemps($t0, "Apres optimisation 1<br><br>");
	}
	///////////////////////////////////////////////////////////////////

	verbEcho("<br><b>1/1 kw : '$kw'</b>");
	verbEcho("<br>kw traité: '$kw'<br>");
	//pour chaque mot du kw (et chaque combi), ajout les synonymes
	$kwToutTiret = str_replace(" ","-",trim($kw));
	$tabKwCombi = getSimpleCombinations($kwToutTiret, $langue);

	marqueTemps($t0, "Avant récupération des synonymes de $kw");

	//ex kw="A B C-D" => combi="AB", "BC", "CD", "ABC", "BCD", "ABCD" + pareil en "A-B", "B... + "A B", "B C"... (sauf en De)
	if ($descendreSyno) {
		$synoKw = array(); //FIX MDZ-2009-10-05
		foreach($tabKwCombi as $motKw){
			//dans tabKwCombi : "A B" (sauf De), "A-B", "AB"
			if (mb_strpos($motKw, ' ', 0, PROJECT_CHARSET)!==true){ //on ne cherche que les synonymes de "A-B" et "AB" (cas "A B" est traité apres)
				//verbEcho("<br>recherche des synonymes de $motKw");
				if ($synonymesKw = liste_synonyme($motKw,$langue,true)){
					verbEcho("<br>synonymes exacts trouvé ! '$motKw' <=> ".implode(', ',$synonymesKw));
					$synoKw = array_merge($synoKw,$synonymesKw);
				}
			}
			$synoKw[] = $motKw;
		}
	}

	$synonymesKw = liste_synonyme($kw,$langue);
	if (count($synonymesKw)>0){
		verbEcho("<br>synonymes trouvé ! '$motKw' <=> ".implode(', ',$synonymesKw));
		$synoKw = array_merge($synoKw,$synonymesKw);
	}

	marqueTemps($t0, "Apres récupération des synonymes de $kw");

	$synoKw = array_unique(array_merge($synoKw, explode(' ',$kw)));

	$synoKwTmp = $synoKw;
	$synoKw = array();
	//fonction traitement_motcle():	enlève les accents (débug: avant on enlevait aussi les prépositions,
	//mais "in" en En c'est important par exemple)
	foreach($synoKwTmp as $clef=>$motKw){
		$motSyno = traitement_motcle($motKw, $langue, true, true, false, false, array('-', '§'));
		if (trim($motSyno)!='') $synoKw[] = $motSyno;
	}
	$synoKw = array_unique($synoKw);
	verbEcho("<br>kw avec synonymes</u>: ");
	verbEcho($synoKw);
	/////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////


	//////////////////////////////////////////////////////////////////
	//test d'optimisation
	if ($langue=='De') $optiKw = array_unique( explode(' ',implode(' ',$synoKw)) );
	$optiKwRef = traitement_motcle($kwref, $langue, true, true, true, false, array('-', '§'));

	if ( optimisation1($optiKw, $optiKwRef, $langue) ) {
		verbEcho("<br><b>===> OPTIMISATION 1 REUSSIE (deuxième position) !!! </b><br>");
		marqueTemps($t0, "Apres optimisation 1");
		return true;
	}
	else{
		verbEcho("<br><b>===> OPTIMISATION 1 ECHOUE </b>");
		marqueTemps($t0, "Apres optimisation 1<br><br>");
	}
	///////////////////////////////////////////////////////////////////


	marqueTemps($t0, "Avant récupération des syno de $kwref");


	/////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////
	// 2/3 On s'occupe ensuite du KWREF
	/////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////
	verbEcho("<br><br><b>2/3 kwRef : '$kwref'</b>");

	//on enlève les prépositions, on laisse "-");
	$kwrefTemp = str_replace('/\/\(\)/', ' ', $kwref);
	$kwRefTraite = traitement_motcle($kwrefTemp, $langue, false, true, true, false, array('-', ' '), false);
	verbEcho("<br><br><b>kwRef traité: '$kwRefTraite'</b>");



	//découpe le kwref en mots
	$tabMotKwRef = preg_split("/ /",$kwRefTraite);

	//récupération de toutes les combinaisons simple du kwref:
	$combiKwRefGenerale = getSimpleCombinations($kwRefTraite,$langue);
	//affectation des synonymes correspondant à chaque combinaison
	foreach($combiKwRefGenerale as $ckwrg){
		$synosDesCombiKwRefGenerale[$ckwrg] = array_merge(liste_synonyme(str_replace(array('-', '§'),"", $ckwrg),$langue));
	}

	//pour chaque mots du kwref:
	foreach($tabMotKwRef as $motKwRef){	// "A", "B", "C-D"
		verbecho("<br>tabCombiKwRefPlusSyno en début de boucle:");
		verbecho($tabCombiKwRefPlusSyno);
		$tabCombiKwRefPlusSyno[$motKwRef] = array($motKwRef);	//"C-D"
		$boolSynoAjoute = false;

		//cas particulier: si le mot est composé
		if (mb_strpos($motKwRef, '-', 0, PROJECT_CHARSET)!==false){						//"C-D"
			verbecho("<br><br><u>Cas particulier</u>: mot composé ($motKwRef)");
			if ($descendreSyno) {
				//pour chacune des combinaisons...
				foreach($synosDesCombiKwRefGenerale as $cleMotKwRef=>$combiKwRef){		//"C", "D", "CD"
					if (mb_strpos($cleMotKwRef, " ", 0, PROJECT_CHARSET)===false){
	verbecho("<br><br>POUR LA COMBI du mot composé '$cleMotKwRef=>".implode(', ',$combiKwRef)."' qui n'a pas d'espace ");

						//...on ajoute les synonymes correspondant
						//parcours le tableau de mot du kwref pour y attacher ces synonymes aux autres mots si besoin
						foreach($tabMotKwRef as $motKwRefBis){
	verbecho("<br>&nbsp;&nbsp;&nbsp;POUR LE MOT DU KWREF '$motKwRefBis'");
							if (count($combiKwRef)>0 && mb_strpos($cleMotKwRef, $motKwRefBis, 0, PROJECT_CHARSET)!==false){
	verbecho("<br>synonyme ajouté à '$motKwRefBis': ".implode(', ',$combiKwRef));
	verbecho("<br>car ".count($combiKwRef).">0 && strpos($cleMotKwRef, $motKwRefBis)!==false");
								if( is_array($tabCombiKwRefPlusSyno[$motKwRefBis]) ){
									$tabCombiKwRefPlusSyno[$motKwRefBis] = array_merge($tabCombiKwRefPlusSyno[$motKwRefBis],$combiKwRef);
								}
								$boolSynoAjoute = true;
							}
						}
					}

				}
				//ajoute les synonymes du mots du kwref
				$synonymesDuCombiKwRef = liste_synonyme($motKwRef,$langue);
				$synonymesDuCombiKwRef = array_merge($synonymesDuCombiKwRef, liste_synonyme($kwref,$langue, true));
				if (!empty($synonymesDuCombiKwRef) && count($synonymesDuCombiKwRef>0)){
verbecho("<br>synonyme direct ajouté à '$motKwRef': ".implode(', ',$synonymesDuCombiKwRef));
					$tabCombiKwRefPlusSyno[$motKwRef] = array_merge($tabCombiKwRefPlusSyno[$motKwRef],$synonymesDuCombiKwRef);
					$boolSynoAjoute = true;
				}
			}
			//pour les kwref de plusieurs mots
			$tabCombiKwRefPlusSyno[$motKwRef] = array_merge($tabCombiKwRefPlusSyno[$motKwRef],array($motKwRef));
		}
		//cas nominal
		else{
			verbecho("<br><br><u>Cas nominal</u> mot simple($motKwRef)");
			$tabCombinaisonsKwRef = getSimpleCombinations(str_replace(' ','-',$kwref),$langue);
			$tabCombinaisonsKwRef[] = $kwref;
			//pour chaque combinaison du kwref
			foreach($tabCombinaisonsKwRef as $combinaisonKwRef){
verbecho("<br>pour la combi $combinaisonKwRef");
				//si cette combinaison inclu le mot actuellement considéré
				if (mb_strpos($combinaisonKwRef, $motKwRef, 0, PROJECT_CHARSET)!==false){
					$synoCombi = liste_synonyme($combinaisonKwRef,$langue, true);
					if (count($synoCombi)>0){
						//rajoute les synonymes de la combinaison pour le mot actuellement considéré
						$tabCombiKwRefPlusSyno[$motKwRef] = array_merge($tabCombiKwRefPlusSyno[$motKwRef],$synoCombi);
						$boolSynoAjoute = true;
						verbecho("<br>on ajoute les synonymes ".implode(', ',$synoCombi)." à \$tabCombiKwRefPlusSyno[$motKwRef] car on les a trouvé pour la combi $combinaisonKwRef");
					}
				}
			}
		}
		$tabCombiKwRefPlusSyno[$motKwRef] = array_merge($tabCombiKwRefPlusSyno[$motKwRef], liste_synonyme($motKwRef,$langue, true));
		//dédoublonne
		if ($boolSynoAjoute) $tabCombiKwRefPlusSyno[$motKwRef] = array_unique($tabCombiKwRefPlusSyno[$motKwRef]);
//verbecho("<br>tabCombiKwRefPlusSyno en fin de boucle:");
//verbecho($tabCombiKwRefPlusSyno);

	}
	verbEcho("<br>kwref avec les synonymes sans les mots creux, ni les prepositions : ");
	verbEcho($tabCombiKwRefPlusSyno);
	/////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////


	marqueTemps($t0, "Apres récupération des syno de $kwref");


	/////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////
	// 3/3 on teste l'inclusion
	/////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////
	verbEcho("<br><br><b>3/3 Recherche de l'inclusion</b>");
	$tousLesKwRefSontPresents = true;
	//pour chaque combinaisons ou synonyme du kwref
	foreach($tabCombiKwRefPlusSyno as $motKwRef=>$combiKwRefPlusSyno){

		$ceKwRefEstPresent = false;

		//pour chaque mots des combinaisons ou synonymes
		foreach($combiKwRefPlusSyno as $motCombiPlusSyno){

			$kwrefTraite = traitement_motcle($motCombiPlusSyno, $langue, true, true, false, false, array('-', '§'));
			verbEcho("<br><br><li>on regarde <b>$kwrefTraite</b> en $langue</li>");

			$presenceDansSynoKw = in_array($kwrefTraite, $synoKw);

			//CAS ALLEMAND
			if (	$langue=='De'
				&& !$presenceDansSynoKw
				&& ( mb_strpos($kwrefTraite, ' ', 0, PROJECT_CHARSET)!==false
					|| mb_strpos($kwrefTraite, '-', 0, PROJECT_CHARSET)!==false
					|| mb_strpos($kwrefTraite, '§', 0, PROJECT_CHARSET)!==false)

					){

				verbEcho("&nbsp;&nbsp;&nbsp; - mot composé donc préparation de l'appel récursif>>>>");
				$tabSousKwrefTraite = preg_split('/[\-§]/',$motCombiPlusSyno);
				$ceSousKwrefEstPresent = true;

				foreach($tabSousKwrefTraite as $sousKwrefTraite){

					if ($sousKwrefTraite!=''){
						//sécurité anti-boucle infini déclanchée par certain mot composés allemands (ceux dont les synonyme
						//le contiennent lui-même ( ex: Anzeige => Anzeige-Gerät... la fonction est appellé pour Anzeige, là
						//elle trouve son synonyme, et vui que ce dernier est composé: ont fait un appel récursif sur chacun
						//des 'sous-mots', et là... ça boucle
						//note: ce système n'est pas correct, il ne faudrait pas tester chacuns des mots déja cherchés,
						//mais, je crois, des sequences identiques de mots déja cherchés.
						if ($antiInfini != '' &&  mb_strpos($antiInfini, mb_strtolower($sousKwrefTraite, PROJECT_CHARSET), 0, PROJECT_CHARSET) !== FALSE) {
							$ceSousKwrefEstPresent = false;
							verbEcho("<br><br><br><b>!!!!!!!!!!!!!!! boucle infinie supposée !!!!!!!!!!!!!!!</b><br><br><br>");
							continue;
						}
						else{
							$antiInfini .= " " . mb_strtolower($sousKwrefTraite, PROJECT_CHARSET) . " ";
						}
						verbEcho("<br><br><b>Appel récursif</b> : KWRef_dans_KW($sousKwrefTraite, $kw, $langue, $antiInfini)");
						verbEcho("***********************************************************************************<br>");
						$boolTemp = KWRef_dans_KW($sousKwrefTraite, $kw, $langue, $antiInfini, $langue=='De');
						$ceSousKwrefEstPresent = $ceSousKwrefEstPresent && $boolTemp;
						if (!$boolTemp) continue 2;
					}
				}
				if ($ceSousKwrefEstPresent) {
					$ceKwRefEstPresent = true;
					verbEcho("<br><b>résultat de l'appel récursif</b> pour <b>$kwrefTraite</b>: <b>oui</b><br>");
					continue 2;
				}
				else{
					verbEcho("<br><b>résultat de l'appel récursif</b> pour <b>$kwrefTraite</b>: <b>non</b>");
				}

			}
			//CAS PAS ALLEMAND

			else{

				if($presenceDansSynoKw){
					$ceKwRefEstPresent = true;
					verbEcho(" <b>oui !</b>");
					break;
				}
				else{
					//debug pour les mots creux (certains mot creux comme für ne sont enlevé qu'apres
					//traitement d'accent (fuer))
					$kwrefTraite = traitement_motcle($kwrefTraite, $langue, true, true, false, true, array('-', '§'));

					//on regarde si le(s) mot(s) de cette phrase est/sont contenus dans le kw traité
					$contenu = true;
					if (trim($kwrefTraite!='')){
						$tabMotDuKwrefTraite = explode(" ",trim($kwrefTraite));
						foreach($tabMotDuKwrefTraite  as $motDuKwrefTraite){
							if(trim($motDuKwrefTraite)!=''){
								verbEcho("<br>&nbsp;&nbsp;&nbsp;&nbsp; - mot isolé: on teste si '$motDuKwrefTraite' est dans le tableau: ");
								$contenu = $contenu && (dans_tableau($motDuKwrefTraite, $synoKw, ($langue=='De'))!==false);
								if (!$contenu) break;
							}
						}
					}
					if ($kwrefTraite=='' || $contenu){
						$ceKwRefEstPresent = true;
						verbEcho("<b>oui</b>");
						if ($kwrefTraite!='') break;
					}
					verbEcho(" <b>non</b> ");	//note: non car jamais atteint si strpos vrai car 'breack'
				}
			}
		}

		if (!$ceKwRefEstPresent) {
			$tousLesKwRefSontPresents = false;
			break;
		}
	}
	/////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////

	marqueTemps($t0, "<b>Fin Chrono</b><br>");

	verbEcho("<br><br><b>FIN <<<<<<<<<<<<<<<<<<< Résultat :  ".($tousLesKwRefSontPresents ? 'oui' : 'non !!!')."  </b><br><br>");
	verbEcho("</div>");
	return $tousLesKwRefSontPresents;
}

function marqueTemps($origine, $txt){
	global $chrono;
	$actuelle = microtime();

	$origine = explode(" ",$origine);
	$actuelle = explode(" ",$actuelle);
	$sOrig = $origine[1];
	$msOrig = $origine[0];
	$sActu = $actuelle[1];
	$msActu = $actuelle[0];

	if ($msActu>$msOrig){
		$msDiff = $msActu-$msOrig;
		$ret = 0;
	}
	else{
		$msDiff = 1-$msOrig+$msActu;
		$ret = 1;
	}

	$sDiff = $sActu - ($sOrig + $ret);


	if ($chrono=='1') echo "[" . $sDiff . "sec " . mb_substr($msDiff, 2, 3, PROJECT_CHARSET) . "ms] $txt";

}

/*
 * Première tentative d'optimisation:
 $tabKw: ensemble E
 $strKwRef: phrase P
 action: si chaque mot de la phrase P (sauf les prépositions) est inclu dans E retourne Vrai. (faux sinon)
(optimisation : on évite certains traitements sur le kwRef, comme par ex. On ne prend pas en compte les synonymes du kwref)
 */
function optimisation1($tabKw, $strKwRef, $langue){
	/*$strKw = implode(' ', $tabKw);
	$strKw = traitement_motcle($strKw, $langue, true, true, true, true, array(' ', ''));
	$strKwRef = traitement_motcle($strKwRef, $langue, true, true, true, true, array(' ', ''));
	$tabKw = explode(' ', $strKw);
	$tabKwRef = explode(' ', $strKwRef);
	return (count(array_diff($tabKwRef, $tabKw)) === 0);*/
	if( is_array($tabKw) ){ //FIX MDZ-2009-09-29
		verbecho("<br><b>Tentative d'optimisation:</b><br>kw='".implode(' ',$tabKw)."'<br>kwref='$strKwRef'"."'<br>langue='$langue'");
		//petit cas particuliers: kw="A BC D" kwref=""B-C D"
                if ($langue=='De' && mb_strpos(str_replace(array('-', '§'), '', implode($tabKw)) , str_replace(array('-', '§'),'',$strKwRef), PROJECT_CHARSET)!==false) {
                    return true;
                }

		//tri le tableau en plaçant les phrase les plus longue avant
		//(important pour ne pas louper des cas avec un kw qui possède un synonyme du type "A B" contenu dans le kw
	    @usort ($tabKw, "nbMotDecroissant");
		//commence la recherche
		$strKwRef = trim($strKwRef);

	    $tabKwRef = explode(" ", $strKwRef);
		foreach($tabKw as $kw){
	        if (in_array($kw, $tabKwRef)) {
	            $strKwRef = str_replace($kw, '', $strKwRef);
	        }
	        //parcours partiel: quand tous les mots de P sont dans E on sort
	        verbecho("<br> >>> kwref: $strKwRef >>> mot courant du kw: $kw ");
			if ($strKwRef=='') return true;
		}
		//si ça n'a pas marché: il ne reste peut-être que des préépositions ou des mots creux:
		$strKwRef = traitement_motcle($strKwRef, $langue, true, true, true, true, array('-', '§'));
		$strKwRef = trim($strKwRef);
		if ($strKwRef==''){
			return true;
		}
	}
	//sinon, il reste au moins un mot et on va passer dans la moulinnete infernale et rouillée pour prendre en
	//compte les syno, les combinaisons et autres plaisirs
	return false;
}

function nbMotDecroissant($a, $b){
	$nbA = mb_substr_count($a, " ", PROJECT_CHARSET);
	$nbB = mb_substr_count($b, " ", PROJECT_CHARSET);
    if ($nbA == $nbB) {
      return 0;
    }
    return ($nbA > $nbB) ? -1 : 1;
}

function verbEcho($s){
	global $verbose;
	if ($verbose=='1') {
		if (is_array($s)){
			var_dump($s);
		}
		else{
			echo $s;
		}
		flush(); //move by MDZ, don't flush plz otherwise i cannot send headers :/
	}
}


/*
* retourne une combinaison 'simple' (dans le sens : on garde l'ordre de lecture de gauche à droite)
* ex. si A-B-C && tailleTete==1 => retourne array('A', 'B', 'C', 'A-B', 'A B', 'B-C', 'B C', 'A-B-C')
* ex2 si A-B§C => retourne array('A-B', 'B-C', 'A-B-C')
* Cas allemand: si A-B§C, retourne array('A-B', 'AB', 'A B', 'B-C', 'BC', 'B C', 'A-B-C', 'ABC', 'A B C')
Note: la tailleLimite est petite... c'est pour optimiser.
Si on monte au dessus, on ralenti fortement la fonction pour les kw de plusieurs mots
*/
	function getSimpleCombinations($word, $lg, $minSize=2, $maxSize=4){

		//check input format, if space => exit
		$word = str_replace(array(' ', '§'), '-', $word);
		if (mb_strpos($word, '-', 0, PROJECT_CHARSET)===false) return array($word);

		$results = array();
		$words = explode("-",$word);
		$nbWords = count($words);
		//taking the first combination of the word
		while ($minSize <= $nbWords && $minSize<=$maxSize){

			$count = 0;
			while ($count+$minSize<=$nbWords){

				$tabCombination = array();
				for($i=0; $i<$minSize; $i++){
					$tabCombination[] = $words[$i+$count];

				}
				$count++;

				$tmp = implode('-', $tabCombination);
				//[en De + "ABC"]
				if ($lg=='De' && $minSize>1) {
					$results[] = "".str_replace("-","",$tmp);
				}
				else{
					//+ "A B C"
					$results[] = "".implode(' ', $tabCombination);
					//+ "ABC"
					$results[] = "".implode('', $tabCombination);
				}
				//+ "A-B-C"
				$results[] = $tmp;

			}
			$minSize++;
		}
		return $results;
	}

/**
 *
 */
function encadreKwrefCertifie($idKwRef, $txtKwRef, $lg){
	//si certifié => joli cadre vert entourant le texte
	if (isKwrefCertified($idKwRef, $lg))
		return '<div style="border:solid; border-width:3; border-color:#119911; ">'.$txtKwRef.'</div>';
	//si à vérifier => joli cadre rouge entourant le texte
	if(isKwrefValidating($idKwRef, $lg))
		return '<div style="border:solid; border-width:3; border-color:#FF3333; ">'.$txtKwRef.'</div>';
	//sinon juste le texte
	return $txtKwRef;
}
/*
 * vrai si le kwref est certifié dans la langue demandée
 */
function isKwrefCertified($idKwRef, $lg) {
    $isCertified = false;
    $sql = "SELECT RemarqueTrad".$lg." as rem
			FROM KWRef
			WHERE ID = '$idKwRef';";
	$res = mysql_load_balanced_query($sql);
	if ($res){
		 $lig = mysql_fetch_assoc($res);
		 if (strtolower($lig['rem']) == 'ok') $isCertified = true;
	}
    return $isCertified;
}

/*
 * vrai si le kwref est à vérifier dans la langue demandée
 */
function isKwrefValidating($idKwRef, $lg) {
	$isValidating = false;
	$sql = "SELECT RemarqueTrad".$lg." as rem
			FROM KWRef
			WHERE ID = '$idKwRef';";
	$res = mysql_load_balanced_query($sql);
	if ($res){
		 $lig = mysql_fetch_assoc($res);
		 if (strtolower($lig['rem']) == 'verif') $isValidating = true;
	}
    return $isValidating;
}

function dans_tableau($quoi, $tableau, $rechercheInterieure=false){
	foreach($tableau as $case){
		if ($rechercheInterieure){
			if (mb_strpos($case, $quoi, 0, PROJECT_CHARSET)!==false) return true;
		}
		else{
			//solution A: pour les synonymes du genre "A B" => il faut "A B" ou un synonyme de "A B"
			if ($quoi==$case) return true;

			//solution B: idem que solution A mais pour les synonymes "A-B" => il faut "A" ou "B" ou un synonyme de A ou B
			/*
			$motCase = explode("-",$case);
			if (in_array($quoi,$motCase)) return true;
			*/

		}
	}
	return false;
}

/**
 * Retourne la liste des synonymes trouvés pour un mot passé en paramètre. Par défaut
 * on cherche les synonyme éxistants pour chaque mot trouvés dans l'expression et on retourne
 * uniquement les synonymes au singulier
 *
 * @param string $mot L'expression dans laquelle on cherche les synonymes
 * @param string $langue Langue de l'expression
 * @param boolean $phraseExacte Est-ce qu'on cherche des synonymes de l'expression entière ?
 * @param boolean $synSingulier Est-ce qu'on veut les synonymes au singulier (ou au pluriel) ?
 * @return array La liste des synonymes trouvés (ID => Synonyme)
 */
// duplicated this function to /restricted/Items/Synonym/ItemsSynonym.class.php -- renamed to listSynonym
function liste_synonyme($mot, $langue, $phraseExacte=false, $synSingulier=true){
	$mot = trim(stripslashes($mot));
	$mot_traite = traitement_motcle($mot,$langue);
	if(!mb_strlen($mot_traite, PROJECT_CHARSET)) {
		return array();
	}
	//1 récupération des id

	//si le mot n'est pas un kw vide
	if(($mot!='-') && ($mot!='')) {
		$sql = "SELECT ID "
			  ."FROM Synonyme "
			  ."WHERE (0 ";
		//découpe les mots pour récupérer les synos de chaque mots (sauf si $phraseExacte) "A B C-D"
		if (!$phraseExacte){
			$decoupe = preg_split("/ /",$mot_traite);
			foreach ($decoupe as $mottmp){
			    $mottmp = addslashes(stripslashes($mottmp));
				//"A", "B", "C-D"
				$sql .= "OR (Replace(SynPl, 'ß','ss') LIKE '".$mottmp."') "
					   ."OR (Replace(SynSg, 'ß','ss') LIKE '".$mottmp."') "; //Replace pour Débug sans toucher traitement_motcle
			}
		}
		//"A B C-D"
		//on cherche brut (mais sans le § quand même):
		$mot = addslashes(stripslashes(str_replace(array('-', '§'),array('-', ''),$mot)));
		$sql.= "OR (Replace(SynPl, 'ß','ss') LIKE '".$mot."') "
			  ."OR (Replace(SynSg, 'ß','ss') LIKE '".$mot."') ";
			  //Replace pour Débug sans toucher traitement_motcle (qui remplace le esvet)
		$sql .= ") AND SynLangue = '".$langue."'";
		//requete
		$res = mysql_load_balanced_cache_query($sql);
		$liste_id = false;
		while(list($id) = mysql_fetch_array($res)){
			$liste_id[] = $id;
		}

		//2 récupération des id, SynSg des synonymes liés à chacun des id précédement trouvés
		$liste_des_syn = array();

		// Par défaut on prend les synonymes au singulier, sauf si on demandé le pluriel
		$synSelectField = 'SynSg';
		if (!$synSingulier) {
			$synSelectField = 'SynPl';
		}

		if(is_array($liste_id) && count($liste_id)>=1){
			$sql = "SELECT DISTINCT ID, " . $synSelectField . " "
				  ."FROM Synonyme "
				  ."INNER JOIN LienSynonymes "
				  ."ON LienSynonymes.IDSyn1 = Synonyme.ID "
				  ."OR LienSynonymes.IDSyn2 = Synonyme.ID "
				  ."WHERE IDSyn1 IN ('".implode("','",$liste_id)."') "
				  ."OR IDSyn2 IN ('".implode("','",$liste_id)."') ";

			$res = mysql_load_balanced_cache_query($sql);
			while (list($id,$liste_syn) = mysql_fetch_array($res)) {
				//if(!in_array($liste_syn,$liste_des_syn)) //nécessaire si ID est la clef de SynSg ?
					$liste_des_syn[$id] = $liste_syn;
			}
		}
	}
	else
		$liste_des_syn = array();
	return $liste_des_syn;
}
function getSelectVerificationTradKwRef($name, $selectedId, $events=''){
	$KWRefEnumVerificationTrad = array(''=>'', 'OK'=>'OK', 'verif'=>'verif');
	$out = '
	<select name="'.$name.'" id="'.$name.'" '.$events.'>';
	foreach($KWRefEnumVerificationTrad as $v){
		//mini execption:
		$label = ($v=='verif') ? 'A vérifier' : $v;
		$out.= '<option value="'.$v.'" '.( $v==$selectedId ? 'selected="selected"' : '' ).'>'.$label.'</option>';
	}
	$out.= '
	</select>';
	return $out;
}

function getCheckBoxVerificationTradKwRef($name, $actualValue, $events=''){
	return '
		<label for="'.$name.'">&nbsp;Vérif OK</label>
		<input type="checkbox" name="'.$name.'" id="'.$name.'" value="OK" '.$events.' '.( $actualValue=='OK' ? 'checked="checked"' : '' ).'/>';
}

?>
