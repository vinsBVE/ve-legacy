<?php	
/**
 * Interface "Gestion des images" avec les boutons "recadrer", "apercu", "FromVO"
 * Variables d'entrée:
 * $prod, $s, $type_image, 
 * $droit (utilisé pour différencier une image modifiée d'une image en ligne quand on vient de la comparaison)
 */
include_once Application::getPathBeginning() . '/restricted/FicheSociete_DroitDI.php';
include_once Application::getPathBeginning() . '/restricted/FicheSociete_Utils.func.php';
include_once Application::getPathBeginning() . '/lib/image/ImageInterfaceConfigManager.class.php';
include_once Application::getPathBeginning() . '/restricted/restricted_auth.fun.php';
include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';

if(!hasOneRight($droit)){
	if( !has_right($s,$w,5) ) {
		header("Location: /");
		die("");
	}
}

$strBusinessType = NULL;
$boolImageModidied = TRUE;

if (TRUE === isset($boolValidated) && '1' === $boolValidated) {
    $boolImageModidied = FALSE;
}

try {
    // On récupère l'instance du ImageProcessingManager
    $imageProcessingManager = Application::getImageProcessingManagerInstance();

    // Manager de config pour les interfaces images.
    $imageInterfaceConfigManager = new ImageInterfaceConfigManager();

    // On récupère le nom du format de l'image originale.
    $strOriginalImageFormat = $imageProcessingManager->getOriginalImageFormat();

    // On Récupère le BusinessType en fonction du type métier de l'image.
    $strBusinessType = $imageProcessingManager->getBusinessTypeByImageFunctionnalType($type_image);

    if (FALSE === isset($image)) {
        $product = new BClassProduct($prod);

        if ($product->hasModifiedImage() && TRUE === $boolImageModidied) {
            // On récupère une map des images.
            $imageBeanMap = $imageProcessingManager->getImageBeanMapById((integer) $product->getModifiedImageId());
        } else {
            $imageBeanMap = $imageProcessingManager->getMainImageBeanMapByElementId(WebContextManagerImpl::getSiteCommonId(), $product->getProductID(), $strBusinessType);

            if (0 === $imageBeanMap->count() && $product->hasModifiedImage()) {
                $imageBeanMap = $imageProcessingManager->getImageBeanMapById((integer) $product->getModifiedImageId());
            }
        }
        unset($product);
    } else {
        // On récupère une map des images.
        $imageBeanMap = $imageProcessingManager->getImageBeanMapById($image);
    }

    // On récupère la liste des formats d'images disponibles en fonction du BusinessType de l'image.
    $arrAllowedImageFormat = $imageProcessingManager->getAllowedImageFormat($strBusinessType);

} catch (Exception $e) {
    Application::getLogManagerInstance()->logStackTrace('product', $e);
    header('ERROR: '.$e->getMessage());
    throw $e;
}

$arrImageFormatIsDisplayed = array();
?>
    <div id="preview-images" class="fondGris text_10">
    	<h2><?=Translate(2531)?></h2>
    	<div id="left-column">
    	<?php
        	$arrImageInformations = $imageInterfaceConfigManager->getDisplayImageInformationsBySize($strBusinessType, 'preview', 'large');
            if ( count($arrImageInformations) > 0) {
                $strFormatToDisplay = $arrImageInformations['format'];
                $intWidthToDisplay = (integer) $arrImageInformations['width'];
                $intHeightToDisplay = (integer) $arrImageInformations['height'];
                $arrImageFormatIsDisplayed[$strFormatToDisplay] = 1;
    	?>
        		<h3>
        			<?php if (NULL !== $imageBeanMap->get($strFormatToDisplay)) {?>
                		<?=$imageBeanMap->get($strFormatToDisplay)->getWidth()?>x<?=$imageBeanMap->get($strFormatToDisplay)->getHeight()?>
                    <?php }?>
        		</h3>
        		<table style="width:<?=$intWidthToDisplay?>px;height:<?=$intHeightToDisplay?>px;" border="0" cellspacing="0" cellpadding="0">
        			<tr>
        				<td>
            				<?php if (NULL !== $imageBeanMap->get($strFormatToDisplay)) {?>
                				<img src="<?=LibUrl::getUrlBackOfficeProductPicture($imageBeanMap->get($strFormatToDisplay))?>" border="0" />
                			<?php }?>
        				</td>
        			</tr>
        		</table>
    		<?php }?>
    	</div>
    	<div id="right-column">
    	<?php
        	$arrImageInformations = $imageInterfaceConfigManager->getDisplayImageInformationsBySize($strBusinessType, 'preview', 'medium');
            if ( count($arrImageInformations) > 0) {
                $strFormatToDisplay = $arrImageInformations['format'];
                $intWidthToDisplay = (integer) $arrImageInformations['width'];
                $intHeightToDisplay = (integer) $arrImageInformations['height'];
                $arrImageFormatIsDisplayed[$strFormatToDisplay] = 1;
    	?>
        		<h3>
        			<?php if (NULL !== $imageBeanMap->get($strFormatToDisplay)) {?>
                		<?=$imageBeanMap->get($strFormatToDisplay)->getWidth()?>x<?=$imageBeanMap->get($strFormatToDisplay)->getHeight()?>
                    <?php }?>
        		</h3>
        		<table style="width:<?=$intWidthToDisplay?>px;height:<?=$intHeightToDisplay?>px;" border="0" cellspacing="0" cellpadding="0">
        			<tr>
        				<td>
            				<?php if (NULL !== $imageBeanMap->get($strFormatToDisplay)) {?>
                				<img src="<?=LibUrl::getUrlBackOfficeProductPicture($imageBeanMap->get($strFormatToDisplay))?>" border="0" />
                			<?php }?>
        				</td>
        			</tr>
        		</table>
    		<?php }?>
    	<?php
        	$arrImageInformations = $imageInterfaceConfigManager->getDisplayImageInformationsBySize($strBusinessType, 'preview', 'small');
            if ( count($arrImageInformations) > 0) {
                $strFormatToDisplay = $arrImageInformations['format'];
                $intWidthToDisplay = (integer) $arrImageInformations['width'];
                $intHeightToDisplay = (integer) $arrImageInformations['height'];
                $arrImageFormatIsDisplayed[$strFormatToDisplay] = 1;
    	?>
        		<h3>
        			<?php if (NULL !== $imageBeanMap->get($strFormatToDisplay)) {?>
                		<?=$imageBeanMap->get($strFormatToDisplay)->getWidth()?>x<?=$imageBeanMap->get($strFormatToDisplay)->getHeight()?>
                    <?php }?>
        		</h3>
        		<table style="width:<?=$intWidthToDisplay?>px;height:<?=$intHeightToDisplay?>px;" border="0" cellspacing="0" cellpadding="0">
        			<tr>
        				<td>
            				<?php if (NULL !== $imageBeanMap->get($strFormatToDisplay)) {?>
                				<img src="<?=LibUrl::getUrlBackOfficeProductPicture($imageBeanMap->get($strFormatToDisplay))?>" border="0" />
                			<?php }?>
        				</td>
        			</tr>
        		</table>
    		<?php }?>
        	<?php
            	$arrImageInformations = $imageInterfaceConfigManager->getDisplayImageInformationsBySize($strBusinessType, 'preview', 'small-crop');
                if ( count($arrImageInformations) > 0) {
                    $strFormatToDisplay = $arrImageInformations['format'];
                    $intWidthToDisplay = (integer) $arrImageInformations['width'];
                    $intHeightToDisplay = (integer) $arrImageInformations['height'];
                    $arrImageFormatIsDisplayed[$strFormatToDisplay] = 1;
        	?>
        		<h3>
        			<?php if (NULL !== $imageBeanMap->get($strFormatToDisplay)) {?>
                		<?=$imageBeanMap->get($strFormatToDisplay)->getWidth()?>x<?=$imageBeanMap->get($strFormatToDisplay)->getHeight()?>
                    <?php }?>
        		</h3>
        		<table style="width:<?=$intWidthToDisplay?>px;height:<?=$intHeightToDisplay?>px;" border="0" cellspacing="0" cellpadding="0">
        			<tr>
        				<td>
            				<?php if (NULL !== $imageBeanMap->get($strFormatToDisplay)) {?>
                				<img src="<?=LibUrl::getUrlBackOfficeProductPicture($imageBeanMap->get($strFormatToDisplay))?>" border="0" />
                			<?php }?>
        				</td>
        			</tr>
        		</table>
    		<?php }?>
    	</div>
    	<div class="clear"></div>
    	<ul id="other-links">
            <?php 
        	if (NULL !== $imageBeanMap->get($strOriginalImageFormat) && TRUE === file_exists($imageBeanMap->get($strOriginalImageFormat)->getMediaRepositoryBasePath() . $imageBeanMap->get($strOriginalImageFormat)->getFilePath())) {
        	?>
        		<li><a class="fancybox-action" href="<?=LibUrl::getUrlBackOfficeProductPicture($imageBeanMap->get($strOriginalImageFormat))?>"><?=Translate(2539)?> <?=$imageBeanMap->get($strOriginalImageFormat)->getWidth()?>x<?=$imageBeanMap->get($strOriginalImageFormat)->getHeight()?></a></li>
        	<?php 
        	}
    		?>
            <?php 
        	foreach ($arrAllowedImageFormat as $strFormatName => $arrImageFormat) {
        		if (NULL !== $imageBeanMap->get($strFormatName) && FALSE === array_key_exists($strFormatName, $arrImageFormatIsDisplayed) && TRUE === file_exists($imageBeanMap->get($strFormatName)->getMediaRepositoryBasePath() . $imageBeanMap->get($strFormatName)->getFilePath())) {
        	?>
        			<li><a class="fancybox-action" href="<?=LibUrl::getUrlBackOfficeProductPicture($imageBeanMap->get($strFormatName))?>"><?=Translate(2539)?> <?=$imageBeanMap->get($strFormatName)->getWidth()?>x<?=$imageBeanMap->get($strFormatName)->getHeight()?></a></li>
        	<?php 
        		}
        	}
    		?>	
    	</ul>
    	<?php if (FALSE === BackOffice::isClient()) {?>
        	<div id="image-verification">
        		<h4><?=Translate(2136)?></h4>
        		<div class="image-verification-list">
        			<ul>
        			<?php 
            			foreach ($arrAllowedImageFormat as $strFormatName => $arrImageFormat) {
            			    if (NULL === $imageBeanMap->get($strFormatName)) {
            		?>
            					<li>- <?=preg_replace("/%%size%%/",$arrImageFormat['width'] . 'x' . $arrImageFormat['height'], Translate(2537))?></li>
            		<?php 
            			    }
            			    else if (FALSE === $imageBeanMap->get($strFormatName)->getWellProcessed() || FALSE === file_exists($imageBeanMap->get($strFormatName)->getMediaRepositoryBasePath() . $imageBeanMap->get($strFormatName)->getFilePath())) {
            		?>
            					<li>- <?=preg_replace("/%%size%%/",$arrImageFormat['width'] . 'x' . $arrImageFormat['height'], Translate(2537))?></li>
            		<?php 
            			    }
            			}
        			?>
        			</ul>
        		</div>
        	</div>
    	<?php }?>
    	<div class="clear"></div>
    </div>
