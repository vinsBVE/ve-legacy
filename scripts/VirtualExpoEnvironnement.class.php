<?php
// On s'assure d'inclure la classE Application ici.
// Car selon certains endroit où est appelée cette classe,  "Application" ne l'est pas.
include_once(dirname(__FILE__) . '/traitement_global/Application.class.php');

/**
 * @theme : classe VirtualExpoEnvironnement
 * definit les variables d'environnement en fonction du HTTP_HOST
 */
include_once Application::getPathBeginning() . "/scripts/traitement_global/replace_url.fun.php";
if(!class_exists("VirtualExpoEnvironnement")){

class VirtualExpoEnvironnement{
	/**
	 * Liste des variables d'environnement
	 * @var array
	 */
	var $TabEnv;

	/**
	 * @var array
	 */
	public static $EnvTable = array(
		'di'=>array('SITE_LABEL'=>'DirectIndustry',
					'SITE_BGCOLOR'=>'#4356A6',
					'SITE_FGCOLOR'=>'#FF9600',
					'SITE_LNKCOLOR'=>'#4356A6',
					'SITE_LNKHOVER'=>'#FF9600',
					'SITE_GRAY' => '#DADBDF',
					'SITE_LIGHTGRAY' => '#C0C0C0',
					'SITE_DARKGRAY' => '#AFAFAF',
					'SITE_PHPMYVISITES'=>array("En"=>"1","Fr"=>"2","De"=>"3","Es"=>"4","It"=>"5"),
					'CAT_AUCUNE'=>'Z',
                    'BGCOLOR_CLAIR' => '#95B2E6',
                    'FGCOLOR_CLAIR' => '#FFBB59'),
		'ne'=>array('SITE_LABEL'=>'NauticExpo',
					'SITE_BGCOLOR'=>'#18306C',
					'SITE_FGCOLOR'=>'#68C3EE',
					'SITE_LNKCOLOR'=>'#18306C',
					'SITE_LNKHOVER'=>'#68C3EE',
					'SITE_GRAY' => '#DADBDF',
					'SITE_LIGHTGRAY' => '#C0C0C0',
					'SITE_DARKGRAY' => '#AFAFAF',
					'SITE_PHPMYVISITES'=>array("En"=>"6","Fr"=>"7","De"=>"8","Es"=>"9","It"=>"10"),
					'CAT_AUCUNE'=>'ZA',
                    'BGCOLOR_CLAIR' => '#68C3EE',
                    'FGCOLOR_CLAIR' => '#A1D6FF'),
		'ae'=>array('SITE_LABEL'=>'ArchiExpo',
					'SITE_BGCOLOR'=>'#4E4443',
					'SITE_FGCOLOR'=>'#988B8B',
					'SITE_LNKCOLOR'=>'#4E4443',
					'SITE_LNKHOVER'=>'#988B8B',
					'SITE_GRAY' => '#DADBDF',
					'SITE_LIGHTGRAY' => '#C0C0C0',
					'SITE_DARKGRAY' => '#AFAFAF',
					'SITE_PHPMYVISITES'=>'array("En"=>"11","Fr"=>"12","De"=>"13","Es"=>"14","It"=>"15")',
					'CAT_AUCUNE'=>'ZA',
                    'BGCOLOR_CLAIR' => '#988B8B',
                    'FGCOLOR_CLAIR' => '#B1C5D8'),
		'me'=>array('SITE_LABEL'=>'MedicalExpo',
					'SITE_BGCOLOR'=>'#719197',
					'SITE_FGCOLOR'=>'#5C838A',
					'SITE_LNKCOLOR'=>'#719197',
					'SITE_LNKHOVER'=>'#5C838A',
					'SITE_GRAY' => '#DADBDF',
					'SITE_LIGHTGRAY' => '#C0C0C0',
					'SITE_DARKGRAY' => '#AFAFAF',
					'SITE_PHPMYVISITES'=>'array("En"=>"16","Fr"=>"17","De"=>"18","Es"=>"19","It"=>"20")',
					'CAT_AUCUNE'=>'ZA',
                    'BGCOLOR_CLAIR' => '#719197',
                    'FGCOLOR_CLAIR' => '#FFBB59'),
		'ag'=>array('SITE_LABEL'=>'AgriExpo',
					'SITE_BGCOLOR'=>'#3a3a3a',
					'SITE_FGCOLOR'=>'#91d333',
					'SITE_LNKCOLOR'=>'#3C5232',
					'SITE_LNKHOVER'=>'#91988B',
					'SITE_GRAY' => '#DADBDF',
					'SITE_LIGHTGRAY' => '#C0C0C0',
					'SITE_DARKGRAY' => '#AFAFAF',
					'SITE_PHPMYVISITES'=>'array("En"=>"11","Fr"=>"12","De"=>"13","Es"=>"14","It"=>"15")',
					'CAT_AUCUNE'=>'ZA',
                    'BGCOLOR_CLAIR' => '#91988B',
                    'FGCOLOR_CLAIR' => '#B1C5D8'),
		'ar'=>array('SITE_LABEL'=>'AeroExpo',
					'SITE_BGCOLOR'=>'#225989',
					'SITE_FGCOLOR'=>'#2EADD1',
					'SITE_LNKCOLOR'=>'#4E4443',
					'SITE_LNKHOVER'=>'#988B8B',
					'SITE_GRAY' => '#DADBDF',
					'SITE_LIGHTGRAY' => '#C0C0C0',
					'SITE_DARKGRAY' => '#AFAFAF',
					'SITE_PHPMYVISITES'=>'array("En"=>"11","Fr"=>"12","De"=>"13","Es"=>"14","It"=>"15")',
					'CAT_AUCUNE'=>'ZA',
                    'BGCOLOR_CLAIR' => '#988B8B',
                    'FGCOLOR_CLAIR' => '#B1C5D8')
	);

	/**
	 * @theme : constructeur
	 * @param string $http_host
	 * @return VirtualExpoEnvironnement
	 */
	function VirtualExpoEnvironnement($http_host){
	    //on fait une premiere decoupe pour vraiment recuperer le debut de l'url tape
	    //parce que replace extension remplace di6 par www par exemple
	    $arrDecoupe = explode(".",$http_host);
	    $vraiDebut = $arrDecoupe[0];
	    $this->TabEnv["VRAI_DEBUT"] = $vraiDebut;
		list($debut,$milieu,$fin)=explode(".;",replace_extension($http_host));
		if($milieu=="directindustry" || $milieu == "directindustrie"){
			$SITE_ID = "di";
			$SITE_LABEL = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LABEL'];
			$SITE_BGCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_BGCOLOR'];
			$SITE_FGCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_FGCOLOR'];
			$SITE_LNKCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LNKCOLOR'];
			$SITE_LNKHOVER = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LNKHOVER'];
			$SITE_GRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_GRAY'];
			$SITE_LIGHTGRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LIGHTGRAY'];
			$SITE_DARKGRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_DARKGRAY'];
			$SITE_PHPMYVISITES = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_PHPMYVISITES'];
			$CAT_AUCUNE = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['CAT_AUCUNE'];
		}
		elseif($milieu=="nauticexpo" || $milieu == "enautic"){
			$SITE_ID = "ne";
			$SITE_LABEL = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LABEL'];
			$SITE_BGCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_BGCOLOR'];
			$SITE_FGCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_FGCOLOR'];
			$SITE_LNKCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LNKCOLOR'];
			$SITE_LNKHOVER = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LNKHOVER'];
			$SITE_GRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_GRAY'];
			$SITE_LIGHTGRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LIGHTGRAY'];
			$SITE_DARKGRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_DARKGRAY'];
			$SITE_PHPMYVISITES = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_PHPMYVISITES'];
			$CAT_AUCUNE = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['CAT_AUCUNE'];
		}
		elseif($milieu=="archiexpo" || $milieu == "architectural-expo"){
			$SITE_ID = "ae";
			$SITE_LABEL = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LABEL'];
			$SITE_BGCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_BGCOLOR'];
			$SITE_FGCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_FGCOLOR'];
			$SITE_LNKCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LNKCOLOR'];
			$SITE_LNKHOVER = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LNKHOVER'];
			$SITE_GRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_GRAY'];
			$SITE_LIGHTGRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LIGHTGRAY'];
			$SITE_DARKGRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_DARKGRAY'];
			$SITE_PHPMYVISITES = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_PHPMYVISITES'];
			$CAT_AUCUNE = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['CAT_AUCUNE'];
		}
		elseif($milieu=="medicalexpo" || $milieu == "medical-expo"){
			$SITE_ID = "me";
			$SITE_LABEL = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LABEL'];
			$SITE_BGCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_BGCOLOR'];
			$SITE_FGCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_FGCOLOR'];
			$SITE_LNKCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LNKCOLOR'];
			$SITE_LNKHOVER = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LNKHOVER'];
			$SITE_GRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_GRAY'];
			$SITE_LIGHTGRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LIGHTGRAY'];
			$SITE_DARKGRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_DARKGRAY'];
			$SITE_PHPMYVISITES = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_PHPMYVISITES'];
			$CAT_AUCUNE = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['CAT_AUCUNE'];
		}
		elseif($milieu=="agriexpo"){
			$SITE_ID = "ag";
			$SITE_LABEL = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LABEL'];
			$SITE_BGCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_BGCOLOR'];
			$SITE_FGCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_FGCOLOR'];
			$SITE_LNKCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LNKCOLOR'];
			$SITE_LNKHOVER = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LNKHOVER'];
			$SITE_GRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_GRAY'];
			$SITE_LIGHTGRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LIGHTGRAY'];
			$SITE_DARKGRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_DARKGRAY'];
			$SITE_PHPMYVISITES = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_PHPMYVISITES'];
			$CAT_AUCUNE = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['CAT_AUCUNE'];
		}
		elseif($milieu=="aeroexpo"){
			$SITE_ID = "ar";
			$SITE_LABEL = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LABEL'];
			$SITE_BGCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_BGCOLOR'];
			$SITE_FGCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_FGCOLOR'];
			$SITE_LNKCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LNKCOLOR'];
			$SITE_LNKHOVER = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LNKHOVER'];
			$SITE_GRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_GRAY'];
			$SITE_LIGHTGRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LIGHTGRAY'];
			$SITE_DARKGRAY = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_DARKGRAY'];
			$SITE_PHPMYVISITES = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_PHPMYVISITES'];
			$CAT_AUCUNE = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['CAT_AUCUNE'];
		}
		elseif($milieu=="virtual-expo"){
			$SITE_ID = "ve";
			$SITE_LABEL = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_LABEL'];
			$SITE_BGCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_BGCOLOR'];
			$SITE_FGCOLOR = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_FGCOLOR'];
		}
		$tabDebut=explode(".",$debut);
		if(count($tabDebut)>1 && $debut != "src.img"){
		   $CONTEXT="DEV";
		   $debut=$tabDebut[0];
		   $SITE_NAME = $debut;
		   $debutInfo=$tabDebut[1];
		}
		else{
		    $debutInfo=$debut;
    		if(
				( preg_match("/www/",$debut) || preg_match("/".$SITE_ID."[0-9]{1,2}/",$debut) || preg_match("/admin/",$debut) || preg_match("/pdf/",$debut) || preg_match("/news/",$debut) ||  preg_match("/classified/",$debut) ||  preg_match("/src/",$debut) )
				&&
				!(preg_match("/dev[a-z]/", $debut) )
				){
    			$CONTEXT = "PROD";
    			$SITE_NAME = "www";
    		}
    		else {
    			$CONTEXT = "DEV";
    			//$SITE_NAME = $debut;
    			$SITE_NAME = $vraiDebut;
    		}
		}
		$this->TabEnv["SITE_ID"] = $SITE_ID;
		$this->TabEnv["SITE_NAME"] = $SITE_NAME;
		$this->TabEnv["SITE_LABEL"] = $SITE_LABEL;
		$this->TabEnv["SITE_BGCOLOR"] = $SITE_BGCOLOR;
		$this->TabEnv["SITE_FGCOLOR"] = $SITE_FGCOLOR;
		$this->TabEnv["SITE_LNKCOLOR"] = $SITE_LNKCOLOR;
		$this->TabEnv["SITE_LNKHOVER"] = $SITE_LNKHOVER;
		$this->TabEnv["SITE_GRAY"] = $SITE_GRAY;
		$this->TabEnv["SITE_LIGHTGRAY"] = $SITE_LIGHTGRAY;
		$this->TabEnv["SITE_DARKGRAY"] = $SITE_DARKGRAY;
		$this->TabEnv["CONTEXT"] = $CONTEXT;
		$this->TabEnv["DEBUT_URL_PROD"] = array("www","news","pdf","classified");
		$this->TabEnv["DEBUT_URL"] = $debut;
		$this->TabEnv["DEBUT_INFO"] = $debutInfo;
		$this->TabEnv["MILIEU_URL"] = $milieu;
		$this->TabEnv["FIN_URL"] = $fin;
		$this->TabEnv["SITE_PHPMYVISITES"] = $SITE_PHPMYVISITES;
		$this->TabEnv["CAT_AUCUNE"] = $CAT_AUCUNE;
	}

	/**
	 * @theme retourne la liste des variables d'environnement
	 * @return array
	 */
	function GetEnvironnement(){
		return $this->TabEnv;
	}
}
}
?>
