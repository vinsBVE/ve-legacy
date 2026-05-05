<?php

class LibMath{

	/**
	* retourne le pourcentage de progression entre a et b (dans le sens mathématique: par rapport à zero)
	*/	
	public static function progress($a, $b){
		$retour = false;
		if($a){ //si la progression n'est pas infinie
			$retour = ($b-$a)/$a*100;
		}
		return $retour;
	}
	/**
	* retourne le pourcentage de progression entre a et b tel (dans le sens VE: si le pourcentage est négatif: ça déscend )
	*/	
	public static function progressVE($a, $b){
		$retour = false;
		if($a){
			$retour = abs(($b-$a)/$a*100);
		}

		if($b<$a) $retour = -1 * $retour;
		return $retour;
	}
	/**
	*
	*/
	public static function baseConvert($base, $value){
		$v = $value;
		$tmp = array();
		foreach($base as $unitName=>$unitVal){
			$x = floor($v/$unitVal);
			if($x>0){
				$tmp[] = $x.' '.$unitName.($x>1 ? 's' : '');
				$v= $v - $x*$unitVal;
			}
		}
		return implode(', ', $tmp);
	}
	
}
?>
