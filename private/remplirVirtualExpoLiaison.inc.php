<?php
////////////////////////////////////////////////////////////////////////////////////////////////
//fonctions
/**
ENTREE: tableau contenant n tableaux (tableau vide ou non) de n1, n2... éléments
SORTIE: tableau de (n1 x n2 x...) tableaux, ces derniers contenants les différentes combinaisons
exemple: 	entrée array(array(1,2,3), array(), array(5,6))
			sortie array(array(1,5), array(1,6), arrayarray(2,5), arrayarray(2,6), arrayarray(3,5), arrayarray(3,6))
*/
function produitCartesien($ensembleTableau){
	$vv = 'VALEURPOURTABVIDE';
	$resultat = array();

	$temp = $ensembleTableau;
	$cptNiveau = 0;
	$debutCode = '';
	$milieuCode = '$resultat[] = array(';
	$finCode = '';
	foreach($temp as $k=>$t){
		if(!is_array($t)) return false;
		if(count($t)==0){
			$ensembleTableau[$k] = $vv;
		}
		else{
			${'N'.$cptNiveau} = $t;
			${'K'.$cptNiveau} = $k;
			$debutCode.='foreach($N'.$cptNiveau.' as $valN'.$cptNiveau.'){';
			$tabMilieuCode[]='$K'.$cptNiveau.'=>$valN'.$cptNiveau;
			$finCode.='}';
		}
		$cptNiveau++;
	}
	$milieuCode.=implode(', ', $tabMilieuCode);
	$milieuCode.=');';
	$code = $debutCode.$milieuCode.$finCode;
	eval($code);
	return $resultat;
}

function getSitesWeb($site){
	global $SITE_LABEL, $SITE_NAME, $SITE_ID, $__GLOB__;
	//mémorisation du site courant et changement de site
	$out = array();
	$mem = strtolower($SITE_ID);
	selection_site($site, $SITE_NAME);

	$SITE_NAME = $__GLOB__->SITE_NAME();
	$SITE_ID = $__GLOB__->SITE_ID();
	$SITE_LABEL = $__GLOB__->SITE_LABEL();

    Application::getQueryTest()->setTabHosts($site);
    Application::getQueryTest()->setParamConnexion($site,Application::getQueryTest()->pwdBdd);
	$q = "
		SELECT 	SiteWeb, RefFiche
		FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
		WHERE SiteWeb<>''
		  AND SiteWeb<>'-'
		  AND SiteWeb<>'www.'
		  AND SiteWeb<>'under construction'
                  AND SiteWeb NOT LIKE '%facebook%'
		order by AssoFamille ASC";
	echo $q;
    $r = mysql_load_balanced_query($q);
	//préparation du resultat
	$tab = array();

	while ($lig = mysql_fetch_assoc($r)){
                $siteWeb = strtolower(trim($lig['SiteWeb']));
                $matches = [];
                if (1 === preg_match('/^((http|https):\/\/)?([A-Z0-9][A-Z0-9_-]*(?:\.[A-Z0-9][A-Z0-9_-]*)+):?(\d+)?\/?/i', $siteWeb, $matches)) {
                    $tab[$matches[3]][] = ($lig['RefFiche'] ? $lig['RefFiche'] : 0);
                }

	}
	//rétablissement du site
	selection_site($mem, $SITE_NAME);

	$SITE_NAME = $__GLOB__->SITE_NAME();
	$SITE_ID = $__GLOB__->SITE_ID();
	$SITE_LABEL = $__GLOB__->SITE_LABEL();

    Application::getQueryTest()->setTabHosts($mem);
    Application::getQueryTest()->setParamConnexion($mem,Application::getQueryTest()->pwdBdd);
	//retour
	return $tab;
}

function getPourcentage($n, $total){
	return floor((($n*100)/$total))."%";
}

////////////////////////////////////////////////////////////////////////////////////////////////
?>
