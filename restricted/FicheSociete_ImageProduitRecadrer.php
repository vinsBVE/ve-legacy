<?php
$modification = 0;
include_once Application::getPathBeginning() . "/restricted/FicheSociete_ImagePrepareModifs.inc.php";
include_once Application::getPathBeginning() . "/restricted/restricted_auth.fun.php";

if (FALSE === hasOneRight($droit)) {
	if (FALSE === ($type_image == "salon" || $type_image == "part" || $type_image == 'annonces')) {
		if (FALSE === has_right($s, $w, 5)) {
			header("Location: /");
			die();
		}
	}
}

if (TRUE === isset($_GET['directRecadrer'])) {
	//On accède directement à l'interface de recadrage depuis l'interface de comparaison
    //Il faut alors initialiser le nom du fichier correctement
    $settings = prepareImagesPourModifs($s, $prod, $type_image, $actionDirecte);
    $prod = $settings['prod'];
    $filename = $settings['file_tmp'];
    $ext = $settings['recadrageFileExtension'];
}


$crop = 0;
if (ParametersValidator::isStringAndNotEmpty($geometry)) {
    list($crop_x, $crop_y, $crop_w, $crop_h) = explode(",", $geometry);
    $crop = 1;
}

switch ($todo) {
    case "apercu" :
        $apercu = 1;
        $compil = 0;
        $ids_comm_presse = $id;

        include Application::getPathBeginning() . "/restricted/FicheSociete_ChangeImage.php";
        die("<a href='javascript:history.back()'>[ BACK ]</a>");
        break;

    case "compil" : // Si on a demandé la compilation
        $apercu = 0;
        $compil = 1;
        $ids_comm_presse = $id;
        $from = 1;
        include Application::getPathBeginning() . "/restricted/FicheSociete_ChangeImage.php";
        die("<script language='javascript'>;window.close();</script>");
        break;

    case "recadrer" :
        /////////////////////////////////////////////////////////////////////////////////////
        // quand on a cliqué sur recadrer dans l'interface de modification des images
        // (au premier appel quoi...)

        if (TRUE === ParametersValidator::isStringAndNotEmpty($filename)) {
            list($width, $height) = getimagesize($filename);
            echo "<!-- ImageProduitRecadrer.php : ".$filename.":  $width x $height \n-->";
        }

        break;

}

if (TRUE === ParametersValidator::isStringAndNotEmpty($filename)) {
	$width_max = 800;
	$height_max = 600;
	$width_img = $width;
	$height_img = $height;

	if ($width > $width_max || $height > $height_max) {
		$ratio_orig = $width / $height;
		$ratio_w = round($width_max / $width, 2);
		$ratio_h = round($height_max / $height, 2);

		if ($ratio_w > $ratio_h) {
			$height_img = $height_max;
			$width_img = round($height_img * $ratio_orig);
		} else {
			$width_img = $width_max;
			$height_img = round($width_img * (1 / $ratio_orig));
		}

		$ratio_w = round($width_img / $width, 2);
		$ratio_h = round($height_img / $height, 2);
	} else {
		$ratio_w = $ratio_h = 1;
	}

	$repertoireImagesDuSite = "images_" . $SITE_ID;
	$parseCheminFichier = explode($repertoireImagesDuSite, $filename); //on obtient la partie permettant d'afficher le fichier.
	$photo_recadrage = "https://" . make_url_site('En', "img") . "/" . $repertoireImagesDuSite . $parseCheminFichier[1];
	$image='<img id="img_selection" src="' . $photo_recadrage . '?rnd=' . mt_rand(0, 100) . '" style="width:' . $width_img . 'px;height:' . $height_img . 'px" alt="" />';
}

Application::getPage()->getCSM()->registerCssFile(
    array('/restricted/css/info-panel.tpl.css',
          '/restricted/css/image-crop.css' )
    );
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
    <head>
        <title>Recadrer</title>
        <script type="text/javascript">
            function lancer_compil(){
                document.getElementById('todo').value = 'compil';
                document.getElementById('modif_image_form').target = '_self';
                document.getElementById('modif_image_form').submit();
            }
        </script>
        <script type="text/javascript" src="js/info-panel.js"></script>
        <script type="text/javascript">
            var cropToolBorderWidth = 1;	// Width of dotted border around crop rectangle
            var smallSquareWidth = 7;	// Size of small squares used to resize crop rectangle
            // Size of image shown in crop tool
            var crop_imageWidth = <?=$width_img?>;
            var crop_imageHeight =<?=$height_img?>;
            // Size of original image
            var crop_originalImageWidth = <?=$width?>;
            var crop_originalImageHeight = <?=$height?>;
            var crop_minimumPercent = 10;	// Minimum percent - resize
            var crop_maximumPercent = 200;	// Maximum percent -resize
            var crop_minimumHeight = 15;	// Minimum width and height of crop area
            var crop_minimumWidth = 15;
            var updateFormValuesAsYouDrag = true;	// This variable indicates if form values should be updated as we drag. This process could make the script work a little bit slow. That's why this option is set as a variable.
        </script>
        <script type="text/javascript" src="js/image-crop.js"></script>
        <style type="text/css">
            body{
                font-family:verdana,arial,sans-serif;
                font-size:9pt;
            }
            form{
                padding:0px;
                margin:0px;
            }
        </style>
    </head>
    <body style="margin-top:2px;margin-left:2px;background-color:#EEEEEE;">
        <div>
            <form method="post" id="modif_image_form" action="/restricted/FicheSociete_ImageProduitRecadrer.php">
                <p>
                    <input type="hidden" name="todo" id="todo" value=""/>
                    <input type="hidden" name="id" id="id" value="<?=$id?>"/>
                    <input type="hidden" id="ratio_w" value="<?=$ratio_w?>"/>
                    <input type="hidden" id="ratio_h" value="<?=$ratio_h?>"/>
                    <input type="hidden" name="prod" value="<?=$prod?>"/>
                    <input type="hidden" name="s" value="<?=$s?>"/>
                    <input type="hidden" name="w" value="<?=$w?>"/>
                    <input type="hidden" name="ext" value="<?=$ext?>"/>
                    <input type="hidden" name="droit" value="<?=$droit?>"/>
                    <input type="hidden" name="profil" value="<?=$profil?>"/>
                    <input type="hidden" name="filename" value="<?=$filename?>"/>
                    <input type="hidden" name="type_image" value="<?=$type_image?>"/>
                    <input type="hidden" name="actionDirecte" value="<?=$actionDirecte?>"/>
                    <input type="hidden" name="width_p" value="<?=$width_p?>"/>
                    <input type="hidden" name="width_pp" value="<?=$width_pp?>"/>
                    <input type="hidden" name="height_p" value="<?=$height_p?>"/>
                    <input type="hidden" name="height_pp" value="<?=$height_pp?>"/>
                    <input type="hidden" name="geometry" id="geometry" value="0,0,<?=$width?>,<?=$height?>" />
                </p>
            </form>
        </div>
        <div id="pageContent">
            <table cellpadding="0" cellspacing="0">
                <tr>
                    <td valign="top">
                        <div id="dhtmlgoodies_xpPane">
                            <div class="dhtmlgoodies_panel">
                                <div>
                                    <!-- Start content of pane -->
                                    <form action="" method="post">
                                        <table style="font-size:9pt;font-family:verdana,arial,sans-serif;">
                                            <tr>
                                                <td>X:</td>
                                                <td><input type="text" class="textInput" name="crop_x" id="input_crop_x" /></td>
                                            </tr>
                                            <tr>
                                                <td>Y:</td>
                                                <td><input type="text" class="textInput" name="crop_y" id="input_crop_y" /></td>
                                            </tr>
                                            <tr>
                                                <td>Largeur:</td>
                                                <td><input type="text" class="textInput" name="crop_width" id="input_crop_width" /></td>
                                            </tr>
                                            <tr>
                                                <td>Hauteur:</td>
                                                <td><input type="text" class="textInput" name="crop_height" id="input_crop_height" /></td>
                                            </tr>
                                        </table>
                                    </form>
                                    <!-- End content -->
                                </div>
                            </div>
                            <div class="dhtmlgoodies_panel">
                                <div style="text-align:left;">
                                    <br/>
                                    Pour recadrer l'image il suffit d'utiliser l'une des 8 petites poignées et de redimensionner le tout à l'aide de la souris.<br/>
                                    Une fois le cadre de sélection satisfaisant, cliquer sur Aperçu pour visualiser le découpage effectif, ou sur "Lancer la compil (b,g,p,pp)" pour créer l'ensemble des images recadrées associées à un produit.<br/>
                                    <br/>
                                </div>
                            </div>
                            <div style="text-align:center;">
                            <br/>
                            <?php
                            $listDimsImg = 'b,g,p,pp';
                            ?>
                                <button style="width:120px;height:60px;" name="compil" onclick="lancer_compil()">
                                    Lancer la <br/>compil (<span style="font-weight:bold;"><?=$listDimsImg ?></span>)
                                </button>
                            </div>
                        </div>
                    </td>
                    <td valign="top">
                        <div class="crop_content">
                            <div id="imageContainer">
                                <?php
                                    if (isset($image)) {
                                        echo($image);
                                    }
                                ?>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
        <script type="text/javascript">
            initDhtmlgoodies_xpPane(
                Array('Recadrage :', 'Mode d\'emploi'),
                Array(true, false),
                Array('pane1', 'pane2')
            );
            init_imageCrop();
        </script>
    </body>
</html>
