<?php
/**
* @theme Fiche Societe
* @theme Chargement d'une nouvelle video
* @param : $type_video : type de la video (videoProduit)
* @param : $p : id du produit associé à la video
* @param : $droit : valeur du parametre droit (si pas droit pas de possibilité de donner une url pour la source de l'image)
* @param : id : id de la video
* @param : lgVideo : langue de la video
*/
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSociete_DroitDI.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/waitSearch.class.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/lib/PHPExec.class.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/restricted_auth.fun.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/const/upload.const.php";
require_once VE_COMMONS_CONFIG_PATH . "enums/FileRightsEnum.class.php";

ini_set('upload_max_filesize', '1G');

if( !has_right($s,$w,9999) ) {
	header("Location: /");
	die("");
}
if (!$p){
	die('idProduit non définit');
}
if (!$type_video){
	die('type video non définit');
}
//outil de barre d'attente
$waitSearch = new waitSearch(Translate(452,$langue_choisie));

//id dicos
// On garde la compatibilite avec le type 'videProduit' qui a été transformé en 'produit' depuis les videos corporate
if( $type_video == 'videoProduit' ) {
    $type_video= 'produit';
}
if ($type_video == 'produit' || $type_video == 'corporate' ) {
	$idDico1 = 1205;
	$idDico2 = 1237;
}
else{
	//pour futur dév...
}
function getFTPPath($ids){
    $ret = 0;
    for( $i=0; $i < strlen($ids); $i++){
        $c = substr($ids, $i, 1);
        $ret += $c;
    }
    $ret = $ids. ($ret % 10);
    return $ret;
}
function MainFormHiddenValues(){
	global $profil, $droit, $s, $type_video, $p, $idVideo, $lgVideo,$w;
	return '
				<input type="hidden" name="profil" value="'.$profil.'" />
				<input type="hidden" name="droit" value="'.$droit.'" />
				<input type="hidden" name="s" value="'.$s.'" />
				<input type="hidden" name="w" value="'.$w.'" />
				<input type="hidden" name="type_video" value="'.$type_video.'" />
				<input type="hidden" name="p" value="'.$p.'" />
				<input type="hidden" name="id" value="'.$idVideo.'" />
				<input type="hidden" name="lgVideo" value="'.$lgVideo.'" />';
}
$ftp_user = "uploadve";
$ftp_pass = "uploadve";
$ftp_host = make_url_site("","ftp");
$ftp_path = getFTPPath($s);
$full_ftp_path = "/home/dirind/www/" . $SITE_NAME . "/uploaddi/".$ftp_path;
$selectedVideo = $_GET['videoSelected'];

if($droit){
    if(!is_dir($full_ftp_path) || !file_exists($full_ftp_path) ){
        @mkdir($full_ftp_path, FileRightsEnum::FOLDER_MODE);
        @chmod($full_ftp_path, FileRightsEnum::FOLDER_MODE);
        @chown($full_ftp_path, FileRightsEnum::USER_NAME);
        @chgrp($full_ftp_path, FileRightsEnum::USER_GROUP);
    }
	//Save into PHPExec, then run command.  Send mail for errors.
	if(PHPExec::isValidAbsolutePath($full_ftp_path) && PHPExec::isValidID($s)){
		PHPExec::run("ls $full_ftp_path", $output, $return);
	}
	else{
		PHPExec::notifyValidationError();
	}

    /**
     * pas d'affichage en ligne
     * surtout quand c"'est du debug
     */
    for($i=0;$i<count($output);$i++){
        $ok = false;
        $point = mb_strrpos($output[$i], ".", 0, PROJECT_CHARSET);
        if( $point !== false ) {
            $ext = mb_strtolower(mb_substr($output[$i], $point+1, NULL, PROJECT_CHARSET), PROJECT_CHARSET);
			if ($ext=='avi' || $ext=='mpg' || $ext=='mpeg' || $ext=='wmv' || $ext=='mov' || $ext=='flv' || $ext=='mp4' || $ext=='m4v') {
                $ok = true;
            }
        }
        $contenu = $output[$i];
        if( $ok ) {
            $video_list[] = $output[$i];
        }
        else{
            unlink("$full_ftp_path/".$output[$i]);
        }
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
<title><?=$SITE_LABEL?></title>
<script type="text/javascript">
	if(window.opener){
		w = window.opener;
		w.cache();
	}
</script>
<?php
echo $waitSearch->getHtmlHead();
?>
<script type="text/javascript">
//<![CDATA[
function charge_video_upload() {
	<?=$waitSearch->afficher(false)?>
	var chem = document.forms["change_video_upload"].elements["file_video"].value;
	probleme = detectionDesMauvaisesExtensions(chem);
	if (probleme) {
        <?=$waitSearch->cacher(false)?>
        document.forms["change_video_upload"].elements["file_video"].value = '';
        return false;
	} else {
		return true;
	}
}
function charge_video_url() {
    <?=$waitSearch->afficher(false)?>
	var url = '';
	if (document.forms["change_video_url"].elements["url_video"]){
		url = document.forms["change_video_url"].elements["url_video"].value;
	}
	//vérification de l'url
	if (url!=''){
		//si aucun préfixe, on rajoute http://
		var er = /^[a-zA-Z0-9]+:\/\/.*$/; // test le ://
		if( ! er.test(url)) {
			url = 'http://' + url;
		}
		else{
			//si mms:// on remplace par http://
			re = new RegExp("mms://","g");
			url = url.replace(re, 'http://');
		}
		if (document.forms["change_video_url"].elements["url_video"]){
			document.forms["change_video_url"].elements["url_video"].value = url;
		}
		probleme = detectionDesMauvaisesExtensions(url);
	}
	else{
		probleme= true;
	}
	//validation
	if( probleme ){
        <?=$waitSearch->cacher(false)?>
        document.forms["change_video_url"].elements["url_video"].value = '';
        return false;
	}
	else{
		return true;
	}
}
function GetFtpVideo(form){
	var item = form.ftp_video.selectedIndex;
	var videoSelected = form.ftp_video.options[item].text;
	var url = location.href;
	var pattern = new RegExp("&videoSelected=([^=]*)$");
	var videoName = pattern.exec(url);
	if(videoName){
		location.href = url.replace(videoName[1],videoSelected);
	}
	else{
		location.href = location.href + "&videoSelected=" + videoSelected;
	}
}
function charge_video_ftp(){
	<?=$waitSearch->afficher(false)?>
	var ftp = '';
	if (document.forms["change_video_ftp"].elements["ftp_video"]){
		var ftp = '<?=$ftp_path.'/'.((!empty($selectedVideo))?$selectedVideo:$video_list[0])?>';
	}
	if (ftp != ''){
		probleme = detectionDesMauvaisesExtensions(ftp);
	}
	else {
		probleme = true;
	}

	if( !probleme ){
		return true;
	} else {
        <?=$waitSearch->cacher(false)?>
        return false;
	}
}
function detectionDesMauvaisesExtensions(chem){
	er = /^.*\.([^.]*)$/;
	er.exec(chem);
	var ext = RegExp.$1;
	ext = ext.toLowerCase(ext);
	if (ext!='avi' && ext!='mpg' && ext!='mpeg' && ext!='wmv' && ext!='mov' && ext!='flv' && ext!='mp4' && ext!='m4v') {
		var mess1 = '<?=Translate('1236',$langue_choisie)?>';
		tpds = '';
		if (ext.length>10) tpds += '...';
		mess1 = mess1.replace('§§ext§§',ext.substr(0,10)+tpds);
		var messageConf = mess1+'\n\n<?=Translate('1205',$langue_choisie)?>\n';
		alert(messageConf);
		return true;
	}
	return false;
}
function refresh_ftp_list(){
	window.document.location.reload();
}
//]]>
</script>
<script type="text/javascript" src="/scripts/win_utils.js"></script>
<link rel="stylesheet" href="FicheSociete_Style.css" type="text/css" />
<style>
   * {
      margin: 0;
      padding: 0;
      text-align:center;
   }
</style>
</head>
<body class="bodyPopup" style="padding:16px;">
<div id="videoFrame">
<?php
//Insertion du code js d'initialisation de la barre de progression d'upload
echo $waitSearch->getHtmlBody();
?>
	<form name="change_video_upload" action="FicheSociete_ChangeVideo.php" method="post" enctype="multipart/form-data" onsubmit="return charge_video_upload();">
		<?=MainFormHiddenValues(); ?>
		<h3 style="color: #999999;margin:auto;"><?=Translate(1204,$langue_choisie)?></h3>
		<div style="font-size:10px; font-style:italic;"><?=Translate($idDico1,$langue_choisie)?></div>
<?php
if (trim(Translate($idDico2,$langue_choisie))!='') :
?>
		<div style="border:#CCCCCC 1px solid; padding:5px; margin:10px 30px 10px 30px"><?= Translate($idDico2,$langue_choisie); ?></div>
<?php
endif;
?>
		<hr style="border:#CCCCCC 1px solid; margin-bottom:20px" />
		<input type="hidden" name="MAX_FILE_SIZE" value="<?=MAX_VIDEO_FILE_SIZE?>">
		<input type="file" name="file_video" size="30" />
		<input type="submit" value="<?=Translate(436,$langue_choisie)?>" />
		<br />
	</form>
<?php
if($droit && strtolower($droit)!="client"){
?>
	<form name="change_video_url" action="FicheSociete_ChangeVideo.php" method="post" enctype="multipart/form-data" onsubmit="return charge_video_url();">
		<?=MainFormHiddenValues(); ?>
		<hr style="border:#CCCCCC 1px solid; margin-bottom:5px; margin-top:20px;" />
		<div style="font-style:italic; font-weight:bold; margin-bottom:10px">Ou saisissez une url</div>
		<input type="text" name="url_video" value="" size="37" />
		<br/><br/>
		<input type="submit" value="<?=Translate(436,$langue_choisie)?>" />
	</form>

<?php
}
?>
</div>
<?=$waitSearch->cacher()?>
<script type="text/javascript">
//<![CDATA[
window.resizeTo(600,document.getElementById('videoFrame').offsetHeight+80);
//]]>
</script>
</body>
</html>
