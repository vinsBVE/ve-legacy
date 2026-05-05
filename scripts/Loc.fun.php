<?php
if (!function_exists('LocAuto')) {
	function LocAuto($target=""){
		//error_reporting(0);
		if( file_exists("/home/dirind/www/logs/locauto.lock") ){
			return -1;
		}
		if( !$target ){
			$target = Application::getVisitorIp();
		}
		if( !$target ) {
			return -1;
		}
		$fp = fsockopen("netgeo.caida.org", 80, $errno, $errstr, 10);
		if(!$fp) {
			umask(0000);
			$fp = fopen("/home/dirind/www/logs/locauto.lock","w");
			fwrite($fp, "1");
			fclose($fp);

            require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
            $to         = _SUPPORT_ . make_fin_url();
            $subject    = 'Erreur loc auto di';
            $html       = null;
            $text       = "$errstr ($errno)\n\nGET /perl/netgeo.cgi?target=".$target." HTTP/1.0\n\nPour tester : http://netgeo.caida.org/perl/netgeo.cgi?target=".$target."\n\nPenser a supprimer le fichier /tmp/locauto.lock pour debloquer\n(https://".make_url_site()."/private/admin.php)\n--\nMail généré par Loc.fun.php - ".date("d/m/Y h:i:s")."\n";
            $moreheader = 'Loc.fun.php@' . make_fin_url();
            $format     = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
			return -1;
		}
		else {
			fputs($fp,"GET /perl/netgeo.cgi?target=".$target." HTTP/1.0\n\n");
			socket_set_timeout($fp, 2);
			$cgi_country = "";
			$cgi_state = "";
			while($line = fgets($fp,1024)) {
				list($key,$value) = explode(":",$line);
				$value = trim(str_replace("<br>","",$value));
				if (mb_strpos($key, "COUNTRY", 0, PROJECT_CHARSET) === 0) {
					$cgi_country = $value;
				}
				if (mb_strpos($key, "STATE", 0, PROJECT_CHARSET) === 0) {
					$cgi_state = $value;
				}
			}
			fclose ($fp);
			if($cgi_country || ($cgi_country && $cgi_state) ){
				$query = "select ID from common.Country where 1 ";
				if( $cgi_country == "US" ) {
					$query .= " and ( C_Fr like '%".$cgi_state."%' ";
					$query .= " or C_En like '%".$cgi_state."%' ";
					$query .= " or C_It like '%".$cgi_state."%' ";
					$query .= " or C_De like '%".$cgi_state."%' ";
					$query .= " or C_Es like '%".$cgi_state."%' ) ";
				}
				else {
					$query .= " and ( CodePays='".$cgi_country."' ) ";
				}
				$sql = mysql_load_balanced_query($query,"sql");
				if($sql && mysql_num_rows($sql)>0 ) {
					$res = mysql_fetch_array($sql,MYSQL_ASSOC);
					$id_country = $res["ID"];
				}
				else{
					$id_country = 0;
				}
			}
			if($id_country!=0) {
				return $id_country;
			}
			else{
				return -1;
			}
		}
		return -1;
	}
}
?>
