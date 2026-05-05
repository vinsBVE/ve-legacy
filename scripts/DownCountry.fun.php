<?php
if (! function_exists('DownCountry')) { 
    /**
     * Retourne un array contenant tous les identifiants des pays faisant partie de la zone géographique passée en paramètre.
     * @param int $c Identifiant de la zone géographique
     * @return array Identifiants des zones géographiques incluses dans $c
     */
	function DownCountry($c){
		if (!$c){
			$c = "8318";
		}
		if($c == 9999){
			return array(9999);
		}
		$tab = array();
		@include(Application::getPathBeginning().'/data_'.Application::getSiteId().'/downcountry/'.$c.'.inc.php');
		return $tab;
	}
}
?>
