<?php

if (!$include || !$destination) header("Location: sync.php");
define(CMD_RSYNC,"rsync -acn --safe-links -e ssh %s %s root@%s:%s");
define(CMD_TOC,"http://%s.directindustry.com/get_tocsync.php?ignore_link=1&rootdir=%s&exclude=%s");
include ("sync.inc.php");



function list_file($dir){
	$t_file = glob($dir."/*");

	$res = array();
	foreach ($t_file as $f){
		if (is_file($f)){
			$res[] = $f;
		}
		else{
			$res = array_merge($res,list_file($f));
		}
	}
	return $res;
}

function getDiffToc($inc,$destination){
	global $_SERVER,$SERVEURS,$txt_exclude,$tab_exclude;

	if (!$tab_exclude) $tab_exclude = array();
	$exc = urlencode(join(";",$tab_exclude));

	$atraiter = array();

	$src = $inc;
	$dest = $inc;
	if (mb_strrpos($inc, "/", 0, PROJECT_CHARSET) != (mb_strlen($inc, PROJECT_CHARSET)-1) ) $inc.="/";
	if (mb_strpos($inc, "/", 0, PROJECT_CHARSET) > 0 || mb_strpos($inc, "/", 0, PROJECT_CHARSET) === false){
		$src = PREPROD_PATH.$inc;
		$dest = $SERVEURS[$destination]["WWW_HOME"].$inc;
	}

	$src = urlencode($src);
	$dest = urlencode($dest);

	$url_preprod = sprintf(CMD_TOC,'preprod',$src,$exc);
	$url_dest = sprintf(CMD_TOC,$destination,$dest,$exc);

	//	die($url_dest."<br>".$url_preprod);

	$src = urldecode($src);
	$dest = urldecode($dest);





	$f_destination = file($url_dest);

	$ref_destination  = array();
	foreach ($f_destination  as $l){
		list($file,$uid,$gid,$mode,$size,$mtime,$md5) = explode(";",$l);
		$file =  str_replace("/./","/",$file);
		$ref_destination[$file]["uid"] = $uid;
		$ref_destination[$file]["gid"] = $gid;
		$ref_destination[$file]["mode"] = $mode;
		$ref_destination[$file]["size"] = $size;
		$ref_destination[$file]["mtime"] = $mtime;
		$ref_destination[$file]["md5"] = $md5;
	}

	$ref_preprod = file($url_preprod);

	foreach ($ref_preprod as $ref){
		if (mb_strlen($ref, PROJECT_CHARSET) < 3 ) continue;
		list($file,$uid,$gid,$mode,$size,$mtime,$md5) = explode(";",$ref);
		$file =  str_replace("/./","/",$file);
		if ($ref_destination[$file]["md5"] != $md5){
			$f = str_replace("//","/",$src.$file);
			$f=  str_replace("/./","/",$f);
		//	echo "$file =>".$ref_destination[$file]["md5"]." != ".$md5."<br>";
			$atraiter[] = array("file" => $f, "preprod" => $mtime, "dest" => $ref_destination[$file]["mtime"]) ;
		}
	}
	return $atraiter;
}

function getDiffRsync($inc,$destination){
	global $SERVEURS,$txt_exclude;
	$atraiter = array();
	$src = $inc;
	$dest = $inc;
	if (mb_strrpos($inc, "/", 0, PROJECT_CHARSET) != (mb_strlen($inc, PROJECT_CHARSET)-1) ) $inc.="/";
	if (mb_strpos($inc, "/", 0, PROJECT_CHARSET) > 0 || mb_strpos($inc, "/", 0, PROJECT_CHARSET) === false){
		$src = PREPROD_PATH.$inc;
		$dest = $SERVEURS[$destination]["WWW_HOME"].$inc;
	}
	$cmd = sprintf(CMD_RSYNC, $txt_exclude,$src, $SERVEURS[$destination]["FTP_HOST"],$dest);

	echo "<b>".$cmd."</b>
	<br>";
	$result = array();
	exec($cmd,$result);

	if (mb_strrpos($src, "/", 0, PROJECT_CHARSET) < (mb_strlen($src, PROJECT_CHARSET) -1)) $src .= "/";

	foreach ($result as $l => $line){
		if (mb_strlen($line, PROJECT_CHARSET) == 0) break;
		$regs =array();
		if ($l==0 || preg_match("/.*ignoring unsafe symlink.*/",$line,$regs) ) continue;

		if (preg_match("/^created directory(.*)$/",$line,$regs)){
			$fc = trim(str_replace($dest,$src,$regs[1]));
			foreach (list_file($fc) as $fc){
				$fc = str_replace("//","/",$fc);
				$atraiter[] = $fc;
			}


		}else{
			if (mb_strpos($line, "/", 0, PROJECT_CHARSET) > 0 || mb_strpos($line, "/", 0, PROJECT_CHARSET) === false){
				$line = $src.$line;
			}
			$atraiter[] = $line;
		}
	}
	return $atraiter;
}





$tab_include = explode("\n",urldecode($include));
$tab_exclude = explode("\n",urldecode($exclude));



for($i = 0; $i<count($tab_exclude); $i++){
	$tab_exclude[$i] = trim(urldecode($tab_exclude[$i]));
}

for($i = 0; $i<count($tab_include); $i++){
	$tab_include[$i] = trim(urldecode($tab_include[$i]));
}





$txt_exclude= "";
foreach ($tab_exclude as $i => $e){
	$e = trim($e);
	if (!$e) continue;
	$txt_exclude .= " --exclude \"".$e."\" ";
}

$file_list = "";
$atraiter = array();
foreach ($tab_include as $inc){
	$inc = trim($inc);

	if (mb_strlen($inc, PROJECT_CHARSET) == 0) continue;

	if ($SERVEURS[$destination]["MODE"] == "TOC"){
		$atraiter = array_merge($atraiter,getDiffToc($inc,$destination));
	}else{
		$atraiter = array_merge($atraiter,getDiffRsync($inc,$destination));
	}
}



$filelist = $atraiter;
include("syncfile.php");
?>

<?
/*
<html>
<body>
<form name="redirect" action="syncfile.php" method="post">
<input type="hidden" name="destination" value="<?=$destination?>">
<?

foreach ($atraiter as $file){
	echo "<input type='hidden' name='filelist[]' value='$file'>";
}
?>
<script language="javascript">
document.redirect.submit();
</script>
</form>
</body>
</html>

*/
?>