<?php
//INITIALISATION
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////

include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_KWRef.func.php");


if(isset($_GET['devUrl'])){
	$devUrl = $_GET['devUrl'];
	setCookie("devUrl", $devUrl, 0);
}

// 1'url de la source
$masque_txt = "/home/dirind/www/";
$deva = "deva";

if($devUrl){
	$masque = "/home/dirind/www/$devUrl/";
} else {
	$masque = "/home/dirind/www/$deva/";
}

// 2 url des destinations
if (mb_strpos($SITE_ID, 'di', 0, PROJECT_CHARSET)!==false){
	$destinations = array(
		'/home/dirind/www/deva/',
		'/home/dirind/www/devb/',
		'/home/dirind/www/devc/',
		'/home/dirind/www/devd/',
		'/home/dirind/www/deve/',
		'/home/dirind/www/devf/',
		'/home/dirind/www/devg/',
		'/home/dirind/www/devh/',
		'/home/dirind/www/devi/',
		'/home/dirind/www/devj/',
		'/home/dirind/www/devk/',
		'/home/dirind/www/devl/',
		'/home/dirind/www/devm/',
		'/home/dirind/www/devn/',
		'/home/dirind/www/devo/',
		'/home/dirind/www/devp/',
		'/home/dirind/www/devq/',
		'/home/dirind/www/devr/',
		'/home/dirind/www/devs/',
		'/home/dirind/www/devt/',
		'/home/dirind/www/devu/',
		'/home/dirind/www/devv/',
		'/home/dirind/www/devw/',
		'/home/dirind/www/devx/',
		'/home/dirind/www/devy/',
		'/home/dirind/www/devz/'
	);
} else {
	$destinations = array('');
}
// 3 filtre par defaut (ne traite pas les fichiers de ce type)
if (!$filtreExpressionReguliere) {
	// (filtre les release svn)|(filtre les .mine de svn)|(filtre les version de svn)
	$filtreExpressionReguliere = "(.+\.php\.r.+$)|(.+\.mine$)|(.+\.r[0-9]+$)|(facture-pdf)";
}else{
	$filtreExpressionReguliere = stripslashes($filtreExpressionReguliere);
}

// 4 liste des répertoires à exclure
$exclureRep = array(
	'.svn',
	'cache_ae',
	'cache_ne',
	'cache_me',
	'cache_di',

	'video_ae',
	'video_ne',
	'video_me',
	'video_di',

	'sitemap_ae',
	'sitemap_ne',
	'sitemap_me',
	'sitemap_di',

	'dico_ae',
	'dico_ne',
	'dico_me',
	'dico_di',

	'data_ae',
	'data_ne',
	'data_me',
	'data_di',

	'images_ae',
	'images_ne',
	'images_me',
	'images_di',

	'pdf',
	'confApache',
	'cyberplus_v600',
	'mailTrac',
	'VEWebsite',
	'static'

);
// 5 liste des Fichiers à exclure
$exclureFichier = array(
	'.htaccess',
	'.htpasswd'
);

// DIVERS

// limite d'utilisation
$nbMaxCheck = 700; //quand il y a trop de checkboxes, la selection par couleur prend trop de temps (nb: ma gestion peut certainement être bien améliorée) alors je limite



$legende = array(
	'rouge' => '#BB0000',
	'orange' => '#AAAA00',
	'vert' => '#00AA00',
	'vertFonce' => '#007700'
);



if (!$urlsynchro) $urlsynchro = $masque;


// FONCTIONS
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	function affiche($tab){

	//pres-requis : tab de la forme suivante
	/*
		'cpt'=>array(	'urlBase'=>'$urlBase',
						'urlRel'=>'$urlRel',
						'nom'=>'$nom',
						'date'=>'$date',
						'comparaison'=>array('url'=>'date')
					)
	*/
		global $legende;


		$coulLig = array('#DDDDDD','#EEEEEE');
		$coulSel = array('#EEEEFF','#EEEEFF');
		$i = 0;
		$html='';

		//s'il y a au moins un fichier d'origine
		if ($tab && count($tab)>0){

			//si il y a au moins un répertoire de destination
			if (count($tab[0]['comparaison'])>0){

				//tableau
				$html = "<table border='0' width='".(650+150*count($tab[0]['comparaison']))."' >\n"; //
				$html .= " <form name='destinations' method='POST'>\n";
				$html .= "  <input type='hidden' name='action' value='copie'>\n";

				//En-tete du tableau
				$html .= "  <tr bgcolor = '#999999'>\n";
				$html .= "   <td width='500' align='center'>".$tab[0]['urlBase']."</td>\n";
				$html .= "   <td width='150' align='center'>Date</td>\n";

				//pour chaque répertoire de destination du premier fichier d'origine
				foreach($tab[0]['comparaison'] as $urlComp=>$dateComp){
					$html .= "   <td width='150' align='center'>\n";
					$html .= "    <input type='checkbox' name='all_$urlComp' onClick=\"selectAll(this,'".$urlComp."[]')\">\n";
					$html .= "    <input type='hidden' name='tabChemBaseDest[]' value='$urlComp'>\n";
					$html .= "    sur ".getNomRep($urlComp)."\n";
					$html .= "   </td>\n";
					setCookie("urlComp", $urlComp, 0);
				}

				$html .= "</tr>\n";

				//Liste des fichiers d'origine
				foreach ($tab as $t){
				//bgcolor = '".$coulLig[(($i++)%2)]."'
					$html .= "
							<tr valign='middle'
								style='background-color:".$coulLig[(($i++)%2)]."'
								onmouseover=\"this.style.backgroundColor='".$coulSel[(($i++)%2)]."';\"
								onmouseout=\"this.style.backgroundColor='".$coulLig[(($i++)%2)]."';\"
								>
								<td>
									<div title='".$t['urlRel'].$t['nom']."'>
										<b>
											" . mb_substr($t['urlRel'], 0, 30, PROJECT_CHARSET) . ((mb_strlen($t['urlRel'], PROJECT_CHARSET)>30)?"...":"")."
										</b>
										" . mb_substr($t['nom'], 0, 30, PROJECT_CHARSET).((mb_strlen($t['nom'], PROJECT_CHARSET)>30)?"...":"")."
									</div>
								</td>
								<td >
									<div style='width:120px;'>
										<font size='-2'>
											".formatDate($t['date'])."<br>
											".$t['taille']." oct.
										</font>
									</div>
								</td>\n";

					//pour chaque fichiers de destinations
					foreach($t['comparaison'] as $urlComp=>$Comp){

						//initialisation
						$checked = '';
						if ($Comp['statut']=='absent'
							|| $Comp['statut']=='identique'
							|| $Comp['statut']=='plus ancien, même taille'
							|| $Comp['statut']=='plus ancien, taille différente')
							$checked = "CHECKED";

						$from = $t['urlBase'].$t['urlRel'].$t['nom'];
						$to = $urlComp.$t['urlRel'].$t['nom'];
						$couleur = array_keys($legende,$Comp['couleur']);

						//affiche une colonne pour cette destination
						$html.= "   <td valign='middle'>\n";
						$html.= "    <input type='hidden' name='".$couleur[0]."[]' value='".$to."'>\n";
						$html.= "    <div style='width:150px;' title='".$Comp['statut']."'>\n";
						$html.= "     <div style='float:left'>";
						$html.= "      <input type='checkbox' name='".$urlComp."[]' id='".$to."' $checked value='".$from."²²²".$to."'></div>\n";
						$html.= "     <font color='".$Comp['couleur']."' size='-2'><b>";

						if (($Comp['statut']=='absent') || ($Comp['statut']=='identique')){
							$html.= "     ".$Comp['statut'];
						}else{
							$html.= "     ".formatDate($Comp['dateModif'])."<br>".$Comp['taille']." oct.";
						}

						$html.= "     </b></font>\n";
						$html.= "    </div>\n";
						$html.= "   </td>\n";

						$tabCheckLegende[$couleur[0]][] = $to;
					}

					$html .= "  </tr>\n";

				}

				//dernière ligne
				$html .= "  <tr bgcolor = '#999999'>\n";
				$html .= "   <td align='right' colspan='".(2+count($tab[0]['comparaison']))."'> \n";
				$html .= "    <input type='submit' value='Copier en écrasant les fichiers sélectionnés ci-dessus'>\n";
				$html .= "   </td>\n";
				$html .= "  </tr>\n";
				//fin tableau
				$html .= " </form>\n";
				$html .= "</table>\n";
			}
		}
		return $html.$JS;
	}




////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	function comparaison_Origine_Destination($lstOrig,$tabChemBaseDest, & $accumulFichiersDest){

		$resultat = array();
		$accumulDirDest = array();
		global $legende, $waitSearch;

		$nbTotal = 0;
		//Facultatif (lourd)
		foreach($lstOrig as $repOrig){	foreach ($repOrig as $f){ $nbTotal++;}}
		echo $waitSearch->sortir('Comparaison des '.$nbTotal.' Fichiers');  flush();

		//pour chaque répertoires de départ (origine)
		foreach ($lstOrig as $repOrig){

			//pour chaque fichier d'origine
			foreach ($repOrig as $f){

				$accumulationFichiers[$f['urlRel']][] = $f['nom']; //testof

				//preparation de la ligne de résultat
				$tmp['urlBase'] = $f['urlBase'];
				$tmp['urlRel'] = $f['urlRel'];
				$tmp['nom'] = $f['nom'];
				$tmp['date'] = $f['date'];
				$tmp['taille'] = $f['taille'];
				$tmp['comparaison'] = array();

				$ajoute = false;

				//pour chaque destinations
				foreach($tabChemBaseDest as $chemBaseDest){

					$accumulDirDest[$chemBaseDest.$f['urlRel']] = ''; //utilisé pour la detection de fichier à supprimer

					//si le fichier existe
					if (file_exists($chemBaseDest.$f['urlRel'].$f['nom'])){

						//on récupere la date de modification
						$dateModif = filemtime($chemBaseDest.$f['urlRel'].$f['nom']);
						$taille = filesize($chemBaseDest.$f['urlRel'].$f['nom']);

						if ( ($f['date']==$dateModif) && ($f['taille']==$taille) ){

							$statut = "identique";
							$couleurStatut = $legende['vert'];
							$dateModif = "identique";

						}else{

							$ajoute = true;

							//si la date du fichier d'origine est < à celle du fichier de destination
							if ($f['date']<$dateModif) {

								//si même taille
								if ($f['taille']==$taille){

									$statut = "PROBLEME : destination plus récente!";
									$couleurStatut = $legende['orange'];

								}else{

									$statut = "PROBLEME : destination plus récente! taille différente!";
									$couleurStatut = $legende['rouge'];

								}

							}else{

								//si même taille
								if ($f['taille']==$taille){

									$statut = "plus ancien, même taille";
									$couleurStatut = $legende['vert'];

								}else{

									$statut = "plus ancien, taille différente";
									$couleurStatut = $legende['vert'];

								}
							}
						}
					//si le fichier n'existe pas
					}else{

						$ajoute = true;
						$statut = "absent";
						$taille = 0;
						$dateModif = "absent";
						$couleurStatut = $legende['vertFonce']; //vert

					}

					//ajout de l'url de destination en tant que clé, et (la date ou la mention 'absent'
					$tmp['comparaison'][$chemBaseDest] = array(	'dateModif'=>$dateModif,
																'taille'=>$taille,
																'statut'=>$statut,
																'couleur'=>$couleurStatut);


				}// FIN //pour chaque destinations

				if ($ajoute) $resultat[] = $tmp;

			}// FIN //pour chaque fichier d'origine

		}// FIN //pour chaque répertoires de départ

		foreach ($accumulDirDest as $repDist=>$v){
			$accumulFichiersDest[$repDist]	= listeFichiers($repDist, $repDist);
		}
		return classeParCouleur($resultat);//$resultat; //
	}







	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	function afficheComparaison($ListeRepOrig, $repCourant, $tabChemBaseDest, $masque){

		global $nbMaxCheck, $waitSearch, $chemBaseOrig, $SITE_ID;

		///////////////////////////////////////////
		//LEGENDE
		$htmlLeg="
			<div 	id=\"divLegende\"
					style=\"position:fixed;
							top:10px;
							right:10px;
							border:1px solid black;
							padding:10px;
							background: #FFFFFF url(/images_".$SITE_ID."/2ai/degrade.png) repeat-x 0 -5px;
							-moz-opacity:0.85;
							FILTER: Alpha(Opacity=85);	\">";
		//la legende
		$htmlLeg.= afficheLegende();
		//les détails
		if (($ListeRepOrig || $repCourant) && $tabChemBaseDest){
			$htmlLeg.= "
				<div style=\"padding:5px;cursor:hand\">
					<span 	onclick=\"document.getElementById('divRepSrc').style.display = '';\">
						<b>Répertoires source...</b>
					</span><br>
					<div id=\"divRepSrc\" style=\"display:none;\" onclick=\"this.style.display = 'none';\">";
			if ($ListeRepOrig) foreach($ListeRepOrig as $Orig){ $htmlLeg.="$chemBaseOrig$Orig<br>"; }
			if ($repCourant) $htmlLeg.= $repCourant[0]."<br>";
			$htmlLeg.= "
					</div>
					<span 	onclick=\"document.getElementById('divDest').style.display = '';\">
						<b>Répertoires cibles...</b><br>
					</span>
					<div id=\"divDest\" style=\"display:none;\" onclick=\"this.style.display = 'none';\">";
			foreach($tabChemBaseDest as $dest){ $htmlLeg.= "$dest<br>"; }
			$htmlLeg.= "
					</div>
				</div>";
		}
		$htmlLeg.="
			</div>";


		///////////////////////////////////////////
		//appel de parcourearbo en non-récursif pour le répertoire courant d'origne
		if ($repCourant){
			echo $waitSearch->sortir('récupération des fichiers du répertoire courant ');  flush();
			$listOrig[getRepRel($repCourant, $masque)] = parcours_arbo1($masque,getRepRel($repCourant[0], $masque),'',array(),false);
		}
		//appel de parcours arbo en récursif sur tous les répertoires selectionnés
		if ($ListeRepOrig) foreach($ListeRepOrig as $cheminRelOrig){
			echo $waitSearch->sortir('récupération des fichiers de '.$cheminRelOrig);  flush();
			$listOrig[$cheminRelOrig] = parcours_arbo1($masque,$cheminRelOrig);
		}


		///////////////////////////////////////////
		//comparaison des fichiers
		$accumulFichiersDest = array();
		$resultat = comparaison_Origine_Destination($listOrig, $tabChemBaseDest, $accumulFichiersDest);


		///////////////////////////////////////////
		//fichier absent sur preprod:
		echo $waitSearch->sortir('Vérification des fichiers à supprimer');  flush();
		$tabFichiersASupprimmer = array();
		foreach($accumulFichiersDest as $cheminDest=>$nomsFichiers){
			$chemin = $cheminDest;
			foreach($nomsFichiers as $nomFichier){
				//pas tres propre: ça fonctionne, mais il n'y a qu'un passage du foreach qui fonctionne
				foreach($tabChemBaseDest as $chemBaseDest){
					if(mb_strpos($chemin, $chemBaseDest, 0, PROJECT_CHARSET)!==false){
						$chemin = str_replace($chemBaseDest, $chemBaseOrig, $chemin);
						continue(1);
					}
				}
				if(!is_link($cheminDest.$nomFichier)){
					if(!file_exists($chemin.$nomFichier)){
						$tabFichiersASupprimmer[$cheminDest][] = $nomFichier;
					}
				}
			}
		}


		///////////////////////////////////////////
		//Affichage du tableau de comparaison et des fichiers à supprimer
		echo "
			<div 	id=\"divComparaison\"
					style=\"position:relative;
							width:800px;
							padding:10px;
							\">


				<h2 align=\"center\">Fichiers à mettre à jour</h2>";
		echo $waitSearch->sortir('Affichage du résultat');  flush();
		$html = affiche($resultat);
		if ($html==''){

			echo "<br><b>Les répertoires sont à jours</b> il n'y a pas eu de problème de synchronisation<br>";
			echo "<br><br><br><div align='center' ><a href='synchro.php'>Retour</a></div><br><br><br>\n\n";

		}else{
			$html = $htmlLeg.$html;
			//fonction de selection par couleur
			?>
			<script language="javascript">
			<?
			$nbCheck = (count($resultat) * count($resultat[0]['comparaison']));
			if (  $nbCheck < $nbMaxCheck){?>
				function selectCouleur(filtre){
					for (var i=0; i<document.destinations.elements.length; i++){
						if (document.destinations.elements[i].name==filtre){
							var e = document.getElementById(''+document.destinations.elements[i].value);
							if (e.checked){
								e.checked = '';
							}else{
								e.checked = 'checked';
							}
						}
					}
				}<?
			}else{?>
				function selectCouleur(filtre){
					alert('fichiers trop nombreux pour la selection par couleur (<?=$nbCheck?> checkboxes, maximum <?=$nbMaxCheck?>)');
				}<?
			}
			?>
			</script>
			<?php
			//affichage du tableau
			echo $html;
		}
		echo "

			</div>

		";

		//affichage des fichiers à supprimer
		$htmlEffacerFichier.="
			<div id=\"divSuppression\" style=\"width:800px;margin-top:60px;padding:10px;\">
				<h2 align=\"center\">
					Fichiers à supprimer sur la destination
				</h2><br><br>Fichiers absents du référentiel
			";
		$afficheEfface = false;
		foreach($tabFichiersASupprimmer as $cheminToSupp=>$fichiersToSupp){
			$afficheEfface=true;
			//$urlRep = urlencode($cheminToSupp);
			$urlRep = $cheminToSupp;
			$htmlEffacerFichier.="
				<div id='".$urlRep."'>
					<br>
					<b>pour $cheminToSupp</b> - <a href=\"javascript:nettoyerRepertoire('".$urlRep."', '".implode("§§§", $fichiersToSupp)."');\">nettoyer</a>";
			foreach($fichiersToSupp as $fichierToSupp){
				//$urlFic = urlencode($cheminToSupp.$fichierToSupp);
				$urlFic = $cheminToSupp.$fichierToSupp;
				$htmlEffacerFichier.="
					<div id='".$urlFic."'>
						<a href=\"javascript:supprimerFichier('".$urlFic."');\">
							supprimer - $cheminToSupp$fichierToSupp
						</a>
						<span 	onmouseover=\"javascript:visualiserFichier(this, '".$urlFic."');\"
								onmouseout=\"cacheTitle(this);\">
							- visualiser
						</span>
					</div>
				";
			}
			$htmlEffacerFichier.="
				</div>";
		}
		$htmlEffacerFichier.="</div>";
		if($afficheEfface) echo $htmlEffacerFichier;
		flush();
	}




	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	function classeParCouleur($comp){
	//s'il y a une seule destination: classe les fichiers de destinations dans l'ordre vert, orange, rouge

		global $legende;

		if (count($comp)>0 && count($comp[0]['comparaison'])==1){

			$tri = array();	//$tri est le tableau par couleur

			foreach($comp as $c){

				foreach ($c['comparaison'] as $cbd=>$tab){
					$tri[$tab['statut']][] = $c;

				}
			}

			$trie = array(); //$trie est le tableau similaire à $comp trié
			$statuts = array(	'absent',
								'identique',
								'plus ancien, même taille',
								'plus ancien, taille différente',
								'PROBLEME : destination plus récente!',
								'PROBLEME : destination plus récente! taille différente!');

			foreach($statuts as $statut){
				if ($tri[$statut]) {
					foreach ($tri[$statut] as $compLike){
						$trie[] = $compLike;
					}
				}
			}
			return $trie;
		}else{
			return $comp;
		}
	}





////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	function parcours_arbo1($base,$rep,$ssrep='',$arbo=array(), $recursif = true) {
	//parcours récursif de l'arborescence avec ajout de chaque fichier dans un tableau résultat de forme:
	//'idx'=> array('urlBase'=>$base,'urlRel'=>$rep,'nom'=>$fich,'date'=>$dateModif);

		global $filtreExpressionReguliere;

		if( $dir = opendir($base."/".$rep) ) {
			while( FALSE !== ($fich = readdir($dir)) ) {
				if ($fich != "." && $fich != ".." && !trouveRep($fich) && !preg_match("/" . $filtreExpressionReguliere . "/",$fich) && !is_link($base."/".$rep."/".$fich)) {
					$chemin = "$rep$fich";
					if ( is_dir($base."/".$chemin) ) {
						if ($recursif) $arbo = parcours_arbo1($base,$chemin.'/', ($ssrep==''?$fich:$ssrep.'/'.$fich),$arbo);
					}else{
						$dateModif = filemtime($base.$rep.$fich);
						$taille = filesize($base.$rep.$fich);
						$arbo[] = array('urlBase'=>$base, 'urlRel'=>$rep, 'nom'=>$fich, 'date'=>$dateModif, 'taille'=>$taille);
					}
				}
			}
		}
		return $arbo;
	}






////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    /**
     * liste les répertoires contenus à l'url $u si et seulement si $u contient $masque.
     * exemples : si $u = 'a/b/c/d/e/f' et qu'il contient les dossiers 1, 2 et 3
     * et si $masque='a/b/c/' la fonction retourne (d/e/f/1/, d/e/f/2/, d/e/f/3/ etc...)
     *
     * @param string $u Url ou chercher les répertoires
     * @param string $masque Masque des répertoires
     * @return array Un tableau contenant la liste des répertoires
     */
	function listeRep($u, $masque){
		if (mb_substr($u, 0, mb_strlen($masque, PROJECT_CHARSET), PROJECT_CHARSET)==$masque){
			$rel = mb_substr($u, mb_strlen($masque, PROJECT_CHARSET), NULL, PROJECT_CHARSET);
			$resultat = array();
			if( $dir = opendir($u) ) {
				while( FALSE !== ($fich = readdir($dir)) ) {
					if ($fich != "." && $fich != ".." && !trouveRep($fich) ) {
						if (is_dir("$u/$fich")) {
							$resultat [] = "$rel$fich/";
						}
					}
				}
			}
			sort($resultat);
			return $resultat;
		}
	}

	function listeFichiers($u, $masque){
		if (mb_substr($u, 0, mb_strlen($masque, PROJECT_CHARSET), PROJECT_CHARSET)==$masque){
			$rel = mb_substr($u, mb_strlen($masque, PROJECT_CHARSET), NULL, PROJECT_CHARSET);
			$resultat = array();
        if( $dir = opendir($u) ) {
          while( FALSE !== ($fich = readdir($dir)) ) {
            $url = str_replace("//","/","$u/$fich");
            if (	$fich != "."
              && 	$fich != ".."
              && !trouveFichier($fich)
              &&	is_file($url)) {
              $resultat [] = "$rel$fich";

            }
          }
      }
			sort($resultat);
			return $resultat;
		}
	}


	function listeDate($urls){

		$resultat = array();
		foreach ($urls as $url){
			$resultat [] = array($url,filemtime("$url"));
		}
		return $resultat;
	}

	function getRepRel($u,$masque){
	//retourne le rep relatif au masque
	//exemple : si $u = 'a/b/c/d/e/f'
	//			si $masque='a/b/c/'
	//			la fonction retourne d/e/f/
		$rel = '';
		if (mb_substr($u, 0, mb_strlen($masque, PROJECT_CHARSET), PROJECT_CHARSET)==$masque){
			$rel = mb_substr($u, mb_strlen($masque, PROJECT_CHARSET), NULL, PROJECT_CHARSET);
		}
		return $rel;

	}

	function trouveRep($quoi){
		global $exclureRep;
		foreach ($exclureRep as $test){
			if ($quoi == $test) return true;
		}
		return false;
	}
	function trouveFichier($quoi){
		global $exclureFichier;
		foreach ($exclureFichier as $test){
			if ($quoi == $test) return true;
		}
		return false;
	}


	function formatDate($date) {
	//retourne 21/08/06 12:30:50
		return date("d/m/y H:i:s",$date);
	}



	function getRepSup($u){
	//si $u = a/b/c/d/, la fonction retourne a/b/c/
		$tmp = explode("/",$u);
		if (count($tmp)>0){
			$uSup = '';
			for($i=0; $i<count($tmp)-2; $i++){
				$uSup .= $tmp[$i]."/";
			}
		}
		return $uSup;
	}

	function getRep($u){
	//si $u = /a/b/c/fichier.ext, la fonction retourne /a/b/c/
		$tmp = explode("/",$u);
		if (count($tmp)>0){
			$uSup = '';
			for($i=0; $i<count($tmp)-1; $i++){
				$uSup .= $tmp[$i]."/";
			}
		}
		return $uSup;
	}

	function getNomRep($u){
	//si $u = a/b/c/d/, la fonction retourne d
		$tmp = explode("/",$u);
		if (count($tmp)>0) return $tmp[count($tmp)-2];
		return '';

	}






////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

	function copyForce($repSource, $urlDest){
		global $nb;
	//construit le chemin nécessaire pour copier $urlDest
	//si $urlDest = /a/b/c/d/fichier.php et qu'il n'existe que les répertoires /a/b/ la fonction construit c/d/ et copie le fichier
		if (!is_dir(getRep($urlDest))){
			$tmp = explode("/",$urlDest);
			$urlTmp = "";
			for($i=0; $i<(count($tmp)-1); $i++){
				$urlTmp .= $tmp[$i]."/";
				if (!is_dir($urlTmp)){
          $cmd = "sudo -u dirind /usr/bin/popmkdir '$urlTmp'";
          $out = array();
          $err = '';
          exec($cmd, $out, $err);
          if ($err!=''){
            echo("<span style=\"color:red\"><b>Commande : </b>$cmd <b>Code erreur : </b>$err<br></span>\n");
          }	else {
            echo sortie("<b>DIR:</b>  $urlDest <b>OK</b><br>");
            flush();
          }

				}
			}
		}
		//cas nominal
		$erreur = false;
		$cmd = "sudo -u dirind /usr/bin/popcp '$repSource' '$urlDest'";
		$out = array();
		$err = '';
		exec($cmd, $out, $err);
		if ($err!=''){
			echo("<span style=\"color:red\"><b>Commande : </b>$cmd <b>Code erreur : </b>$err<br></span>\n");
		}	else {
			echo sortie("$urlDest <b>OK</b><br>");
			flush();
		}
	}





////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

	function sortie($t){
		global $nb;
		$t = str_replace('\n','',$t);
		return '
			<script language="javascript">
				document.getElementById(\'sortie\').innerHTML = \'Encore '.$nb.' fichiers : '.addslashes($t).'\';
			</script>
		';
	}





////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

	function afficheLegende(){
		global $legende;
		return "
			<table width=\"350\" border=\"0\" cellspacing=\"5\" cellpadding=\"0\">
			  <tr>
				 <td align='left' colspan='2'><b>Légende:</b></td>
			  </tr>
			  <tr>
				<td width=\"20\" bgcolor=\"".$legende['vertFonce']."\" style='cursor:pointer' onClick=\"javascript:selectCouleur('vertFonce[]')\">&nbsp;</td>
				<td width=\"*\" align='left' >Destination absente</td>
			  </tr>
			  <tr>
				<td width=\"20\" bgcolor=\"".$legende['vert']."\" style='cursor:pointer' onClick=\"javascript:selectCouleur('vert[]')\">&nbsp;</td>
				<td width=\"*\" align='left' >Destination identique ou plus ancienne</td>
			  </tr>
			  <tr>
				<td bgcolor=\"".$legende['orange']."\" style='cursor:pointer' onClick=\"javascript:selectCouleur('orange[]')\">&nbsp;</td>
				<td align='left' >Destination plus récente mais de même taille</td>
			  </tr>
			  <tr>
				<td bgcolor=\"".$legende['rouge']."\" style='cursor:pointer' onClick=\"javascript:selectCouleur('rouge[]')\">&nbsp;</td>
				<td align='left' >Destination plus récente de taille différente</td>
			  </tr>
			</table>
		";
	}

?>
