<?php
/**
 * Fonction qui permet en fonction d'une date et d'une langue
 * d'afficher une image précisant la nouveauté d'un produit ou d'un comm press
 *
 * @param date $date la date inclus dans newproduct afin de tester si cette date a moins de n mois (n=4 pour l'instant)
 * @param string $l la langue de l'image a afficher
 */

function afficheNewProduct($date,$l,$SITE_ID){
    $jour_debut=date("d");
    $mois_debut=date("m");
    $annee_debut=date("Y");

    if($SITE_ID=='di'){
    	$date6mois=date("Y-m-d",mktime(0, 0, 0, $mois_debut , $jour_debut, $annee_debut-1));
    }else{
    	$date6mois=date("Y-m-d",mktime(0, 0, 0, $mois_debut-6 , $jour_debut, $annee_debut));
    }
    
    if($date>=$date6mois){
        return '<img src="https://'.make_url_site($l,"IMG").'/images_'.$SITE_ID.'/2ai/newproduct-'.$l.'.gif">';
    }
    else{
        return '';
    }
}
?>
