<?php

/**
* function endsWith($chaine,$motif)
* function startsWith($chaine,$motif)
*
* Renvoie vrai si la chaine $chaine finie ou commence par $motif
**/


function startsWith($chaine,$motif){
	return (mb_strlen(mb_strstr($chaine, $motif, FALSE, PROJECT_CHARSET), PROJECT_CHARSET) == mb_strlen($chaine, PROJECT_CHARSET)) ? 1 : 0;
}

function endsWith($chaine,$motif){
	return startsWith(strrev($chaine),strrev($motif));
}


function getNFirstCharSmart($chaine,$n){

	$matches_all = array();
	preg_match_all("|<[^>]+>(.*)</[^>]+>|U",
                 $chaine,
                 $matches_all,
                 PREG_SET_ORDER);

	$compt = 0;
	$chaine = preg_replace_callback("|<[^>]+>(.*)</[^>]+>|U",create_function('','global $compt;$compt++;return "%%".($compt-1)."%%";'),$chaine);

	$tmp = explode(" ",$chaine);
	$txt = "";
	$size=0;
	foreach($tmp as $mot){
		$matches = array();
		if(preg_match("/%%(\d+)%%/",$mot,$matches)){
			$indice = $matches[1];
			$size_next = mb_strlen($matches_all[$indice][1], PROJECT_CHARSET);
			$mot = $matches_all[$indice][0];
		}
		else{
			$size_next = mb_strlen($mot, PROJECT_CHARSET);
		}

		$size += $size_next + 1;

		if($size <= $n){
			$txt .= " ".$mot;
		}
		else{
			$txt .= "...";
			break;
		}
	}
	return $txt;
}

/* This structure encodes the difference between ISO-8859-1 and Windows-1252,
   as a map from the UTF-8 encoding of some ISO-8859-1 control characters to
   the UTF-8 encoding of the non-control characters that Windows-1252 places
   at the equivalent code points. */
$cp1252_map = array(
    "\xc2\x80" => "\xe2\x82\xac", /* EURO SIGN */
    "\xc2\x82" => "\xe2\x80\x9a", /* SINGLE LOW-9 QUOTATION MARK */
    "\xc2\x83" => "\xc6\x92",     /* LATIN SMALL LETTER F WITH HOOK */
    "\xc2\x84" => "\xe2\x80\x9e", /* DOUBLE LOW-9 QUOTATION MARK */
    "\xc2\x85" => "\xe2\x80\xa6", /* HORIZONTAL ELLIPSIS */
    "\xc2\x86" => "\xe2\x80\xa0", /* DAGGER */
    "\xc2\x87" => "\xe2\x80\xa1", /* DOUBLE DAGGER */
    "\xc2\x88" => "\xcb\x86",     /* MODIFIER LETTER CIRCUMFLEX ACCENT */
    "\xc2\x89" => "\xe2\x80\xb0", /* PER MILLE SIGN */
    "\xc2\x8a" => "\xc5\xa0",     /* LATIN CAPITAL LETTER S WITH CARON */
    "\xc2\x8b" => "\xe2\x80\xb9", /* SINGLE LEFT-POINTING ANGLE QUOTATION */
    "\xc2\x8c" => "\xc5\x92",     /* LATIN CAPITAL LIGATURE OE */
    "\xc2\x8e" => "\xc5\xbd",     /* LATIN CAPITAL LETTER Z WITH CARON */
    "\xc2\x91" => "\xe2\x80\x98", /* LEFT SINGLE QUOTATION MARK */
    "\xc2\x92" => "\xe2\x80\x99", /* RIGHT SINGLE QUOTATION MARK */
    "\xc2\x93" => "\xe2\x80\x9c", /* LEFT DOUBLE QUOTATION MARK */
    "\xc2\x94" => "\xe2\x80\x9d", /* RIGHT DOUBLE QUOTATION MARK */
    "\xc2\x95" => "\xe2\x80\xa2", /* BULLET */
    "\xc2\x96" => "\xe2\x80\x93", /* EN DASH */
    "\xc2\x97" => "\xe2\x80\x94", /* EM DASH */

    "\xc2\x98" => "\xcb\x9c",     /* SMALL TILDE */
    "\xc2\x99" => "\xe2\x84\xa2", /* TRADE MARK SIGN */
    "\xc2\x9a" => "\xc5\xa1",     /* LATIN SMALL LETTER S WITH CARON */
    "\xc2\x9b" => "\xe2\x80\xba", /* SINGLE RIGHT-POINTING ANGLE QUOTATION*/
    "\xc2\x9c" => "\xc5\x93",     /* LATIN SMALL LIGATURE OE */
    "\xc2\x9e" => "\xc5\xbe",     /* LATIN SMALL LETTER Z WITH CARON */
    "\xc2\x9f" => "\xc5\xb8"      /* LATIN CAPITAL LETTER Y WITH DIAERESIS*/
);


function good_utf8_decode($str){
	global $cp1252_map;

	utf8_encode($str);
	$good_utf8_str = str_replace(array_values($cp1252_map),array_keys($cp1252_map),$str);
	$good_utf8_decode = preg_replace("/([\xC2\xC3])([\x80-\xBF])/e",
													"chr(ord('\\1')<<6&0xC0|ord('\\2')&0x3F)",
													 $good_utf8_str);
	return $good_utf8_decode;

}

?>