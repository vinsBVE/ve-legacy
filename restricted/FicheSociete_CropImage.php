<?php
include_once Application::getPathBeginning() . '/restricted/restricted_auth.fun.php';
include_once Application::getPathBeginning() . '/lib/image/ImageInterfaceConfigManager.class.php';
include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';

if(!hasOneRight($droit)){
	if(!($type_image=="salon" || $type_image=="part" || $type_image=='annonces')){
		if( !has_right($s,$w,5) ) {
			header("Location: /");
			die("");
		}
	}
}

$strBusinessType = NULL;

try {
    // On récupère l'instance du ImageProcessingManager
    $imageProcessingManager = Application::getImageProcessingManagerInstance();

    // Manager de config pour les interfaces images.
    $imageInterfaceConfigManager = new ImageInterfaceConfigManager();

    // On récupère le nom du format de l'image originale.
    $strOriginalImageFormat = $imageProcessingManager->getOriginalImageFormat();

    if (FALSE === isset($image)) {
        $product = new BClassProduct($prod);

        $imageBeanVo = $product->getMainPicture($strOriginalImageFormat);

        unset($product);
    } else {
        // On récupère une map des images.
        $imageBeanVo = $imageProcessingManager->getImageBeanById($image, $strOriginalImageFormat);
    }

    // On Récupère le BusinessType de l'image.
    $strBusinessType = $imageBeanVo->getBusinessTypeName();

    // On récupère le nom du format de l'image originale.
    $arrImageInformations = $imageInterfaceConfigManager->getDisplayImageInformationsBySize($strBusinessType, 'crop', 'original');

    if (count($arrImageInformations) <= 0 || !isset($arrImageInformations['format'])) {
        throw new Exception('Erreur lors de la récupération de la config');
    }

    $strOriginalImageFormat = $arrImageInformations['format'];

    // On récupère la liste des formats d'images disponibles en fonction du BusinessType de l'image.
    $arrAllowedImageFormatList = $imageProcessingManager->getAllowedImageFormatList($strBusinessType);

} catch (Exception $e) {
    Application::getLogManagerInstance()->logStackTrace('product', $e);
    header('ERROR: '.$e->getMessage());
    exit;
}

/**************************************\
 * RECUPERATION DES INFOS SUR L'IMAGE *
\**************************************/
// On récupère la largeur et la hauteur.
$intOriginalWidth  = $imageBeanVo->getWidth();
$intOriginalHeight = $imageBeanVo->getHeight();

// On récupère la hauteur et la largeur MAX de la surface d'affichage de l'image.
$intScreenMaxWidth  = ApplicationConst::SCREEN_MAX_WIDTH;
$intScreenMaxHeight = ApplicationConst::SCREEN_MAX_HEIGHT;

// On définit la taille de l'image dans le HTML.
$intHtmlImageWidth  = $intOriginalWidth;
$intHtmlImageHeight = $intOriginalHeight;

// On calcule le ratio de l'image en fonction des nouvelles dimensions HTML de l'image.
if ($intOriginalWidth > $intScreenMaxWidth || $intOriginalHeight > $intScreenMaxHeight) {
    $intOriginalRatio = $intOriginalWidth / $intOriginalHeight;
	$intRatioWidth  = round($intScreenMaxWidth / $intOriginalWidth, 2);
	$intRatioHeight = round($intScreenMaxHeight / $intOriginalHeight, 2);

	if($intRatioWidth > $intRatioHeight){
		$intHtmlImageHeight = $intScreenMaxHeight;
		$intHtmlImageWidth = round($intHtmlImageHeight * $intOriginalRatio);
	}
	else{
		$intHtmlImageWidth = $intScreenMaxWidth;
		$intHtmlImageHeight = round($intHtmlImageWidth * (1/$intOriginalRatio));
	}
	$intRatioWidth = round($intHtmlImageWidth / $intOriginalWidth, 2);
	$intRatioHeight = round($intHtmlImageHeight / $intOriginalHeight, 2);
	$intRatioWidthJs = (float) number_format((int)(($intHtmlImageWidth / $intOriginalWidth)*pow(10,3))/pow(10,3),3);
	$intRatioHeightJs = (float) number_format((int)(($intHtmlImageHeight / $intOriginalHeight)*pow(10,3))/pow(10,3),3);
}
else {
	$intRatioWidthJs = $intRatioHeightJs= $intRatioWidth = $intRatioHeight = 1;
}

/*******************************\
 * CONTRUCTION DE LA PAGE HTML *
\*******************************/
?>
<script type="text/javascript">
// Size of image shown in crop tool
var crop_imageWidth = <?=$intHtmlImageWidth?>;
var crop_imageHeight =<?=$intHtmlImageHeight?>;
// Size of original image
var crop_originalImageWidth = <?=$intOriginalWidth?>;
var crop_originalImageHeight = <?=$intOriginalHeight?>;

var crop_minimumHeight = <?= $intRatioHeightJs * 300?>;	// Minimum width and height of crop area
var crop_minimumWidth = <?= $intRatioWidthJs * 300?>; // Minimum height and height of crop area
</script>
<div id="crop-content">
    <div id="crop-ajax-loader">
    	<img src="<?=LibUrl::getBaseUrl('img')?>/2ai/wait.gif" alt="loader" />
    	<div id="overlay-crop-content"></div>
    </div>
    <div id="crop-form">
        <form method="post" id="cropImageForm" action="">
                <input type="hidden" name="geometry" id="geometry" value="0,0,<?=$intOriginalWidth?>,<?=$intOriginalHeight?>" />
        </form>
    </div>
    <div id="pageContent">
        <table cellpadding="0" cellspacing="0">
            <tr>
                <td valign="top">
                    <div id="dhtmlgoodies_xpPane">
                        <div class="dhtmlgoodies_panel">
                            <div>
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
                            <button id="submit-crop" style="width:120px;	" name="compil">
                                <?=Translate(2055)?> (<span style="font-weight:bold;"><?=implode(', ', $arrAllowedImageFormatList)?></span>)
                            </button>
                        </div>
                    </div>
                </td>
                <td valign="top">
                    <div class="crop_content">
                        <div id="imageContainer">
                            <img id="img_selection" src="<?=LibUrl::getUrlBackOfficeProductPicture($imageBeanVo)?>" style="width:<?=$intHtmlImageWidth?>px;height:<?=$intHtmlImageHeight?>px;" alt="" />
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</div>
