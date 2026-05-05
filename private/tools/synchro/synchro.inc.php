<?php
/*
ne sert pas - à supprimer (les regexp sont passées en arguments
*/
function getFiltres($url){
	if(!file_exists($url)) die('ERREUR : Fichier de filtre absent');
	$flt = array();
	$flt = file($url);
	foreach($flt as $k=>$v){
		$trim = trim($v);
		if(		$trim[0]=='#'
			||	$trim=='')
			unset($flt[$k]);
		else
			$flt[$k] = str_replace("\r\n", '', $v);
	}
	return $flt;
}



function parcoursProfondeur($chemAbsRef, $chemRelRef, $chemAbsDest, $filtre, $recursif, &$arbo=array(), $sens = 'ref2dest') {
//parcours récursif de l'arborescence avec ajout de chaque fichier dans un tableau résultat de forme:
//'idx'=> array('urlBase'=>$base,'urlRel'=>$rep,'nom'=>$fich,'date'=>$dateModif,'taille'=>$dateModif);

	//echo "\n parcoursProfondeur($chemAbsRef, $chemRelRef, $chemAbsDest, $filtre, $recursif, &$arbo=array(), $action = 'noop') {";
	$action = ($sens=='ref2dest' ? 'testeDifferenceEtAbsences' : 'testeSuppression');

	if( $dir = opendir($chemAbsRef.$chemRelRef) ) {
		$nbFiltre = count($filtre);
		while( FALSE !== ($fich = readdir($dir)) ) {
			/*
			avec array_map ça serait sympa mais cun parcours partiel c'est mieux qu'un total... faut bencher peut-etre?
			array_map doit etre rapide(?)...
			$toto = array();
			$dupFich = array_pad($toto, $nbFiltre, $fich);
			$reponseFiltre = array_map('preg_match', $filtre, $dupFich);
			*/
			$urlRef = $chemAbsRef.$chemRelRef.$fich;
			$urlDest = $chemAbsDest.$chemRelRef.$fich;
			$chemin = $chemRelRef.$fich;

			if(!trouve($filtre, $urlRef)) {
				if(is_dir($urlRef)) {
					//si le répertoire existe sur l'environnement de dev
					if(is_dir($urlDest)){
						if($recursif){
							parcoursProfondeur($chemAbsRef, $chemin.'/', $chemAbsDest, $filtre, $recursif, $arbo, $sens);
						}
					}
					//s'il n'existe pas
					//TESTOF risque de provoquer des erreurs dans le cas d'un répertoire qui porte le mÃªme nom
					//qu'un fichier qu'il contient
					else{
						//var_dump($urlDest);

						$origine = $sens=='ref2dest' ? 'Referentiel' : 'Destination';
						$destination = $sens=='ref2dest' ? 'Destination' : 'Referentiel';


						$arbo[] = array('url'	=> $chemRelRef.$fich."/",
										'date'.$origine	=> date("YmdHis",filemtime($chemAbsRef.$chemRelRef.$fich)),
										'date'.$destination	=> false,
										'typeAnomalie'		=> ($sens=='ref2dest' ? '1' : '2'),
										'zNFT'				=> '3'
						);
					}
				}else{
					$action($chemAbsRef, $chemRelRef, $fich, $chemAbsDest, $arbo);
				}
			}
		}
	}
	return $arbo;
}

function trouve($filtres, $txt){
	foreach($filtres as $filtre)  {
		if(preg_match('/'.$filtre.'/', $txt)) {
			return TRUE;
		}
	}
	return FALSE;
}


function arrayToXml($array, $arrayRegExp=array(), $arrayParams = array()) {
    $xml  = "<?xml version=\"1.0\" encoding=\"utf-8\"?>\n";
    $xml .= "<service version=\"1.0\">\n";
    foreach($arrayParams as $val) {
        $xml .= "    <paramUrl>\n";
        $xml .= "        ".$val."\n";
        $xml .= "    </paramUrl>\n";
    }
    foreach($arrayRegExp as $val) {
        $xml .= "    <regexp>\n";
        $xml .= "        ".$val."\n";
        $xml .= "    </regexp>\n";
    }
    foreach($array as $val) {
        $xml .= "    <document>\n";
        foreach ($val as $key => $value) {
            $xml .= "        <{$key}>" . $value . "</{$key}>\n";
        }
        $xml .= "    </document>\n";
    }
    $xml .= "</service>\n";
    return $xml;
}

function trier($arbre){
	$return = array();
	for($zNFT='3'; $zNFT<5; $zNFT++){
		for($typeAnomalie='1'; $typeAnomalie<5; $typeAnomalie++){
			foreach($arbre as $k=>$a){
				if($a['zNFT']==$zNFT && $a['typeAnomalie']==$typeAnomalie){
					$return[] = $a;
					unset($arbre[$k]);
				}
			}
		}
	}
	return $return;
}


////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function noop(){};

function testeDifferenceEtAbsences($chemAbsRef, $chemRelRef, $fich, $chemAbsDest, &$arbo){
	if(!file_exists($chemAbsDest.$chemRelRef.$fich)){
		$arbo[] = array('url'	=> $chemRelRef.$fich,
						'dateReferentiel'	=> date("YmdHis",filemtime($chemAbsRef.$chemRelRef.$fich)),
						'dateDestination'	=> false,
						'typeAnomalie'		=> '1',
						'zNFT'				=> '4'
					);
	}elseif(!isSimilar($chemAbsRef, $chemRelRef, $fich, $chemAbsDest)){
		if(filemtime($chemAbsRef.$chemRelRef.$fich)>filemtime($chemAbsDest.$chemRelRef.$fich)){
			$arbo[] = array('url'	=> $chemRelRef.$fich,
							'dateReferentiel'	=> date("YmdHis",filemtime($chemAbsRef.$chemRelRef.$fich)),
							'dateDestination'	=> date("YmdHis",filemtime($chemAbsDest.$chemRelRef.$fich)),
							'typeAnomalie'		=> '3',
							'zNFT'				=> '4'
						);
		}
		else{
			$arbo[] = array('url'	=> $chemRelRef.$fich,
							'dateReferentiel'	=> date("YmdHis",filemtime($chemAbsRef.$chemRelRef.$fich)),
							'dateDestination'	=> date("YmdHis",filemtime($chemAbsDest.$chemRelRef.$fich)),
							'typeAnomalie'		=> '4',
							'zNFT'				=> '4'
						);
		}
	}
}

function testeSuppression($chemAbsRef, $chemRelRef, $fich, $chemAbsDest, &$arbo){
	//$chemAbsDest est le référentiel, est on est en train de parcourir le dev ($chemAbsRef) c'est pas une erreur
	if(!file_exists($chemAbsDest.$chemRelRef.$fich)){
		$arbo[] = array('url'	=> $chemRelRef.$fich,
						'dateReferentiel'	=> false,
						'dateDestination'	=> date("YmdHis",filemtime($chemAbsRef.$chemRelRef.$fich)),
						'typeAnomalie'		=> '2',
						'zNFT'				=> '4'
					);
	}
}


////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////



function isSimilar($chemAbsRef, $chemRelRef, $fichier, $chemAbsDest){
	if(md5_file($chemAbsRef.$chemRelRef.$fichier)==md5_file($chemAbsDest.$chemRelRef.$fichier)) return true;
	return false;
}


?>
