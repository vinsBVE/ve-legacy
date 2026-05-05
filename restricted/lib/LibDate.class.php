<?php
include_once("/home/dirind/www/".Application::getSiteName()."/restricted/lib/LibMath.class.php");

class LibDate {

	const ONE_DAY_IN_SECONDS = 86400;

    static function getTranslatedMonth( $monthNum, $langage ){
    	$monthNum= (int)$monthNum;
		return Translate(793+$monthNum, $langage);
	}

	static function getTranslatedDay( $sqlDate, $language){

	}

	static function simpleTranslatedDate( $sqlDate, $langage ){
		if( strtotime( $sqlDate ) == 0 ) return '-';
		$strReturn= mb_substr( $sqlDate, 8, 2, PROJECT_CHARSET);
		$strReturn.= ' ';
		$strReturn.= self::getTranslatedMonth(mb_substr($sqlDate, 5, 2, PROJECT_CHARSET), $langage );
		$strReturn.= ' ';
		$strReturn.= mb_substr($sqlDate, 0, 4, PROJECT_CHARSET);
		return $strReturn;
	}

	static function getNiceIntervalDate( $dateDebut, $dateFin, $langage ){
		$returnString= '';
		if (mb_substr($dateDebut, 5, 2, PROJECT_CHARSET) == mb_substr($dateFin, 5, 2, PROJECT_CHARSET)) {
			// Debut et fin dans le meme mois
			$jourDebut= mb_substr($dateDebut, 8, 2, PROJECT_CHARSET);
			$jourFin= mb_substr($dateFin, 8, 2, PROJECT_CHARSET);

			$returnString.= $jourDebut;
			if( $jourFin != $jourDebut ) $returnString.= '-'.$jourFin;

			$returnString.= ' ';
			$returnString.= self::getTranslatedMonth(mb_substr($dateDebut, 5, 2, PROJECT_CHARSET), $langage) . ' ' . mb_substr($dateDebut, 0, 4, PROJECT_CHARSET);
		}
		else{
			$returnString.= mb_substr($dateDebut, 8, 2, PROJECT_CHARSET) . ' ' . self::getTranslatedMonth(mb_substr($dateDebut, 5, 2, PROJECT_CHARSET), $langage);
			$returnString.= ' - ' . mb_substr($dateFin, 8, 2, PROJECT_CHARSET) . ' ' . self::getTranslatedMonth(mb_substr($dateFin, 5, 2, PROJECT_CHARSET), $langage) . ' ' . mb_substr($dateDebut, 0, 4, PROJECT_CHARSET);
		}
		return $returnString;
	}

	static function getApproximatedDate( $date, $lg ){
		$tmp= explode( '-', $date );
		$year= $tmp[0];
		$month= $tmp[1];

		$string= '';
		if( $niceMonth= self::getTranslatedMonth( $month, $lg ) ) $string.= $niceMonth.' ';

		$string.= $year;
		return $string;


	}
	/**
	 * Function returning the absolute number of days between two dates
	 * without caring about hour / minutes / seconds (check dates at midnight)
	 * @param String $date1
	 * @param String $date2
	 *
	 * @return Int The number of days
	 */
	static function getDiffBetweenDates($date1, $date2=false){
		if(!$date2){
			$date2 = date('Y-m-d');
		}

		//Premiere conversion en timestamp
		$timeStamp1 = strtotime($date1);
		$timeStamp2 = strtotime($date2);

		//Puis conversion en date pour ne comptabiliser les heures (basé sur minuit)
		$date1 = date('Y-m-d', $timeStamp1);
		$date2 = date('Y-m-d', $timeStamp2);

		//Enfin reconversion en timestamp
		$timeStamp1 = strtotime($date1);
		$timeStamp2 = strtotime($date2);

		return abs(round(($timeStamp2 - $timeStamp1) / self::ONE_DAY_IN_SECONDS));
	}


	/**
	 * Function returning the absolute number of $unit between two dates
	 *
	 * IMPORTANT: 31 days month are used to express the length,
	 * fill free to add the code to learn the function how to tell there's
	 * 1 month between the 14th of june and the 14th of july instead of 30 days
	 *
	 * @param String $date1
	 * @param String $date2
	 *
	 * @return Int The number of days
	 */
	static function dateDiff($date1, $date2=false, $unit='jour'){

		//valeur par defaut
		if(!$date2)	$date2 = date('Y-m-d H:i:s');

		//Premiere conversion en timestamp
		$timeStamp1 = strtotime($date1);
		$timeStamp2 = strtotime($date2);

		$unitTab = 	array(
						'an'=>60*60*24*31*365,
						'mois'=>60*60*24*31,
						'jour'=>60*60*24,
						'heure'=>60*60,
						'minute'=>60,
						'seconde'=>1
					);
		$nb = LibMath::baseConvert($unitTab, ($timeStamp2 - $timeStamp1));
		return $nb;
	}




	/**
	 * Function wich add one month to the given date parameters
	 */
	 static function getDatePlusOneMonth($year, $month, $day='01'){
		$givenDate = $year.'-'.$month.'-'.$day;
		$nextDateTime = strtotime($givenDate.' +1 Month');
		$nextDate = date('Y-m-d', $nextDateTime);
	 	return $nextDate;
	 }
	 /**
	  * Add a zero to have a valid month in date
	  * example : trasnform 1 to 01
	  * @return string a month on 2 digits
	  */
	 static function addZero($data){
	 	return sprintf('%02d', $data);
	 }

	 /**
	 * Function returning the month name corresponding to the int parameter, translated in $l
	 * USING the site translator (for future langages ?)
	 * @param Int $m month number
	 * @param String $l language ID
	 *
	 * @return String the month name
     */
	static function intToMonth($m, $l='En'){
		$m = intval($m);
		if(1<=$m && $m<=12)	return Translate($m+793, $l);
		throw new Exception('Bad month value: "'.$m.'"');
	}

	/**
	 * Function which will return the timestamp when the desired date and no of days to be
	 * added are passed
	 * @param unixtimestamp $givenDate unixtimestamp of the date to be added
	 * @param Int           $x         the no of days to be added
	 *
	 * @return unixtimestamp the added time
     */
	static function getDatePlusXDays($givenDate, $x){
 		return (strtotime(date("Y-m-d",$givenDate).' +'.$x.' days'));
	}
	/**
	 * To have Local time with GMT zone
	 * @param string $timeZone TimeZone in php format
	 * @param string $format return string format
	 * {@example getLocalTime('')
	 *
	 */
	static function getLocalTime($timeZone,$format="G\hi"){
		if(!is_null($timeZone)){
			$dateTime =new DateTime();
			if( $dateTime->setTimezone(new DateTimeZone($timeZone)) === false ){
				return false;
			}
			else{
				return $dateTime->format($format);
			}
		}
		else{
			return false;
		}
	}


	/**
	 * Returns a short time (day of week, day of month and month) in a specific
	 * language with complient format.
	 *
	 * @param int|string $date The timestamp or date string to format
	 * @param string $lang The language for the format
	 * @return string
	 */
	public static function niceFormat($date, $lang = null) {
        $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

		if(is_null($lang)) {
			$lang = Application::getLanguage();
		}

		if(is_string($date)) {
			$date = strtotime($date);
		}

		$parsed = getdate($date);
		if($parsed['wday'] > 0){
			$parsed['wday'] = $parsed['wday'] - 7;
		}
		else {
			$parsed['wday'] = 0;
		}

		$wday = Translate(1849 + $parsed['wday'], $lang);
		$mday = (int)$parsed['mday'];
		$mon = self::intToMonth($parsed['mon'], $lang);

		if($lang == 'En') {
			$date = $textCleaningHelper->ucFirst($mon) . ', ' . $textCleaningHelper->ucFirst($wday) . ' ' . $mday;
			if($mday == 1) $date .= '<sup>st</sup>';
			elseif($mday == 2) $date .= '<sup>nd</sup>';
			elseif($mday == 3) $date .= '<sup>rd</sup>';
			else $date .= '<sup>th</sup>';
		}
		else if ($lang == 'De') {
			$date = $textCleaningHelper->ucFirst($wday) . ', den ' . $mday . '. ' . $textCleaningHelper->ucFirst($mon);
		}
		else {
			$date = $textCleaningHelper->ucFirst($wday) . ' ' . $mday;
			if(($lang == 'Fr') && ($mday == 1)) $date .= '<sup>er</sup>';
			$date .= ' ' . $textCleaningHelper->ucFirst($mon);
		}
		return $date;
	}
};
?>
