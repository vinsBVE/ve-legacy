<?php
	global $tabref;
	$tabref = array();

	$tabref["di"]["Fr"] = "fabricant-industriel";
	$tabref["di"]["En"] = "industrial-manufacturer";
	$tabref["di"]["It"] = "fabbricante-industriale";
	$tabref["di"]["Es"] = "fabricante-industrial";
	$tabref["di"]["De"] = "industrie-hersteller";

	$tabref["ne"]["Fr"] = "fabricant-bateau";
	$tabref["ne"]["En"] = "boat-manufacturer";
	$tabref["ne"]["It"] = "fabbricante-barca";
	$tabref["ne"]["Es"] = "fabricante-barco";
	$tabref["ne"]["De"] = "boot-hersteller";

	$tabref["ae"]["Fr"] = "fabricant-architecture-design";
	$tabref["ae"]["En"] = "architecture-design-manufacturer";
	$tabref["ae"]["It"] = "fabbricante-architettura-design";
	$tabref["ae"]["Es"] = "fabricante-arquitectura-design";
	$tabref["ae"]["De"] = "architektur-design-hersteller";

	$tabref["me"]["Fr"] = "fabricant-medical";
	$tabref["me"]["En"] = "medical-manufacturer";
	$tabref["me"]["It"] = "fabbricante-medico";
	$tabref["me"]["Es"] = "fabricante-medical";
	$tabref["me"]["De"] = "medizin-hersteller";

if(!function_exists("getTabrefUrl")){

	function getTabrefUrl($SITE_ID,$l,$kwref,$id_kwref,$filtre="",$html=true,$connexe=false){

		global $tabref;
		$connexe_prefix = $connexe?'-co':'';
		return "/".$tabref[$SITE_ID][$l].$connexe_prefix."/".$filtre.$kwref."-".$id_kwref.( $html ? ".html" : '' );
	}
}
?>