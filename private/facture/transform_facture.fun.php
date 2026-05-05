<?php

/**
 * Fichier regroupant les fontions necessaires à l'execution du script
 * transform_facture.php
 */

/**
 * Retourne le prochain numéro de facture disponible en bases ou -1 en cas d'echec
 * @return integer
 */
function getNumFacture(){
	$res = mysql_load_balanced_query("SELECT max(NdeFacture) as max_num FROM Facture");
	if($res && mysql_num_rows($res)>0){
		$data=mysql_fetch_assoc($res);
		return $data["max_num"]+1;
	}
	return -1;
}


/**
 * @deprecated
 */
function getNextOpenDay ($iDate, $iDays) {
     $aBankHolidays = array ('1_1', '1_5', '8_5', '14_7', '15_8', '1_11', '11_11', '25_12');
     $iPaques = getPaques ((int)date('Y', $iDate));
     //lundi de paques
     $aBankHolidays[] = date ('j_n',$iPaques + (86400*1));
     //jeudi de l'ascension
     $aBankHolidays[] = date ('j_n', $iPaques + (86400*39));
     //lundi de pentecote
     //$aBankHolidays[] = date ('j_n', $iPaques + (86400*50));
     $iEnd = $iDays * 86400;
     $i = 0;
     while ($i < $iEnd) {
          $i += 86400;
          if (in_array (date ('w', $iDate+$i),array (0,6) ) || in_array (date ('j_n', $iDate+$i), $aBankHolidays)) {
               $iEnd += 86400;
               $iDays ++;
          }
     }
     return $iDays;
}

/**
 * @deprecated
 */
function getPaques ($iYear = null) {
     if (is_null ($iYear)) {
          $iYear = (int)date ('Y');
     }
     $iN = $iYear - 1900;
     $iA = $iN%19;
     $iB = floor (((7*$iA)+1)/19);
     $iC = ((11*$iA)-$iB+4)%29;
     $iD = floor ($iN/4);
     $iE = ($iN-$iC+$iD+31)%7;
     $iResult = 25-$iC-$iE;
     if ($iResult > 0) {
          $iPaques = strtotime ($iYear.'/04/'.$iResult);
     } else {
          $iPaques = strtotime ($iYear.'/03/'.(31+$iResult));
     }
     return $iPaques;
}


?>
