<?php
/*
 * Factorisation de pré-conditions dans l'interface des images
 *
 * Created on 6 mai 2009
 *
 */
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_Utils.func.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");
include_once("/home/dirind/www/".$SITE_NAME.'/private/DiPoPImageNe.class.php');

/*
 * Factorisation de l'ensemble des conditions qui permettent à l'interface des modifications d'images de fonctionner.
 * Cette fonction sera appelée dans FicheSociete_ModifImageProduit.php et FicheSociete_ImageProduitRecadrer.php
 * @param $s int ID de la société
 * @param $prod string ID du produit suivi parfois de "Modification" dans le cas d'une action directe par exemple: "L54", "125425" ou bien "332642Modification" sont des valeurs possibles
 */
function prepareImagesPourModifs($s,$prod,$type_image,$actionDirecte) {
    global $SITE_NAME,$SITE_ID,$droit;

    // Cette méthode ne peut plus être utilisée pour les images produits.
    if ('photo' == $type_image) {
        die(Translate(2533));
    }

    $settings = array();

    //On définit les répertoires de travail en fonction du type d'image
    if($type_image == "part"){
        $repImage = "parution/parution";
    }
    elseif( $type_image == 'salon' ){
        $repImage= "salon/salon";
    }
    else{
        $repImage = $type_image;
    }

    //Définition du suffixe
    if($type_image == "press" || $type_image == "part" || $type_image == "salon" || $actionDirecte=='1'){
        $suffixe = "";
    }
    else{
        include_once("/home/dirind/www/".$SITE_NAME."/restricted/OutilsDeModification.class.php");
        $tools = new OutilsDeModification();

        //on nettoie le suffixe
        $prod = str_replace("Modification","",$prod);
        $suffixe = "Modification";

        if ($type_image == "logo"){
            $tools->nettoyer_Images_Societe($s);
            //en droit=on on veut modifier directement
            if (droit_di($droit) && !$tools->isModified('Societe',$s,'ModifLogo')){
                $suffixe = "";
            }
        }
    }
    $chem = '/home/dirind/www/'.$SITE_NAME.'/images_'.$SITE_ID.'/';
	$imgObj = new DiPopImageNe($chem);
    $extVo = get_photo_extension($SITE_NAME,$SITE_ID,$repImage."-vo",$prod);

    //dans le cas du logo, on copie, si besoin, l'image xxx.jpg en version xxxModification.jpg
    //dans les répertoires vo, fo, g, p, pp
    $fichier_verif_logo = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/logo-p/".$prod.$suffixe.".gif";
    if(!file_exists($fichier_verif_logo) && $type_image == "logo"){
    	$prod_id = str_replace("L", "", $prod);
		$imgObj->copy_images('societe', $prod_id, $prod_id.$suffixe);
    	$imgObj->copy_image($chem."logo-vo/".$prod.".".$extVo, $chem."logo-fo/".$prod.$suffixe.".".$extVo);
    }

    //récupération de l'extension de la vo
    $extension_vo=get_photo_extension($SITE_NAME,$SITE_ID,$repImage."-vo",$prod.$suffixe);
    //pour les logo ou le part, on est en GIF
    $extension = ($type_image=="logo" || $type_image=="part" || $type_image=='salon')?"gif":"jpg";
    //initialisation des chemins
    $debutUrl = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/".$repImage;

    if($type_image=="press" || $type_image == "part" || $type_image == 'salon' ){
        $fichier_vo_vo = $debutUrl."-vo/".$prod.".".$extension_vo;
        $fichier_vo_b = $debutUrl."-b/".$prod.".".$extension;
        $fichier_vo_g = $debutUrl."-g/".$prod.".".$extension;
    }
    else{
        $fichier_vo_vo = $debutUrl."-vo/".$prod.$suffixe.".".$extension_vo;
        $fichier_vo_b = $debutUrl."-b/".$prod.$suffixe.".".$extension;
        $fichier_vo_g = $debutUrl."-g/".$prod.$suffixe.".".$extension;
    }

    unset($debutUrl);
    //détermination de l'image utilisée (vo, sinon, b, sinon g, sinon erreur)
    if (file_exists($fichier_vo_vo) && mb_strtolower($extension_vo, PROJECT_CHARSET) != "tif") { //On ne prend pas le format TIF car les navigateurs ne l'affichent pas
        $filename = $fichier_vo_vo;
        $recadrageFileExtension = $extension_vo;
    } elseif (file_exists($fichier_vo_b)) {
        $filename = $fichier_vo_b;
        $recadrageFileExtension = $extension;
    } elseif (file_exists($fichier_vo_g)) {
        $filename = $fichier_vo_g;
        $recadrageFileExtension = $extension;
    }
    //on va travailler sur un fichier temporaire pour pas couper la branche sur laquelle on est assis - Delphine toujours.
    $basedirtmp = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/".$repImage."-fo/";
    if($type_image == "press" || $type_image == "part" || $type_image == 'salon' ){
        $file_tmp = $basedirtmp.$prod.".".$recadrageFileExtension;
        if (FALSE === file_exists($file_tmp )) {
            copy($filename,$file_tmp);
            @chmod($file_tmp,0777);
        }
    }
    else{
        //Les fichiers VO peuvent être de type JPG, GIF, PNG, TIF ou BMP. Si on se base sur un fichier vo, il faut reccupérer la bonne extension
        $file_tmp = $basedirtmp.$prod.$suffixe.".".$recadrageFileExtension;
        if (!file_exists($file_tmp)){
            //Après un premier recadrage, les fo sont au format jpg
            if(!file_exists($basedirtmp.$prod.$suffixe.".jpg")) {
                @copy($filename,$file_tmp);
                @chmod($file_tmp,0777);
                $file_tmp = $basedirtmp.$prod.$suffixe.".".$recadrageFileExtension;
            } else {
                $file_tmp = $basedirtmp.$prod.$suffixe.".jpg";
                $recadrageFileExtension="jpg";
            }
        }
    }

    //A la fin on retourne les infos pertinentes qui vont être exploitées par la suite
    $settings['repImage'] = $repImage; //Le répertoire des images, déduit du type
    $settings['suffixe'] = $suffixe; // le suffixe "Modification" ou ""
    $settings['recadrageFileExtension'] = $recadrageFileExtension; //l'extension du fichier de recadrage, c'est celle de la vo
    $settings['file_tmp'] = $file_tmp; //le fichier a recadrer
    $settings['prod'] = $prod; //l'id produit

    return($settings);
}

?>
