<?

/*
USE:
init_chrono();
temps_scratch("1");
temps_scratch("2");
...
temps_scratch("X");
end_chrono();
*/

if( !function_exists('init_chrono') ){

	function getmicrotime(){ 
		list($usec, $sec) = explode(" ",microtime()); 
		return ((float)$usec + (float)$sec); 
	} 

	function temps_scratch($n){
		global $old,$flog,$PHP_SELF;
		$now = getmicrotime();
		if($n!="DUREE") 
			fwrite($flog,(($n!="DEBUT" && $n!=" FIN ")?("\t"):(""))."$PHP_SELF($n) = $now et diff=".($now-$old)."\n");
		else 
			fwrite($flog," ////// $PHP_SELF($n) = ".($now-$old)." \\\\\\ \n");
		$old = $now;
	}

	function init_chrono(){
		global $old,$flog,$SITE_NAME;
		$flog = fopen("/home/dirind/www/".$SITE_NAME."/chrono.log.txt","a+");
		$old = getmicrotime();
		temps_scratch("DEBUT");
	}	

	function end_chrono(){
		global $flog;
		temps_scratch(" FIN ");
		temps_scratch("DUREE");
		fclose($flog);

	}
}


?>