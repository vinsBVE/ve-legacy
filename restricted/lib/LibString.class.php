<?php

class LibString{
	private static $htmlPurifier = NULL;
	/**
	 * @param string $URL
	 * @param string $nomForm
	 * @param array $paramSup [optional]
	 * @return string
	 */
	public static function urlToPostForm($URL, $nomForm, $paramSup = array()){
		$return='';
		$extract = LibString::extractParams($URL);
		if(count($extract)){
			$return .='
		<form name="'.$nomForm.'" action="'.$extract['debutUrl'].'" method="POST">';
			foreach($extract['param'] as $name => $data){
				$return .='
			<input type="hidden" name="'.$name.'" value="'.$data.'">';
			}
			foreach($paramSup as $name => $data){
				if(!array_key_exists($name, $extract['param'])){
					$return .='
			<input type="hidden" name="'.$name.'" value="'.$data.'">';
				}
			}
			$return .='
		</form>';
		}
		return $return;
	}

	/**
	 * @param string $URL
	 * @param string $key [optional]
	 * @return array
	 */
	public static function extractParams($URL, $key = false){
		$return=array();
		if(list($deb_url, $params) = explode('?',$URL,2)){
			$return['debutUrl'] = $deb_url;
			$param_tab = explode('&',$params);
			foreach($param_tab as $param){
				if(list($name, $data) = explode('=', $param)){
					$return['param'][$name] = $data;
				}
			}
		}
		if($key!==false && isset($return['param'][$key])){
			return $return['param'][$key];
		}
		return $return;
	}

	/**
	 * [MDZ 2009-06-10]
     * removeHTML() removes any HTML <tags> from the string $string
     * @param $string, string to clean
     * @return cleaned string
     */
    public static function removeHTML($string){
    	return strip_tags($string);
    }

	/**
	 * Replace any <br> tags by an empty space
	 * @param string $string
	 * @return string
	 */
	public static function br2Space($string){
		$tempString = preg_replace('/<br[\s]*[\/]?>/', ' ', $string);
		if(!is_null($tempString)){
			$string = $tempString;
		}
		return $string;
	}

	/**
	 * @param mixed $s
	 * @return mixed
	 */
	public static function veHtmlToValidHtml($s){
		$cherche = $remplace = array();
		//les br pas clos
		$cherche[] = "/< *br *>/";
		$remplace[] = "<br/>";
		return preg_replace($cherche, $remplace, $s);
	}

	/**
	 * Formatage de nombre
	 * @param float $f
	 * @param bool $zeroEnabled [optional]
	 * @param int $numberAfterComma [optional]
	 * @return string
	 */
	public static function floatToEuro($f, $zeroEnabled=true, $numberAfterComma=2){
		$return = '';
		if(!$f){
			if($zeroEnabled){
				$return = '0';
			}
		}
		else{
			$return = number_format($f, $numberAfterComma, ',', ' ').'';
		}
		return $return;
	}

	/**
	 * @param float $f
	 * @param bool $forceSigne [optional]
	 * @param bool $zeroEnabled [optional]
	 * @return string
	 */
	public static function floatToPercent($f, $forceSigne=true, $zeroEnabled=true){
		if(!$zeroEnabled && (!$f || $f=='' || ($f<0.01 && $f>-0.01))){
			return '';
		}
		$signe='';
		if($forceSigne && $f>0){
			$signe='+';
		}
		if($f==0){
			return '0%';
		}
		if(-1<$f && $f<1){
			return $signe.number_format($f, 2, ',', ' ').'%';
		}
		return $signe.number_format($f, 0, ',', ' ').'%';
	}

	/**
	 * @param float $o
	 * @return string
	 */
	public static function humanReadableFileSize($o){
		$base = array('To'=>(1024*1024*1024*1024), 'Go'=>(1024*1024*1024), 'Mo'=>(1024*1024),'Ko'=>1024, 'octets'=>1);
		foreach($base as $lib=>$nb){
			if ($o>$nb) return round($o/$nb).$lib;
		}
		return "0 $lib";
	}

	/**
	 * Replaces accents with equivalent char.
	 * @param  String  $str - string to treat.
	 * @param  Boolean $umlaut - if umlauts have to be treated as 2 cahracters (ex: ö => oe).
	 * @param  oolean  $ligature - if ligatures have to be treated as 2 characteres (ex: æ => ae).
	 * @return string without accents
	 */
	public static function removeAccents($str, $umlaut = false, $ligature = false) {
        $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
		return $textCleaningHelper->removeAccents($str);
	}

	/**
	 * Met la première lettre, accentuée ou non, en majuscule.
	 *
	 * @param string $str
	 *
	 * @return string $str
	 */
	public static function fullUcFirst($str)
	{
        $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

	    if(!is_string($str) || mb_strlen($str, PROJECT_CHARSET) === 0){
	        return $str;
	    }

	    $str = $textCleaningHelper->ucFirst($str);
	    // ÿ majuscule n'est pas un caractères ISO. Impossible de le traiter.
		$str[0] = strtr($str[0], 'àáâãäåæçèéêëìíîïðñòóôõöøùúûüý', 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÝ');
		return $str;
	}

	/**
	 * Met la première lettre en majuscule non accentuée.
	 *
	 * @param string $str
	 *
	 * @return string $str
	 */
	public static function simpleUcFirst($str)
	{
        $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

	    if(!is_string($str) || mb_strlen($str, PROJECT_CHARSET) === 0){
	        return $str;
	    }

	    // ÿ majuscule n'est pas un caractères ISO. Impossible de le traiter.
		$str[0] = self::removeAccents($str[0]);
	    $str = $textCleaningHelper->ucFirst($str);

		return $str;
	}

	/**
	 * @param $htmlCode	String the URL to be checked
	 * @return $found boolean return true when the <frame> tag is found
	 */
	public static function detectFrames($htmlCode){
		if(preg_match("/\<frameset/i",$htmlCode)){
			return true;
		}
		return false;
	}

	/**
	 * concat a string to another one putting a separator between the two parts
	 * if concatAt is not empty
	 * @param string $concatAt
	 * @param string $stringToConcat
	 * @param string $separator
	 * @return string
	 */
	public static function concatStrings($concatAt, $stringToConcat, $separator = ','){
		if($stringToConcat){
			if (mb_strlen($concatAt, PROJECT_CHARSET) > 0){
				$concatAt .= $separator;
			}
			$concatAt .= $stringToConcat;
		}
		return $concatAt;
	}
	/*
	 * use: LibString::reallyStripTags($txt, '<a><font>');
	 */
	public static function reallyStripTags($text, $tags){
		$tags = trim($tags);
		$tags = str_replace(array('<', '>'), array('', '|'), $tags);
		$tags = explode('|', $tags);
		foreach($tags as $tag){
			$text = preg_replace('/<\s*\/?\s*'.$tag.'(>|\s[^>]*>)/', '', $text);
		}
		return $text;
	}
	/**
	 * Split the given string (using space, non-breaking space, tabulation)
	 * @param string $string
	 * @return array
	 */
	public static function splitString($string){
		$words = preg_split('/(\s)+/', $string);
		return $words;
	}
	/**
	 * Return civility in good language
	 */
	public static function getCivilityOptions($language){
		$html = '';
		if($language != 'Es'){
			foreach (array(320,256) as $idDico){
				$translation = Translate($idDico,$language);
				$html .= '
								<option value="'.$translation.'">'.$translation.'</option>';
			}
		}
		if($language == 'Es'){
			$html .= '
							<option value="Sr.">Sr.</option>
    						<option value="Sra.">Sra.</option>';
		}
		return $html;
	}

	public static function limitedArrayToString($array, $maxChar, $charSeparator=' | '){
		$fini = false;
		$tmp = array();
		$nb = 0;
		reset($array);
		while(($mot[]=next($array))!==false && !$fini){
			if((mb_strlen($mot, PROJECT_CHARSET)+$nb)>60){
				$fini = true;
			}
			else{
				$nb+=mb_strlen($mot, PROJECT_CHARSET);
				$tmp[]=$mot;
			}
		}
		return implode($charSeparator, $tmp);
	}

	public static function getResume($text, $wordToHighlight="", $details_max_char=500, $cssClass=''){
		$spanStart = '<b>';
		$spanEnd = '</b>';
		if(!empty($cssClass)){
				$spanStart = '<span class=\''.$cssClass.'\'>'; // *** CAUTION : don't put " here, use \' instead
				$spanEnd = '</span>';
		}
		$preview_txt = "";
		$tmp = $text;
		if($wordToHighlight!=""){
			$search_pos = array();
			$tab_motcle = explode(" ", $wordToHighlight);
			for($j=0;$j < count($tab_motcle);$j++){
				$pos = mb_strpos(mb_strtolower($tmp, PROJECT_CHARSET), $tab_motcle[$j], 0, PROJECT_CHARSET);
				if($pos!==false) $search_pos[] = $pos;
			}
			$begin = 0;
			$end = mb_strlen($tmp, PROJECT_CHARSET);
			if(is_array($search_pos) && count($search_pos)>0){
				$begin = min($search_pos);
				$end = max($search_pos);
				if( ($end-$begin) < $details_max_char ){
					// si la distance entre les motsclés est inférieur au nombre de caractere à afficher
					// alors je prends le texte et je complete sur les bords...
					$start = $begin-(($details_max_char-($end-$begin))/2) + 40;
					if($start<0) $start = 0;
					if($start>$begin) $start = $begin;
					$tmp = "(...) " . htmlentities(mb_substr($tmp, $start, $details_max_char, PROJECT_CHARSET), ENT_COMPAT, PROJECT_CHARSET) . " (...)";
				}
				else{
					// si la distance entre les motsclés est supérieur au nombre de caractere max.
					// alors je prends des caracteres autour du premier mot + des caracteres autour du second
					$start1 = $begin-20;
					if($start1<0) $start1=0;
					$start2 = $end-20;
					$tmp = "(...) " . htmlentities(mb_substr($tmp, $start1, ($details_max_char/2), PROJECT_CHARSET)) . " (...) " . htmlentities(mb_substr($tmp, $start2, ($details_max_char/2), PROJECT_CHARSET), ENT_COMPAT, PROJECT_CHARSET) . " (...)";
				}
				// en gras, les mots clés

				for($j=0;$j < count($tab_motcle);$j++){
					$tmp = preg_replace(
					    "%(".htmlentities($tab_motcle[$j], ENT_COMPAT, PROJECT_CHARSET).")%i",
					    $spanStart.'\\1'.$spanEnd,
					    $tmp
					);
				}
				$preview_txt = $tmp;
			}
			else{
				$preview_txt = htmlentities(mb_substr($tmp, 0, $details_max_char, PROJECT_CHARSET), ENT_COMPAT, PROJECT_CHARSET) . "...";
			}
		}
		else{
			$preview_txt = htmlentities(mb_substr($tmp, 0, $details_max_char, PROJECT_CHARSET), ENT_COMPAT, PROJECT_CHARSET) . "...";
		}
		return $preview_txt;
	}

	public static function truncateString($string, $limit, $break=" ", $pad="..."){
	    // return with no change if string is shorter than $limit
	    if(mb_strlen($string, PROJECT_CHARSET) <= $limit){
	    	return $string;
	    }
	    $string = mb_substr($string, 0, $limit, PROJECT_CHARSET);
	    if(false !== ($breakpoint = mb_strrpos($string, $break, 0, PROJECT_CHARSET))) {
	      $string = mb_substr($string, 0, $breakpoint, PROJECT_CHARSET);
	    }
	    return $string . $pad;
	}

    /**
    * Récupérer l'instance de l'HTML Purifier
    *
    * @return TextCleaningHelper
    */
    public static function getHtmlPurifier()
    {
        if(NULL === self::$htmlPurifier) {
            try {
                $IOCContainer = IOCManager::getContainerInstance();
                self::$htmlPurifier = $IOCContainer->getComponent ('TextCleaningHelper');
            } catch(Exception $e) {
                require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
                $to         = 'dev-error-prod@virtual-expo.com';
                $subject    = "[".Application::getSiteId()."]Erreur d'initialisation de l'HTML Purifier";
                $html       = null;
                $text       = "Impossible d'initialiser l'IOC ou les différents composants essentiels dans " .
                "restricted/lib/LibString.class.php (HTMLPurifier TextCleaningHelper) :\n
                	Exception reçue : ".$e->getMessage()."\n
                	StackTrace : ".$e->getTraceAsString();
                $moreheader = NULL;
                $format     = 'TXT';
                mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
            }
        }
        return self::$htmlPurifier;

    }

    /**
     * Nettoyer le text
     */
    public static function cleanHtml($text, $conf)
    {
        return self::getHtmlPurifier()->cleanHtml($text, $conf);
    }


    /**
     * Nettoie le texte, des Hexa indésirables.
     */
    public static function cleanHex($text)
    {
        return self::getHtmlPurifier()->cleanHex($text);
    }

}

?>
