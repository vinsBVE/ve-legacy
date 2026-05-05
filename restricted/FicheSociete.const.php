<?php
//Longueur maximales pour les chaines de caractère
define('IDP_MIN_LENGTH', 50);
define('IDP_MAX_LENGTH', 1700);

define('DESC_UNIV_MIN_LENGTH', 50);
define('DESC_UNIV_MAX_LENGTH', 1000);

define('PRESS_MIN_LENGTH', 300);
define('PRESS_MAX_LENGTH', 2500);
define('PRESS_TITLE_MAX_LENGTH', 120);

//dimension de popup
define('DIM_POPUP_MARQUE_WIDTH', 450);
define('DIM_POPUP_MARQUE_HEIGHT', 180);

define('DIM_POPUP_ALERTE_WIDTH', 600);
define('DIM_POPUP_ALERTE_HEIGHT', 150);

define('DIM_POPUP_IMAGES_WIDTH', 500);
define('DIM_POPUP_IMAGES_HEIGHT', 200);

//dimensions de champs textes
define('MARQUE_SIZE_DROIT_ON', 39);
define('MARQUE_SIZE_DROIT_STAG', 39);
define('MARQUE_SIZE_DROIT_CLIENT', 39);

define('LONGUEUR_SIZE_DROIT_ON', 20);
define('LONGUEUR_SIZE_DROIT_STAG', 20);
define('LONGUEUR_SIZE_DROIT_CLIENT', 20);


//petite fonctions utiles
function remplaceIdpLength($string){
	return str_replace("§§nbMin§§", IDP_MIN_LENGTH, str_replace("§§nbMax§§", IDP_MAX_LENGTH, $string));
}
function remplacePressLength($string){
	return str_replace("§§nbMin§§", PRESS_MIN_LENGTH, str_replace("§§nbMax§§", PRESS_MAX_LENGTH, $string));
}
function remplaceDescUnivLength($string){
    return str_replace("§§nbMin§§", DESC_UNIV_MIN_LENGTH, str_replace("§§nbMax§§", DESC_UNIV_MAX_LENGTH, $string));
}
?>
