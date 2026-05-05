<?php
include_once Application::getPathBeginning() . '/restricted/lib/PHPExec.class.php';
include_once Application::getPathBeginning() . '/private/DiPoPImageNe.class.php';
require_once VE_COMMONS_CONFIG_PATH . "enums/FileRightsEnum.class.php";

/**
 * Charge une image 'VO'.
 *
 * @global string $SITE_NAME Site courant.
 * @global string $droit     Droit courant.
 *
 * @param string $dir_vo                   Dir VO.
 * @param string $nom_img                  Nom IMG.
 * @param string $img_dep                  Img Dep.
 * @param string $img_ext                  Img ext.
 * @param string $url_image                Url image.
 * @param string $ext_modif                Ext modif.
 * @param string $urlRedirectImgTropPetite UrlRedirectImgTropPetite.
 * @param integer $minSize                 Taille mini requis (Par défaut 175 en interne et 300 pour les clients).
 *
 * @return boolean|string
 */
function charge_image_vo($dir_vo, $nom_img, $img_dep, $img_ext, $url_image, $ext_modif="", $urlRedirectImgTropPetite='', $minSize = NULL){
	global $SITE_NAME,$droit;

	// si on sait traiter le cas des images trop petites, check sur la taille de l'image
	$imgTropPetite = false;
	if($urlRedirectImgTropPetite!=''){
		if( $img_dep["tmp_name"] ){
			list($i_width, $i_height, $i_type, $i_attr) = getimagesize($img_dep["tmp_name"]);
		}
		else{
			list($i_width, $i_height, $i_type, $i_attr) = getimagesize($url_image);
		}
		if($i_width && $i_height){
			$dim_max = max($i_width,$i_height);
		}
		else{
			$dim_max = 0;
		}

        // CF. #13610 Si une taille mini est requise, on la force.
        if (NULL !== $minSize) {
            $taillemini = $minSize;
        } else {
            if (strtolower($droit) == 'client') {
                $taillemini= ApplicationConst::IMAGE_MIN_SIZE_FOR_CLIENT;
            } else {
                $taillemini= ApplicationConst::IMAGE_MIN_SIZE_FOR_INTERNAL;
            }
        }

        //si l'image est trop petite,
        if($dim_max<$taillemini) $imgTropPetite = true;
	}
	//si l'image n'est pas trop petite
	if( !$imgTropPetite ){
		$extArray = array("jpg", "jpeg", "gif", "png", "tif", "bmp",
								"JPG", "JPEG", "GIF", "PNG", "TIF", "BMP");

		$imgObj = new DiPopImageNe($dir_vo);
		//on supprime toutes les vo de meme type (modification) pour pas qu'il y en ait plusieurs avec des extensions différentes...
		$isValidPath = PHPExec::isValidAbsolutePath($dir_vo);
		if( $isValidPath ){
			foreach ($extArray AS $currentExtension){
				if($msg = $imgObj->remove_image($dir_vo."/".$nom_img.".".$currentExtension)){
					break;
				}
			}
		}
		else{
			PHPExec::notifyValidationError(); //Send an e-mail with errors
		}
		if(preg_match("/parution\/parution/",$dir_vo)){
			//on supprime aussi les version en ligne parce qu'on va les ecraser tout de suite
			$nom_tmp = preg_replace("/Modification/","",$nom_img);
			if( $isValidPath ){
				foreach ($extArray AS $currentExtension){
					if($msg = $imgObj->remove_image($dir_vo."/".$nom_tmp.".".$currentExtension)){
						break;
					}
				}
			}
			else{
				PHPExec::notifyValidationError(); //Send an e-mail with errors
			}
		}
		$vo = $nom_img.".".$img_ext;
		$f = $dir_vo."/".$nom_img.".".$img_ext;
		if($url_image){
			$fp = file($url_image);
			if(!$fp){
				return false;
			}
			$cmd_file = "touch ".$f;
			//Save into PHPExec, then run command.  Send mail for errors.
			if( $isValidPath ){
				PHPExec::run($cmd_file);
			}
			else{
				PHPExec::notifyValidationError();
			}
			chmod($f, FileRightsEnum::FILE_MODE);
            chown($f, FileRightsEnum::USER_NAME);
            chgrp($f, FileRightsEnum::USER_GROUP);
			$desc_file = fopen($f,"wb");
			for($i=0;$i<count($fp);$i++){
				fwrite($desc_file,$fp[$i]);
			}
			fclose($desc_file);
			return $f;
		}
		else{
			if(!move_uploaded_file($img_dep["tmp_name"],$f)){
				echo Translate(1534);
				return false;
			}
			else{
                chmod($f, FileRightsEnum::FILE_MODE);
                chown($f, FileRightsEnum::USER_NAME);
                chgrp($f, FileRightsEnum::USER_GROUP);
				return $f;
			}
		}
	}
	else{
		// La taille de votre image est trop petite !!
		echo '
		<script language="javascript" type="text/javascript">
			alert("'.addslashes(str_replace('%%taillemini%%',$taillemini,Translate(692))).'");
			document.location = "'.$urlRedirectImgTropPetite.'";
		</script>';
		die();
	}
}

/**
 * Fonction de vérification de la taille de l'image uploadée.
 *
 * @param string $tmpImagePath
 * @param string $droit
 *
 * return boolean
 */
function isValidImageSize($tmpImagePath, $droit)
{
	// si on sait traiter le cas des images trop petites, check sur la taille de l'image
	$isValidSize = TRUE;
	$uploadedImageMaxSize = 0;

    // On récupère la largeur, hauteur, typen attribut de l'image uploadée.
	list($width, $height, $type, $attr) = getimagesize($tmpImagePath);

	// On récupère la plus grande taille entre la largeur et la hauteur.
	if ($width && $height) {
		$uploadedImageMaxSize = max($width, $height);
	}

	// Si on est sur l'interface CLIENT.
	if ('client' == strtolower($droit)) {
	    $imageMinSize = ApplicationConst::IMAGE_MIN_SIZE_FOR_CLIENT;
	}
	else {
	    $imageMinSize = ApplicationConst::IMAGE_MIN_SIZE_FOR_INTERNAL;
	}

	// On vérifie si l'image est trop petite ou non.
	if ($uploadedImageMaxSize < $imageMinSize) {
	    $isValidSize = FALSE;
    }

	return $isValidSize;
}

function errorMessages() {
    $errorMessage = '
        <div style="color:red;font-size:16px;margin:20px;text-align:center;font-weight:bold;">
        	<u>' . Translate(1534) . '</u>
        </div>
        <div style="margin:20px;text-align:center;">
        	' . Translate(1535) . '
        </div>
	';

    return $errorMessage;
}
?>
