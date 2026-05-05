<?php
include("sync.inc.php");

if (!$destination || !$listfile) {
	header("Location: sync.php");
	die();
}

function mode2rwxrwxrwx($mode){
	$mode -= pow(2,15);
	$droit_u = (int)($mode / 64);
	$reste = $mode % 64;
	$droit_g = (int)($reste/8);
	$droit_o = $reste % 8;
	return $droit_u.$droit_g.$droit_o;
}

function depose_files($SV,$listfile){

	$conn_id = ftp_connect($SV['FTP_HOST']);

	$login_result = ftp_login($conn_id, $SV['FTP_USER'], $SV['FTP_PASS']);

	if ((!$conn_id) || (!$login_result)) {
		$FTP_STATUS["ERROR"]["CONNECT"] = $listfile;
	}
	$sortie = false;

	$old_dir = "";
	foreach ($listfile as $file){
		//on fabrique le bon chemin
		$dest = str_replace(PREPROD_PATH,$SV['WWW_HOME'], $file);
		$dest = str_replace($SV["FTP_BASE_ABS"],$SV["FTP_BASE"],$dest);

		$pos = mb_strrpos($dest, "/", 0, PROJECT_CHARSET);

		$cur_dir = mb_substr($dest, 0, $pos, PROJECT_CHARSET);

		$dest_file = $dest;
		if ($pos > 0 && ($pos != (mb_strlen($dest, PROJECT_CHARSET)+1) ) ) $dest_file = mb_substr($dest, $pos + 1, NULL, PROJECT_CHARSET);

		if ($old_dir != $cur_dir){
			$tab_dir = explode("/",$cur_dir);
			$base = "";
			foreach ($tab_dir as $dir){
				if (mb_strlen(trim($dir), PROJECT_CHARSET) == 0 || $dir == ".") continue;
				$base .= "/".$dir;

				if (!@ftp_chdir($conn_id, $base)) {
					if (!@ftp_mkdir($conn_id,$base)){
						$FTP_STATUS["ERROR"]["MKDIR_PATH"][] = $file;
						continue;
					}
					ftp_chdir($conn_id, $base);
				}
			}
			$old_dir = $cur_dir;
		}

		if (is_file($file)){
			$fp = fopen($file, 'r');

			$mode = FTP_BINARY;
		/*	if ($prop_ftp['MODE']!= FTP_ASCII){
				$mode = FTP_BINARY;
			}
			*/

			//echo $dest_file;
			if (ftp_fput($conn_id, $dest_file, $fp, $mode)) {
				$FTP_STATUS["SUCCES"]["TRANSFERT"][] = $file;
				$fstat = stat($file);
				ftp_site($conn_id, "CHMOD 0".mode2rwxrwxrwx($fstat["mode"])." ".$dest_file);
			}else {
				$FTP_STATUS["ERROR"]["TRANSFERT"][] = $file;
			}

			fclose($fp);
		}else if (is_dir($file)){
			if (@ftp_mkdir($dest_file)){
				$FTP_STATUS["SUCCES"]["MKDIR"][] = $file;
				$fstat = stat($file);
				ftp_site($conn_id, "CHMOD 0".mode2rwxrwxrwx($fstat["mode"])." ".$dest_file);
			}else {
				$FTP_STATUS["ERROR"]["MKDIR"][] = $file;
			}

		}
	}



	ftp_close($conn_id);

	return $FTP_STATUS;
}




$destinations = explode(";",$destination);

$sortie = array();
foreach ($destinations as $dest){
	if (mb_strlen(trim($dest), PROJECT_CHARSET) == 0) continue;
	$SV = $SERVEURS[$dest];
	$sortie[$dest] = depose_files($SV,$listfile);

}


echo "<table>";
foreach ($sortie as $label => $status){

	echo "<tr bgcolor='#eeeeee'><td><b>$label</b></td></tr>";
	foreach ($status as $k => $error){
		echo "<tr bgcolor='#eeff99'><td>$k</td></tr>";
		foreach ($error as $code => $tfile){
			echo "<tr bgcolor=''><td>$code</td></tr>";
			foreach ($tfile as $file){
				echo "<tr bgcolor=''><td>$file</td></tr>";
			}
		}
	}

}
echo "</table>";

?>