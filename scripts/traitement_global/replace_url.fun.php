<?php
if(!function_exists("replace_extension")){
	function replace_extension($host){
		$host = mb_strtolower($host, PROJECT_CHARSET);
		$tab_extension = array (
			"com.mx" => "es",
			"fr" => "fr",
			"de" => "de",
			"it" => "it",
			"es" => "es",
			"online" => "online"
		);
        preg_match("/((((dev([A-Za-z]*))(\.(pdf|news|admin|www|classified|worker))?)|src\.img|img|pdf|news|admin|www|preprod|classified|worker)\.)?((di|ae|ne|me|ag|ar)([0-9]*)\.)?([^\.]*(directind|nautic|archie|medical|agri|aero)[^\.]*)\.(.*)/",$host,$decoupe_url);
		$debut=$decoupe_url[1];
		if(empty($debut)){$debut="www.";}
		if($debut=="di5."){$debut="www.";}
		if($decoupe_url[12]=="directind"){$milieu="directindustry";}
		if($decoupe_url[12]=="nautic"){$milieu="nauticexpo";}
		if($decoupe_url[12]=="archie"){$milieu="archiexpo";}
		if($decoupe_url[12]=="medical"){$milieu="medicalexpo";}
		if($decoupe_url[12]=="agri"){$milieu="agriexpo";}
		if($decoupe_url[12]=="aero"){$milieu="aeroexpo";}
		if(array_key_exists($decoupe_url[13], $tab_extension)){
			$fin=$tab_extension[$decoupe_url[13]];
		}
		else{
			$fin="com";
		}
		return $debut.";".$milieu.".;".$fin;
	}
}
?>