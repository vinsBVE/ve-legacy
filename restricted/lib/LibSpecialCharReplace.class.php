<?php 
class LibSpecialCharReplace{
	
	var $searchNeedle;
	var $htmlEntity ;
	var $arrMap;
	
 	public function __construct() {
 		$this->arrMap = array(
 		//Punctuation
 			"" => "&ndash;",
 			"" => "&mdash;",
 			"¡" => "&iexcl;",
 			"¿" => "&iquest;",
 			"" => "&ldquo;",
 			"" => "&rdquo;",
 			"" => "&lsquo;",
 			"" => "&rsquo;",
 			"«" => "&laquo;",
 			"»" => "&raquo;",
 		//symbols
 			"¢" => "&cent;",
 			"©" => "&copy;",
 			"÷" => "&divide;",
 			"µ" => "&micro;",
 			"·" => "&middot;",
 			"¶" => "&para;",
 			"±" => "&plusmn;",
 			"" => "&euro;",
 			"£" => "&pound;",
 			"®" => "&reg;",
 			"§" => "&sect;",
 			"" => "&trade;",
 			"¥" => "&yen;",
 		//Diacritics
 			"á" => "&aacute;",
 			"Á" => "&Aacute;",
 			"à" => "&agrave;",
 			"À" => "&Agrave;",
 			"â" => "&acirc;",
 			"Â" => "&Acirc;",
 			"å" => "&aring;",
 			"Å" => "&Aring;",
 			"ã" => "&atilde;",
 			"Ã" => "&Atilde;",
 			"ä" => "&auml;",
 			"Ä" => "&Auml;",
 			"æ" => "&aelig;",
 			"Æ" => "&AElig;",
 			"ç" => "&ccedil;",
 			"Ç" => "&Ccedil;",
 			"é" => "&eacute;",
 			"É" => "&Eacute;",
 			"è" => "&egrave;",
 			"È" => "&Egrave;",
 			"ê" => "&ecirc;",
 			"Ê" => "&Ecirc;",
 			"ë" => "&euml;",
 			"Ë" => "&Euml;",
 			"í" => "&iacute;",
 			"Í" => "&Iacute;",
 			"ì" => "&igrave;",
 			"Ì" => "&Igrave;",
 			"î" => "&icirc;",
 			"Î" => "&Icirc;",
 			"ï" => "&iuml;",
 			"Ï" => "&Iuml;",
 			"ñ" => "&ntilde;",
 			"Ñ" => "&Ntilde;",
 			"ó" => "&oacute;",
 			"Ó" => "&Oacute;",
 			"ò" => "&ograve;",
 			"Ò" => "&Ograve;",
 			"ô" => "&ocirc;",
 			"Ô" => "&Ocirc;",
 			"ø" => "&oslash;",
 			"Ø" => "&Oslash;",
 			"õ" => "&otilde;",
 			"Õ" => "&Otilde;",
 			"ö" => "&ouml;",
 			"Ö" => "&Ouml;",
 			"ß" => "&szlig;",
 			"ú" => "&uacute;",
 			"Ú" => "&Uacute;",
 			"ù" => "&ugrave;",
 			"Ù" => "&Ugrave;",
 			"û" => "&ucirc;",
 			"Û" => "&Ucirc;",
 			"ü" => "&uuml;",
 			"Ü" => "&Uuml;",
 			"ÿ" => "&yuml;"
 		);
 		$this->searchNeedle = array();
 		$this->htmlEntity = array();
 		
 		foreach($this->arrMap as $k=>$v){
 			$this->searchNeedle[] = $k;
 			$this->htmlEntity[] = $v;
 		}
 	}
 	
	public function specialCharReplace($subject){
		return str_replace($this->searchNeedle, $this->htmlEntity, $subject);
	}
	

}
?>
