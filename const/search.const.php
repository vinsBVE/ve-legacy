<?php
/**
 * Valeur des coefficients de provenance
 * @see AbstractElementListSearchProduct.class.php
 * @var array
 */
$productSearchSourcesCoefficients = array(
	'KWRefExact' 	=> 48, //on ne veut pas que la somme des autres coefs puisse dépasser un KWRefExact
	'KWRef' 		=> 14,
	'Prod-KW' 		=> 12,
	'SocExact' 		=> 32,
	'Soc' 			=> 4,
	'GroupeSoc' 	=> 3,
	'MarqueProd' 	=> 2,
	'SynKWRef' 		=> 7,
	'SynProd-SynKW' => 6,
	'SynSoc' 		=> 2,
	'SynGroupeSoc' 	=> 1,
	'SynMarqueProd' => 1
);

/**
 * Valeur des coefficients bonus
 * @see AbstractElementListSearchProduct.class.php
 * @var array
 */
$productSearchBonusCoefficients = array(
	'IDPTexte' 	 => 0.5,
	'IDPLien' 	 => 0.5,
	'Video' 	 => 1,
	'NewProduct' => 1,
	'PDF'		 => 1
);

/**
 * @see ElementSearchProduct.class.php
 * @var array
 */
$searchTypeCoefficients = array(
	'exact' 	=> 2,	//exact word
	'startWith' => 1,	//start with word
	'contains' 	=> 0.8	//contains word
);
?>
