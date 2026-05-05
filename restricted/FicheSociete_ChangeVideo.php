<?php
include_once Application::getPathBeginning() . "/restricted/restricted_auth.fun.php";
require_once Application::getPathBeginning() . "/scripts/mail_multipart.fun.php";
require_once VE_COMMONS_CONFIG_PATH . "enums/FileRightsEnum.class.php";

ini_set('upload_max_filesize', '1G');

//Execptions
if (!$p || !$lgVideo || !$type_video) {
?>
<html>
    <head>
        <title>Change video</title>
        <link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css">
    </head>
    <body class="bodyPopup">
        <div style="width:80%; border: red 2px solid; margin:20px auto; padding:15px; color:red"><?=Translate( 1410, $l ); ?></div>
        <div style="margin:auto; text-align:center">
            <img src="http://<?=make_url_site($l,'img')?>/images_<?=$SITE_ID?>/2ai/close-<?=$l?>.gif" onClick="javascript:window.close();"/>
        </div>
    </body>
</html>
<?php
	die();
}

// On force le typage de l'id produit de la vidéo et de l'id société afin de se prémunir d'éventuelles tentatives d'injection sql.
$p = (int)$p;
$s = (int)$s;

if( !has_right($s,$w,9999) ) {
	header("Location: /");
	die("");
}

// On garde la compatibilite avec le type 'videoProduit' qui a été transformé en 'produit' depuis les videos corporate
if( $type_video == 'videoProduit' || empty( $type_video ) ) {
    $type_video= 'produit';
}

include_once Application::getPathBeginning() . "/const/upload.const.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSociete_DroitDI.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSociete_Requete.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/traitementVideo.class.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/waitSearch.class.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/lib/PHPExec.class.php";
$waitSearch = new waitSearch(Translate(1218));
include "/home/dirind/www/" . $SITE_NAME . "/restricted/lecteurVideo.class.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/private/GestionLog.class.php";
?>

<html>
    <head>
        <title>Change video</title>
        <link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css">
<?php
            //validate the maximum size of uploaded file
            if ($type_video == 'produit' OR $type_video == 'corporate') {
                if (isset($_FILES["file_video"])) {
                    include_once Application::getPathBeginning() . "/const/upload.const.php";
                    $maxFileSize = MAX_VIDEO_FILE_SIZE;
                    if ($_FILES["file_video"][size] > $maxFileSize) {
                        $formUrl = '/restricted/FicheSociete_NouvelleVideo.php';
                        $formUrlArg = 's=' . $s . '&w=' . $w . '&idVideo=' . $idVideo . '&p=' . $p . '&droit=' . $droit . '&profil=' . $profil . '&type_video=' . $type_video . '&lgVideo=' . $lgVideo . '';

                        $maxFileSizeMB = round($maxFileSize/(1024*1024),0);
                        $redirectUrl = $formUrl . '?' . $formUrlArg;
                        $alertMessage = str_replace('5', $maxFileSizeMB, Translate(447));
?>
                    </head>
                <body>
                    <script type="text/javascript">
                        alert('<?=$alertMessage?>');
                        document.location='<?=$redirectUrl?>';
                    </script>
                </body>
            </html>
<?php
			die();
		}
	}
}
?>
        <?=$waitSearch->getHtmlHead()?>

        <script>
            function affiche_messageApresUpload(){
                if(document.layers){							// NN4
                    document.messageApresUpload.display = '';
                }
                if(document.all){								// IE
                    document.all.messageApresUpload.style.display="";
                }
                if(!document.all && document.getElementById){	// NN6
                    document.getElementById("messageApresUpload").style.display="";
                }
            }

            function actualiseAppellant(alt){
                if(window.opener){
                    // suffixe de l'id de l'element a actualiser sur l'appelant
                    suffixeIdElementActualise= 'video_<?
                    if( $type_video == 'produit' ){
                            echo $p;
                        }
                        else{
                            echo 'corporate';
                        } ?>_<?=$lgVideo?>';
                    //FENETRE APPELLANTE = FicheSociete.php OU Interface de comparaison
                    //FS droit=on, stag, et interface de comparaison
                    if(window.opener.document.getElementById('img_' + suffixeIdElementActualise)){
                        //en droit = on et stag et commercial, on actualise l'image
                        e = window.opener.document.getElementById('img_' + suffixeIdElementActualise);
                        e.src='http://<?=make_url_site($l,'img')?>/images_<?=$SITE_ID?>/2ai/video-tr.gif';
                        e.onclick = '';
                        e.style.cursor = '';
                        e.alt = alt;
                    }
                    else{
                        //FS droit client
                        if(window.opener.document.getElementById(suffixeIdElementActualise)){
                            e = window.opener.document.getElementById(suffixeIdElementActualise);
                            e.onclick = '';
                            e.src='http://<?=make_url_site($l,'img')?>/images_<?=$SITE_ID?>/2ai/video-tr.gif';
                            e.style.cursor = '';
                            e.title = alt;
                        }
                    }
                }
            }
        </script>
    </head>
    <body>
        <?=$waitSearch->getHtmlBody()?>

        <div id="messageApresUpload" style="position:absolute; display:none; left:0px; top:0px; width:100% ; height:100% ;  z-index:3; border: 0px none #000000 " >
            <table border="0" width="100%" height="100%">
                <tr>
                    <td width="100%" height="100%">
                        <p align="center" valign="middle">
                            <small>
                                <font face="Arial" color='#0000FF'><?=Translate(1222, $l)?></font>
                                <br/><br/>
                            </small>
                            <img src="http://<?=make_url_site($l,'img')?>/images_<?=$SITE_ID?>/2ai/close-<?=$l?>.gif" onClick="javascript:window.close();"/>
                        </p>
                    </td>
                </tr>
            </table>
        </div>

<?php
	///////////////////////////////////////////////////////////////////////////
	// SI BESOIN: Insertion BDD + récupération de l'ID

	$msg_doublon = "";

	//vérif pour débug de doublon
	$idBase = false;
	$sql = "SELECT id
			FROM videoProduit
			WHERE idProduit = $p
			  AND langue = '$lgVideo'
			  AND typeVideo = '$type_video';";

	$rep = mysql_load_balanced_query($sql);

	if ($rep) {
		$nb_video_doublon = mysql_num_rows($rep);
		$msg_doublon .= "$sql => $nb_video_doublon resultats \n";
		while ($lig = mysql_fetch_assoc($rep)) {
			$idBase = $lig['id'];
			$msg_doublon .= "idBase correspondant : $idBase \n";
			if (!$id || $id=='-1') {
				$id = $idBase;
			}
		}
	} else {
		$msg_doublon .= "$sql => ".mysql_error()." \n";
	}

	// Recherche de l'extention du fichier vo.
	if($url_video){
			$decoupe = preg_split("/\./",$url_video);
		}
		elseif($ftp_video){
			$decoupe = preg_split("/\./",$ftp_video);
		}
		else{
			$decoupe = preg_split("/\./",$_FILES['file_video']['name']);
		}
		$nb_mots = count($decoupe);
		$extension = $decoupe[$nb_mots-1];
		//nettoyage des parametre hypothétiques (quand on a rentré une url)
		$decoupe2 = preg_split("/[^a-zA-Z0-9\.]/",$extension);
		$extension = mb_strtolower($decoupe2[0], PROJECT_CHARSET);

	try {
		mysql_query('SET AUTOCOMMIT=0');
                mysql_query('START TRANSACTION');
		//=> cas d'un nouvelle Video
		if (!$id || $id=='-1'){
			$msg_doublon .= "normalemnt pas d'id video : \$id = '$id' \n";
			//insertion
			$sql = "INSERT INTO `videoProduit` (
						`idProduit`,
						`langue`,
						`statut`,
						`verif`,
						`extVO`,
						`dateMAJ`,
						`dateCrea`,
						`profilCrea`,
						`typeVideo` )
					VALUES (
						'" . $p . "',
						'" . $lgVideo . "',
						'3',
						'0',
						'" . $extension . "',
						NOW(),
						NOW(),
						'" . $droit . "',
						'" . $type_video . "'
					);";

			mysql_load_balanced_query($sql);
			if (mysql_affected_rows() < 1) {
                throw new Exception('Erreur lors de la tentative insertion de la nouvelle video');
            }
			$id = mysql_insert_id();
			if ('' == $id) {
                throw new Exception('Erreur l\'id de la nouvelle video est vide');
            }
	        $type_modif='AJOUT';


			$msg_doublon .= "$sql \n\n";
			$msg_doublon .= "script : FicheSociete_ChangeVideo \n\n";
			$msg_doublon .= "GET: ".var_export($_GET,true)."\n\n";
			$msg_doublon .= "POST: ".var_export($_POST,true)."\n\n";
			$msg_doublon .= "SERVER: ".var_export($_SERVER,true)."\n\n";
			$msg_doublon .= "REQUEST: ".var_export($_REQUEST,true)."\n\n";
			if($idBase){
	            $to         = _SUPPORT_ . make_fin_url();
	            $subject    = '['.$SITE_ID.'] Doublon video / FicheSociete_ChangeVideo';
	            $html       = null;
	            $text       = 'msg_doublon';
	            $moreheader = 'From: FS_ChangeVideo@directindustry.com' . "\n" .'Reply-To: FS_ChangeVideo@directindustry.com';
	            $format     = 'TXT';
	            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
			}

		} else {
			//=> cas d'une modification d'une video déja existente:
			// - On repasse le verif à 0 et le statut à 3
			// - On supprime le fichier .flv correspondant.
			$sql = "UPDATE `videoProduit`
					SET `idProduit` = '" . $p . "',
						`langue` = '" . $lgVideo . "',
						`statut` = '3',
						`verif` = '0',
						`extVO` = '" . $extension . "',
						`dateMAJ` = NOW(),
						`profilCrea` = '" . $droit . "'
					WHERE id = '" . $id . "';";
			mysql_load_balanced_query($sql);
		    if (mysql_affected_rows() < 1) {
                throw new Exception('Erreur lors de la tentative de modification de la video' . $id);
            }
	        $type_modif='MODIFICATION';
		}

        $log_profil = ($profil == 'CLIENT' ? 'CLIENT' : 'INTERNE');
        $msgLogAction= ucfirst(mb_strtolower($type_modif, PROJECT_CHARSET)) . ' d\'une video ';

    	if( $type_video == 'corporate'){
    		$msgLogAction.= ' corporate';
    	} else {
    		$msgLogAction.= ' du produit '.$p;
    	}

    	logAction($s, $log_profil, 'VIDEO_PROD', $id, $type_modif, $msgLogAction, $lgVideo);
		$msg = "
		______________________________________________________________________________
		AJOUT DE VIDEOS SUR ".$SITE_ID."(id:" . $id . ")
		------------------------------------------------------------------------------
		" . $sql . "<br><hr><br>
		GET: " . var_export($_GET, TRUE) . "\n\n
		POST: " . var_export($_POST, TRUE) . "\n\n
		HTTP_REFERER: " . var_export($_SERVER['HTTP_REFERER'], TRUE) . "\n\n
		SERVER_ADDR: " . var_export($_SERVER['SERVER_ADDR'], TRUE) . "\n\n
		REMOTE_ADDR: " . var_export(Application::getVisitorIp(), TRUE) . "\n\n
		HTTP_COOKIE: " . var_export($_SERVER['HTTP_COOKIE'], TRUE) . "\n\n";

        $log = new GestionLog();
        $log->init('video/ajoutsVideos.log', 'Monthly', 'a');
        $log->write($msg);

		$objVid = new traitementVideo($id);

		$objVid->extVO = $extension;
		echo "<!--1 " . var_export($objVid, true) . " -->\n";

		/////////////////////////////////////////////////////////////////////////
		// Chargement de la video
		$repVideo = "/home/dirind/www/" . $SITE_NAME . "/video_" . $SITE_ID . "/video-vo/";
		$repVf = "/home/dirind/www/" . $SITE_NAME . "/video_" . $SITE_ID . "/videos/";
		$vo = chargeVideoVo($repVideo,$id,$file_video,$extension,$url_video,$ftp_video);

		if ($vo) {
			if (!traitementVideo::isValidVideo($vo)){
				throw new Exception('Cette video n\'est pas valide');
			}
		} else {
			throw new Exception(Translate(1534)."<br> ".Translate(1535));
			//messages d'erreurs
			if($_FILES["file_video"]["error"] == 4){
 				 throw new Exception(Translate(1536));
			}
			elseif ($_FILES["file_video"]["error"] != 4){
				PHPExec::run("df -h",$res);
                $to         = _SUPPORT_ . make_fin_url();
                $subject    = 'Espace disque insuffisant pour le transfert de videos';
                $html       = null;
                $text       = 'Il y a eu un probleme lors du transfert de la video "' . $id . '" : produit "' . $p . '" => ' . var_export($file_video, true) . ' !! ' . "\n" . ' HTTP_POST_FILES : ' . "\n" . implode("\n", $_FILES['file_video']) . "\n\n" . 'Surement une fermeture sauvage pendant le transfert ou un probleme d\'espace disque sur ' . PHPExec::run('hostname') . "\n" . implode("\n", $res);
                $moreheader = null;
                $format     = 'TXT';
                mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
                throw new Exception('Il y a eu un probleme lors du transfert de la video "' . $id . '" : produit "' . $p . '"');
			}

            throw new Exception('Il y a eu un probleme lors du transfert de la video "' . $id . '" : produit "' . $p . '"');

		}

	    if(!$vo || !file_exists($vo)){
			throw new Exception(Translate(1534)."<br> ".Translate(1535));
		}

		/////////////////////////////////////////////////////////////////////
		// suppresion de l'ancien videoflv si elle existe ( en modification ).
        if (NULL !== $dir_vo) {
            if(PHPExec::isValidAbsolutePath($dir_vo)){
                PHPExec::run("rm -f ".$repVf."/".$id.".flv");
            } else {
                PHPExec::notifyValidationError();
            }
        }

        mysql_query('COMMIT');
        mysql_query('SET AUTOCOMMIT=1');

	} catch (Exception $e) {
            mysql_query('ROLLBACK');
            echo $waitSearch->cacher();
            echo '
                   <div style="color:red; font-size:16px; margin:20px; text-align:center;">
                           <b>'.Translate(2501).'</b>
                   </div>
                   <div style="margin:auto; text-align:center">
                           <img src="https://'.make_url_site($l,'img').'/images_'.$SITE_ID.'/2ai/close-'.$l.'.gif" onClick="javascript:window.close();"/>
                   </div>';
            die();

	}

	$lecVid = new lecteurVideo('totopipobingo');
?>
        <script Language="JavaScript">
            actualiseAppellant('<?=$lecVid->getLibelleAction($id);?>');//
            affiche_messageApresUpload();
        </script>

        <?=$waitSearch->cacher()?>

    </body>
</html>

<?php

////////////////////////////////////////////////////////////////////////////////////////////////////////////
//												FONCTIONS
////////////////////////////////////////////////////////////////////////////////////////////////////////////

/**
*
*
* 	dir_vo 		: repertoire video
*	nom_img		: nom du fichier (sans extension)
*	img_dep		: chemin image (depot img direct)
*	img_ext		: extension image
*	url_image	: url de l'image (depot url)
*	ftp_image	: ftp de l'image (depot ftp)
*/
function chargeVideoVo($dir_vo,$nom_img,$img_dep,$img_ext,$url_image,$ftp_image)
{
	global $SITE_NAME;

	//on supprime toutes les vo de meme type (modification) pour pas qu'il y en ait plusieurs avec des extensions différentes...
	if(PHPExec::isValidAbsolutePath($dir_vo)) {
		PHPExec::run("rm -f " . $dir_vo . "/" . $nom_img . ".*");
	} else {
		PHPExec::notifyValidationError();
	}

	$vo = $nom_img . "." . $img_ext;	//nom de la vo
	$f = str_replace("//", "/", $dir_vo . "/" . $vo);			//url de la vo

	//si on a donné une url
	if ($url_image) {
		//ouverture, lecture, recopie de la video passé en parametre
		$fp = file($url_image);
		if (!$fp) {
			return FALSE;
		}

		$cmd_file = "touch " . $f;
		//Save into PHPExec, then run command.  Send mail for errors.
		if (PHPExec::isValidAbsolutePath($dir_vo)) {
			PHPExec::run($cmd_file);
		} else {
			PHPExec::notifyValidationError();
		}

        // On force les droits d'écriture des fichiers.
        chmod($f, FileRightsEnum::FILE_MODE);
        chown($f, FileRightsEnum::USER_NAME);
        chgrp($f, FileRightsEnum::USER_GROUP);

		$desc_file = fopen($f,"wb");
		for ($i = 0; $i < count($fp); $i++) {
			fwrite($desc_file,$fp[$i]);
		}

		fclose($desc_file);
		return $f;
	} else if($ftp_image) {
		$ftp_image = rawurldecode($ftp_image);
        if (!copy($ftp_image, $f)) {
        	die("La copie du fichier $ftp_image n'a pas réussi...\n");
        } else {
        	if (file_exists($f)) {
                // On force les droits d'écriture des fichiers.
                chmod($f, FileRightsEnum::FILE_MODE);
                chown($f, FileRightsEnum::USER_NAME);
                chgrp($f, FileRightsEnum::USER_GROUP);
				unlink($ftp_image);
				return $f;
            } else {
				die("le fichier $f n'existe pas\n");
			}
		}
	} else { //sinon (on a utilisé l'upload html)
		if (!move_uploaded_file($img_dep["tmp_name"], $f)) {
			echo "erreur lors du transfert de l'image";
			return false;
		} else {
            // On force les droits d'écriture des fichiers.
            chmod($f, FileRightsEnum::FILE_MODE);
            chown($f, FileRightsEnum::USER_NAME);
            chgrp($f, FileRightsEnum::USER_GROUP);
			return $f;
		}
	}
}
?>
