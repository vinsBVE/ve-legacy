<?

/** 
* @theme: detection de derive: liaison cat - soucat pas ok , fichier ajax => clean
* 
*/
if( $linkid && is_numeric($linkid) ) {
	$sql = "Delete From LienCatSousCat Where LinkID='".$linkid."' ";
	$r = mysql_load_balanced_query($sql);
	
	if(!$r && mysql_error() ) {
		echo 0;
        require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
        $to         = _SUPPORT_MAIL_;
        $subject    = 'Suppression LienCatSousCat depuis dérive retourne une erreur';
        $html       = null;
        $text       = date('Ymd h:i:s') . " <br />\n" . $sql . " <br />\n" . mysql_error();
        $moreheader = null;
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html , $text, $moreheader, $format);
	}elseif( $r ) {
		echo 1;
	}else echo 0;
}else echo 0;
?>
