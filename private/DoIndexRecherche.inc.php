<?php
/**
 * Gestion des tirets dans les mots
 * A-B C D-E doit donner
 * A-B C D-E, A-B C D E, A-B C DE,
 * AB C D-E, AB C DE, AB C D E,
 * A B C D-E, A B C DE, A B C D E
 *
 * @param string $mot
 * @return array
 */
/*
global $useCache, $fichierCache;
if($useCache){
	echo "av include($fichierCache)\n";
	include($fichierCache);
	echo "ap include($fichierCache)\n";
}
*/

function updateProduitPertinanceFromArray(&$ListeProduit, &$pertinanceArray, $lg){
	foreach($ListeProduit as $idprod=>$data){
		if(isset($pertinanceArray[$idprod])){
			if($pertinanceArray[$idprod][$lg]["IDPTexte"]){
				$ListeProduit[$idprod]["IDPTexte"]++;
			}
			if($pertinanceArray[$idprod][$lg]["IDPLien"]){
				$ListeProduit[$idprod]["IDPLien"]++;
			}
			if($pertinanceArray[$idprod][$lg]["Video"]){
				$ListeProduit[$idprod]["Video"]++;
			}
			if($pertinanceArray[$idprod][$lg]["PDF"]){
				$ListeProduit[$idprod]["PDF"]++;
			}
            if($pertinanceArray[$idprod][$lg]["NewProduct"]){
                $ListeProduit[$idprod]["NewProduct"]++;
            }
            if($pertinanceArray[$idprod][$lg]["Salons"]){
                $ListeProduit[$idprod]["Salons"]++;
            }
		}
	}
}

function updateProduitPertinanceFromRow($row, &$pertinanceArray){
	$langues = array('En', 'De', 'Fr', 'Es', 'It');
	$IDProduit = $row['ID'];
	$StatutCom = $row['StatutCom'];
	if(!empty($IDProduit)){
		$pertinanceArray[$IDProduit] = array();
		foreach($langues as $langue){
			$pertinanceArray[$IDProduit][$langue] = array();

			//NewProduct
			$pertinanceArray[$IDProduit][$langue]['NewProduct'] = ($row['IsNewProduct']=='1' and Permissions::getPermission('SHOW_PRODUCT', $StatutCom));
			//PDF
			$PDFArray = explode(',', $row['PDFLangue']);
			$pertinanceArray[$IDProduit][$langue]['PDF'] = ((in_array($langue, $PDFArray) or in_array('En', $PDFArray)) and Permissions::getPermission('SHOW_PDF', $StatutCom));
			//Video
			$VideoArray = explode(',', $row['VideoLangue']);
			$pertinanceArray[$IDProduit][$langue]['Video'] = ((in_array($langue, $VideoArray) or in_array('En', $VideoArray)) and Permissions::getPermission('SHOW_VIDEO', $StatutCom));
			//IDPTexte
			$pertinanceArray[$IDProduit][$langue]['IDPTexte'] = ((mb_strlen($row['IDPText'.$langue], PROJECT_CHARSET)>0 or mb_strlen($row['IDPTextEn'], PROJECT_CHARSET)>0) and Permissions::getPermission('SHOW_IDP_TEXT', $StatutCom));
			//IDPLien
			$pertinanceArray[$IDProduit][$langue]['IDPLien'] = (((mb_strlen($row['IDPLien'.$langue], PROJECT_CHARSET)>0 and $row['IDPLien'.$langue]!='http://') or (mb_strlen($row['IDPLienEn'], PROJECT_CHARSET)>0) and $row['IDPLienEn']!='http://') and Permissions::getPermission('SHOW_IDP_LINK', $StatutCom));
            //Salons
            $pertinanceArray[$IDProduit][$langue]['Salons'] = ($row['Salons']=='1' and Permissions::getPermission('SHOW_SALON', $StatutCom));
		}
	}
}

function traite_tiret($mot_info,$isSyn=false){

    $resultat_full = array();

    if($isSyn){
        //si on traite un synonyme on ne garde que A B et AB
        $resultat_full[] = str_replace("-"," ",$mot_info);
        $resultat_full[] = str_replace("-","",$mot_info);
    }
    else{
		$mot_sans_tiret=str_replace(array('-','§') ,' ',$mot_info);
		$resultat_full[]=$mot_sans_tiret;
		$tab_mot_sans_tiret = explode(" ",$mot_sans_tiret);
		foreach($tab_mot_sans_tiret as $mot_a_inserer){
			$resultat_full[]=$mot_a_inserer;
		}

		$mot_tout_colle=str_replace(array('-','§'),'',$mot_info);
		$resultat_full[]=$mot_tout_colle;
		$tab_mot_tout_colle = explode(' ',$mot_tout_colle);
		foreach($tab_mot_tout_colle as $mot_a_inserer){
			$resultat_full[]=$mot_a_inserer;
		}
    }

	return array_unique($resultat_full);
}

/**
 * Ajoute l'id pour le mot entier et les mots le composant, dans tab.
 *
 * @param string $mot
 * @param string $lg la langue
 * @param array $tab par référence
 * @param string $type KW, KWRef, Prod, Soc, MarqueProd, GroupeSoc.
 * @param boolean $entier
 * @param boolean $deja_coupe
 */
function gestion_mot($mot,$lg,&$tab,$id,$type,$entier=false,$deja_decoupe=false){

	/**
	 * quand on a A-B on doit indexer A, B, AB et A-B
	 */
	if(preg_match("/[\-§]/",$mot) && !$deja_decoupe){
		$tab_mots = traite_tiret($mot);
		foreach ($tab_mots as $morceau){
		    $tmp_entier=$entier;
	        if(!($mot==$morceau || $morceau==str_replace(array('-','§'),'',$mot) || $morceau==str_replace(array('-','§'),' ',$mot))){
		      $tmp_entier = false;
		    }
		    gestion_mot($morceau,$lg,$tab,$id,$type,$tmp_entier,true);
		}
	}
	else{
		if($type=="KWRef"){
			$mot = traitement_motcle($mot,$lg,true,true,false);
		}
		else{
			$mot = traitement_motcle($mot,$lg);
		}
		$decoupe = preg_split("/[^A-Za-z0-9]/",$mot);
		foreach ($decoupe as $sous_mot) {
			if ($sous_mot) {
                //on nettoie les sous parties d'un mot
				$sous_mot = traitement_motcle($sous_mot,$lg);
				//on n'ajoute l'info que si le sous-mot est différent du mot complet
                //ou si on ne traite pas le mot entier
				if(($sous_mot != $mot || !$entier) && !empty($sous_mot)){
					if(!preg_match("/§".$id."§/",$tab[$sous_mot][$lg][$type])){
						$tab[$sous_mot][$lg][$type] .= "§".$id."§";
					}
				}
			}
		}
		if ($entier) {
			if(!preg_match("/§".$id."§/",$tab[$mot][$lg][$type."Exact"])){
				$tab[$mot][$lg][$type."Exact"] .= "§".$id."§";
			}
		}
	}
}

/**
 * recherche le mot composés dans
 * KW, KWRef, Produit, MarqueProd, Societe, Groupesoc
 *
 * @param string $mot
 * @param string $langue
 * @param array $tab_restriction
 * @return array
 */

function cherche_mot($mot,$langue,$tab_restriction){

	global $tab_keyword,$tab_kwref,$tab_prod,$tab_soc,$tab_grp;

	//recherche dans les keyword
	foreach ($tab_restriction["KW"] as $id ){

		$infos = $tab_keyword[$id];
		$singulier = " ".$infos[$langue]["Sg"]." ";
		$pluriel = " ".$infos[$langue]["Pl"]." ";

		if(preg_match("/".$mot."/",$singulier) || preg_match("/".$mot."/",$pluriel)){
			$tab_res["KW"] .= "§".$id."§";
		}
	}

	//recherche dans les KWRef
	foreach ($tab_restriction["KWRef"] as $id ){

		$infos = $tab_kwref[$id];
		$singulier = " ".$infos[$langue]["Sg"]." ";
		$pluriel = " ".$infos[$langue]["Pl"]." ";

		if(preg_match("/".$mot."/",$singulier) || preg_match("/".$mot."/",$pluriel)){
			$tab_res["KWRef"] .= "§".$id."§";
		}
	}

	//on recherche dans les mot-clés produits
	foreach ($tab_restriction["Prod"] as $id ){

		$infos = $tab_prod[$id];
		$singulier = " ".$infos[$langue]["Sg"]." ";
		$pluriel = " ".$infos[$langue]["Pl"]." ";

		if(preg_match("/".$mot."/",$singulier) || preg_match("/".$mot."/",$pluriel)){
			$tab_res["Prod"] .= "§".$id."§";
		}
	}

	//recherche dans les marques produits
	foreach ($tab_restriction["MarqueProd"] as $id ){

		$infos = $tab_prod[$id];
		$marque = " ".$infos["Marque"]." ";

		if(preg_match("/".$mot."/",$marque)){
			$tab_res["MarqueProd"] .= "§".$id."§";
		}
	}

	//recherche dans les noms de sociétés
	foreach ($tab_restriction["Soc"] as $id ){

		$infos = $tab_soc[$id];

		$singulier = " ".$infos[$langue]["Sg"]." ";
		$pluriel = " ".$infos[$langue]["Pl"]." ";

		if(preg_match("/".$mot."/",$singulier) || preg_match("/".$mot."/",$pluriel)){
			$tab_res["Soc"] .= "§".$id."§";
		}
    }

    //recherche dans les noms de groupes
	foreach ($tab_restriction["GroupeSoc"] as $id ){

		$infos = $tab_grp[$id];

	    $grp = " ".$infos["Groupe"];

        if(preg_match("/".$mot."/",$grp)){
			$tab_res["GroupeSoc"] .= "§".$id."§";
		}
    }

	return $tab_res;
}

/**
 * concatene les valeurs des deux tableaux pour lesquelles les clés sont identiques
 *
 * @param array $tab1
 * @param array $tab2
 *
 * @return array tableau mergé
 */

function tab_merge($tab1,$tab2){

	$tab_vus = array();

	foreach ($tab1 as $k=>$v){
		$tab_res[$k] = $v.$tab2[$k];
		$tab_vus[] = $k;
	}

	foreach ($tab2 as $k=>$v){
		if(!in_array($k,$tab_vus)){
			$tab_res[$k] = $v;
			$tab_vus[] = $k;
		}
	}

	return $tab_res;

}


function tab_merge_unique($tab1,$tab2,$ECHO=false){

	$tab_vus = array();

	foreach ($tab1 as $k=>$v){

		$v12 = $v.$tab2[$k];
		$new_v = mb_substr($v12, 1, -1, PROJECT_CHARSET);
		if($ECHO) echo "\$new_v = $new_v\n";
		$tab_id = explode("§§",$new_v);
		$tab_id = array_unique($tab_id);
		$tab_res[$k] = "§".implode("§§",$tab_id)."§";
		//$tab_res[$k] = $tab_id;
		$tab_vus[] = $k;

	}

	foreach ($tab2 as $k=>$v){
		if(!in_array($k,$tab_vus)){
			$tab_res[$k] = $v;
			$tab_vus[] = $k;
		}
	}

	return $tab_res;

}

/**
 * @theme : retourne l'intersection de toutes les valeurs du tableau
 *
 * @param array $tab
 *
 * @return array
 */

function intersection($tab){

	$nb_ligne = count($tab);
	$passage = 1;

	if($nb_ligne <= 1){
		$tab_resultat = $tab[0];
	}
	else {

		while ($passage < $nb_ligne) {

			if($passage == 1){
				$tmp1 = $tab[0];
				$tmp2 = $tab[1];
			}
			else
				$tmp2 = $tab[$passage];

			foreach ($tmp1 as $nomcolonne => $infoscolonne){

				if(!preg_match("/Syn/",$nomcolonne)){
					//on prend les ID de chaque "nomcolonne" qui sont présents des deux cotés

					$liste1 = explode("§",$infoscolonne);
					$liste2 = explode("§",$tmp2[$nomcolonne]);

					$liste1_tmp = array();
					$liste2_tmp = array();

					foreach ($liste1 as $k=>$v){
						if($v){
							$liste1_tmp[] = $v;
						}
					}

					foreach ($liste2 as $k=>$v){
						if($v){
							$liste2_tmp[] = $v;
						}
					}

					$liste3 = array_intersect($liste1_tmp,$liste2_tmp);

					if(count($liste3)>=1)
						$tab_res_tmp[$nomcolonne] = "§".implode("§",$liste3)."§";
					else
						$tab_res_tmp[$nomcolonne] = "";
				}
			}

			foreach ($tab_res_tmp as $nomcolonne => $valcolonne){
				$tmp1[$nomcolonne] = $valcolonne;
			}

			$passage++;
		}

		$tab_resultat = $tmp1;
	}

	foreach ($tab_resultat as $nomcolonne => $valcolonne){
		if($nomcolonne && $nomcolonne != "0" && !preg_match("/Syn/",$nomcolonne)){
			$tab_resultat_ok["Syn".$nomcolonne] = $valcolonne;
		}
	}

	return $tab_resultat_ok;
}

/**
 * fait l'union de x tableaux
 * @param array $tab qui contient des éléments à merger
 *
 * @return array le tableau mergé, dédoublonné contenant les éléments du tableau en paramètre
 */

function union($tab){

	global $liste_colonne;

	$nb_ligne = count($tab);
	$passage = 1;

	if($nb_ligne <= 1){
		$tab_resultat = $tab[0];
	}
	else {

		while ($passage < $nb_ligne) {

			if($passage == 1){
				$tmp1 = $tab[0];
				$tmp2 = $tab[1];
			}
			else{
				$tmp2 = $tab[$passage];
			}
			foreach ($liste_colonne as $nomcolonne){

				//on prend les ID de chaque "nomcolonne" qui sont présents des deux cotés

				$liste1 = explode("§",$tmp1[$nomcolonne]);
				$liste2 = explode("§",$tmp2[$nomcolonne]);

				$liste1_tmp = array();
				$liste2_tmp = array();

				foreach ($liste1 as $k=>$v){
					if($v){
						$liste1_tmp[] = $v;
					}
				}

				foreach ($liste2 as $k=>$v){
					if($v){
						$liste2_tmp[] = $v;
					}
				}
				$liste3 = array_merge($liste1_tmp,$liste2_tmp);

				$tab_res_tmp[$nomcolonne] = $liste3;
			}

			foreach ($tab_res_tmp as $nomcolonne => $valcolonne){
				$tmp1[$nomcolonne] = $valcolonne;
			}

			$passage++;
		}

		$tab_resultat = $tmp1;
	}

	foreach ($tab_resultat as $nomcolonne => $valcolonne){
		if($nomcolonne && $nomcolonne != "0" && !preg_match("/Syn/",$nomcolonne)){
			$tab_resultat_ok[$nomcolonne] = $valcolonne;
		}
	}
	$tab_resultat_dedoub = array_unique($tab_resultat_ok);

	return $tab_resultat_dedoub;

}


/**
 * fait l'union de x tableaux
 * @param array $tab qui contient des éléments à merger
 *
 * @return array le tableau mergé, dédoublonné contenant les éléments du tableau en paramètre
 */

function union_bis($tab){

	global $liste_colonne;

	$nb_ligne = count($tab);
	$passage = 1;

	if($nb_ligne <= 1){
		$tab_resultat = $tab[0];
	}
	else {

		while ($passage < $nb_ligne) {

			if($passage == 1){
				$tmp1 = $tab[0];
				$tmp2 = $tab[1];
			}
			else{
				$tmp2 = $tab[$passage];
			}
			foreach ($liste_colonne as $nomcolonne){

				$liste12 = $tmp1[$nomcolonne].$tmp2[$nomcolonne];
				$liste12 = mb_substr($liste12, 1, -1, PROJECT_CHARSET);
				$liste3 = explode("§§",$liste12);
				$liste3 = array_unique($liste3);
				//on prend les ID de chaque "nomcolonne" qui sont présents des deux cotés
				/*
				$liste1 = explode("§",$tmp1[$nomcolonne]);
				$liste2 = explode("§",$tmp2[$nomcolonne]);

				$liste1_tmp = array();
				$liste2_tmp = array();

				foreach ($liste1 as $k=>$v){
					if($v){
						$liste1_tmp[] = $v;
					}
				}

				foreach ($liste2 as $k=>$v){
					if($v){
						$liste2_tmp[] = $v;
					}
				}
				$liste3 = array_merge($liste1_tmp,$liste2_tmp);
				*/
				$tab_res_tmp[$nomcolonne] = $liste3;
			}

			foreach ($tab_res_tmp as $nomcolonne => $valcolonne){
				$tmp1[$nomcolonne] = $valcolonne;
			}

			$passage++;
		}

		$tab_resultat = $tmp1;
	}

	foreach ($tab_resultat as $nomcolonne => $valcolonne){
		if($nomcolonne && $nomcolonne != "0" && !preg_match("/Syn/",$nomcolonne)){
			$tab_resultat_ok[$nomcolonne] = $valcolonne;
		}
	}
	$tab_resultat_dedoub = array_unique($tab_resultat_ok);

	return $tab_resultat_dedoub;

}
?>
