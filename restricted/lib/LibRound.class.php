<?php

class LibRound {
	
	const MILLION = 1000000;
	
	/**
	 * rounds the a number on first two digits
	 * @param int $number
	 * @param int $digit<br />
	 * the first $digit digits to be rounded
	 * @param bool $round_down<br />
	 * true to round down the number,
	 * round up otherwise
	 * @return int
	 * returns the rounded number
	 */
	public static function roundOnFirstDigits($number, $digit = 2, $round_down = false){
		if($number > 0){
			if($number < self::getModNumber($digit)){
				return $number;
			}
			$numberRoundlength = mb_strlen($number, PROJECT_CHARSET) - $digit;			
			if($round_down){
				return ($number - ($number % self::getModNumber($numberRoundlength)));		
			}			
			return round($number,  -$numberRoundlength);
		}
		return 0;
	}
	
	/**
	 * formats a number to millions
	 * @param int $number
	 * @param int $precision
	 * @param bool $round_down<br />
	 * true to round down the number,
	 * round up otherwise
	 * @return float
	 * returns the float value in millions
	 */
	public static function formatToMillions($number, $precision = 1, $round_down = false){
		$inMillions = $number/self::MILLION;
		
		if($precision > 2){
			$precision = 2;
		}
		
		if($round_down){
			if($precision){
				$numberRoundlength = 6 - $precision;
				return round(($number - ($number % self::getModNumber($numberRoundlength))) / self::MILLION, $precision);
			}
			else{
				return floor($inMillions);
			}
		}
		return round($inMillions, $precision);	
	}
	
	/**
	 * Determines which function (roundOnFirstDigits or formatToMillions) to use according to the $number
	 * @param int $number
	 * @param int $precision
	 * @param int $digit
	 * @param bool $round_down
	 * true to round down the number,
	 * round up otherwise
	 * @return int(roundOnFirstDigits) or float+string(formatToMillions)
	 * returns either rounding int or formatted million float	 * 
	 */
	public static function formatRoundNumbers($number, $precision = 1, $digit = 2, $round_down = false){
		if($number < self::MILLION){
			return self::roundOnFirstDigits($number, $digit, $round_down);
		}
		else{
			return self::formatToMillions($number, $precision, $round_down).Translate(2146);
		}
	}
	
	
	/**
	 * gets the mod values for the calling function
	 * @param int $number
	 * @return int
	 */
	private function getModNumber($number){
		if(!$number){
			return 1;
		}
		return (10 * self::getModNumber(--$number));
	}
}

?>